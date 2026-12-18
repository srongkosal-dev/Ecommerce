<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderPlacer
{
    public function __construct(private Cart $cart) {}

    /**
     * Creates the order, decrements stock and records coupon usage atomically.
     *
     * @param  array<string, mixed>  $data  validated checkout data
     */
    public function place(array $data, ?User $user): Order
    {
        $lines = $this->cart->lines();
        if ($lines->isEmpty()) {
            throw ValidationException::withMessages(['cart' => 'Your cart is empty.']);
        }

        $order = DB::transaction(function () use ($data, $user, $lines) {
            $subtotal = 0.0;
            $items = [];

            foreach ($lines as $line) {
                /** @var Product $product */
                $product = Product::whereKey($line->product->id)->lockForUpdate()->first();
                $variant = $line->variant ? ProductVariant::whereKey($line->variant->id)->lockForUpdate()->first() : null;
                $available = $variant ? $variant->stock : ($product?->stock ?? 0);
                if (! $product || ! $product->is_active || ($line->variant && ! $variant) || $available < $line->qty) {
                    $label = $line->product->name.($line->size ? " (size {$line->size})" : '');
                    throw ValidationException::withMessages([
                        'cart' => "Sorry, only {$available} of “{$label}” left in stock. Please update your bag.",
                    ]);
                }

                $variant?->decrement('stock', $line->qty);
                $product->decrement('stock', $line->qty);
                $product->increment('sold_count', $line->qty);

                $lineTotal = round((float) $product->price * $line->qty, 2);
                $subtotal += $lineTotal;
                $items[] = [
                    'product_id' => $product->id,
                    'variant_id' => $variant?->id,
                    'product_name' => $product->name,
                    'product_image' => $product->image ?: $product->category?->image,
                    'size' => $line->size,
                    'price' => $product->price,
                    'quantity' => $line->qty,
                    'line_total' => $lineTotal,
                ];
            }

            $discount = 0.0;
            $couponCode = null;
            if ($coupon = $this->cart->coupon()) {
                $coupon = Coupon::whereKey($coupon->id)->lockForUpdate()->first();
                if ($coupon && ! $coupon->problemFor($subtotal)) {
                    $discount = $coupon->discountFor($subtotal);
                    $couponCode = $coupon->code;
                    $coupon->increment('used_count');
                }
            }

            $shipping = Order::shippingFor($data['shipping_zone'], $subtotal - $discount);

            $order = Order::create([
                'number' => $this->newNumber(),
                'user_id' => $user?->id,
                'status' => 'pending',
                'payment_method' => $data['payment_method'],
                'payment_status' => 'unpaid',
                'customer_name' => $data['name'],
                'customer_email' => $data['email'],
                'customer_phone' => $data['phone'],
                'shipping_address' => $data['address'],
                'shipping_city' => $data['city'],
                'shipping_zone' => $data['shipping_zone'],
                'notes' => $data['notes'] ?? null,
                'subtotal' => round($subtotal, 2),
                'discount' => $discount,
                'shipping' => $shipping,
                'total' => round($subtotal - $discount + $shipping, 2),
                'coupon_code' => $couponCode,
            ]);
            $order->items()->createMany($items);

            return $order;
        });

        $this->cart->clear();

        return $order->load('items');
    }

    /**
     * Cancels an order once and puts its items back in stock. $allowed is
     * checked on the locked row, so a payment that lands at the same moment wins.
     *
     * @param  callable(Order): bool  $allowed
     */
    public function cancel(Order $order, callable $allowed, bool $releaseCoupon = false): bool
    {
        $cancelled = DB::transaction(function () use ($order, $allowed, $releaseCoupon) {
            $fresh = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            if ($fresh->status === 'cancelled' || ! $allowed($fresh)) {
                return false;
            }
            $fresh->update(['status' => 'cancelled']);
            $this->restock($fresh->load('items'));
            if ($releaseCoupon && $fresh->coupon_code) {
                Coupon::where('code', $fresh->coupon_code)->where('used_count', '>', 0)->decrement('used_count');
            }

            return true;
        });
        $order->refresh();

        return $cancelled;
    }

    /** Puts stock back when an order is cancelled. */
    private function restock(Order $order): void
    {
        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                if ($item->variant_id) {
                    ProductVariant::whereKey($item->variant_id)->increment('stock', $item->quantity);
                }
                if ($item->product_id) {
                    Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                    Product::whereKey($item->product_id)->where('sold_count', '>=', $item->quantity)
                        ->decrement('sold_count', $item->quantity);
                }
            }
        });
    }

    private function newNumber(): string
    {
        do {
            $number = 'KS-'.now()->format('ymd').'-'.strtoupper(Str::random(5));
        } while (Order::where('number', $number)->exists());

        return $number;
    }
}
