<?php

namespace App\Services\Payments;

/** What a gateway says about one QR code. */
final class CheckResult
{
    private function __construct(
        public readonly string $state, // paid | not_paid | unavailable
        public readonly ?string $hash = null,
        public readonly ?float $amount = null,
        public readonly ?string $currency = null,
        public readonly ?string $toAccount = null,
        public readonly ?string $fromAccount = null,
        public readonly ?string $message = null,
    ) {}

    public static function paid(string $hash, float $amount, string $currency, string $toAccount, ?string $fromAccount): self
    {
        return new self('paid', $hash, $amount, strtoupper($currency), $toAccount, $fromAccount);
    }

    public static function notPaid(?string $message = null): self
    {
        return new self('not_paid', message: $message);
    }

    /** We could not find out. Never treat this as "not paid". */
    public static function unavailable(string $message): self
    {
        return new self('unavailable', message: $message);
    }
}
