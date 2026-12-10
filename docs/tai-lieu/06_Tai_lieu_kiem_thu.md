---
title: "TÀI LIỆU KIỂM THỬ"
subtitle: "Kế hoạch, ca kiểm thử và báo cáo kết quả – Website bán đồ ăn vặt SnackZone"
author: "Sinh viên thực hiện: [Họ tên – MSSV] · Giảng viên hướng dẫn: [Họ tên GVHD]"
date: "Phiên bản 1.0 – Tháng 12/2026"
lang: vi
toc-title: "MỤC LỤC"
---

# Giới thiệu

## Mục đích

Tài liệu mô tả kế hoạch kiểm thử, danh sách ca kiểm thử và kết quả thực hiện cho website SnackZone, nhằm chứng minh các yêu cầu trong SRS được đáp ứng (yêu cầu báo cáo "Demo tính năng cơ bản (test code)").

## Phạm vi

| Trong phạm vi | Ngoài phạm vi |
|---|---|
| Chức năng phía khách: tìm kiếm, giỏ hàng, đăng ký/đăng nhập, đặt hàng, mã giảm giá, đơn hàng, đánh giá | Kiểm thử hiệu năng tải lớn, kiểm thử bảo mật xâm nhập chuyên sâu |
| Chức năng quản trị: phân quyền, đơn hàng, danh mục, sản phẩm, khuyến mãi, thành viên, thống kê | Kiểm thử trên nhiều trình duyệt cũ |
| Quy tắc nghiệp vụ BR01 – BR15 | Cổng thanh toán, vận chuyển (không có trong hệ thống) |

# Kế hoạch kiểm thử

## Chiến lược

| Mức kiểm thử | Cách làm | Công cụ |
|---|---|---|
| Kiểm thử tự động (feature test) | Gửi request HTTP giả lập tới ứng dụng Laravel, kiểm tra response và dữ liệu trong CSDL | PHPUnit 12, `php artisan test` |
| Kiểm thử chức năng thủ công (hộp đen) | Thực hiện theo ca kiểm thử trên trình duyệt, so sánh kết quả với mong đợi | Trình duyệt Chrome; kịch bản tự động hoá bằng Puppeteer cho các ca lặp lại |
| Kiểm thử CSDL | Thử chèn dữ liệu vi phạm ràng buộc | HeidiSQL / MySQL CLI |
| Kiểm thử giao diện | Kiểm tra hiển thị trên máy tính, điện thoại, chế độ tối | Chrome DevTools |

Kỹ thuật thiết kế ca kiểm thử: **phân vùng tương đương** và **giá trị biên** (số điện thoại 9/10/11 chữ số, tồn kho đúng bằng/vượt số lượng, ngưỡng miễn phí giao hàng 300.000đ, đơn tối thiểu của mã giảm giá), **bảng quyết định** cho luồng trạng thái đơn, **kiểm thử theo use case** cho luồng đặt hàng.

## Môi trường kiểm thử

| Thành phần | Cấu hình |
|---|---|
| Hệ điều hành | Ubuntu 24.04 (máy kiểm thử); Windows 11 + Laragon (máy phát triển) |
| PHP | 8.3.6 |
| Laravel | 13 |
| CSDL | MySQL 8, cổng 3307; CSDL test riêng `snackshop_test`; CSDL demo `snackshop_db` |
| Trình duyệt | Google Chrome (headless khi chạy kịch bản) |
| Dữ liệu | `database/snack.sql` + `DemoCatalogSeeder` (21 món mẫu); tài khoản `admin@snack.local`, `an@snack.local`, `binh@snack.local`, mật khẩu `Snack@123` |
| Mã nguồn | Nhánh `ui-redesign`, commit `7dbfa8d` (09/12/2026) |

## Tiêu chí

- **Bắt đầu:** CSDL test đã tạo, ứng dụng chạy được, có dữ liệu mẫu.
- **Kết thúc:** 100% ca kiểm thử tự động đạt; mọi ca thủ công mức ưu tiên Cao đạt; không còn lỗi nghiêm trọng.
- **Tạm dừng:** ứng dụng không khởi động được hoặc CSDL lỗi cấu trúc.

## Cách chạy bộ test tự động

```bash
# Tạo CSDL test một lần
sed "s/snackshop_db/snackshop_test/g" database/snack.sql | mysql -uroot -P3307

# Chạy toàn bộ test
php artisan test

# Xem tên từng test
php vendor/bin/phpunit --testdox
```

Mỗi test chạy trong một transaction và tự rollback (trait `DatabaseTransactions`), nên CSDL test không đổi sau khi chạy.

# Kiểm thử tự động (feature test)

## Danh sách 27 test

| STT | File | Tên test | Yêu cầu | Kết quả |
|---|---|---|---|---|
| 1 | DangKyTest | Đăng ký tạo tài khoản khách hàng (mật khẩu được mã hoá) | FR09 | Đạt |
| 2 | DangKyTest | Không đăng ký được email đã tồn tại | FR09, BR10 | Đạt |
| 3 | DanhGiaTest | Đơn đã giao thì được đánh giá | FR19 | Đạt |
| 4 | DanhGiaTest | Đơn chưa giao thì không được đánh giá | FR19, BR08 | Đạt |
| 5 | DanhGiaTest | Không đánh giá được món trong đơn của người khác | FR19, BR08 | Đạt |
| 6 | DatHangTest | Chưa đăng nhập thì phải đăng nhập trước khi thanh toán | FR14 | Đạt |
| 7 | DatHangTest | Đặt hàng tạo đơn, trừ kho và xoá giỏ (tính phí ship 25.000đ) | FR14, BR03, BR04 | Đạt |
| 8 | DatHangTest | Không đặt được quá số lượng tồn kho | FR06, BR03 | Đạt |
| 9 | DatHangTest | Khách huỷ đơn chờ xác nhận thì hàng trả về kho | FR17, BR07 | Đạt |
| 10 | DatHangTest | Khách không tự huỷ được đơn đã xác nhận | FR17, BR06 | Đạt |
| 11 | QuanTriDonHangTest | Khách hàng không vào được trang quản trị | FR30 | Đạt |
| 12 | QuanTriDonHangTest | Admin xác nhận đơn chờ | FR37 | Đạt |
| 13 | QuanTriDonHangTest | Không được nhảy cóc từ chờ xác nhận sang đã giao | FR37, BR05 | Đạt |
| 14 | QuanTriDonHangTest | Giao thành công đơn COD thì tự ghi đã thanh toán | FR37, BR07 | Đạt |
| 15 | QuanTriDonHangTest | Admin huỷ đơn thì hàng trả về kho | FR37, BR07 | Đạt |
| 16 | QuanTriDonHangTest | Tài khoản bị khoá bị đăng xuất ngay | FR40, BR13 | Đạt |
| 17 | SoDienThoaiTest | Nhận số đúng 10 chữ số | BR10 | Đạt |
| 18 | SoDienThoaiTest | Số dạng +84 và có dấu cách được đổi về dạng 0 | BR10 | Đạt |
| 19 | SoDienThoaiTest | Từ chối số 9 chữ số | BR10 | Đạt |
| 20 | SoDienThoaiTest | Từ chối số 11 chữ số | BR10 | Đạt |
| 21 | SoDienThoaiTest | Từ chối đầu số không phải di động | BR10 | Đạt |
| 22 | SoDienThoaiTest | Thanh toán cũng kiểm tra số điện thoại | FR12, BR10 | Đạt |
| 23 | ThongKeTest | Doanh thu chỉ tính đơn đã thanh toán | FR31, BR09 | Đạt |
| 24 | ThongKeTest | Bán chạy và tồn kho thấp | FR31 | Đạt |
| 25 | TimKiemSanPhamTest | Tìm theo tên chỉ trả về món khớp | FR02 | Đạt |
| 26 | TimKiemSanPhamTest | Lọc độ cay và khoảng giá chạy trong SQL | FR03, BR01 | Đạt |
| 27 | TimKiemSanPhamTest | Danh sách có phân trang | FR04 | Đạt |

## Kết quả chạy

Chạy ngày 10/12/2026 trên môi trường ở mục 2.2:

```text
PHPUnit 12.5.45 by Sebastian Bergmann and contributors.
Runtime:       PHP 8.3.6
Configuration: phpunit.xml
Time: 00:00.555, Memory: 50.50 MB

OK (27 tests, 75 assertions)
```

**Kết luận:** 27/27 test đạt (100%), 75 phép kiểm tra (assertion).

## Ví dụ một test

```php
public function test_dat_hang_tao_don_tru_kho_va_xoa_gio(): void
{
    $user = $this->taoUser();
    $variant = $this->taoMon(['price' => 40000, 'stock_quantity' => 10]);

    $this->actingAs($user)->post('/gio-hang', ['variant_id' => $variant->id, 'quantity' => 3]);
    $res = $this->actingAs($user)->post('/thanh-toan', $this->diaChi);

    $order = Order::where('user_id', $user->id)->latest('id')->first();
    $res->assertRedirect(route('account.orders.show', $order));
    $this->assertSame('pending', $order->order_status);
    $this->assertEquals(120000 + 25000, $order->grand_total, 'Đơn dưới 300.000đ tính phí ship 25.000đ');
    $this->assertSame(7, $variant->fresh()->stock_quantity, 'Kho phải giảm đúng 3 gói');
}
```

# Kiểm thử chức năng thủ công

Các ca dưới đây bổ sung cho test tự động, tập trung vào chức năng mà test tự động chưa phủ. Cột "Kết quả thực tế" ghi lại kết quả chạy ngày 10/12/2026 trên CSDL demo vừa tạo lại (`DROP DATABASE` rồi chạy `snack.sql` và `DemoCatalogSeeder`).

## Tìm kiếm và sản phẩm

| Mã | Tiêu đề | Bước thực hiện | Dữ liệu | Kết quả mong đợi | Kết quả thực tế | Đánh giá |
|---|---|---|---|---|---|---|
| TC-SRCH-04 | Tìm từ khoá không có kết quả | Nhập từ khoá ở ô tìm kiếm, bấm Tìm | `xyzkhongco` | Tổng 0 món, hiện "Không có món nào khớp" và nút Xoá bộ lọc | Tổng 0, hiện "Không có món nào khớp" | Đạt |
| TC-SRCH-05 | Sắp xếp giá tăng dần | Mở Tất cả món, chọn "Giá thấp đến cao", 36 món/trang | | Món đầu có giá nhỏ nhất | Giá đầu 29.000đ ≤ giá cuối 155.000đ | Đạt |
| TC-PRD-01 | Sản phẩm bị ẩn không xem được | Admin bấm ẩn "Khô gà lá chanh"; khách mở trang chi tiết | `/san-pham/kho-ga-la-chanh` | Lỗi 404; bật lại thì xem được | HTTP 404; bật lại hiển thị bình thường | Đạt |

## Giỏ hàng

| Mã | Tiêu đề | Bước thực hiện | Dữ liệu | Kết quả mong đợi | Kết quả thực tế | Đánh giá |
|---|---|---|---|---|---|---|
| TC-CART-01 | Khách vãng lai thêm vào giỏ | Chưa đăng nhập, chọn phân loại, bấm Thêm vào giỏ | KG-100-IT × 2 | Thêm thành công, biểu tượng giỏ hiện 2 | count = 2 | Đạt |
| TC-CART-03 | Đổi số lượng vượt tồn kho | Ở trang giỏ, nhập số lượng 99 cho món còn 6 gói | DP-200 (tồn 6) | Số lượng tự giảm về 6, báo "Kho chỉ còn 6 sản phẩm." | quantity = 6, "Kho chỉ còn 6 sản phẩm." | Đạt |
| TC-CART-04 | Gộp giỏ khi đăng nhập | Thêm món khi chưa đăng nhập, rồi đăng nhập `binh@snack.local` | | Giỏ của tài khoản có các món vừa thêm | Giỏ có Khô gà lá chanh và Đậu phộng tỏi ớt | Đạt |

## Đăng ký, đăng nhập

| Mã | Tiêu đề | Bước thực hiện | Dữ liệu | Kết quả mong đợi | Kết quả thực tế | Đánh giá |
|---|---|---|---|---|---|---|
| TC-AUTH-03 | Mật khẩu yếu | Đăng ký với mật khẩu chỉ có chữ | `abcdefgh` | Không tạo tài khoản, báo mật khẩu phải có cả chữ và số | Ở lại trang đăng ký, không tạo tài khoản | Đạt |
| TC-AUTH-04 | Sai mật khẩu | Đăng nhập email đúng, mật khẩu sai | `an@snack.local` / `sai-mat-khau` | Báo "Email hoặc mật khẩu chưa đúng." | Hiện đúng thông báo | Đạt |

## Thanh toán và khuyến mãi

| Mã | Tiêu đề | Bước thực hiện | Dữ liệu | Kết quả mong đợi | Kết quả thực tế | Đánh giá |
|---|---|---|---|---|---|---|
| TC-CHK-04 | Mã hết hạn | Nhập mã ở trang thanh toán, bấm Áp dụng | `ANVAT10` (hết hạn 29/11/2026) | Báo "Mã này hiện không còn hiệu lực." | Đúng thông báo | Đạt |
| TC-ADM-10 | Tạo mã khuyến mãi | Admin vào Khuyến mãi → Thêm | TEST20: giảm 20%, tối đa 50.000đ, đơn tối thiểu 200.000đ, 5 lượt, hiệu lực 30 ngày | Tạo thành công, trạng thái "Đang chạy" | Tạo thành công | Đạt |
| TC-CHK-06 | Chưa đủ đơn tối thiểu | Giỏ 124.000đ, nhập mã | `test20` (chữ thường) | Báo "Đơn tối thiểu 200.000đ để dùng mã này." | Đúng thông báo (mã chữ thường vẫn nhận ra) | Đạt |
| TC-CHK-05 | Mã hợp lệ, chạm trần giảm | Thêm hàng để giỏ 304.000đ, nhập mã | `test20` | Giảm min(20% × 304.000, 50.000) = 50.000đ; tổng 254.000đ | "Giảm 20%: giảm 50.000đ", tổng 254.000đ | Đạt |
| TC-CHK-03 | Miễn phí giao hàng từ 300.000đ | Đặt đơn ở TC-CHK-05 bằng COD | Tiền hàng 304.000đ | Phí giao hàng 0đ | Phí giao hàng 0đ | Đạt |
| TC-CHK-07 | Thông tin chuyển khoản | Đặt đơn chọn "Chuyển khoản" | | Trang đơn hiện ngân hàng, số tài khoản, số tiền, nội dung là mã đơn, nút sao chép | Hiện đủ (xem hình MH06 trong tài liệu 05) | Đạt |

## Đơn hàng

| Mã | Tiêu đề | Bước thực hiện | Dữ liệu | Kết quả mong đợi | Kết quả thực tế | Đánh giá |
|---|---|---|---|---|---|---|
| TC-ORD-03 | Xem đơn của người khác | Đăng nhập An, mở đơn của Bình | `/tai-khoan/don-hang/AV-DEMO-0002` | Lỗi 404 | HTTP 404 | Đạt |
| TC-ORD-05 | Bấm "Đã nhận hàng" khi đơn chưa giao | Gửi yêu cầu nhận hàng cho đơn Chờ xác nhận | | Báo "Chỉ xác nhận đã nhận hàng khi đơn đang được giao.", trạng thái không đổi | Đúng thông báo | Đạt |
| TC-ORD-04 | Khách xác nhận đã nhận hàng | Admin chuyển đơn COD sang Đã xác nhận → Đang giao; khách bấm "Đã nhận hàng" và xác nhận | | Đơn thành Đã giao, thanh toán thành Đã thanh toán, có lời mời đánh giá | Đã giao, Đã thanh toán | Đạt |

## Quản trị

| Mã | Tiêu đề | Bước thực hiện | Dữ liệu | Kết quả mong đợi | Kết quả thực tế | Đánh giá |
|---|---|---|---|---|---|---|
| TC-ADM-03b | Chặn nhảy cóc trạng thái | Gửi yêu cầu chuyển đơn Chờ xác nhận sang Đã giao | AV-DEMO-0003 | Báo "Không thể chuyển đơn từ … sang …" | Bị chặn, đúng thông báo | Đạt |
| TC-ADM-06 | Xoá danh mục còn sản phẩm | Danh mục → Xoá "Khô và snack mặn" | | Không xoá, báo "Danh mục còn sản phẩm…" | Đúng thông báo, danh mục còn nguyên | Đạt |
| TC-ADM-07 | Xoá mã đã dùng | Khuyến mãi → Xoá ANVAT10 (đã dùng ở đơn AV-DEMO-0001) | | Mã được tắt thay vì xoá | "…được tắt thay vì xoá" | Đạt |
| TC-ADM-08 | Admin tự khoá mình | Thành viên → đổi trạng thái của chính mình sang Khoá | admin@snack.local | Báo "Bạn không thể tự khoá hoặc bỏ quyền quản trị của chính mình." | Đúng thông báo | Đạt |

**Tổng hợp thủ công:** 21/21 ca đạt.

## Ca kiểm thử bổ sung đề xuất (chưa thực hiện)

| Mã | Tiêu đề | Mong đợi |
|---|---|---|
| TC-CON-01 | Hai trình duyệt cùng đặt gói cuối cùng | Một đơn thành công, đơn còn lại báo "… chỉ còn 0 sản phẩm" |
| TC-REV-04 | Đánh giá chờ duyệt không hiện trên trang sản phẩm | Chỉ hiện sau khi admin duyệt |
| TC-UI-01 | Giao diện trên điện thoại 360 px | Không tràn ngang, bảng lọc mở dạng ngăn kéo |
| TC-UI-02 | Chế độ tối | Đổi màu toàn trang, giữ lựa chọn sau khi tải lại |
| TC-DB-01 | Chèn đơn có `grand_total` sai công thức bằng SQL | MySQL báo vi phạm `ck_orders_amounts` |

# Báo cáo tổng hợp

| Hạng mục | Số ca | Đạt | Không đạt | Tỉ lệ |
|---|---|---|---|---|
| Test tự động (PHPUnit) | 27 | 27 | 0 | 100% |
| Kiểm thử chức năng thủ công | 21 | 21 | 0 | 100% |
| **Tổng** | **48** | **48** | **0** | **100%** |

**Độ phủ yêu cầu:** các yêu cầu chức năng mức ưu tiên Cao trong SRS đều có ít nhất một ca kiểm thử. Ma trận truy vết xem tài liệu 03 – SRS.

## Ghi nhận trong quá trình kiểm thử

| STT | Ghi nhận | Mức độ | Đề xuất |
|---|---|---|---|
| 1 | Hai mã mẫu ANVAT10 và FREESHIP15 trong `snack.sql` đã hết hạn (29/11/2026) nên không demo được giảm giá nếu không tạo mã mới | Thấp | Chạy phần 1 của `snack_v2_patch.sql` (gia hạn tới 30/06/2027) hoặc tạo mã mới trước buổi demo |
| 2 | `snack.sql` dùng `CREATE TABLE IF NOT EXISTS` và `INSERT IGNORE`, nên chạy lại file **không** đưa dữ liệu về trạng thái ban đầu | Thấp | Muốn làm mới dữ liệu demo: `DROP DATABASE snackshop_db;` rồi chạy lại `snack.sql` |
| 3 | Đăng nhập giới hạn 10 lần mỗi phút; khi demo đăng nhập/đăng xuất liên tục có thể bị chặn tạm thời | Thấp | Chờ 1 phút; đây là tính năng bảo mật, không phải lỗi |
| 4 | Dữ liệu mẫu cũ có phí giao hàng 15.000đ, khác quy tắc hiện tại 25.000đ | Thông tin | Giữ nguyên để không phá ràng buộc tổng tiền của đơn cũ |

# Kết luận

Hệ thống đáp ứng các yêu cầu chức năng chính trong SRS. Toàn bộ 27 test tự động và 21 ca kiểm thử thủ công đạt. Không phát hiện lỗi chức năng; các ghi nhận ở trên liên quan đến dữ liệu mẫu và cách demo.
