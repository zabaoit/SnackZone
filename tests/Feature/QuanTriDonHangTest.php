<?php

namespace Tests\Feature;

use Tests\TestCase;

/** Admin: quản lý đơn hàng, phân quyền, khoá tài khoản. */
class QuanTriDonHangTest extends TestCase
{
    public function test_khach_hang_khong_vao_duoc_trang_quan_tri(): void
    {
        $this->actingAs($this->taoUser())->get('/admin')->assertForbidden();
    }

    public function test_admin_xac_nhan_don_cho(): void
    {
        $order = $this->taoDon($this->taoUser(), $this->taoMon());

        $this->actingAs($this->taoUser('admin'))
            ->patch(route('admin.orders.update', $order), ['order_status' => 'confirmed']);

        $this->assertSame('confirmed', $order->fresh()->order_status);
    }

    public function test_khong_duoc_nhay_coc_tu_cho_xac_nhan_sang_da_giao(): void
    {
        $order = $this->taoDon($this->taoUser(), $this->taoMon());

        $this->actingAs($this->taoUser('admin'))
            ->patch(route('admin.orders.update', $order), ['order_status' => 'delivered'])
            ->assertSessionHas('toast_error');

        $this->assertSame('pending', $order->fresh()->order_status);
    }

    public function test_giao_thanh_cong_don_cod_thi_tu_ghi_da_thanh_toan(): void
    {
        $order = $this->taoDon($this->taoUser(), $this->taoMon(), 1, ['order_status' => 'shipping']);

        $this->actingAs($this->taoUser('admin'))
            ->patch(route('admin.orders.update', $order), ['order_status' => 'delivered']);

        $order->refresh();
        $this->assertSame('delivered', $order->order_status);
        $this->assertSame('paid', $order->payment_status);
    }

    public function test_admin_huy_don_thi_hang_tra_ve_kho(): void
    {
        $variant = $this->taoMon(['stock_quantity' => 5]);
        $order = $this->taoDon($this->taoUser(), $variant, 3, ['order_status' => 'confirmed']);

        $this->actingAs($this->taoUser('admin'))
            ->patch(route('admin.orders.update', $order), ['order_status' => 'cancelled']);

        $this->assertSame('cancelled', $order->fresh()->order_status);
        $this->assertSame(8, $variant->fresh()->stock_quantity);
    }

    public function test_tai_khoan_bi_khoa_bi_dang_xuat_ngay(): void
    {
        $user = $this->taoUser();
        $user->update(['status' => 'blocked']);

        $this->actingAs($user)->get('/tai-khoan/don-hang')->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
