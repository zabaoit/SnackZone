---
title: "TÀI LIỆU THIẾT KẾ"
subtitle: "Thiết kế dữ liệu · Thiết kế xử lý · Thiết kế giao diện – Website bán đồ ăn vặt SnackZone"
author: "Sinh viên thực hiện: [Họ tên – MSSV] · Giảng viên hướng dẫn: [Họ tên GVHD]"
date: "Phiên bản 1.0 – Tháng 12/2026"
lang: vi
toc-title: "MỤC LỤC"
---

# Giới thiệu

Tài liệu mô tả thiết kế chi tiết của website SnackZone ở ba khía cạnh: **dữ liệu** (CSDL MySQL `snackshop_db`), **xử lý** (kiến trúc, đường dẫn, thuật toán nghiệp vụ) và **giao diện** (hệ thống thiết kế, bố cục, các màn hình). Mọi thông tin được lấy từ mã nguồn và CSDL đang chạy.

# PHẦN A. THIẾT KẾ DỮ LIỆU

## Tổng quan cơ sở dữ liệu

| Thuộc tính | Giá trị |
|---|---|
| Hệ quản trị | MySQL 8 (InnoDB) |
| Tên CSDL | `snackshop_db` |
| Bảng mã / collation | `utf8mb4` / `utf8mb4_unicode_ci` |
| Số bảng nghiệp vụ | 13 |
| Số cột | 141 |
| Số khoá ngoại | 17 |
| Số ràng buộc CHECK | 11 |
| File tạo CSDL | `database/snack.sql` (cấu trúc + dữ liệu mẫu) |
| Dữ liệu mẫu | 3 tài khoản, 4 danh mục, 8 sản phẩm, 10 phân loại, 4 đơn hàng; thêm 21 món bằng `DemoCatalogSeeder` |

Ngoài 13 bảng nghiệp vụ, Laravel dùng session lưu trong file (`SESSION_DRIVER=file`) nên không cần bảng hệ thống. File `snack_v2_patch.sql` đề xuất mở rộng lên 25 bảng (xem mục "Hướng mở rộng").

## Sơ đồ ERD

![Hình A1. Sơ đồ ERD CSDL snackshop_db](so_do/ERD01_csdl.png)

## Mô hình quan hệ

Ký hiệu: **gạch chân** = khoá chính, *nghiêng* = khoá ngoại.

- **users** (<u>id</u>, full_name, email, phone, password, role, status, email_verified_at, remember_token, created_at, updated_at)
- **addresses** (<u>id</u>, *user_id*, receiver_name, receiver_phone, address_line, ward, district, province, is_default, created_at, updated_at)
- **carts** (<u>id</u>, *user_id*, created_at, updated_at)
- **cart_items** (<u>id</u>, *cart_id*, *variant_id*, quantity, created_at, updated_at)
- **categories** (<u>id</u>, *parent_id*, name, slug, description, is_active, created_at, updated_at)
- **products** (<u>id</u>, *category_id*, name, slug, short_description, description, ingredients, allergens, origin, storage_instructions, shelf_life_days, is_active, created_at, updated_at)
- **product_variants** (<u>id</u>, *product_id*, sku, flavor, spice_level, net_weight_g, packaging_type, price, stock_quantity, low_stock_threshold, is_active, created_at, updated_at)
- **product_images** (<u>id</u>, *product_id*, image_path, alt_text, sort_order, created_at)
- **promotions** (<u>id</u>, code, name, description, discount_type, discount_value, max_discount_amount, min_order_amount, usage_limit, used_count, starts_at, ends_at, is_active, created_at, updated_at)
- **orders** (<u>id</u>, order_code, *user_id*, *address_id*, *promotion_id*, promotion_code_snapshot, recipient_name, recipient_phone, shipping_address_line, shipping_ward, shipping_district, shipping_province, order_status, payment_status, payment_method, subtotal, discount_amount, shipping_fee, grand_total, note, placed_at, delivered_at, cancelled_at, created_at, updated_at)
- **order_items** (<u>id</u>, *order_id*, *variant_id*, product_name_snapshot, sku_snapshot, variant_label_snapshot, unit_price, quantity, line_total, created_at)
- **payments** (<u>id</u>, *order_id*, method, transaction_ref, amount, status, paid_at, created_at, updated_at)
- **reviews** (<u>id</u>, *user_id*, *product_id*, *order_item_id*, rating, comment, status, created_at, updated_at)

## Các quyết định thiết kế quan trọng

1. **Tách sản phẩm và phân loại.** `products` giữ thông tin chung (thành phần, dị ứng, xuất xứ, bảo quản, hạn dùng); `product_variants` giữ từng cách bán (vị, độ cay, khối lượng, đóng gói) với SKU, giá, tồn kho, ngưỡng cảnh báo riêng. Ràng buộc `uq_variants_option` chặn hai phân loại trùng hệt nhau trong cùng sản phẩm.
2. **Bản chụp trong đơn hàng.** `order_items` lưu `product_name_snapshot`, `sku_snapshot`, `variant_label_snapshot`, `unit_price`; `orders` lưu địa chỉ giao và `promotion_code_snapshot`. Sửa sản phẩm, địa chỉ hay mã giảm giá về sau không làm sai đơn cũ.
3. **Danh mục tự tham chiếu.** `categories.parent_id` trỏ về chính bảng, xoá danh mục cha thì con thành gốc (`ON DELETE SET NULL`).
4. **Toàn vẹn tiền tệ trong CSDL.** CHECK `ck_orders_amounts` buộc `grand_total = subtotal − discount_amount + shipping_fee` và tiền giảm không vượt tiền hàng; CHECK `ck_order_items_values` buộc `line_total = unit_price × quantity`.
5. **Mỗi dòng đơn một đánh giá.** `reviews.order_item_id` là UNIQUE, nên chỉ người đã mua mới có dòng đơn để đánh giá, và mỗi lần mua đánh giá một lần.
6. **Chính sách xoá.** Dữ liệu sở hữu (địa chỉ, giỏ, ảnh) dùng `CASCADE`; dữ liệu lịch sử (đơn, dòng đơn, thanh toán, đánh giá, sản phẩm có đơn) dùng `RESTRICT` để không mất lịch sử.
7. **Chỉ mục phục vụ truy vấn.** `idx_products_category_active`, `idx_products_newest`, `idx_variants_price`, `idx_orders_status_placed`, `idx_orders_user_placed`, `idx_reviews_product_status` phục vụ lọc sản phẩm, trang chủ, danh sách đơn và thống kê.

## Từ điển dữ liệu

### Bảng `users` – Tài khoản người dùng (khách hàng và quản trị viên)

| STT | Tên cột | Kiểu dữ liệu | Null | Mặc định | Khoá | Mô tả |
|---|---|---|---|---|---|---|
| 1 | `id` | bigint unsigned | Không |  | PK | Khoá chính, tự tăng |
| 2 | `full_name` | varchar(120) | Không |  |  | Họ tên |
| 3 | `email` | varchar(190) | Không |  | UK | Email đăng nhập |
| 4 | `phone` | varchar(20) | Có |  | UK | Số điện thoại (10 số) |
| 5 | `password` | varchar(255) | Không |  |  | Mật khẩu đã băm bcrypt |
| 6 | `role` | enum(customer, admin) | Không | customer |  | Vai trò: customer, admin |
| 7 | `status` | enum(active, blocked) | Không | active |  | Trạng thái: active, blocked |
| 8 | `email_verified_at` | datetime | Có |  |  | Thời điểm xác minh email |
| 9 | `remember_token` | varchar(100) | Có |  |  | Token ghi nhớ đăng nhập |
| 10 | `created_at` | timestamp | Không | now() |  | Thời điểm tạo |
| 11 | `updated_at` | timestamp | Không | now() |  | Thời điểm cập nhật |

Ràng buộc duy nhất: (email); (phone).

### Bảng `addresses` – Sổ địa chỉ giao hàng của thành viên

| STT | Tên cột | Kiểu dữ liệu | Null | Mặc định | Khoá | Mô tả |
|---|---|---|---|---|---|---|
| 1 | `id` | bigint unsigned | Không |  | PK | Khoá chính, tự tăng |
| 2 | `user_id` | bigint unsigned | Không |  | FK → users.id | Người dùng sở hữu |
| 3 | `receiver_name` | varchar(120) | Không |  |  | Tên người nhận |
| 4 | `receiver_phone` | varchar(20) | Không |  |  | SĐT người nhận |
| 5 | `address_line` | varchar(255) | Không |  |  | Số nhà, đường |
| 6 | `ward` | varchar(120) | Không |  |  | Phường/xã |
| 7 | `district` | varchar(120) | Không |  |  | Quận/huyện |
| 8 | `province` | varchar(120) | Không |  |  | Tỉnh/thành phố |
| 9 | `is_default` | tinyint(1) | Không | 0 |  | Địa chỉ mặc định |
| 10 | `created_at` | timestamp | Không | now() |  | Thời điểm tạo |
| 11 | `updated_at` | timestamp | Không | now() |  | Thời điểm cập nhật |

Khoá ngoại: `user_id` → `users` (khi xoá: CASCADE).

Chỉ mục: idx_addresses_user (user_id).

### Bảng `carts` – Giỏ hàng của thành viên (mỗi người một giỏ)

| STT | Tên cột | Kiểu dữ liệu | Null | Mặc định | Khoá | Mô tả |
|---|---|---|---|---|---|---|
| 1 | `id` | bigint unsigned | Không |  | PK | Khoá chính, tự tăng |
| 2 | `user_id` | bigint unsigned | Không |  | FK → users.id, UK | Người dùng sở hữu |
| 3 | `created_at` | timestamp | Không | now() |  | Thời điểm tạo |
| 4 | `updated_at` | timestamp | Không | now() |  | Thời điểm cập nhật |

Ràng buộc duy nhất: (user_id).

Khoá ngoại: `user_id` → `users` (khi xoá: CASCADE).

### Bảng `cart_items` – Các dòng trong giỏ hàng

| STT | Tên cột | Kiểu dữ liệu | Null | Mặc định | Khoá | Mô tả |
|---|---|---|---|---|---|---|
| 1 | `id` | bigint unsigned | Không |  | PK | Khoá chính, tự tăng |
| 2 | `cart_id` | bigint unsigned | Không |  | FK → carts.id, UK ghép | Giỏ hàng chứa dòng |
| 3 | `variant_id` | bigint unsigned | Không |  | FK → product_variants.id, UK ghép | Phân loại sản phẩm |
| 4 | `quantity` | int unsigned | Không |  |  | Số lượng |
| 5 | `created_at` | timestamp | Không | now() |  | Thời điểm tạo |
| 6 | `updated_at` | timestamp | Không | now() |  | Thời điểm cập nhật |

Ràng buộc duy nhất: (cart_id, variant_id).

Khoá ngoại: `cart_id` → `carts` (khi xoá: CASCADE); `variant_id` → `product_variants` (khi xoá: RESTRICT).

Ràng buộc CHECK: `ck_cart_items_qty`: (quantity > 0).

Chỉ mục: idx_cart_items_variant (variant_id).

### Bảng `categories` – Danh mục sản phẩm, hỗ trợ danh mục con

| STT | Tên cột | Kiểu dữ liệu | Null | Mặc định | Khoá | Mô tả |
|---|---|---|---|---|---|---|
| 1 | `id` | bigint unsigned | Không |  | PK | Khoá chính, tự tăng |
| 2 | `parent_id` | bigint unsigned | Có |  | FK → categories.id | Danh mục cha (NULL nếu là gốc) |
| 3 | `name` | varchar(120) | Không |  |  | Tên |
| 4 | `slug` | varchar(160) | Không |  | UK | Đường dẫn thân thiện, duy nhất |
| 5 | `description` | text | Có |  |  | Mô tả |
| 6 | `is_active` | tinyint(1) | Không | 1 |  | Đang hiển thị/đang bán |
| 7 | `created_at` | timestamp | Không | now() |  | Thời điểm tạo |
| 8 | `updated_at` | timestamp | Không | now() |  | Thời điểm cập nhật |

Ràng buộc duy nhất: (slug).

Khoá ngoại: `parent_id` → `categories` (khi xoá: SET NULL).

Chỉ mục: idx_categories_parent (parent_id).

### Bảng `products` – Thông tin chung của món ăn vặt

| STT | Tên cột | Kiểu dữ liệu | Null | Mặc định | Khoá | Mô tả |
|---|---|---|---|---|---|---|
| 1 | `id` | bigint unsigned | Không |  | PK | Khoá chính, tự tăng |
| 2 | `category_id` | bigint unsigned | Không |  | FK → categories.id | Danh mục |
| 3 | `name` | varchar(180) | Không |  |  | Tên |
| 4 | `slug` | varchar(210) | Không |  | UK | Đường dẫn thân thiện, duy nhất |
| 5 | `short_description` | varchar(500) | Có |  |  | Mô tả ngắn |
| 6 | `description` | text | Có |  |  | Mô tả |
| 7 | `ingredients` | text | Có |  |  | Thành phần |
| 8 | `allergens` | varchar(255) | Có |  |  | Chất gây dị ứng |
| 9 | `origin` | varchar(120) | Có |  |  | Xuất xứ |
| 10 | `storage_instructions` | text | Có |  |  | Cách bảo quản |
| 11 | `shelf_life_days` | smallint unsigned | Có |  |  | Hạn dùng (ngày) |
| 12 | `is_active` | tinyint(1) | Không | 1 |  | Đang hiển thị/đang bán |
| 13 | `created_at` | timestamp | Không | now() |  | Thời điểm tạo |
| 14 | `updated_at` | timestamp | Không | now() |  | Thời điểm cập nhật |

Ràng buộc duy nhất: (slug).

Khoá ngoại: `category_id` → `categories` (khi xoá: RESTRICT).

Ràng buộc CHECK: `ck_products_shelf_life`: ((shelf_life_days is null) or (shelf_life_days > 0)).

Chỉ mục: idx_products_category_active (category_id,is_active); idx_products_newest (is_active,created_at).

### Bảng `product_variants` – Phân loại bán của sản phẩm (vị, độ cay, khối lượng, đóng gói)

| STT | Tên cột | Kiểu dữ liệu | Null | Mặc định | Khoá | Mô tả |
|---|---|---|---|---|---|---|
| 1 | `id` | bigint unsigned | Không |  | PK | Khoá chính, tự tăng |
| 2 | `product_id` | bigint unsigned | Không |  | FK → products.id, UK ghép | Sản phẩm |
| 3 | `sku` | varchar(64) | Không |  | UK | Mã hàng duy nhất |
| 4 | `flavor` | varchar(80) | Không | Nguyên bản | UK ghép | Vị |
| 5 | `spice_level` | enum(none, mild, medium, hot, extra_hot) | Không | none | UK ghép | Độ cay: none, mild, medium, hot, extra_hot |
| 6 | `net_weight_g` | decimal(8, 2) | Không |  | UK ghép | Khối lượng tịnh (gram) |
| 7 | `packaging_type` | enum(bag, box, jar, pack) | Không | bag | UK ghép | Đóng gói: bag, box, jar, pack |
| 8 | `price` | decimal(12, 0) | Không |  |  | Giá bán (VND) |
| 9 | `stock_quantity` | int unsigned | Không | 0 |  | Tồn kho |
| 10 | `low_stock_threshold` | int unsigned | Không | 10 |  | Ngưỡng cảnh báo sắp hết |
| 11 | `is_active` | tinyint(1) | Không | 1 |  | Đang hiển thị/đang bán |
| 12 | `created_at` | timestamp | Không | now() |  | Thời điểm tạo |
| 13 | `updated_at` | timestamp | Không | now() |  | Thời điểm cập nhật |

Ràng buộc duy nhất: (product_id, flavor, spice_level, net_weight_g, packaging_type); (sku).

Khoá ngoại: `product_id` → `products` (khi xoá: RESTRICT).

Ràng buộc CHECK: `ck_variants_price`: (price >= 0); `ck_variants_weight`: (net_weight_g > 0).

Chỉ mục: idx_variants_price (price); idx_variants_product_active (product_id,is_active).

### Bảng `product_images` – Ảnh sản phẩm

| STT | Tên cột | Kiểu dữ liệu | Null | Mặc định | Khoá | Mô tả |
|---|---|---|---|---|---|---|
| 1 | `id` | bigint unsigned | Không |  | PK | Khoá chính, tự tăng |
| 2 | `product_id` | bigint unsigned | Không |  | FK → products.id, UK ghép | Sản phẩm |
| 3 | `image_path` | varchar(255) | Không |  |  | Đường dẫn file ảnh |
| 4 | `alt_text` | varchar(255) | Có |  |  | Mô tả ảnh |
| 5 | `sort_order` | smallint unsigned | Không | 0 | UK ghép | Thứ tự hiển thị |
| 6 | `created_at` | timestamp | Không | now() |  | Thời điểm tạo |

Ràng buộc duy nhất: (product_id, sort_order).

Khoá ngoại: `product_id` → `products` (khi xoá: CASCADE).

### Bảng `promotions` – Chương trình / mã khuyến mãi

| STT | Tên cột | Kiểu dữ liệu | Null | Mặc định | Khoá | Mô tả |
|---|---|---|---|---|---|---|
| 1 | `id` | bigint unsigned | Không |  | PK | Khoá chính, tự tăng |
| 2 | `code` | varchar(40) | Không |  | UK | Mã khuyến mãi (duy nhất) |
| 3 | `name` | varchar(180) | Không |  |  | Tên |
| 4 | `description` | text | Có |  |  | Mô tả |
| 5 | `discount_type` | enum(percent, fixed) | Không |  |  | Loại giảm: percent, fixed |
| 6 | `discount_value` | decimal(12, 2) | Không |  |  | Giá trị giảm (% hoặc VND) |
| 7 | `max_discount_amount` | decimal(12, 0) | Có |  |  | Mức giảm tối đa |
| 8 | `min_order_amount` | decimal(12, 0) | Không | 0 |  | Giá trị đơn tối thiểu |
| 9 | `usage_limit` | int unsigned | Có |  |  | Giới hạn tổng lượt dùng |
| 10 | `used_count` | int unsigned | Không | 0 |  | Số lượt đã dùng |
| 11 | `starts_at` | datetime | Không |  |  | Bắt đầu hiệu lực |
| 12 | `ends_at` | datetime | Không |  |  | Kết thúc hiệu lực |
| 13 | `is_active` | tinyint(1) | Không | 1 |  | Đang hiển thị/đang bán |
| 14 | `created_at` | timestamp | Không | now() |  | Thời điểm tạo |
| 15 | `updated_at` | timestamp | Không | now() |  | Thời điểm cập nhật |

Ràng buộc duy nhất: (code).

Ràng buộc CHECK: `ck_promotions_amounts`: (((max_discount_amount is null) or (max_discount_amount >= 0)) and (min_order_amount >= 0) and ((usage_limit is null) or (used_count <= usage_limit))); `ck_promotions_dates`: (ends_at > starts_at); `ck_promotions_value`: (((discount_type = \\'percent\\') and (discount_value > 0) and (discount_value <= 100)) or ((discount_type = \\'fixed\\') and (discount_value > 0))).

Chỉ mục: idx_promotions_active_period (is_active,starts_at,ends_at).

### Bảng `orders` – Đơn hàng

| STT | Tên cột | Kiểu dữ liệu | Null | Mặc định | Khoá | Mô tả |
|---|---|---|---|---|---|---|
| 1 | `id` | bigint unsigned | Không |  | PK | Khoá chính, tự tăng |
| 2 | `order_code` | varchar(32) | Không |  | UK | Mã đơn (duy nhất) |
| 3 | `user_id` | bigint unsigned | Không |  | FK → users.id | Người dùng sở hữu |
| 4 | `address_id` | bigint unsigned | Có |  | FK → addresses.id | Địa chỉ đã chọn (nếu có) |
| 5 | `promotion_id` | bigint unsigned | Có |  | FK → promotions.id | Mã khuyến mãi đã dùng |
| 6 | `promotion_code_snapshot` | varchar(40) | Có |  |  | Bản chụp mã khuyến mãi |
| 7 | `recipient_name` | varchar(120) | Không |  |  | Tên người nhận |
| 8 | `recipient_phone` | varchar(20) | Không |  |  | SĐT người nhận |
| 9 | `shipping_address_line` | varchar(255) | Không |  |  | Địa chỉ giao: số nhà, đường |
| 10 | `shipping_ward` | varchar(120) | Không |  |  | Địa chỉ giao: phường |
| 11 | `shipping_district` | varchar(120) | Không |  |  | Địa chỉ giao: quận |
| 12 | `shipping_province` | varchar(120) | Không |  |  | Địa chỉ giao: tỉnh |
| 13 | `order_status` | enum(pending, confirmed, shipping, delivered, cancelled) | Không | pending |  | pending, confirmed, shipping, delivered, cancelled |
| 14 | `payment_status` | enum(unpaid, paid, refunded) | Không | unpaid |  | unpaid, paid, refunded |
| 15 | `payment_method` | enum(cod, bank_transfer) | Không | cod |  | Phương thức: cod, bank_transfer |
| 16 | `subtotal` | decimal(12, 0) | Không |  |  | Tiền hàng |
| 17 | `discount_amount` | decimal(12, 0) | Không | 0 |  | Tiền giảm |
| 18 | `shipping_fee` | decimal(12, 0) | Không | 0 |  | Phí giao hàng |
| 19 | `grand_total` | decimal(12, 0) | Không |  |  | Tổng thanh toán |
| 20 | `note` | text | Có |  |  | Ghi chú |
| 21 | `placed_at` | datetime | Không | now() |  | Thời điểm đặt |
| 22 | `delivered_at` | datetime | Có |  |  | Thời điểm giao xong |
| 23 | `cancelled_at` | datetime | Có |  |  | Thời điểm huỷ |
| 24 | `created_at` | timestamp | Không | now() |  | Thời điểm tạo |
| 25 | `updated_at` | timestamp | Không | now() |  | Thời điểm cập nhật |

Ràng buộc duy nhất: (order_code).

Khoá ngoại: `address_id` → `addresses` (khi xoá: SET NULL); `promotion_id` → `promotions` (khi xoá: RESTRICT); `user_id` → `users` (khi xoá: RESTRICT).

Ràng buộc CHECK: `ck_orders_amounts`: ((subtotal >= 0) and (discount_amount >= 0) and (discount_amount <= subtotal) and (shipping_fee >= 0) and (grand_total = ((subtotal - discount_amount) + shipping_fee))).

Chỉ mục: idx_orders_address (address_id); idx_orders_promotion (promotion_id); idx_orders_status_placed (order_status,placed_at); idx_orders_user_placed (user_id,placed_at).

### Bảng `order_items` – Dòng đơn hàng (bản chụp lúc mua)

| STT | Tên cột | Kiểu dữ liệu | Null | Mặc định | Khoá | Mô tả |
|---|---|---|---|---|---|---|
| 1 | `id` | bigint unsigned | Không |  | PK | Khoá chính, tự tăng |
| 2 | `order_id` | bigint unsigned | Không |  | FK → orders.id, UK ghép | Đơn hàng |
| 3 | `variant_id` | bigint unsigned | Không |  | FK → product_variants.id, UK ghép | Phân loại sản phẩm |
| 4 | `product_name_snapshot` | varchar(180) | Không |  |  | Bản chụp tên món |
| 5 | `sku_snapshot` | varchar(64) | Không |  |  | Bản chụp SKU |
| 6 | `variant_label_snapshot` | varchar(180) | Không |  |  | Bản chụp nhãn phân loại |
| 7 | `unit_price` | decimal(12, 0) | Không |  |  | Đơn giá lúc mua |
| 8 | `quantity` | int unsigned | Không |  |  | Số lượng |
| 9 | `line_total` | decimal(12, 0) | Không |  |  | Thành tiền dòng |
| 10 | `created_at` | timestamp | Không | now() |  | Thời điểm tạo |

Ràng buộc duy nhất: (order_id, variant_id).

Khoá ngoại: `order_id` → `orders` (khi xoá: RESTRICT); `variant_id` → `product_variants` (khi xoá: RESTRICT).

Ràng buộc CHECK: `ck_order_items_values`: ((unit_price >= 0) and (quantity > 0) and (line_total = (unit_price * quantity))).

Chỉ mục: idx_order_items_variant (variant_id).

### Bảng `payments` – Giao dịch thanh toán của đơn

| STT | Tên cột | Kiểu dữ liệu | Null | Mặc định | Khoá | Mô tả |
|---|---|---|---|---|---|---|
| 1 | `id` | bigint unsigned | Không |  | PK | Khoá chính, tự tăng |
| 2 | `order_id` | bigint unsigned | Không |  | FK → orders.id | Đơn hàng |
| 3 | `method` | enum(cod, bank_transfer) | Không |  |  | Phương thức thanh toán |
| 4 | `transaction_ref` | varchar(120) | Có |  | UK | Mã giao dịch (duy nhất) |
| 5 | `amount` | decimal(12, 0) | Không |  |  | Số tiền |
| 6 | `status` | enum(pending, success, failed, refunded) | Không | pending |  | pending, success, failed, refunded |
| 7 | `paid_at` | datetime | Có |  |  | Thời điểm thanh toán |
| 8 | `created_at` | timestamp | Không | now() |  | Thời điểm tạo |
| 9 | `updated_at` | timestamp | Không | now() |  | Thời điểm cập nhật |

Ràng buộc duy nhất: (transaction_ref).

Khoá ngoại: `order_id` → `orders` (khi xoá: RESTRICT).

Ràng buộc CHECK: `ck_payments_amount`: (amount >= 0).

Chỉ mục: idx_payments_order_status (order_id,status).

### Bảng `reviews` – Đánh giá sản phẩm đã mua

| STT | Tên cột | Kiểu dữ liệu | Null | Mặc định | Khoá | Mô tả |
|---|---|---|---|---|---|---|
| 1 | `id` | bigint unsigned | Không |  | PK | Khoá chính, tự tăng |
| 2 | `user_id` | bigint unsigned | Không |  | FK → users.id | Người dùng sở hữu |
| 3 | `product_id` | bigint unsigned | Không |  | FK → products.id | Sản phẩm |
| 4 | `order_item_id` | bigint unsigned | Không |  | FK → order_items.id, UK | Dòng đơn được đánh giá (duy nhất) |
| 5 | `rating` | tinyint unsigned | Không |  |  | Số sao 1–5 |
| 6 | `comment` | text | Có |  |  | Nội dung nhận xét |
| 7 | `status` | enum(pending, approved, rejected) | Không | pending |  | pending, approved, rejected |
| 8 | `created_at` | timestamp | Không | now() |  | Thời điểm tạo |
| 9 | `updated_at` | timestamp | Không | now() |  | Thời điểm cập nhật |

Ràng buộc duy nhất: (order_item_id).

Khoá ngoại: `order_item_id` → `order_items` (khi xoá: RESTRICT); `product_id` → `products` (khi xoá: RESTRICT); `user_id` → `users` (khi xoá: RESTRICT).

Ràng buộc CHECK: `ck_reviews_rating`: (rating between 1 and 5).

Chỉ mục: idx_reviews_product_status (product_id,status); idx_reviews_user (user_id).


## Hướng mở rộng (bản vá `snack_v2_patch.sql`)

Bản vá đề xuất, chưa dùng trong mã nguồn hiện tại:

| Thay đổi | Mục đích |
|---|---|
| `promotions.per_user_limit` | Giới hạn số lần mỗi thành viên dùng một mã |
| `products.food_safety_cert`, `products.calories_per_100g` | Số tự công bố ATTP, năng lượng |
| FULLTEXT `ft_products_search` (ngram) | Tìm kiếm toàn văn tiếng Việt |
| Bảng `stock_movements` | Sổ kho: mọi lần nhập, bán, huỷ, trả, điều chỉnh |
| Bảng `order_status_histories` | Lịch sử đổi trạng thái đơn, ai đổi, lúc nào |
| Bảng `promotion_usages` | Lượt dùng mã theo đơn và theo người |
| Bảng `promotion_products`, `promotion_categories` | Giới hạn phạm vi áp dụng mã |
| Trigger `trg_reviews_*`, `trg_orders_*` | Kiểm tra đánh giá và địa chỉ đơn ngay trong CSDL |

# PHẦN B. THIẾT KẾ XỬ LÝ

## Kiến trúc tổng thể

Hệ thống theo mô hình **MVC của Laravel**, bổ sung tầng Service cho nghiệp vụ dùng chung.

| Tầng | Thành phần | Vai trò |
|---|---|---|
| Trình duyệt | HTML (Blade render), Bootstrap 5.3, jQuery 3.7, `public/js/app.js`, `shop.js`, `product.js`, `admin.js` | Hiển thị, gửi form, gọi AJAX (lọc sản phẩm, giỏ hàng, mã giảm giá) |
| Định tuyến | `routes/web.php` (47 route) | Ánh xạ URL tới controller, gắn middleware `guest`, `auth`, `admin`, `throttle` |
| Middleware | `EnsureAdmin`, `LogoutBlockedUser` | Phân quyền, đăng xuất tài khoản bị khoá |
| Controller | 7 phía khách, 7 quản trị | Kiểm tra dữ liệu (validate), điều phối, trả view/JSON |
| Service | `CatalogService`, `CartService` | Tìm kiếm – lọc – thống kê trang chủ; giỏ hàng session/CSDL |
| Model | 13 model Eloquent | Truy cập bảng, quan hệ, phương thức nghiệp vụ nhỏ |
| CSDL | MySQL 8 | Lưu trữ, khoá ngoại, CHECK, transaction |

## Danh sách đường dẫn (route)

**Phía khách**

| Phương thức | URL | Xử lý | Middleware | Chức năng |
|---|---|---|---|---|
| GET | `/` | HomeController | | Trang chủ |
| GET | `/san-pham` | ShopController@index | | Danh sách, tìm kiếm, lọc (HTML hoặc JSON khi AJAX) |
| GET | `/san-pham/{slug}` | ShopController@show | | Chi tiết sản phẩm |
| GET | `/ho-tro` | view pages.help | | Trang hỗ trợ |
| GET | `/gio-hang` | CartController@index | | Xem giỏ |
| POST | `/gio-hang` | CartController@add | | Thêm vào giỏ |
| PATCH | `/gio-hang/{variant}` | CartController@update | | Đổi số lượng |
| DELETE | `/gio-hang/{variant}` | CartController@remove | | Xoá khỏi giỏ |
| GET/POST | `/dang-nhap` | AuthController | guest, throttle:10,1 | Đăng nhập |
| GET/POST | `/dang-ky` | AuthController | guest, throttle:10,1 | Đăng ký |
| POST | `/dang-xuat` | AuthController@logout | auth | Đăng xuất |
| GET | `/thanh-toan` | CheckoutController@show | auth | Trang thanh toán |
| POST | `/thanh-toan` | CheckoutController@place | auth | Đặt hàng |
| POST | `/thanh-toan/ma-giam-gia` | CheckoutController@promo | auth | Kiểm tra mã (JSON) |
| GET | `/tai-khoan/don-hang` | AccountController@orders | auth | Đơn hàng của tôi |
| GET | `/tai-khoan/don-hang/{mã đơn}` | AccountController@show | auth | Chi tiết đơn |
| POST | `/tai-khoan/don-hang/{mã đơn}/huy` | AccountController@cancel | auth | Huỷ đơn |
| POST | `/tai-khoan/don-hang/{mã đơn}/da-nhan` | AccountController@receive | auth | Đã nhận hàng |
| POST | `/danh-gia` | ReviewController@store | auth | Gửi đánh giá |

**Phía quản trị** (tiền tố `/admin`, middleware `auth` + `admin`)

| Phương thức | URL | Xử lý | Chức năng |
|---|---|---|---|
| GET | `/admin` | DashboardController | Thống kê |
| GET, POST, PUT/PATCH, DELETE | `/admin/categories…` | CategoryController (resource, trừ show) | Danh mục |
| GET, POST, PUT/PATCH | `/admin/products…` | ProductController (resource, trừ show, destroy) | Sản phẩm |
| POST | `/admin/products/{slug}/toggle` | ProductController@toggle | Ẩn/hiện sản phẩm |
| GET, POST, PUT/PATCH, DELETE | `/admin/promotions…` | PromotionController (resource, trừ show) | Khuyến mãi |
| GET | `/admin/orders`, `/admin/orders/{mã đơn}` | OrderController@index, show | Danh sách, chi tiết đơn |
| PATCH | `/admin/orders/{mã đơn}` | OrderController@update | Đổi trạng thái đơn / thanh toán |
| GET, PATCH | `/admin/users`, `/admin/users/{id}` | UserController | Thành viên |
| GET, PATCH | `/admin/reviews`, `/admin/reviews/{id}` | ReviewController | Đánh giá |

## Thiết kế các xử lý chính

### Xử lý tìm kiếm và lọc sản phẩm (`CatalogService::search`)

**Đầu vào:** tham số URL `q`, `category[]`, `flavor[]`, `spice[]`, `packaging[]`, `price_min`, `price_max`, `rating`, `in_stock`, `sort`, `per_page`, `page`.

**Thuật toán:**

```text
1. Chuẩn hoá đầu vào (filtersFrom):
   - bỏ giá trị rỗng; spice, packaging chỉ nhận giá trị trong danh sách cho phép
   - rating ∈ {3,4,5}; per_page ∈ {12,24,36} (mặc định 12); sort mặc định "newest"
2. Truy vấn gốc: sản phẩm is_active = 1 thuộc danh mục is_active = 1,
   kèm cột tính sẵn min_price, max_price, total_stock, avg_rating, review_count, sold_qty
3. Nếu có q: name LIKE %q% OR short_description LIKE OR ingredients LIKE
            OR có phân loại flavor LIKE / sku LIKE   (ký tự % và _ được escape)
4. Nếu có category: danh mục slug ∈ category OR danh mục cha slug ∈ category
5. Nếu có tiêu chí phân loại: EXISTS một phân loại đang bán thoả ĐỒNG THỜI
   flavor ∈ …, spice_level ∈ …, packaging_type ∈ …, price BETWEEN …, stock > 0
6. Nếu có rating: (AVG rating đánh giá approved) >= rating
7. ORDER BY theo sort (giá dùng min_price; bán chạy dùng sold_qty; …)
8. LIMIT per_page OFFSET (page−1)·per_page → LengthAwarePaginator
```

**Đầu ra:** một trang sản phẩm và tổng số kết quả. Khi gọi bằng AJAX, trả JSON gồm HTML kết quả và tóm tắt.

### Xử lý giỏ hàng (`CartService`)

- Khách vãng lai: giỏ là mảng `variant_id → số lượng` trong session.
- Thành viên: giỏ ở bảng `carts` (mỗi người một dòng) và `cart_items` (UNIQUE `cart_id, variant_id`).
- `lines()` nạp phân loại, tính `available` (0 nếu phân loại/sản phẩm ngừng bán), đánh dấu dòng có vấn đề ("Đã hết hàng", "Chỉ còn N sản phẩm").
- `mergeSessionInto(user)`: với mỗi dòng trong session, cộng vào giỏ CSDL, số lượng giới hạn trong [1, tồn kho], rồi xoá giỏ session.

### Xử lý đặt hàng (`CheckoutController::place`)

```text
1. Chuẩn hoá recipient_phone; validate:
   address_id hoặc đủ (tên, SĐT 10 số, địa chỉ, phường, quận, tỉnh);
   payment_method ∈ {cod, bank_transfer}; note ≤ 500; promo_code ≤ 40
2. Giỏ rỗng → về trang giỏ.  address_id không thuộc user → lỗi
3. BEGIN TRANSACTION
   3.1 SELECT phân loại trong giỏ ... FOR UPDATE          -- khoá tồn kho
   3.2 Với mỗi dòng: nếu ngừng bán hoặc stock < qty → ROLLBACK, báo lỗi
       subtotal += price × qty
   3.3 Nếu có mã: SELECT promotion ... FOR UPDATE; discountFor(subtotal);
       lỗi → ROLLBACK; used_count += 1
   3.4 Nếu nhập địa chỉ mới và chọn lưu → tạo addresses (mặc định nếu là địa chỉ đầu)
   3.5 shipping = (subtotal ≥ 300.000 hoặc subtotal = 0) ? 0 : 25.000
   3.6 INSERT orders: order_code = "AV-" + yymmdd + "-" + 5 ký tự ngẫu nhiên,
       pending, unpaid, grand_total = subtotal − discount + shipping
   3.7 INSERT order_items (bản chụp) và UPDATE stock_quantity −= qty
   3.8 INSERT payments (method, amount = grand_total, pending)
   3.9 Xoá giỏ
   COMMIT
4. Chuyển tới /tai-khoan/don-hang/{order_code}
```

### Xử lý mã giảm giá (`Promotion::discountFor`)

```text
nếu state() ≠ "running"            → (0, "Mã này hiện không còn hiệu lực.")
nếu subtotal < min_order_amount    → (0, "Đơn tối thiểu …đ để dùng mã này.")
discount = percent ? floor(subtotal × value / 100) : value
nếu có max_discount_amount         → discount = min(discount, max_discount_amount)
trả về (min(discount, subtotal), null)

state(): off nếu is_active = 0; scheduled nếu starts_at > now;
         expired nếu ends_at < now; used_up nếu used_count ≥ usage_limit; ngược lại running
```

### Xử lý chuyển trạng thái đơn (`Admin\OrderController::update`)

```text
FLOW = { pending: [confirmed, cancelled], confirmed: [shipping, cancelled],
         shipping: [delivered, cancelled], delivered: [], cancelled: [] }
1. from = trạng thái hiện tại, to = trạng thái gửi lên (không gửi thì giữ nguyên)
2. nếu from ≠ to và to ∉ FLOW[from] → báo "Không thể chuyển đơn từ … sang …"
3. BEGIN TRANSACTION
   nếu to = cancelled: trả stock cho từng dòng; promotion.used_count −= 1 (nếu > 0);
                       cancelled_at = now; payments pending → failed
   nếu to = delivered: delivered_at = now; nếu COD → payment_status = paid
   lưu đơn; nếu payment_status = paid → payments pending → success, paid_at = now
   COMMIT
```

Khách huỷ đơn (`AccountController::cancel`) và khách xác nhận nhận hàng (`AccountController::receive`) dùng cùng logic, có thêm kiểm tra chủ đơn và trạng thái (`pending` để huỷ, `shipping` để nhận).

### Xử lý đánh giá (`ReviewController::store`)

Kiểm tra lần lượt: dòng đơn tồn tại → đơn thuộc người đang đăng nhập (không thì 403) → đơn `delivered` → dòng đơn chưa có đánh giá. Hợp lệ thì tạo đánh giá `pending`. Điểm trung bình và số đánh giá trên cửa hàng chỉ tính `approved`.

### Xử lý thống kê (`DashboardController`)

| Chỉ số | Cách tính (trong kỳ đã chọn, theo `placed_at`) |
|---|---|
| Số đơn | Đơn không huỷ |
| Doanh thu | SUM `grand_total` của đơn không huỷ và `payment_status = paid` |
| Giá trị đơn trung bình | AVG `grand_total` của đơn đã thanh toán |
| Tiền chờ thu | SUM `grand_total` của đơn không huỷ, chưa thanh toán |
| Khách mới | Số tài khoản `customer` tạo trong kỳ |
| Doanh thu theo tháng | GROUP BY MONTH của năm đã chọn, đơn đã thanh toán |
| Bán chạy | SUM số lượng `order_items` theo sản phẩm, đơn không huỷ, top 8 |
| Đánh giá cao | AVG sao đánh giá đã duyệt, top 6 |
| Chưa bán được | Sản phẩm đang bán, NOT EXISTS dòng đơn (không huỷ) trong kỳ |
| Tồn kho thấp | Phân loại đang bán có `stock_quantity ≤ low_stock_threshold` |

### Xử lý xác thực và phân quyền

- Mật khẩu băm bcrypt (cast `hashed` của Laravel). Đăng nhập và đăng ký giới hạn 10 lần/phút.
- Sau đăng nhập tạo lại session; khi đăng xuất huỷ session và token CSRF.
- `EnsureAdmin`: người không phải admin vào `/admin` nhận 403.
- `LogoutBlockedUser`: mỗi request kiểm tra `status = blocked` thì đăng xuất và chuyển về trang đăng nhập.
- Khách xem/huỷ/nhận đơn của người khác nhận 404 (không lộ đơn tồn tại).

## Xử lý đồng thời và toàn vẹn

| Tình huống | Giải pháp |
|---|---|
| Hai khách cùng mua gói cuối cùng | `SELECT … FOR UPDATE` trên `product_variants` trong transaction; người sau thấy tồn kho đã giảm và bị từ chối |
| Mã giảm giá còn 1 lượt, hai người cùng dùng | Khoá dòng `promotions` khi áp mã trong transaction |
| Lỗi giữa chừng khi tạo đơn | Transaction rollback toàn bộ: không có đơn dở dang, kho không bị trừ |
| Dữ liệu sai lọt qua tầng ứng dụng | CHECK, UNIQUE và khoá ngoại trong CSDL chặn lần cuối |

# PHẦN C. THIẾT KẾ GIAO DIỆN

## Nguyên tắc thiết kế

Giao diện theo hệ thống thiết kế ghi trong `DESIGN.md`:

- **Ý tưởng:** quầy tạp hoá đồ ăn vặt với túi giấy kraft, tem giá treo dây, nhãn cân ghi gram và vị, màu đỏ ớt. Ấm áp, rõ ràng như nhãn hàng, mua nhanh.
- **Font chữ:** Bricolage Grotesque (tiêu đề), Be Vietnam Pro (nội dung, thiết kế cho dấu tiếng Việt), JetBrains Mono (giá, SKU, mã đơn, gram).
- **Màu chính:**

| Vai trò | Sáng | Tối | Dùng cho |
|---|---|---|---|
| Nền trang | #FAF6EF | #16120E | Nền |
| Bề mặt | #FFFFFF | #201A15 | Thẻ, panel |
| Kraft | #EADCC3 | #3A2E22 | Tem giá, chip vị |
| Chữ chính | #24190F | #F5EEE4 | Nội dung |
| Hành động | #B3301B | #FF7D5E | Nút chính, liên kết |
| Nghệ (turmeric) | #E9A61F | #F2B53A | Nhãn "Mới", sao |
| Thành công / Lỗi | #2B6A3B / #A3231A | #84D49A / #FF8A80 | Trạng thái, luôn kèm biểu tượng |

- **Khoảng cách:** thang 4, 8, 12, 16, 24, 32, 48, 64, 96 px. **Bo góc:** nút 10 px, thẻ 16 px, hộp thoại 20 px.
- **Tiếp cận:** mọi cặp màu chữ/nền đạt tỉ lệ tương phản ≥ 4.5:1; trạng thái không chỉ dựa vào màu; có vòng focus khi dùng bàn phím.
- **Đáp ứng:** lưới sản phẩm tự đổi số cột theo độ rộng màn hình; bảng lọc thu vào ngăn kéo (offcanvas) trên điện thoại.
- **Chế độ sáng/tối** dùng chung token màu.

## Sơ đồ trang (sitemap)

```text
Cửa hàng (/)
├── Trang chủ
├── Sản phẩm (/san-pham)  ── Chi tiết sản phẩm (/san-pham/{slug})
├── Giỏ hàng (/gio-hang)  ── Thanh toán (/thanh-toan)*
├── Đăng nhập (/dang-nhap) · Đăng ký (/dang-ky)
├── Đơn hàng của tôi (/tai-khoan/don-hang)*  ── Chi tiết đơn*
└── Hỗ trợ (/ho-tro)

Quản trị (/admin)**
├── Thống kê
├── Đơn hàng  ── Chi tiết đơn
├── Sản phẩm  ── Thêm / Sửa sản phẩm
├── Danh mục  ── Thêm / Sửa danh mục
├── Khuyến mãi ── Thêm / Sửa mã
├── Đánh giá
└── Thành viên

*  cần đăng nhập      ** cần vai trò admin
```

## Bố cục chung

**Trang khách:** thanh đầu trang (logo, ô tìm kiếm, nút sáng/tối, tài khoản, túi giỏ hàng có số đếm) → thanh danh mục → nội dung → dải cam kết (miễn phí giao hàng, COD, đổi trả 7 ngày, ghi rõ từng gói) → chân trang (liên hệ, liên kết, phương thức thanh toán).

**Trang quản trị:** thanh bên trái (Thống kê, Đơn hàng có số đơn chờ, Sản phẩm, Danh mục, Khuyến mãi, Đánh giá, Thành viên; nút Xem cửa hàng, Giao diện, Thoát) → vùng nội dung bên phải.

## Thiết kế các màn hình

### MH01 – Trang chủ

![Hình C1. Trang chủ](anh_man_hinh/home.png)

Khối giới thiệu, danh mục nổi bật, các dải "Mới lên kệ", "Bán chạy tháng …", "Được đánh giá cao". Mỗi thẻ sản phẩm có nhãn bao bì (ảnh hoặc nhãn vẽ bằng chữ), tem giá kraft, độ cay, số sao.

### MH02 – Danh sách sản phẩm

![Hình C2. Danh sách sản phẩm với bộ lọc](anh_man_hinh/catalog.png)

| Thành phần | Kiểu | Ghi chú |
|---|---|---|
| Danh mục | Checkbox | Có đếm số món |
| Vị | Checkbox | Lấy từ dữ liệu, tối đa 14 vị phổ biến |
| Độ cay | Checkbox | 5 mức, có biểu tượng ớt |
| Đóng gói | Checkbox | Túi, hộp, hũ, gói |
| Khoảng giá | 2 ô số | Gợi ý giá thấp nhất/cao nhất |
| Số sao | Radio | Từ 3, 4, 5 sao |
| Còn hàng | Công tắc | |
| Sắp xếp | Combo box | 6 cách |
| Số món/trang | Combo box | 12, 24, 36 |
| Phân trang | Thanh số trang | Giữ bộ lọc trên URL |

### MH03 – Chi tiết sản phẩm

![Hình C3. Chi tiết sản phẩm](anh_man_hinh/chi-tiet-san-pham.png)

Chọn phân loại bằng nút chip (vị, độ cay, khối lượng); giá, SKU, tồn kho cập nhật ngay bằng jQuery; ô số lượng; nút "Thêm vào giỏ". Bên dưới: thành phần, dị ứng, xuất xứ, bảo quản, hạn dùng; đánh giá và phân bố sao; món cùng danh mục.

### MH04 – Giỏ hàng

![Hình C4. Giỏ hàng](anh_man_hinh/gio-hang.png)

Mỗi dòng có ô số lượng (đổi là lưu ngay bằng AJAX) và nút Bỏ. Khối "Tạm tính" hiển thị tiền hàng, phí giao hàng, thanh tiến độ "Mua thêm … để được miễn phí giao hàng".

### MH05 – Thanh toán

![Hình C5. Thanh toán](anh_man_hinh/thanh-toan.png)

Chọn địa chỉ đã lưu hoặc nhập mới, chọn COD/chuyển khoản, ô mã giảm giá có nút Áp dụng (kết quả trả về ngay), ghi chú, tóm tắt đơn và nút "Đặt hàng".

### MH06 – Chi tiết đơn của khách

![Hình C6. Đơn chuyển khoản chờ thanh toán](anh_man_hinh/don-hang-chuyen-khoan.png)

Thanh tiến trình 4 bước. Đơn chuyển khoản chưa thanh toán hiện khung ngân hàng, số tài khoản, số tiền, nội dung chuyển khoản kèm nút sao chép. Đơn chờ xác nhận có nút "Huỷ đơn"; đơn đang giao có nút "Đã nhận hàng" (MH07).

### MH07 – Đơn đang giao và nút "Đã nhận hàng"

![Hình C7. Đơn đang giao](anh_man_hinh/don-hang-dang-giao.png)

### MH08 – Đăng nhập, đăng ký

![Hình C8. Đăng nhập](anh_man_hinh/dang-nhap.png)

### MH09 – Quản trị: Thống kê

![Hình C9. Thống kê](anh_man_hinh/admin-dashboard.png)

Bộ chọn năm/tháng; thẻ chỉ số (doanh thu, số đơn, giá trị trung bình, chờ thu, khách mới); biểu đồ cột doanh thu 12 tháng; bảng bán chạy, đánh giá cao, chưa bán được, tồn kho thấp; đơn mới nhất.

### MH10 – Quản trị: Danh sách đơn hàng

![Hình C10. Danh sách đơn hàng](anh_man_hinh/admin-orders.png)

Tab trạng thái có đếm số, ô tìm (mã đơn, tên, SĐT), lọc từ ngày – đến ngày, bảng đơn 15 dòng/trang.

### MH11 – Quản trị: Chi tiết và xử lý đơn

![Hình C11. Xử lý đơn: một nút cho bước kế tiếp](anh_man_hinh/admin-chi-tiet-don.png)

Khối "Xử lý đơn" chỉ hiện một nút lớn cho bước kế tiếp và nút "Huỷ đơn" (có hộp thoại xác nhận). Đơn chuyển khoản chưa nhận tiền có hộp nhắc kiểm tra ngân hàng. Khối "Thanh toán" cho đổi trạng thái thanh toán.

### MH12 – Quản trị: Sản phẩm

![Hình C12. Danh sách sản phẩm (quản trị)](anh_man_hinh/admin-products.png)

![Hình C13. Form sửa sản phẩm](anh_man_hinh/admin-sua-san-pham.png)

Form gồm khối thông tin chung (danh mục chọn bằng combo box), khối thông tin đồ ăn (thành phần, dị ứng, xuất xứ, bảo quản, hạn dùng), bảng phân loại thêm/bớt dòng, vùng kéo thả ảnh.

### MH13 – Quản trị: Danh mục, Khuyến mãi, Thành viên, Đánh giá

![Hình C14. Danh mục](anh_man_hinh/admin-danh-muc.png)

![Hình C15. Khuyến mãi](anh_man_hinh/admin-khuyen-mai.png)

![Hình C16. Thành viên](anh_man_hinh/admin-thanh-vien.png)

![Hình C17. Duyệt đánh giá](anh_man_hinh/admin-danh-gia.png)

### MH14 – Giao diện tối và trên điện thoại

![Hình C18. Giao diện tối](anh_man_hinh/home-dark.png)

![Hình C19. Trên điện thoại](anh_man_hinh/mobile-catalog.png){width=40%}

## Danh sách màn hình và file giao diện

| Mã | Màn hình | File Blade |
|---|---|---|
| MH01 | Trang chủ | `shop/home.blade.php` |
| MH02 | Danh sách sản phẩm | `shop/index.blade.php`, `shop/partials/results.blade.php` |
| MH03 | Chi tiết sản phẩm | `shop/show.blade.php` |
| MH04 | Giỏ hàng | `shop/cart.blade.php` |
| MH05 | Thanh toán | `shop/checkout.blade.php` |
| MH06, MH07 | Đơn hàng của tôi, chi tiết đơn | `account/orders.blade.php`, `account/order.blade.php` |
| MH08 | Đăng nhập, đăng ký | `auth/login.blade.php`, `auth/register.blade.php` |
| | Hỗ trợ | `pages/help.blade.php` |
| | Lỗi 403, 404 | `errors/403.blade.php`, `errors/404.blade.php` |
| MH09 | Thống kê | `admin/dashboard.blade.php` |
| MH10, MH11 | Đơn hàng | `admin/orders/index.blade.php`, `admin/orders/show.blade.php` |
| MH12 | Sản phẩm | `admin/products/index.blade.php`, `form.blade.php`, `variant-row.blade.php` |
| MH13 | Danh mục, khuyến mãi, thành viên, đánh giá | `admin/categories/*`, `admin/promotions/*`, `admin/users/index.blade.php`, `admin/reviews/index.blade.php` |
| | Khung trang | `layouts/shop.blade.php`, `layouts/admin.blade.php` |
