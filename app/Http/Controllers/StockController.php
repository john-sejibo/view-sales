<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $q = StockMovement::with(['product', 'user'])->latest('id');
        if ($request->filled('product_id')) {
            $q->where('product_id', (int) $request->query('product_id'));
        }
        if ($request->filled('type')) {
            $q->where('type', $request->query('type'));
        }

        return view('stock.index', [
            'movements' => $q->paginate(20)->withQueryString(),
            'products' => Product::orderBy('name')->get(['id', 'name', 'sku', 'stock_qty']),
        ]);
    }

    /** Manual correction after a physical stock count (damage, loss, miscount). */
    public function adjust(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'new_quantity' => ['required', 'integer', 'min:0', 'max:10000000'],
            'reason' => ['required', 'string', 'max:150'],
        ]);

        DB::transaction(function () use ($data, $request) {
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);
            $diff = (int) $data['new_quantity'] - $product->stock_qty;
            if ($diff !== 0) {
                StockService::move($product, $diff, 'adjustment', $data['reason'], $request->user()->id);
            }
        });

        return back()->with('success', 'Stock adjusted.');
    }
}
