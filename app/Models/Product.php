<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'short_description',
        'description',
        'ingredients',
        'allergens',
        'origin',
        'storage_instructions',
        'shelf_life_days',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'shelf_life_days' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class, 'product_id');
    }

    public function activeVariants(): HasMany
    {
        return $this->variants()->where('is_active', true)->orderBy('price');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class, 'product_id')->orderBy('sort_order');
    }

    public function coverImage(): HasOne
    {
        return $this->hasOne(ProductImage::class, 'product_id')->orderBy('sort_order');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'product_id');
    }

    public function approvedReviews(): HasMany
    {
        return $this->reviews()->where('status', 'approved');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('products.is_active', true);
    }

    /**
     * Adds min_price, max_price, total_stock, avg_rating, review_count, sold_qty as
     * correlated sub-selects so listings never load every variant into PHP.
     */
    public function scopeWithShopStats(Builder $query): Builder
    {
        return $query
            ->addSelect([
                'min_price' => ProductVariant::selectRaw('MIN(price)')
                    ->whereColumn('product_id', 'products.id')->where('is_active', true),
                'max_price' => ProductVariant::selectRaw('MAX(price)')
                    ->whereColumn('product_id', 'products.id')->where('is_active', true),
                'total_stock' => ProductVariant::selectRaw('COALESCE(SUM(stock_quantity), 0)')
                    ->whereColumn('product_id', 'products.id')->where('is_active', true),
                'variant_count' => ProductVariant::selectRaw('COUNT(*)')
                    ->whereColumn('product_id', 'products.id')->where('is_active', true),
                'avg_rating' => Review::selectRaw('AVG(rating)')
                    ->whereColumn('product_id', 'products.id')->where('status', 'approved'),
                'review_count' => Review::selectRaw('COUNT(*)')
                    ->whereColumn('product_id', 'products.id')->where('status', 'approved'),
                'sold_qty' => OrderItem::selectRaw('COALESCE(SUM(order_items.quantity), 0)')
                    ->join('product_variants as pv', 'pv.id', '=', 'order_items.variant_id')
                    ->join('orders as o', 'o.id', '=', 'order_items.order_id')
                    ->whereColumn('pv.product_id', 'products.id')
                    ->where('o.order_status', '!=', 'cancelled'),
            ]);
    }

    public function imageUrl(): ?string
    {
        $path = $this->relationLoaded('coverImage') ? $this->coverImage?->image_path : $this->images->first()?->image_path;

        return ProductImage::urlFor($path);
    }
}
