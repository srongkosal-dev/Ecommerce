<?php

return [
    // Shown to customers on the contact page, emails and order confirmation.
    'contact' => [
        'phone' => env('SHOP_PHONE', '+855 12 345 678'),
        'email' => env('SHOP_EMAIL', 'hello@khmerspotshop.com'),
        'address' => env('SHOP_ADDRESS', 'No. 88, Street 271, Toul Tompoung, Phnom Penh'),
        'hours' => env('SHOP_HOURS', 'Mon–Sun, 9:00–20:00'),
    ],

    // Bank details shown after an "ABA Pay / KHQR" order. Set real values in .env.
    'aba' => [
        'account_name' => env('SHOP_ABA_ACCOUNT_NAME', 'KHMER SPOT SHOP'),
        'account_number' => env('SHOP_ABA_ACCOUNT_NUMBER', '000 000 000'),
    ],
];
