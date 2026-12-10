<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    /** Reads a store setting (admin → Settings), falling back to config/shop.php. */
    function setting(string $key, mixed $default = null): mixed
    {
        return Setting::read($key, $default);
    }
}

if (! function_exists('money')) {
    function money(float|int|string|null $amount): string
    {
        return '$'.number_format((float) $amount, 2);
    }
}
