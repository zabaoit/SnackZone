@extends('layouts.shop', ['title' => 'Đơn '.$order->order_code])
@php
  use App\Support\Money;
  $flow = ['pending', 'confirmed', 'shipping', 'delivered'];
  $pos = array_search($order->order_status, $flow, true);
@endphp
@section('content')
<div class="container">
  <div class="page-head">
    <nav class="crumbs" aria-label="Đường dẫn"><a href="{{ route('account.orders') }}">Đơn hàng của tôi</a><i class="bi bi-chevron-right" aria-hidden="true"></i><span class="mono">{{ $order->order_code }}</span></nav>
    <div class="d-flex flex-wrap gap-3 align-items-center justify-content-between">
      <h1 class="mb-0">Đơn <span class="mono" style="font-size: 0.8em">{{ $order->order_code }}</span></h1>
      <span class="status status--{{ $order->order_status }}">{{ $order->statusLabel() }}</span>
    </div>
  </div>

  @if (session('placed'))
    <div class="placed-banner mb-4" role="status">
      <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
      <div><strong>Đặt hàng thành công.</strong><br>
        @if ($order->payment_method === 'bank_transfer')
          Đơn đã được giữ hàng cho bạn. Hãy chuyển khoản theo thông tin bên dưới, cửa hàng sẽ xác nhận đơn khi nhận được tiền.
        @else
          Cửa hàng sẽ gọi số <span class="mono">{{ $order->recipient_phone }}</span> để xác nhận trước khi giao.
        @endif
      </div>
    </div>
  @endif

  @if ($order->payment_method === 'bank_transfer' && $order->payment_status === 'unpaid' && $order->order_status !== 'cancelled')
    @php $bank = config('shop.bank'); @endphp
    <section class="panel bank-panel mb-4" aria-labelledby="bank-title">
      <div class="d-flex align-items-start gap-3 mb-3">
        <span class="bank-icon" aria-hidden="true"><i class="bi bi-bank"></i></span>
        <div>
          <h2 id="bank-title" class="h3 mb-1">Chờ bạn chuyển khoản</h2>
          <p class="t-small text-muted mb-0">Đơn chưa được thanh toán. Chuyển đúng số tiền và nội dung để cửa hàng đối chiếu nhanh.</p>
        </div>
      </div>
      <dl class="bank-info">
        <div><dt>Ngân hàng</dt><dd>{{ $bank['name'] }}</dd></div>
        <div><dt>Số tài khoản</dt><dd><span class="mono">{{ $bank['account'] }}</span> <button type="button" class="btn btn-ghost btn-sm" data-copy="{{ str_replace(' ', '', $bank['account']) }}"><i class="bi bi-copy" aria-hidden="true"></i> Chép</button></dd></div>
        <div><dt>Chủ tài khoản</dt><dd>{{ $bank['owner'] }}</dd></div>
        <div><dt>Số tiền</dt><dd><strong class="mono">{{ Money::vnd($order->grand_total) }}</strong> <button type="button" class="btn btn-ghost btn-sm" data-copy="{{ (int) $order->grand_total }}"><i class="bi bi-copy" aria-hidden="true"></i> Chép</button></dd></div>
        <div><dt>Nội dung</dt><dd><strong class="mono">{{ $order->order_code }}</strong> <button type="button" class="btn btn-ghost btn-sm" data-copy="{{ $order->order_code }}"><i class="bi bi-copy" aria-hidden="true"></i> Chép</button></dd></div>
      </dl>
    </section>
  @endif

  <div class="cart-grid">
    <div class="d-grid gap-4">
      @if ($order->order_status !== 'cancelled')
        <section class="panel" aria-label="Tiến trình đơn">
          <ol class="timeline">
            @foreach ($flow as $i => $st)
              <li @class(['done' => $pos !== false && $i < $pos, 'done now' => $pos === $i])>{{ \App\Models\Order::STATUSES[$st] }}</li>
            @endforeach
          </ol>
        </section>
      @else
        <div class="state state--error" style="padding: var(--s-5)"><i class="bi bi-x-circle" aria-hidden="true"></i><p>Đơn đã huỷ lúc {{ $order->cancelled_at?->format('H:i d/m/Y') }}.</p></div>
      @endif

      <section class="panel" aria-labelledby="items-title">
        <h2 id="items-title">Sản phẩm</h2>
        @foreach ($order->items as $item)
          @php $product = $item->variant?->product; @endphp
          <div class="line">
            <div>@if ($product)@include('partials.product-art', ['product' => $product, 'size' => 'sm'])@endif</div>
            <div class="min-w-0">
              @if ($product)<a class="line-name" href="{{ route('shop.show', $product) }}">{{ $item->product_name_snapshot }}</a>@else<span class="line-name">{{ $item->product_name_snapshot }}</span>@endif
              <div class="line-variant">{{ $item->variant_label_snapshot }} · <span class="mono">{{ Money::vnd($item->unit_price) }} × {{ $item->quantity }}</span></div>
              @if ($order->order_status === 'delivered' && $product)
                <div class="mt-2">
                  @if ($item->review)
                    <span class="t-small text-muted"><i class="bi bi-star-fill" style="color: var(--c-turmeric)" aria-hidden="true"></i> Bạn đã chấm {{ $item->review->rating }} sao · {{ \App\Models\Review::STATUSES[$item->review->status] }}</span>
                  @else
                    <a class="btn btn-secondary btn-sm" href="{{ route('shop.show', $product) }}#reviews"><i class="bi bi-star" aria-hidden="true"></i> Đánh giá món này</a>
                  @endif
                </div>
              @endif
            </div>
            <div class="line-total">{{ Money::vnd($item->line_total) }}</div>
          </div>
        @endforeach
      </section>
    </div>

    <aside class="summary d-grid gap-4">
      <div class="panel">
        <h2>Thanh toán</h2>
        <dl class="sum-rows">
          <div><dt>Tiền hàng</dt><dd>{{ Money::vnd($order->subtotal) }}</dd></div>
          @if ($order->discount_amount)<div><dt>Giảm giá @if ($order->promotion_code_snapshot)(<span class="mono">{{ $order->promotion_code_snapshot }}</span>)@endif</dt><dd>−{{ Money::vnd($order->discount_amount) }}</dd></div>@endif
          <div><dt>Phí giao hàng</dt><dd>{{ $order->shipping_fee ? Money::vnd($order->shipping_fee) : 'Miễn phí' }}</dd></div>
          <div class="sum-total"><dt>Tổng</dt><dd>{{ Money::vnd($order->grand_total) }}</dd></div>
        </dl>
        <p class="t-small mt-3 mb-0">{{ $order->paymentMethodLabel() }} · <span class="status status--{{ $order->payment_status }}">{{ $order->paymentStatusLabel() }}</span></p>
      </div>
      <div class="panel">
        <h2>Giao tới</h2>
        <p class="mb-1 fw-semibold">{{ $order->recipient_name }} · <span class="mono">{{ $order->recipient_phone }}</span></p>
        <p class="t-small text-muted mb-0">{{ $order->shippingLine() }}</p>
        @if ($order->note)<p class="t-small mt-3 mb-0"><i class="bi bi-chat-left-text" aria-hidden="true"></i> {{ $order->note }}</p>@endif
      </div>
      @if (auth()->user()?->isAdmin())
        <a class="btn btn-primary w-100" href="{{ route('admin.orders.show', $order) }}"><i class="bi bi-gear" aria-hidden="true"></i> Xử lý đơn này trong trang quản trị</a>
      @endif
      @if ($order->canBeReceivedByCustomer())
        <form action="{{ route('account.orders.receive', $order) }}" method="post">
          @csrf
          <button class="btn btn-primary btn-lg w-100" type="submit" data-confirm="Bạn đã nhận được hàng?" data-confirm-text="Xác nhận bạn đã nhận đủ hàng của đơn {{ $order->order_code }}. Đơn sẽ chuyển sang Đã giao và bạn có thể đánh giá từng món." data-confirm-ok="Đã nhận đủ hàng" data-confirm-cancel="Chưa nhận" data-confirm-tone="primary" data-confirm-icon="box-seam"><i class="bi bi-box-seam" aria-hidden="true"></i> Đã nhận hàng</button>
          <p class="t-small text-muted mt-2 mb-0">Bấm khi bạn đã nhận được hàng. Sau đó bạn có thể đánh giá từng món.</p>
        </form>
      @endif
      @if ($order->canBeCancelledByCustomer())
        <form action="{{ route('account.orders.cancel', $order) }}" method="post">
          @csrf
          <button class="btn btn-danger w-100" type="submit" data-confirm="Huỷ đơn {{ $order->order_code }}?" data-confirm-text="Đơn đã huỷ thì không khôi phục được. Nếu vẫn muốn mua, bạn sẽ cần đặt lại." data-confirm-ok="Huỷ đơn" data-confirm-cancel="Giữ đơn" data-confirm-icon="x-circle">Huỷ đơn</button>
          <p class="t-small text-muted mt-2 mb-0">Chỉ huỷ được khi cửa hàng chưa xác nhận.</p>
        </form>
      @endif
    </aside>
  </div>
</div>
@endsection
