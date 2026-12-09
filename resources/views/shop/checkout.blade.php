@extends('layouts.shop', ['title' => 'Thanh toán'])
@php
  use App\Support\Money;
  use App\Models\Order;
  $useNew = old('address_id') === null ? $addresses->isEmpty() : old('address_id') === '';
@endphp

@section('content')
<div class="container">
  <div class="page-head">
    <nav class="steps" aria-label="Các bước"><a href="{{ route('cart.index') }}">Giỏ hàng</a><i class="bi bi-chevron-right" aria-hidden="true"></i><span class="on" aria-current="step">Thanh toán</span><i class="bi bi-chevron-right" aria-hidden="true"></i><span>Hoàn tất</span></nav>
    <h1 class="mb-0">Thanh toán</h1>
  </div>

  @if ($errors->has('cart'))
    <div class="state state--error mb-4" role="alert" style="padding: var(--s-5)"><i class="bi bi-exclamation-circle" aria-hidden="true"></i><p class="text-body">{{ $errors->first('cart') }}</p><a class="btn btn-secondary" href="{{ route('cart.index') }}">Về giỏ hàng</a></div>
  @endif

  <form class="cart-grid" action="{{ route('checkout.place') }}" method="post" id="checkout" novalidate>
    @csrf
    <div class="d-grid gap-4">
      <section class="panel" aria-labelledby="addr-title">
        <h2 id="addr-title">Giao tới</h2>
        <div class="choices">
          @foreach ($addresses as $a)
            <label class="choice">
              <input class="form-check-input" type="radio" name="address_id" value="{{ $a->id }}" @checked(!$useNew && (old('address_id', $addresses->first()->id) == $a->id))>
              <span>
                <span class="choice-title d-block">{{ $a->receiver_name }} · <span class="mono">{{ $a->receiver_phone }}</span> @if ($a->is_default)<span class="badge-tag badge-new ms-1">Mặc định</span>@endif</span>
                <span class="choice-sub">{{ $a->fullLine() }}</span>
              </span>
            </label>
          @endforeach
          @if ($addresses->isNotEmpty())
            <label class="choice">
              <input class="form-check-input" type="radio" name="address_id" value="" @checked($useNew)>
              <span class="choice-title">Giao tới địa chỉ khác</span>
            </label>
          @endif
        </div>

        <div class="row g-3 mt-1" id="new-address" @if (!$useNew) hidden @endif>
          <div class="col-sm-6">
            <label class="form-label" for="recipient_name">Họ tên người nhận</label>
            <input class="form-control @error('recipient_name') is-invalid @enderror" id="recipient_name" name="recipient_name" value="{{ old('recipient_name', $user->full_name) }}" autocomplete="name">
            @error('recipient_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-sm-6">
            <label class="form-label" for="recipient_phone">Số điện thoại</label>
            <input class="form-control mono @error('recipient_phone') is-invalid @enderror" id="recipient_phone" name="recipient_phone" value="{{ old('recipient_phone', $user->phone) }}" type="tel" inputmode="numeric" maxlength="12" pattern="0[35789][0-9]{8}" data-phone autocomplete="tel" placeholder="0901234567" aria-describedby="recipient_phone-error">
            <div class="invalid-feedback" id="recipient_phone-error">@error('recipient_phone'){{ $message }}@enderror</div>
          </div>
          <div class="col-12">
            <label class="form-label" for="address_line">Số nhà, tên đường</label>
            <input class="form-control @error('address_line') is-invalid @enderror" id="address_line" name="address_line" value="{{ old('address_line') }}" autocomplete="address-line1">
            @error('address_line')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          @foreach (['ward' => 'Phường / xã', 'district' => 'Quận / huyện', 'province' => 'Tỉnh / thành phố'] as $field => $label)
            <div class="col-sm-4">
              <label class="form-label" for="{{ $field }}">{{ $label }}</label>
              <input class="form-control @error($field) is-invalid @enderror" id="{{ $field }}" name="{{ $field }}" value="{{ old($field) }}">
              @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          @endforeach
          <div class="col-12">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="save_address" value="1" id="save_address" @checked(old('save_address', true))>
              <label class="form-check-label" for="save_address">Lưu địa chỉ cho lần sau</label>
            </div>
          </div>
        </div>
      </section>

      <section class="panel" aria-labelledby="pay-title">
        <h2 id="pay-title">Thanh toán</h2>
        <div class="choices">
          <label class="choice">
            <input class="form-check-input" type="radio" name="payment_method" value="cod" @checked(old('payment_method', 'cod') === 'cod')>
            <span><span class="choice-title d-block"><i class="bi bi-cash-coin" aria-hidden="true"></i> {{ Order::PAYMENT_METHODS['cod'] }}</span><span class="choice-sub">Trả tiền mặt cho người giao hàng.</span></span>
          </label>
          <label class="choice">
            <input class="form-check-input" type="radio" name="payment_method" value="bank_transfer" @checked(old('payment_method') === 'bank_transfer')>
            <span><span class="choice-title d-block"><i class="bi bi-bank" aria-hidden="true"></i> {{ Order::PAYMENT_METHODS['bank_transfer'] }}</span><span class="choice-sub">Nội dung chuyển khoản là mã đơn, cửa hàng xác nhận thủ công.</span></span>
          </label>
        </div>
        <label class="form-label mt-4" for="note">Ghi chú cho cửa hàng <span class="text-muted fw-normal">(không bắt buộc)</span></label>
        <textarea class="form-control" id="note" name="note" rows="2" maxlength="500">{{ old('note') }}</textarea>
      </section>
    </div>

    <aside class="summary">
      <div class="panel">
        <h2>Đơn hàng</h2>
        <div class="d-grid gap-3 mb-4">
          @foreach ($lines as $line)
            <div class="d-flex gap-3 align-items-center">
              <div style="width: 48px; flex: none">@include('partials.product-art', ['product' => $line->product, 'size' => 'sm'])</div>
              <div class="flex-grow-1 min-w-0 t-small">
                <div class="fw-semibold text-truncate">{{ $line->product->name }}</div>
                <div class="text-muted">{{ $line->variant->label() }} × <span class="mono">{{ $line->quantity }}</span></div>
              </div>
              <span class="mono t-small">{{ Money::vnd($line->line_total) }}</span>
            </div>
          @endforeach
        </div>

        <label class="form-label" for="promo">Mã giảm giá</label>
        <div class="input-group mb-1">
          <input class="form-control mono text-uppercase @error('promo_code') is-invalid @enderror" id="promo" name="promo_code" value="{{ old('promo_code') }}" placeholder="VD: ANVAT10" autocomplete="off">
          <button class="btn btn-secondary" type="button" id="apply-promo">Áp dụng</button>
        </div>
        <div id="promo-msg" class="t-small mb-3" aria-live="polite">@error('promo_code')<span class="field-error">{{ $message }}</span>@enderror</div>

        <dl class="sum-rows">
          <div><dt>Tiền hàng</dt><dd>{{ Money::vnd($subtotal) }}</dd></div>
          <div id="discount-row" hidden><dt>Giảm giá</dt><dd data-discount style="color: var(--c-success)"></dd></div>
          <div><dt>Phí giao hàng</dt><dd>{{ $shipping ? Money::vnd($shipping) : 'Miễn phí' }}</dd></div>
          <div class="sum-total"><dt>Tổng thanh toán</dt><dd data-total>{{ Money::vnd($subtotal + $shipping) }}</dd></div>
        </dl>
        <button class="btn btn-primary btn-lg w-100 mt-4" type="submit" @disabled($hasProblems)>Đặt hàng</button>
        @if ($hasProblems)<p class="field-error">Giỏ có món vượt tồn kho. <a href="{{ route('cart.index') }}">Sửa giỏ hàng</a>.</p>@endif
      </div>
    </aside>
  </form>
</div>
@endsection

@push('scripts')
<script>
(function ($) {
  var baseTotal = @json(\App\Support\Money::vnd($subtotal + $shipping));
  $('input[name="address_id"]').on('change', function () {
    var isNew = this.value === '';
    $('#new-address').prop('hidden', !isNew);
    if (isNew) { $('#recipient_name').trigger('focus'); }
  });
  function applyPromo() {
    var code = $('#promo').val().trim(), $btn = $('#apply-promo'), $msg = $('#promo-msg');
    if (!code) { $('#discount-row').prop('hidden', true); $('[data-total]').text(baseTotal); $msg.empty(); return; }
    TV.setPending($btn, true);
    $.post(@json(route('checkout.promo')), { code: code })
      .done(function (res) {
        $('#promo').val(res.code).removeClass('is-invalid');
        $msg.html('<span style="color: var(--c-success)"><i class="bi bi-check-circle-fill" aria-hidden="true"></i> ' + $('<i>').text(res.message).html() + '</span>');
        $('#discount-row').prop('hidden', false); $('[data-discount]').text('−' + res.discount); $('[data-total]').text(res.total);
      })
      .fail(function (xhr) {
        $('#promo').addClass('is-invalid');
        $('#discount-row').prop('hidden', true); $('[data-total]').text(baseTotal);
        $msg.html('<span class="field-error">' + $('<i>').text((xhr.responseJSON && xhr.responseJSON.message) || 'Chưa kiểm tra được mã. Thử lại nhé.').html() + '</span>');
      })
      .always(function () { TV.setPending($btn, false); });
  }
  $('#apply-promo').on('click', applyPromo);
  $('#promo').on('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); applyPromo(); } });
  if ($('#promo').val()) applyPromo();
})(jQuery);
</script>
@endpush
