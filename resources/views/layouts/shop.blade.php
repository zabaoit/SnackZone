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
  <div class="container">
    <div class="row g-4">
      <div class="col-12 col-md-5">
        @include('partials.brand')
        <p class="mt-3 mb-0" style="max-width: 36ch">Đồ ăn vặt đóng gói theo gram, ghi rõ vị, độ cay, thành phần và hạn dùng.</p>
      </div>
      <div class="col-6 col-md-3">
        <h2>Mua sắm</h2>
        <ul>
          @foreach ($navCategories as $c)
            <li><a href="{{ route('shop.index', ['category' => [$c->slug]]) }}">{{ $c->name }}</a></li>
          @endforeach
        </ul>
      </div>
      <div class="col-6 col-md-4">
        <h2>Tài khoản</h2>
        <ul>
          <li><a href="{{ route('cart.index') }}">Giỏ hàng</a></li>
          @auth
            <li><a href="{{ route('account.orders') }}">Đơn hàng của tôi</a></li>
          @else
            <li><a href="{{ route('login') }}">Đăng nhập</a></li>
            <li><a href="{{ route('register') }}">Đăng ký thành viên</a></li>
          @endauth
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© {{ now()->year }} SnackZone · Đồ án môn học</span>
      <span>Miễn phí giao hàng cho đơn từ {{ \App\Support\Money::vnd(\App\Http\Controllers\CheckoutController::FREE_SHIP_FROM) }}</span>
    </div>
  </div>
</footer>

<div class="toast-stack" aria-live="polite"></div>
@include('partials.scripts')
@stack('scripts')
</body>
</html>
