<?php

namespace Tests;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Str;

/**
 * Test chạy trên CSDL MySQL riêng "snackshop_test" (nhập từ snack.sql, xem README).
 * DatabaseTransactions: mỗi test chạy trong một transaction và được rollback khi xong,
 * nên dữ liệu test tạo ra không bao giờ còn lại trong CSDL.
 */
abstract class TestCase extends BaseTestCase
{
    use DatabaseTransactions;

    /** Tạo một tài khoản (mặc định là khách hàng). */
    protected function taoUser(string $role = 'customer'): User
    {
        return User::create([
            'full_name' => 'Người test',
            'email' => Str::random(10).'@test.local',
            'password' => 'Matkhau123',
            'role' => $role,
            'status' => 'active',
        ]);
    }

    /** Tạo một sản phẩm có một phân loại, trả về phân loại đó. */
    protected function taoMon(array $phanLoai = [], string $ten = 'Món test'): ProductVariant
    {
        $category = Category::create(['name' => 'Danh mục test', 'slug' => 'dm-'.Str::random(8), 'is_active' => true]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => $ten,
            'slug' => Str::slug($ten).'-'.Str::lower(Str::random(6)),
            'is_active' => true,
        ]);

        return $product->variants()->create($phanLoai + [
            'sku' => 'TEST-'.Str::upper(Str::random(8)),
            'flavor' => 'Nguyên bản',
            'spice_level' => 'none',
            'net_weight_g' => 100,
            'packaging_type' => 'bag',
            'price' => 50000,
            'stock_quantity' => 20,
            'low_stock_threshold' => 5,
            'is_active' => true,
        ]);
    }

    /** Tạo sẵn một đơn hàng của $user gồm $soLuong gói $variant (không qua trang thanh toán). */
    protected function taoDon(User $user, ProductVariant $variant, int $soLuong = 2, array $thuocTinh = []): Order
    {
        $tien = $variant->price * $soLuong;
        $order = Order::create($thuocTinh + [
            'order_code' => 'TEST-'.Str::upper(Str::random(8)),
            'user_id' => $user->id,
            'recipient_name' => 'Người nhận',
            'recipient_phone' => '0901234567',
            'shipping_address_line' => '1 Đường Test',
            'shipping_ward' => 'Phường 1',
            'shipping_district' => 'Quận 1',
            'shipping_province' => 'TP. Hồ Chí Minh',
            'order_status' => 'pending',
            'payment_status' => 'unpaid',
            'payment_method' => 'cod',
            'subtotal' => $tien,
            'discount_amount' => 0,
            'shipping_fee' => 0,
            'grand_total' => $tien,
            'placed_at' => now(),
        ]);
        $order->items()->create([
            'variant_id' => $variant->id,
            'product_name_snapshot' => $variant->product->name,
            'sku_snapshot' => $variant->sku,
            'variant_label_snapshot' => 'Test',
            'unit_price' => $variant->price,
            'quantity' => $soLuong,
            'line_total' => $tien,
        ]);

        return $order;
    }
}
