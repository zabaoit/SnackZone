@extends('layouts.admin', ['title' => 'Khuyến mãi'])
@php use App\Support\Money; $states = ['running' => 'Đang chạy', 'scheduled' => 'Sắp chạy', 'expired' => 'Hết hạn', 'off' => 'Đã tắt', 'used_up' => 'Hết lượt']; @endphp
@section('content')
<div class="admin-top">
  <h1>Khuyến mãi</h1>
  <a class="btn btn-primary" href="{{ route('admin.promotions.create') }}"><i class="bi bi-plus-lg" aria-hidden="true"></i> Tạo mã</a>
</div>
<div class="table-wrap">
  <table class="table table-hover">
    <thead><tr><th>Mã</th><th>Tên</th><th class="text-end">Mức giảm</th><th class="text-end">Đơn tối thiểu</th><th>Thời gian</th><th class="text-end">Đã dùng</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr></thead>
    <tbody>
    @forelse ($promotions as $p)
      <tr>
        <td class="mono fw-semibold">{{ $p->code }}</td>
        <td>{{ $p->name }}</td>
        <td class="text-end mono">{{ $p->valueLabel() }}@if ($p->max_discount_amount)<div class="t-caption text-muted">tối đa {{ Money::vnd($p->max_discount_amount) }}</div>@endif</td>
        <td class="text-end mono">{{ Money::vnd($p->min_order_amount) }}</td>
        <td class="t-small text-nowrap">{{ $p->starts_at->format('d/m/Y') }} – {{ $p->ends_at->format('d/m/Y') }}</td>
        <td class="text-end mono">{{ $p->used_count }}{{ $p->usage_limit ? '/'.$p->usage_limit : '' }}</td>
        <td><span class="status status--{{ $p->state() }}">{{ $states[$p->state()] }}</span></td>
        <td class="text-end text-nowrap">
          <a class="btn btn-ghost btn-sm" href="{{ route('admin.promotions.edit', $p) }}"><i class="bi bi-pencil" aria-hidden="true"></i> Sửa</a>
          <form class="d-inline" action="{{ route('admin.promotions.destroy', $p) }}" method="post">@csrf @method('DELETE')
            <button class="btn btn-ghost btn-sm" type="submit" data-confirm="Xoá mã {{ $p->code }}?" data-confirm-text="Nếu mã đã có đơn sử dụng, mã sẽ chỉ bị tắt để giữ lịch sử đơn." data-confirm-ok="Xoá mã" data-confirm-icon="trash3"><i class="bi bi-trash3" aria-hidden="true"></i><span class="visually-hidden">Xoá {{ $p->code }}</span></button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="8"><div class="state border-0"><i class="bi bi-ticket-perforated" aria-hidden="true"></i><h2>Chưa có mã khuyến mãi</h2><p>Tạo mã để khách nhập ở bước thanh toán.</p></div></td></tr>
    @endforelse
    </tbody>
  </table>
</div>
{{ $promotions->links() }}
@endsection
