<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

/** Số điện thoại: đúng 10 chữ số, đầu số di động Việt Nam. */
class SoDienThoaiTest extends TestCase
{
    private function dangKy(string $phone)
    {
        return $this->post('/dang-ky', [
            'full_name' => 'Kiểm tra số điện thoại',
            'email' => uniqid('sdt').'@test.local',
            'phone' => $phone,
            'password' => 'Matkhau123',
            'password_confirmation' => 'Matkhau123',
        ]);
    }

    public function test_nhan_so_dung_10_chu_so(): void
    {
        $this->dangKy('0912345678')->assertSessionHasNoErrors();
        $this->assertTrue(User::where('phone', '0912345678')->exists());
    }

    public function test_so_dang_84_va_co_dau_cach_duoc_doi_ve_dang_0(): void
    {
        $this->dangKy('+84 912 345 679')->assertSessionHasNoErrors();
        $this->assertTrue(User::where('phone', '0912345679')->exists());
    }

    public function test_tu_choi_so_9_chu_so(): void
    {
        $this->dangKy('091234567')->assertSessionHasErrors('phone');
    }

    public function test_tu_choi_so_11_chu_so(): void
    {
        $this->dangKy('09123456789')->assertSessionHasErrors('phone');
    }

    public function test_tu_choi_dau_so_khong_phai_di_dong(): void
    {
        $this->dangKy('0212345678')->assertSessionHasErrors('phone');
        $this->dangKy('0112345678')->assertSessionHasErrors('phone');
    }

    public function test_thanh_toan_cung_kiem_tra_so_dien_thoai(): void
    {
        $user = $this->taoUser();
        $variant = $this->taoMon();
        $this->actingAs($user)->post('/gio-hang', ['variant_id' => $variant->id, 'quantity' => 1]);

        $this->actingAs($user)->post('/thanh-toan', [
            'recipient_name' => 'Người nhận',
            'recipient_phone' => '09012345678',
            'address_line' => '1 Đường Test', 'ward' => 'P1', 'district' => 'Q1', 'province' => 'HCM',
            'payment_method' => 'cod',
        ])->assertSessionHasErrors('recipient_phone');
    }
}
