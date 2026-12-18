<?php

namespace App\Services\Payments;

use App\Mail\OrderPlaced;
use App\Models\Order;
use App\Models\Payment;
use App\Services\OrderPlacer;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PaymentService
{
    public function __construct(private OrderPlacer $orders) {}

    public function isTestMode(): bool
    {
        return config('payments.mode') !== 'live';
    }

    /** The gateway used for new payments. */
    public function gateway(): Gateway
    {
        return app($this->isTestMode() ? TestGateway::class : BakongGateway::class);
    }

    public function isReady(): bool
    {
        return $this->gateway()->problem() === null;
    }

    /**
     * The QR code the customer should pay now. Reuses the current one while it
     * is valid. Returns null when the order can no longer be paid online.
     */
    public function start(Order $order): ?Payment
    {
        $gateway = $this->gateway();

        return DB::transaction(function () use ($order, $gateway) {
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            if (! $order->awaitsOnlinePayment() || $order->payments()->where('status', 'review')->exists()) {
                return null;
            }

            $current = $order->payments()->pending()->where('gateway', $gateway->name())->latest('id')->first();
            if ($current?->isPayable()) {
                return $current;
            }
            if ($gateway->problem() !== null || $order->payments()->count() >= config('payments.max_attempts')) {
                return null;
            }

            $now = now();
            $expires = $now->copy()->addMinutes(config('payments.qr_minutes'));
            $qr = Khqr::dynamic($gateway->merchant(), (float) $order->total, 'USD', $order->number, $now, $expires);

            return $order->payments()->create([
                'gateway' => $gateway->name(),
                'status' => 'pending',
                'amount' => $order->total,
                'currency' => 'USD',
                'qr' => $qr,
                'qr_md5' => md5($qr),
                'expires_at' => $expires,
            ]);
        });
    }

    /**
     * Asks the bank about every open QR code of this order. Returns false when
     * the bank could not be reached.
     */
    public function refreshOrder(Order $order, bool $force = false): bool
    {
        $reached = true;
        foreach ($order->payments()->pending()->get() as $payment) {
            $reached = $this->refresh($payment, $force) !== 'unavailable' && $reached;
        }
        $order->refresh();

        return $reached;
    }

    /** Returns the gateway state, or "skipped" when checked moments ago. */
    public function refresh(Payment $payment, bool $force = false): string
    {
        if ($payment->status !== 'pending') {
            return 'skipped';
        }
        // Several open tabs must not hammer the bank.
        if (! Cache::add('payments.check.'.$payment->id, true, 3) && ! $force) {
            return 'skipped';
        }

        $pastGrace = $payment->isPastGrace(); // decided before asking, so no late payment is missed
        $gateway = app($payment->gateway === 'test' ? TestGateway::class : BakongGateway::class);
        $result = $gateway->check($payment);

        if ($result->state === 'paid') {
            $this->settle($payment, $result);
        } elseif ($result->state === 'not_paid') {
            Payment::whereKey($payment->id)->pending()->update([
                'checked_at' => now(),
                'note' => $result->message,
                'status' => $pastGrace ? 'expired' : 'pending',
            ]);
        }
        $payment->refresh();

        return $result->state;
    }

    /** Checks open payments and releases stock of orders that were never paid. */
    public function sync(): array
    {
        $summary = ['checked' => 0, 'paid' => 0, 'cancelled' => 0];

        foreach (Payment::pending()->orderBy('checked_at')->limit(50)->get() as $payment) {
            $state = $this->refresh($payment);
            if ($state === 'unavailable') {
                break; // the bank is down: try again next time instead of waiting 50 times
            }
            $summary['checked'] += (int) ($state !== 'skipped');
            $summary['paid'] += (int) ($state === 'paid');
        }

        $deadline = now()->subMinutes(config('payments.qr_minutes') + config('payments.grace_minutes'));
        $unpaid = Order::where('payment_method', 'khqr')->where('payment_status', 'unpaid')->where('status', 'pending')
            ->where('created_at', '<', $deadline)
            ->whereDoesntHave('payments', fn ($q) => $q->whereIn('status', ['pending', 'paid', 'review', 'handled']))
            ->get();
        foreach ($unpaid as $order) {
            $summary['cancelled'] += (int) $this->orders->cancel($order, fn (Order $o) => $o->awaitsOnlinePayment(), releaseCoupon: true);
        }

        return $summary;
    }

    /** Records a confirmed transfer exactly once, after checking it is the right one. */
    private function settle(Payment $payment, CheckResult $result): void
    {
        $confirmed = DB::transaction(function () use ($payment, $result) {
            $order = Order::whereKey($payment->order_id)->lockForUpdate()->firstOrFail();
            $payment = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();
            if ($payment->status !== 'pending') {
                return null; // another request got here first
            }

            $details = ['checked_at' => now(), 'paid_at' => now(), 'payer_account' => $result->fromAccount];

            if (Payment::where('transaction_hash', $result->hash)->whereKeyNot($payment->id)->exists()) {
                $payment->update($details + ['status' => 'review', 'note' => 'This bank transfer is already linked to another payment.']);

                return null;
            }
            $details['transaction_hash'] = $result->hash;

            if ($problem = $this->mismatch($payment, $result)) {
                $payment->update($details + ['status' => 'review', 'note' => $problem]);

                return null;
            }
            if ($order->payment_status !== 'unpaid') {
                $payment->update($details + ['status' => 'review', 'note' => 'The order was already paid. Refund this extra payment.']);

                return null;
            }

            $order->payment_status = 'paid';
            if ($order->status === 'cancelled') {
                $order->save();
                $payment->update($details + ['status' => 'review', 'note' => 'Paid after the order was cancelled. Refund the customer.']);

                return null;
            }
            if ($order->status === 'pending') {
                $order->status = 'processing';
            }
            $order->save();
            $payment->update($details + ['status' => 'paid', 'note' => null]);

            return $order;
        });

        if ($confirmed) {
            $this->sendConfirmation($confirmed);
        } elseif ($payment->refresh()->status === 'review') {
            Log::warning('Payment needs review', ['payment' => $payment->id, 'reason' => $payment->note]);
        }
    }

    private function mismatch(Payment $payment, CheckResult $result): ?string
    {
        if ($result->currency !== $payment->currency || (int) round($result->amount * 100) !== (int) round((float) $payment->amount * 100)) {
            return "Expected {$payment->amount} {$payment->currency}, received ".number_format($result->amount, 2, '.', '')." {$result->currency}.";
        }

        // Tag 00 inside tag 29/30 is the account this QR code asked to be paid.
        preg_match('/^000201010212(?:29|30)\d{2}00(\d{2})/', $payment->qr, $m);
        $account = isset($m[1]) ? substr($payment->qr, strlen($m[0]), (int) $m[1]) : '';

        return strcasecmp($account, (string) $result->toAccount) === 0 ? null : 'The money went to a different account: '.$result->toAccount;
    }

    private function sendConfirmation(Order $order): void
    {
        try {
            Mail::to($order->customer_email)->send(new OrderPlaced($order->load('items')));
        } catch (\Throwable $e) {
            Log::warning('Order confirmation email failed', ['order' => $order->number, 'error' => $e->getMessage()]);
        }
    }
}
