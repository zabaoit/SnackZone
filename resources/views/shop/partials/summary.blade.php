@php
  $catNames = \App\Models\Category::whereIn('slug', $filters['category'])->pluck('name', 'slug');
  $chips = [];
  if ($filters['q'] !== '') $chips[] = ['q', '', '“'.$filters['q'].'”'];
  foreach ($filters['category'] as $v) $chips[] = ['category[]', $v, $catNames[$v] ?? $v];
  foreach ($filters['flavor'] as $v) $chips[] = ['flavor[]', $v, 'Vị '.$v];
  foreach ($filters['spice'] as $v) $chips[] = ['spice[]', $v, \App\Models\ProductVariant::SPICE_LEVELS[$v]];
  foreach ($filters['packaging'] as $v) $chips[] = ['packaging[]', $v, \App\Models\ProductVariant::PACKAGING[$v]];
  if ($filters['price_min'] !== null) $chips[] = ['price_min', '', 'Từ '.\App\Support\Money::vnd($filters['price_min'])];
  if ($filters['price_max'] !== null) $chips[] = ['price_max', '', 'Đến '.\App\Support\Money::vnd($filters['price_max'])];
  if ($filters['rating']) $chips[] = ['rating', '', 'Từ '.$filters['rating'].' sao'];
  if ($filters['in_stock']) $chips[] = ['in_stock', '1', 'Còn hàng'];
@endphp
<p class="mb-0 t-small" id="result-count" aria-live="polite"><strong class="mono">{{ $products->total() }}</strong> món{{ $filters['q'] !== '' ? ' cho “'.$filters['q'].'”' : '' }}</p>
<div class="active-chips" data-chips>
  @foreach ($chips as [$name, $value, $label])
    <button type="button" class="chip is-active" data-remove-filter="{{ $name }}" data-value="{{ $value }}" aria-label="Bỏ lọc {{ $label }}">{{ $label }} <i class="bi bi-x" aria-hidden="true"></i></button>
  @endforeach
  @if (count($chips) > 1)
    <a class="chip" href="{{ route('shop.index') }}" data-clear-filters>Xoá tất cả</a>
  @endif
</div>
