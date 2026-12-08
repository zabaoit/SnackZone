<?php

namespace App\Services;

use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Every filter runs inside the SQL query; the browser never receives the whole catalogue.
 */
class CatalogService
{
    public const SORTS = [
        'newest' => 'Mới nhất',
        'best' => 'Bán chạy',
        'rating' => 'Đánh giá cao',
        'price_asc' => 'Giá thấp đến cao',
        'price_desc' => 'Giá cao đến thấp',
        'name' => 'Tên A–Z',
    ];

    public const PER_PAGE = [12, 24, 36];

    public function filtersFrom(Request $request): array
    {
        $arr = fn ($key) => array_values(array_filter((array) $request->input($key, []), fn ($v) => $v !== null && $v !== ''));

        return [
            'q' => trim((string) $request->input('q', '')),
            'category' => $arr('category'),
            'flavor' => $arr('flavor'),
            'spice' => array_values(array_intersect($arr('spice'), array_keys(ProductVariant::SPICE_LEVELS))),
            'packaging' => array_values(array_intersect($arr('packaging'), array_keys(ProductVariant::PACKAGING))),
            'price_min' => is_numeric($request->input('price_min')) ? max(0, (int) $request->input('price_min')) : null,
            'price_max' => is_numeric($request->input('price_max')) ? max(0, (int) $request->input('price_max')) : null,
            'rating' => in_array((int) $request->input('rating'), [3, 4, 5], true) ? (int) $request->input('rating') : null,
            'in_stock' => $request->boolean('in_stock'),
            'sort' => array_key_exists($request->input('sort'), self::SORTS) ? $request->input('sort') : 'newest',
            'per_page' => in_array((int) $request->input('per_page'), self::PER_PAGE, true) ? (int) $request->input('per_page') : 12,
        ];
    }

    public function activeFilterCount(array $f): int
    {
        return ($f['q'] !== '' ? 1 : 0) + count($f['category']) + count($f['flavor']) + count($f['spice'])
            + count($f['packaging']) + ($f['price_min'] !== null ? 1 : 0) + ($f['price_max'] !== null ? 1 : 0)
            + ($f['rating'] ? 1 : 0) + ($f['in_stock'] ? 1 : 0);
    }

    public function baseQuery(): Builder
    {
        return Product::query()
            ->select('products.*')
            ->active()
            ->whereHas('category', fn ($c) => $c->where('is_active', true))
            ->withShopStats()
            ->with(['category', 'coverImage', 'activeVariants']);
    }

    public function search(array $f): LengthAwarePaginator
    {
        $query = $this->baseQuery();

        if ($f['q'] !== '') {
            $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $f['q']).'%';
            $query->where(fn ($w) => $w->where('products.name', 'like', $like)
                ->orWhere('products.short_description', 'like', $like)
                ->orWhere('products.ingredients', 'like', $like)
                ->orWhereHas('variants', fn ($v) => $v->where('flavor', 'like', $like)->orWhere('sku', 'like', $like)));
        }
        if ($f['category']) {
            $query->whereHas('category', fn ($c) => $c->where(fn ($w) => $w->whereIn('slug', $f['category'])
                ->orWhereIn('parent_id', fn ($p) => $p->select('id')->from('categories')->whereIn('slug', $f['category']))));
        }

        // Variant-level criteria must all match the same variant.
        $variantFilter = $f['flavor'] || $f['spice'] || $f['packaging'] || $f['price_min'] !== null || $f['price_max'] !== null || $f['in_stock'];
        if ($variantFilter) {
            $query->whereHas('variants', function ($v) use ($f) {
                $v->where('is_active', true);
                if ($f['flavor']) {
                    $v->whereIn('flavor', $f['flavor']);
                }
                if ($f['spice']) {
                    $v->whereIn('spice_level', $f['spice']);
                }
                if ($f['packaging']) {
                    $v->whereIn('packaging_type', $f['packaging']);
                }
                if ($f['price_min'] !== null) {
                    $v->where('price', '>=', $f['price_min']);
                }
                if ($f['price_max'] !== null) {
                    $v->where('price', '<=', $f['price_max']);
                }
                if ($f['in_stock']) {
                    $v->where('stock_quantity', '>', 0);
                }
            });
        }
        if ($f['rating']) {
            $query->whereRaw('(SELECT AVG(rating) FROM reviews WHERE reviews.product_id = products.id AND reviews.status = ?) >= ?', ['approved', $f['rating']]);
        }

        match ($f['sort']) {
            'price_asc' => $query->orderBy('min_price')->orderBy('products.id'),
            'price_desc' => $query->orderByDesc('min_price')->orderBy('products.id'),
            'best' => $query->orderByDesc('sold_qty')->orderBy('products.id'),
            'rating' => $query->orderByRaw('avg_rating IS NULL')->orderByDesc('avg_rating')->orderByDesc('review_count'),
            'name' => $query->orderBy('products.name'),
            default => $query->orderByDesc('products.created_at')->orderByDesc('products.id'),
        };

        return $query->paginate($f['per_page'])->appends(request()->except(['page', 'partial']));
    }

    /** Options for the filter panel, counted from active variants. */
    public function facets(): array
    {
        $base = ProductVariant::query()->where('product_variants.is_active', true)
            ->join('products', 'products.id', '=', 'product_variants.product_id')
            ->where('products.is_active', true);

        return [
            'flavors' => (clone $base)->select('flavor', DB::raw('COUNT(DISTINCT product_id) as n'))
                ->groupBy('flavor')->orderByDesc('n')->orderBy('flavor')->limit(14)->get(),
            'spice' => (clone $base)->select('spice_level', DB::raw('COUNT(DISTINCT product_id) as n'))
                ->groupBy('spice_level')->pluck('n', 'spice_level'),
            'packaging' => (clone $base)->select('packaging_type', DB::raw('COUNT(DISTINCT product_id) as n'))
                ->groupBy('packaging_type')->pluck('n', 'packaging_type'),
            'price' => (clone $base)->selectRaw('MIN(price) as min, MAX(price) as max')->first(),
        ];
    }

    public function newest(int $limit = 8): Collection
    {
        return $this->baseQuery()->orderByDesc('products.created_at')->orderByDesc('products.id')->limit($limit)->get();
    }

    public function topRated(int $limit = 6): Collection
    {
        return $this->baseQuery()->having('review_count', '>', 0)
            ->orderByDesc('avg_rating')->orderByDesc('review_count')->limit($limit)->get();
    }

    /**
     * Best sellers of the current month. When the month has no sales yet, falls back to the
     * latest month that has, and says which month it is.
     *
     * @return array{0: Collection, 1: CarbonImmutable|null}
     */
    public function bestSellers(int $limit = 5): array
    {
        $latest = OrderItem::query()->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.order_status', '!=', 'cancelled')->max('orders.placed_at');
        if (! $latest) {
            return [collect(), null];
        }
        $now = CarbonImmutable::now();
        $month = OrderItem::query()->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.order_status', '!=', 'cancelled')
            ->whereBetween('orders.placed_at', [$now->startOfMonth(), $now->endOfMonth()])->exists()
            ? $now->startOfMonth() : CarbonImmutable::parse($latest)->startOfMonth();

        $sold = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('product_variants', 'product_variants.id', '=', 'order_items.variant_id')
            ->where('orders.order_status', '!=', 'cancelled')
            ->whereBetween('orders.placed_at', [$month, $month->endOfMonth()])
            ->groupBy('product_variants.product_id')
            ->selectRaw('product_variants.product_id, SUM(order_items.quantity) as month_qty')
            ->orderByDesc('month_qty')->limit($limit)->pluck('month_qty', 'product_id');

        $products = $this->baseQuery()->whereIn('products.id', $sold->keys())->get()
            ->each(fn ($p) => $p->month_qty = (int) $sold[$p->id])
            ->sortByDesc('month_qty')->values();

        return [$products, $month];
    }
}
