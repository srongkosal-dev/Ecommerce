<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Collection;

/**
 * Session-backed shopping cart. Prices and stock are always re-read from the
 * database, so the session only stores product ids, size ids and quantities.
 */
class Cart
{
    private const KEY = 'cart';

    public const MAX_QTY = 10;

    private ?Collection $lines = null;

    public function __construct(private Session $session) {}

    public static function lineKey(int $productId, ?int $variantId): string
    {
        return $productId.'-'.($variantId ?? 0);
    }

    /** @return array<string, array{product_id:int, variant_id:?int, qty:int}> */
    private function raw(): array
    {
        return $this->session->get(self::KEY.'.items', []);
    }

    private function save(array $items): void
    {
        $this->session->put(self::KEY.'.items', $items);
        $this->lines = null;
    }

    /**
     * @return Collection<int, object{key:string, product:Product, variant:?ProductVariant, size:?string, qty:int, available:int, price:float, total:float}>
     */
    public function lines(): Collection
    {
        if ($this->lines !== null) {
            return $this->lines;
        }

        $raw = $this->raw();
        $products = Product::query()->active()->with(['category', 'images', 'variants'])
            ->whereIn('id', collect($raw)->pluck('product_id')->unique())
            ->get()->keyBy('id');

        $clean = [];
        $lines = collect();
        foreach ($raw as $key => $item) {
            $product = $products->get($item['product_id'] ?? 0);
            if (! $product) {
                continue; // product removed or hidden
            }
            $variant = null;
            if (! empty($item['variant_id'])) {
                $variant = $product->variants->firstWhere('id', $item['variant_id']);
                if (! $variant) {
                    continue; // size removed
                }
            } elseif ($product->hasSizes()) {
                continue; // a size is required now
            }
            $available = $variant ? $variant->stock : $product->stock;
            if ($available < 1) {
                continue; // sold out since it was added
            }
            $qty = max(1, min((int) $item['qty'], $available, self::MAX_QTY));
            $clean[$key] = ['product_id' => $product->id, 'variant_id' => $variant?->id, 'qty' => $qty];
            $lines->push((object) [
                'key' => $key,
                'product' => $product,
                'variant' => $variant,
                'size' => $variant?->size,
                'qty' => $qty,
                'available' => min($available, self::MAX_QTY),
                'price' => (float) $product->price,
                'total' => round((float) $product->price * $qty, 2),
            ]);
        }

        if ($clean !== $raw) {
            $this->session->put(self::KEY.'.items', $clean);
        }

        return $this->lines = $lines;
    }

    /** Adds a product (and size); returns the quantity now in the cart for that line. */
    public function add(Product $product, ?ProductVariant $variant, int $qty = 1): int
    {
        $available = $variant ? $variant->stock : $product->stock;
        $items = $this->raw();
        $key = self::lineKey($product->id, $variant?->id);
        $current = $items[$key]['qty'] ?? 0;
        $new = max(1, min($current + $qty, $available, self::MAX_QTY));
        $items[$key] = ['product_id' => $product->id, 'variant_id' => $variant?->id, 'qty' => $new];
        $this->save($items);

        return $new;
    }

    public function update(string $key, int $qty): void
    {
        $items = $this->raw();
        if (! isset($items[$key])) {
            return;
        }
        if ($qty < 1) {
            unset($items[$key]);
        } else {
            $items[$key]['qty'] = min($qty, self::MAX_QTY);
        }
        $this->save($items);
    }

    public function remove(string $key): void
    {
        $items = $this->raw();
        unset($items[$key]);
        $this->save($items);
    }

    public function clear(): void
    {
        $this->session->forget(self::KEY);
        $this->lines = null;
    }

    public function isEmpty(): bool
    {
        return $this->lines()->isEmpty();
    }

    public function count(): int
    {
        return (int) collect($this->raw())->sum('qty');
    }

    public function subtotal(): float
    {
        return round($this->lines()->sum('total'), 2);
    }

    public function coupon(): ?Coupon
    {
        $code = $this->session->get(self::KEY.'.coupon');

        return $code ? Coupon::where('code', $code)->first() : null;
    }

    /** Returns an error message, or null on success. */
    public function applyCoupon(string $code): ?string
    {
        $coupon = Coupon::where('code', strtoupper(trim($code)))->first();
        if (! $coupon) {
            return 'That discount code was not found.';
        }
        if ($problem = $coupon->problemFor($this->subtotal())) {
            return $problem;
        }
        $this->session->put(self::KEY.'.coupon', $coupon->code);

        return null;
    }

    public function removeCoupon(): void
    {
        $this->session->forget(self::KEY.'.coupon');
    }

    /** @return array{subtotal:float, discount:float, shipping:float, total:float, coupon:?Coupon, coupon_error:?string, free_over:float, to_free:float} */
    public function totals(string $zone = 'phnom-penh'): array
    {
        $subtotal = $this->subtotal();
        $coupon = $this->coupon();
        $couponError = $coupon?->problemFor($subtotal);
        $discount = ($coupon && ! $couponError) ? $coupon->discountFor($subtotal) : 0.0;
        $shipping = $subtotal > 0 ? Order::shippingFor($zone, $subtotal - $discount) : 0.0;
        $freeOver = Order::freeShippingOver();

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'shipping' => $shipping,
            'total' => round($subtotal - $discount + $shipping, 2),
            'coupon' => $couponError ? null : $coupon,
            'coupon_error' => $couponError,
            'free_over' => $freeOver,
            'to_free' => $freeOver > 0 ? max(0, round($freeOver - ($subtotal - $discount), 2)) : 0,
        ];
    }
}
