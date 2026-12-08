@extends('layouts.shop', ['title' => 'Tất cả món'])
@php
  use App\Models\ProductVariant;
  use App\Services\CatalogService;
  use App\Support\Money;
  $currentCategory = count($filters['category']) === 1 ? $categories->firstWhere('slug', $filters['category'][0]) : null;
@endphp

@section('content')
<div class="container">
  <div class="page-head">
    <nav class="crumbs" aria-label="Đường dẫn"><a href="{{ route('home') }}">Trang chủ</a><i class="bi bi-chevron-right" aria-hidden="true"></i><span>{{ $currentCategory?->name ?? 'Tất cả món' }}</span></nav>
    <h1 class="mb-0">{{ $currentCategory?->name ?? ($filters['q'] !== '' ? 'Kết quả tìm kiếm' : 'Tất cả món') }}</h1>
    @if ($currentCategory?->description)
      <p class="text-muted mt-2 mb-0" style="max-width: 60ch">{{ $currentCategory->description }}</p>
    @endif
  </div>

  <div class="shop-layout">
    <form id="shop-filters" action="{{ route('shop.index') }}" method="get" data-no-pending>
    <div class="offcanvas-lg offcanvas-start" tabindex="-1" id="filtersPanel" aria-labelledby="filtersTitle">
      <div class="offcanvas-header">
        <h2 class="offcanvas-title h3 mb-0" id="filtersTitle">Bộ lọc</h2>
        <button type="button" class="btn btn-ghost btn-icon ms-auto" data-bs-dismiss="offcanvas" data-bs-target="#filtersPanel" aria-label="Đóng bộ lọc"><i class="bi bi-x-lg"></i></button>
      </div>
      <div class="offcanvas-body filters-panel">
        <div class="filters w-100">
          <div class="filter-group">
            <label class="form-label" for="f-q">Từ khoá</label>
            <input id="f-q" class="form-control" type="search" name="q" value="{{ $filters['q'] }}" placeholder="Tên món, vị, thành phần…">
          </div>

          <fieldset class="filter-group">
            <legend class="visually-hidden">Danh mục</legend>
            <h3 aria-hidden="true">Danh mục</h3>
            <div class="filter-list">
              @foreach ($categories as $c)
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="category[]" value="{{ $c->slug }}" id="cat-{{ $c->id }}" @checked(in_array($c->slug, $filters['category'], true))>
                  <label class="form-check-label" for="cat-{{ $c->id }}">{{ $c->name }} <span class="count">{{ $c->products_count }}</span></label>
                </div>
              @endforeach
            </div>
          </fieldset>

          <fieldset class="filter-group">
            <legend class="visually-hidden">Khoảng giá</legend>
            <h3 aria-hidden="true">Giá (đ)</h3>
            <div class="price-range">
              <label class="visually-hidden" for="f-pmin">Giá từ</label>
              <input id="f-pmin" class="form-control form-control-sm mono" type="number" inputmode="numeric" min="0" step="1000" name="price_min" value="{{ $filters['price_min'] }}" placeholder="{{ number_format($facets['price']->min ?? 0, 0, ',', '.') }}">
              <span class="text-muted">–</span>
              <label class="visually-hidden" for="f-pmax">Giá đến</label>
              <input id="f-pmax" class="form-control form-control-sm mono" type="number" inputmode="numeric" min="0" step="1000" name="price_max" value="{{ $filters['price_max'] }}" placeholder="{{ number_format($facets['price']->max ?? 0, 0, ',', '.') }}">
            </div>
            <div class="d-flex flex-wrap gap-2 mt-3">
              @foreach ([[0, 40000, 'Dưới 40k'], [40000, 80000, '40–80k'], [80000, null, 'Trên 80k']] as [$lo, $hi, $lbl])
                <button type="button" class="chip" data-price="{{ $lo }}|{{ $hi }}">{{ $lbl }}</button>
              @endforeach
            </div>
          </fieldset>

          <fieldset class="filter-group">
            <legend class="visually-hidden">Độ cay</legend>
            <h3 aria-hidden="true">Độ cay</h3>
            <div class="filter-list">
              @foreach (ProductVariant::SPICE_LEVELS as $key => $label)
                @continue(!($facets['spice'][$key] ?? 0) && !in_array($key, $filters['spice'], true))
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="spice[]" value="{{ $key }}" id="sp-{{ $key }}" aria-label="{{ $label }}" @checked(in_array($key, $filters['spice'], true))>
                  <label class="form-check-label" for="sp-{{ $key }}">@include('partials.spice', ['level' => $key]) <span class="count">{{ $facets['spice'][$key] ?? 0 }}</span></label>
                </div>
              @endforeach
            </div>
          </fieldset>

          <fieldset class="filter-group">
            <legend class="visually-hidden">Hương vị</legend>
            <h3 aria-hidden="true">Hương vị</h3>
            <div class="filter-list">
              @foreach ($facets['flavors'] as $f)
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="flavor[]" value="{{ $f->flavor }}" id="fl-{{ $loop->index }}" @checked(in_array($f->flavor, $filters['flavor'], true))>
                  <label class="form-check-label" for="fl-{{ $loop->index }}">{{ $f->flavor }} <span class="count">{{ $f->n }}</span></label>
                </div>
              @endforeach
            </div>
          </fieldset>

          <fieldset class="filter-group">
            <legend class="visually-hidden">Quy cách đóng gói</legend>
            <h3 aria-hidden="true">Đóng gói</h3>
            <div class="d-flex flex-wrap gap-2">
              @foreach (ProductVariant::PACKAGING as $key => $label)
                @continue(!($facets['packaging'][$key] ?? 0))
                <input type="checkbox" class="btn-check" name="packaging[]" value="{{ $key }}" id="pk-{{ $key }}" @checked(in_array($key, $filters['packaging'], true))>
                <label class="chip" for="pk-{{ $key }}">{{ $label }}</label>
              @endforeach
            </div>
          </fieldset>

          <fieldset class="filter-group">
            <legend class="visually-hidden">Đánh giá</legend>
            <h3 aria-hidden="true">Đánh giá</h3>
            <div class="filter-list">
              @foreach ([0 => 'Tất cả', 4 => 'Từ 4 sao', 3 => 'Từ 3 sao'] as $val => $label)
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="rating" value="{{ $val ?: '' }}" id="rt-{{ $val }}" @checked(($filters['rating'] ?? 0) === $val)>
                  <label class="form-check-label" for="rt-{{ $val }}">@if ($val)@include('partials.stars', ['rating' => $val])@endif {{ $label }}</label>
                </div>
              @endforeach
            </div>
          </fieldset>

          <div class="filter-group">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" role="switch" name="in_stock" value="1" id="f-stock" @checked($filters['in_stock'])>
              <label class="form-check-label" for="f-stock">Chỉ hiện món còn hàng</label>
            </div>
          </div>

          <noscript><button class="btn btn-primary w-100" type="submit">Áp dụng bộ lọc</button></noscript>
        </div>
      </div>
      <div class="offcanvas-footer d-lg-none">
        <a class="btn btn-secondary flex-fill" href="{{ route('shop.index') }}" data-clear-filters>Xoá lọc</a>
        <button type="button" class="btn btn-primary flex-fill" data-bs-dismiss="offcanvas" data-bs-target="#filtersPanel">Xem <span class="mono" data-total>{{ $products->total() }}</span> món</button>
      </div>
    </div>
    </form>

    <section aria-label="Danh sách sản phẩm">
      <div class="toolbar">
        <div class="d-flex align-items-center gap-3 flex-wrap">
          <button class="btn btn-secondary d-lg-none filter-toggle" type="button" data-bs-toggle="offcanvas" data-bs-target="#filtersPanel" aria-controls="filtersPanel">
            <i class="bi bi-sliders" aria-hidden="true"></i> Bộ lọc
            <span class="badge-count" data-filter-count @if (!$activeCount) hidden @endif>{{ $activeCount }}</span>
          </button>
          <div data-summary-count>@include('shop.partials.summary', ['products' => $products, 'filters' => $filters])</div>
        </div>
        <div class="d-flex gap-2 align-items-center">
          <label class="t-small text-muted text-nowrap" for="f-sort">Sắp xếp</label>
          <select id="f-sort" class="form-select form-select-sm" name="sort" form="shop-filters">
            @foreach (CatalogService::SORTS as $key => $label)
              <option value="{{ $key }}" @selected($filters['sort'] === $key)>{{ $label }}</option>
            @endforeach
          </select>
          <label class="visually-hidden" for="f-per">Số món mỗi trang</label>
          <select id="f-per" class="form-select form-select-sm" name="per_page" form="shop-filters" style="min-width: 0; width: 100px">
            @foreach (CatalogService::PER_PAGE as $n)
              <option value="{{ $n }}" @selected($filters['per_page'] === $n)>{{ $n }} món</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="results" id="results" aria-busy="false">
        @include('shop.partials.results', ['products' => $products, 'filters' => $filters])
      </div>
    </section>
  </div>
</div>

<template id="tpl-skeleton">
  <div class="p-grid" aria-hidden="true">
    @for ($i = 0; $i < 6; $i++)
      <div class="sk-card"><div class="skeleton sk-art"></div><div class="skeleton sk-line" style="width:40%"></div><div class="skeleton sk-line" style="width:80%"></div><div class="skeleton sk-line" style="width:55%"></div></div>
    @endfor
  </div>
</template>
<template id="tpl-error">
  <div class="state state--error" role="alert">
    <i class="bi bi-wifi-off" aria-hidden="true"></i>
    <h2>Chưa tải được danh sách</h2>
    <p>Kết nối bị gián đoạn hoặc máy chủ đang bận. Bộ lọc bạn chọn vẫn được giữ nguyên.</p>
    <button type="button" class="btn btn-primary" data-retry><i class="bi bi-arrow-clockwise" aria-hidden="true"></i> Thử lại</button>
  </div>
</template>
@endsection

@push('scripts')
<script src="{{ asset('js/shop.js') }}?v={{ filemtime(public_path('js/shop.js')) }}"></script>
@endpush
