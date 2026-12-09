<?php

namespace Tests\Feature;

use App\Models\Review;
use Tests\TestCase;

/** User: chỉ được đánh giá sản phẩm đã mua và đã nhận hàng. */
class DanhGiaTest extends TestCase
{
    public function test_don_da_giao_thi_duoc_danh_gia(): void
    {
        $user = $this->taoUser();
        $order = $this->taoDon($user, $this->taoMon(), 1, ['order_status' => 'delivered']);
        $item = $order->items()->first();

        $this->actingAs($user)->post('/danh-gia', ['order_item_id' => $item->id, 'rating' => 5, 'comment' => 'Ngon'])
            ->assertSessionHas('toast');

        $review = Review::where('order_item_id', $item->id)->first();
        $this->assertNotNull($review);
        $this->assertSame('pending', $review->status, 'Đánh giá mới phải chờ admin duyệt');
    }

    public function test_don_chua_giao_thi_khong_duoc_danh_gia(): void
    {
        $user = $this->taoUser();
        $order = $this->taoDon($user, $this->taoMon(), 1, ['order_status' => 'shipping']);

        $this->actingAs($user)->post('/danh-gia', ['order_item_id' => $order->items()->first()->id, 'rating' => 4])
            ->assertSessionHas('toast_error');

        $this->assertSame(0, Review::where('user_id', $user->id)->count());
    }

    public function test_khong_danh_gia_duoc_mon_trong_don_cua_nguoi_khac(): void
    {
        $chuDon = $this->taoUser();
        $order = $this->taoDon($chuDon, $this->taoMon(), 1, ['order_status' => 'delivered']);

        $this->actingAs($this->taoUser())
            ->post('/danh-gia', ['order_item_id' => $order->items()->first()->id, 'rating' => 1])
            ->assertForbidden();
    }
}
