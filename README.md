<div align="center">

<img src="docs/logo.svg" alt="" width="80" height="80">

# SnackZone

**Website bán đồ ăn vặt đóng gói: đúng vị, đúng gram.**

Khách tìm món theo vị, độ cay, kiểu đóng gói và giá, đặt hàng, theo dõi đơn và đánh giá món đã mua.<br>
Cửa hàng quản lý danh mục, sản phẩm, đơn hàng, khuyến mãi, thành viên và xem thống kê bán hàng.

![PHP](https://img.shields.io/badge/PHP-8.1%2B%20thuần-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL%208%20%2F%20MariaDB-PDO-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)
![jQuery](https://img.shields.io/badge/jQuery-3.7-0769AD?logo=jquery&logoColor=white)
![XAMPP](https://img.shields.io/badge/chạy%20trên-XAMPP%20%7C%20Laragon-FB7A24)

[Tính năng](#tính-năng) · [Ảnh chụp](#ảnh-chụp-màn-hình) · [Cài đặt](#cài-đặt) · [Cơ sở dữ liệu](#cơ-sở-dữ-liệu) · [Luồng xử lý](#luồng-xử-lý-backend)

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
- [Quy tắc nghiệp vụ](#quy-tắc-nghiệp-vụ)
- [Luồng xử lý backend](#luồng-xử-lý-backend)
- [Bảo mật](#bảo-mật)
- [Cấu trúc thư mục](#cấu-trúc-thư-mục)
- [Cấu hình cửa hàng](#cấu-hình-cửa-hàng)
- [Xử lý sự cố](#xử-lý-sự-cố)

## Tính năng

### Khách hàng

| Chức năng | Mô tả |
|---|---|
| Tìm kiếm nhiều tiêu chí | Từ khoá (tên, mô tả, thành phần, vị, SKU), danh mục, khoảng giá, vị, độ cay, kiểu đóng gói, số sao, còn hàng. Mọi bộ lọc chạy **trong câu truy vấn SQL**, trình duyệt chỉ nhận đúng một trang kết quả. |
| Danh sách có phân trang | 12, 24 hoặc 36 món một trang. Sắp xếp theo mới nhất, bán chạy, đánh giá, giá, tên. Kết quả tải lại bằng AJAX (jQuery), vẫn chạy khi tắt JavaScript. |
| Trang chủ | Món mới lên kệ, bán chạy trong tháng, được đánh giá cao. |
| Chi tiết sản phẩm | Chọn phân loại (vị, độ cay, khối lượng), xem thành phần, dị ứng, xuất xứ, bảo quản, hạn dùng, năng lượng, chứng nhận ATTP và đánh giá. |
| Giỏ hàng | Khách vãng lai lưu trong session. Thành viên lưu trong CSDL, giỏ được gộp khi đăng nhập. |
| Đặt hàng | Địa chỉ giao, mã giảm giá, miễn phí giao hàng từ 300.000đ, thanh toán COD hoặc chuyển khoản (hiện sẵn số tài khoản, số tiền, nội dung). |
| Đơn hàng của tôi | Theo dõi trạng thái và lịch sử đơn, tự huỷ khi đơn còn chờ xác nhận, bấm "Đã nhận hàng" khi đơn đang giao. |
| Đánh giá | Chỉ đánh giá được món trong đơn **đã giao** của chính mình, mỗi món một lần. Đánh giá chờ cửa hàng duyệt. |
| Tài khoản | Đăng ký, đăng nhập, ghi nhớ đăng nhập, mật khẩu mã hoá bcrypt, số điện thoại đúng 10 chữ số. Tài khoản bị khoá bị đăng xuất ngay. |

### Quản trị (`/admin`)

| Chức năng | Mô tả |
|---|---|
| Thống kê | Doanh thu theo tháng và năm (chỉ tính đơn đã thu tiền), tiền đang chờ thu, bán chạy, đánh giá cao, chưa bán được, tồn kho thấp. |
| Danh mục | Thêm, sửa, ẩn, xoá danh mục và danh mục con. Không xoá được danh mục còn sản phẩm. |
| Sản phẩm | Thông tin riêng của đồ ăn vặt (thành phần, dị ứng, xuất xứ, bảo quản, hạn dùng, calo, ATTP), nhiều phân loại với SKU, giá, tồn kho, ngưỡng cảnh báo, nhiều ảnh. Mọi thay đổi tồn kho ghi vào sổ kho. Sản phẩm chưa bán thì xoá được, đã bán thì chỉ ẩn. |
| Đơn hàng | Xử lý đúng thứ tự Chờ xác nhận → Đã xác nhận → Đang giao → Đã giao. Huỷ đơn thì hàng tự trả về kho. Lịch sử đổi trạng thái của từng đơn. |
| Khuyến mãi | Giảm theo phần trăm hoặc số tiền, đơn tối thiểu, mức giảm tối đa, giới hạn tổng lượt và lượt mỗi khách, thời gian hiệu lực, áp dụng cho danh mục hoặc sản phẩm. |
| Thành viên | Tìm kiếm, phân quyền, khoá và mở khoá tài khoản. Admin không tự khoá chính mình được. |
| Đánh giá | Duyệt hoặc từ chối đánh giá của khách (AJAX). |

Giao diện có chế độ **sáng và tối**, dùng tốt trên điện thoại, máy tính bảng và máy tính.

## Ảnh chụp màn hình

<table>
  <tr>
    <td width="50%"><img src="docs/screenshots/catalog.png" alt="Danh sách sản phẩm với bộ lọc"><br><sub>Danh sách sản phẩm, lọc trong SQL</sub></td>
    <td width="50%"><img src="docs/screenshots/product.png" alt="Chi tiết sản phẩm"><br><sub>Chi tiết sản phẩm, chọn phân loại</sub></td>
  </tr>
  <tr>
    <td><img src="docs/screenshots/cart.png" alt="Giỏ hàng"><br><sub>Giỏ hàng</sub></td>
    <td><img src="docs/screenshots/admin-dashboard.png" alt="Trang thống kê"><br><sub>Thống kê doanh thu, bán chạy, tồn kho thấp</sub></td>
  </tr>
  <tr>
    <td><img src="docs/screenshots/admin-orders.png" alt="Quản lý đơn hàng"><br><sub>Quản lý đơn hàng</sub></td>
    <td><img src="docs/screenshots/admin-product-form.png" alt="Thêm sản phẩm"><br><sub>Thêm sản phẩm và phân loại</sub></td>
  </tr>
</table>

<p align="center">
  <img src="docs/screenshots/mobile-home.png" alt="Trang chủ trên điện thoại" width="260">
</p>

## Công nghệ

| Phần | Công nghệ |
|---|---|
| Backend | **PHP thuần** 8.1 trở lên, không dùng framework. Kết nối CSDL bằng PDO, câu lệnh có tham số |
| Frontend | HTML, CSS, Bootstrap 5.3, Bootstrap Icons, jQuery 3.7 (để sẵn trong `assets/vendor`, chạy được khi không có mạng) |
| Cơ sở dữ liệu | MySQL 8 hoặc MariaDB 10.4+, 18 bảng, 29 khoá ngoại, 14 ràng buộc CHECK, 4 trigger |
| Môi trường | XAMPP hoặc Laragon trên Windows, phpMyAdmin hoặc HeidiSQL |

Không cần Composer, Node.js hay bước build nào: chép thư mục vào `htdocs` là chạy.

## Cài đặt

### Yêu cầu

- PHP 8.1 trở lên, bật extension `pdo_mysql`, `mbstring`, `fileinfo` (XAMPP và Laragon bật sẵn)
- MySQL 8 hoặc MariaDB 10.4+

### Các bước

**1. Chép mã nguồn.** Giải nén và chép thư mục `snackzone` vào:

- XAMPP: `C:\xampp\htdocs\snackzone`
- Laragon: `C:\laragon\www\snackzone`

Tên thư mục đặt gì cũng được, web tự nhận đường dẫn.

**2. Tạo cơ sở dữ liệu.** Mở phpMyAdmin, bấm tab **Import** ở trang chính (không cần chọn hay tạo CSDL trước), chọn file [`database/install.sql`](database/install.sql) rồi bấm Import. File tự tạo CSDL `snackshop_db` cùng 18 bảng, khoá ngoại, trigger và dữ liệu mẫu. Hoặc dùng dòng lệnh:

```bash
mysql -uroot -p < database/install.sql
```

> [!WARNING]
> `install.sql` xoá các bảng cũ trong `snackshop_db` rồi tạo lại. Dữ liệu bạn nhập thử trước đó sẽ mất.

**3. Kiểm tra `includes/config.php`.** Mặc định là máy `127.0.0.1`, cổng `3306`, user `root`, mật khẩu trống. Nếu MySQL của bạn có mật khẩu, điền vào dòng `'pass' => ''`.

**4. Mở web.**

- Cửa hàng: <http://localhost/snackzone/>
- Quản trị: <http://localhost/snackzone/admin/>

Thư mục `uploads/products/` cần quyền ghi để tải ảnh sản phẩm (trên Windows mặc định đã được).

## Tài khoản demo

`install.sql` đã đặt sẵn mật khẩu `Snack@123` cho các tài khoản sau:

| Vai trò | Email |
|---|---|
| Quản trị viên | `admin@snack.local` |
| Khách hàng | `an@snack.local` |
| Khách hàng | `binh@snack.local` |

Mã giảm giá có sẵn: `ANVAT10`, `FREESHIP15`.

## Cơ sở dữ liệu

CSDL có 18 bảng chia 5 nhóm. Sản phẩm không chỉ có mã, tên, giá, số lượng. Mỗi **sản phẩm** có thông tin chung (thành phần, chất gây dị ứng, xuất xứ, cách bảo quản, hạn dùng, năng lượng, chứng nhận ATTP) và chia thành nhiều **phân loại** (`product_variants`). Mỗi phân loại có vị, độ cay, khối lượng tịnh, kiểu đóng gói, giá, tồn kho và ngưỡng cảnh báo riêng.

| Nhóm | Bảng |
|---|---|
| Sản phẩm | `categories`, `products`, `product_variants`, `product_images` |
| Người dùng | `users`, `addresses` |
| Giỏ hàng | `carts`, `cart_items` |
| Đơn hàng | `orders`, `order_items`, `payments`, `order_status_histories`, `stock_movements` |
| Khuyến mãi, đánh giá | `promotions`, `promotion_categories`, `promotion_products`, `promotion_usages`, `reviews` |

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
    product_variants ||--o{ stock_movements : "sổ kho"
    orders ||--o{ order_items : "gồm"
    orders ||--o{ payments : "thanh toán"
    orders ||--o{ order_status_histories : "lịch sử"
    promotions ||--o{ orders : "áp dụng"
    promotions ||--o{ promotion_usages : "lượt dùng"
    promotions ||--o{ promotion_categories : "phạm vi"
    promotions ||--o{ promotion_products : "phạm vi"
    addresses ||--o{ orders : "giao tới"
    order_items ||--o| reviews : "đánh giá"

    products {
        bigint id PK
        bigint category_id FK
        varchar name
        varchar slug UK
        text ingredients "thành phần"
        varchar allergens "dị ứng"
        varchar origin "xuất xứ"
        text storage_instructions "bảo quản"
        smallint shelf_life_days "hạn dùng"
        smallint calories_per_100g "năng lượng"
        varchar food_safety_cert "ATTP"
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

Ràng buộc chính:

- **UNIQUE:** email, số điện thoại, slug sản phẩm, SKU, mã đơn, mã khuyến mãi. `cart_items(cart_id, variant_id)` để một món không lặp trong giỏ, `reviews.order_item_id` để mỗi món đã mua chỉ đánh giá một lần.
- **CHECK:** số sao từ 1 đến 5, giá không âm, khối lượng lớn hơn 0, `grand_total = subtotal - discount_amount + shipping_fee`, giảm giá không vượt tiền hàng, giảm theo % tối đa 100, ngày kết thúc khuyến mãi sau ngày bắt đầu.
- **Tồn kho** kiểu `UNSIGNED` nên không thể âm.
- **TRIGGER:** chặn đánh giá khi đơn chưa giao hoặc món không thuộc đơn của người đó, chặn đơn dùng địa chỉ của người khác.

Mỗi dòng đơn hàng lưu **bản chụp** tên món, SKU và giá lúc mua (các cột `*_snapshot`, `unit_price`), nên sửa sản phẩm về sau không làm sai đơn cũ.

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

- Thứ tự hợp lệ nằm trong hằng số `ORDER_FLOW` (`includes/models.php`). Bước nhảy sai (ví dụ chờ xác nhận sang đã giao) bị từ chối.
- Đặt hàng chạy trong một transaction và khoá dòng tồn kho (`SELECT ... FOR UPDATE`). Hai người mua cùng lúc không thể mua vượt số hàng còn lại.
- Thanh toán chỉ đi một chiều: chưa thanh toán → đã thanh toán → đã hoàn tiền (`PAYMENT_FLOW`). Đơn COD tự chuyển sang "Đã thanh toán" khi giao thành công. Đơn chuyển khoản do admin ghi nhận sau khi kiểm tra ngân hàng. Huỷ đơn đã thanh toán thì tự chuyển sang "Đã hoàn tiền".

## Quy tắc nghiệp vụ

| Quy tắc | Xử lý ở |
|---|---|
| Giá tính lại từ CSDL lúc đặt hàng, không tin giá gửi từ trình duyệt | `place_order()` trong `includes/orders.php` |
| Phí giao hàng 25.000đ, miễn phí khi tiền hàng từ 300.000đ | `shipping_for()` trong `includes/models.php`, số tiền ở `includes/config.php` |
| Mã giảm giá: còn hiệu lực, còn lượt, chưa vượt lượt mỗi khách, đủ đơn tối thiểu, đúng phạm vi danh mục hoặc sản phẩm, không vượt mức giảm tối đa | `promo_discount()` trong `includes/orders.php` |
| Huỷ đơn: trả kho, trả lượt dùng mã, huỷ thanh toán đang chờ | `cancel_order_effects()` trong `includes/orders.php` |
| Mọi thay đổi tồn kho đều ghi sổ kho (nhập, bán, huỷ, điều chỉnh) | `log_stock()` → bảng `stock_movements` |
| Doanh thu chỉ tính đơn đã thu tiền và không bị huỷ | `admin/index.php` |
| Sản phẩm, phân loại, mã giảm giá đã có trong đơn thì chỉ ẩn, không xoá | `admin/san-pham.php`, `admin/san-pham-form.php`, `admin/khuyen-mai.php` |
| Mỗi món tối đa 99 gói trong giỏ, không vượt tồn kho | `gio-hang.php`, `includes/cart.php` |

## Luồng xử lý backend

Không có router hay controller: **mỗi trang là một file `.php`**. Mọi file theo cùng một khuôn:

```php
<?php
require __DIR__ . '/includes/bootstrap.php';   // 1. nạp session, CSDL, hàm dùng chung
require_login();                                // 2. kiểm tra quyền (admin: require_admin())

if (is_post()) {                                // 3. xử lý form
    verify_csrf();
    // đọc input → validate → ghi CSDL → toast() → redirect()
}

$rows = rows('SELECT ... WHERE x = ?', [$x]);   // 4. lấy dữ liệu hiển thị
?>
<!-- 5. HTML, in dữ liệu bằng <?= e($bien) ?> -->
```

| Trang | Khách hàng | Quản trị |
|---|---|---|
| Trang chủ, danh sách, chi tiết | `index.php`, `san-pham.php`, `chi-tiet.php` | |
| Giỏ hàng, thanh toán | `gio-hang.php`, `thanh-toan.php` | |
| Đơn hàng | `don-hang.php`, `don-hang-chi-tiet.php` | `admin/don-hang.php`, `admin/don-hang-chi-tiet.php` |
| Đánh giá | `danh-gia.php` | `admin/danh-gia.php` |
| Tài khoản | `dang-nhap.php`, `dang-ky.php`, `dang-xuat.php` | `admin/thanh-vien.php` |
| Danh mục, sản phẩm | | `admin/danh-muc.php`, `admin/danh-muc-form.php`, `admin/san-pham.php`, `admin/san-pham-form.php` |
| Khuyến mãi | | `admin/khuyen-mai.php`, `admin/khuyen-mai-form.php` |
| Thống kê | | `admin/index.php` |
| Hỗ trợ | `ho-tro.php` | |

> [!NOTE]
> `don-hang-chi-tiet.php` và `san-pham.php` có hai bản cùng tên: một ở thư mục gốc (trang khách), một trong `admin/` (trang quản trị). Khi chép đè file, nhớ chép đúng thư mục.

## Bảo mật

| Nguy cơ | Cách chống |
|---|---|
| SQL injection | PDO prepared statement, mọi giá trị đi qua tham số `?` |
| XSS | In dữ liệu bằng hàm `e()` (`htmlspecialchars`) |
| CSRF | Mọi form POST và AJAX gửi token `_token`, kiểm tra bằng `hash_equals` |
| Lộ mật khẩu | Mã hoá bằng `password_hash` (bcrypt) |
| Dò mật khẩu | Sai quá 10 lần trong 1 phút thì tạm chặn đăng nhập |
| Vào trang admin trái phép | `require_admin()` ở đầu mọi file trong `admin/`, trả lỗi 403 |
| Xem đơn của người khác | Đơn không thuộc `user_id` của người đang đăng nhập thì báo không tìm thấy (404) |
| Tải file độc hại | Ảnh kiểm tra kiểu thật bằng `finfo` (chỉ JPG, PNG, WEBP), tối đa 3 MB, đặt tên ngẫu nhiên |

## Cấu trúc thư mục

```
snackzone/
├── index.php, san-pham.php, chi-tiet.php      # Trang chủ, danh sách, chi tiết
├── gio-hang.php, thanh-toan.php               # Giỏ hàng, đặt hàng
├── don-hang.php, don-hang-chi-tiet.php        # Đơn hàng của tôi
├── danh-gia.php                               # Gửi đánh giá
├── dang-nhap.php, dang-ky.php, dang-xuat.php  # Tài khoản
├── ho-tro.php                                 # Trang hỗ trợ khách hàng
├── admin/                                     # Các trang quản trị
├── includes/
│   ├── config.php       # Kết nối CSDL, thông tin cửa hàng, phí ship
│   ├── bootstrap.php    # Nạp mọi thứ, tự tính đường dẫn gốc
│   ├── db.php           # PDO: q(), rows(), row(), val(), insert(), update(), transaction()
│   ├── helpers.php      # Input, CSRF, flash, validate, phân trang, định dạng
│   ├── auth.php         # Đăng nhập, ghi nhớ đăng nhập, phân quyền
│   ├── models.php       # Hằng số trạng thái, ORDER_FLOW, PAYMENT_FLOW, nhãn hiển thị
│   ├── catalog.php      # Tìm kiếm, lọc, sắp xếp, bán chạy, đánh giá cao
│   ├── cart.php         # Giỏ hàng: session cho khách, CSDL cho thành viên
│   ├── orders.php       # Đặt hàng, mã giảm giá, đổi trạng thái, sổ kho
│   ├── view.php         # Thẻ sản phẩm, sao, phân trang, trạng thái
│   └── layout/          # Đầu trang, chân trang của cửa hàng và trang quản trị
├── assets/
│   ├── css/app.css      # Toàn bộ giao diện
│   ├── js/              # app.js, shop.js, product.js, cart.js, checkout.js, admin.js, admin-reviews.js
│   └── vendor/          # Bootstrap, Bootstrap Icons, jQuery
├── database/
│   ├── install.sql      # File cần import: 18 bảng, khoá ngoại, trigger, dữ liệu mẫu
│   └── ...              # snack.sql, snack_v2_patch*.sql, demo_data.sql: bản gốc để tham khảo
├── uploads/products/    # Ảnh sản phẩm tải lên
└── docs/                # Logo, ảnh dùng trong README
```

## Cấu hình cửa hàng

Thông tin hiện ở footer, trang hỗ trợ và khung chuyển khoản nằm trong [`includes/config.php`](includes/config.php):

```php
'shop' => [
    'hotline' => '0900 000 000',
    'email'   => 'hotro@snackzone.vn',
    'address' => '12 Nguyễn Văn Bảo, Phường 4, Gò Vấp, TP. Hồ Chí Minh',
    'bank'    => ['name' => 'Vietcombank', 'account' => '0123 456 789', 'owner' => 'CONG TY SNACKZONE'],
    'social'  => ['facebook' => '', 'instagram' => '', 'tiktok' => ''],
],
'shipping_fee'   => 25000,
'free_ship_from' => 300000,
'debug'          => true,
```

> [!IMPORTANT]
> Các giá trị mặc định là **thông tin mẫu**. Link mạng xã hội để trống thì icon tự ẩn. Đặt `'debug' => false` khi chạy thật để không hiện chi tiết lỗi.

Ảnh sản phẩm tải lên được lưu ở `uploads/products`. Món chưa có ảnh hiện nhãn bao bì vẽ bằng chữ.

## Xử lý sự cố

<details>
<summary><b>Import báo <code>#1824 Failed to open the referenced table 'users'</code></b></summary>

Bạn đang import `snack.sql` gốc. Hãy import `database/install.sql`: file này tạo bảng đúng thứ tự khoá ngoại.
</details>

<details>
<summary><b>Import báo lỗi ở dòng <code>WITH PARSER ngram</code></b></summary>

MariaDB (XAMPP) không hỗ trợ ngram. `install.sql` đã bỏ phần này, hãy dùng `install.sql` thay cho `snack_v2_patch.sql`.
</details>

<details>
<summary><b>Trang báo <code>Access denied for user 'root'@'localhost'</code> (lỗi 1045)</b></summary>

MySQL của bạn có đặt mật khẩu. Điền mật khẩu vào `'pass'` trong `includes/config.php`, cùng mật khẩu bạn dùng để đăng nhập phpMyAdmin.
</details>

<details>
<summary><b>Trang báo <code>Unknown database 'snackshop_db'</code> (lỗi 1049)</b></summary>

Bạn chưa import CSDL. Xem bước 2 phần [Cài đặt](#cài-đặt).
</details>

<details>
<summary><b>Trang trắng, không có màu, chỉ hiện chữ</b></summary>

CSS và JS không tải được. Nhấn `Ctrl + F5`. Nếu vẫn lỗi, kiểm tra thư mục `assets/` còn đủ và mở web đúng đường dẫn tới thư mục chứa `index.php`.
</details>

<details>
<summary><b>Lỗi <code>Failed opening required '.../../includes/bootstrap.php'</code></b></summary>

Một file trong `admin/` bị chép nhầm ra thư mục gốc (thường là `don-hang-chi-tiet.php` hoặc `san-pham.php`). Lấy lại file gốc trong bản zip và chép file admin vào đúng `admin/`.
</details>

<details>
<summary><b>Tài khoản demo báo sai mật khẩu</b></summary>

Import lại `database/install.sql` để đặt lại mật khẩu `Snack@123`.
</details>

<details>
<summary><b>Sửa CSS hoặc JS mà trình duyệt không đổi</b></summary>

Nhấn `Ctrl + F5` để tải lại trang, bỏ qua bộ nhớ đệm.
</details>

---

<div align="center">
<sub>Đồ án môn học: Xây dựng website thương mại điện tử bán đồ ăn vặt.</sub>
</div>
