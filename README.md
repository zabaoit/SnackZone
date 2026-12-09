# SnackZone: website bán đồ ăn vặt (DACN)

Laravel 13 + Blade, Bootstrap 5.3, Bootstrap Icons và jQuery 3.7 (nạp qua CDN jsDelivr), MySQL.
Hướng thiết kế, token màu, chữ, khoảng cách và component nằm trong [DESIGN.md](DESIGN.md).

## Chạy trên Laragon

1. Tạo CSDL rồi nạp `../snack.sql` (bảng và dữ liệu mẫu). Ví dụ tên CSDL `snackshop_db`.
2. Sao chép `.env.example` thành `.env` nếu chưa có, chỉnh `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
   Laragon mặc định dùng cổng 3306. Nếu máy cũng cài WAMP thì cổng 3306 có thể đang bị MySQL của WAMP chiếm, khi đó chạy MySQL của Laragon ở cổng khác (ví dụ 3307) và đặt `DB_PORT` tương ứng.
3. Cài thư viện và khoá ứng dụng:
   ```
   composer install
   php artisan key:generate
   ```
4. (Tuỳ chọn) Thêm 21 món ăn vặt mẫu có đủ phân loại vị, độ cay, khối lượng:
   ```
   php artisan db:seed --class=DemoCatalogSeeder
   ```
5. Đặt mật khẩu cho các tài khoản mẫu `@snack.local` (admin@snack.local, an@snack.local, binh@snack.local):
   ```
   php artisan snack:demo-passwords            # mật khẩu mặc định Snack@123
   php artisan snack:demo-passwords MatKhauKhac
   ```
6. Chạy `php artisan serve` hoặc mở qua virtual host của Laragon (`http://snackshop.test`).

Ảnh sản phẩm tải lên được lưu ở `public/uploads/products`. Món chưa có ảnh sẽ hiện nhãn bao bì vẽ bằng chữ.

## Chức năng chính

- Khách: tìm kiếm nhiều tiêu chí (từ khoá, danh mục, giá, độ cay, khối lượng, đóng gói, số sao, còn hàng) lọc và phân trang ở phía máy chủ, tải kết quả bằng AJAX; trang chủ có món mới, bán chạy trong tháng, đánh giá cao; giỏ hàng (khách vãng lai lưu trong session, thành viên lưu trong CSDL và gộp khi đăng nhập); thanh toán với mã giảm giá; xem và huỷ đơn; đánh giá món đã nhận.
- Quản trị (`/admin`): thống kê doanh thu theo tháng/năm, bán chạy, đánh giá cao, chưa bán được, tồn kho thấp; quản lý danh mục, sản phẩm và phân loại, ảnh (kéo thả), đơn hàng theo đúng luồng trạng thái, thành viên, khuyến mãi, duyệt đánh giá.
- Giao diện sáng và tối (nút mặt trăng trên thanh đầu trang), responsive cho điện thoại, máy tính bảng và máy tính.
