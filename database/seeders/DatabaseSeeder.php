<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Production-safe seed: only the first admin, base categories and default settings.
     * Set SEED_ADMIN_EMAIL / SEED_ADMIN_PASSWORD in .env to choose your own admin login.
     * Sample data for demos: php artisan db:seed --class=DemoDataSeeder
     */
    public function run(): void
    {
        $email = env('SEED_ADMIN_EMAIL', 'admin@example.com');
        $password = env('SEED_ADMIN_PASSWORD', 'ChangeMe#2026');

        User::updateOrCreate(['email' => $email], [
            'name' => 'System Admin',
            'password' => $password,
            'role' => 'admin',
            'is_active' => true,
        ]);

        foreach (['General', 'Food & Groceries', 'Drinks', 'Household', 'Electronics', 'Stationery'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }

        Setting::put('business_name', Setting::get('business_name', env('APP_NAME', 'Leo Sale')));
        Setting::put('currency', Setting::get('currency', 'TSh'));
        Setting::put('admin_email', Setting::get('admin_email', config('business.admin_email')));
        Setting::put('low_stock_email', Setting::get('low_stock_email', '1'));

        $this->command?->warn("Admin login: {$email} (change the password after first sign-in).");
    }
}
