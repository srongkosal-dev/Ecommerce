<?php

use App\Models\Banner;
use App\Models\Product;
use Database\Seeders\ShopSeeder;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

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
