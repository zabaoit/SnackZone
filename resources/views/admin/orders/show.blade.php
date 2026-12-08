@extends('layouts.admin', ['title' => 'Đơn '.$order->order_code])
@php use App\Support\Money; use App\Models\Order; $next = Order::FLOW[$order->order_status]; @endphp
@section('content')
<div class="admin-top">
  <div>
    <nav class="crumbs" aria-label="Đường dẫn"><a href="{{ route('admin.orders.index') }}">Đơn hàng</a><i class="bi bi-chevron-right" aria-hidden="true"></i><span class="mono">{{ $order->order_code }}</span></nav>
    <h1 class="d-flex flex-wrap gap-3 align-items-center"><span class="mono" style="font-size: 0.85em">{{ $order->order_code }}</span> <span class="status status--{{ $order->order_status }}">{{ $order->statusLabel() }}</span></h1>
    <p class="t-small text-muted mb-0">Đặt lúc {{ $order->placed_at->format('H:i d/m/Y') }}@if ($order->delivered_at) · giao {{ $order->delivered_at->format('H:i d/m/Y') }}@endif @if ($order->cancelled_at) · huỷ {{ $order->cancelled_at->format('H:i d/m/Y') }}@endif</p>
  </div>
</div>
<div class="cart-grid">
  <section class="panel" aria-labelledby="it-title">
    <h2 id="it-title">Sản phẩm</h2>
    <div class="table-responsive"><table class="table">
      <thead><tr><th>Sản phẩm</th><th>SKU</th><th class="text-end">Đơn giá</th><th class="text-end">SL</th><th class="text-end">Thành tiền</th></tr></thead>
      <tbody>
      @foreach ($order->items as $it)
        <tr><td>{{ $it->product_name_snapshot }}<div class="t-caption text-muted">{{ $it->variant_label_snapshot }}</div></td><td class="mono t-small">{{ $it->sku_snapshot }}</td><td class="text-end mono">{{ Money::vnd($it->unit_price) }}</td><td class="text-end mono">{{ $it->quantity }}</td><td class="text-end mono">{{ Money::vnd($it->line_total) }}</td></tr>
      @endforeach
      </tbody>
    </table></div>
    <dl class="sum-rows mt-3 ms-auto" style="max-width: 340px">
      <div><dt>Tiền hàng</dt><dd>{{ Money::vnd($order->subtotal) }}</dd></div>
      @if ($order->discount_amount)<div><dt>Giảm ({{ $order->promotion_code_snapshot }})</dt><dd>−{{ Money::vnd($order->discount_amount) }}</dd></div>@endif
      <div><dt>Phí giao</dt><dd>{{ Money::vnd($order->shipping_fee) }}</dd></div>
      <div class="sum-total"><dt>Tổng</dt><dd>{{ Money::vnd($order->grand_total) }}</dd></div>
    </dl>
  </section>
  <aside class="summary d-grid gap-4">
    <form class="panel" action="{{ route('admin.orders.update', $order) }}" method="post">
      @csrf @method('PATCH')
      <h2>Xử lý đơn</h2>
      <label class="form-label" for="os">Trạng thái đơn</label>
      <select class="form-select mb-3" id="os" name="order_status" @disabled(empty($next))>
        <option value="{{ $order->order_status }}" selected>{{ $order->statusLabel() }} (hiện tại)</option>
        @foreach ($next as $st)<option value="{{ $st }}">→ {{ Order::STATUSES[$st] }}</option>@endforeach
      </select>
      @if (empty($next))<input type="hidden" name="order_status" value="{{ $order->order_status }}"><p class="t-small text-muted">Đơn đã kết thúc, không đổi trạng thái được nữa.</p>@endif
      <label class="form-label" for="ps">Thanh toán ({{ $order->paymentMethodLabel() }})</label>
      <select class="form-select mb-2" id="ps" name="payment_status">
        @foreach (Order::PAYMENT_STATUSES as $k => $l)<option value="{{ $k }}" @selected($order->payment_status === $k)>{{ $l }}</option>@endforeach
      </select>
      <p class="t-caption text-muted">Huỷ đơn sẽ trả hàng về kho. Đơn COD chuyển sang “Đã giao” sẽ tự ghi nhận đã thanh toán.</p>
      <button class="btn btn-primary w-100" type="submit">Cập nhật đơn</button>
    </form>
    <div class="panel">
      <h2>Khách hàng</h2>
      <p class="mb-1 fw-semibold">{{ $order->recipient_name }} · <span class="mono">{{ $order->recipient_phone }}</span></p>
      <p class="t-small text-muted">{{ $order->shippingLine() }}</p>
      <p class="t-small mb-0">Tài khoản: {{ $order->user?->full_name }} ({{ $order->user?->email }})</p>
      @if ($order->note)<p class="t-small mt-3 mb-0"><i class="bi bi-chat-left-text" aria-hidden="true"></i> {{ $order->note }}</p>@endif
    </div>
  </aside>
</div>
@endsection
