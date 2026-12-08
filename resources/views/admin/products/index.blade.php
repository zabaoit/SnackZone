@extends('layouts.admin', ['title' => 'Sản phẩm'])
@php use App\Support\Money; @endphp
@section('content')
<div class="admin-top">
  <h1>Sản phẩm</h1>
  <a class="btn btn-primary" href="{{ route('admin.products.create') }}"><i class="bi bi-plus-lg" aria-hidden="true"></i> Thêm sản phẩm</a>
</div>
<form class="filters-row" method="get" data-no-pending role="search">
  <div class="grow"><label class="visually-hidden" for="pq">Tìm sản phẩm</label><input class="form-control" id="pq" type="search" name="q" value="{{ $q }}" placeholder="Tên hoặc SKU"></div>
  <label class="visually-hidden" for="pc">Danh mục</label>
  <select class="form-select" id="pc" name="category" onchange="this.form.submit()">
    <option value="">Mọi danh mục</option>
    @foreach ($categories as $c)<option value="{{ $c->id }}" @selected($category == $c->id)>{{ $c->name }}</option>@endforeach
  </select>
  <label class="visually-hidden" for="ps">Tình trạng</label>
  <select class="form-select" id="ps" name="stock" onchange="this.form.submit()">
    <option value="">Mọi tình trạng</option>
    <option value="low" @selected($stock === 'low')>Tồn kho thấp</option>
    <option value="hidden" @selected($stock === 'hidden')>Đang ẩn</option>
  </select>
  <button class="btn btn-secondary" type="submit">Lọc</button>
</form>
<div class="table-wrap">
  <table class="table table-hover">
    <thead><tr><th>Sản phẩm</th><th>Danh mục</th><th class="text-end">Giá</th><th class="text-end">Tồn</th><th class="text-end">Đã bán</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr></thead>
    <tbody>
    @forelse ($products as $p)
      <tr>
        <td><div class="cell-product"><div class="cell-thumb">@include('partials.product-art', ['product' => $p, 'size' => 'sm'])</div><div><a href="{{ route('admin.products.edit', $p) }}">{{ $p->name }}</a><div class="t-caption text-muted">{{ $p->variant_count }} phân loại</div></div></div></td>
        <td class="t-small">{{ $p->category?->name }}</td>
        <td class="text-end mono t-small">{{ Money::vnd($p->min_price) }}@if ($p->max_price != $p->min_price)<span class="text-muted"> – {{ Money::vnd($p->max_price) }}</span>@endif</td>
        <td class="text-end mono">{{ $p->total_stock }}</td>
        <td class="text-end mono">{{ $p->sold_qty }}</td>
        <td><span class="status status--{{ $p->is_active ? 'active' : 'off' }}">{{ $p->is_active ? 'Đang bán' : 'Đang ẩn' }}</span></td>
        <td class="text-end text-nowrap">
          <a class="btn btn-ghost btn-sm" href="{{ route('admin.products.edit', $p) }}"><i class="bi bi-pencil" aria-hidden="true"></i> Sửa</a>
          <form class="d-inline" action="{{ route('admin.products.toggle', $p) }}" method="post">@csrf
            <button class="btn btn-ghost btn-sm" type="submit">{{ $p->is_active ? 'Ẩn' : 'Hiện' }}<span class="visually-hidden"> {{ $p->name }}</span></button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="7"><div class="state border-0"><i class="bi bi-box-seam" aria-hidden="true"></i><h2>Không có sản phẩm</h2><p>Không có sản phẩm nào khớp bộ lọc.</p><a class="btn btn-secondary" href="{{ route('admin.products.index') }}">Xoá bộ lọc</a></div></td></tr>
    @endforelse
    </tbody>
  </table>
</div>
{{ $products->links() }}
@endsection
