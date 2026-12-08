@extends('layouts.shop')
@php use App\Support\Money; @endphp

@section('content')
<section class="hero">
  <div class="container hero-grid">
    <div>
      <h1 class="t-display">Ăn vặt đúng vị, <mark>đúng gram</mark>.</h1>
      <p class="hero-lead">{{ $productTotal }} món khô, bánh, hạt và trái cây sấy. Lọc theo vị, độ cay, khối lượng và giá trước khi chọn.</p>

      <form class="hero-search" action="{{ route('shop.index') }}" method="get" role="search" data-no-pending>
        <label for="q-hero" class="visually-hidden">Bạn muốn ăn gì?</label>
        <input id="q-hero" class="form-control" type="search" name="q" placeholder="Bạn thèm món gì?" autocomplete="off">
        <label for="cat-hero" class="visually-hidden">Danh mục</label>
        <select id="cat-hero" class="form-select" name="category[]">
          <option value="">Mọi danh mục</option>
          @foreach ($categories as $c)
            <option value="{{ $c->slug }}">{{ $c->name }}</option>
          @endforeach
        </select>
        <button class="btn btn-primary" type="submit"><i class="bi bi-search" aria-hidden="true"></i> Tìm món</button>
      </form>

      <div class="hero-quick">
        <span>Chọn nhanh:</span>
        <a class="chip" href="{{ route('shop.index', ['spice' => ['hot', 'extra_hot']]) }}"><i class="bi bi-fire" aria-hidden="true"></i> Cay</a>
        <a class="chip" href="{{ route('shop.index', ['spice' => ['none']]) }}">Không cay</a>
        <a class="chip" href="{{ route('shop.index', ['price_max' => 50000, 'sort' => 'price_asc']) }}">Dưới 50.000đ</a>
        <a class="chip" href="{{ route('shop.index', ['rating' => 4, 'sort' => 'rating']) }}"><i class="bi bi-star-fill" aria-hidden="true"></i> Từ 4 sao</a>
      </div>
    </div>

    <aside class="receipt" aria-labelledby="receipt-title">
      <div class="receipt-head">
        <div class="brand-word" id="receipt-title">Bán chạy {{ $bestMonth ? 'tháng '.$bestMonth->format('n/Y') : '' }}</div>
        <p>{{ $bestMonth && $bestMonth->isSameMonth(now()) ? 'Cập nhật theo đơn trong tháng này' : ($bestMonth ? 'Tháng này chưa có đơn, đang hiện tháng gần nhất' : 'Chưa có đơn hàng nào') }}</p>
      </div>
      @if ($bestSellers->isEmpty())
        <p class="text-muted t-small mb-0">Khi có đơn đầu tiên, món bán chạy sẽ hiện ở đây.</p>
      @else
        <ol>
          @foreach ($bestSellers as $p)
            <li>
              <a href="{{ route('shop.show', $p) }}">
                <span class="r-name">{{ $p->name }}</span>
                <span class="r-qty">{{ $p->month_qty }} gói</span>
              </a>
            </li>
          @endforeach
        </ol>
        <div class="receipt-total"><span>Tổng</span><span>{{ $bestSellers->sum('month_qty') }} gói đã bán</span></div>
      @endif
    </aside>
  </div>
</section>

<section class="container" aria-labelledby="shelf-title">
  <h2 id="shelf-title" class="visually-hidden">Danh mục</h2>
  <div class="shelf">
    @foreach ($categories as $c)
      <a class="shelf-item" data-tone="{{ $c->tone() }}" href="{{ route('shop.index', ['category' => [$c->slug]]) }}">
        <span>
          <span class="shelf-name d-block">{{ $c->name }}</span>
          <span class="shelf-count">{{ $c->products_count }} món</span>
        </span>
        <i class="bi bi-arrow-right" aria-hidden="true"></i>
      </a>
    @endforeach
  </div>
</section>

<section class="section container" aria-labelledby="new-title">
  <div class="section-head">
    <div>
      <h2 id="new-title">Mới lên kệ</h2>
    </div>
    <a class="link-more" href="{{ route('shop.index', ['sort' => 'newest']) }}">Xem tất cả món mới <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
  </div>
  @if ($newest->isEmpty())
    <div class="state"><i class="bi bi-basket" aria-hidden="true"></i><h3>Kệ đang trống</h3><p>Cửa hàng chưa có sản phẩm nào đang bán.</p></div>
  @else
    <div class="p-grid p-grid--4">
      @foreach ($newest as $product)
        @include('partials.product-card', ['product' => $product])
      @endforeach
    </div>
  @endif
</section>

@if ($topRated->isNotEmpty())
<section class="section container" aria-labelledby="rated-title">
  <div class="section-head">
    <div>
      <h2 id="rated-title">Được chấm điểm cao</h2>
      <p>Chỉ tính đánh giá của người đã mua và nhận hàng.</p>
    </div>
    <a class="link-more" href="{{ route('shop.index', ['sort' => 'rating']) }}">Xếp theo đánh giá <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
  </div>
  <div class="scroller" tabindex="0" aria-label="Danh sách món được đánh giá cao, cuộn ngang">
    @foreach ($topRated as $p)
      @php $quote = $p->approvedReviews->first(); @endphp
      <article class="quote-card">
        @include('partials.product-art', ['product' => $p, 'size' => 'sm'])
        <div>
          <h3><a href="{{ route('shop.show', $p) }}">{{ $p->name }}</a></h3>
          <span class="rating mt-1">@include('partials.stars', ['rating' => $p->avg_rating])<strong>{{ number_format($p->avg_rating, 1, ',', '') }}</strong><span>· {{ $p->review_count }} đánh giá</span></span>
          @if ($quote)
            <blockquote>“{{ $quote->comment }}”<footer>{{ $quote->user?->full_name }}</footer></blockquote>
          @endif
        </div>
      </article>
    @endforeach
  </div>
</section>
@endif

@if ($promotions->isNotEmpty())
<section class="section container" aria-labelledby="promo-title">
  <div class="section-head">
    <div>
      <h2 id="promo-title">Mã giảm giá đang chạy</h2>
      <p>Nhập mã ở bước thanh toán.</p>
    </div>
  </div>
  <div class="coupons">
    @foreach ($promotions as $promo)
      <div class="coupon">
        <div class="coupon-main">
          <div class="coupon-value">−{{ $promo->valueLabel() }}</div>
          <div class="coupon-name">{{ $promo->name }}</div>
          <div class="coupon-meta">
            @if ($promo->min_order_amount > 0) Đơn từ {{ Money::vnd($promo->min_order_amount) }} · @endif
            @if ($promo->max_discount_amount) Giảm tối đa {{ Money::vnd($promo->max_discount_amount) }} · @endif
            HSD {{ $promo->ends_at->format('d/m/Y') }}
          </div>
        </div>
        <div class="coupon-stub">
          <span class="coupon-code">{{ $promo->code }}</span>
          <button type="button" class="btn btn-sm" data-copy="{{ $promo->code }}"><i class="bi bi-copy" aria-hidden="true"></i> Chép mã</button>
        </div>
      </div>
    @endforeach
  </div>
</section>
@endif
@endsection
