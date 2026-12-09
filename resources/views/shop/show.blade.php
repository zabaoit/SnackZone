@extends('layouts.shop', ['title' => $product->name])
@php
  use App\Support\Money;
  $variants = $product->activeVariants;
  $default = $variants->firstWhere('stock_quantity', '>', 0) ?? $variants->first();
  $flavors = $variants->pluck('flavor')->unique()->values();
  $weights = $variants->sortBy('net_weight_g')->map->weightLabel()->unique()->values();
  $spices = $variants->pluck('spice_level')->unique()->values();
  $totalReviews = (int) $stats?->review_count;
  $avg = (float) $stats?->avg_rating;
@endphp

@section('content')
<div class="container">
  <div class="page-head pb-0">
    <nav class="crumbs" aria-label="Đường dẫn">
      <a href="{{ route('home') }}">Trang chủ</a><i class="bi bi-chevron-right" aria-hidden="true"></i>
      <a href="{{ route('shop.index', ['category' => [$product->category->slug]]) }}">{{ $product->category->name }}</a><i class="bi bi-chevron-right" aria-hidden="true"></i>
      <span aria-current="page">{{ $product->name }}</span>
    </nav>
  </div>

  <div class="pd-grid mt-3">
    <div class="pd-media">
      @if ($product->images->isNotEmpty() && $product->images->first()->url())
        <div class="pd-main-img"><img id="pd-main" src="{{ $product->images->first()->url() }}" alt="{{ $product->images->first()->alt_text ?: $product->name }}"></div>
        @if ($product->images->count() > 1)
          <div class="pd-thumbs" role="group" aria-label="Ảnh sản phẩm">
            @foreach ($product->images as $img)
              @continue(!$img->url())
              <button type="button" data-src="{{ $img->url() }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" aria-label="Xem ảnh {{ $loop->iteration }}"><img src="{{ $img->url() }}" alt=""></button>
            @endforeach
          </div>
        @endif
      @else
        @include('partials.product-art', ['product' => $product, 'size' => 'lg', 'sticker' => e($default?->weightLabel() ?? '')])
      @endif
    </div>

    <div>
      <span class="t-caption text-muted">{{ $product->category->name }}</span>
      <h1 class="pd-title">{{ $product->name }}</h1>
      <div class="pd-meta">
        @if ($totalReviews)
          <a href="#reviews" class="rating text-decoration-none">@include('partials.stars', ['rating' => $avg])<strong>{{ number_format($avg, 1, ',', '') }}</strong><span>{{ $totalReviews }} đánh giá</span></a>
        @else
          <span>Chưa có đánh giá</span>
        @endif
        @if ((int) $stats?->sold_qty > 0)<span><i class="bi bi-bag-check" aria-hidden="true"></i> Đã bán {{ $stats->sold_qty }}</span>@endif
        @if ($product->origin)<span><i class="bi bi-geo-alt" aria-hidden="true"></i> {{ $product->origin }}</span>@endif
      </div>

      @if ($product->short_description)
        <p class="mt-3 mb-0" style="max-width: 56ch">{{ $product->short_description }}</p>
      @endif

      @if ($variants->isEmpty())
        <div class="state mt-4"><i class="bi bi-box-seam" aria-hidden="true"></i><h2>Tạm ngừng bán</h2><p>Món này hiện chưa có phân loại nào đang bán.</p></div>
      @else
      <form action="{{ route('cart.add') }}" method="post" data-add-to-cart id="buy-form" class="mt-2">
        @csrf
        <input type="hidden" name="variant_id" value="{{ $default->id }}" id="variant-id">

        <div class="pd-price">
          <span class="tag-price tag-price--lg" id="pd-price">{{ Money::vnd($default->price) }}</span>
          <span class="t-small text-muted mono" id="pd-sku">SKU {{ $default->sku }}</span>
        </div>

        @if ($flavors->count() > 1)
        <div class="opt-group">
          <div class="opt-label" id="lbl-flavor">Hương vị <span data-current="flavor">{{ $default->flavor }}</span></div>
          <div class="opts" role="radiogroup" aria-labelledby="lbl-flavor">
            @foreach ($flavors as $f)
              <button type="button" class="opt" role="radio" data-axis="flavor" data-value="{{ $f }}" aria-checked="{{ $f === $default->flavor ? 'true' : 'false' }}">{{ $f }}</button>
            @endforeach
          </div>
        </div>
        @endif

        @if ($spices->count() > 1)
        <div class="opt-group">
          <div class="opt-label" id="lbl-spice">Độ cay <span data-current="spice">{{ $default->spiceLabel() }}</span></div>
          <div class="opts" role="radiogroup" aria-labelledby="lbl-spice">
            @foreach ($spices as $s)
              <button type="button" class="opt" role="radio" data-axis="spice" data-value="{{ $s }}" aria-label="{{ \App\Models\ProductVariant::SPICE_LEVELS[$s] }}" aria-checked="{{ $s === $default->spice_level ? 'true' : 'false' }}">@include('partials.spice', ['level' => $s])</button>
            @endforeach
          </div>
        </div>
        @endif

        @if ($weights->count() > 1)
        <div class="opt-group">
          <div class="opt-label" id="lbl-weight">Khối lượng <span data-current="weight">{{ $default->weightLabel() }}</span></div>
          <div class="opts" role="radiogroup" aria-labelledby="lbl-weight">
            @foreach ($weights as $w)
              <button type="button" class="opt mono" role="radio" data-axis="weight" data-value="{{ $w }}" aria-checked="{{ $w === $default->weightLabel() ? 'true' : 'false' }}">{{ $w }}</button>
            @endforeach
          </div>
        </div>
        @endif
        <p class="variant-note mb-3" id="variant-note" role="status" aria-live="polite" hidden></p>

        <dl class="facts mb-4" id="pd-facts">
          @if ($flavors->count() === 1)<dt>Hương vị</dt><dd>{{ $default->flavor }}</dd>@endif
          @if ($spices->count() === 1)<dt>Độ cay</dt><dd>@include('partials.spice', ['level' => $default->spice_level])</dd>@endif
          @if ($weights->count() === 1)<dt>Khối lượng</dt><dd class="mono">{{ $default->weightLabel() }}</dd>@endif
          <dt>Đóng gói</dt><dd data-current="packaging">{{ $default->packagingLabel() }}</dd>
        </dl>

        <div class="buy-row">
          <div class="qty" role="group" aria-label="Số lượng">
            <button type="button" data-step="-1" aria-label="Giảm số lượng"><i class="bi bi-dash"></i></button>
            <input type="number" name="quantity" id="qty" value="1" min="1" max="{{ max(1, $default->stock_quantity) }}" inputmode="numeric" aria-label="Số lượng">
            <button type="button" data-step="1" aria-label="Tăng số lượng"><i class="bi bi-plus"></i></button>
          </div>
          <button class="btn btn-primary btn-lg" type="submit" id="buy-btn" @disabled($default->stock_quantity <= 0)><i class="bi bi-bag-plus" aria-hidden="true"></i> <span>Thêm vào giỏ</span></button>
        </div>
        <p class="stock-line" id="stock-line" aria-live="polite"></p>
      </form>
      @endif

      <section class="pd-section" aria-labelledby="info-title">
        <h2 id="info-title">Thông tin sản phẩm</h2>
        @if ($product->description)
          <p style="max-width: 64ch">{{ $product->description }}</p>
        @endif
        <div class="nutri">
          <dl class="facts">
            @if ($product->ingredients)<dt>Thành phần</dt><dd>{{ $product->ingredients }}</dd>@endif
            @if ($product->allergens)<dt>Dị ứng</dt><dd><i class="bi bi-exclamation-triangle" aria-hidden="true"></i> Có chứa: {{ $product->allergens }}</dd>@endif
            @if ($product->origin)<dt>Xuất xứ</dt><dd>{{ $product->origin }}</dd>@endif
            @if ($product->shelf_life_days)<dt>Hạn dùng</dt><dd>{{ $product->shelf_life_days }} ngày kể từ ngày sản xuất</dd>@endif
            @if ($product->storage_instructions)<dt>Bảo quản</dt><dd>{{ $product->storage_instructions }}</dd>@endif
          </dl>
        </div>
      </section>
    </div>
  </div>

  <section class="pd-section mt-5" id="reviews" aria-labelledby="reviews-title">
    <h2 id="reviews-title">Đánh giá từ người đã mua</h2>
    <div class="rating-summary">
      <div>
        @if ($totalReviews)
          <div class="rating-big">{{ number_format($avg, 1, ',', '') }}<span class="t-small text-muted" style="font-family: var(--f-text); letter-spacing: 0">/5</span></div>
          @include('partials.stars', ['rating' => $avg])
          <p class="t-small text-muted mt-2 mb-3">{{ $totalReviews }} đánh giá</p>
          <div class="dist" aria-label="Phân bố số sao">
            @for ($s = 5; $s >= 1; $s--)
              @php $n = (int) ($distribution[$s] ?? 0); @endphp
              <div class="dist-row"><span>{{ $s }} <i class="bi bi-star-fill" style="color: var(--c-turmeric)" aria-hidden="true"></i></span><span class="dist-bar"><i style="width: {{ $totalReviews ? round($n / $totalReviews * 100) : 0 }}%"></i></span><span class="mono text-muted">{{ $n }}</span></div>
            @endfor
          </div>
        @else
          <p class="text-muted mb-0">Chưa có đánh giá nào. Người đã mua và nhận hàng có thể đánh giá món này.</p>
        @endif
      </div>

      <div>
        @auth
          @if ($reviewable->isNotEmpty())
            <form class="review-form mb-4" action="{{ route('reviews.store') }}" method="post">
              @csrf
              <h3 class="mb-1">Bạn đã nhận món này, chấm điểm nhé</h3>
              <p class="t-small text-muted">Đánh giá hiển thị sau khi cửa hàng duyệt.</p>
              @if ($reviewable->count() > 1)
                <label class="form-label" for="rv-item">Món trong đơn</label>
                <select class="form-select mb-3" id="rv-item" name="order_item_id">
                  @foreach ($reviewable as $it)
                    <option value="{{ $it->id }}">{{ $it->variant_label_snapshot }} · đơn {{ $it->order->order_code }}</option>
                  @endforeach
                </select>
              @else
                <input type="hidden" name="order_item_id" value="{{ $reviewable->first()->id }}">
                <p class="t-small mb-2">{{ $reviewable->first()->variant_label_snapshot }} · đơn <span class="mono">{{ $reviewable->first()->order->order_code }}</span></p>
              @endif
              <fieldset class="mb-3">
                <legend class="form-label">Số sao</legend>
                <div class="star-input">
                  @for ($s = 5; $s >= 1; $s--)
                    <input type="radio" name="rating" value="{{ $s }}" id="star-{{ $s }}" @checked(old('rating') == $s)>
                    <label for="star-{{ $s }}" title="{{ $s }} sao"><i class="bi bi-star-fill" aria-hidden="true"></i><span class="visually-hidden">{{ $s }} sao</span></label>
                  @endfor
                </div>
                @error('rating')<div class="field-error">{{ $message }}</div>@enderror
              </fieldset>
              <label class="form-label" for="rv-comment">Nhận xét <span class="text-muted fw-normal">(không bắt buộc)</span></label>
              <textarea class="form-control mb-3" id="rv-comment" name="comment" rows="3" maxlength="1000" placeholder="Vị, độ giòn, độ cay so với mô tả…">{{ old('comment') }}</textarea>
              <button class="btn btn-primary" type="submit">Gửi đánh giá</button>
            </form>
          @endif
        @endauth

        @forelse ($reviews as $review)
          <article class="review">
            <div class="review-head">
              <span class="avatar-chip" aria-hidden="true">{{ $review->user?->initial() }}</span>
              <div>
                <div class="who">{{ $review->user?->full_name ?? 'Khách hàng' }}</div>
                <div class="when">{{ $review->created_at->format('d/m/Y') }} · <span class="verified"><i class="bi bi-patch-check-fill" aria-hidden="true"></i> Đã mua hàng</span></div>
              </div>
            </div>
            <div class="d-flex align-items-center gap-2 mb-1">@include('partials.stars', ['rating' => $review->rating])<span class="visually-hidden">{{ $review->rating }} sao</span></div>
            @if ($review->comment)<p class="mb-0">{{ $review->comment }}</p>@endif
          </article>
        @empty
          @guest
            <p class="text-muted">Đã mua món này? <a href="{{ route('login') }}">Đăng nhập</a> để đánh giá sau khi nhận hàng.</p>
          @endguest
        @endforelse
        {{ $reviews->links() }}
      </div>
    </div>
  </section>

  @if ($related->isNotEmpty())
  <section class="section" aria-labelledby="related-title">
    <div class="section-head"><h2 id="related-title">Cùng kệ {{ mb_strtolower($product->category->name) }}</h2></div>
    <div class="p-grid p-grid--4">
      @foreach ($related as $p)
        @include('partials.product-card', ['product' => $p])
      @endforeach
    </div>
  </section>
  @endif
</div>

@if ($variants->isNotEmpty())
<div class="buy-bar" id="buy-bar" aria-hidden="true">
  <span class="tag-price" data-bar-price>{{ Money::vnd($default->price) }}</span>
  <button type="button" class="btn btn-primary" data-bar-buy tabindex="-1"><i class="bi bi-bag-plus" aria-hidden="true"></i> Thêm vào giỏ</button>
</div>
@endif
@endsection

@push('scripts')
<script>window.PD_VARIANTS = @json($variantsJson);</script>
<script src="{{ asset('js/product.js') }}?v={{ filemtime(public_path('js/product.js')) }}"></script>
@endpush
