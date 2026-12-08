@extends('layouts.admin', ['title' => 'Đơn hàng'])
@php use App\Support\Money; use App\Models\Order; @endphp
@section('content')
<div class="admin-top"><h1>Đơn hàng</h1></div>
<nav class="tabs-line" aria-label="Lọc theo trạng thái">
  <a href="{{ route('admin.orders.index', request()->except(['status', 'page'])) }}" @class(['active' => !$status])>Tất cả <span class="n">{{ $counts->sum() }}</span></a>
  @foreach (Order::STATUSES as $key => $label)
    <a href="{{ route('admin.orders.index', array_merge(request()->except(['page']), ['status' => $key])) }}" @class(['active' => $status === $key])>{{ $label }} <span class="n">{{ $counts[$key] ?? 0 }}</span></a>
  @endforeach
</nav>
<form class="filters-row" method="get" data-no-pending role="search">
  @if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif
  <div class="grow"><label class="form-label" for="oq">Tìm</label><input class="form-control" id="oq" type="search" name="q" value="{{ $q }}" placeholder="Mã đơn, tên hoặc SĐT người nhận"></div>
  <div><label class="form-label" for="of">Từ ngày</label><input class="form-control" id="of" type="date" name="from" value="{{ request('from') }}"></div>
  <div><label class="form-label" for="ot">Đến ngày</label><input class="form-control" id="ot" type="date" name="to" value="{{ request('to') }}"></div>
  <button class="btn btn-secondary" type="submit">Lọc</button>
</form>
<div class="table-wrap">
  <table class="table table-hover">
    <thead><tr><th>Mã đơn</th><th>Ngày đặt</th><th>Người nhận</th><th class="text-end">Món</th><th class="text-end">Tổng</th><th>Thanh toán</th><th>Trạng thái</th></tr></thead>
    <tbody>
    @forelse ($orders as $o)
      <tr>
        <td><a class="mono fw-semibold" href="{{ route('admin.orders.show', $o) }}">{{ $o->order_code }}</a></td>
        <td class="t-small text-nowrap">{{ $o->placed_at->format('d/m/Y H:i') }}</td>
        <td>{{ $o->recipient_name }}<div class="t-caption text-muted mono">{{ $o->recipient_phone }}</div></td>
        <td class="text-end mono">{{ $o->items_count }}</td>
        <td class="text-end mono">{{ Money::vnd($o->grand_total) }}</td>
        <td class="t-small">{{ $o->payment_method === 'cod' ? 'COD' : 'Chuyển khoản' }} · <span class="status status--{{ $o->payment_status }}">{{ $o->paymentStatusLabel() }}</span></td>
        <td><span class="status status--{{ $o->order_status }}">{{ $o->statusLabel() }}</span></td>
      </tr>
    @empty
      <tr><td colspan="7"><div class="state border-0"><i class="bi bi-receipt" aria-hidden="true"></i><h2>Không có đơn nào</h2><p>Không có đơn khớp điều kiện lọc.</p></div></td></tr>
    @endforelse
    </tbody>
  </table>
</div>
{{ $orders->links() }}
@endsection
