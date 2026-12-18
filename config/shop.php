<?php

/*
| Default store settings. Every value here can be changed from
| Admin → Settings without touching code; this file is only the fallback.
*/

return [
    'defaults' => [
        // Store
        'store_name' => env('APP_NAME', 'Khmer Spot Shop'),
        'store_tagline' => 'Football culture, every day',
        'announcement' => 'Free delivery on orders over $75 | Cash on delivery nationwide | 14-day free size exchanges',

        // Contact
        'contact_phone' => env('SHOP_PHONE', '+855 12 345 678'),
        'contact_email' => env('SHOP_EMAIL', 'hello@khmerspotshop.com'),
        'contact_address' => env('SHOP_ADDRESS', 'No. 88, Street 271, Toul Tompoung, Phnom Penh'),
        // Pin for the map on the contact page: "latitude, longitude" copied from Google Maps.
        'map_location' => env('SHOP_MAP_LOCATION', '11.5391717, 104.9100788'),
        'contact_hours' => env('SHOP_HOURS', 'Mon–Sun, 9:00–20:00'),
        'telegram' => '@khmerspotshop',
        'social_facebook' => 'https://www.facebook.com/',
        'social_instagram' => 'https://www.instagram.com/',
        'social_tiktok' => 'https://www.tiktok.com/',

        // Delivery
        'free_shipping_over' => 75,
        'shipping_fee_phnom_penh' => 2,
        'shipping_fee_province' => 4,
        'shipping_days_phnom_penh' => '1–2 days',
        'shipping_days_province' => '2–4 days',

        // Payments
        'payment_khqr' => 1,
        'payment_cod' => 1,
        'payment_aba' => 1,
        'aba_account_name' => env('SHOP_ABA_ACCOUNT_NAME', 'KHMER SPOT SHOP'),
        'aba_account_number' => env('SHOP_ABA_ACCOUNT_NUMBER', '000 000 000'),

        // Catalogue
        'low_stock_threshold' => 5,
        'products_per_page' => 24,
    ],

    // How the admin Settings page groups and labels the fields above.
    'groups' => [
        'Store' => [
            'store_name' => ['Store name', 'text'],
            'store_tagline' => ['Tagline', 'text'],
            'announcement' => ['Announcement bar (separate messages with |)', 'text'],
        ],
        'Contact & social' => [
            'contact_phone' => ['Phone', 'text'],
            'contact_email' => ['Email', 'email'],
            'contact_address' => ['Store address', 'text'],
            'map_location' => ['Map pin (right-click your shop in Google Maps and copy the numbers, e.g. 11.5391, 104.9100)', 'text'],
            'contact_hours' => ['Opening hours', 'text'],
            'telegram' => ['Telegram', 'text'],
            'social_facebook' => ['Facebook URL', 'url'],
            'social_instagram' => ['Instagram URL', 'url'],
            'social_tiktok' => ['TikTok URL', 'url'],
        ],
        'Delivery' => [
            'free_shipping_over' => ['Free delivery over (USD, 0 = never)', 'number'],
            'shipping_fee_phnom_penh' => ['Phnom Penh fee (USD)', 'number'],
            'shipping_days_phnom_penh' => ['Phnom Penh delivery time', 'text'],
            'shipping_fee_province' => ['Provinces fee (USD)', 'number'],
            'shipping_days_province' => ['Provinces delivery time', 'text'],
        ],
        'Payments' => [
            'payment_khqr' => ['Accept KHQR online payment (confirmed automatically)', 'bool'],
            'payment_cod' => ['Accept cash on delivery', 'bool'],
            'payment_aba' => ['Accept ABA bank transfer (you confirm it yourself)', 'bool'],
            'aba_account_name' => ['ABA account name', 'text'],
            'aba_account_number' => ['ABA account number', 'text'],
        ],
        'Catalogue' => [
            'low_stock_threshold' => ['“Only a few left” warning at (units)', 'number'],
            'products_per_page' => ['Products per page', 'number'],
        ],
    ],
];
