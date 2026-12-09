@extends('layouts.admin', ['title' => 'Danh mục'])
@section('content')
<div class="admin-top">
  <h1>Danh mục</h1>
  <a class="btn btn-primary" href="{{ route('admin.categories.create') }}"><i class="bi bi-plus-lg" aria-hidden="true"></i> Thêm danh mục</a>
</div>
<form class="filters-row" method="get" data-no-pending role="search">
  <div class="grow"><label class="visually-hidden" for="cq">Tìm danh mục</label><input class="form-control" id="cq" type="search" name="q" value="{{ $q }}" placeholder="Tìm theo tên"></div>
  <button class="btn btn-secondary" type="submit">Tìm</button>
</form>
<div class="table-wrap">
  <table class="table table-hover">
    <thead><tr><th>Tên</th><th>Đường dẫn</th><th>Danh mục cha</th><th class="text-end">Sản phẩm</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr></thead>
    <tbody>
    @forelse ($categories as $c)
      <tr>
        <td class="fw-semibold">@if ($c->parent_id)<span class="text-muted" aria-hidden="true">└ </span>@endif{{ $c->name }}</td>
        <td class="mono t-small text-muted">{{ $c->slug }}</td>
        <td>{{ $c->parent?->name ?? '—' }}</td>
        <td class="text-end mono">{{ $c->products_count }}</td>
        <td><span class="status status--{{ $c->is_active ? 'active' : 'off' }}">{{ $c->is_active ? 'Hiển thị' : 'Đang ẩn' }}</span></td>
        <td class="text-end text-nowrap">
          <a class="btn btn-ghost btn-sm" href="{{ route('admin.categories.edit', $c) }}"><i class="bi bi-pencil" aria-hidden="true"></i> Sửa</a>
          <form class="d-inline" action="{{ route('admin.categories.destroy', $c) }}" method="post">@csrf @method('DELETE')
            <button class="btn btn-ghost btn-sm" type="submit" data-confirm="Xoá danh mục “{{ $c->name }}”?" data-confirm-text="Danh mục sẽ bị xoá khỏi cửa hàng và không khôi phục được." data-confirm-ok="Xoá danh mục" data-confirm-icon="trash3" @disabled($c->products_count > 0) title="{{ $c->products_count ? 'Còn sản phẩm nên không xoá được' : '' }}"><i class="bi bi-trash3" aria-hidden="true"></i><span class="visually-hidden">Xoá {{ $c->name }}</span></button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="6"><div class="state border-0"><i class="bi bi-tags" aria-hidden="true"></i><h2>Không có danh mục</h2><p>{{ $q ? 'Không có danh mục nào khớp “'.$q.'”.' : 'Thêm danh mục đầu tiên để xếp sản phẩm.' }}</p></div></td></tr>
    @endforelse
    </tbody>
  </table>
</div>
{{ $categories->links() }}
@endsection
