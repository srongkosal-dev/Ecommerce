<?php

namespace App\Services\Payments;

use App\Models\Payment;
use Composer\CaBundle\CaBundle;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/** Bakong Open API: https://api-bakong.nbc.gov.kh/document */
class BakongGateway implements Gateway
{
    private const ERROR_KEY = 'payments.bakong.error';

    public function name(): string
    {
        return 'bakong';
    }

    public function problem(): ?string
    {
        $missing = array_filter([
            'BAKONG_ACCOUNT_ID' => ! config('payments.bakong.account_id'),
            'BAKONG_TOKEN' => ! config('payments.bakong.token'),
        ]);
        if ($missing) {
            return 'Add '.implode(' and ', array_keys($missing)).' to the .env file.';
        }
        $account = trim(config('payments.bakong.account_id'));
        if (! preg_match('/^[^@\s]+@[^@\s]+$/', $account) || strlen($account) > 32) {
            return 'BAKONG_ACCOUNT_ID must look like name@bank.';
        }
        if ($this->tokenExpiresAt()?->isPast()) {
            return 'The Bakong token has expired. Renew it and update BAKONG_TOKEN in the .env file.';
        }

        return null;
    }

    public function merchant(): array
    {
        return config('payments.bakong');
    }

    /** The token is a JWT, so its expiry can be read without calling Bakong. */
    public function tokenExpiresAt(): ?Carbon
    {
        $payload = explode('.', (string) config('payments.bakong.token'))[1] ?? '';
        $claims = json_decode((string) base64_decode(strtr($payload, '-_', '+/')), true);

        return is_numeric($claims['exp'] ?? null) ? Carbon::createFromTimestamp((int) $claims['exp']) : null;
    }

    /** Last connection problem, shown to the admin until a check succeeds. */
    public function lastError(): ?string
    {
        return Cache::get(self::ERROR_KEY);
    }

    public function check(Payment $payment): CheckResult
    {
        try {
            $response = Http::baseUrl(rtrim(config('payments.bakong.base_url'), '/'))
                ->withToken(config('payments.bakong.token'))
                ->withOptions(['verify' => CaBundle::getBundledCaBundlePath()])
                ->acceptJson()->connectTimeout(5)->timeout(10)
                ->post('/v1/check_transaction_by_md5', ['md5' => $payment->qr_md5]);
        } catch (\Throwable $e) {
            return $this->unavailable('Cannot reach Bakong: '.$e->getMessage());
        }

        $data = $response->json('data');
        if ($response->successful() && $response->json('responseCode') === 0 && is_array($data)) {
            if (empty($data['hash']) || ! is_numeric($data['amount'] ?? null) || empty($data['currency']) || empty($data['toAccountId'])) {
                return $this->unavailable('Bakong sent a reply that is missing payment details.');
            }
            Cache::forget(self::ERROR_KEY);

            return CheckResult::paid($data['hash'], (float) $data['amount'], $data['currency'], $data['toAccountId'], $data['fromAccountId'] ?? null);
        }

        // 1 = transaction not found yet, 3 = transaction failed (the customer can try again).
        $code = $response->json('errorCode');
        if (! in_array($response->status(), [401, 403, 429], true) && ! $response->serverError() && in_array($code, [1, 3], true)) {
            Cache::forget(self::ERROR_KEY);

            return CheckResult::notPaid($code === 3 ? 'The bank reported that the transfer failed.' : null);
        }

        return $this->unavailable(match ($response->status()) {
            401 => 'Bakong refused the token (401). It may have expired.',
            403 => 'Bakong refused this server (403). The API may only accept connections from Cambodia.',
            429 => 'Bakong says there are too many requests (429).',
            default => 'Bakong error, HTTP '.$response->status().($code ? ", code {$code}" : ''),
        });
    }

    private function unavailable(string $message): CheckResult
    {
        if (Cache::get(self::ERROR_KEY) !== $message) {
            Log::error('Bakong payment check failed', ['error' => $message]);
        }
        Cache::put(self::ERROR_KEY, $message, now()->addDay());

        return CheckResult::unavailable($message);
    }
}
