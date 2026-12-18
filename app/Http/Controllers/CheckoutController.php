<?php

namespace App\Http\Controllers;

use App\Mail\OrderPlaced;
use App\Models\Order;
use App\Services\Cart;
use App\Services\OrderPlacer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private Cart $cart) {}

    public function show(Request $request): View|RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your bag is empty. Add something first.');
        }

        $zone = old('shipping_zone', $request->session()->get('checkout.zone', 'phnom-penh'));

        return view('checkout.index', [
            'lines' => $this->cart->lines(),
            'totals' => $this->cart->totals($zone),
            'zone' => $zone,
            'user' => $request->user(),
        ]);
    }

    public function store(Request $request, OrderPlacer $placer): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{6,30}$/'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'shipping_zone' => ['required', Rule::in(array_keys(Order::shippingZones()))],
            'payment_method' => ['required', Rule::in(array_keys(Order::paymentMethods()))],
            'notes' => ['nullable', 'string', 'max:500'],
            'terms' => ['accepted'],
        ], [
            'phone.regex' => 'Please enter a valid phone number.',
            'terms.accepted' => 'Please accept the terms of sale to place your order.',
        ]);

        $request->session()->put('checkout.zone', $data['shipping_zone']);
        $order = $placer->place($data, $request->user());

        if ($user = $request->user()) {
            $user->fill(array_filter([
                'phone' => $user->phone ?: $data['phone'],
                'address' => $user->address ?: $data['address'],
                'city' => $user->city ?: $data['city'],
            ]))->save();
        }

        // Lets a guest view their own confirmation page.
        $request->session()->push('orders.placed', $order->number);

        // Online payments are confirmed by email once the money has arrived.
        if ($order->awaitsOnlinePayment()) {
            return redirect()->route('payment.show', $order);
        }

        try {
            Mail::to($order->customer_email)->send(new OrderPlaced($order));
        } catch (\Throwable $e) {
            Log::warning('Order confirmation email failed', ['order' => $order->number, 'error' => $e->getMessage()]);
        }

        return redirect()->route('checkout.success', $order);
    }

    public function success(Request $request, Order $order): View|RedirectResponse
    {
        abort_unless($order->isVisibleTo($request), 404);

        if ($order->awaitsOnlinePayment()) {
            return redirect()->route('payment.show', $order);
        }

        return view('checkout.success', ['order' => $order->load('items')]);
    }
}
