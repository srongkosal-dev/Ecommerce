<?php

namespace App\Services\Payments;

use App\Models\Payment;

interface Gateway
{
    public function name(): string;

    /** Why this gateway cannot be used right now, or null when it is ready. */
    public function problem(): ?string;

    /** @return array<string, ?string> merchant details printed in the QR code */
    public function merchant(): array;

    public function check(Payment $payment): CheckResult;
}
