<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Cart;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private Cart $cart) {}

    public function index(Request $request): View
    {
        $zone = $request->session()->get('checkout.zone', 'phnom-penh');

        return view('cart.index', [
            'lines' => $this->cart->lines(),
            'totals' => $this->cart->totals($zone),
        ]);
    }

    public function add(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:'.Cart::MAX_QTY],
            'size' => ['nullable', 'string', 'max:20'],
        ]);

        $product = Product::active()->findOrFail($data['product_id']);

        if ($product->hasSizes() && ! $product->needsSizeChoice() && empty($data['size'])) {
            $data['size'] = $product->sizes[0];
        }
        if ($product->hasSizes()) {
            $request->merge(['size' => $data['size'] ?? null])->validate(['size' => ['required', Rule::in($product->sizes)]], [
                'size.required' => 'Please choose a size.',
                'size.in' => 'Please choose an available size.',
            ]);
        }
        $size = $product->hasSizes() ? $data['size'] : null;

        if (! $product->inStock()) {
            return $this->respond($request, false, "Sorry, {$product->name} is sold out.");
        }

        $this->cart->add($product, $size, (int) ($data['quantity'] ?? 1));
        $message = $product->name.($size ? " (size {$size})" : '').' added to your bag.';

        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout');
        }

        return $this->respond($request, true, $message);
    }

    public function update(Request $request, string $key): RedirectResponse
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:'.Cart::MAX_QTY]]);
        $this->cart->update($key, (int) $data['quantity']);

        return back()->with('success', 'Cart updated.');
    }

    public function remove(string $key): RedirectResponse
    {
        $this->cart->remove($key);

        return back()->with('success', 'Item removed from your bag.');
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

    private function respond(Request $request, bool $ok, string $message): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => $ok, 'message' => $message, 'count' => $this->cart->count()], $ok ? 200 : 422);
        }

        return back()->with($ok ? 'success' : 'error', $message);
    }
}
