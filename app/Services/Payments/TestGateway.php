<?php

namespace App\Services\Payments;

use App\Models\Payment;
use Illuminate\Support\Facades\Cache;

/** Pretend bank for trying the shop on your own computer. Moves no money. */
class TestGateway implements Gateway
{
    private const ACCOUNT = 'test_shop@test';

    public function name(): string
    {
        return 'test';
    }

    public function problem(): ?string
    {
        return app()->environment('local', 'testing')
            ? null
            : 'Test mode is blocked on a public website. Set PAYMENT_MODE=live in the .env file.';
    }

    /** Never prints the real account, so nobody can send real money in test mode. */
    public function merchant(): array
    {
        return ['account_id' => self::ACCOUNT, 'merchant_name' => 'TEST ONLY', 'merchant_city' => 'Phnom Penh'];
    }

    public function simulatePayment(Payment $payment, ?float $amount = null): void
    {
        Cache::put('payments.test.'.$payment->qr_md5, $amount ?? (float) $payment->amount, now()->addDay());
    }

    public function check(Payment $payment): CheckResult
    {
        $amount = Cache::get('payments.test.'.$payment->qr_md5);

        return $amount === null
            ? CheckResult::notPaid()
            : CheckResult::paid('test-'.$payment->qr_md5, (float) $amount, $payment->currency, self::ACCOUNT, 'customer@test');
    }
}
