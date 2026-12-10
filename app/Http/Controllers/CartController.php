<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Cart;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private Cart $cart) {}

    public function index(Request $request): View
    {
        return view('cart.index', [
            'lines' => $this->cart->lines(),
            'totals' => $this->cart->totals($request->session()->get('checkout.zone', 'phnom-penh')),
        ]);
    }

    /** The slide-out bag, rendered for the drawer. */
    public function drawer(): JsonResponse
    {
        return $this->json(true, null);
    }

    public function add(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'variant_id' => ['nullable', 'integer'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:'.Cart::MAX_QTY],
        ]);

        $product = Product::active()->with('variants')->findOrFail($data['product_id']);
        $variant = null;

        if ($product->hasSizes()) {
            $variant = ! empty($data['variant_id'])
                ? $product->variants->firstWhere('id', (int) $data['variant_id'])
                : $product->singleVariant();
            if (! $variant) {
                return $this->fail($request, 'Please choose a size.', 'variant_id');
            }
            if (! $variant->inStock()) {
                return $this->fail($request, "Sorry, size {$variant->size} is sold out.", 'variant_id');
            }
        } elseif (! $product->inStock()) {
            return $this->fail($request, "Sorry, {$product->name} is sold out.");
        }

        $this->cart->add($product, $variant, (int) ($data['quantity'] ?? 1));

        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout');
        }

        $message = $product->name.($variant && $product->needsSizeChoice() ? " (size {$variant->size})" : '').' added to your bag.';
        if ($request->expectsJson()) {
            return $this->json(true, $message);
        }

        return back()->with('success', $message);
    }

    public function update(Request $request, string $key): RedirectResponse|JsonResponse
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:'.Cart::MAX_QTY]]);
        $this->cart->update($key, (int) $data['quantity']);

        return $request->expectsJson() ? $this->json(true, null) : back()->with('success', 'Bag updated.');
    }

    public function remove(Request $request, string $key): RedirectResponse|JsonResponse
    {
        $this->cart->remove($key);

        return $request->expectsJson() ? $this->json(true, 'Item removed.') : back()->with('success', 'Item removed from your bag.');
    }

    public function clear(): RedirectResponse
    {
        $this->cart->clear();

        return redirect()->route('cart.index')->with('success', 'Your bag is now empty.');
    }

    public function applyCoupon(Request $request): RedirectResponse
    {
        $data = $request->validate(['code' => ['required', 'string', 'max:40']]);

        if ($error = $this->cart->applyCoupon($data['code'])) {
            return back()->withErrors(['code' => $error])->withInput();
        }

        return back()->with('success', 'Discount code applied.');
    }

    public function removeCoupon(): RedirectResponse
    {
        $this->cart->removeCoupon();

        return back()->with('success', 'Discount code removed.');
    }

    private function json(bool $ok, ?string $message, int $status = 200): JsonResponse
    {
        return response()->json([
            'ok' => $ok,
            'message' => $message,
            'count' => $this->cart->count(),
            'drawer' => view('cart._drawer', [
                'lines' => $this->cart->lines(),
                'totals' => $this->cart->totals(session('checkout.zone', 'phnom-penh')),
            ])->render(),
        ], $status);
    }

    private function fail(Request $request, string $message, string $field = 'cart'): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => false, 'message' => $message, 'errors' => [$field => [$message]]], 422);
        }

        return back()->withErrors([$field => $message])->with('error', $message);
    }
}
