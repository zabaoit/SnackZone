@if ($paginator->hasPages())
<nav class="pager" aria-label="Phân trang">
  <p class="pager-info mb-0">Trang {{ $paginator->currentPage() }}/{{ $paginator->lastPage() }} · {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} trong {{ $paginator->total() }}</p>
  <ul class="pager-list">
    @if ($paginator->onFirstPage())
      <li class="disabled" aria-disabled="true"><span aria-label="Trang trước"><i class="bi bi-chevron-left"></i></span></li>
    @else
      <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Trang trước" data-page="{{ $paginator->currentPage() - 1 }}"><i class="bi bi-chevron-left"></i></a></li>
    @endif
    @foreach ($elements as $element)
      @if (is_string($element))
        <li class="disabled" aria-disabled="true"><span>…</span></li>
      @endif
      @if (is_array($element))
        @foreach ($element as $page => $url)
          @if ($page == $paginator->currentPage())
            <li aria-current="page"><span>{{ $page }}</span></li>
          @else
            <li><a href="{{ $url }}" data-page="{{ $page }}" aria-label="Trang {{ $page }}">{{ $page }}</a></li>
          @endif
        @endforeach
      @endif
    @endforeach
    @if ($paginator->hasMorePages())
      <li><a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Trang sau" data-page="{{ $paginator->currentPage() + 1 }}"><i class="bi bi-chevron-right"></i></a></li>
    @else
      <li class="disabled" aria-disabled="true"><span aria-label="Trang sau"><i class="bi bi-chevron-right"></i></span></li>
    @endif
  </ul>
</nav>
@endif
