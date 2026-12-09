<?php

namespace Tests\Feature;

use App\Models\Order;
use Tests\TestCase;

/** User: đặt hàng và huỷ đơn. */
class DatHangTest extends TestCase
{
    private array $diaChi = [
        'recipient_name' => 'Nguyễn Test',
        'recipient_phone' => '0901234567',
        'address_line' => '12 Đường Test',
        'ward' => 'Phường 4',
        'district' => 'Gò Vấp',
        'province' => 'TP. Hồ Chí Minh',
        'payment_method' => 'cod',
    ];

    public function test_chua_dang_nhap_thi_phai_dang_nhap_truoc_khi_thanh_toan(): void
    {
        $this->get('/thanh-toan')->assertRedirect(route('login'));
    }

    public function test_dat_hang_tao_don_tru_kho_va_xoa_gio(): void
    {
        $user = $this->taoUser();
        $variant = $this->taoMon(['price' => 40000, 'stock_quantity' => 10]);

        $this->actingAs($user)->post('/gio-hang', ['variant_id' => $variant->id, 'quantity' => 3]);
        $res = $this->actingAs($user)->post('/thanh-toan', $this->diaChi);

        $order = Order::where('user_id', $user->id)->latest('id')->first();
        $res->assertRedirect(route('account.orders.show', $order));
        $this->assertSame('pending', $order->order_status);
        $this->assertSame('unpaid', $order->payment_status);
        $this->assertEquals(120000, $order->subtotal);
        $this->assertEquals(120000 + 25000, $order->grand_total, 'Đơn dưới 300.000đ tính phí ship 25.000đ');
        $this->assertSame(7, $variant->fresh()->stock_quantity, 'Kho phải giảm đúng 3 gói');
        $this->assertSame(0, $user->cart?->items()->count() ?? 0, 'Giỏ hàng phải trống sau khi đặt');
    }

    public function test_khong_dat_duoc_qua_so_luong_ton_kho(): void
    {
        $user = $this->taoUser();
        $variant = $this->taoMon(['stock_quantity' => 2]);

        $res = $this->actingAs($user)->post('/gio-hang', ['variant_id' => $variant->id, 'quantity' => 5]);

        $res->assertSessionHas('toast_error');
        $this->assertSame(0, Order::where('user_id', $user->id)->count());
        $this->assertSame(2, $variant->fresh()->stock_quantity);
    }

    public function test_khach_huy_don_cho_xac_nhan_thi_hang_tra_ve_kho(): void
    {
        $user = $this->taoUser();
        $variant = $this->taoMon(['stock_quantity' => 8]);
        $order = $this->taoDon($user, $variant, 2);

        $this->actingAs($user)->post(route('account.orders.cancel', $order));

        $this->assertSame('cancelled', $order->fresh()->order_status);
        $this->assertSame(10, $variant->fresh()->stock_quantity);
    }

    public function test_khach_khong_tu_huy_duoc_don_da_xac_nhan(): void
    {
        $user = $this->taoUser();
        $order = $this->taoDon($user, $this->taoMon(), 1, ['order_status' => 'confirmed']);

        $this->actingAs($user)->post(route('account.orders.cancel', $order))->assertSessionHas('toast_error');

        $this->assertSame('confirmed', $order->fresh()->order_status);
    }
}
