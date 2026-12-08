@extends('layouts.admin', ['title' => $category->exists ? 'Sửa danh mục' : 'Thêm danh mục'])
@section('content')
<div class="admin-top">
  <div>
    <nav class="crumbs" aria-label="Đường dẫn"><a href="{{ route('admin.categories.index') }}">Danh mục</a><i class="bi bi-chevron-right" aria-hidden="true"></i><span>{{ $category->exists ? $category->name : 'Mới' }}</span></nav>
    <h1>{{ $category->exists ? 'Sửa danh mục' : 'Thêm danh mục' }}</h1>
  </div>
</div>
<form class="panel" style="max-width: 720px" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="post" novalidate>
  @csrf @if ($category->exists) @method('PUT') @endif
  <div class="form-section">
    <div>
      <label class="form-label" for="name">Tên danh mục</label>
      <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $category->name) }}" required data-slug-source>
      @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="form-label" for="slug">Đường dẫn</label>
      <div class="input-group"><span class="input-group-text mono">/san-pham?category=</span><input class="form-control mono @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug', $category->slug) }}" placeholder="tự tạo từ tên" data-slug-target></div>
      @error('slug')<div class="field-error">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="form-label" for="parent_id">Danh mục cha</label>
      <select class="form-select @error('parent_id') is-invalid @enderror" id="parent_id" name="parent_id">
        <option value="">Không có (danh mục gốc)</option>
        @foreach ($parents as $p)<option value="{{ $p->id }}" @selected(old('parent_id', $category->parent_id) == $p->id)>{{ $p->name }}</option>@endforeach
      </select>
      @error('parent_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="form-label" for="description">Mô tả</label>
      <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $category->description) }}</textarea>
    </div>
    <div class="form-check form-switch">
      <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" @checked(old('is_active', $category->is_active))>
      <label class="form-check-label" for="is_active">Hiển thị trên cửa hàng</label>
    </div>
  </div>
  <div class="d-flex gap-2 justify-content-end mt-4">
    <a class="btn btn-secondary" href="{{ route('admin.categories.index') }}">Huỷ</a>
    <button class="btn btn-primary" type="submit">{{ $category->exists ? 'Lưu thay đổi' : 'Thêm danh mục' }}</button>
  </div>
</form>
@endsection
@push('scripts')<script src="{{ asset('js/admin.js') }}?v={{ filemtime(public_path('js/admin.js')) }}"></script>@endpush
