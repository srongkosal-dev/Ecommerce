<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderPlacer;
use App\Services\Payments\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('account.index', [
            'orders' => $user->orders()->with('items')->withCount('items')->paginate(10),
            'stats' => [
                'orders' => $user->orders()->count(),
                'spent' => (float) $user->orders()->where('status', '!=', 'cancelled')->sum('total'),
                'wishlist' => $user->wishlist()->count(),
            ],
        ]);
    }

    public function order(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        return view('account.order', ['order' => $order->load('items.product')]);
    }

    public function cancel(Request $request, Order $order, OrderPlacer $placer, PaymentService $payments): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        // Make sure the customer has not just paid before giving the stock away.
        if ($order->awaitsOnlinePayment()) {
            $payments->refreshOrder($order, force: true);
        }

        if (! $placer->cancel($order, fn (Order $o) => $o->isCancellableByCustomer())) {
            return back()->with('error', 'This order can no longer be cancelled online. Please contact us.');
        }

        return back()->with('success', 'Order '.$order->number.' has been cancelled.');
    }

    public function profile(Request $request): View
    {
        return view('account.profile', ['user' => $request->user()]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
        ]);

        $user->update($data);

        return back()->with('success', 'Profile saved.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $request->user()->update(['password' => $data['password']]);

        return back()->with('success', 'Password updated.');
    }
}
