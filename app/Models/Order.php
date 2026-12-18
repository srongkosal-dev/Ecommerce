<?php

namespace App\Models;

use App\Services\Payments\PaymentService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;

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
        'khqr' => 'KHQR, pay with any bank app',
        'cod' => 'Cash on delivery',
        'aba' => 'ABA bank transfer',
    ];

    public const PAYMENT_STATUSES = [
        'unpaid' => 'Unpaid',
        'paid' => 'Paid',
        'refunded' => 'Refunded',
    ];

    /** Delivery zones with fees and times from Admin → Settings. */
    public static function shippingZones(): array
    {
        return [
            'phnom-penh' => [
                'name' => 'Phnom Penh',
                'days' => setting('shipping_days_phnom_penh'),
                'fee' => (float) setting('shipping_fee_phnom_penh'),
            ],
            'province' => [
                'name' => 'Other provinces',
                'days' => setting('shipping_days_province'),
                'fee' => (float) setting('shipping_fee_province'),
            ],
        ];
    }

    /** Payment methods switched on in Admin → Settings. */
    public static function paymentMethods(): array
    {
        return array_filter(
            self::PAYMENT_METHODS,
            fn ($key) => setting('payment_'.$key) && ($key !== 'khqr' || app(PaymentService::class)->isReady()),
            ARRAY_FILTER_USE_KEY,
        ) ?: ['cod' => self::PAYMENT_METHODS['cod']];
    }

    public static function freeShippingOver(): float
    {
        return (float) setting('free_shipping_over');
    }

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

    /** Every KHQR code made for this order. */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /** True while the customer still has to pay online before we pack the order. */
    public function awaitsOnlinePayment(): bool
    {
        return $this->payment_method === 'khqr' && $this->payment_status === 'unpaid' && $this->status === 'pending';
    }

    /** The owner, or the guest who placed it in this browser. */
    public function isVisibleTo(Request $request): bool
    {
        return ($request->user() && $this->user_id === $request->user()->id)
            || in_array($this->number, $request->session()->get('orders.placed', []), true);
    }

    public function statusStep(): int
    {
        return (int) array_search($this->status, ['pending', 'processing', 'shipped', 'delivered'], true);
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
        $zone = self::shippingZones()[$this->shipping_zone] ?? null;

        return $zone ? $zone['name'].' ('.$zone['days'].')' : $this->shipping_zone;
    }

    public function isCancellable(): bool
    {
        return in_array($this->status, ['pending', 'processing'], true);
    }

    /** Paid orders need a refund, so only staff can cancel those. */
    public function isCancellableByCustomer(): bool
    {
        return $this->status === 'pending' && $this->payment_status === 'unpaid'
            && $this->payments()->where('status', 'review')->doesntExist();
    }

    public static function shippingFor(string $zone, float $subtotalAfterDiscount): float
    {
        $freeOver = self::freeShippingOver();
        if ($freeOver > 0 && $subtotalAfterDiscount >= $freeOver) {
            return 0.0;
        }
        $zones = self::shippingZones();

        return ($zones[$zone] ?? $zones['province'])['fee'];
    }
}
