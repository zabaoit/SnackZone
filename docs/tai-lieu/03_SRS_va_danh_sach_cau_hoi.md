---
title: "ĐẶC TẢ YÊU CẦU PHẦN MỀM (SRS)"
subtitle: "Đề tài: Xây dựng website thương mại điện tử bán đồ ăn vặt – SnackZone"
author: "Sinh viên thực hiện: [Họ tên – MSSV] · Giảng viên hướng dẫn: [Họ tên GVHD]"
date: "Phiên bản 1.0 – Tháng 12/2026"
lang: vi
toc-title: "MỤC LỤC"
---

# Giới thiệu

## Mục đích

Tài liệu đặc tả đầy đủ các yêu cầu chức năng và phi chức năng của website SnackZone, làm căn cứ cho thiết kế, lập trình, kiểm thử và nghiệm thu. Cấu trúc tài liệu tham khảo chuẩn IEEE 830.

## Phạm vi sản phẩm

SnackZone là website bán đồ ăn vặt đóng gói gồm hai phân hệ:

- **Cửa hàng** (đường dẫn gốc `/`): khách tìm kiếm, xem, đặt hàng, theo dõi đơn, đánh giá.
- **Quản trị** (đường dẫn `/admin`): chủ cửa hàng quản lý danh mục, sản phẩm, đơn hàng, khuyến mãi, thành viên, đánh giá và xem thống kê.

## Thuật ngữ và viết tắt

| Thuật ngữ | Giải thích |
|---|---|
| Sản phẩm (món) | Một mặt hàng, ví dụ "Khô gà lá chanh", chứa thông tin chung |
| Phân loại (variant) | Một cách bán cụ thể của sản phẩm: vị + độ cay + khối lượng + đóng gói, có SKU, giá, tồn kho riêng |
| SKU | Mã hàng duy nhất của một phân loại, ví dụ KG-100-IT |
| COD | Thanh toán khi nhận hàng (Cash On Delivery) |
| Khách vãng lai | Người dùng chưa đăng nhập |
| Thành viên | Người dùng đã đăng ký, vai trò `customer` |
| Quản trị viên | Người dùng vai trò `admin` |
| Bản chụp (snapshot) | Dữ liệu tên, SKU, giá được sao lưu vào dòng đơn lúc đặt, không đổi khi sản phẩm bị sửa |
| SRS | Software Requirements Specification |
| FR / NFR / BR | Yêu cầu chức năng / phi chức năng / quy tắc nghiệp vụ |

## Tài liệu tham khảo

1. Đề tài và các file yêu cầu trong `01_Tai_lieu_goc`.
2. Tài liệu 02 – Phác thảo yêu cầu khách hàng.
3. IEEE Std 830-1998, Recommended Practice for Software Requirements Specifications.
4. Tài liệu Laravel 13: laravel.com/docs.

# Mô tả tổng quan

## Bối cảnh sản phẩm

SnackZone là hệ thống độc lập, chạy trên máy chủ web PHP, lưu dữ liệu trong MySQL. Người dùng truy cập bằng trình duyệt trên máy tính hoặc điện thoại. Hệ thống không phụ thuộc dịch vụ bên ngoài (không cổng thanh toán, không API vận chuyển).

## Chức năng chính

1. Tìm kiếm, lọc, sắp xếp, phân trang sản phẩm.
2. Xem chi tiết sản phẩm và chọn phân loại.
3. Giỏ hàng cho khách vãng lai và thành viên.
4. Đăng ký, đăng nhập, đăng xuất.
5. Đặt hàng với mã giảm giá, COD hoặc chuyển khoản.
6. Theo dõi đơn, huỷ đơn, xác nhận đã nhận hàng.
7. Đánh giá sản phẩm đã mua.
8. Thống kê kinh doanh.
9. Quản lý danh mục, sản phẩm và phân loại, đơn hàng, khuyến mãi, thành viên, đánh giá.

## Đặc điểm người dùng

| Tác nhân | Mô tả | Quyền |
|---|---|---|
| Khách vãng lai | Chưa đăng nhập | Xem sản phẩm, tìm kiếm, giỏ hàng (lưu trong session), đăng ký, đăng nhập |
| Khách hàng (thành viên) | Đã đăng nhập, vai trò `customer` | Toàn bộ quyền khách vãng lai + đặt hàng, xem đơn, huỷ đơn, xác nhận nhận hàng, đánh giá |
| Quản trị viên | Vai trò `admin` | Toàn bộ trang `/admin`; cũng mua hàng được như khách |

## Môi trường hoạt động

- Máy chủ: PHP 8.3 trở lên (extension `pdo_mysql`, `mbstring`, `fileinfo`), Laravel 13, MySQL 8.
- Môi trường phát triển: Laragon trên Windows 10/11.
- Trình duyệt: Chrome, Edge, Firefox, Safari bản mới; màn hình từ 360 px (điện thoại) đến máy tính.

## Ràng buộc thiết kế và cài đặt

- Frontend dùng HTML, CSS, Bootstrap 5.3, jQuery 3.7; backend dùng Laravel (theo đề tài).
- Lọc sản phẩm phải chạy trong câu truy vấn SQL; trình duyệt chỉ nhận một trang kết quả.
- Bảng mã `utf8mb4`, collation `utf8mb4_unicode_ci`.
- Tiền tệ VND, số nguyên, không có phần thập phân.

## Giả định và phụ thuộc

- Phí giao hàng cố định 25.000đ, miễn phí cho đơn có tiền hàng từ 300.000đ.
- Chuyển khoản được quản trị viên đối chiếu thủ công.
- Không gửi email; thông báo hiển thị trên giao diện.

# Yêu cầu chức năng

Mỗi yêu cầu có mã, mô tả, mức ưu tiên (Cao / Trung bình / Thấp) và tác nhân.

## Phân hệ khách hàng

| Mã | Tên chức năng | Mô tả | Tác nhân | Ưu tiên |
|---|---|---|---|---|
| FR01 | Xem trang chủ | Hiển thị món mới (8 món), bán chạy trong tháng (5 món; nếu tháng hiện tại chưa có đơn thì lấy tháng gần nhất có đơn và ghi rõ tháng), được đánh giá cao (6 món), danh mục | Mọi người | Cao |
| FR02 | Tìm kiếm sản phẩm | Tìm theo từ khoá trong tên, mô tả ngắn, thành phần, vị, SKU | Mọi người | Cao |
| FR03 | Lọc sản phẩm | Lọc theo danh mục (gồm cả danh mục con), vị, độ cay, kiểu đóng gói, khoảng giá, số sao tối thiểu (3, 4, 5), chỉ món còn hàng. Các tiêu chí phân loại phải khớp **cùng một** phân loại | Mọi người | Cao |
| FR04 | Sắp xếp và phân trang | Sắp xếp: mới nhất, bán chạy, đánh giá cao, giá tăng, giá giảm, tên A–Z. Phân trang 12/24/36 món, tải lại bằng AJAX, giữ tham số trên URL | Mọi người | Cao |
| FR05 | Xem chi tiết sản phẩm | Ảnh, mô tả, thành phần, dị ứng, xuất xứ, bảo quản, hạn dùng; chọn phân loại thì cập nhật giá, tồn kho, SKU; xem đánh giá đã duyệt (5 đánh giá/trang) và phân bố sao; món cùng danh mục | Mọi người | Cao |
| FR06 | Thêm vào giỏ | Chọn phân loại và số lượng (1–99). Không cho vượt tồn kho, không thêm phân loại đã ngừng bán hoặc hết hàng | Mọi người | Cao |
| FR07 | Quản lý giỏ hàng | Xem, đổi số lượng (tự giới hạn theo tồn kho), xoá món; báo món hết hàng hoặc thiếu hàng; hiển thị phí ship và số tiền cần mua thêm để được miễn phí giao hàng | Mọi người | Cao |
| FR08 | Gộp giỏ khi đăng nhập | Giỏ trong session được gộp vào giỏ của tài khoản khi đăng nhập/đăng ký, số lượng không vượt tồn kho | Mọi người | Trung bình |
| FR09 | Đăng ký | Họ tên, email (duy nhất), số điện thoại (tuỳ chọn, duy nhất, 10 số), mật khẩu tối thiểu 8 ký tự có chữ và số, nhập lại mật khẩu. Đăng ký xong tự đăng nhập | Khách vãng lai | Cao |
| FR10 | Đăng nhập | Email và mật khẩu, tuỳ chọn "ghi nhớ". Tối đa 10 lần thử mỗi phút. Tài khoản bị khoá không đăng nhập được. Admin được chuyển tới trang thống kê | Khách vãng lai | Cao |
| FR11 | Đăng xuất | Huỷ phiên làm việc | Thành viên, Admin | Cao |
| FR12 | Thanh toán – địa chỉ | Chọn địa chỉ đã lưu hoặc nhập địa chỉ mới (người nhận, SĐT, số nhà/đường, phường, quận, tỉnh), tuỳ chọn lưu địa chỉ | Thành viên | Cao |
| FR13 | Áp mã giảm giá | Nhập mã, hệ thống kiểm tra và hiển thị số tiền giảm, tổng mới ngay (AJAX) hoặc lý do không áp dụng | Thành viên | Trung bình |
| FR14 | Đặt hàng | Chọn COD hoặc chuyển khoản, ghi chú (≤ 500 ký tự). Tạo đơn, trừ kho, xoá giỏ, chuyển tới trang chi tiết đơn | Thành viên | Cao |
| FR15 | Thông tin chuyển khoản | Đơn chuyển khoản chưa thanh toán hiển thị ngân hàng, số tài khoản, chủ tài khoản, số tiền, nội dung (mã đơn), có nút sao chép | Thành viên | Trung bình |
| FR16 | Xem đơn hàng của tôi | Danh sách đơn (8 đơn/trang), lọc theo trạng thái, đếm số đơn mỗi trạng thái; chi tiết đơn có thanh tiến trình trạng thái | Thành viên | Cao |
| FR17 | Huỷ đơn | Chỉ khi đơn "Chờ xác nhận". Hàng trả về kho, lượt dùng mã giảm giá được hoàn lại | Thành viên | Cao |
| FR18 | Xác nhận đã nhận hàng | Chỉ khi đơn "Đang giao". Đơn chuyển "Đã giao"; đơn COD tự ghi "Đã thanh toán" | Thành viên | Trung bình |
| FR19 | Đánh giá sản phẩm | Chọn 1–5 sao, bình luận ≤ 1000 ký tự, cho từng món trong đơn đã giao của mình; mỗi dòng đơn đánh giá một lần; đánh giá chờ duyệt | Thành viên | Cao |
| FR20 | Trang hỗ trợ | Hướng dẫn mua hàng, giao hàng và phí ship, thanh toán, đổi trả, câu hỏi thường gặp | Mọi người | Thấp |
| FR21 | Giao diện sáng/tối | Chuyển đổi chế độ hiển thị, ghi nhớ lựa chọn | Mọi người | Thấp |

## Phân hệ quản trị

| Mã | Tên chức năng | Mô tả | Ưu tiên |
|---|---|---|---|
| FR30 | Kiểm soát truy cập | Chỉ tài khoản `admin` vào được `/admin`; người khác nhận lỗi 403 | Cao |
| FR31 | Thống kê | Chọn năm và tháng (hoặc cả năm). Chỉ số: số đơn, doanh thu (chỉ đơn đã thanh toán), giá trị đơn trung bình, tiền chờ thu, khách mới, đơn chờ xác nhận, đánh giá chờ duyệt. Biểu đồ doanh thu 12 tháng. Top 8 bán chạy, top 6 đánh giá cao, 10 món chưa bán được trong kỳ, 10 phân loại tồn kho thấp (tồn ≤ ngưỡng), 6 đơn mới nhất | Cao |
| FR32 | Quản lý danh mục | Thêm, sửa (tên, slug duy nhất, danh mục cha, mô tả, hiển thị/ẩn), xoá. Không xoá được danh mục còn sản phẩm. Danh mục không thể là cha của chính nó | Cao |
| FR33 | Danh sách sản phẩm | Tìm theo tên hoặc SKU, lọc theo danh mục, lọc "sắp hết hàng" hoặc "đang ẩn"; hiển thị giá, tồn kho, số phân loại; 12 món/trang | Cao |
| FR34 | Thêm/sửa sản phẩm | Thông tin chung (tên, slug, danh mục chọn từ combo box, mô tả, thành phần, dị ứng, xuất xứ, bảo quản, hạn dùng 1–3650 ngày) và ít nhất một phân loại (SKU duy nhất, vị, độ cay, khối lượng > 0, đóng gói, giá ≥ 0, tồn kho ≥ 0, ngưỡng cảnh báo ≥ 0). Ảnh: tối đa 8 ảnh jpg/jpeg/png/webp, mỗi ảnh ≤ 3 MB, kéo thả, xoá ảnh | Cao |
| FR35 | Ẩn/hiện sản phẩm | Bật/tắt hiển thị trên cửa hàng thay cho xoá (để giữ lịch sử đơn) | Cao |
| FR36 | Danh sách đơn hàng | Lọc theo trạng thái (có đếm số), tìm theo mã đơn, tên, SĐT người nhận, lọc theo khoảng ngày; 15 đơn/trang | Cao |
| FR37 | Xử lý đơn hàng | Trang chi tiết hiển thị **một nút cho bước kế tiếp** (Xác nhận đơn → Giao cho đơn vị vận chuyển → Khách đã nhận hàng) và nút Huỷ đơn có hộp thoại xác nhận. Chỉ cho chuyển theo luồng hợp lệ | Cao |
| FR38 | Ghi nhận thanh toán | Đổi trạng thái thanh toán (chưa thanh toán, đã thanh toán, đã hoàn tiền). Có nhắc kiểm tra chuyển khoản trước khi xác nhận | Cao |
| FR39 | Quản lý khuyến mãi | Thêm, sửa, xoá mã: mã (chữ và số, duy nhất), tên, mô tả, loại (phần trăm/số tiền), giá trị, mức giảm tối đa, đơn tối thiểu, giới hạn lượt, thời gian bắt đầu/kết thúc, bật/tắt. Mã đã dùng trong đơn thì tắt thay vì xoá. Hiển thị trạng thái: đang chạy, sắp diễn ra, hết hạn, hết lượt, đã tắt | Cao |
| FR40 | Quản lý thành viên | Tìm theo tên, email, SĐT; lọc theo vai trò, trạng thái; xem số đơn và tổng chi tiêu; đổi vai trò, khoá/mở khoá. Không tự khoá hoặc tự bỏ quyền admin của chính mình | Cao |
| FR41 | Duyệt đánh giá | Lọc theo trạng thái; duyệt hoặc từ chối | Trung bình |

# Đặc tả use case chi tiết

## UC-01: Tìm kiếm và lọc sản phẩm

| Mục | Nội dung |
|---|---|
| Tác nhân | Khách vãng lai, Khách hàng |
| Mô tả | Khách tìm món theo từ khoá và nhiều tiêu chí |
| Tiền điều kiện | Không có |
| Hậu điều kiện | Hiển thị một trang kết quả phù hợp |
| Luồng chính | 1. Khách nhập từ khoá ở ô tìm kiếm hoặc mở "Tất cả món". 2. Hệ thống hiển thị trang `/san-pham` với bảng lọc. 3. Khách chọn tiêu chí (danh mục, vị, độ cay, đóng gói, khoảng giá, số sao, còn hàng) và cách sắp xếp. 4. Hệ thống gửi yêu cầu AJAX, truy vấn CSDL với các điều kiện, trả về một trang kết quả. 5. Khách chuyển trang hoặc đổi số món mỗi trang. |
| Luồng thay thế | 4a. Không có kết quả: hiển thị thông báo và nút xoá bộ lọc. |
| Quy tắc | BR01, BR02 |

## UC-02: Thêm vào giỏ hàng

| Mục | Nội dung |
|---|---|
| Tác nhân | Khách vãng lai, Khách hàng |
| Tiền điều kiện | Sản phẩm đang hiển thị, có ít nhất một phân loại đang bán |
| Hậu điều kiện | Giỏ hàng có thêm phân loại với số lượng tương ứng |
| Luồng chính | 1. Khách mở trang chi tiết. 2. Chọn vị, độ cay, khối lượng; hệ thống cập nhật giá, tồn kho. 3. Chọn số lượng, bấm "Thêm vào giỏ". 4. Hệ thống kiểm tra tồn kho, lưu vào giỏ (session hoặc CSDL), cập nhật số trên biểu tượng giỏ. |
| Luồng thay thế | 4a. Phân loại hết hàng hoặc ngừng bán: báo "Phân loại này đã hết hàng". 4b. Tổng số lượng trong giỏ vượt tồn kho: báo số lượng còn thêm được. |
| Quy tắc | BR03 |

## UC-03: Đăng ký tài khoản

| Mục | Nội dung |
|---|---|
| Tác nhân | Khách vãng lai |
| Hậu điều kiện | Tài khoản `customer`, `active` được tạo và đăng nhập |
| Luồng chính | 1. Khách mở `/dang-ky`. 2. Nhập họ tên, email, SĐT, mật khẩu, nhập lại mật khẩu. 3. Hệ thống chuẩn hoá SĐT (bỏ khoảng trắng, dấu chấm, gạch; đổi +84/84 thành 0) và kiểm tra dữ liệu. 4. Tạo tài khoản, mã hoá mật khẩu bcrypt. 5. Đăng nhập, gộp giỏ, về trang chủ. |
| Luồng thay thế | 3a. Email đã có: "Email này đã có tài khoản. Bạn có thể đăng nhập." 3b. SĐT sai định dạng hoặc đã dùng: hiện thông báo tương ứng. 3c. Mật khẩu yếu hoặc nhập lại không khớp. |
| Quy tắc | BR10, BR11 |

## UC-04: Đăng nhập

| Mục | Nội dung |
|---|---|
| Tác nhân | Khách vãng lai |
| Luồng chính | 1. Mở `/dang-nhap`, nhập email, mật khẩu. 2. Hệ thống xác thực. 3. Tạo lại session, gộp giỏ. 4. Admin về `/admin`, khách về trang trước đó hoặc trang chủ. |
| Luồng thay thế | 2a. Sai thông tin: "Email hoặc mật khẩu chưa đúng." 2b. Tài khoản bị khoá: đăng xuất ngay, báo liên hệ cửa hàng. 2c. Quá 10 lần/phút: tạm chặn. |

## UC-05: Đặt hàng

| Mục | Nội dung |
|---|---|
| Tác nhân | Khách hàng |
| Tiền điều kiện | Đã đăng nhập, giỏ không trống |
| Hậu điều kiện | Đơn `pending`/`unpaid` được tạo, tồn kho giảm, giỏ trống, có một bản ghi thanh toán `pending` |
| Luồng chính | 1. Khách bấm "Thanh toán" ở giỏ. 2. Hệ thống hiển thị giỏ, địa chỉ đã lưu, phí ship. 3. Khách chọn/nhập địa chỉ, chọn phương thức thanh toán, (tuỳ chọn) nhập mã giảm giá. 4. Bấm "Đặt hàng". 5. Hệ thống kiểm tra dữ liệu, mở transaction, khoá các dòng tồn kho, kiểm tra đủ hàng, tính tiền, tạo đơn, dòng đơn (bản chụp), trừ kho, tạo thanh toán, xoá giỏ. 6. Chuyển tới trang chi tiết đơn. |
| Luồng thay thế | 1a. Chưa đăng nhập: chuyển tới đăng nhập rồi quay lại. 5a. Một món không đủ hàng: huỷ transaction, báo "… chỉ còn N sản phẩm". 5b. Mã giảm giá không hợp lệ: báo lý do, không tạo đơn. 5c. Địa chỉ đã chọn không thuộc khách: báo "Địa chỉ không hợp lệ". |
| Quy tắc | BR03 – BR07, BR11 |

## UC-06: Huỷ đơn (khách hàng)

| Mục | Nội dung |
|---|---|
| Tác nhân | Khách hàng |
| Tiền điều kiện | Đơn của chính khách, trạng thái `pending` |
| Hậu điều kiện | Đơn `cancelled`, hàng trả về kho, lượt dùng mã giảm 1, thanh toán `pending` chuyển `failed` |
| Luồng chính | 1. Mở chi tiết đơn, bấm "Huỷ đơn". 2. Xác nhận trong hộp thoại. 3. Hệ thống cập nhật trong một transaction. |
| Luồng thay thế | 3a. Đơn đã xác nhận: "Đơn đã được xác nhận nên không thể tự huỷ. Vui lòng liên hệ cửa hàng." |

## UC-07: Xác nhận đã nhận hàng

| Mục | Nội dung |
|---|---|
| Tác nhân | Khách hàng |
| Tiền điều kiện | Đơn của chính khách, trạng thái `shipping` |
| Hậu điều kiện | Đơn `delivered`, có `delivered_at`; đơn COD thành `paid`, thanh toán `success` |
| Luồng chính | 1. Mở đơn đang giao, bấm "Đã nhận hàng". 2. Xác nhận "Đã nhận đủ hàng". 3. Hệ thống cập nhật, thông báo có thể đánh giá. |
| Luồng thay thế | 3a. Đơn không ở trạng thái đang giao: báo lỗi. |

## UC-08: Đánh giá sản phẩm

| Mục | Nội dung |
|---|---|
| Tác nhân | Khách hàng (gửi), Quản trị viên (duyệt) |
| Tiền điều kiện | Dòng đơn thuộc đơn `delivered` của khách, chưa được đánh giá |
| Hậu điều kiện | Có đánh giá `pending`; sau khi duyệt thì hiển thị và tính vào điểm trung bình |
| Luồng chính | 1. Ở đơn đã giao, khách bấm "Đánh giá món này" để mở phần đánh giá trên trang sản phẩm (chỉ hiện khi có lần mua đã giao chưa đánh giá), chọn số sao, viết nhận xét. 2. Hệ thống kiểm tra quyền sở hữu, trạng thái đơn, chưa đánh giá. 3. Lưu đánh giá chờ duyệt. 4. Admin duyệt hoặc từ chối. |
| Luồng thay thế | 2a. Không phải đơn của khách: 403. 2b. Đơn chưa giao. 2c. Đã đánh giá. |
| Quy tắc | BR08 |

## UC-09: Xử lý đơn hàng (quản trị)

| Mục | Nội dung |
|---|---|
| Tác nhân | Quản trị viên |
| Tiền điều kiện | Đăng nhập với vai trò admin |
| Luồng chính | 1. Mở "Đơn hàng", lọc theo trạng thái. 2. Mở chi tiết đơn. 3. Hệ thống hiển thị nút bước kế tiếp. 4. Admin bấm nút; hệ thống kiểm tra luồng và cập nhật. 5. Khi chuyển "Đã giao", đơn COD tự ghi "Đã thanh toán". |
| Luồng thay thế | 3a. Đơn chuyển khoản chưa thanh toán: hiển thị nhắc kiểm tra ngân hàng và đổi trạng thái thanh toán trước khi xác nhận. 4a. Admin bấm "Huỷ đơn" và xác nhận: trả kho, hoàn lượt mã, thanh toán `failed`. 4b. Chuyển sai luồng (ví dụ từ Chờ xác nhận sang Đã giao): báo "Không thể chuyển đơn từ … sang …". |
| Quy tắc | BR05, BR06, BR07 |

## UC-10: Quản lý sản phẩm

| Mục | Nội dung |
|---|---|
| Tác nhân | Quản trị viên |
| Luồng chính | 1. Mở "Sản phẩm", bấm "Thêm sản phẩm" (hoặc "Sửa"). 2. Nhập thông tin chung, chọn danh mục. 3. Thêm một hoặc nhiều phân loại. 4. Kéo thả ảnh. 5. Bấm "Lưu"; hệ thống kiểm tra và lưu trong transaction. |
| Luồng thay thế | 5a. Slug hoặc SKU trùng, thiếu phân loại, ảnh sai định dạng/quá dung lượng: báo lỗi từng trường. |
| Ghi chú | Phân loại bị bỏ khỏi form mà đã có trong đơn hàng hoặc giỏ hàng thì được tắt (ngừng bán) thay vì xoá để giữ lịch sử |

## UC-11: Xem thống kê

| Mục | Nội dung |
|---|---|
| Tác nhân | Quản trị viên |
| Luồng chính | 1. Mở "Thống kê" (trang đầu của `/admin`). 2. Chọn năm, tháng. 3. Hệ thống tính các chỉ số và danh sách theo kỳ đã chọn (FR31). |
| Quy tắc | BR09 |

# Quy tắc nghiệp vụ

| Mã | Quy tắc |
|---|---|
| BR01 | Mọi điều kiện lọc, sắp xếp, phân trang thực hiện trong câu truy vấn SQL |
| BR02 | Chỉ hiển thị sản phẩm đang bật thuộc danh mục đang bật; điểm đánh giá chỉ tính đánh giá đã duyệt; "bán chạy" không tính đơn đã huỷ |
| BR03 | Số lượng trong giỏ và trong đơn không vượt tồn kho của phân loại |
| BR04 | Phí giao hàng 25.000đ; miễn phí khi tiền hàng ≥ 300.000đ. Tổng tiền = tiền hàng − giảm giá + phí giao hàng |
| BR05 | Luồng trạng thái đơn: Chờ xác nhận → Đã xác nhận → Đang giao → Đã giao. Huỷ được ở 3 trạng thái đầu. Đã giao và Đã huỷ là trạng thái cuối |
| BR06 | Khách chỉ tự huỷ đơn Chờ xác nhận; chỉ bấm "Đã nhận hàng" khi đơn Đang giao |
| BR07 | Huỷ đơn thì trả hàng về kho và hoàn một lượt dùng mã giảm giá. Đơn COD chuyển Đã giao thì tự thành Đã thanh toán |
| BR08 | Chỉ đánh giá món trong đơn Đã giao của chính mình; mỗi dòng đơn một đánh giá; đánh giá mới ở trạng thái Chờ duyệt |
| BR09 | Doanh thu chỉ tính đơn không huỷ và đã thanh toán; đơn chưa thanh toán tính vào "tiền chờ thu" |
| BR10 | Email và số điện thoại là duy nhất. Số điện thoại di động Việt Nam đúng 10 chữ số, đầu 03, 05, 07, 08, 09 |
| BR11 | Mã giảm giá áp dụng khi: đang bật, trong thời hạn, chưa hết lượt, tiền hàng ≥ đơn tối thiểu. Giảm theo % thì làm tròn xuống và không vượt mức giảm tối đa; số tiền giảm không vượt tiền hàng. Mỗi đơn dùng tối đa một mã |
| BR12 | Dòng đơn lưu bản chụp tên món, SKU, nhãn phân loại, đơn giá lúc đặt |
| BR13 | Tài khoản bị khoá bị đăng xuất ngay ở lần truy cập kế tiếp và không đăng nhập được |
| BR14 | Admin không tự khoá hoặc tự bỏ quyền admin của chính mình |
| BR15 | Không xoá danh mục còn sản phẩm; không xoá mã khuyến mãi đã được dùng (chỉ tắt) |

# Yêu cầu phi chức năng

| Mã | Nhóm | Yêu cầu |
|---|---|---|
| NFR01 | Hiệu năng | Trang danh sách trả kết quả dưới 1 giây với dữ liệu demo; chỉ tải một trang kết quả; có chỉ mục cho các cột lọc (danh mục, trạng thái, giá, ngày đặt) |
| NFR02 | Đồng thời | Đặt hàng chạy trong transaction, khoá dòng tồn kho (`SELECT … FOR UPDATE`), không bán vượt tồn kho khi nhiều người mua cùng lúc |
| NFR03 | Bảo mật | Mật khẩu băm bcrypt; chống CSRF cho mọi form; chống SQL injection qua query builder/Eloquent; giới hạn 10 lần đăng nhập/đăng ký mỗi phút; tạo lại session sau đăng nhập |
| NFR04 | Phân quyền | Middleware `admin` cho toàn bộ `/admin`; khách chỉ xem được đơn của mình (đơn người khác trả 404) |
| NFR05 | Toàn vẹn dữ liệu | Khoá ngoại và ràng buộc CHECK trong CSDL (giá ≥ 0, số lượng > 0, sao 1–5, tổng tiền khớp công thức, ngày kết thúc khuyến mãi sau ngày bắt đầu) |
| NFR06 | Khả dụng | Giao diện tiếng Việt, thông báo lỗi rõ ràng cạnh ô nhập; hành động không hoàn tác (huỷ đơn, xác nhận nhận hàng) có hộp thoại xác nhận |
| NFR07 | Đáp ứng | Dùng tốt trên điện thoại (từ 360 px), máy tính bảng, máy tính |
| NFR08 | Tiếp cận | Độ tương phản màu đạt WCAG 2.x AA (≥ 4.5:1 cho chữ); trạng thái luôn có chữ hoặc biểu tượng, không chỉ dựa vào màu; hỗ trợ bàn phím và vòng focus |
| NFR09 | Bảo trì | Cấu trúc MVC của Laravel; nghiệp vụ dùng chung đặt trong Service; thông tin cửa hàng cấu hình trong `config/shop.php` hoặc `.env` |
| NFR10 | Kiểm thử | Có bộ feature test tự động chạy trên CSDL riêng, tự rollback sau mỗi test |
| NFR11 | Cài đặt | Cài được trên Laragon trong khoảng 15 phút theo README; không cần Node.js |

# Yêu cầu dữ liệu

CSDL `snackshop_db` gồm 13 bảng: `users`, `addresses`, `carts`, `cart_items`, `categories`, `products`, `product_variants`, `product_images`, `promotions`, `orders`, `order_items`, `payments`, `reviews`. Chi tiết cột, khoá, ràng buộc trình bày trong tài liệu 05 – Thiết kế dữ liệu.

# Yêu cầu giao diện ngoài

- **Giao diện người dùng:** trình bày ở tài liệu 05 – Thiết kế giao diện.
- **Giao diện phần cứng:** không có.
- **Giao diện phần mềm:** MySQL 8 qua PDO; trình duyệt nạp Bootstrap, Bootstrap Icons, jQuery từ CDN và font từ Google Fonts.
- **Giao diện truyền thông:** HTTP/HTTPS; yêu cầu AJAX trả JSON cho tìm kiếm, giỏ hàng, mã giảm giá.

# Ma trận truy vết yêu cầu

| Yêu cầu khách hàng | Yêu cầu chức năng | Use case | Test tự động |
|---|---|---|---|
| US01, US02 | FR02 – FR04 | UC-01 | TimKiemSanPhamTest (3) |
| US06 | FR09 | UC-03 | DangKyTest (2), SoDienThoaiTest (6) |
| US07 | FR12, FR14 | UC-05 | DatHangTest (3 test đầu) |
| US09 | FR17 | UC-06 | DatHangTest (2 test huỷ) |
| US10 | FR18 | UC-07 | Kiểm thử thủ công TC-ORD-08 |
| US11 | FR19 | UC-08 | DanhGiaTest (3) |
| AS04, AS05 | FR37, FR38 | UC-09 | QuanTriDonHangTest (5) |
| AS07 | FR40 | | QuanTriDonHangTest (khoá tài khoản) |
| AS09, AS10 | FR31 | UC-11 | ThongKeTest (2) |

# Phụ lục: Danh sách câu hỏi làm rõ yêu cầu

Danh sách câu hỏi gửi khách hàng (giảng viên hướng dẫn) để làm rõ yêu cầu. Cột "Trả lời / Quyết định" ghi kết quả đã chốt và đã thể hiện trong sản phẩm. Các câu có trạng thái **Mở** cần hỏi thêm.

## Câu hỏi về sản phẩm và danh mục

| STT | Câu hỏi | Trả lời / Quyết định | Trạng thái |
|---|---|---|---|
| Q01 | Sản phẩm đồ ăn vặt cần những thuộc tính gì ngoài mã, tên, số lượng, giá, mô tả, ảnh? | Thêm thành phần, chất gây dị ứng, xuất xứ, cách bảo quản, hạn dùng; mỗi món chia nhiều phân loại theo vị, độ cay, khối lượng, đóng gói | Đã chốt |
| Q02 | Một món có nhiều khối lượng/vị với giá khác nhau thì quản lý thế nào? | Tách bảng `product_variants`, mỗi phân loại có SKU, giá, tồn kho riêng | Đã chốt |
| Q03 | Danh mục có cần nhiều cấp không? | Có danh mục cha – con (một bảng tự tham chiếu); lọc danh mục cha thì gồm cả danh mục con | Đã chốt |
| Q04 | Độ cay chia mấy mức? | 5 mức: không cay, ít cay, cay vừa, cay, rất cay | Đã chốt |
| Q05 | Xoá sản phẩm đã có trong đơn thì sao? | Không xoá; dùng ẩn/hiện. Dòng đơn giữ bản chụp tên, giá | Đã chốt |
| Q06 | Mỗi sản phẩm tối đa bao nhiêu ảnh, định dạng nào? | Tối đa 8 ảnh, jpg/jpeg/png/webp, mỗi ảnh ≤ 3 MB | Đã chốt |
| Q07 | Có cần lưu số công bố an toàn thực phẩm, lượng calo không? | Đề xuất trong bản vá v2 (`food_safety_cert`, `calories_per_100g`) | Mở |

## Câu hỏi về tìm kiếm và hiển thị

| STT | Câu hỏi | Trả lời / Quyết định | Trạng thái |
|---|---|---|---|
| Q08 | Tìm kiếm theo những tiêu chí nào? | Từ khoá, danh mục, vị, độ cay, kiểu đóng gói, khoảng giá, số sao, còn hàng | Đã chốt |
| Q09 | Lọc ở trình duyệt hay ở CSDL? | Bắt buộc lọc trong câu truy vấn SQL | Đã chốt |
| Q10 | Mỗi trang bao nhiêu sản phẩm? | Mặc định 12, cho chọn 24 hoặc 36 | Đã chốt |
| Q11 | "Bán chạy trong tháng" tính theo tiêu chí gì? Nếu tháng mới chưa có đơn? | Tổng số lượng bán trong tháng, không tính đơn huỷ; tháng chưa có đơn thì lấy tháng gần nhất có đơn và ghi rõ | Đã chốt |
| Q12 | "Được đánh giá cao" tính thế nào? | Điểm trung bình các đánh giá đã duyệt, cùng điểm thì nhiều đánh giá hơn xếp trước | Đã chốt |

## Câu hỏi về đặt hàng và thanh toán

| STT | Câu hỏi | Trả lời / Quyết định | Trạng thái |
|---|---|---|---|
| Q13 | Khách chưa đăng ký có đặt hàng được không? | Thêm vào giỏ được; phải đăng nhập mới thanh toán. Giỏ được giữ lại khi đăng nhập | Đã chốt |
| Q14 | Hỗ trợ phương thức thanh toán nào? | COD và chuyển khoản (hiển thị số tài khoản, nội dung là mã đơn). Chưa tích hợp ví điện tử | Đã chốt |
| Q15 | Phí giao hàng tính thế nào? | Cố định 25.000đ, miễn phí từ 300.000đ tiền hàng | Đã chốt |
| Q16 | Trừ kho lúc nào: lúc đặt hay lúc xác nhận? | Lúc đặt hàng (giữ hàng cho khách); huỷ thì trả lại | Đã chốt |
| Q17 | Khách có được tự huỷ đơn không? | Chỉ khi đơn còn Chờ xác nhận | Đã chốt |
| Q18 | Ai xác nhận đơn đã giao? | Khách bấm "Đã nhận hàng" hoặc admin bấm "Khách đã nhận hàng" | Đã chốt |
| Q19 | Có cần hoàn tiền tự động khi huỷ đơn đã chuyển khoản không? | Không tự động; admin đổi trạng thái thanh toán sang "Đã hoàn tiền" sau khi hoàn thủ công | Đã chốt |
| Q20 | Một đơn dùng được mấy mã giảm giá? | Tối đa một mã | Đã chốt |
| Q21 | Có giới hạn mỗi khách chỉ dùng một mã một lần không? | Hiện giới hạn tổng lượt; giới hạn theo từng khách (`per_user_limit`) đề xuất trong bản vá v2 | Mở |
| Q22 | Mã giảm giá áp dụng cho toàn đơn hay từng sản phẩm/danh mục? | Hiện áp dụng toàn đơn; phạm vi theo sản phẩm/danh mục đề xuất trong bản vá v2 | Mở |

## Câu hỏi về đánh giá

| STT | Câu hỏi | Trả lời / Quyết định | Trạng thái |
|---|---|---|---|
| Q23 | Ai được đánh giá? | Chỉ người đã mua và đơn đã giao | Đã chốt |
| Q24 | Đánh giá có cần duyệt không? | Có, admin duyệt trước khi hiển thị | Đã chốt |
| Q25 | Khách có sửa/xoá đánh giá được không? | Chưa hỗ trợ ở phiên bản này | Mở |

## Câu hỏi về quản trị và thống kê

| STT | Câu hỏi | Trả lời / Quyết định | Trạng thái |
|---|---|---|---|
| Q26 | Có mấy vai trò người dùng? | Hai: khách hàng và quản trị viên | Đã chốt |
| Q27 | Khoá tài khoản thì người đó đang đăng nhập có bị đăng xuất không? | Có, ngay ở lần truy cập kế tiếp | Đã chốt |
| Q28 | Doanh thu tính theo đơn đặt hay tiền đã thu? | Tiền đã thu (đơn đã thanh toán, không huỷ) | Đã chốt |
| Q29 | "Tồn kho thấp" là bao nhiêu? | Mỗi phân loại có ngưỡng riêng (mặc định 10); tồn ≤ ngưỡng thì cảnh báo | Đã chốt |
| Q30 | Có cần sổ kho ghi lịch sử nhập/xuất không? | Đề xuất bảng `stock_movements` trong bản vá v2 | Mở |
| Q31 | Có cần lưu lịch sử thay đổi trạng thái đơn (ai đổi, lúc nào)? | Đề xuất bảng `order_status_histories` trong bản vá v2 | Mở |
| Q32 | Có cần xuất báo cáo ra Excel/PDF không? | Chưa có trong phạm vi | Mở |

## Câu hỏi về kỹ thuật và báo cáo

| STT | Câu hỏi | Trả lời / Quyết định | Trạng thái |
|---|---|---|---|
| Q33 | Dùng MySQL hay SQL Server? | MySQL 8 trên Laragon | Đã chốt |
| Q34 | Có bắt buộc dùng Bootstrap và jQuery không? | Có, theo đề tài | Đã chốt |
| Q35 | Báo cáo cần những gì? | ERD và Database, công cụ sử dụng, demo tính năng cơ bản và kiểm thử code | Đã chốt |
| Q36 | Có cần đưa website lên hosting thật không? | Không bắt buộc; demo trên máy cá nhân | Mở |
