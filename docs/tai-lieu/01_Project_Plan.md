---
title: "TÀI LIỆU KẾ HOẠCH DỰ ÁN (PROJECT PLAN)"
subtitle: "Đề tài: Xây dựng website thương mại điện tử bán đồ ăn vặt – SnackZone"
author: "Sinh viên thực hiện: [Họ tên – MSSV] · Giảng viên hướng dẫn: [Họ tên GVHD]"
date: "Phiên bản 1.0 – Tháng 12/2026"
lang: vi
toc-title: "MỤC LỤC"
---

# Thông tin tài liệu

| Mục | Nội dung |
|---|---|
| Tên dự án | Website bán đồ ăn vặt SnackZone |
| Mã dự án | DACN-SNACK |
| Loại tài liệu | Kế hoạch dự án (Project Plan) |
| Phiên bản | 1.0 |
| Người lập | [Họ tên sinh viên] |
| Người duyệt | [Họ tên giảng viên hướng dẫn] |
| Kho mã nguồn | github.com/zabaoit/SnackZone (nhánh `main`, `feature/backend`, `ui-redesign`) |

**Lịch sử thay đổi**

| Phiên bản | Ngày | Nội dung thay đổi | Người thực hiện |
|---|---|---|---|
| 0.1 | 05/10/2026 | Khởi tạo kế hoạch theo đề cương môn học | [Sinh viên] |
| 0.5 | 29/10/2026 | Cập nhật sau khi chốt CSDL 13 bảng | [Sinh viên] |
| 1.0 | 10/12/2026 | Cập nhật theo hiện trạng sản phẩm (27 test tự động, luồng xác nhận đơn, nút "Đã nhận hàng") | [Sinh viên] |

# Giới thiệu dự án

## Bối cảnh

Đồ ăn vặt đóng gói (khô gà, khô bò, bánh tráng trộn, các loại hạt, trái cây sấy, bánh kẹo) là nhóm hàng bán rất chạy qua mạng, nhưng nhiều cửa hàng nhỏ vẫn nhận đơn thủ công qua tin nhắn mạng xã hội. Cách làm này gây ra các vấn đề: khách khó tìm đúng món theo vị, độ cay, khối lượng; cửa hàng dễ bán vượt tồn kho; không có số liệu để biết món nào bán chạy, món nào tồn lâu; không có cơ chế đánh giá đáng tin cậy.

Dự án xây dựng một website thương mại điện tử cho một cửa hàng đồ ăn vặt, trong khuôn khổ đồ án môn học "Xây dựng website thương mại điện tử".

## Mục đích tài liệu

Tài liệu mô tả phạm vi, mục tiêu, cách tổ chức, phương pháp, lịch trình, nguồn lực, rủi ro và tiêu chí nghiệm thu của dự án. Đây là căn cứ để theo dõi tiến độ và đối chiếu kết quả khi báo cáo.

## Tài liệu liên quan

| STT | Tài liệu | Ghi chú |
|---|---|---|
| 1 | Đề tài "Xây dựng web bán đồ ăn vặt" và các file yêu cầu trong `01_Tai_lieu_goc` | Yêu cầu gốc của giảng viên |
| 2 | 02 – Phác thảo yêu cầu khách hàng | Bộ tài liệu này |
| 3 | 03 – Đặc tả yêu cầu phần mềm (SRS) và danh sách câu hỏi | Bộ tài liệu này |
| 4 | 04 – Các sơ đồ UML | Bộ tài liệu này |
| 5 | 05 – Thiết kế dữ liệu, xử lý, giao diện | Bộ tài liệu này |
| 6 | 06 – Tài liệu kiểm thử | Bộ tài liệu này |
| 7 | 07 – Hướng dẫn sử dụng phần mềm | Bộ tài liệu này |

# Mục tiêu dự án

## Mục tiêu tổng quát

Xây dựng website bán đồ ăn vặt hoàn chỉnh gồm hai phân hệ: **cửa hàng** cho khách hàng và **trang quản trị** cho chủ cửa hàng, chạy được trên máy tính và điện thoại, dữ liệu lưu trong MySQL.

## Mục tiêu cụ thể (đo lường được)

| Mã | Mục tiêu | Chỉ số hoàn thành |
|---|---|---|
| MT1 | Khách tìm được món theo nhiều tiêu chí | Lọc theo từ khoá, danh mục, vị, độ cay, kiểu đóng gói, khoảng giá, số sao, còn hàng; lọc chạy trong SQL; có phân trang 12/24/36 món |
| MT2 | Khách đặt hàng trực tuyến | Giỏ hàng, mã giảm giá, COD hoặc chuyển khoản; đơn tạo xong trừ kho ngay, không bán vượt tồn |
| MT3 | Khách theo dõi đơn và đánh giá | Xem trạng thái, tự huỷ khi chờ xác nhận, bấm "Đã nhận hàng", chỉ đánh giá món trong đơn đã giao |
| MT4 | Chủ cửa hàng quản lý toàn bộ dữ liệu | Quản lý danh mục, sản phẩm và phân loại, đơn hàng, khuyến mãi, thành viên, đánh giá |
| MT5 | Có số liệu kinh doanh | Doanh thu theo tháng/năm, bán chạy, đánh giá cao, chưa bán được, tồn kho thấp |
| MT6 | Chất lượng có kiểm chứng | Bộ test tự động chạy đạt 100% (hiện có 27 feature test) |
| MT7 | Đủ hồ sơ để báo cáo | 7 tài liệu: Project Plan, phác thảo yêu cầu, SRS, UML, thiết kế, kiểm thử, HDSD |

# Phạm vi dự án

## Trong phạm vi

**Phân hệ khách hàng**

- Trang chủ: món mới lên kệ, bán chạy trong tháng, được đánh giá cao.
- Danh sách sản phẩm: tìm kiếm nhiều tiêu chí, sắp xếp, phân trang, tải kết quả bằng AJAX.
- Chi tiết sản phẩm: chọn phân loại (vị, độ cay, khối lượng, đóng gói), thành phần, dị ứng, xuất xứ, bảo quản, hạn dùng, đánh giá.
- Giỏ hàng cho cả khách vãng lai (session) và thành viên (CSDL), gộp giỏ khi đăng nhập.
- Đăng ký, đăng nhập, đăng xuất.
- Thanh toán: địa chỉ giao, mã giảm giá, phí giao hàng, COD hoặc chuyển khoản.
- Đơn hàng của tôi: theo dõi, huỷ đơn chờ xác nhận, xác nhận đã nhận hàng.
- Đánh giá món đã mua.
- Trang hỗ trợ khách hàng, giao diện sáng/tối.

**Phân hệ quản trị**

- Thống kê doanh thu, bán chạy, đánh giá cao, chưa bán được, tồn kho thấp.
- Quản lý danh mục (có danh mục con), sản phẩm, phân loại, ảnh.
- Quản lý đơn hàng theo đúng luồng trạng thái, huỷ đơn trả kho, ghi nhận thanh toán.
- Quản lý khuyến mãi, thành viên (phân quyền, khoá/mở), duyệt đánh giá.

## Ngoài phạm vi

- Cổng thanh toán trực tuyến (VNPay, MoMo): chuyển khoản được đối chiếu thủ công.
- Kết nối API đơn vị vận chuyển, tính phí ship theo khoảng cách.
- Gửi email/SMS xác nhận đơn, quên mật khẩu qua email.
- Ứng dụng di động riêng (website đã dùng tốt trên điện thoại).
- Đa cửa hàng, đa ngôn ngữ.

Các mục ngoài phạm vi được ghi lại làm hướng phát triển.

# Sản phẩm bàn giao

| STT | Sản phẩm | Định dạng | Mốc |
|---|---|---|---|
| 1 | Kế hoạch dự án | .docx, .md | M1 |
| 2 | Phác thảo yêu cầu khách hàng | .docx, .md | M1 |
| 3 | SRS và danh sách câu hỏi | .docx, .md | M2 |
| 4 | Sơ đồ ERD và cơ sở dữ liệu `snackshop_db` (file `snack.sql`) | .sql, .png | M2 |
| 5 | Sơ đồ UML (Use case, Sequence, Activity, Class, Object, State) | .png + mã nguồn PlantUML | M2 |
| 6 | Tài liệu thiết kế dữ liệu, xử lý, giao diện | .docx, .md | M3 |
| 7 | Mã nguồn website (Laravel) | Git repository | M4, M5 |
| 8 | Tài liệu kiểm thử và bộ test tự động | .docx, .md, PHPUnit | M5 |
| 9 | Hướng dẫn sử dụng | .docx, .md | M6 |
| 10 | Báo cáo và demo | .docx, slide | M6 |

# Tổ chức dự án

## Vai trò và trách nhiệm

> Điền tên thành viên nhóm vào cột "Người phụ trách". Nếu làm một mình, một người đảm nhận tất cả vai trò.

| Vai trò | Trách nhiệm | Người phụ trách |
|---|---|---|
| Giảng viên hướng dẫn (đóng vai khách hàng) | Đưa yêu cầu, trả lời câu hỏi, duyệt sản phẩm từng mốc | [GVHD] |
| Quản lý dự án | Lập kế hoạch, theo dõi tiến độ, quản lý rủi ro, tổng hợp báo cáo | [Thành viên 1] |
| Phân tích nghiệp vụ | Thu thập yêu cầu, viết SRS, vẽ sơ đồ Use case, Activity | [Thành viên 1] |
| Thiết kế | Thiết kế CSDL, ERD, sơ đồ lớp, giao diện | [Thành viên 2] |
| Lập trình backend | Laravel: controller, model, service, truy vấn | [Thành viên 2] |
| Lập trình frontend | Blade, Bootstrap, jQuery, CSS | [Thành viên 3] |
| Kiểm thử | Viết test case, feature test, kiểm thử thủ công | [Thành viên 3] |

## Ma trận RACI

R = thực hiện, A = chịu trách nhiệm cuối, C = tham vấn, I = được thông báo.

| Công việc | GVHD | Quản lý DA | Phân tích | Thiết kế | Lập trình | Kiểm thử |
|---|---|---|---|---|---|---|
| Thu thập yêu cầu | C | A | R | I | I | I |
| Viết SRS | C | A | R | C | C | C |
| Thiết kế CSDL | I | A | C | R | C | I |
| Lập trình | I | A | C | C | R | I |
| Kiểm thử | I | A | C | I | C | R |
| Nghiệm thu | A | R | C | C | C | C |

# Phương pháp thực hiện

Dự án dùng mô hình **lặp và tăng dần (Iterative – Incremental)**, chia thành 3 nhiệm vụ theo đề cương. Mỗi vòng lặp gồm: phân tích → thiết kế → lập trình → kiểm thử → demo cho giảng viên.

| Vòng lặp | Nội dung theo đề cương | Kết quả |
|---|---|---|
| Nhiệm vụ 1 | Vẽ sơ đồ ERD, thiết kế CSDL (MySQL) | CSDL `snackshop_db` 13 bảng, 17 khoá ngoại, ràng buộc CHECK, dữ liệu mẫu |
| Nhiệm vụ 2 | User: trang chủ tìm kiếm, hiển thị, phân trang. Admin: quản lý danh mục và các bảng liên quan | Trang chủ, danh sách, chi tiết; quản lý danh mục, sản phẩm, phân loại, ảnh |
| Nhiệm vụ 3 | User: đặt hàng, đánh giá sản phẩm đã đặt. Admin: quản lý đơn hàng, thống kê | Giỏ hàng, thanh toán, đơn hàng của tôi, đánh giá; quản lý đơn, khuyến mãi, thành viên, thống kê |

Quản lý mã nguồn bằng Git: nhánh `main` là bản ổn định, `feature/backend` cho phần nghiệp vụ, `ui-redesign` cho phần giao diện mới. Mỗi tính năng có test đi kèm trước khi gộp.

# Cấu trúc phân rã công việc (WBS)

| Mã | Công việc | Ước lượng (giờ) |
|---|---|---|
| **1** | **Khởi động và lập kế hoạch** | **12** |
| 1.1 | Đọc đề tài, xác định phạm vi | 4 |
| 1.2 | Lập kế hoạch dự án | 6 |
| 1.3 | Chuẩn bị môi trường (Laragon, PHP 8.3, MySQL 8, Composer, Git) | 2 |
| **2** | **Phân tích yêu cầu** | **24** |
| 2.1 | Phác thảo yêu cầu khách hàng | 6 |
| 2.2 | Lập danh sách câu hỏi, làm rõ với GVHD | 4 |
| 2.3 | Viết SRS | 10 |
| 2.4 | Vẽ Use case, Activity | 4 |
| **3** | **Thiết kế** | **36** |
| 3.1 | ERD, mô hình quan hệ, từ điển dữ liệu | 10 |
| 3.2 | Tạo CSDL, ràng buộc, dữ liệu mẫu (`snack.sql`) | 8 |
| 3.3 | Sơ đồ lớp, đối tượng, tuần tự, trạng thái | 8 |
| 3.4 | Thiết kế xử lý (luồng đặt hàng, trạng thái đơn, thống kê) | 4 |
| 3.5 | Thiết kế giao diện (DESIGN.md, sitemap, bố cục) | 6 |
| **4** | **Lập trình – Nhiệm vụ 2** | **50** |
| 4.1 | Khung Laravel, layout cửa hàng và quản trị | 8 |
| 4.2 | Trang chủ, danh sách, tìm kiếm, lọc SQL, phân trang (CatalogService) | 16 |
| 4.3 | Chi tiết sản phẩm, chọn phân loại | 8 |
| 4.4 | Admin: danh mục, sản phẩm, phân loại, ảnh | 18 |
| **5** | **Lập trình – Nhiệm vụ 3** | **60** |
| 5.1 | Đăng ký, đăng nhập, phân quyền, khoá tài khoản | 8 |
| 5.2 | Giỏ hàng (CartService) | 8 |
| 5.3 | Thanh toán, mã giảm giá, khoá tồn kho | 12 |
| 5.4 | Đơn hàng của tôi, huỷ đơn, "Đã nhận hàng", đánh giá | 10 |
| 5.5 | Admin: đơn hàng, khuyến mãi, thành viên, duyệt đánh giá | 12 |
| 5.6 | Admin: thống kê | 10 |
| **6** | **Kiểm thử** | **24** |
| 6.1 | Viết test case | 6 |
| 6.2 | Feature test tự động (PHPUnit) | 12 |
| 6.3 | Kiểm thử thủ công, sửa lỗi | 6 |
| **7** | **Hoàn thiện và báo cáo** | **24** |
| 7.1 | Tài liệu HDSD | 6 |
| 7.2 | Hoàn thiện bộ tài liệu, báo cáo | 12 |
| 7.3 | Chuẩn bị slide và demo | 6 |
| | **Tổng** | **230** |

# Lịch trình và mốc

> Ngày dưới đây là kế hoạch đề xuất bám theo tiến độ thực tế của dự án. Hãy chỉnh lại theo lịch học của lớp.

| Tuần | Thời gian | Công việc chính (mã WBS) | Mốc |
|---|---|---|---|
| 1 | 05/10 – 11/10/2026 | 1.1 – 1.3, 2.1 | |
| 2 | 12/10 – 18/10/2026 | 2.2 – 2.4 | **M1**: duyệt kế hoạch và phác thảo yêu cầu |
| 3 | 19/10 – 25/10/2026 | 3.1, 3.2 | |
| 4 | 26/10 – 01/11/2026 | 3.3 – 3.5 | **M2**: nộp ERD, CSDL, SRS, UML (Nhiệm vụ 1) |
| 5 | 02/11 – 08/11/2026 | 4.1, 4.2 | |
| 6 | 09/11 – 15/11/2026 | 4.3, 4.4 | **M3**: demo Nhiệm vụ 2 |
| 7 | 16/11 – 22/11/2026 | 5.1 – 5.3 | |
| 8 | 23/11 – 29/11/2026 | 5.4 – 5.6 | **M4**: demo Nhiệm vụ 3 |
| 9 | 30/11 – 06/12/2026 | 6.1 – 6.3 | **M5**: bộ test đạt 100% |
| 10 | 07/12 – 13/12/2026 | 7.1, 7.2 | |
| 11 | 14/12 – 20/12/2026 | 7.3 | **M6**: nộp báo cáo, demo cuối kỳ |

**Sơ đồ Gantt (dạng bảng)**

| Công việc | T1 | T2 | T3 | T4 | T5 | T6 | T7 | T8 | T9 | T10 | T11 |
|---|---|---|---|---|---|---|---|---|---|---|---|
| Khởi động | ■ | | | | | | | | | | |
| Phân tích yêu cầu | ■ | ■ | | | | | | | | | |
| Thiết kế | | | ■ | ■ | | | | | | | |
| Lập trình NV2 | | | | | ■ | ■ | | | | | |
| Lập trình NV3 | | | | | | | ■ | ■ | | | |
| Kiểm thử | | | | | | ■ | | ■ | ■ | | |
| Tài liệu, báo cáo | | ■ | | ■ | | | | | | ■ | ■ |

# Nguồn lực và công cụ

| Nhóm | Công cụ | Mục đích |
|---|---|---|
| Ngôn ngữ, framework | PHP 8.3, Laravel 13 (MVC, Eloquent ORM, Blade) | Backend |
| Giao diện | HTML, CSS, Bootstrap 5.3, Bootstrap Icons, jQuery 3.7 | Frontend, AJAX |
| Cơ sở dữ liệu | MySQL 8 (InnoDB, utf8mb4) | Lưu trữ |
| Môi trường | Laragon (Windows), HeidiSQL | Chạy web và quản trị CSDL |
| Quản lý thư viện | Composer 2 | Cài Laravel và thư viện PHP |
| Kiểm thử | PHPUnit 12 (feature test trên CSDL `snackshop_test`) | Kiểm thử tự động |
| Quản lý mã nguồn | Git, GitHub | Lưu phiên bản, làm việc nhóm |
| Thiết kế | PlantUML, Draw.io, Mermaid | Sơ đồ UML, ERD |
| Soạn thảo | Microsoft Word, Markdown | Tài liệu |
| Biên tập mã | Visual Studio Code | Lập trình |

**Phần cứng:** máy tính cá nhân chạy Windows 10/11, RAM từ 8 GB.

# Quản lý rủi ro

| Mã | Rủi ro | Khả năng | Ảnh hưởng | Biện pháp phòng ngừa / xử lý |
|---|---|---|---|---|
| R1 | Yêu cầu chưa rõ hoặc thay đổi giữa chừng | Trung bình | Cao | Lập danh sách câu hỏi sớm, chốt yêu cầu ở mốc M1; ghi lại thay đổi trong lịch sử phiên bản |
| R2 | Trễ tiến độ do trùng lịch thi các môn khác | Cao | Trung bình | Ưu tiên chức năng "phải có" trước; dự phòng 1 tuần (tuần 11) |
| R3 | Mất mã nguồn hoặc file thiết kế | Trung bình | Cao | Đẩy code lên GitHub thường xuyên; lưu tài liệu trong thư mục dự án và đám mây |
| R4 | Xung đột cổng MySQL (WAMP và Laragon cùng chạy) | Cao | Thấp | Chạy MySQL Laragon ở cổng 3307, ghi rõ trong `.env` và `phpunit.xml` |
| R5 | Lỗi bán vượt tồn kho khi hai khách đặt cùng lúc | Thấp | Cao | Đặt hàng trong transaction, khoá dòng tồn kho bằng `lockForUpdate` |
| R6 | Lỗi bảng mã tiếng Việt, collation | Trung bình | Trung bình | Dùng thống nhất `utf8mb4_unicode_ci` cho CSDL, bảng và kết nối |
| R7 | Thành viên nhóm thiếu kỹ năng Laravel | Trung bình | Trung bình | Chia việc theo năng lực, code mẫu trong repo, review chéo |
| R8 | Dữ liệu test làm hỏng dữ liệu demo | Thấp | Trung bình | Test chạy trên CSDL riêng `snackshop_test`, mỗi test tự rollback |

# Quản lý chất lượng

- **Chuẩn mã nguồn:** theo cấu trúc chuẩn Laravel; nghiệp vụ dùng chung đặt trong `app/Services`; tên route, URL tiếng Việt không dấu (`/san-pham`, `/gio-hang`, `/thanh-toan`).
- **Kiểm tra dữ liệu hai lớp:** validate ở controller và ràng buộc CHECK/khoá ngoại ở CSDL.
- **Kiểm thử:** mỗi chức năng nghiệp vụ chính có ít nhất một feature test; chạy toàn bộ `php artisan test` trước mỗi mốc demo.
- **Duyệt sản phẩm:** demo cho GVHD ở các mốc M2 – M6, ghi nhận góp ý và đưa vào vòng lặp sau.
- **Giao diện:** theo hệ thống thiết kế trong `DESIGN.md` (màu, chữ, khoảng cách, độ tương phản đạt WCAG AA).

# Quản lý giao tiếp

| Hình thức | Tần suất | Thành phần | Nội dung |
|---|---|---|---|
| Họp nhóm | Hằng tuần | Cả nhóm | Báo cáo tiến độ, phân việc tuần sau |
| Gặp GVHD | Theo mốc M1 – M6 | Nhóm và GVHD | Demo, nhận góp ý, chốt yêu cầu |
| Nhóm chat | Hằng ngày | Cả nhóm | Trao đổi nhanh, báo lỗi |
| GitHub | Liên tục | Cả nhóm | Commit, theo dõi thay đổi mã nguồn |

# Tiêu chí nghiệm thu

1. Website chạy được trên Laragon theo hướng dẫn cài đặt, đăng nhập được bằng tài khoản demo.
2. Đủ các chức năng "phải có" trong SRS ở cả hai phân hệ.
3. Tìm kiếm và lọc chạy trong câu truy vấn SQL, có phân trang.
4. Đặt hàng trừ kho đúng, huỷ đơn trả kho đúng, không bán vượt tồn kho.
5. Chỉ đánh giá được món trong đơn đã giao của chính mình.
6. Thống kê doanh thu chỉ tính đơn đã thu tiền.
7. Toàn bộ test tự động chạy đạt.
8. Nộp đủ 7 tài liệu và file CSDL.

# Phụ lục: Hiện trạng tại thời điểm cập nhật (10/12/2026)

- CSDL `snackshop_db`: 13 bảng nghiệp vụ, 17 khoá ngoại, dữ liệu mẫu 3 tài khoản, 4 danh mục, 8 sản phẩm, 10 phân loại, 4 đơn hàng (có thể thêm 21 món mẫu bằng `DemoCatalogSeeder`). Bản vá `snack_v2_patch.sql` đề xuất mở rộng lên 18 bảng nghiệp vụ (sổ kho, lịch sử trạng thái đơn, lượt dùng mã) làm hướng phát triển.
- Mã nguồn: 14 controller (7 phía khách, 7 quản trị), 13 model, 2 service, 2 middleware.
- Kiểm thử: 27 feature test trong 7 file.
- Tính năng mới nhất: luồng xác nhận đơn một nút bấm cho mỗi bước ở trang quản trị; nút "Đã nhận hàng" cho khách khi đơn đang giao.
