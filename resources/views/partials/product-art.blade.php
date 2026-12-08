{{-- Photo when one exists, otherwise a typographic package label tinted by category. --}}
@php
  $url = $product->imageUrl();
  $size = $size ?? '';
  $tone = $product->category?->tone() ?? 'plain';
@endphp
<div class="p-art {{ $size ? 'p-art--'.$size : '' }}" data-tone="{{ $tone }}">
  @if ($url)
    <img src="{{ $url }}" alt="{{ $product->name }}" loading="lazy" decoding="async">
  @else
    <div class="label" aria-hidden="true">
      <div class="label-name">{{ $product->name }}</div>
      @if ($size !== 'sm' && $product->origin)
        <div class="label-meta">{{ $product->origin }}</div>
      @endif
    </div>
    @if (!empty($sticker))
      <div class="sticker" aria-hidden="true">{!! $sticker !!}</div>
    @endif
    <span class="visually-hidden">{{ $product->name }}</span>
  @endif
</div>
