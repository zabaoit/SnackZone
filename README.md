<div align="center">

<img src="docs/logo.svg" alt="" width="80" height="80">

# SnackZone

**Website bán đồ ăn vặt đóng gói: đúng vị, đúng gram.**

Khách tìm món theo vị, độ cay, khối lượng và giá, đặt hàng, theo dõi đơn và đánh giá món đã mua.<br>
Cửa hàng quản lý danh mục, sản phẩm, đơn hàng, khuyến mãi, thành viên và xem thống kê bán hàng.

![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)
![jQuery](https://img.shields.io/badge/jQuery-3.7-0769AD?logo=jquery&logoColor=white)
![Tests](https://img.shields.io/badge/tests-27%20passing-2E7D32)

[Tính năng](#tính-năng) · [Ảnh chụp](#ảnh-chụp-màn-hình) · [Cài đặt](#cài-đặt) · [Cơ sở dữ liệu](#cơ-sở-dữ-liệu) · [Kiểm thử](#kiểm-thử)

<img src="docs/screenshots/home.png" alt="Trang chủ SnackZone" width="900">

</div>

## Mục lục

- [Tính năng](#tính-năng)
- [Ảnh chụp màn hình](#ảnh-chụp-màn-hình)
- [Công nghệ](#công-nghệ)
- [Cài đặt](#cài-đặt)
- [Tài khoản demo](#tài-khoản-demo)
- [Cơ sở dữ liệu](#cơ-sở-dữ-liệu)
- [Luồng đơn hàng](#luồng-đơn-hàng)
- [Kiểm thử](#kiểm-thử)
- [Cấu trúc thư mục](#cấu-trúc-thư-mục)
- [Cấu hình cửa hàng](#cấu-hình-cửa-hàng)
- [Xử lý sự cố](#xử-lý-sự-cố)

## Tính năng

### Khách hàng

| Chức năng | Mô tả |
|---|---|
| Tìm kiếm nhiều tiêu chí | Từ khoá, danh mục, khoảng giá, vị, độ cay, kiểu đóng gói, số sao, còn hàng. Mọi bộ lọc chạy **trong câu truy vấn SQL**, trình duyệt chỉ nhận đúng một trang kết quả. |
| Danh sách có phân trang | 12, 24 hoặc 36 món một trang. Sắp xếp theo mới nhất, bán chạy, đánh giá, giá, tên. Kết quả tải lại bằng AJAX. |
| Trang chủ | Món mới lên kệ, bán chạy trong tháng, được đánh giá cao. |
| Chi tiết sản phẩm | Chọn phân loại (vị, độ cay, khối lượng), xem thành phần, dị ứng, xuất xứ, bảo quản, hạn dùng và đánh giá. |
| Giỏ hàng | Khách vãng lai lưu trong session. Thành viên lưu trong CSDL, giỏ được gộp khi đăng nhập. |
| Đặt hàng | Địa chỉ giao, mã giảm giá, miễn phí giao hàng từ 300.000đ, thanh toán COD hoặc chuyển khoản (hiện sẵn số tài khoản, số tiền, nội dung, có nút chép). |
| Đơn hàng của tôi | Theo dõi trạng thái, tự huỷ khi đơn còn chờ xác nhận, bấm "Đã nhận hàng" khi đơn đang giao. |
| Đánh giá | Chỉ đánh giá được món trong đơn **đã giao** của chính mình. Đánh giá chờ cửa hàng duyệt. |
| Tài khoản | Đăng ký, đăng nhập, mật khẩu mã hoá bcrypt, số điện thoại đúng 10 chữ số. Tài khoản bị khoá bị đăng xuất ngay. |

### Quản trị (`/admin`)

| Chức năng | Mô tả |
|---|---|
| Thống kê | Doanh thu theo tháng và năm (chỉ tính đơn đã thu tiền), tiền đang chờ thu, bán chạy, đánh giá cao, chưa bán được, tồn kho thấp. |
| Danh mục | Thêm, sửa, ẩn danh mục và danh mục con. Danh mục là bảng "bên 1" dùng trong combo box của sản phẩm. |
| Sản phẩm | Thông tin riêng của đồ ăn vặt (thành phần, dị ứng, xuất xứ, bảo quản, hạn dùng), nhiều phân loại với SKU, giá, tồn kho, ngưỡng cảnh báo, ảnh kéo thả. |
| Đơn hàng | Xử lý đúng thứ tự Chờ xác nhận → Đã xác nhận → Đang giao → Đã giao. Huỷ đơn thì hàng tự trả về kho. |
| Khuyến mãi | Giảm theo phần trăm hoặc số tiền, đơn tối thiểu, mức giảm tối đa, giới hạn lượt dùng, thời gian hiệu lực. |
| Thành viên | Tìm kiếm, phân quyền, khoá và mở khoá tài khoản. |
| Đánh giá | Duyệt hoặc từ chối đánh giá của khách. |

Giao diện có chế độ **sáng và tối**, dùng tốt trên điện thoại, máy tính bảng và máy tính.

## Ảnh chụp màn hình

<table>
  <tr>
    <td width="50%"><img src="docs/screenshots/catalog.png" alt="Danh sách sản phẩm với bộ lọc"><br><sub>Danh sách sản phẩm, lọc trong SQL</sub></td>
    <td width="50%"><img src="docs/screenshots/product.png" alt="Chi tiết sản phẩm"><br><sub>Chi tiết sản phẩm, chọn phân loại</sub></td>
  </tr>
  <tr>
    <td><img src="docs/screenshots/admin-dashboard.png" alt="Trang thống kê"><br><sub>Thống kê doanh thu, bán chạy, tồn kho thấp</sub></td>
    <td><img src="docs/screenshots/admin-orders.png" alt="Quản lý đơn hàng"><br><sub>Quản lý đơn hàng</sub></td>
  </tr>
  <tr>
    <td><img src="docs/screenshots/home-dark.png" alt="Giao diện tối"><br><sub>Giao diện tối</sub></td>
    <td><img src="docs/screenshots/admin-products.png" alt="Quản lý sản phẩm"><br><sub>Quản lý sản phẩm</sub></td>
  </tr>
</table>

<p align="center">
  <img src="docs/screenshots/mobile-home.png" alt="Trang chủ trên điện thoại" width="260">
  &nbsp;
  <img src="docs/screenshots/mobile-catalog.png" alt="Danh sách sản phẩm trên điện thoại" width="260">
</p>

## Công nghệ

| Phần | Công nghệ |
|---|---|
| Backend | PHP 8.3, Laravel 13 (MVC, Eloquent ORM, Blade) |
| Frontend | HTML, CSS, Bootstrap 5.3, Bootstrap Icons, jQuery 3.7 (nạp qua CDN) |
| Cơ sở dữ liệu | MySQL 8, 13 bảng có khoá ngoại và ràng buộc CHECK |
| Kiểm thử | PHPUnit 12, feature test trên CSDL MySQL riêng |
| Môi trường | Laragon trên Windows, HeidiSQL |

Không cần Node.js hay bước build: CSS và JS nằm sẵn trong `public/`.

## Cài đặt

### Yêu cầu

- PHP 8.3 trở lên, bật extension `pdo_mysql`, `mbstring`, `fileinfo`
- Composer 2
- MySQL 8

Laragon có sẵn cả ba.

### Các bước

```bash
# 1. Lấy mã nguồn
git clone https://github.com/zabaoit/SnackZone.git
cd SnackZone

# 2. Cài thư viện PHP
composer install

# 3. Tạo file cấu hình và khoá ứng dụng
cp .env.example .env
php artisan key:generate
```

**4. Tạo cơ sở dữ liệu.** Mở HeidiSQL (hoặc phpMyAdmin) và chạy file [`database/snack.sql`](database/snack.sql). File tự tạo CSDL `snackshop_db` cùng 13 bảng và dữ liệu mẫu. Hoặc dùng dòng lệnh:

```bash
mysql -uroot < database/snack.sql
```

**5. Kiểm tra `.env`.** Mặc định là `DB_DATABASE=snackshop_db`, `DB_USERNAME=root`, mật khẩu trống, cổng `3306`. Sửa lại nếu MySQL của bạn khác.

```bash
# 6. Đặt mật khẩu cho tài khoản demo (mặc định Snack@123)
php artisan snack:demo-passwords

# 7. (Tuỳ chọn) Thêm 21 món ăn vặt mẫu có đủ vị, độ cay, khối lượng
php artisan db:seed --class=DemoCatalogSeeder

# 8. Chạy web
php artisan serve
```

Mở <http://127.0.0.1:8000>. Với Laragon, bạn cũng có thể mở qua virtual host như `http://snackzone.test`.

## Tài khoản demo

Sau bước 6, các tài khoản có sẵn trong `snack.sql` đăng nhập được với mật khẩu `Snack@123`:

| Vai trò | Email |
|---|---|
| Quản trị viên | `admin@snack.local` |
| Khách hàng | `an@snack.local` |
| Khách hàng | `binh@snack.local` |

Muốn dùng mật khẩu khác: `php artisan snack:demo-passwords MatKhauMoi`.

## Cơ sở dữ liệu

CSDL có 13 bảng. Sản phẩm không chỉ có mã, tên, giá, số lượng. Mỗi **sản phẩm** có thông tin chung (thành phần, chất gây dị ứng, xuất xứ, cách bảo quản, hạn dùng) và chia thành nhiều **phân loại** (`product_variants`). Mỗi phân loại có vị, độ cay, khối lượng tịnh, kiểu đóng gói, giá, tồn kho và ngưỡng cảnh báo riêng.

```mermaid
erDiagram
    users ||--o{ addresses : "có"
    users ||--o| carts : "có"
    users ||--o{ orders : "đặt"
    users ||--o{ reviews : "viết"
    categories ||--o{ categories : "danh mục con"
    categories ||--o{ products : "chứa"
    products ||--o{ product_variants : "phân loại"
    products ||--o{ product_images : "ảnh"
    products ||--o{ reviews : "được đánh giá"
    carts ||--o{ cart_items : "gồm"
    product_variants ||--o{ cart_items : "nằm trong"
    product_variants ||--o{ order_items : "được bán"
    orders ||--o{ order_items : "gồm"
    orders ||--o{ payments : "thanh toán"
    promotions ||--o{ orders : "áp dụng"
    addresses ||--o{ orders : "giao tới"
    order_items ||--o| reviews : "đánh giá"

    products {
        bigint id PK
        bigint category_id FK
        varchar name
        text ingredients "thành phần"
        varchar allergens "dị ứng"
        varchar origin "xuất xứ"
        text storage_instructions "bảo quản"
        smallint shelf_life_days "hạn dùng"
    }
    product_variants {
        bigint id PK
        bigint product_id FK
        varchar sku UK
        varchar flavor "vị"
        enum spice_level "độ cay"
        decimal net_weight_g "khối lượng"
        enum packaging_type "đóng gói"
        decimal price
        int stock_quantity
        int low_stock_threshold
    }
    orders {
        bigint id PK
        varchar order_code UK
        bigint user_id FK
        enum order_status
        enum payment_status
        enum payment_method
        decimal grand_total
    }
```

Mỗi dòng đơn hàng lưu **bản chụp** tên món, SKU và giá lúc mua (các cột `*_snapshot`), nên sửa sản phẩm về sau không làm sai đơn cũ.

## Luồng đơn hàng

```mermaid
stateDiagram-v2
    [*] --> pending: Khách đặt hàng, trừ kho
    pending --> confirmed: Admin xác nhận
    confirmed --> shipping: Giao cho đơn vị vận chuyển
    shipping --> delivered: Khách bấm "Đã nhận hàng" hoặc admin ghi nhận
    pending --> cancelled: Khách hoặc admin huỷ, trả kho
    confirmed --> cancelled: Admin huỷ, trả kho
    shipping --> cancelled: Admin huỷ, trả kho
    delivered --> [*]: Khách đánh giá món
```

- Đặt hàng chạy trong một transaction và khoá dòng tồn kho (`lockForUpdate`). Hai người mua cùng lúc không thể mua vượt số hàng còn lại.
- Đơn COD tự chuyển sang "Đã thanh toán" khi giao thành công. Đơn chuyển khoản do admin ghi "Đã thanh toán" sau khi kiểm tra ngân hàng.

## Kiểm thử

Bộ test gồm 27 feature test, chạy trên CSDL riêng `snackshop_test` để không đụng dữ liệu thật. Mỗi test chạy trong một transaction và tự rollback, nên chạy bao nhiêu lần CSDL test cũng không đổi.

```bash
# Tạo CSDL test một lần (đổi tên snackshop_db thành snackshop_test)
sed "s/snackshop_db/snackshop_test/g" database/snack.sql | mysql -uroot

# Chạy test
php artisan test

# Xem danh sách từng test
php vendor/bin/phpunit --testdox
```

> [!NOTE]
> Trên Windows không có `sed`: mở `database/snack.sql` trong HeidiSQL, đổi hai chỗ `snackshop_db` ở đầu file thành `snackshop_test` rồi chạy. Cổng MySQL dùng cho test nằm trong `phpunit.xml` (đang là `3307`, sửa thành `3306` nếu máy bạn dùng cổng mặc định).

| File | Kiểm tra |
|---|---|
| [`TimKiemSanPhamTest`](tests/Feature/TimKiemSanPhamTest.php) | Tìm theo tên, lọc độ cay và giá ngay trong SQL, phân trang |
| [`DangKyTest`](tests/Feature/DangKyTest.php) | Đăng ký tạo tài khoản khách, mật khẩu được mã hoá, chặn email trùng |
| [`DatHangTest`](tests/Feature/DatHangTest.php) | Phải đăng nhập mới thanh toán, đặt hàng trừ kho và tính phí ship, không đặt quá tồn kho, huỷ đơn thì trả kho |
| [`DanhGiaTest`](tests/Feature/DanhGiaTest.php) | Chỉ đánh giá được món trong đơn đã giao của chính mình |
| [`QuanTriDonHangTest`](tests/Feature/QuanTriDonHangTest.php) | Phân quyền admin, chuyển trạng thái đúng thứ tự, giao COD tự ghi đã thanh toán, khoá tài khoản |
| [`ThongKeTest`](tests/Feature/ThongKeTest.php) | Doanh thu chỉ tính đơn đã thu tiền, bán chạy, tồn kho thấp |
| [`SoDienThoaiTest`](tests/Feature/SoDienThoaiTest.php) | Số điện thoại đúng 10 chữ số và đầu số di động, đổi `+84` về `0`, áp dụng cả lúc thanh toán |

## Cấu trúc thư mục

```
├── app/
│   ├── Http/
│   │   ├── Controllers/        # Controller phía khách
│   │   │   └── Admin/          # Controller trang quản trị
│   │   └── Middleware/         # EnsureAdmin, LogoutBlockedUser
│   ├── Models/                 # 13 model Eloquent, mỗi model một bảng
│   ├── Services/
│   │   ├── CatalogService.php  # Tìm kiếm, lọc, sắp xếp, phân trang sản phẩm
│   │   └── CartService.php     # Giỏ hàng: session cho khách, CSDL cho thành viên
│   └── Support/Money.php       # Định dạng tiền VND
├── config/shop.php             # Hotline, địa chỉ, tài khoản ngân hàng, mạng xã hội
├── database/
│   ├── snack.sql               # Cấu trúc 13 bảng và dữ liệu mẫu
│   └── seeders/                # DemoCatalogSeeder: 21 món mẫu
├── public/
│   ├── css/app.css             # Toàn bộ giao diện
│   └── js/                     # app.js, shop.js, product.js, admin.js (jQuery)
├── resources/views/
│   ├── layouts/                # Khung trang khách và trang quản trị
│   ├── shop/                   # Trang chủ, danh sách, chi tiết, giỏ, thanh toán
│   ├── account/                # Đơn hàng của tôi
│   ├── admin/                  # Các trang quản trị
│   └── pages/help.blade.php    # Trang hỗ trợ khách hàng
├── routes/web.php              # Toàn bộ đường dẫn
├── tests/Feature/              # 27 feature test
├── DESIGN.md                   # Màu, chữ, khoảng cách, component
└── docs/screenshots/           # Ảnh dùng trong README
```

## Cấu hình cửa hàng

Thông tin hiện ở footer, trang hỗ trợ và khung chuyển khoản nằm trong [`config/shop.php`](config/shop.php). Bạn sửa trực tiếp file đó, hoặc đặt trong `.env`:

```dotenv
SHOP_HOTLINE="0900 000 000"
SHOP_EMAIL=hotro@snackzone.vn
SHOP_ADDRESS="12 Nguyễn Văn Bảo, Phường 4, Gò Vấp, TP. Hồ Chí Minh"
SHOP_BANK_NAME=Vietcombank
SHOP_BANK_ACCOUNT="0123 456 789"
SHOP_BANK_OWNER="CONG TY SNACKZONE"
SHOP_FACEBOOK=https://facebook.com/...
```

> [!IMPORTANT]
> Các giá trị mặc định là **thông tin mẫu**. Thay bằng thông tin thật trước khi dùng. Link mạng xã hội để trống thì icon tự ẩn.

Phí giao hàng (25.000đ) và ngưỡng miễn phí giao hàng (300.000đ) nằm trong `app/Http/Controllers/CheckoutController.php`. Ảnh sản phẩm tải lên được lưu ở `public/uploads/products`. Món chưa có ảnh hiện nhãn bao bì vẽ bằng chữ.

## Xử lý sự cố

<details>
<summary><b>Cổng 3306 đã bị chiếm (máy có cả WAMP và Laragon)</b></summary>

MySQL của WAMP thường giữ cổng 3306. Chạy MySQL của Laragon ở cổng khác, ví dụ 3307, rồi đặt `DB_PORT=3307` trong `.env`.
</details>

<details>
<summary><b>Lỗi <code>No application encryption key has been specified</code></b></summary>

Chạy `php artisan key:generate`.
</details>

<details>
<summary><b>Tài khoản demo báo sai mật khẩu</b></summary>

Chạy `php artisan snack:demo-passwords` để đặt lại mật khẩu `Snack@123`.
</details>

<details>
<summary><b>Sửa CSS hoặc JS mà trình duyệt không đổi</b></summary>

Nhấn `Ctrl + F5` để tải lại trang, bỏ qua bộ nhớ đệm.
</details>

<details>
<summary><b>Test báo <code>Unknown database 'snackshop_test'</code></b></summary>

Bạn chưa tạo CSDL test. Xem mục [Kiểm thử](#kiểm-thử).
</details>

---

<div align="center">
<sub>Đồ án môn học: Xây dựng website thương mại điện tử bán đồ ăn vặt.</sub>
</div>
