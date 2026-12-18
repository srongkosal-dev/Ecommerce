<?php

use App\Models\Banner;
use App\Models\Product;
use App\Services\Payments\PaymentService;
use Database\Seeders\ShopSeeder;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Safe to run every time: creates the database if missing, applies new
// migrations, adds the demo catalogue only when the store is empty.
Artisan::command('shop:setup', function () {
    if (config('database.default') === 'sqlite') {
        $path = config('database.connections.sqlite.database');
        if ($path !== ':memory:' && ! file_exists($path)) {
            touch($path);
            $this->info('Created the SQLite database.');
        }
    }

    $this->call('migrate', ['--force' => true]);

    if (Product::count() === 0) {
        $this->info('Adding the demo catalogue...');
        $this->call('db:seed', ['--force' => true]);
    } elseif (Banner::count() === 0) {
        ShopSeeder::seedBanners(); // stores created before banners existed
        $this->info('Added the homepage banners.');
    }

    if (! file_exists(public_path('storage'))) {
        $this->call('storage:link');
    }
})->purpose('Prepare the database and storage for Khmer Spot Shop');

// Confirms payments even when the customer closed the page, and cancels
// orders that were never paid so their stock can be sold again.
Artisan::command('payments:sync', function (PaymentService $payments) {
    $done = $payments->sync();
    $this->info("Checked {$done['checked']}, paid {$done['paid']}, cancelled {$done['cancelled']}.");
})->purpose('Check open KHQR payments and release unpaid orders');

Schedule::command('payments:sync')->everyMinute()->withoutOverlapping(10);
