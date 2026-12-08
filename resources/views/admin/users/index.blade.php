@extends('layouts.admin', ['title' => 'Thành viên'])
@php use App\Support\Money; @endphp
@section('content')
<div class="admin-top"><h1>Thành viên</h1></div>
<form class="filters-row" method="get" data-no-pending role="search">
  <div class="grow"><label class="visually-hidden" for="uq">Tìm</label><input class="form-control" id="uq" type="search" name="q" value="{{ $q }}" placeholder="Tên, email hoặc SĐT"></div>
  <label class="visually-hidden" for="ur">Vai trò</label>
  <select class="form-select" id="ur" name="role" onchange="this.form.submit()"><option value="">Mọi vai trò</option><option value="customer" @selected($role === 'customer')>Khách hàng</option><option value="admin" @selected($role === 'admin')>Quản trị</option></select>
  <label class="visually-hidden" for="us">Trạng thái</label>
  <select class="form-select" id="us" name="status" onchange="this.form.submit()"><option value="">Mọi trạng thái</option><option value="active" @selected($status === 'active')>Đang hoạt động</option><option value="blocked" @selected($status === 'blocked')>Đã khoá</option></select>
  <button class="btn btn-secondary" type="submit">Lọc</button>
</form>
<div class="table-wrap">
  <table class="table table-hover">
    <thead><tr><th>Thành viên</th><th>Liên hệ</th><th>Ngày tham gia</th><th class="text-end">Đơn</th><th class="text-end">Đã chi</th><th>Vai trò & trạng thái</th></tr></thead>
    <tbody>
    @forelse ($users as $u)
      <tr>
        <td><div class="d-flex gap-2 align-items-center"><span class="avatar-chip" aria-hidden="true">{{ $u->initial() }}</span><span class="fw-semibold">{{ $u->full_name }}</span></div></td>
        <td class="t-small">{{ $u->email }}<div class="mono text-muted">{{ $u->phone ?? '—' }}</div></td>
        <td class="t-small">{{ $u->created_at?->format('d/m/Y') }}</td>
        <td class="text-end mono">{{ $u->orders_count }}</td>
        <td class="text-end mono">{{ Money::vnd($u->spent ?? 0) }}</td>
        <td>
          <form class="d-flex gap-2 align-items-center" action="{{ route('admin.users.update', $u) }}" method="post">
            @csrf @method('PATCH')
            <label class="visually-hidden" for="r{{ $u->id }}">Vai trò của {{ $u->full_name }}</label>
            <select class="form-select form-select-sm" id="r{{ $u->id }}" name="role" style="width: auto"><option value="customer" @selected($u->role === 'customer')>Khách hàng</option><option value="admin" @selected($u->role === 'admin')>Quản trị</option></select>
            <label class="visually-hidden" for="s{{ $u->id }}">Trạng thái của {{ $u->full_name }}</label>
            <select class="form-select form-select-sm" id="s{{ $u->id }}" name="status" style="width: auto"><option value="active" @selected($u->status === 'active')>Hoạt động</option><option value="blocked" @selected($u->status === 'blocked')>Khoá</option></select>
            <button class="btn btn-secondary btn-sm" type="submit">Lưu</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="6"><div class="state border-0"><i class="bi bi-people" aria-hidden="true"></i><h2>Không có thành viên</h2><p>Không có ai khớp bộ lọc.</p></div></td></tr>
    @endforelse
    </tbody>
  </table>
</div>
{{ $users->links() }}
@endsection
