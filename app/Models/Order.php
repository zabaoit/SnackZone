<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUSES = [
        'pending' => 'Chờ xác nhận',
        'confirmed' => 'Đã xác nhận',
        'shipping' => 'Đang giao',
        'delivered' => 'Đã giao',
        'cancelled' => 'Đã huỷ',
    ];

    public const PAYMENT_STATUSES = [
        'unpaid' => 'Chưa thanh toán',
        'paid' => 'Đã thanh toán',
        'refunded' => 'Đã hoàn tiền',
    ];

    public const PAYMENT_METHODS = [
        'cod' => 'Thanh toán khi nhận hàng',
        'bank_transfer' => 'Chuyển khoản ngân hàng',
    ];

    /** Allowed next statuses for the admin workflow. */
    public const FLOW = [
        'pending' => ['confirmed', 'cancelled'],
        'confirmed' => ['shipping', 'cancelled'],
        'shipping' => ['delivered', 'cancelled'],
        'delivered' => [],
        'cancelled' => [],
    ];

    protected $fillable = [
        'order_code', 'user_id', 'address_id', 'promotion_id', 'promotion_code_snapshot',
        'recipient_name', 'recipient_phone', 'shipping_address_line', 'shipping_ward',
        'shipping_district', 'shipping_province', 'order_status', 'payment_status',
        'payment_method', 'subtotal', 'discount_amount', 'shipping_fee', 'grand_total',
        'note', 'placed_at', 'delivered_at', 'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'placed_at' => 'datetime',
            'delivered_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'subtotal' => 'integer',
            'discount_amount' => 'integer',
            'shipping_fee' => 'integer',
            'grand_total' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'order_code';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function promotion(): BelongsTo
    {
        return $this->belongsTo(Promotion::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->order_status] ?? $this->order_status;
    }

    public function paymentStatusLabel(): string
    {
        return self::PAYMENT_STATUSES[$this->payment_status] ?? $this->payment_status;
    }

    public function paymentMethodLabel(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method] ?? $this->payment_method;
    }

    public function shippingLine(): string
    {
        return implode(', ', array_filter([$this->shipping_address_line, $this->shipping_ward, $this->shipping_district, $this->shipping_province]));
    }

    public function canBeCancelledByCustomer(): bool
    {
        return $this->order_status === 'pending';
    }

    public function canBeReceivedByCustomer(): bool
    {
        return $this->order_status === 'shipping';
    }
}
