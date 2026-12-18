<?php

namespace App\Services\Payments;

use Carbon\CarbonInterface;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Builds dynamic KHQR strings (EMV merchant-presented QR) as described in the
 * National Bank of Cambodia "KHQR SDK Documentation" v2.9.
 */
class Khqr
{
    private const CURRENCIES = ['USD' => '840', 'KHR' => '116'];

    /**
     * @param  array{account_id: string, merchant_name: string, merchant_city?: ?string, merchant_id?: ?string, acquiring_bank?: ?string}  $merchant
     */
    public static function dynamic(
        array $merchant,
        float $amount,
        string $currency,
        string $billNumber,
        CarbonInterface $createdAt,
        CarbonInterface $expiresAt,
    ): string {
        $account = trim($merchant['account_id']);
        if (! preg_match('/^[^@\s]+@[^@\s]+$/', $account) || strlen($account) > 32) {
            throw new InvalidArgumentException('The Bakong account ID must look like name@bank (32 characters or less).');
        }
        if ($amount <= 0 || ! isset(self::CURRENCIES[$currency])) {
            throw new InvalidArgumentException('A dynamic KHQR needs a positive amount in USD or KHR.');
        }

        // Tag 30 is for corporate merchants, tag 29 for solo merchants.
        $corporate = ! empty($merchant['merchant_id']) && ! empty($merchant['acquiring_bank']);
        $accountInfo = self::tag('00', $account);
        if ($corporate) {
            $accountInfo .= self::tag('01', self::text($merchant['merchant_id'], 32))
                .self::tag('02', self::text($merchant['acquiring_bank'], 32));
        }

        $qr = self::tag('00', '01')
            .self::tag('01', '12')
            .self::tag($corporate ? '30' : '29', $accountInfo)
            .self::tag('52', '5999')
            .self::tag('53', self::CURRENCIES[$currency])
            .self::tag('54', number_format($amount, $currency === 'KHR' ? 0 : 2, '.', ''))
            .self::tag('58', 'KH')
            .self::tag('59', self::text($merchant['merchant_name'], 25) ?: 'Shop')
            .self::tag('60', self::text($merchant['merchant_city'] ?? '', 15) ?: 'Phnom Penh')
            .self::tag('62', self::tag('01', self::text($billNumber, 25)))
            .self::tag('99', self::tag('00', (string) $createdAt->getTimestampMs())
                .self::tag('01', (string) $expiresAt->getTimestampMs()))
            .'6304';

        return $qr.self::crc($qr);
    }

    /** CRC-16/CCITT-FALSE over everything up to and including "6304". */
    public static function crc(string $data): string
    {
        $crc = 0xFFFF;
        foreach (unpack('C*', $data) as $byte) {
            $crc ^= $byte << 8;
            for ($i = 0; $i < 8; $i++) {
                $crc = ($crc & 0x8000) ? (($crc << 1) ^ 0x1021) & 0xFFFF : ($crc << 1) & 0xFFFF;
            }
        }

        return sprintf('%04X', $crc);
    }

    private static function tag(string $id, string $value): string
    {
        return $id.sprintf('%02d', strlen($value)).$value;
    }

    /** Plain ASCII keeps the byte lengths right in every bank app. */
    private static function text(string $value, int $max): string
    {
        return trim(substr(trim(Str::ascii($value)), 0, $max));
    }
}
