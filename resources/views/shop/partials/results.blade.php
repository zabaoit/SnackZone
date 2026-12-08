@if ($products->isEmpty())
  <div class="state" role="status">
    <i class="bi bi-search" aria-hidden="true"></i>
    <h2>Không có món nào khớp</h2>
    <p>Thử bỏ bớt điều kiện lọc hoặc tìm bằng từ khác{{ $filters['q'] !== '' ? ' thay cho “'.$filters['q'].'”' : '' }}.</p>
    <a class="btn btn-secondary" href="{{ route('shop.index') }}" data-clear-filters>Xoá bộ lọc</a>
  </div>
@else
  <div class="p-grid">
    @foreach ($products as $product)
      @include('partials.product-card', ['product' => $product])
    @endforeach
  </div>
  {{ $products->links() }}
@endif
