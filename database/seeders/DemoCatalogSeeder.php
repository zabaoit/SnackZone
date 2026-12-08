<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Optional: adds more sample snacks so search, filters and pagination have something to show.
 * Run with: php artisan db:seed --class=DemoCatalogSeeder
 * Safe to run twice: products are matched by slug and SKUs are unique.
 */
class DemoCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $cat = fn (string $slug, string $name) => Category::firstOrCreate(['slug' => $slug], ['name' => $name, 'is_active' => true])->id;
        $savory = $cat('kho-snack-man', 'Khô và snack mặn');
        $sweet = $cat('banh-do-ngot', 'Bánh và đồ ngọt');
        $nuts = $cat('cac-loai-hat', 'Các loại hạt');
        $fruit = $cat('trai-cay-say', 'Trái cây sấy');

        // [category, name, short, origin, shelf days, allergens, [[sku, flavor, spice, grams, pack, price, stock]]]
        $items = [
            [$savory, 'Khô mực nướng xé sợi', 'Mực nướng than, xé sợi vừa ăn, vị ngọt tự nhiên.', 'Phan Thiết', 120, 'Hải sản', [['KM-100', 'Nguyên bản', 'none', 100, 'bag', 115000, 30], ['KM-100-SATE', 'Sa tế', 'medium', 100, 'bag', 119000, 22]]],
            [$savory, 'Da heo chiên giòn mắm hành', 'Da heo chiên phồng, áo mắm hành phi.', 'TP. Hồ Chí Minh', 60, null, [['DH-120', 'Mắm hành', 'mild', 120, 'jar', 45000, 40]]],
            [$savory, 'Rong biển cháy tỏi', 'Rong biển sấy giòn với tỏi phi và mè rang.', 'Việt Nam', 90, 'Mè', [['RB-80', 'Tỏi', 'none', 80, 'jar', 42000, 55], ['RB-80-CAY', 'Tỏi ớt', 'hot', 80, 'jar', 44000, 9]]],
            [$savory, 'Cơm cháy chà bông', 'Cơm cháy giòn rụm phủ chà bông và mỡ hành.', 'Ninh Bình', 45, null, [['CC-200', 'Chà bông', 'mild', 200, 'bag', 52000, 36]]],
            [$savory, 'Bò khô sợi cay', 'Thịt bò xé sợi, rim sả ớt, sợi dai mềm.', 'Đà Lạt', 120, null, [['BKS-100', 'Sả ớt', 'extra_hot', 100, 'bag', 89000, 18], ['BKS-250', 'Sả ớt', 'extra_hot', 250, 'jar', 199000, 6]]],
            [$savory, 'Bánh tráng nướng mỡ hành', 'Bánh tráng dẻo nướng, mỡ hành, tôm khô.', 'Tây Ninh', 30, 'Tôm', [['BTN-10', 'Mỡ hành', 'mild', 150, 'pack', 35000, 60]]],
            [$sweet, 'Bánh pía sầu riêng', 'Vỏ ngàn lớp, nhân đậu xanh sầu riêng, trứng muối.', 'Sóc Trăng', 30, 'Trứng, gluten', [['BP-4', 'Sầu riêng', 'none', 400, 'box', 68000, 25]]],
            [$sweet, 'Kẹo dừa Bến Tre', 'Kẹo dừa dẻo nấu từ nước cốt dừa và mạch nha.', 'Bến Tre', 180, null, [['KD-250', 'Lá dứa', 'none', 250, 'bag', 38000, 70], ['KD-250-CC', 'Ca cao', 'none', 250, 'bag', 40000, 45]]],
            [$sweet, 'Bánh đậu xanh Hải Dương', 'Bánh đậu xanh mịn, ngọt thanh, gói giấy bạc.', 'Hải Dương', 120, null, [['BDX-240', 'Nguyên bản', 'none', 240, 'box', 48000, 50]]],
            [$sweet, 'Mè xửng Huế', 'Kẹo mè xửng dẻo, thơm mè và đậu phộng.', 'Huế', 120, 'Mè, đậu phộng', [['MX-200', 'Nguyên bản', 'none', 200, 'box', 36000, 3]]],
            [$sweet, 'Bánh quế cuộn lá dứa', 'Bánh quế mỏng giòn, cuộn tay, hương lá dứa.', 'Việt Nam', 90, 'Gluten, trứng', [['BQC-150', 'Lá dứa', 'none', 150, 'jar', 45000, 34]]],
            [$nuts, 'Hạt macca nứt vỏ', 'Macca sấy nứt vỏ, kèm dụng cụ tách.', 'Đắk Lắk', 180, 'Hạt cây', [['MC-500', 'Nguyên bản', 'none', 500, 'jar', 185000, 20], ['MC-250', 'Nguyên bản', 'none', 250, 'bag', 99000, 28]]],
            [$nuts, 'Hạt bí xanh rang', 'Hạt bí tách vỏ rang mộc, không muối.', 'Việt Nam', 180, null, [['HB-200', 'Rang mộc', 'none', 200, 'bag', 72000, 40]]],
            [$nuts, 'Hạt hướng dương vị dừa', 'Hướng dương rang vị dừa, hạt chắc.', 'Việt Nam', 180, null, [['HDD-250', 'Dừa', 'none', 250, 'bag', 32000, 90], ['HDD-250-CM', 'Caramel', 'none', 250, 'bag', 34000, 0]]],
            [$nuts, 'Mix hạt dinh dưỡng', 'Điều, hạnh nhân, óc chó, nho khô trộn sẵn.', 'Việt Nam', 120, 'Hạt cây', [['MIX-300', 'Nguyên bản', 'none', 300, 'jar', 155000, 26]]],
            [$nuts, 'Đậu Hà Lan wasabi', 'Đậu Hà Lan giòn áo bột wasabi cay nồng.', 'Việt Nam', 180, null, [['DHL-150', 'Wasabi', 'hot', 150, 'bag', 29000, 48]]],
            [$fruit, 'Mít sấy giòn', 'Mít sấy chân không, giữ màu vàng tự nhiên.', 'Đắk Lắk', 180, null, [['MS-250', 'Nguyên bản', 'none', 250, 'bag', 58000, 44]]],
            [$fruit, 'Chuối sấy dẻo', 'Chuối xiêm chín cây sấy dẻo, không thêm đường.', 'Tiền Giang', 120, null, [['CS-300', 'Nguyên bản', 'none', 300, 'bag', 45000, 52]]],
            [$fruit, 'Me Thái lắc muối ớt', 'Me chua ngọt lắc muối ớt, ăn là ghiền.', 'Việt Nam', 90, null, [['ME-200', 'Muối ớt', 'medium', 200, 'jar', 39000, 7]]],
            [$fruit, 'Dâu tây sấy dẻo Đà Lạt', 'Dâu tây Đà Lạt sấy dẻo, chua dịu.', 'Đà Lạt', 120, null, [['DT-200', 'Nguyên bản', 'none', 200, 'bag', 79000, 30], ['DT-500', 'Nguyên bản', 'none', 500, 'box', 179000, 12]]],
            [$fruit, 'Khoai lang sấy mật ong', 'Khoai lang mật sấy dẻo, áo mật ong.', 'Đà Lạt', 90, null, [['KL-250', 'Mật ong', 'none', 250, 'bag', 49000, 0]]],
        ];

        foreach ($items as $i => [$categoryId, $name, $short, $origin, $shelf, $allergens, $variants]) {
            $product = Product::firstOrCreate(['slug' => Str::slug($name)], [
                'category_id' => $categoryId,
                'name' => $name,
                'short_description' => $short,
                'description' => $short.' Đóng gói kín, dùng ngay sau khi mở.',
                'origin' => $origin,
                'allergens' => $allergens,
                'storage_instructions' => 'Bảo quản nơi khô ráo, thoáng mát. Đậy kín sau khi mở.',
                'shelf_life_days' => $shelf,
                'is_active' => true,
            ]);
            $product->forceFill(['created_at' => now()->subDays(40 - $i)])->saveQuietly();
            foreach ($variants as [$sku, $flavor, $spice, $grams, $pack, $price, $stock]) {
                $product->variants()->firstOrCreate(['sku' => $sku], [
                    'flavor' => $flavor, 'spice_level' => $spice, 'net_weight_g' => $grams,
                    'packaging_type' => $pack, 'price' => $price, 'stock_quantity' => $stock,
                    'low_stock_threshold' => 10, 'is_active' => true,
                ]);
            }
        }
    }
}
