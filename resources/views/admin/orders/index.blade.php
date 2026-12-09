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
    <thead><tr><th>Mã đơn</th><th>Người nhận</th><th class="text-end">Tổng</th><th>Thanh toán</th><th>Trạng thái</th></tr></thead>
    <tbody>
    @forelse ($orders as $o)
      <tr>
        <td class="text-nowrap"><a class="mono fw-semibold" href="{{ route('admin.orders.show', $o) }}">{{ $o->order_code }}</a><div class="t-caption text-muted">{{ $o->placed_at->format('d/m/Y H:i') }}</div></td>
        <td>{{ $o->recipient_name }}<div class="t-caption text-muted mono">{{ $o->recipient_phone }}</div></td>
        <td class="text-end mono text-nowrap">{{ Money::vnd($o->grand_total) }}<div class="t-caption text-muted">{{ $o->items_count }} món</div></td>
        <td class="t-small text-nowrap">{{ $o->payment_method === 'cod' ? 'COD' : 'Chuyển khoản' }}<div><span class="status status--{{ $o->payment_status }}">{{ $o->paymentStatusLabel() }}</span></div></td>
        <td class="text-nowrap">
          <span class="status status--{{ $o->order_status }}">{{ $o->statusLabel() }}</span>
          @if ($o->order_status === 'pending')
            <form class="mt-2" action="{{ route('admin.orders.update', $o) }}" method="post">@csrf @method('PATCH')<input type="hidden" name="order_status" value="confirmed"><button class="btn btn-primary btn-sm" type="submit"><i class="bi bi-check2" aria-hidden="true"></i> Xác nhận</button></form>
          @endif
        </td>
      </tr>
    @empty
      <tr><td colspan="5"><div class="state border-0"><i class="bi bi-receipt" aria-hidden="true"></i><h2>Không có đơn nào</h2><p>Không có đơn khớp điều kiện lọc.</p></div></td></tr>
    @endforelse
    </tbody>
  </table>
</div>
{{ $orders->links() }}
@endsection
