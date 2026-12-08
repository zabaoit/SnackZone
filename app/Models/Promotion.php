<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $fillable = [
        'code', 'name', 'description', 'discount_type', 'discount_value', 'max_discount_amount',
        'min_order_amount', 'usage_limit', 'used_count', 'starts_at', 'ends_at', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_active' => 'boolean',
            'discount_value' => 'float',
            'max_discount_amount' => 'integer',
            'min_order_amount' => 'integer',
            'usage_limit' => 'integer',
            'used_count' => 'integer',
        ];
    }

    public function scopeRunning(Builder $q): Builder
    {
        return $q->where('is_active', true)
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->where(fn ($w) => $w->whereNull('usage_limit')->orWhereColumn('used_count', '<', 'usage_limit'));
    }

    public function state(): string
    {
        if (! $this->is_active) {
            return 'off';
        }
        if ($this->starts_at->isFuture()) {
            return 'scheduled';
        }
        if ($this->ends_at->isPast()) {
            return 'expired';
        }
        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return 'used_up';
        }

        return 'running';
    }

    public function valueLabel(): string
    {
        return $this->discount_type === 'percent'
            ? rtrim(rtrim(number_format($this->discount_value, 2, ',', '.'), '0'), ',').'%'
            : number_format($this->discount_value, 0, ',', '.').'đ';
    }

    /** Discount for a subtotal, or null with a reason when it does not apply. */
    public function discountFor(int $subtotal): array
    {
        if ($this->state() !== 'running') {
            return [0, 'Mã này hiện không còn hiệu lực.'];
        }
        if ($subtotal < $this->min_order_amount) {
            return [0, 'Đơn tối thiểu '.number_format($this->min_order_amount, 0, ',', '.').'đ để dùng mã này.'];
        }
        $discount = $this->discount_type === 'percent'
            ? (int) floor($subtotal * $this->discount_value / 100)
            : (int) $this->discount_value;
        if ($this->max_discount_amount !== null) {
            $discount = min($discount, $this->max_discount_amount);
        }

        return [min($discount, $subtotal), null];
    }
}
