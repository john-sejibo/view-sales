<?php

namespace App\Services;

use App\Mail\LowStockMail;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SaleService
{
    /**
     * @param array{items: array<int, array{product_id:int, quantity:int}>, customer_id?:?int, payment_method:string,
     *              discount?:int, amount_paid?:?int, notes?:?string} $data
     */
    public function create(array $data, User $user): Sale
    {
        $lowStock = collect();

        $sale = DB::transaction(function () use ($data, $user, &$lowStock) {
            // Merge duplicate lines (same product added twice).
            $lines = [];
            foreach ($data['items'] as $row) {
                $id = (int) $row['product_id'];
                $lines[$id] = ($lines[$id] ?? 0) + (int) $row['quantity'];
            }

            // Lock the rows so two cashiers can't sell the last unit at the same time.
            $products = Product::whereIn('id', array_keys($lines))
                ->where('is_active', true)->lockForUpdate()->get()->keyBy('id');

            $subtotal = 0;
            $costTotal = 0;
            $rows = [];

            foreach ($lines as $id => $qty) {
                $product = $products->get($id);
                if (! $product) {
                    throw ValidationException::withMessages(['items' => 'One of the products is no longer available.']);
                }
                if ($product->stock_qty < $qty) {
                    throw ValidationException::withMessages([
                        'items' => "Not enough stock for {$product->name}. Available: {$product->stock_qty}, requested: {$qty}.",
                    ]);
                }
                // Prices always come from the database, never from the browser.
                $line = $product->selling_price * $qty;
                $subtotal += $line;
                $costTotal += $product->cost_price * $qty;
                $rows[] = [$product, $qty, $line];
            }

            $discount = min(max(0, (int) ($data['discount'] ?? 0)), $subtotal);
            $total = $subtotal - $discount;
            $method = $data['payment_method'];

            if ($method === 'credit' && empty($data['customer_id'])) {
                throw ValidationException::withMessages(['customer_id' => 'Select a customer for credit sales.']);
            }

            $paid = $method === 'credit' ? min($total, max(0, (int) ($data['amount_paid'] ?? 0))) : $total;

            $sale = Sale::create([
                'invoice_no' => 'TMP-'.Str::random(12),
                'customer_id' => $data['customer_id'] ?? null,
                'user_id' => $user->id,
                'payment_method' => $method,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
                'cost_total' => $costTotal,
                'amount_paid' => $paid,
                'sale_date' => $data['sale_date'] ?? now()->toDateString(),
                'notes' => $data['notes'] ?? null,
            ]);

            $sale->invoice_no = 'INV-'.now()->format('ymd').'-'.str_pad((string) $sale->id, 5, '0', STR_PAD_LEFT);
            $sale->saveQuietly();

            foreach ($rows as [$product, $qty, $line]) {
                $before = $product->stock_qty;
                $sale->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'unit_price' => $product->selling_price,
                    'unit_cost' => $product->cost_price, // snapshot of cost at time of sale
                    'subtotal' => $line,
                ]);
                StockService::move($product, -$qty, 'sale', $sale->invoice_no, $user->id);

                if ($before > $product->reorder_level && $product->stock_qty <= $product->reorder_level) {
                    $lowStock->push($product);
                }
            }

            return $sale;
        });

        $this->notifyLowStock($lowStock);

        return $sale;
    }

    private function notifyLowStock($products): void
    {
        if ($products->isEmpty() || Setting::get('low_stock_email', '1') !== '1') {
            return;
        }

        try {
            Mail::to(Setting::get('admin_email', config('business.admin_email')))->send(new LowStockMail($products));
        } catch (\Throwable $e) {
            report($e); // a mail problem must never block a sale
        }
    }
}
