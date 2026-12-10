---
title: "TÀI LIỆU CÁC SƠ ĐỒ UML"
subtitle: "Use case · Sequence · Activity · Class · Object · State – Website bán đồ ăn vặt SnackZone"
author: "Sinh viên thực hiện: [Họ tên – MSSV] · Giảng viên hướng dẫn: [Họ tên GVHD]"
date: "Phiên bản 1.0 – Tháng 12/2026"
lang: vi
toc-title: "MỤC LỤC"
---

# Giới thiệu

Tài liệu trình bày các sơ đồ UML mô hình hoá website SnackZone, vẽ bám theo mã nguồn thật (Laravel 13, nhánh `ui-redesign`) và CSDL `snackshop_db`.

| Loại sơ đồ | Số sơ đồ | Góc nhìn |
|---|---|---|
| Use case | 3 | Chức năng hệ thống theo từng tác nhân |
| Sequence (tuần tự) | 7 | Trao đổi thông điệp giữa các đối tượng trong từng chức năng |
| Activity (hoạt động) | 5 | Luồng công việc nghiệp vụ |
| Class (lớp) | 2 | Cấu trúc tĩnh: lớp thực thể và lớp thiết kế MVC |
| Object (đối tượng) | 1 | Ảnh chụp dữ liệu tại một thời điểm |
| State (trạng thái) | 5 | Vòng đời của đơn hàng, thanh toán, đánh giá, khuyến mãi, tài khoản |

Tất cả sơ đồ được vẽ bằng **PlantUML**. Mã nguồn (`.puml`) và ảnh (`.png`) nằm trong thư mục `so_do/`, có thể mở bằng plantuml.com, extension PlantUML của VS Code hoặc nhập vào Draw.io để chỉnh sửa.

**Ký hiệu dùng trong sơ đồ tuần tự:** `boundary` là giao diện (view Blade), `control` là controller/service, `entity` là model Eloquent, `database` là MySQL.

# Sơ đồ Use case

## Use case tổng quát

![Hình 1. Use case tổng quát](so_do/UC01_tong_quat.png)

Hệ thống có ba tác nhân:

- **Khách vãng lai**: xem và tìm kiếm sản phẩm, dùng giỏ hàng, đăng ký, đăng nhập.
- **Khách hàng (thành viên)**: kế thừa toàn bộ quyền của khách vãng lai (quan hệ tổng quát hoá), thêm đặt hàng, theo dõi đơn, đánh giá.
- **Quản trị viên**: xem thống kê và quản lý danh mục, sản phẩm, đơn hàng, khuyến mãi, thành viên, đánh giá.

## Use case phân rã – Khách hàng

![Hình 2. Use case phía khách hàng](so_do/UC02_khach_hang.png)

- `<<include>>`: Đặt hàng **luôn** gồm chọn địa chỉ giao, chọn phương thức thanh toán và yêu cầu đăng nhập.
- `<<extend>>`: Áp mã giảm giá là bước **tuỳ chọn** khi đặt hàng; lọc, sắp xếp, phân trang mở rộng chức năng tìm kiếm; huỷ đơn và xác nhận đã nhận hàng mở rộng "Xem đơn hàng của tôi" khi đơn ở trạng thái phù hợp.

## Use case phân rã – Quản trị viên

![Hình 3. Use case phía quản trị](so_do/UC03_quan_tri.png)

Quản lý sản phẩm luôn bao gồm quản lý phân loại (mỗi sản phẩm có ít nhất một phân loại); tải ảnh là tuỳ chọn. Quản lý đơn hàng mở rộng thành chuyển trạng thái, huỷ đơn và ghi nhận thanh toán. Mọi chức năng quản trị yêu cầu đăng nhập với vai trò admin.

Đặc tả chi tiết từng use case xem tài liệu 03 – SRS, mục "Đặc tả use case chi tiết".

# Sơ đồ tuần tự (Sequence)

## Đăng nhập

![Hình 4. Sequence đăng nhập](so_do/SQ01_dang_nhap.png)

`AuthController@login` xác thực bằng `Auth::attempt`. Có ba nhánh: sai thông tin, tài khoản bị khoá (đăng xuất ngay), hợp lệ. Khi hợp lệ, hệ thống tạo lại session để chống chiếm phiên, gộp giỏ hàng session vào bảng `carts` qua `CartService::mergeSessionInto`, rồi chuyển admin tới `/admin`, khách tới trang chủ.

## Tìm kiếm, lọc và phân trang

![Hình 5. Sequence tìm kiếm sản phẩm](so_do/SQ02_tim_kiem.png)

`ShopController@index` nhờ `CatalogService` chuẩn hoá tham số (`filtersFrom`) rồi dựng truy vấn (`search`). Mọi điều kiện được đưa vào câu SQL (`WHERE`, `whereHas`, `ORDER BY`, `LIMIT/OFFSET`); kết quả trả về dạng HTML một phần qua AJAX nên trang không tải lại toàn bộ.

## Thêm vào giỏ hàng

![Hình 6. Sequence thêm vào giỏ](so_do/SQ03_gio_hang.png)

`CartController@add` kiểm tra phân loại còn bán và tổng số lượng không vượt tồn kho. `CartService` lưu giỏ vào session nếu chưa đăng nhập, hoặc vào bảng `carts`/`cart_items` nếu đã đăng nhập.

## Đặt hàng

![Hình 7. Sequence đặt hàng](so_do/SQ04_dat_hang.png)

Đây là chức năng quan trọng nhất. Toàn bộ bước ghi dữ liệu nằm trong một `DB::transaction`: khoá dòng tồn kho bằng `lockForUpdate`, kiểm tra đủ hàng, áp mã giảm giá (`Promotion::discountFor`), tạo `orders`, `order_items` (bản chụp tên, SKU, giá), trừ `stock_quantity`, tạo `payments`, xoá giỏ. Nếu một bước lỗi, mọi thay đổi bị huỷ.

## Quản trị viên xử lý đơn hàng

![Hình 8. Sequence xử lý đơn hàng](so_do/SQ05_admin_xu_ly_don.png)

Trang chi tiết đơn chỉ hiện **một nút cho bước kế tiếp** dựa trên `Order::FLOW`. `Admin\OrderController@update` kiểm tra bước chuyển hợp lệ, rồi trong transaction: huỷ thì trả kho, hoàn lượt mã, chuyển thanh toán sang `failed`; giao thành công thì ghi `delivered_at` và tự đánh dấu đã thanh toán với đơn COD.

## Khách xác nhận "Đã nhận hàng"

![Hình 9. Sequence xác nhận đã nhận hàng](so_do/SQ06_da_nhan_hang.png)

`AccountController@receive` chỉ chấp nhận đơn của chính khách và đang ở trạng thái `shipping`. Sau khi xác nhận, khách có thể đánh giá từng món.

## Đánh giá và duyệt đánh giá

![Hình 10. Sequence đánh giá sản phẩm](so_do/SQ07_danh_gia.png)

Khách bấm "Đánh giá món này" ở đơn đã giao để tới phần đánh giá trên trang sản phẩm; khung đánh giá chỉ hiện cho các lần mua đã giao chưa đánh giá. `ReviewController@store` kiểm tra ba điều kiện (đúng chủ đơn, đơn đã giao, chưa đánh giá) rồi lưu đánh giá `pending`. Admin duyệt qua `Admin\ReviewController@update`; chỉ đánh giá `approved` được hiển thị và tính điểm.

# Sơ đồ hoạt động (Activity)

## Đăng ký tài khoản

![Hình 11. Activity đăng ký](so_do/AC01_dang_ky.png)

## Mua hàng và đặt hàng

![Hình 12. Activity đặt hàng](so_do/AC02_dat_hang.png)

Sơ đồ chia làn (swimlane) giữa Khách hàng và Hệ thống, thể hiện các điểm rẽ nhánh: còn hàng hay không, đã đăng nhập chưa, có mã giảm giá không, mã có hợp lệ không, mọi món còn đủ hàng lúc đặt không.

## Xử lý đơn hàng

![Hình 13. Activity xử lý đơn hàng](so_do/AC03_xu_ly_don.png)

Thể hiện sự phối hợp giữa Quản trị viên, Hệ thống và Khách hàng từ lúc đơn được đặt tới khi khách đánh giá. Bước "đã nhận hàng" do khách hoặc admin ghi nhận.

## Đánh giá sản phẩm

![Hình 14. Activity đánh giá](so_do/AC04_danh_gia.png)

## Thêm / sửa sản phẩm

![Hình 15. Activity quản lý sản phẩm](so_do/AC05_quan_ly_san_pham.png)

Vòng lặp "thêm phân loại" cho phép một sản phẩm có nhiều cách bán (vị, độ cay, khối lượng, đóng gói) với giá và tồn kho riêng.

# Sơ đồ lớp (Class)

## Sơ đồ lớp thực thể

![Hình 16. Sơ đồ lớp thực thể](so_do/CL01_lop_thuc_the.png)

Mỗi lớp tương ứng một model Eloquent và một bảng CSDL. Các quan hệ chính:

| Quan hệ | Kiểu | Bội số | Ý nghĩa |
|---|---|---|---|
| User – Address | Hợp thành | 1 – 0..\* | Địa chỉ thuộc về một người dùng, xoá người dùng thì xoá địa chỉ |
| User – Cart | Hợp thành | 1 – 0..1 | Mỗi thành viên có tối đa một giỏ |
| Cart – CartItem | Hợp thành | 1 – 0..\* | Giỏ gồm nhiều dòng |
| Category – Category | Kết hợp tự thân | 0..1 – 0..\* | Danh mục cha – con |
| Category – Product | Kết tập | 1 – 0..\* | Danh mục chứa sản phẩm, không xoá được danh mục còn sản phẩm |
| Product – ProductVariant | Hợp thành | 1 – 1..\* | Sản phẩm có ít nhất một phân loại |
| Product – ProductImage | Hợp thành | 1 – 0..\* | Ảnh của sản phẩm |
| User – Order | Kết hợp | 1 – 0..\* | Thành viên đặt nhiều đơn |
| Order – OrderItem | Hợp thành | 1 – 1..\* | Đơn gồm ít nhất một dòng |
| OrderItem – ProductVariant | Kết hợp một chiều | 0..\* – 1 | Dòng đơn tham chiếu phân loại đã mua |
| Order – Payment | Hợp thành | 1 – 1..\* | Mỗi đơn có bản ghi thanh toán |
| Order – Promotion | Kết hợp | 0..\* – 0..1 | Đơn dùng tối đa một mã |
| OrderItem – Review | Kết hợp | 1 – 0..1 | Mỗi dòng đơn được đánh giá tối đa một lần |

Một số phương thức nghiệp vụ đáng chú ý: `Order::canBeCancelledByCustomer()`, `Order::canBeReceivedByCustomer()`, `Promotion::discountFor()`, `Promotion::state()`, `ProductVariant::isLowStock()`, `User::normalizePhone()`.

## Sơ đồ lớp thiết kế (MVC)

![Hình 17. Sơ đồ lớp thiết kế](so_do/CL02_lop_thiet_ke.png)

Kiến trúc chia ba tầng: **Controller** nhận yêu cầu HTTP (7 controller phía khách, 7 controller quản trị), **Service** chứa nghiệp vụ dùng chung (`CatalogService` cho tìm kiếm/thống kê trang chủ, `CartService` cho giỏ hàng), **Model** truy cập CSDL. Hai middleware: `EnsureAdmin` chặn người không phải admin, `LogoutBlockedUser` đăng xuất tài khoản bị khoá.

# Sơ đồ đối tượng (Object)

![Hình 18. Sơ đồ đối tượng đơn AV-DEMO-0001](so_do/OB01_don_hang_mau.png)

Sơ đồ chụp lại dữ liệu mẫu thật trong `snack.sql`: khách **Nguyễn An** đặt đơn **AV-DEMO-0001** gồm 2 gói Khô gà lá chanh 100 g (39.000đ) và 1 gói 200 g (72.000đ). Kiểm tra số liệu:

- Tiền hàng = 2 × 39.000 + 1 × 72.000 = **150.000đ**.
- Mã ANVAT10 giảm 10% = 15.000đ (dưới trần 30.000đ, đơn đạt tối thiểu 100.000đ).
- Phí giao hàng 15.000đ (dữ liệu mẫu cũ, trước khi đổi thành 25.000đ).
- Tổng = 150.000 − 15.000 + 15.000 = **150.000đ**, khớp ràng buộc CHECK `grand_total = subtotal − discount_amount + shipping_fee`.
- Đơn đã giao nên dòng 1 có đánh giá 5 sao đã duyệt.

# Sơ đồ trạng thái (State)

## Trạng thái đơn hàng

![Hình 19. State đơn hàng](so_do/ST01_don_hang.png)

| Từ | Sang | Ai thực hiện | Hành động kèm theo |
|---|---|---|---|
| (bắt đầu) | Chờ xác nhận | Khách đặt hàng | Trừ kho, tạo thanh toán `pending` |
| Chờ xác nhận | Đã xác nhận | Admin | |
| Đã xác nhận | Đang giao | Admin | |
| Đang giao | Đã giao | Khách ("Đã nhận hàng") hoặc Admin | Ghi `delivered_at`; COD → đã thanh toán |
| Chờ xác nhận | Đã huỷ | Khách hoặc Admin | Trả kho, hoàn lượt mã, thanh toán `failed` |
| Đã xác nhận / Đang giao | Đã huỷ | Admin | Như trên |

Luồng được cài trong hằng `Order::FLOW`; mọi bước chuyển ngoài bảng trên đều bị từ chối.

## Trạng thái thanh toán

![Hình 20. State thanh toán](so_do/ST02_thanh_toan.png)

Có hai trạng thái song song: `orders.payment_status` (nhìn từ phía đơn) và `payments.status` (từng giao dịch). Khi đơn thành `paid`, giao dịch `pending` thành `success`; khi đơn bị huỷ, giao dịch `pending` thành `failed`.

## Trạng thái đánh giá

![Hình 21. State đánh giá](so_do/ST03_danh_gia.png)

## Trạng thái chương trình khuyến mãi

![Hình 22. State khuyến mãi](so_do/ST04_khuyen_mai.png)

Trạng thái được tính động bởi `Promotion::state()` từ các cột `is_active`, `starts_at`, `ends_at`, `usage_limit`, `used_count`; chỉ mã ở trạng thái "đang chạy" mới áp dụng được.

## Trạng thái tài khoản

![Hình 23. State tài khoản](so_do/ST05_tai_khoan.png)

# Phụ lục: Danh sách file sơ đồ

| File | Nội dung |
|---|---|
| UC01_tong_quat | Use case tổng quát |
| UC02_khach_hang | Use case phía khách hàng |
| UC03_quan_tri | Use case phía quản trị |
| SQ01 – SQ07 | Tuần tự: đăng nhập, tìm kiếm, giỏ hàng, đặt hàng, admin xử lý đơn, đã nhận hàng, đánh giá |
| AC01 – AC05 | Hoạt động: đăng ký, đặt hàng, xử lý đơn, đánh giá, quản lý sản phẩm |
| CL01, CL02 | Lớp thực thể, lớp thiết kế MVC |
| OB01 | Đối tượng: đơn AV-DEMO-0001 |
| ST01 – ST05 | Trạng thái: đơn hàng, thanh toán, đánh giá, khuyến mãi, tài khoản |
| ERD01_csdl | Sơ đồ ERD (dùng trong tài liệu 05) |
| _style.iuml | Kiểu dáng chung cho mọi sơ đồ |
