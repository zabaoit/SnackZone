<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    protected $table = 'product_variants';

    public const SPICE_LEVELS = [
        'none' => 'Không cay',
        'mild' => 'Ít cay',
        'medium' => 'Cay vừa',
        'hot' => 'Cay',
        'extra_hot' => 'Rất cay',
    ];

    public const PACKAGING = [
        'bag' => 'Túi',
        'box' => 'Hộp',
        'jar' => 'Hũ',
        'pack' => 'Gói',
    ];

    protected $fillable = [
        'product_id',
        'sku',
        'flavor',
        'spice_level',
        'net_weight_g',
        'packaging_type',
        'price',
        'stock_quantity',
        'low_stock_threshold',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'net_weight_g' => 'float',
            'stock_quantity' => 'integer',
            'low_stock_threshold' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function spiceIndex(): int
    {
        return array_search($this->spice_level, array_keys(self::SPICE_LEVELS), true) ?: 0;
    }

    public function spiceLabel(): string
    {
        return self::SPICE_LEVELS[$this->spice_level] ?? $this->spice_level;
    }

    public function packagingLabel(): string
    {
        return self::PACKAGING[$this->packaging_type] ?? $this->packaging_type;
    }

    public function weightLabel(): string
    {
        $g = (float) $this->net_weight_g;

        return $g >= 1000 ? rtrim(rtrim(number_format($g / 1000, 2, ',', ''), '0'), ',').' kg' : rtrim(rtrim(number_format($g, 1, ',', ''), '0'), ',').'g';
    }

    /** "Lá chanh, ít cay, 100g" — same format the order snapshot uses. */
    public function label(): string
    {
        $parts = [$this->flavor];
        if ($this->spice_level !== 'none') {
            $parts[] = mb_strtolower($this->spiceLabel());
        }
        $parts[] = $this->weightLabel();

        return implode(', ', $parts);
    }

    public function isLowStock(): bool
    {
        return $this->stock_quantity > 0 && $this->stock_quantity <= $this->low_stock_threshold;
    }
}
