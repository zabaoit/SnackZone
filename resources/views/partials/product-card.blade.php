@php
  use App\Support\Money;
  $min = (int) $product->min_price; $max = (int) $product->max_price;
  $stock = (int) $product->total_stock;
  $isNew = $product->created_at && $product->created_at->gt(now()->subDays(21));
  $single = (int) $product->variant_count === 1;
  $first = $single ? $product->activeVariants->first() : null;
  $spiceLevels = $product->activeVariants->pluck('spice_level')->unique();
  $weights = $product->activeVariants->map->weightLabel()->unique();
@endphp
<article @class(['p-card', 'is-out' => $stock <= 0])>
  <div class="p-badges">
    @if ($stock <= 0)
      <span class="badge-tag badge-out"><i class="bi bi-x-circle" aria-hidden="true"></i> Hết hàng</span>
    @elseif ($isNew)
      <span class="badge-tag badge-new">Mới</span>
    @endif
  </div>
  @include('partials.product-art', ['product' => $product])
  <div class="p-body">
    <span class="p-cat">{{ $product->category?->name }}</span>
    <h3 class="p-name"><a href="{{ route('shop.show', $product) }}">{{ $product->name }}</a></h3>
    <div class="p-specs">
      <span class="mono">{{ $weights->take(3)->implode(' · ') }}</span>
      @if ($spiceLevels->count() === 1 && $spiceLevels->first() !== 'none')
        @include('partials.spice', ['level' => $spiceLevels->first()])
      @elseif ($spiceLevels->count() > 1)
        <span>{{ $spiceLevels->count() }} mức cay</span>
      @endif
    </div>
    @if ($product->review_count > 0)
      <span class="rating">@include('partials.stars', ['rating' => $product->avg_rating])<strong>{{ number_format($product->avg_rating, 1, ',', '') }}</strong><span>({{ $product->review_count }})</span><span class="visually-hidden">sao trên 5, {{ $product->review_count }} đánh giá</span></span>
    @endif
  </div>
  <div class="p-foot">
    <span class="tag-price">
      @if ($min !== $max)<span class="from">từ</span>@endif
      {{ Money::vnd($min) }}
    </span>
    @if ($stock <= 0)
      <a class="btn btn-secondary btn-sm" href="{{ route('shop.show', $product) }}">Xem</a>
    @elseif ($single && $first)
      <form action="{{ route('cart.add') }}" method="post" data-add-to-cart>
        @csrf
        <input type="hidden" name="variant_id" value="{{ $first->id }}">
        <button class="btn btn-primary btn-sm" type="submit" aria-label="Thêm {{ $product->name }} vào giỏ"><i class="bi bi-bag-plus" aria-hidden="true"></i><span class="btn-add-label">Thêm</span></button>
      </form>
    @else
      <a class="btn btn-secondary btn-sm" href="{{ route('shop.show', $product) }}" aria-label="Chọn loại cho {{ $product->name }}">Chọn loại</a>
    @endif
  </div>
</article>
