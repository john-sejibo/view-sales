<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;

class StockService
{
    /**
     * Change a product's stock and write the movement. The product row must already be locked
     * (lockForUpdate) inside a DB transaction by the caller.
     */
    public static function move(Product $product, int $qty, string $type, ?string $reference = null, ?int $userId = null): StockMovement
    {
        $product->stock_qty += $qty;
        $product->saveQuietly(); // stock changes are logged in stock_movements, not in audit_logs

        return StockMovement::create([
            'product_id' => $product->id,
            'user_id' => $userId ?? auth()->id(),
            'type' => $type,
            'quantity' => $qty,
            'balance_after' => $product->stock_qty,
            'reference' => $reference,
        ]);
    }
}
