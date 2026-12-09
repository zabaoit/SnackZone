<!DOCTYPE html>
<html lang="vi" data-bs-theme="light">
<head>
  @include('partials.head')
  @stack('head')
</head>
<body data-toast="{{ session('toast') }}" data-toast-error="{{ session('toast_error') }}">
<a class="skip-link" href="#main">Bỏ qua, tới nội dung chính</a>

@php
  $navCategories = \App\Models\Category::active()->whereNull('parent_id')->orderBy('id')->get(['id', 'name', 'slug']);
  $currentCats = (array) request('category', []);
@endphp

<header class="site-header">
  <div class="container">
    <div class="header-bar">
      @include('partials.brand')

      <form class="header-search is-desktop" action="{{ route('shop.index') }}" method="get" role="search" data-no-pending>
        <label for="q-top" class="visually-hidden">Tìm món ăn vặt</label>
        <i class="bi bi-search" aria-hidden="true"></i>
        <input id="q-top" class="form-control" type="search" name="q" value="{{ request()->routeIs('shop.index') ? request('q') : '' }}" placeholder="Khô gà, bánh tráng, hạt điều…" autocomplete="off">
        <button class="btn btn-primary btn-sm" type="submit">Tìm</button>
      </form>

      <div class="header-actions">
        <button type="button" class="btn btn-ghost btn-icon theme-toggle" data-theme-toggle aria-label="Đổi giao diện sáng/tối">
          <i class="bi bi-moon-stars" aria-hidden="true"></i><i class="bi bi-sun" aria-hidden="true"></i>
        </button>

        @auth
          <div class="dropdown">
            <button class="btn btn-ghost px-2" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Tài khoản của {{ auth()->user()->full_name }}">
              <span class="avatar-chip" aria-hidden="true">{{ auth()->user()->initial() }}</span>
              <span class="d-none d-lg-inline t-small">{{ \Illuminate\Support\Str::limit(auth()->user()->full_name, 16) }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li class="px-3 py-2 t-small text-muted">{{ auth()->user()->email }}</li>
              <li><a class="dropdown-item" href="{{ route('account.orders') }}"><i class="bi bi-receipt"></i> Đơn hàng của tôi</a></li>
              @if (auth()->user()->isAdmin())
                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Trang quản trị</a></li>
              @endif
              <li><hr class="dropdown-divider"></li>
              <li>
                <form action="{{ route('logout') }}" method="post" data-no-pending>@csrf
                  <button class="dropdown-item" type="submit"><i class="bi bi-box-arrow-right"></i> Đăng xuất</button>
                </form>
              </li>
            </ul>
          </div>
        @else
          <a class="btn btn-ghost d-none d-sm-inline-flex" href="{{ route('login') }}">Đăng nhập</a>
          <a class="btn btn-ghost btn-icon d-sm-none" href="{{ route('login') }}" aria-label="Đăng nhập"><i class="bi bi-person"></i></a>
        @endauth

        <a class="btn btn-ghost btn-icon cart-btn" href="{{ route('cart.index') }}" aria-label="Giỏ hàng, {{ $cartCount }} sản phẩm">
          <i class="bi bi-bag" aria-hidden="true"></i>
          <span class="cart-count" data-count="{{ $cartCount }}" aria-hidden="true"><span class="roll">{{ $cartCount }}</span></span>
        </a>
      </div>
    </div>

    <div class="mobile-search">
      <form class="header-search" action="{{ route('shop.index') }}" method="get" role="search" data-no-pending>
        <label for="q-mobile" class="visually-hidden">Tìm món ăn vặt</label>
        <i class="bi bi-search" aria-hidden="true"></i>
        <input id="q-mobile" class="form-control" type="search" name="q" value="{{ request()->routeIs('shop.index') ? request('q') : '' }}" placeholder="Tìm món ăn vặt…" autocomplete="off">
        <button class="btn btn-primary btn-sm" type="submit">Tìm</button>
      </form>
    </div>

    <nav class="cat-nav" aria-label="Danh mục">
      <a href="{{ route('shop.index') }}" @class(['active' => request()->routeIs('shop.index') && empty($currentCats)])>Tất cả món</a>
      @foreach ($navCategories as $c)
        <a href="{{ route('shop.index', ['category' => [$c->slug]]) }}" @class(['active' => in_array($c->slug, $currentCats, true)])>{{ $c->name }}</a>
      @endforeach
      <a href="{{ route('shop.index', ['sort' => 'best']) }}" @class(['active' => request('sort') === 'best' && empty($currentCats)])>Bán chạy</a>
    </nav>
  </div>
</header>

<main id="main" tabindex="-1">
  @yield('content')
</main>

<footer class="site-footer">
  <div class="footer-perks">
    <div class="container">
      <ul class="perks">
        <li><i class="bi bi-truck" aria-hidden="true"></i><span><strong>Miễn phí giao hàng</strong>Đơn từ {{ \App\Support\Money::vnd(\App\Http\Controllers\CheckoutController::FREE_SHIP_FROM) }}</span></li>
        <li><i class="bi bi-cash-coin" aria-hidden="true"></i><span><strong>Trả tiền khi nhận</strong>Hoặc chuyển khoản</span></li>
        <li><i class="bi bi-arrow-repeat" aria-hidden="true"></i><span><strong>Đổi trả 7 ngày</strong>Nếu hàng lỗi, sai vị</span></li>
        <li><i class="bi bi-patch-check" aria-hidden="true"></i><span><strong>Ghi rõ từng gói</strong>Gram, thành phần, hạn dùng</span></li>
      </ul>
    </div>
  </div>
  <div class="container">
    <div class="footer-main">
      <div class="footer-brand">
        @include('partials.brand')
        <p>{{ config('shop.tagline') }}</p>
        <ul class="footer-contact">
          <li><i class="bi bi-telephone" aria-hidden="true"></i><span>Hotline <a class="mono" href="tel:{{ preg_replace('/\s+/', '', config('shop.hotline')) }}">{{ config('shop.hotline') }}</a></span></li>
          <li><i class="bi bi-envelope" aria-hidden="true"></i><a href="mailto:{{ config('shop.email') }}">{{ config('shop.email') }}</a></li>
          <li><i class="bi bi-geo-alt" aria-hidden="true"></i><span>{{ config('shop.address') }}</span></li>
          <li><i class="bi bi-clock" aria-hidden="true"></i><span>{{ config('shop.hours') }}</span></li>
        </ul>
        @php $socials = array_filter(config('shop.social', [])); @endphp
        @if ($socials)
          <ul class="footer-social">
            @foreach ($socials as $net => $url)
              <li><a href="{{ $url }}" target="_blank" rel="noopener" aria-label="SnackZone trên {{ ucfirst($net) }}"><i class="bi bi-{{ $net }}" aria-hidden="true"></i></a></li>
            @endforeach
          </ul>
        @endif
      </div>
      <nav aria-labelledby="ft-shop">
        <h2 id="ft-shop">Mua sắm</h2>
        <ul>
          <li><a href="{{ route('shop.index') }}">Tất cả món</a></li>
          @foreach ($navCategories as $c)
            <li><a href="{{ route('shop.index', ['category' => [$c->slug]]) }}">{{ $c->name }}</a></li>
          @endforeach
          <li><a href="{{ route('shop.index', ['sort' => 'best']) }}">Bán chạy</a></li>
        </ul>
      </nav>
      <nav aria-labelledby="ft-help">
        <h2 id="ft-help">Hỗ trợ</h2>
        <ul>
          <li><a href="{{ route('help') }}#mua-hang">Hướng dẫn mua hàng</a></li>
          <li><a href="{{ route('help') }}#giao-hang">Giao hàng và phí ship</a></li>
          <li><a href="{{ route('help') }}#thanh-toan">Thanh toán</a></li>
          <li><a href="{{ route('help') }}#doi-tra">Đổi trả và hoàn tiền</a></li>
          <li><a href="{{ route('help') }}#cau-hoi">Câu hỏi thường gặp</a></li>
        </ul>
      </nav>
      <nav aria-labelledby="ft-account">
        <h2 id="ft-account">Tài khoản</h2>
        <ul>
          <li><a href="{{ route('cart.index') }}">Giỏ hàng</a></li>
          @auth
            <li><a href="{{ route('account.orders') }}">Đơn hàng của tôi</a></li>
            @if (auth()->user()->isAdmin())<li><a href="{{ route('admin.dashboard') }}">Trang quản trị</a></li>@endif
          @else
            <li><a href="{{ route('login') }}">Đăng nhập</a></li>
            <li><a href="{{ route('register') }}">Đăng ký thành viên</a></li>
          @endauth
        </ul>
      </nav>
    </div>
    <div class="footer-bottom">
      <span>© {{ now()->year }} SnackZone. Bảo lưu mọi quyền.</span>
      <ul class="pay-badges" aria-label="Phương thức thanh toán">
        <li><i class="bi bi-cash-stack" aria-hidden="true"></i> COD</li>
        <li><i class="bi bi-bank" aria-hidden="true"></i> Chuyển khoản</li>
      </ul>
    </div>
  </div>
</footer>

<div class="toast-stack" aria-live="polite"></div>
@include('partials.scripts')
@stack('scripts')
</body>
</html>
