<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\Payments\BakongGateway;
use App\Services\Payments\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request, PaymentService $payments, BakongGateway $bakong): View
    {
        $status = array_key_exists((string) $request->query('status'), Payment::STATUSES) ? $request->query('status') : null;
        $search = trim((string) $request->query('q'));

        return view('admin.payments.index', [
            'payments' => Payment::with('order')
                ->when($status, fn ($q) => $q->where('status', $status))
                ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                    ->where('transaction_hash', 'like', $search.'%')
                    ->orWhere('payer_account', 'like', "%{$search}%")
                    ->orWhereHas('order', fn ($o) => $o->where('number', 'like', "%{$search}%")->orWhere('customer_name', 'like', "%{$search}%"))))
                ->latest('id')->paginate(25)->withQueryString(),
            'counts' => Payment::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'received' => [
                'today' => $this->received()->where('paid_at', '>=', today())->sum('amount'),
                'month' => $this->received()->where('paid_at', '>=', now()->startOfMonth())->sum('amount'),
            ],
            'status' => $status,
            'testMode' => $payments->isTestMode(),
            'problem' => $payments->gateway()->problem(),
            'lastError' => $payments->isTestMode() ? null : $bakong->lastError(),
            'tokenExpires' => $payments->isTestMode() ? null : $bakong->tokenExpiresAt(),
        ]);
    }

    /** Ask the bank again right now. */
    public function check(Payment $payment, PaymentService $payments): RedirectResponse
    {
        $state = $payments->refresh($payment, force: true);

        return match (true) {
            $payment->status === 'paid' => back()->with('success', 'Payment received. The order is marked as paid.'),
            $payment->status === 'review' => back()->with('error', 'Money arrived but needs your review: '.$payment->note),
            $state === 'unavailable' => back()->with('error', 'The bank could not be reached. Try again in a minute.'),
            default => back()->with('error', 'No payment found for this QR code yet.'),
        };
    }

    /** Staff dealt with a payment that needed review (refunded it or fixed the order). */
    public function handled(Payment $payment): RedirectResponse
    {
        if ($payment->status !== 'review') {
            return back()->with('error', 'This payment does not need a review.');
        }
        $payment->update(['status' => 'handled']);

        return back()->with('success', 'Marked as handled. Check that the order status is right too.');
    }

    /** Real money only: test payments are left out of the totals. */
    private function received()
    {
        return Payment::where('status', 'paid')->where('gateway', '!=', 'test');
    }
}
