<?php

namespace Tests\Feature;

use Tests\TestCase;

/** Admin: thống kê doanh thu, bán chạy, tồn kho thấp. */
class ThongKeTest extends TestCase
{
    private function thongKe(): array
    {
        $res = $this->actingAs($this->taoUser('admin'))->get('/admin?year='.now()->year.'&month='.now()->month);
        $res->assertOk();

        return [$res->viewData('kpi'), $res->viewData('bestSellers'), $res->viewData('lowStock')];
    }

    public function test_doanh_thu_chi_tinh_don_da_thanh_toan(): void
    {
        [$truoc] = $this->thongKe();
        $khach = $this->taoUser();
        $mon = $this->taoMon(['price' => 100000]);

        $this->taoDon($khach, $mon, 1, ['order_status' => 'delivered', 'payment_status' => 'paid']);   // +100.000 đã thu
        $this->taoDon($khach, $mon, 2, ['order_status' => 'confirmed']);                               // 200.000 chờ thu
        $this->taoDon($khach, $mon, 3, ['order_status' => 'cancelled']);                               // không tính

        [$sau] = $this->thongKe();
        $this->assertEquals(100000, $sau->revenue - $truoc->revenue);
        $this->assertEquals(200000, $sau->awaiting - $truoc->awaiting);
        $this->assertSame(2, $sau->orders - $truoc->orders, 'Đơn huỷ không được đếm');
    }

    public function test_ban_chay_va_ton_kho_thap(): void
    {
        $mon = $this->taoMon(['stock_quantity' => 2, 'low_stock_threshold' => 5], 'Món bán chạy zztk');
        $this->taoDon($this->taoUser(), $mon, 500, ['order_status' => 'delivered', 'payment_status' => 'paid']);

        [, $banChay, $tonThap] = $this->thongKe();
        $this->assertSame('Món bán chạy zztk', $banChay->first()->name);
        $this->assertTrue($tonThap->contains('id', $mon->id));
    }
}
