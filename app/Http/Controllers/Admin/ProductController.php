<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q'));
        $category = $request->input('category');
        $stock = $request->input('stock');
        $products = Product::query()->select('products.*')->withShopStats()->with(['category', 'coverImage'])
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('products.name', 'like', "%{$q}%")
                ->orWhereHas('variants', fn ($v) => $v->where('sku', 'like', "%{$q}%"))))
            ->when($category, fn ($w) => $w->where('category_id', $category))
            ->when($stock === 'low', fn ($w) => $w->whereHas('variants', fn ($v) => $v->where('is_active', true)->whereColumn('stock_quantity', '<=', 'low_stock_threshold')))
            ->when($stock === 'hidden', fn ($w) => $w->where('products.is_active', false))
            ->orderByDesc('products.created_at')->orderByDesc('products.id')->paginate(12)->withQueryString();

        return view('admin.products.index', ['products' => $products, 'categories' => Category::orderBy('name')->get(), 'q' => $q, 'category' => $category, 'stock' => $stock]);
    }

    public function create()
    {
        $product = new Product(['is_active' => true]);
        $product->setRelation('variants', collect([new ProductVariant(['flavor' => 'Nguyên bản', 'spice_level' => 'none', 'packaging_type' => 'bag', 'low_stock_threshold' => 10, 'is_active' => true])]));
        $product->setRelation('images', collect());

        return view('admin.products.form', ['product' => $product, 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $product = DB::transaction(function () use ($request, $data) {
            $product = Product::create($data);
            $this->syncVariants($request, $product);
            $this->storeImages($request, $product);

            return $product;
        });

        return redirect()->route('admin.products.edit', $product)->with('toast', 'Đã thêm sản phẩm “'.$product->name.'”.');
    }

    public function edit(Product $product)
    {
        $product->load(['variants', 'images']);

        return view('admin.products.form', ['product' => $product, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request, $product);
        DB::transaction(function () use ($request, $product, $data) {
            $product->update($data);
            $this->syncVariants($request, $product);
            if ($remove = $request->input('remove_images')) {
                $product->images()->whereIn('id', (array) $remove)->get()->each(function (ProductImage $img) {
                    $file = public_path('uploads/'.$img->image_path);
                    if (is_file($file)) {
                        unlink($file);
                    }
                    $img->delete();
                });
            }
            $this->storeImages($request, $product);
        });

        return redirect()->route('admin.products.edit', $product)->with('toast', 'Đã lưu thay đổi.');
    }

    public function toggle(Product $product)
    {
        $product->update(['is_active' => ! $product->is_active]);

        return back()->with('toast', $product->is_active ? 'Sản phẩm đã hiển thị trên cửa hàng.' : 'Đã ẩn sản phẩm khỏi cửa hàng.');
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('name'))]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'slug' => ['required', 'string', 'max:210', Rule::unique('products', 'slug')->ignore($product?->id)],
            'category_id' => ['required', 'exists:categories,id'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'ingredients' => ['nullable', 'string'],
            'allergens' => ['nullable', 'string', 'max:255'],
            'origin' => ['nullable', 'string', 'max:120'],
            'storage_instructions' => ['nullable', 'string'],
            'shelf_life_days' => ['nullable', 'integer', 'min:1', 'max:3650'],
            'variants' => ['required', 'array', 'min:1'],
            'variants.*.id' => ['nullable', 'integer'],
            'variants.*.sku' => ['required', 'string', 'max:64', 'distinct'],
            'variants.*.flavor' => ['required', 'string', 'max:80'],
            'variants.*.spice_level' => ['required', Rule::in(array_keys(ProductVariant::SPICE_LEVELS))],
            'variants.*.net_weight_g' => ['required', 'numeric', 'gt:0', 'max:100000'],
            'variants.*.packaging_type' => ['required', Rule::in(array_keys(ProductVariant::PACKAGING))],
            'variants.*.price' => ['required', 'integer', 'min:0'],
            'variants.*.stock_quantity' => ['required', 'integer', 'min:0'],
            'variants.*.low_stock_threshold' => ['required', 'integer', 'min:0'],
            'images' => ['nullable', 'array', 'max:8'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], [
            'variants.required' => 'Sản phẩm cần ít nhất một phân loại.',
            'variants.*.sku.distinct' => 'Mã SKU bị trùng giữa các phân loại.',
            'images.*.max' => 'Mỗi ảnh tối đa 3 MB.',
            'images.*.mimes' => 'Ảnh cần định dạng JPG, PNG hoặc WEBP.',
            'images.*.image' => 'Tệp tải lên phải là ảnh.',
        ], [
            'variants.*.sku' => 'SKU', 'variants.*.flavor' => 'hương vị', 'variants.*.price' => 'giá',
            'variants.*.net_weight_g' => 'khối lượng', 'variants.*.stock_quantity' => 'tồn kho',
            'variants.*.low_stock_threshold' => 'ngưỡng cảnh báo', 'category_id' => 'danh mục',
            'shelf_life_days' => 'hạn dùng',
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return collect($data)->except(['variants', 'images'])->all();
    }

    private function syncVariants(Request $request, Product $product): void
    {
        $rows = collect($request->input('variants', []))->values();
        $keepIds = [];
        foreach ($rows as $i => $row) {
            $sku = trim($row['sku']);
            $clash = ProductVariant::where('sku', $sku)->when(! empty($row['id']), fn ($q) => $q->where('id', '!=', $row['id']))->exists();
            if ($clash) {
                throw ValidationException::withMessages(["variants.$i.sku" => "SKU “{$sku}” đã được dùng ở phân loại khác."]);
            }
            $attrs = [
                'sku' => $sku,
                'flavor' => trim($row['flavor']),
                'spice_level' => $row['spice_level'],
                'net_weight_g' => $row['net_weight_g'],
                'packaging_type' => $row['packaging_type'],
                'price' => (int) $row['price'],
                'stock_quantity' => (int) $row['stock_quantity'],
                'low_stock_threshold' => (int) $row['low_stock_threshold'],
                'is_active' => ! empty($row['is_active']),
            ];
            $variant = ! empty($row['id']) ? $product->variants()->find($row['id']) : null;
            if ($variant) {
                $variant->update($attrs);
            } else {
                $variant = $product->variants()->create($attrs);
            }
            $keepIds[] = $variant->id;
        }
        // A variant that was ever ordered or sits in a cart cannot be deleted (FK); it is hidden instead.
        $product->variants()->whereNotIn('id', $keepIds)->get()->each(function (ProductVariant $v) {
            $used = DB::table('order_items')->where('variant_id', $v->id)->exists() || DB::table('cart_items')->where('variant_id', $v->id)->exists();
            $used ? $v->update(['is_active' => false]) : $v->delete();
        });
    }

    private function storeImages(Request $request, Product $product): void
    {
        $next = (int) $product->images()->max('sort_order') + 1;
        foreach ((array) $request->file('images', []) as $file) {
            $name = $product->slug.'-'.Str::lower(Str::random(6)).'.'.$file->extension();
            $file->move(public_path('uploads/products'), $name);
            $product->images()->create(['image_path' => 'products/'.$name, 'alt_text' => $product->name, 'sort_order' => $next++]);
        }
    }
}
