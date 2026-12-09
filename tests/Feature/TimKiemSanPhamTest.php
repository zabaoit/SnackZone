<?php

namespace Tests\Feature;

use Tests\TestCase;

/** User: tìm kiếm theo nhiều tiêu chí, lọc trong SQL, có phân trang. */
class TimKiemSanPhamTest extends TestCase
{
    public function test_tim_theo_ten_chi_tra_ve_mon_khop(): void
    {
        $this->taoMon([], 'Khô mực xé zzkiemtra');
        $this->taoMon([], 'Bánh quy bơ zzkhac');

        $res = $this->get('/san-pham?q=zzkiemtra');

        $res->assertOk();
        $res->assertSee('Khô mực xé zzkiemtra');
        $res->assertDontSee('Bánh quy bơ zzkhac');
    }

    public function test_loc_do_cay_va_khoang_gia_chay_trong_sql(): void
    {
        $this->taoMon(['spice_level' => 'extra_hot', 'price' => 45000], 'Món rất cay zzloc');
        $this->taoMon(['spice_level' => 'none', 'price' => 45000], 'Món không cay zzloc');
        $this->taoMon(['spice_level' => 'extra_hot', 'price' => 500000], 'Món cay đắt zzloc');

        $res = $this->get('/san-pham?q=zzloc&spice[]=extra_hot&price_max=100000');

        // Trang chỉ nhận về đúng món thoả mọi điều kiện; trình duyệt không phải tự lọc.
        $products = $res->viewData('products');
        $this->assertSame(1, $products->total());
        $this->assertSame('Món rất cay zzloc', $products->first()->name);
    }

    public function test_danh_sach_co_phan_trang(): void
    {
        for ($i = 1; $i <= 13; $i++) {
            $this->taoMon([], "Món phân trang zzpage {$i}");
        }

        $trang1 = $this->get('/san-pham?q=zzpage&per_page=12')->viewData('products');
        $trang2 = $this->get('/san-pham?q=zzpage&per_page=12&page=2')->viewData('products');

        $this->assertSame(13, $trang1->total());
        $this->assertCount(12, $trang1->items());
        $this->assertCount(1, $trang2->items());
    }
}
