<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUSES = [
        'pending' => 'Pending',
        'processing' => 'Processing',
        'shipped' => 'Shipped',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled',
    ];

    public const PAYMENT_METHODS = [
        'cod' => 'Cash on delivery',
        'aba' => 'ABA Pay / KHQR transfer',
    ];

    public const PAYMENT_STATUSES = [
        'unpaid' => 'Unpaid',
        'paid' => 'Paid',
        'refunded' => 'Refunded',
    ];

    public const SHIPPING_ZONES = [
        'phnom-penh' => ['label' => 'Phnom Penh (1–2 days)', 'fee' => 2.00],
        'province' => ['label' => 'Other provinces (2–4 days)', 'fee' => 4.00],
    ];

    public const FREE_SHIPPING_OVER = 75.00;

    protected $fillable = [
        'number', 'user_id', 'status', 'payment_method', 'payment_status',
        'customer_name', 'customer_email', 'customer_phone',
        'shipping_address', 'shipping_city', 'shipping_zone', 'notes',
        'subtotal', 'discount', 'shipping', 'total', 'coupon_code',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'shipping' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'number';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function paymentMethodLabel(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method] ?? $this->payment_method;
    }

    public function paymentStatusLabel(): string
    {
        return self::PAYMENT_STATUSES[$this->payment_status] ?? ucfirst($this->payment_status);
    }

    public function zoneLabel(): string
    {
        return self::SHIPPING_ZONES[$this->shipping_zone]['label'] ?? $this->shipping_zone;
    }

    public function isCancellable(): bool
    {
        return in_array($this->status, ['pending', 'processing'], true);
    }

    public static function shippingFor(string $zone, float $subtotalAfterDiscount): float
    {
        if ($subtotalAfterDiscount >= self::FREE_SHIPPING_OVER) {
            return 0.0;
        }

        return self::SHIPPING_ZONES[$zone]['fee'] ?? self::SHIPPING_ZONES['province']['fee'];
    }
}
