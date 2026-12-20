<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PurchaseService
{
    /**
     * @param array{items: array<int, array{product_id:int, quantity:int, unit_cost:int}>, supplier_id?:?int,
     *              purchase_date:string, notes?:?string} $data
     */
    public function create(array $data, User $user): Purchase
    {
        return DB::transaction(function () use ($data, $user) {
            $products = Product::whereIn('id', collect($data['items'])->pluck('product_id')->unique())
                ->lockForUpdate()->get()->keyBy('id');

            $purchase = Purchase::create([
                'reference' => 'PUR-'.Str::random(12),
                'supplier_id' => $data['supplier_id'] ?? null,
                'user_id' => $user->id,
                'purchase_date' => $data['purchase_date'],
                'total' => 0,
                'notes' => $data['notes'] ?? null,
            ]);
            $purchase->reference = 'PUR-'.now()->format('ymd').'-'.str_pad((string) $purchase->id, 5, '0', STR_PAD_LEFT);

            $total = 0;
            foreach ($data['items'] as $row) {
                $product = $products->get((int) $row['product_id']);
                if (! $product) {
                    throw ValidationException::withMessages(['items' => 'A selected product no longer exists.']);
                }
                $qty = (int) $row['quantity'];
                $cost = (int) $row['unit_cost'];
                $subtotal = $qty * $cost;
                $total += $subtotal;

                $purchase->items()->create([
                    'product_id' => $product->id, 'quantity' => $qty, 'unit_cost' => $cost, 'subtotal' => $subtotal,
                ]);

                // Weighted-average cost keeps profit realistic when buying at different prices.
                $onHand = max(0, $product->stock_qty);
                $product->cost_price = (int) round((($onHand * $product->cost_price) + $subtotal) / ($onHand + $qty));
                StockService::move($product, $qty, 'purchase', $purchase->reference, $user->id);
            }

            $purchase->total = $total;
            $purchase->save();

            return $purchase;
        });
    }
}
