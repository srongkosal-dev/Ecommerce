<?php

/*
| Online payments (Bakong KHQR).
|
| test  Nothing leaves this computer. The payment page gets a "Simulate
|       payment" button. Only works while APP_ENV is local or testing.
| live  Real money. Needs BAKONG_ACCOUNT_ID and BAKONG_TOKEN in .env.
|
| These values stay in .env on purpose: the receiving account must not be
| changeable from the admin panel, and the token must never reach Git.
*/

return [
    'mode' => env('PAYMENT_MODE', 'test'),

    // Minutes a QR code can be paid, and how long after that we keep looking
    // for a late payment before the order is cancelled and stock released.
    'qr_minutes' => 15,
    'grace_minutes' => 10,
    'max_attempts' => 5,

    'bakong' => [
        'base_url' => env('BAKONG_BASE_URL', 'https://api-bakong.nbc.gov.kh'),
        'token' => env('BAKONG_TOKEN'),
        'account_id' => env('BAKONG_ACCOUNT_ID'), // like yourname@aclb
        'merchant_name' => env('BAKONG_MERCHANT_NAME', 'Khmer Spot Shop'),
        'merchant_city' => env('BAKONG_MERCHANT_CITY', 'Phnom Penh'),
        // Only for corporate KHQR merchants. Leave empty for a personal/solo account.
        'merchant_id' => env('BAKONG_MERCHANT_ID'),
        'acquiring_bank' => env('BAKONG_ACQUIRING_BANK'),
    ],
];
