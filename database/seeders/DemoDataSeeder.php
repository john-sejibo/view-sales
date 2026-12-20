<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Supplier;
use App\Models\User;
use App\Services\PurchaseService;
use App\Services\SaleService;
use Illuminate\Database\Seeder;

/** Sample data so every screen has something to show. NOT for production. */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(DatabaseSeeder::class);
        mt_srand(2026);

        $admin = User::where('role', 'admin')->first();
        $pw = 'Demo#Pass2026';
        $manager = User::updateOrCreate(['email' => 'manager@example.com'], ['name' => 'Asha Manager', 'password' => $pw, 'role' => 'manager', 'is_active' => true]);
        $cashier = User::updateOrCreate(['email' => 'cashier@example.com'], ['name' => 'Juma Cashier', 'password' => $pw, 'role' => 'cashier', 'is_active' => true]);

        $cat = fn ($n) => Category::firstOrCreate(['name' => $n])->id;
        $suppliers = collect(['Kariakoo Wholesalers', 'Azam Distributors', 'Mwanza Traders'])
            ->map(fn ($n) => Supplier::firstOrCreate(['name' => $n], ['phone' => '07'.mt_rand(10000000, 99999999)]));
        $customers = collect(['Neema Joseph', 'Baraka Mushi', 'Zawadi Hassan', 'Rehema Said'])
            ->map(fn ($n) => Customer::firstOrCreate(['name' => $n], ['phone' => '07'.mt_rand(10000000, 99999999)]));

        $catalog = [
            ['SUG-001', 'Sugar 1kg', 'Food & Groceries', 2600, 3200],
            ['RIC-001', 'Rice 1kg', 'Food & Groceries', 2400, 3000],
            ['OIL-001', 'Cooking oil 1L', 'Food & Groceries', 5200, 6500],
            ['FLO-001', 'Wheat flour 2kg', 'Food & Groceries', 4300, 5200],
            ['SAL-001', 'Salt 1kg', 'Food & Groceries', 700, 1000],
            ['TEA-001', 'Tea leaves 250g', 'Food & Groceries', 1800, 2500],
            ['SOD-001', 'Soda 500ml', 'Drinks', 700, 1000],
            ['WAT-001', 'Drinking water 1.5L', 'Drinks', 800, 1200],
            ['JUI-001', 'Juice 1L', 'Drinks', 2200, 3000],
            ['SOA-001', 'Laundry soap bar', 'Household', 1600, 2200],
            ['DET-001', 'Detergent 1kg', 'Household', 4800, 6000],
            ['CHG-001', 'Phone charger', 'Electronics', 6000, 10000],
            ['EAR-001', 'Earphones', 'Electronics', 3500, 6000],
            ['NOT-001', 'Notebook A4', 'Stationery', 1200, 2000],
            ['PEN-001', 'Pen (blue)', 'Stationery', 250, 500],
        ];
        foreach ($catalog as [$sku, $name, $c, $cost, $price]) {
            Product::firstOrCreate(['sku' => $sku], ['name' => $name, 'category_id' => $cat($c), 'cost_price' => $cost,
                'selling_price' => $price, 'stock_qty' => 0, 'reorder_level' => 10]);
        }
        $products = Product::all();

        Setting::put('low_stock_email', '0'); // do not email during seeding

        // Opening purchase 30 days ago.
        (new PurchaseService)->create([
            'supplier_id' => $suppliers->first()->id,
            'purchase_date' => now()->subDays(30)->toDateString(),
            'notes' => 'Opening stock',
            'items' => $products->map(fn ($p) => ['product_id' => $p->id, 'quantity' => mt_rand(60, 140), 'unit_cost' => $p->cost_price])->all(),
        ], $manager);

        // A restock purchase two weeks ago at slightly different costs.
        (new PurchaseService)->create([
            'supplier_id' => $suppliers->last()->id,
            'purchase_date' => now()->subDays(14)->toDateString(),
            'items' => $products->random(6)->map(fn ($p) => ['product_id' => $p->id, 'quantity' => mt_rand(20, 50), 'unit_cost' => (int) round($p->cost_price * 1.04)])->all(),
        ], $manager);

        // About 3 months of daily sales would be too heavy; 30 days is enough.
        $service = new SaleService;
        $methods = ['cash', 'cash', 'cash', 'mobile', 'mobile', 'card', 'credit'];
        for ($d = 29; $d >= 0; $d--) {
            foreach (range(1, mt_rand(2, 6)) as $_) {
                $items = $products->random(mt_rand(1, 4))->map(fn ($p) => ['product_id' => $p->id, 'quantity' => mt_rand(1, 3)])->values()->all();
                $method = $methods[array_rand($methods)];
                try {
                    $service->create([
                        'items' => $items,
                        'customer_id' => $method === 'credit' ? $customers->random()->id : (mt_rand(0, 3) === 0 ? $customers->random()->id : null),
                        'payment_method' => $method,
                        'discount' => mt_rand(0, 4) === 0 ? 500 : 0,
                        'amount_paid' => 0,
                        'sale_date' => now()->subDays($d)->toDateString(),
                    ], mt_rand(0, 1) ? $cashier : $manager);
                } catch (\Throwable) {
                    // stock ran out for a random pick: skip it
                }
            }
        }

        foreach ([['Rent', 300000], ['Electricity', 45000], ['Transport', 30000], ['Salaries', 400000], ['Internet & phone', 25000], ['Marketing', 40000]] as $i => [$category, $amount]) {
            Expense::create(['user_id' => $admin->id, 'category' => $category, 'amount' => $amount,
                'expense_date' => now()->subDays(25 - $i * 4)->toDateString(), 'description' => 'Sample expense']);
        }

        Setting::put('low_stock_email', '1');
        $this->command?->info('Demo data created. Logins: admin (from .env), manager@example.com, cashier@example.com; demo password: Demo#Pass2026');
    }
}
