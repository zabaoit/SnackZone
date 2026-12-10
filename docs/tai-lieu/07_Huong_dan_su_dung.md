---
title: "HƯỚNG DẪN SỬ DỤNG PHẦN MỀM"
subtitle: "Website bán đồ ăn vặt SnackZone – dành cho khách hàng và quản trị viên"
author: "Sinh viên thực hiện: [Họ tên – MSSV] · Giảng viên hướng dẫn: [Họ tên GVHD]"
date: "Phiên bản 1.0 – Tháng 12/2026"
lang: vi
toc-title: "MỤC LỤC"
---

# Giới thiệu

SnackZone là website bán đồ ăn vặt đóng gói. Khách hàng tìm món theo vị, độ cay, khối lượng và giá, đặt hàng, theo dõi đơn và đánh giá món đã mua. Chủ cửa hàng quản lý danh mục, sản phẩm, đơn hàng, khuyến mãi, thành viên và xem thống kê.

Tài liệu gồm ba phần: **cài đặt**, **hướng dẫn cho khách hàng**, **hướng dẫn cho quản trị viên**, và phần **xử lý sự cố**.

# Cài đặt và khởi chạy

## Yêu cầu

| Thành phần | Phiên bản |
|---|---|
| PHP | 8.3 trở lên, bật `pdo_mysql`, `mbstring`, `fileinfo` |
| Composer | 2 |
| MySQL | 8 |
| Trình duyệt | Chrome, Edge, Firefox, Safari bản mới |

Laragon trên Windows có sẵn cả PHP, Composer và MySQL. Không cần Node.js.

## Các bước cài đặt

1. Lấy mã nguồn: `git clone https://github.com/zabaoit/SnackZone.git` rồi `cd SnackZone`.
2. Cài thư viện: `composer install`.
3. Tạo file cấu hình: sao chép `.env.example` thành `.env`, chạy `php artisan key:generate`.
4. Tạo CSDL: mở HeidiSQL, chạy file `database/snack.sql` (tự tạo CSDL `snackshop_db`, 13 bảng và dữ liệu mẫu).
5. Kiểm tra `.env`: `DB_DATABASE=snackshop_db`, `DB_USERNAME=root`, mật khẩu trống, `DB_PORT=3306` (hoặc 3307 nếu máy có cả WAMP và Laragon).
6. Đặt mật khẩu demo: `php artisan snack:demo-passwords` (mặc định `Snack@123`).
7. (Tuỳ chọn) Thêm 21 món mẫu: `php artisan db:seed --class=DemoCatalogSeeder`.
8. Chạy web: `php artisan serve --port=8010`, mở `http://127.0.0.1:8010`.

## Tài khoản demo

| Vai trò | Email | Mật khẩu |
|---|---|---|
| Quản trị viên | `admin@snack.local` | `Snack@123` |
| Khách hàng | `an@snack.local` | `Snack@123` |
| Khách hàng | `binh@snack.local` | `Snack@123` |

# Hướng dẫn cho khách hàng

## Giao diện chung

![Trang chủ](anh_man_hinh/home.png)

- **Thanh đầu trang:** logo (về trang chủ), ô tìm kiếm, nút đổi giao diện sáng/tối (biểu tượng mặt trăng), tài khoản, túi giỏ hàng (số trên túi là số gói trong giỏ).
- **Thanh danh mục:** Tất cả món, các danh mục, Bán chạy.
- **Trang chủ:** "Mới lên kệ", "Bán chạy tháng …", "Được đánh giá cao".

## Tìm kiếm và lọc sản phẩm

![Danh sách sản phẩm với bộ lọc](anh_man_hinh/catalog.png)

1. Gõ tên món vào ô tìm kiếm (ví dụ "khô gà", "hạt điều") rồi nhấn **Tìm**, hoặc bấm **Tất cả món**.
2. Ở cột bên trái, đánh dấu các tiêu chí: **Danh mục**, **Vị**, **Độ cay**, **Đóng gói**, **Khoảng giá**, **Số sao**, **Chỉ món còn hàng**. Kết quả cập nhật ngay, không cần tải lại trang.
3. Chọn **Sắp xếp** (mới nhất, bán chạy, đánh giá cao, giá tăng, giá giảm, tên A–Z) và **số món mỗi trang** (12, 24, 36).
4. Dùng thanh số trang ở cuối danh sách để chuyển trang.
5. Bấm **Xoá bộ lọc** để bỏ hết điều kiện.

Trên điện thoại, bấm nút **Bộ lọc** để mở bảng lọc.

## Xem chi tiết và chọn phân loại

![Chi tiết sản phẩm](anh_man_hinh/chi-tiet-san-pham.png)

1. Bấm vào một món để mở trang chi tiết.
2. Chọn **vị**, **độ cay**, **khối lượng**. Giá, mã SKU và số lượng còn lại thay đổi theo lựa chọn.
3. Chọn số lượng, bấm **Thêm vào giỏ**. Nếu phân loại đã hết hàng, nút bị vô hiệu và có ghi chú.
4. Kéo xuống để xem **thành phần**, **chất gây dị ứng**, **xuất xứ**, **cách bảo quản**, **hạn dùng** và **đánh giá** của khách đã mua.

## Giỏ hàng

![Giỏ hàng](anh_man_hinh/gio-hang.png)

1. Bấm biểu tượng túi ở góc phải để mở giỏ.
2. Đổi số lượng trực tiếp trong ô; nếu vượt số còn trong kho, hệ thống tự giảm về mức tối đa và báo cho bạn.
3. Bấm **Bỏ** để xoá món.
4. Khối **Tạm tính** cho biết tiền hàng, phí giao hàng và số tiền cần mua thêm để được **miễn phí giao hàng (từ 300.000đ)**.
5. Bấm **Thanh toán**.

Bạn có thể thêm món vào giỏ khi chưa đăng nhập. Giỏ sẽ được giữ lại và gộp vào tài khoản khi bạn đăng nhập.

## Đăng ký và đăng nhập

![Đăng nhập](anh_man_hinh/dang-nhap.png)

**Đăng ký:** bấm **Đăng nhập** ở góc phải → **Tạo tài khoản**. Nhập họ tên, email, số điện thoại (không bắt buộc, 10 chữ số, bắt đầu bằng 03/05/07/08/09), mật khẩu ít nhất 8 ký tự gồm cả chữ và số, nhập lại mật khẩu. Bấm **Tạo tài khoản**: bạn được đăng nhập ngay.

**Đăng nhập:** nhập email và mật khẩu, có thể đánh dấu "Ghi nhớ". Nhập sai quá 10 lần trong một phút sẽ bị tạm chặn, hãy chờ một phút.

**Đăng xuất:** bấm vào tên của bạn ở góc phải → **Đăng xuất**.

## Đặt hàng

![Trang thanh toán](anh_man_hinh/thanh-toan.png)

1. Ở trang **Thanh toán**, chọn một **địa chỉ đã lưu** hoặc nhập **địa chỉ mới** (tên người nhận, số điện thoại, số nhà/đường, phường, quận, tỉnh). Đánh dấu "Lưu địa chỉ" để dùng lần sau.
2. Chọn **phương thức thanh toán**: Thanh toán khi nhận hàng (COD) hoặc Chuyển khoản ngân hàng.
3. Nếu có **mã giảm giá**, nhập mã và bấm **Áp dụng**. Hệ thống báo ngay số tiền được giảm, hoặc lý do mã không dùng được (hết hạn, chưa đủ đơn tối thiểu…).
4. Ghi chú cho cửa hàng nếu cần (ví dụ "Giao giờ hành chính").
5. Kiểm tra tổng tiền, bấm **Đặt hàng**.

Nếu trong lúc bạn thanh toán có món vừa hết hàng, hệ thống báo món đó chỉ còn bao nhiêu gói để bạn sửa giỏ.

## Thanh toán bằng chuyển khoản

![Thông tin chuyển khoản](anh_man_hinh/don-hang-chuyen-khoan.png)

Sau khi đặt đơn chuyển khoản, trang đơn hàng hiện ngân hàng, số tài khoản, chủ tài khoản, số tiền và **nội dung chuyển khoản (mã đơn)**. Bấm biểu tượng sao chép cạnh từng dòng rồi dán vào ứng dụng ngân hàng. Cửa hàng xác nhận đơn sau khi nhận được tiền.

## Theo dõi đơn hàng

![Đơn hàng của tôi](anh_man_hinh/don-hang-cua-toi.png)

1. Bấm tên của bạn → **Đơn hàng của tôi**.
2. Lọc theo trạng thái: Chờ xác nhận, Đã xác nhận, Đang giao, Đã giao, Đã huỷ.
3. Bấm vào một đơn để xem chi tiết và thanh tiến trình 4 bước.

**Huỷ đơn:** chỉ huỷ được khi đơn còn **Chờ xác nhận**. Bấm **Huỷ đơn** → xác nhận. Đơn đã xác nhận muốn huỷ thì liên hệ cửa hàng.

## Xác nhận đã nhận hàng

![Đơn đang giao có nút Đã nhận hàng](anh_man_hinh/don-hang-dang-giao.png)

Khi đơn ở trạng thái **Đang giao** và bạn đã nhận đủ hàng, bấm **Đã nhận hàng** → **Đã nhận đủ hàng**. Đơn chuyển sang **Đã giao** (đơn COD được ghi là đã thanh toán) và bạn có thể đánh giá từng món.

## Đánh giá món đã mua

![Đơn đã giao, mở phần đánh giá](anh_man_hinh/don-hang-da-giao-danh-gia.png)

1. Mở đơn **Đã giao**. Ở món muốn đánh giá, bấm **Đánh giá món này**: hệ thống mở trang sản phẩm tại phần đánh giá.

![Phần đánh giá trên trang sản phẩm](anh_man_hinh/form-danh-gia.png)

2. Trong khung "Bạn đã nhận món này, chấm điểm nhé", chọn số sao (1–5) và viết nhận xét (không bắt buộc, tối đa 1000 ký tự). Nếu đã mua món này ở nhiều đơn, mỗi lần mua có một khung riêng.
3. Bấm **Gửi đánh giá**. Đánh giá hiển thị trên trang sản phẩm sau khi cửa hàng duyệt.

Mỗi món trong một đơn chỉ đánh giá được một lần, và chỉ khi đơn đã giao.

## Trang hỗ trợ và giao diện tối

Bấm **Hướng dẫn mua hàng** hoặc các mục Hỗ trợ ở chân trang để xem cách mua, phí giao hàng, thanh toán, đổi trả, câu hỏi thường gặp. Bấm biểu tượng mặt trăng để bật giao diện tối.

# Hướng dẫn cho quản trị viên

Đăng nhập bằng tài khoản quản trị, hệ thống tự chuyển tới trang **Thống kê** (`/admin`). Thanh bên trái gồm: Thống kê, Đơn hàng (số đỏ là đơn chờ xác nhận), Sản phẩm, Danh mục, Khuyến mãi, Đánh giá, Thành viên; cuối thanh có **Xem cửa hàng**, **Giao diện**, **Thoát**.

## Xem thống kê

![Thống kê](anh_man_hinh/admin-thong-ke.png)

1. Chọn **năm** và **tháng** (hoặc "Cả năm") ở đầu trang.
2. Các thẻ chỉ số: **Doanh thu** (chỉ tính đơn đã thanh toán), **Số đơn**, **Giá trị đơn trung bình**, **Chờ thu** (đơn chưa thanh toán), **Khách mới**.
3. Biểu đồ doanh thu 12 tháng của năm đã chọn.
4. Các bảng: **Bán chạy**, **Đánh giá cao**, **Chưa bán được** trong kỳ, **Tồn kho thấp** (cần nhập thêm), **Đơn mới**.

## Xử lý đơn hàng

![Danh sách đơn hàng](anh_man_hinh/admin-orders.png)

1. Vào **Đơn hàng**. Bấm tab trạng thái (ví dụ "Chờ xác nhận"), tìm theo mã đơn, tên hoặc số điện thoại, lọc theo ngày.
2. Bấm vào mã đơn để mở chi tiết.

![Xử lý đơn: mỗi bước một nút](anh_man_hinh/admin-chi-tiet-don.png)

3. Khối **Xử lý đơn** chỉ hiện **một nút cho bước kế tiếp**:
   - Chờ xác nhận → bấm **Xác nhận đơn**.
   - Đã xác nhận → bấm **Giao cho đơn vị vận chuyển**.
   - Đang giao → bấm **Khách đã nhận hàng** (nếu khách chưa tự bấm).
4. **Đơn chuyển khoản:** khung vàng nhắc kiểm tra ngân hàng. Khi đã nhận tiền, ở khối **Thanh toán** chọn "Đã thanh toán" → **Lưu**, rồi mới xác nhận đơn.
5. **Huỷ đơn:** bấm **Huỷ đơn** → xác nhận. Hàng tự trả về kho, lượt dùng mã giảm giá được hoàn lại. Đơn đã huỷ không khôi phục được.

![Đơn đang giao ở trang quản trị](anh_man_hinh/admin-chi-tiet-don-dang-giao.png)

Đơn COD tự ghi "Đã thanh toán" khi chuyển sang "Đã giao". Nếu hoàn tiền cho khách, đổi trạng thái thanh toán sang "Đã hoàn tiền".

## Quản lý danh mục

![Danh mục](anh_man_hinh/admin-danh-muc.png)

1. Vào **Danh mục** → **Thêm danh mục**.
2. Nhập tên, đường dẫn (slug, không dấu, không trùng), chọn **danh mục cha** nếu là danh mục con, mô tả, đánh dấu **Hiển thị**.
3. Bấm **Lưu**. Danh mục xuất hiện trong combo box khi nhập sản phẩm.
4. Muốn tạm ngừng một danh mục, bỏ chọn **Hiển thị**. Chỉ xoá được danh mục không còn sản phẩm.

## Quản lý sản phẩm

![Danh sách sản phẩm](anh_man_hinh/admin-products.png)

1. Vào **Sản phẩm**. Tìm theo tên hoặc SKU, lọc theo danh mục, "Sắp hết hàng" hoặc "Đang ẩn".
2. Bấm **Thêm sản phẩm** hoặc **Sửa**.

![Form sửa sản phẩm](anh_man_hinh/admin-sua-san-pham.png)

3. **Thông tin chung:** tên, đường dẫn, danh mục (combo box), mô tả ngắn, mô tả chi tiết.
4. **Thông tin đồ ăn:** thành phần, chất gây dị ứng, xuất xứ, cách bảo quản, hạn dùng (ngày).
5. **Phân loại:** mỗi dòng gồm SKU (không trùng), vị, độ cay, khối lượng (gram), đóng gói, giá, tồn kho, ngưỡng cảnh báo. Bấm **Thêm phân loại** để thêm dòng, bấm biểu tượng xoá để bỏ dòng. Cần ít nhất một phân loại.
6. **Ảnh:** kéo thả tối đa 8 ảnh (jpg, png, webp, mỗi ảnh ≤ 3 MB). Món chưa có ảnh hiện nhãn bao bì vẽ bằng chữ.
7. Bấm **Lưu**.
8. **Ẩn/hiện:** ở danh sách, bấm nút ẩn để gỡ món khỏi cửa hàng mà không mất lịch sử đơn. Sản phẩm không xoá được để giữ đơn cũ.

## Quản lý khuyến mãi

![Khuyến mãi](anh_man_hinh/admin-khuyen-mai.png)

![Tạo mã khuyến mãi](anh_man_hinh/admin-tao-khuyen-mai.png)

1. Vào **Khuyến mãi** → **Thêm**.
2. Nhập **mã** (chữ và số, không dấu, không trùng), tên chương trình, mô tả.
3. Chọn loại: **Phần trăm** (tối đa 100%) hoặc **Số tiền**. Nhập giá trị, **mức giảm tối đa** (cho loại phần trăm), **đơn tối thiểu**, **giới hạn lượt dùng**, thời gian **bắt đầu**, **kết thúc**.
4. Đánh dấu **Bật** rồi **Lưu**.
5. Cột trạng thái cho biết mã đang chạy, sắp diễn ra, hết hạn, hết lượt hay đã tắt. Mã đã được dùng trong đơn sẽ bị **tắt** thay vì xoá.

## Duyệt đánh giá

![Đánh giá](anh_man_hinh/admin-danh-gia.png)

1. Vào **Đánh giá**, lọc "Chờ duyệt".
2. Bấm **Duyệt** để hiển thị trên trang sản phẩm, hoặc **Từ chối** nếu nội dung không phù hợp.

## Quản lý thành viên

![Thành viên](anh_man_hinh/admin-thanh-vien.png)

1. Vào **Thành viên**. Tìm theo tên, email, số điện thoại; lọc theo vai trò, trạng thái. Bảng hiện số đơn và tổng chi tiêu.
2. Đổi **vai trò** (Khách hàng / Quản trị) hoặc **trạng thái** (Hoạt động / Khoá) rồi lưu.
3. Tài khoản bị khoá bị đăng xuất ngay ở lần thao tác kế tiếp và không đăng nhập được. Bạn không thể tự khoá hoặc tự bỏ quyền quản trị của mình.

## Cấu hình thông tin cửa hàng

Hotline, email, địa chỉ, giờ mở cửa, tài khoản ngân hàng và mạng xã hội nằm trong `config/shop.php` hoặc đặt trong `.env` (`SHOP_HOTLINE`, `SHOP_BANK_ACCOUNT`…). Phí giao hàng (25.000đ) và ngưỡng miễn phí (300.000đ) nằm trong `CheckoutController`. Các giá trị mặc định là **thông tin mẫu**, cần thay bằng thông tin thật trước khi dùng.

# Câu hỏi thường gặp và xử lý sự cố

| Tình huống | Cách xử lý |
|---|---|
| Không bấm được "Thêm vào giỏ" | Phân loại đã hết hàng hoặc ngừng bán. Chọn phân loại khác |
| Mã giảm giá báo "không còn hiệu lực" | Mã hết hạn, đã tắt hoặc hết lượt. Hai mã mẫu ANVAT10, FREESHIP15 hết hạn 29/11/2026: tạo mã mới hoặc chạy phần 1 của `snack_v2_patch.sql` |
| Không tự huỷ được đơn | Đơn đã được xác nhận. Liên hệ cửa hàng để admin huỷ |
| Không thấy nút đánh giá | Đơn chưa ở trạng thái Đã giao, hoặc món đã được đánh giá |
| Đăng nhập báo tài khoản bị khoá | Liên hệ cửa hàng để mở khoá |
| Đăng nhập bị chặn tạm thời | Nhập sai quá 10 lần/phút. Chờ 1 phút |
| Lỗi `No application encryption key has been specified` | Chạy `php artisan key:generate` |
| Tài khoản demo báo sai mật khẩu | Chạy `php artisan snack:demo-passwords` |
| Cổng 3306 bị chiếm (có cả WAMP và Laragon) | Chạy MySQL Laragon ở cổng 3307, đặt `DB_PORT=3307` trong `.env` |
| Muốn đưa dữ liệu demo về ban đầu | `snack.sql` không ghi đè dữ liệu cũ. Chạy `DROP DATABASE snackshop_db;` rồi chạy lại `snack.sql`, `snack:demo-passwords` và (tuỳ chọn) `DemoCatalogSeeder` |
| Sửa CSS/JS mà trình duyệt không đổi | Nhấn Ctrl + F5 |
| Giao diện mất định dạng | Máy không có Internet nên không tải được Bootstrap và font từ CDN. Kết nối mạng rồi tải lại trang |
