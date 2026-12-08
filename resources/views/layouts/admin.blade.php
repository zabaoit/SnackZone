<!DOCTYPE html>
<html lang="vi" data-bs-theme="light">
<head>
  @include('partials.head', ['title' => ($title ?? 'Quản trị').' · Quản trị'])
</head>
<body data-toast="{{ session('toast') }}" data-toast-error="{{ session('toast_error') }}">
<a class="skip-link" href="#main">Bỏ qua, tới nội dung chính</a>
@php
  $pendingOrders = \App\Models\Order::where('order_status', 'pending')->count();
  $pendingReviews = \App\Models\Review::where('status', 'pending')->count();
  $nav = [
    ['admin.dashboard', 'bi-graph-up', 'Thống kê', null, 'admin.dashboard'],
    ['admin.orders.index', 'bi-receipt', 'Đơn hàng', $pendingOrders, 'admin.orders.*'],
    ['admin.products.index', 'bi-box-seam', 'Sản phẩm', null, 'admin.products.*'],
    ['admin.categories.index', 'bi-tags', 'Danh mục', null, 'admin.categories.*'],
    ['admin.promotions.index', 'bi-ticket-perforated', 'Khuyến mãi', null, 'admin.promotions.*'],
    ['admin.reviews.index', 'bi-star', 'Đánh giá', $pendingReviews, 'admin.reviews.*'],
    ['admin.users.index', 'bi-people', 'Thành viên', null, 'admin.users.*'],
  ];
@endphp
<div class="admin-mobilebar">
  <button class="btn btn-ghost btn-icon" type="button" data-admin-menu aria-controls="admin-side" aria-expanded="false" aria-label="Mở menu quản trị"><i class="bi bi-list"></i></button>
  @include('partials.brand')
</div>
<div class="admin-scrim" data-admin-menu-close></div>
<div class="admin">
  <aside class="admin-side" id="admin-side" aria-label="Menu quản trị">
    @include('partials.brand')
    <nav class="admin-nav" aria-label="Quản trị">
      @foreach ($nav as [$route, $icon, $label, $count, $pattern])
        <a href="{{ route($route) }}" @class(['active' => request()->routeIs($pattern)]) @if (request()->routeIs($pattern)) aria-current="page" @endif>
          <i class="bi {{ $icon }}" aria-hidden="true"></i> {{ $label }}
          @if ($count)<span class="n" aria-label="{{ $count }} đang chờ">{{ $count }}</span>@endif
        </a>
      @endforeach
    </nav>
    <div class="admin-side-foot">
      <a class="btn btn-secondary btn-sm" href="{{ route('home') }}" target="_blank" rel="noopener"><i class="bi bi-shop" aria-hidden="true"></i> Xem cửa hàng</a>
      <div class="d-flex gap-2">
        <button type="button" class="btn btn-ghost btn-sm flex-fill theme-toggle" data-theme-toggle aria-label="Đổi giao diện sáng/tối"><i class="bi bi-moon-stars" aria-hidden="true"></i><i class="bi bi-sun" aria-hidden="true"></i> Giao diện</button>
        <form action="{{ route('logout') }}" method="post" class="flex-fill" data-no-pending>@csrf<button class="btn btn-ghost btn-sm w-100" type="submit"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Thoát</button></form>
      </div>
      <span class="text-muted text-truncate">{{ auth()->user()->full_name }} · {{ auth()->user()->email }}</span>
    </div>
  </aside>
  <main class="admin-main" id="main" tabindex="-1">
    @yield('content')
  </main>
</div>
<div class="toast-stack" aria-live="polite"></div>
@include('partials.scripts')
<script>
(function ($) {
  function setMenu(open) {
    $('#admin-side, .admin-scrim').toggleClass('is-open', open);
    $('[data-admin-menu]').attr('aria-expanded', open);
    if (open) { $('#admin-side a').first().trigger('focus'); }
  }
  $('[data-admin-menu]').on('click', function () { setMenu(true); });
  $('[data-admin-menu-close]').on('click', function () { setMenu(false); });
  $(document).on('keydown', function (e) { if (e.key === 'Escape' && $('#admin-side').hasClass('is-open')) { setMenu(false); $('[data-admin-menu]').trigger('focus'); } });
})(jQuery);
</script>
@stack('scripts')
</body>
</html>
