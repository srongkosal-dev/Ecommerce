<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seeds a demo store. The two accounts below are for local development only:
     * change or delete them before going live.
     */
    public function run(): void
    {
        if (! User::where('email', 'admin@spotshop.test')->exists()) {
            User::factory()->create([
                'name' => 'Store Admin',
                'email' => 'admin@spotshop.test',
                'password' => 'password',
                'is_admin' => true,
            ]);
        }

        if (! User::where('email', 'customer@spotshop.test')->exists()) {
            User::factory()->create([
                'name' => 'Sokha Pich',
                'email' => 'customer@spotshop.test',
                'password' => 'password',
                'phone' => '012 345 678',
                'address' => 'No. 12, Street 310, BKK1',
                'city' => 'Phnom Penh',
            ]);
        }

        $this->call(ShopSeeder::class);
    }
}
