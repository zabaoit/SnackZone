@extends('layouts.admin', ['title' => 'Đánh giá'])
@php use App\Models\Review; @endphp
@section('content')
<div class="admin-top"><h1>Đánh giá</h1></div>
<nav class="tabs-line" aria-label="Lọc theo trạng thái">
  @foreach (Review::STATUSES as $key => $label)
    <a href="{{ route('admin.reviews.index', ['status' => $key]) }}" @class(['active' => $status === $key])>{{ $label }} <span class="n" data-count="{{ $key }}">{{ $counts[$key] ?? 0 }}</span></a>
  @endforeach
</nav>
<div class="d-grid gap-3" data-review-list>
  @foreach ($reviews as $r)
    <article class="panel" data-review="{{ $r->id }}">
      <div class="d-flex flex-wrap justify-content-between gap-3">
        <div>
          <a class="fw-semibold" href="{{ route('shop.show', $r->product) }}" target="_blank" rel="noopener">{{ $r->product?->name }}</a>
          <div class="t-caption text-muted">{{ $r->orderItem?->variant_label_snapshot }} · {{ $r->user?->full_name }} · {{ $r->created_at->format('d/m/Y H:i') }}</div>
        </div>
        <span class="d-flex align-items-center gap-2">@include('partials.stars', ['rating' => $r->rating])<span class="mono t-small">{{ $r->rating }}/5</span></span>
      </div>
      <p class="mt-2 mb-3">{{ $r->comment ?: 'Không có nhận xét.' }}</p>
      <div class="d-flex gap-2 align-items-center flex-wrap">
        <span class="status status--{{ $r->status }}" data-status>{{ Review::STATUSES[$r->status] }}</span>
        <span class="ms-auto d-flex gap-2">
          @foreach (['approved' => ['Duyệt', 'bi-check-lg', 'btn-primary'], 'rejected' => ['Từ chối', 'bi-x-lg', 'btn-secondary']] as $st => [$lbl, $ic, $cls])
            @continue($r->status === $st)
            <form action="{{ route('admin.reviews.update', $r) }}" method="post" data-moderate>@csrf @method('PATCH')<input type="hidden" name="status" value="{{ $st }}"><button class="btn {{ $cls }} btn-sm" type="submit"><i class="bi {{ $ic }}" aria-hidden="true"></i> {{ $lbl }}</button></form>
          @endforeach
        </span>
      </div>
    </article>
  @endforeach
  <div class="state" data-empty-state @if ($reviews->count()) hidden @endif><i class="bi bi-star" aria-hidden="true"></i><h2>Không có đánh giá {{ mb_strtolower(Review::STATUSES[$status]) }}</h2><p>{{ $status === 'pending' ? 'Đánh giá mới của khách sẽ xuất hiện ở đây để duyệt.' : 'Chọn tab khác để xem.' }}</p></div>
</div>
{{ $reviews->links() }}
@endsection
@push('scripts')
<script>
(function ($) {
  $(document).on('submit', '[data-moderate]', function (e) {
    e.preventDefault();
    var $f = $(this), $card = $f.closest('[data-review]'), $btn = $f.find('button');
    TV.setPending($btn, true);
    $.post($f.attr('action'), $f.serialize())
      .done(function (res) {
        TV.toast('Đã chuyển đánh giá sang “' + res.label + '”.', 'success');
        var from = @json($status), $from = $('[data-count="' + from + '"]'), $to = $('[data-count="' + res.status + '"]');
        $from.text(Math.max(0, +$from.text() - 1)); $to.text(+$to.text() + 1);
        $card.css({ transition: 'opacity 200ms, transform 200ms', opacity: 0, transform: 'translateX(12px)' });
        setTimeout(function () { $card.slideUp(200, function () {
          $card.remove();
          if (!$('[data-review]').length) { $('[data-empty-state]').prop('hidden', false); }
        }); }, 200);
        if (from === 'pending' || res.status === 'pending') {
          var $n = $('.admin-nav a[href$="/admin/reviews"] .n, a[href$="/admin/reviews"] .n').first(), v = Math.max(0, +$n.text() + (res.status === 'pending' ? 1 : -1));
          if (v) { $n.text(v).attr('aria-label', v + ' đang chờ'); } else { $n.remove(); }
        }
      })
      .fail(function () { TV.toast('Chưa cập nhật được. Thử lại nhé.', 'error'); TV.setPending($btn, false); });
  });
})(jQuery);
</script>
@endpush
