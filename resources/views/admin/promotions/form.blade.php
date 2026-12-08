@extends('layouts.admin', ['title' => $promotion->exists ? 'Sửa khuyến mãi' : 'Tạo khuyến mãi'])
@section('content')
<div class="admin-top">
  <div>
    <nav class="crumbs" aria-label="Đường dẫn"><a href="{{ route('admin.promotions.index') }}">Khuyến mãi</a><i class="bi bi-chevron-right" aria-hidden="true"></i><span>{{ $promotion->exists ? $promotion->code : 'Mới' }}</span></nav>
    <h1>{{ $promotion->exists ? 'Sửa mã '.$promotion->code : 'Tạo mã khuyến mãi' }}</h1>
  </div>
</div>
<form class="panel" style="max-width: 820px" action="{{ $promotion->exists ? route('admin.promotions.update', $promotion) : route('admin.promotions.store') }}" method="post" novalidate>
  @csrf @if ($promotion->exists) @method('PUT') @endif
  <div class="row g-3">
    <div class="col-md-4">
      <label class="form-label" for="code">Mã</label>
      <input class="form-control mono text-uppercase @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code', $promotion->code) }}" required>
      @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-8">
      <label class="form-label" for="name">Tên chương trình</label>
      <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $promotion->name) }}" required>
      @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
      <label class="form-label" for="description">Mô tả</label>
      <textarea class="form-control" id="description" name="description" rows="2">{{ old('description', $promotion->description) }}</textarea>
    </div>
    <div class="col-md-4">
      <label class="form-label" for="discount_type">Kiểu giảm</label>
      <select class="form-select" id="discount_type" name="discount_type">
        <option value="percent" @selected(old('discount_type', $promotion->discount_type) === 'percent')>Theo phần trăm</option>
        <option value="fixed" @selected(old('discount_type', $promotion->discount_type) === 'fixed')>Số tiền cố định</option>
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label" for="discount_value">Mức giảm <span class="text-muted fw-normal" data-unit>({{ old('discount_type', $promotion->discount_type) === 'fixed' ? 'đ' : '%' }})</span></label>
      <input class="form-control mono @error('discount_value') is-invalid @enderror" type="number" step="0.01" min="0" id="discount_value" name="discount_value" value="{{ old('discount_value', $promotion->discount_value) }}" required>
      @error('discount_value')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
      <label class="form-label" for="max_discount_amount">Giảm tối đa (đ)</label>
      <input class="form-control mono @error('max_discount_amount') is-invalid @enderror" type="number" min="0" id="max_discount_amount" name="max_discount_amount" value="{{ old('max_discount_amount', $promotion->max_discount_amount) }}" placeholder="Không giới hạn">
      @error('max_discount_amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
      <label class="form-label" for="min_order_amount">Đơn tối thiểu (đ)</label>
      <input class="form-control mono @error('min_order_amount') is-invalid @enderror" type="number" min="0" id="min_order_amount" name="min_order_amount" value="{{ old('min_order_amount', $promotion->min_order_amount) }}" required>
      @error('min_order_amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
      <label class="form-label" for="usage_limit">Số lượt dùng tối đa</label>
      <input class="form-control mono @error('usage_limit') is-invalid @enderror" type="number" min="1" id="usage_limit" name="usage_limit" value="{{ old('usage_limit', $promotion->usage_limit) }}" placeholder="Không giới hạn">
      @error('usage_limit')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 d-flex align-items-end">
      <div class="form-check form-switch mb-2">
        <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" @checked(old('is_active', $promotion->is_active))>
        <label class="form-check-label" for="is_active">Bật mã</label>
      </div>
    </div>
    <div class="col-md-6">
      <label class="form-label" for="starts_at">Bắt đầu</label>
      <input class="form-control @error('starts_at') is-invalid @enderror" type="datetime-local" id="starts_at" name="starts_at" value="{{ old('starts_at', $promotion->starts_at?->format('Y-m-d\TH:i')) }}" required>
      @error('starts_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
      <label class="form-label" for="ends_at">Kết thúc</label>
      <input class="form-control @error('ends_at') is-invalid @enderror" type="datetime-local" id="ends_at" name="ends_at" value="{{ old('ends_at', $promotion->ends_at?->format('Y-m-d\TH:i')) }}" required>
      @error('ends_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
  </div>
  <div class="d-flex gap-2 justify-content-end mt-4">
    <a class="btn btn-secondary" href="{{ route('admin.promotions.index') }}">Huỷ</a>
    <button class="btn btn-primary" type="submit">{{ $promotion->exists ? 'Lưu thay đổi' : 'Tạo mã' }}</button>
  </div>
</form>
@endsection
@push('scripts')
<script>$('#discount_type').on('change', function () { $('[data-unit]').text(this.value === 'fixed' ? '(đ)' : '(%)'); });</script>
@endpush
