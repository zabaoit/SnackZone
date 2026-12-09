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
    @php
      $stepLabels = ['confirmed' => ['Xác nhận đơn', 'bi-check2-circle'], 'shipping' => ['Giao cho đơn vị vận chuyển', 'bi-truck'], 'delivered' => ['Khách đã nhận hàng', 'bi-box-seam']];
      $forward = collect($next)->reject(fn ($s) => $s === 'cancelled')->first();
    @endphp
    <section class="panel" aria-labelledby="flow-title">
      <h2 id="flow-title">Xử lý đơn</h2>
      @if ($forward)
        <p class="t-small text-muted mb-3">Hiện tại: <strong>{{ $order->statusLabel() }}</strong>. Bước tiếp theo là “{{ Order::STATUSES[$forward] }}”.</p>
        @if ($order->payment_method === 'bank_transfer' && $order->payment_status === 'unpaid')
          <div class="admin-note mb-3" role="note"><i class="bi bi-exclamation-circle" aria-hidden="true"></i><span>Khách chọn chuyển khoản nhưng chưa nhận được tiền. Kiểm tra ngân hàng có khoản <strong class="mono">{{ Money::vnd($order->grand_total) }}</strong>, nội dung <strong class="mono">{{ $order->order_code }}</strong>, rồi đổi “Thanh toán” bên dưới thành “Đã thanh toán” trước khi xác nhận đơn.</span></div>
        @endif
        <form action="{{ route('admin.orders.update', $order) }}" method="post" class="mb-2">
          @csrf @method('PATCH')
          <input type="hidden" name="order_status" value="{{ $forward }}">
          <button class="btn btn-primary btn-lg w-100" type="submit"><i class="bi {{ $stepLabels[$forward][1] }}" aria-hidden="true"></i> {{ $stepLabels[$forward][0] }}</button>
        </form>
      @else
        <p class="t-small text-muted mb-0">Đơn đã {{ mb_strtolower($order->statusLabel()) }}, không đổi trạng thái được nữa.</p>
      @endif
      @if (in_array('cancelled', $next, true))
        <form action="{{ route('admin.orders.update', $order) }}" method="post">
          @csrf @method('PATCH')
          <input type="hidden" name="order_status" value="cancelled">
          <button class="btn btn-secondary w-100 text-danger" type="submit" data-confirm="Huỷ đơn {{ $order->order_code }}?" data-confirm-text="Hàng trong đơn sẽ được trả về kho. Đơn đã huỷ thì không khôi phục được." data-confirm-ok="Huỷ đơn" data-confirm-cancel="Giữ đơn" data-confirm-icon="x-circle"><i class="bi bi-x-circle" aria-hidden="true"></i> Huỷ đơn</button>
        </form>
        <p class="t-caption text-muted mt-2 mb-0">Huỷ đơn sẽ trả hàng về kho. Đơn COD chuyển sang “Đã giao” sẽ tự ghi nhận đã thanh toán.</p>
      @endif
    </section>
    <form class="panel" action="{{ route('admin.orders.update', $order) }}" method="post">
      @csrf @method('PATCH')
      <h2>Thanh toán</h2>
      <label class="form-label" for="ps">{{ $order->paymentMethodLabel() }}</label>
      <div class="d-flex gap-2">
        <select class="form-select" id="ps" name="payment_status">
          @foreach (Order::PAYMENT_STATUSES as $k => $l)<option value="{{ $k }}" @selected($order->payment_status === $k)>{{ $l }}</option>@endforeach
        </select>
        <button class="btn btn-secondary" type="submit">Lưu</button>
      </div>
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
