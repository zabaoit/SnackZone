---
title: "PHÁC THẢO YÊU CẦU KHÁCH HÀNG"
subtitle: "Đề tài: Xây dựng website thương mại điện tử bán đồ ăn vặt – SnackZone"
author: "Sinh viên thực hiện: [Họ tên – MSSV] · Giảng viên hướng dẫn: [Họ tên GVHD]"
date: "Phiên bản 1.0 – Tháng 12/2026"
lang: vi
toc-title: "MỤC LỤC"
---

# Mục đích tài liệu

Tài liệu ghi lại các yêu cầu ban đầu của khách hàng (giảng viên hướng dẫn đóng vai chủ cửa hàng) bằng ngôn ngữ nghiệp vụ, trước khi đặc tả chi tiết trong SRS. Nội dung được tổng hợp từ:

- Đề tài "Xây dựng web bán đồ ăn vặt" và file "Xây dựng website thương mại điện tử.docx".
- Các file yêu cầu trong `01_Tai_lieu_goc`: công cụ và yêu cầu, yêu cầu báo cáo 1, 2, 3.
- Các buổi trao đổi khi chốt CSDL và demo từng nhiệm vụ.

# Bối cảnh khách hàng

## Khách hàng là ai

Một cửa hàng nhỏ bán **đồ ăn vặt đóng gói** tại TP. Hồ Chí Minh: khô gà, khô bò, bánh tráng trộn, các loại hạt, trái cây sấy, bánh kẹo. Cửa hàng có một chủ kiêm quản lý và một đến hai nhân viên đóng gói. Hiện nhận đơn qua Facebook và Zalo, ghi đơn bằng sổ tay hoặc Excel.

## Vấn đề hiện tại

| STT | Vấn đề | Hệ quả |
|---|---|---|
| 1 | Khách hỏi đi hỏi lại "món này cay không, gói bao nhiêu gram, còn hàng không" | Mất thời gian trả lời tin nhắn, chậm chốt đơn |
| 2 | Một món có nhiều vị, độ cay, khối lượng, mỗi loại một giá | Ghi nhầm giá, nhầm loại khi đóng gói |
| 3 | Không biết chính xác tồn kho | Nhận đơn rồi mới phát hiện hết hàng, phải xin lỗi khách |
| 4 | Không có số liệu bán hàng | Không biết món nào bán chạy để nhập thêm, món nào tồn lâu để giảm giá |
| 5 | Đánh giá trên mạng xã hội không kiểm chứng được | Khách mới khó tin |
| 6 | Mã giảm giá phát tay, không kiểm soát lượt dùng | Dễ bị dùng quá số lượng |

## Mong muốn

Có một website riêng để khách tự xem, tự chọn đúng loại, tự đặt hàng; cửa hàng quản lý sản phẩm, đơn hàng, khuyến mãi và xem thống kê ở một chỗ.

# Các bên liên quan

| Bên liên quan | Vai trò | Quan tâm chính |
|---|---|---|
| Chủ cửa hàng (quản trị viên) | Người dùng trang quản trị, người ra quyết định | Quản lý đơn nhanh, không bán vượt kho, số liệu doanh thu |
| Khách hàng thành viên | Người mua có tài khoản | Tìm món nhanh, đặt hàng dễ, theo dõi đơn, đánh giá |
| Khách vãng lai | Người xem chưa đăng ký | Xem món, giá, thêm vào giỏ mà không cần tài khoản |
| Nhân viên đóng gói | Dùng gián tiếp | Đơn ghi rõ tên món, phân loại, số lượng |
| Giảng viên hướng dẫn | Đánh giá đồ án | Đúng yêu cầu đề tài, có tài liệu và demo |

# Chân dung người dùng (persona)

**Persona 1 – Linh, 20 tuổi, sinh viên.** Hay mua đồ ăn vặt vào buổi tối khi học bài. Ăn cay giỏi, thích khô gà và bánh tráng trộn. Dùng điện thoại là chính. Muốn: lọc nhanh món cay, xem giá theo gói, trả tiền khi nhận hàng.

**Persona 2 – Anh Tuấn, 32 tuổi, nhân viên văn phòng.** Mua hạt điều, trái cây sấy cho cả phòng. Dị ứng đậu phộng. Muốn: xem rõ thành phần, chất gây dị ứng, hạn dùng; chuyển khoản; dùng mã giảm giá cho đơn lớn.

**Persona 3 – Chị Hoa, chủ cửa hàng.** Không rành công nghệ. Muốn: mỗi đơn chỉ cần bấm một nút để chuyển bước, biết ngay món nào sắp hết, cuối tháng xem doanh thu thật đã thu.

# Yêu cầu sơ bộ của khách hàng

## Yêu cầu phía khách hàng (User)

Viết theo dạng "Là … tôi muốn … để …". Mức ưu tiên theo MoSCoW: **M** = phải có, **S** = nên có, **C** = có thì tốt, **W** = chưa làm lần này.

| Mã | Câu chuyện người dùng | Ưu tiên | Nguồn |
|---|---|---|---|
| US01 | Là khách, tôi muốn tìm sản phẩm theo tên và theo nhiều tiêu chí (danh mục, vị, độ cay, khối lượng/đóng gói, giá, số sao, còn hàng) để nhanh chóng tìm đúng món | M | Đề tài, Nhiệm vụ 2 |
| US02 | Là khách, tôi muốn danh sách sản phẩm có phân trang và sắp xếp để không phải cuộn quá dài | M | Nhiệm vụ 2 |
| US03 | Là khách, tôi muốn thấy món mới, món bán chạy trong tháng và món được đánh giá cao ở trang chủ để có gợi ý | M | Đề tài |
| US04 | Là khách, tôi muốn xem chi tiết món: thành phần, dị ứng, xuất xứ, bảo quản, hạn dùng và từng phân loại với giá riêng | M | Đề tài (đặc tả thuộc tính đồ ăn vặt) |
| US05 | Là khách vãng lai, tôi muốn thêm món vào giỏ mà chưa cần đăng ký, và giỏ được giữ lại khi tôi đăng nhập | S | Trao đổi |
| US06 | Là khách, tôi muốn đăng ký thành viên để đặt hàng và theo dõi đơn | M | Đề tài |
| US07 | Là thành viên, tôi muốn đặt hàng với địa chỉ giao, chọn COD hoặc chuyển khoản | M | Nhiệm vụ 3 |
| US08 | Là thành viên, tôi muốn nhập mã giảm giá khi thanh toán | S | Đề tài (khuyến mãi) |
| US09 | Là thành viên, tôi muốn xem trạng thái đơn và tự huỷ khi cửa hàng chưa xác nhận | M | Nhiệm vụ 3 |
| US10 | Là thành viên, tôi muốn bấm "Đã nhận hàng" khi nhận được hàng | S | Trao đổi khi demo |
| US11 | Là thành viên, tôi muốn đánh giá (sao và bình luận) món tôi đã mua | M | Nhiệm vụ 3 |
| US12 | Là khách, tôi muốn dùng web tốt trên điện thoại và có chế độ tối | C | Trao đổi |
| US13 | Là khách, tôi muốn thanh toán online qua ví điện tử | W | Ngoài phạm vi |

## Yêu cầu phía quản trị (Admin)

| Mã | Câu chuyện người dùng | Ưu tiên | Nguồn |
|---|---|---|---|
| AS01 | Là chủ cửa hàng, tôi muốn quản lý danh mục (có danh mục con) để dùng trong combo box khi nhập sản phẩm | M | Đề tài, Nhiệm vụ 2 |
| AS02 | Là chủ cửa hàng, tôi muốn quản lý sản phẩm với thuộc tính đặc thù đồ ăn vặt, không chỉ mã, tên, giá, số lượng, mô tả, ảnh | M | Đề tài |
| AS03 | Là chủ cửa hàng, tôi muốn mỗi sản phẩm có nhiều phân loại (vị, độ cay, khối lượng, đóng gói) với SKU, giá, tồn kho riêng | M | Đề tài |
| AS04 | Là chủ cửa hàng, tôi muốn xử lý đơn theo đúng thứ tự, mỗi bước một nút bấm | M | Nhiệm vụ 3, góp ý demo |
| AS05 | Là chủ cửa hàng, tôi muốn huỷ đơn thì hàng tự trả về kho | M | Trao đổi |
| AS06 | Là chủ cửa hàng, tôi muốn quản lý chương trình khuyến mãi (giảm %, giảm tiền, đơn tối thiểu, giới hạn lượt, thời hạn) | M | Đề tài |
| AS07 | Là chủ cửa hàng, tôi muốn quản lý thành viên: tìm, phân quyền, khoá/mở | M | Đề tài |
| AS08 | Là chủ cửa hàng, tôi muốn duyệt đánh giá trước khi hiển thị | S | Trao đổi |
| AS09 | Là chủ cửa hàng, tôi muốn thống kê bán chạy theo tháng/năm, đánh giá cao, chưa bán được, tồn kho thấp | M | Đề tài, Nhiệm vụ 3 |
| AS10 | Là chủ cửa hàng, tôi muốn xem doanh thu chỉ tính tiền đã thu thật | S | Góp ý demo |
| AS11 | Là chủ cửa hàng, tôi muốn có sổ kho ghi mọi lần nhập/xuất | C | Đề xuất (bản vá v2) |

## Yêu cầu về dữ liệu sản phẩm đồ ăn vặt

Khách hàng nhấn mạnh sản phẩm phải mô tả đúng đặc điểm thực tế của đồ ăn vặt. Các thuộc tính được thống nhất:

| Nhóm | Thuộc tính | Ví dụ |
|---|---|---|
| Thông tin chung của món | Tên, danh mục, mô tả ngắn, mô tả chi tiết | "Khô gà lá chanh", Khô và snack mặn |
| An toàn thực phẩm | Thành phần, chất gây dị ứng | "Thịt gà, lá chanh, gia vị"; "Có thể chứa đậu nành" |
| Nguồn gốc, bảo quản | Xuất xứ, cách bảo quản, hạn dùng (ngày) | Việt Nam; "Đậy kín sau khi mở"; 180 ngày |
| Phân loại bán | Vị, độ cay (5 mức), khối lượng tịnh (gram), kiểu đóng gói (túi, hộp, hũ, gói) | Lá chanh, ít cay, 100 g, túi |
| Bán hàng | SKU, giá, tồn kho, ngưỡng cảnh báo sắp hết | KG-100-IT, 39.000đ, 80, 10 |
| Hình ảnh | Nhiều ảnh, có thứ tự | Tối đa 8 ảnh mỗi món |

## Yêu cầu về công nghệ và báo cáo

- Frontend: HTML, CSS, Bootstrap, jQuery. Backend: PHP/Laravel.
- CSDL: MySQL hoặc SQL Server (đã chọn MySQL 8 trên Laragon).
- Lọc dữ liệu phải chạy trong câu truy vấn SQL, không tải toàn bộ dữ liệu về trình duyệt rồi lọc bằng JavaScript.
- Báo cáo gồm: sơ đồ ERD và Database, công cụ sử dụng, demo tính năng cơ bản và kiểm thử code.

# Ràng buộc và giả định

**Ràng buộc**

- Thời gian thực hiện khoảng 11 tuần trong một học kỳ.
- Chạy trên máy cá nhân Windows với Laragon, không có máy chủ thật.
- Không tích hợp dịch vụ trả phí (cổng thanh toán, SMS).

**Giả định**

- Mỗi đơn hàng giao trong TP. Hồ Chí Minh với phí cố định 25.000đ, miễn phí từ 300.000đ.
- Chuyển khoản được chủ cửa hàng tự đối chiếu với sao kê ngân hàng.
- Thông tin cửa hàng (hotline, số tài khoản) trong hệ thống là thông tin mẫu.

# Tiêu chí thành công theo góc nhìn khách hàng

1. Khách tìm được món cần trong không quá 3 thao tác lọc.
2. Đặt một đơn hoàn chỉnh trong dưới 2 phút.
3. Không có đơn nào bán vượt số hàng còn trong kho.
4. Chủ cửa hàng chuyển một đơn sang bước tiếp theo chỉ bằng một nút bấm.
5. Cuối tháng xem được doanh thu đã thu, top món bán chạy, danh sách món sắp hết.

# Các vấn đề cần làm rõ

Các câu hỏi gửi khách hàng và câu trả lời đã chốt được tổng hợp ở Phụ lục "Danh sách câu hỏi" trong tài liệu 03 – SRS.

# Xác nhận

| | Đại diện khách hàng | Đại diện nhóm thực hiện |
|---|---|---|
| Họ tên | [GVHD] | [Sinh viên] |
| Ngày | | |
| Chữ ký | | |
