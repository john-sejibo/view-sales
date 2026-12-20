<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Services\PurchaseService;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        $q = Purchase::with(['supplier', 'user'])->latest('id');
        if ($term = trim((string) $request->query('q'))) {
            $q->where('reference', 'like', '%'.addcslashes($term, '%_\\').'%');
        }

        return view('purchases.index', ['purchases' => $q->paginate(15)->withQueryString()]);
    }

    public function create()
    {
        return view('purchases.create', [
            'products' => Product::where('is_active', true)->orderBy('name')->get(['id', 'sku', 'name', 'cost_price', 'stock_qty']),
            'suppliers' => Supplier::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request, PurchaseService $service)
    {
        $data = $request->validate([
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'purchase_date' => ['required', 'date', 'before_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:200'],
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'items.*.unit_cost' => ['required', 'integer', 'min:0', 'max:999999999999'],
        ]);

        $purchase = $service->create($data, $request->user());

        return redirect()->route('purchases.show', $purchase)->with('success', 'Purchase saved and stock increased.');
    }

    public function show(Purchase $purchase)
    {
        $purchase->load(['items.product', 'supplier', 'user']);

        return view('purchases.show', compact('purchase'));
    }
}
