@extends('layouts.admin', ['title' => $product->exists ? 'Sửa sản phẩm' : 'Thêm sản phẩm'])
@php
  use App\Models\ProductVariant;
  $rows = old('variants', $product->variants->map(fn ($v) => $v->only(['id', 'sku', 'flavor', 'spice_level', 'net_weight_g', 'packaging_type', 'price', 'stock_quantity', 'low_stock_threshold', 'is_active']))->values()->all());
@endphp
@section('content')
<div class="admin-top">
  <div>
    <nav class="crumbs" aria-label="Đường dẫn"><a href="{{ route('admin.products.index') }}">Sản phẩm</a><i class="bi bi-chevron-right" aria-hidden="true"></i><span>{{ $product->exists ? $product->name : 'Mới' }}</span></nav>
    <h1>{{ $product->exists ? $product->name : 'Thêm sản phẩm' }}</h1>
  </div>
  @if ($product->exists)
    <a class="btn btn-secondary" href="{{ route('shop.show', $product) }}" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> Xem trên cửa hàng</a>
  @endif
</div>

@if ($errors->any())
  <div class="state state--error mb-4" role="alert" style="padding: var(--s-4); justify-items: start; text-align: left">
    <p class="text-body mb-0"><strong>Chưa lưu được.</strong> Kiểm tra {{ $errors->count() }} trường được đánh dấu bên dưới.</p>
  </div>
@endif

<form action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" method="post" enctype="multipart/form-data" novalidate id="product-form">
  @csrf @if ($product->exists) @method('PUT') @endif
  <div class="row g-4">
    <div class="col-xl-7 d-grid gap-4 align-content-start">
      <section class="panel form-section" aria-labelledby="basic-title">
        <h2 id="basic-title" class="h3 mb-0">Thông tin chung</h2>
        <div class="row g-3">
          <div class="col-md-8">
            <label class="form-label" for="name">Tên sản phẩm</label>
            <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $product->name) }}" required data-slug-source>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-md-4">
            <label class="form-label" for="category_id">Danh mục</label>
            <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
              <option value="">Chọn danh mục</option>
              @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->parent_id ? '— ' : '' }}{{ $c->name }}</option>@endforeach
            </select>
            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-12">
            <label class="form-label" for="slug">Đường dẫn</label>
            <div class="input-group"><span class="input-group-text mono">/san-pham/</span><input class="form-control mono @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug', $product->slug) }}" placeholder="tự tạo từ tên" data-slug-target></div>
            @error('slug')<div class="field-error">{{ $message }}</div>@enderror
          </div>
          <div class="col-12">
            <label class="form-label" for="short_description">Mô tả ngắn</label>
            <input class="form-control" id="short_description" name="short_description" maxlength="500" value="{{ old('short_description', $product->short_description) }}">
            <div class="form-text">Hiện dưới tên sản phẩm, tối đa 500 ký tự.</div>
          </div>
          <div class="col-12">
            <label class="form-label" for="description">Mô tả chi tiết</label>
            <textarea class="form-control" id="description" name="description" rows="4">{{ old('description', $product->description) }}</textarea>
          </div>
        </div>
      </section>

      <section class="panel form-section" aria-labelledby="food-title">
        <h2 id="food-title" class="h3 mb-0">Đặc điểm thực phẩm</h2>
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label" for="ingredients">Thành phần</label>
            <textarea class="form-control" id="ingredients" name="ingredients" rows="2">{{ old('ingredients', $product->ingredients) }}</textarea>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="allergens">Chất gây dị ứng</label>
            <input class="form-control" id="allergens" name="allergens" value="{{ old('allergens', $product->allergens) }}" placeholder="VD: đậu phộng, mè, gluten">
          </div>
          <div class="col-md-6">
            <label class="form-label" for="origin">Xuất xứ</label>
            <input class="form-control" id="origin" name="origin" value="{{ old('origin', $product->origin) }}">
          </div>
          <div class="col-md-6">
            <label class="form-label" for="shelf_life_days">Hạn dùng (ngày)</label>
            <input class="form-control mono @error('shelf_life_days') is-invalid @enderror" type="number" min="1" id="shelf_life_days" name="shelf_life_days" value="{{ old('shelf_life_days', $product->shelf_life_days) }}">
            @error('shelf_life_days')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="col-12">
            <label class="form-label" for="storage_instructions">Bảo quản</label>
            <textarea class="form-control" id="storage_instructions" name="storage_instructions" rows="2">{{ old('storage_instructions', $product->storage_instructions) }}</textarea>
          </div>
        </div>
      </section>
    </div>

    <div class="col-xl-5 d-grid gap-4 align-content-start">
      <section class="panel form-section" aria-labelledby="img-title">
        <h2 id="img-title" class="h3 mb-0">Ảnh</h2>
        <div class="dropzone" data-dropzone>
          <i class="bi bi-cloud-arrow-up" aria-hidden="true"></i>
          <p class="mb-0 fw-semibold">Kéo ảnh vào đây hoặc</p>
          <label class="btn btn-secondary btn-sm" for="images">Chọn ảnh</label>
          <input class="visually-hidden" type="file" id="images" name="images[]" accept="image/jpeg,image/png,image/webp" multiple>
          <p class="t-caption text-muted mb-0">JPG, PNG, WEBP · tối đa 3 MB mỗi ảnh · tối đa 8 ảnh. Ảnh đầu tiên là ảnh bìa.</p>
          <p class="field-error mb-0" data-drop-error hidden></p>
        </div>
        @error('images')<div class="field-error">{{ $message }}</div>@enderror
        @error('images.*')<div class="field-error">{{ $message }}</div>@enderror
        <div class="thumbs" data-thumbs>
          @foreach ($product->images as $img)
            <div class="thumb" data-existing>
              @if ($img->url())<img src="{{ $img->url() }}" alt="{{ $img->alt_text }}">@else<div class="p-3 t-caption text-muted">Thiếu tệp {{ basename($img->image_path) }}</div>@endif
              @if ($loop->first)<span class="tag">Bìa</span>@endif
              <input type="checkbox" class="d-none" name="remove_images[]" value="{{ $img->id }}">
              <button type="button" class="btn btn-sm" data-remove-image aria-label="Xoá ảnh {{ $loop->iteration }}" aria-pressed="false"><i class="bi bi-trash3"></i></button>
            </div>
          @endforeach
        </div>
        @if ($product->images->isEmpty())<p class="t-caption text-muted mb-0" data-no-images>Chưa có ảnh: cửa hàng sẽ hiện nhãn chữ thay ảnh.</p>@endif
      </section>

      <section class="panel" aria-labelledby="pub-title">
        <h2 id="pub-title" class="h3">Hiển thị</h2>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" @checked(old('is_active', $product->is_active))>
          <label class="form-check-label" for="is_active">Đang bán trên cửa hàng</label>
        </div>
      </section>
    </div>

    <div class="col-12">
      <section class="panel" aria-labelledby="var-title">
        <div class="panel-head">
          <h2 id="var-title" class="h3 mb-0">Phân loại (vị, độ cay, khối lượng, giá, tồn kho)</h2>
          <button type="button" class="btn btn-secondary btn-sm" data-add-variant><i class="bi bi-plus-lg" aria-hidden="true"></i> Thêm phân loại</button>
        </div>
        @error('variants')<div class="field-error mb-2">{{ $message }}</div>@enderror
        <div class="table-responsive">
          <table class="table variant-table">
            <thead><tr><th>SKU</th><th>Hương vị</th><th>Độ cay</th><th>Khối lượng (g)</th><th>Đóng gói</th><th>Giá (đ)</th><th>Tồn</th><th>Cảnh báo khi ≤</th><th>Bán</th><th><span class="visually-hidden">Xoá</span></th></tr></thead>
            <tbody data-variants>
              @foreach ($rows as $i => $v)
                @include('admin.products.variant-row', ['i' => $i, 'v' => $v])
              @endforeach
            </tbody>
          </table>
        </div>
        <p class="t-caption text-muted mb-0 mt-2">Phân loại đã có đơn hàng sẽ được ẩn thay vì xoá để giữ lịch sử đơn.</p>
      </section>
    </div>
  </div>

  <div class="sticky-actions">
    <a class="btn btn-secondary" href="{{ route('admin.products.index') }}">Huỷ</a>
    <button class="btn btn-primary" type="submit">{{ $product->exists ? 'Lưu thay đổi' : 'Thêm sản phẩm' }}</button>
  </div>
</form>

<template id="tpl-variant">@include('admin.products.variant-row', ['i' => '__i__', 'v' => ['flavor' => 'Nguyên bản', 'spice_level' => 'none', 'packaging_type' => 'bag', 'low_stock_threshold' => 10, 'is_active' => true]])</template>
@endsection
@push('scripts')<script src="{{ asset('js/admin.js') }}?v={{ filemtime(public_path('js/admin.js')) }}"></script>@endpush
