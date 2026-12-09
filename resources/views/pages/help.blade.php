@extends('layouts.shop', ['title' => 'Hỗ trợ khách hàng'])
@php
  use App\Support\Money;
  use App\Http\Controllers\CheckoutController as CO;
  $sections = [
    'mua-hang' => ['Hướng dẫn mua hàng', 'bi-bag-check'],
    'giao-hang' => ['Giao hàng và phí ship', 'bi-truck'],
    'thanh-toan' => ['Thanh toán', 'bi-credit-card'],
    'doi-tra' => ['Đổi trả và hoàn tiền', 'bi-arrow-repeat'],
    'cau-hoi' => ['Câu hỏi thường gặp', 'bi-chat-dots'],
  ];
@endphp

@section('content')
<div class="container">
  <nav class="crumbs" aria-label="Đường dẫn"><a href="{{ route('home') }}">Trang chủ</a><i class="bi bi-chevron-right" aria-hidden="true"></i><span>Hỗ trợ khách hàng</span></nav>
  <div class="page-head">
    <h1 class="mb-1">Hỗ trợ khách hàng</h1>
    <p class="text-muted mb-0">Gọi <a href="tel:{{ preg_replace('/\s+/', '', config('shop.hotline')) }}" class="mono">{{ config('shop.hotline') }}</a> ({{ config('shop.hours') }}) hoặc đọc nhanh các mục dưới đây.</p>
  </div>

  <div class="help-layout">
    <nav class="help-toc" aria-label="Mục lục">
      <ul>
        @foreach ($sections as $id => [$label, $icon])
          <li><a href="#{{ $id }}"><i class="bi {{ $icon }}" aria-hidden="true"></i> {{ $label }}</a></li>
        @endforeach
      </ul>
    </nav>

    <div class="help-body">
      <section id="mua-hang" class="panel">
        <h2>Hướng dẫn mua hàng</h2>
        <ol>
          <li>Tìm món theo tên hoặc lọc theo danh mục, giá, độ cay, khối lượng và số sao.</li>
          <li>Mở món, chọn vị, độ cay và khối lượng, rồi bấm <strong>Thêm vào giỏ</strong>.</li>
          <li>Vào giỏ hàng, kiểm tra số lượng và bấm <strong>Thanh toán</strong>. Bạn cần đăng nhập để đặt hàng.</li>
          <li>Nhập địa chỉ, chọn cách thanh toán, áp mã giảm giá nếu có, rồi bấm <strong>Đặt hàng</strong>.</li>
          <li>Theo dõi đơn trong <strong>Đơn hàng của tôi</strong>. Khi nhận được hàng, bấm <strong>Đã nhận hàng</strong> và đánh giá món.</li>
        </ol>
      </section>

      <section id="giao-hang" class="panel">
        <h2>Giao hàng và phí ship</h2>
        <ul>
          <li>Phí giao hàng <strong class="mono">{{ Money::vnd(CO::SHIPPING_FEE) }}</strong> mỗi đơn.</li>
          <li><strong>Miễn phí giao hàng</strong> cho đơn từ <strong class="mono">{{ Money::vnd(CO::FREE_SHIP_FROM) }}</strong> (tính trên tiền hàng).</li>
          <li>Cửa hàng xác nhận đơn trong giờ làm việc, sau đó giao cho đơn vị vận chuyển. Trạng thái đơn cập nhật trong <strong>Đơn hàng của tôi</strong>.</li>
        </ul>
      </section>

      <section id="thanh-toan" class="panel">
        <h2>Thanh toán</h2>
        <ul>
          <li><strong>Thanh toán khi nhận hàng (COD):</strong> trả tiền mặt cho người giao.</li>
          <li><strong>Chuyển khoản ngân hàng:</strong> chuyển đúng số tiền với nội dung là mã đơn. Cửa hàng xác nhận khi nhận được tiền.</li>
        </ul>
      </section>

      <section id="doi-tra" class="panel">
        <h2>Đổi trả và hoàn tiền</h2>
        <ul>
          <li>Bạn có thể tự huỷ đơn khi đơn còn <strong>Chờ xác nhận</strong>. Sau đó, vui lòng gọi hotline để được hỗ trợ.</li>
          <li>Đổi hoặc hoàn tiền trong 7 ngày nếu món bị hư, sai vị, sai khối lượng hoặc gần hết hạn. Giữ lại bao bì và chụp ảnh khi mở hàng.</li>
          <li>Đồ ăn đã mở bao bì mà không lỗi thì không đổi trả được, vì lý do vệ sinh an toàn thực phẩm.</li>
        </ul>
      </section>

      <section id="cau-hoi" class="panel">
        <h2>Câu hỏi thường gặp</h2>
        <details class="faq">
          <summary>Làm sao biết món có cay không?</summary>
          <p>Mỗi món ghi độ cay từ Không cay đến Rất cay, kèm vạch ớt. Bạn cũng có thể lọc theo độ cay ở trang danh sách.</p>
        </details>
        <details class="faq">
          <summary>Tôi bị dị ứng, xem thành phần ở đâu?</summary>
          <p>Mục <strong>Thông tin sản phẩm</strong> trên trang món ghi thành phần, chất gây dị ứng, xuất xứ, hạn dùng và cách bảo quản.</p>
        </details>
        <details class="faq">
          <summary>Khi nào tôi đánh giá được món?</summary>
          <p>Sau khi đơn chuyển sang <strong>Đã giao</strong>. Đánh giá sẽ hiện trên trang món sau khi cửa hàng duyệt.</p>
        </details>
        <details class="faq">
          <summary>Mã giảm giá dùng thế nào?</summary>
          <p>Nhập mã ở bước thanh toán rồi bấm <strong>Áp dụng</strong>. Mỗi mã có thời hạn, đơn tối thiểu và số lượt dùng riêng.</p>
        </details>
      </section>
    </div>
  </div>
</div>
@endsection
