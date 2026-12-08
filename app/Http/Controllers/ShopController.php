<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\CartService;
use App\Services\CatalogService;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request, CatalogService $catalog)
    {
        $filters = $catalog->filtersFrom($request);
        $products = $catalog->search($filters);

        if ($request->ajax() || $request->boolean('partial')) {
            return response()->json([
                'html' => view('shop.partials.results', compact('products', 'filters'))->render(),
                'total' => $products->total(),
                'summary' => view('shop.partials.summary', compact('products', 'filters'))->render(),
            ]);
        }

        $categories = Category::active()->whereNull('parent_id')->with(['children' => fn ($q) => $q->active()])
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])->orderBy('name')->get();

        return view('shop.index', [
            'products' => $products,
            'filters' => $filters,
            'categories' => $categories,
            'facets' => $catalog->facets(),
            'activeCount' => $catalog->activeFilterCount($filters),
        ]);
    }

    public function show(Product $product, CatalogService $catalog, CartService $cart)
    {
        abort_unless($product->is_active, 404);

        $product->load(['category', 'images', 'activeVariants']);
        $stats = $catalog->baseQuery()->where('products.id', $product->id)->first();

        $reviews = $product->approvedReviews()->with('user')->latest()->paginate(5, ['*'], 'review_page')->fragment('reviews');
        $distribution = $product->approvedReviews()->selectRaw('rating, COUNT(*) as n')->groupBy('rating')->pluck('n', 'rating');

        // Order items this member may review: delivered, not yet reviewed.
        $reviewable = collect();
        if ($user = auth()->user()) {
            $reviewable = \App\Models\OrderItem::query()
                ->select('order_items.*')
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->join('product_variants', 'product_variants.id', '=', 'order_items.variant_id')
                ->where('orders.user_id', $user->id)
                ->where('orders.order_status', 'delivered')
                ->where('product_variants.product_id', $product->id)
                ->whereDoesntHave('review')
                ->with('order')->get();
        }

        $related = $catalog->baseQuery()->where('products.category_id', $product->category_id)
            ->where('products.id', '!=', $product->id)->limit(4)->get();

        $variantsJson = $product->activeVariants->map(fn (ProductVariant $v) => [
            'id' => $v->id,
            'sku' => $v->sku,
            'flavor' => $v->flavor,
            'spice' => $v->spice_level,
            'spiceLabel' => $v->spiceLabel(),
            'weight' => $v->weightLabel(),
            'packaging' => $v->packagingLabel(),
            'price' => $v->price,
            'stock' => $v->stock_quantity,
            'low' => $v->isLowStock(),
            'inCart' => $cart->quantityOf($v->id),
        ])->values();

        return view('shop.show', compact('product', 'stats', 'reviews', 'distribution', 'reviewable', 'related', 'variantsJson'));
    }
}
