@extends('layouts.shop', ['title' => 'Giỏ hàng'])
@php
  use App\Support\Money;
  use App\Http\Controllers\CheckoutController as CO;
  $ship = CO::shippingFor($subtotal);
@endphp

@section('content')
<div class="container">
  <div class="page-head">
    <h1 class="mb-0">Giỏ hàng</h1>
  </div>

  @if ($lines->isEmpty())
    <div class="state">
      <i class="bi bi-bag" aria-hidden="true"></i>
      <h2>Giỏ hàng đang trống</h2>
      <p>Chọn vài món rồi quay lại đây để đặt hàng.</p>
      <a class="btn btn-primary" href="{{ route('shop.index') }}">Xem các món</a>
    </div>
  @else
  <div class="cart-grid" id="cart" data-free-from="{{ CO::FREE_SHIP_FROM }}" data-ship-fee="{{ CO::SHIPPING_FEE }}">
    <section class="panel" aria-label="Sản phẩm trong giỏ">
      @foreach ($lines as $line)
        <div class="line" data-line="{{ $line->variant->id }}" data-url="{{ route('cart.update', $line->variant) }}" data-remove-url="{{ route('cart.remove', $line->variant) }}">
          <a href="{{ route('shop.show', $line->product) }}" tabindex="-1" aria-hidden="true">@include('partials.product-art', ['product' => $line->product, 'size' => 'sm'])</a>
          <div class="min-w-0">
            <a class="line-name" href="{{ route('shop.show', $line->product) }}">{{ $line->product->name }}</a>
            <div class="line-variant">{{ $line->variant->label() }} · <span class="mono">{{ Money::vnd($line->variant->price) }}</span>/gói</div>
            @if ($line->problem)
              <div class="line-problem" data-problem><i class="bi bi-exclamation-circle" aria-hidden="true"></i> {{ $line->problem }}</div>
            @endif
            <div class="line-actions">
              <div class="qty qty--sm" role="group" aria-label="Số lượng {{ $line->product->name }}">
                <button type="button" data-step="-1" aria-label="Giảm"><i class="bi bi-dash"></i></button>
                <input type="number" value="{{ $line->quantity }}" min="1" max="{{ max(1, $line->available) }}" inputmode="numeric" aria-label="Số lượng">
                <button type="button" data-step="1" aria-label="Tăng"><i class="bi bi-plus"></i></button>
              </div>
              <button type="button" class="btn btn-ghost btn-sm" data-remove><i class="bi bi-trash3" aria-hidden="true"></i> Bỏ</button>
            </div>
          </div>
          <div class="line-total" data-line-total>{{ Money::vnd($line->line_total) }}</div>
        </div>
      @endforeach
    </section>

    <aside class="summary">
      <div class="panel">
        <h2>Tạm tính</h2>
        <dl class="sum-rows">
          <div><dt>Tiền hàng (<span data-count>{{ $lines->sum('quantity') }}</span> gói)</dt><dd data-subtotal>{{ Money::vnd($subtotal) }}</dd></div>
          <div><dt>Phí giao hàng</dt><dd data-ship>{{ $ship ? Money::vnd($ship) : 'Miễn phí' }}</dd></div>
          <div class="sum-total"><dt>Tổng</dt><dd data-total>{{ Money::vnd($subtotal + $ship) }}</dd></div>
        </dl>
        <div class="ship-meter" data-ship-meter>
          <span data-ship-text>
            @if ($ship) Mua thêm <strong class="mono">{{ Money::vnd(CO::FREE_SHIP_FROM - $subtotal) }}</strong> để được miễn phí giao hàng.
            @else <i class="bi bi-truck" aria-hidden="true"></i> Đơn của bạn được miễn phí giao hàng. @endif
          </span>
          <div class="bar" aria-hidden="true"><i style="width: {{ min(100, round($subtotal / CO::FREE_SHIP_FROM * 100)) }}%"></i></div>
        </div>
        <p class="t-small text-muted">Mã giảm giá được nhập ở bước thanh toán.</p>
        @if ($hasProblems)
          <p class="field-error" data-cart-problem>Một số món vượt số lượng còn trong kho. Hãy giảm số lượng trước khi thanh toán.</p>
        @endif
        <a class="btn btn-primary btn-lg w-100" href="{{ route('checkout.show') }}" data-checkout @if ($hasProblems) aria-disabled="true" @endif>Thanh toán <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        @guest<p class="t-small text-muted text-center mt-2 mb-0">Bạn sẽ đăng nhập hoặc tạo tài khoản ở bước tiếp theo.</p>@endguest
      </div>
    </aside>
  </div>
  @endif
</div>
@endsection

@push('scripts')
<script>
(function ($) {
  var $cart = $('#cart'); if (!$cart.length) return;
  var free = +$cart.data('freeFrom'), fee = +$cart.data('shipFee'), timers = {};
  function totals(res) {
    var sub = res.subtotal_raw, ship = sub >= free || sub === 0 ? 0 : fee;
    $('[data-subtotal]').text(res.subtotal); $('[data-count]').text(res.count);
    $('[data-ship]').text(ship ? TV.vnd(ship) : 'Miễn phí'); $('[data-total]').text(TV.vnd(sub + ship));
    $('[data-ship-text]').html(ship ? 'Mua thêm <strong class="mono">' + TV.vnd(free - sub) + '</strong> để được miễn phí giao hàng.' : '<i class="bi bi-truck" aria-hidden="true"></i> Đơn của bạn được miễn phí giao hàng.');
    $('[data-ship-meter] .bar i').css('width', Math.min(100, Math.round(sub / free * 100)) + '%');
    TV.setCartCount(res.count);
    if (res.count === 0) { window.location.reload(); }
  }
  $cart.on('change', '.qty input', function () {
    var $line = $(this).closest('.line'), id = $line.data('line'), $in = $(this);
    clearTimeout(timers[id]);
    timers[id] = setTimeout(function () {
      $line.find('[data-line-total]').css('opacity', 0.5);
      $.ajax({ url: $line.data('url'), method: 'PATCH', data: { quantity: $in.val() } })
        .done(function (res) {
          $in.val(res.quantity).trigger('input');
          $line.find('[data-line-total]').text(res.line_total);
          $line.find('[data-problem]').remove();
          if (!$('[data-problem]').length) { $('[data-cart-problem]').remove(); $('[data-checkout]').removeAttr('aria-disabled'); }
          if (res.message) TV.toast(res.message, 'error');
          totals(res);
        })
        .fail(function () { TV.toast('Chưa cập nhật được số lượng. Thử lại nhé.', 'error'); })
        .always(function () { $line.find('[data-line-total]').css('opacity', ''); });
    }, 350);
  });
  $cart.on('click', '[data-remove]', function () {
    var $line = $(this).closest('.line');
    TV.setPending($(this), true);
    $.ajax({ url: $line.data('removeUrl'), method: 'DELETE' })
      .done(function (res) {
        $line.addClass('is-removing');
        setTimeout(function () {
          var h = $line.outerHeight();
          $line.css({ height: h, overflow: 'hidden' }).animate({ height: 0, paddingTop: 0, paddingBottom: 0 }, 220, function () { $line.remove(); });
        }, 200);
        totals(res);
        TV.toast('Đã bỏ món khỏi giỏ.', 'success');
      })
      .fail(function () { TV.toast('Chưa bỏ được món. Thử lại nhé.', 'error'); TV.setPending($line.find('[data-remove]'), false); });
  });
  $(document).on('click', '[data-checkout][aria-disabled="true"]', function (e) { e.preventDefault(); TV.toast('Giảm số lượng các món vượt tồn kho trước khi thanh toán.', 'error'); });
})(jQuery);
</script>
@endpush
