@extends('layouts.shop', ['title' => 'Đơn hàng của tôi'])
@php use App\Support\Money; use App\Models\Order; @endphp
@section('content')
<div class="container">
  <div class="page-head"><h1 class="mb-0">Đơn hàng của tôi</h1></div>
  <nav class="tabs-line" aria-label="Lọc theo trạng thái">
    <a href="{{ route('account.orders') }}" @class(['active' => !$status]) @if (!$status) aria-current="page" @endif>Tất cả <span class="n">{{ $counts->sum() }}</span></a>
    @foreach (Order::STATUSES as $key => $label)
      <a href="{{ route('account.orders', ['status' => $key]) }}" @class(['active' => $status === $key]) @if ($status === $key) aria-current="page" @endif>{{ $label }} <span class="n">{{ $counts[$key] ?? 0 }}</span></a>
    @endforeach
  </nav>

  @forelse ($orders as $order)
    <article class="order-card">
      <div class="order-card-head">
        <div class="d-flex flex-wrap align-items-center gap-3">
          <a class="order-code" href="{{ route('account.orders.show', $order) }}">{{ $order->order_code }}</a>
          <span class="t-small text-muted">{{ $order->placed_at->format('d/m/Y H:i') }}</span>
        </div>
        <span class="status status--{{ $order->order_status }}">{{ $order->statusLabel() }}</span>
      </div>
      <p class="t-small mb-0 text-muted">{{ $order->items->take(3)->pluck('product_name_snapshot')->implode(', ') }}@if ($order->items_count > 3) và {{ $order->items_count - 3 }} món khác @endif</p>
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="t-small">{{ $order->items_count }} món · <strong class="mono">{{ Money::vnd($order->grand_total) }}</strong></span>
        <a class="btn btn-secondary btn-sm" href="{{ route('account.orders.show', $order) }}">Xem chi tiết</a>
      </div>
    </article>
  @empty
    <div class="state">
      <i class="bi bi-receipt" aria-hidden="true"></i>
      <h2>{{ $status ? 'Không có đơn ở trạng thái này' : 'Bạn chưa có đơn hàng nào' }}</h2>
      <p>{{ $status ? 'Chọn “Tất cả” để xem mọi đơn.' : 'Đơn bạn đặt sẽ hiện ở đây để theo dõi và đánh giá.' }}</p>
      <a class="btn btn-primary" href="{{ route('shop.index') }}">Đi chọn món</a>
    </div>
  @endforelse
  {{ $orders->links() }}
</div>
@endsection
