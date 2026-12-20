<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\SaleReturn;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReturnService
{
    public function create(Sale $sale, int $saleItemId, int $qty, ?string $reason, User $user): SaleReturn
    {
        return DB::transaction(function () use ($sale, $saleItemId, $qty, $reason, $user) {
            $item = SaleItem::where('sale_id', $sale->id)->lockForUpdate()->findOrFail($saleItemId);

            if ($qty < 1 || $qty > $item->returnable) {
                throw ValidationException::withMessages(['quantity' => "You can return at most {$item->returnable} unit(s) of this item."]);
            }

            // Refund the price actually paid (after the sale's discount share).
            $gross = $item->unit_price * $qty;
            $refund = $sale->subtotal > 0 ? (int) round($gross * $sale->total / $sale->subtotal) : 0;

            $item->returned_qty += $qty;
            $item->save();

            $product = Product::withTrashed()->lockForUpdate()->find($item->product_id);
            StockService::move($product, $qty, 'return', $sale->invoice_no, $user->id);

            return SaleReturn::create([
                'sale_id' => $sale->id,
                'sale_item_id' => $item->id,
                'user_id' => $user->id,
                'quantity' => $qty,
                'refund_amount' => $refund,
                'cost_amount' => $item->unit_cost * $qty,
                'reason' => $reason,
                'return_date' => now()->toDateString(),
            ]);
        });
    }
}
