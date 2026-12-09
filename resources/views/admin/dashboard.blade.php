@extends('layouts.admin', ['title' => 'Thống kê'])
@php
  use App\Support\Money;
  $maxRev = max(1, $series->max('revenue'));
  $maxQty = max(1, (int) $bestSellers->max('qty'));
  $period = $month ? 'tháng '.$month.'/'.$year : 'năm '.$year;
@endphp
@section('content')
<div class="admin-top">
  <h1>Thống kê</h1>
  <form class="d-flex gap-2 align-items-center" method="get" data-no-pending>
    <label class="visually-hidden" for="d-month">Tháng</label>
    <select class="form-select form-select-sm" id="d-month" name="month" onchange="this.form.submit()">
      <option value="">Cả năm</option>
      @for ($m = 1; $m <= 12; $m++)<option value="{{ $m }}" @selected($month === $m)>Tháng {{ $m }}</option>@endfor
    </select>
    <label class="visually-hidden" for="d-year">Năm</label>
    <select class="form-select form-select-sm" id="d-year" name="year" onchange="this.form.submit()">
      @foreach ($years as $y)<option value="{{ $y }}" @selected($year == $y)>{{ $y }}</option>@endforeach
    </select>
    <noscript><button class="btn btn-secondary btn-sm">Xem</button></noscript>
  </form>
</div>

<div class="kpis">
  <div class="kpi"><span class="kpi-label"><i class="bi bi-cash-stack" aria-hidden="true"></i> Doanh thu {{ $period }}</span><span class="kpi-value">{{ Money::vnd($kpi->revenue) }}</span><span class="kpi-sub">Đã thu tiền · đang chờ thu <strong class="mono">{{ Money::vnd($kpi->awaiting) }}</strong> ({{ $kpi->awaiting_orders }} đơn)</span></div>
  <div class="kpi"><span class="kpi-label"><i class="bi bi-receipt" aria-hidden="true"></i> Đơn hàng</span><span class="kpi-value">{{ $kpi->orders }}</span><span class="kpi-sub">Không tính đơn huỷ · TB {{ Money::vnd($kpi->aov) }}/đơn đã thu</span></div>
  <div class="kpi"><span class="kpi-label"><i class="bi bi-hourglass-split" aria-hidden="true"></i> Đơn chờ xác nhận</span><span class="kpi-value">{{ $kpi->pending }}</span><a class="kpi-sub" href="{{ route('admin.orders.index', ['status' => 'pending']) }}">Xử lý ngay</a></div>
  <div class="kpi"><span class="kpi-label"><i class="bi bi-person-plus" aria-hidden="true"></i> Thành viên mới</span><span class="kpi-value">{{ $kpi->customers }}</span><span class="kpi-sub">{{ $kpi->pendingReviews }} đánh giá chờ duyệt · <a href="{{ route('admin.reviews.index') }}">Duyệt</a></span></div>
</div>

<div class="dash-grid">
  <section class="panel" aria-labelledby="rev-title">
    <div class="panel-head"><h2 id="rev-title">Doanh thu theo tháng, {{ $year }}</h2><span class="t-small text-muted">Chỉ tính đơn đã thu tiền · rê chuột lên cột để xem số</span></div>
    <div class="bars" role="list">
      @foreach ($series as $s)
        <div role="listitem" @class(['b', 'is-current' => $month === $s['m']]) tabindex="0" aria-label="Tháng {{ $s['m'] }}: {{ Money::vnd($s['revenue']) }}, {{ $s['orders'] }} đơn">
          <div class="col"><i style="height: {{ round($s['revenue'] / $maxRev * 100, 1) }}%; animation-delay: {{ $loop->index * 30 }}ms"></i><span class="val">{{ $s['revenue'] ? number_format($s['revenue'] / 1000, 0, ',', '.').'k' : '0' }}</span></div>
          <span class="m">T{{ $s['m'] }}</span>
        </div>
      @endforeach
    </div>
  </section>

  <section class="panel" aria-labelledby="best-title">
    <div class="panel-head"><h2 id="best-title">Bán chạy {{ $period }}</h2></div>
    @if ($bestSellers->isEmpty())
      <p class="text-muted t-small mb-0">Chưa có đơn nào trong {{ $period }}.</p>
    @else
      <ol class="rank-list">
        @foreach ($bestSellers as $b)
          <li><a href="{{ route('shop.show', $b->slug) }}" target="_blank" rel="noopener">{{ $b->name }}</a><span class="mono t-small">{{ $b->qty }} gói</span><span class="meter" aria-hidden="true"><i style="width: {{ round($b->qty / $maxQty * 100) }}%"></i></span></li>
        @endforeach
      </ol>
    @endif
  </section>

  <section class="panel" aria-labelledby="low-title">
    <div class="panel-head"><h2 id="low-title">Tồn kho thấp</h2><a class="t-small" href="{{ route('admin.products.index', ['stock' => 'low']) }}">Xem tất cả</a></div>
    @if ($lowStock->isEmpty())
      <p class="text-muted t-small mb-0"><i class="bi bi-check-circle" aria-hidden="true"></i> Mọi phân loại đều trên ngưỡng cảnh báo.</p>
    @else
      <div class="table-responsive"><table class="table">
        <thead><tr><th>Sản phẩm</th><th>SKU</th><th class="text-end">Còn</th></tr></thead>
        <tbody>
        @foreach ($lowStock as $v)
          <tr>
            <td><a href="{{ route('admin.products.edit', $v->product) }}">{{ $v->product->name }}</a><div class="t-caption text-muted">{{ $v->label() }}</div></td>
            <td class="mono t-small">{{ $v->sku }}</td>
            <td class="text-end">@if ($v->stock_quantity === 0)<span class="status status--cancelled">Hết</span>@else<span class="status status--pending">{{ $v->stock_quantity }}</span>@endif</td>
          </tr>
        @endforeach
        </tbody>
      </table></div>
    @endif
  </section>

  <section class="panel" aria-labelledby="unsold-title">
    <div class="panel-head"><h2 id="unsold-title">Chưa bán được trong {{ $period }}</h2></div>
    @if ($unsold->isEmpty())
      <p class="text-muted t-small mb-0">Món nào cũng đã có đơn.</p>
    @else
      <ul class="list-unstyled d-grid gap-2 mb-0 t-small">
        @foreach ($unsold as $p)
          <li class="d-flex justify-content-between gap-2"><a href="{{ route('admin.products.edit', $p) }}">{{ $p->name }}</a><span class="mono text-muted">tồn {{ $p->total_stock }}</span></li>
        @endforeach
      </ul>
    @endif
  </section>

  <section class="panel" aria-labelledby="rated-title">
    <div class="panel-head"><h2 id="rated-title">Được đánh giá cao</h2></div>
    @if ($topRated->isEmpty())
      <p class="text-muted t-small mb-0">Chưa có đánh giá được duyệt.</p>
    @else
      <ul class="list-unstyled d-grid gap-2 mb-0 t-small">
        @foreach ($topRated as $p)
          <li class="d-flex justify-content-between gap-2 align-items-center"><a href="{{ route('shop.show', $p) }}" target="_blank" rel="noopener">{{ $p->name }}</a><span class="rating">@include('partials.stars', ['rating' => $p->avg_rating])<strong>{{ number_format($p->avg_rating, 1, ',', '') }}</strong>({{ $p->review_count }})</span></li>
        @endforeach
      </ul>
    @endif
  </section>

  <section class="panel" aria-labelledby="recent-title">
    <div class="panel-head"><h2 id="recent-title">Đơn mới nhất</h2><a class="t-small" href="{{ route('admin.orders.index') }}">Tất cả đơn</a></div>
    <ul class="list-unstyled d-grid gap-3 mb-0 t-small">
      @forelse ($recentOrders as $o)
        <li class="d-flex justify-content-between gap-2 align-items-center flex-wrap">
          <span><a class="mono fw-semibold" href="{{ route('admin.orders.show', $o) }}">{{ $o->order_code }}</a><span class="text-muted d-block">{{ $o->recipient_name }} · {{ $o->placed_at->format('d/m H:i') }}</span></span>
          <span class="d-flex gap-2 align-items-center"><span class="mono">{{ Money::vnd($o->grand_total) }}</span><span class="status status--{{ $o->order_status }}">{{ $o->statusLabel() }}</span></span>
        </li>
      @empty
        <li class="text-muted">Chưa có đơn hàng.</li>
      @endforelse
    </ul>
  </section>
</div>
@endsection
