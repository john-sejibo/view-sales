<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Services\SaleService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $q = Sale::with(['customer', 'user'])->latest('id');

        // Cashiers only see their own sales.
        if (! $request->user()->canSeeProfit()) {
            $q->where('user_id', $request->user()->id);
        }
        if ($term = trim((string) $request->query('q'))) {
            $q->where('invoice_no', 'like', '%'.addcslashes($term, '%_\\').'%');
        }
        if ($request->filled('from')) $q->whereDate('sale_date', '>=', $request->date('from'));
        if ($request->filled('to')) $q->whereDate('sale_date', '<=', $request->date('to'));

        return view('sales.index', ['sales' => $q->paginate(15)->withQueryString()]);
    }

    public function create()
    {
        $products = Product::where('is_active', true)->where('stock_qty', '>', 0)->orderBy('name')
            ->get(['id', 'sku', 'name', 'selling_price', 'stock_qty']); // cost is never sent to the browser here

        return view('sales.create', [
            'products' => $products,
            'customers' => Customer::orderBy('name')->get(['id', 'name', 'phone']),
        ]);
    }

    public function store(Request $request, SaleService $service)
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:100000'],
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'payment_method' => ['required', Rule::in(array_keys(config('business.payment_methods')))],
            'discount' => ['nullable', 'integer', 'min:0'],
            'amount_paid' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:200'],
        ]);

        $sale = $service->create($data, $request->user());

        return redirect()->route('sales.show', $sale)->with('success', 'Sale completed: '.$sale->invoice_no);
    }

    public function show(Request $request, Sale $sale)
    {
        abort_unless($request->user()->canSeeProfit() || $sale->user_id === $request->user()->id, 403);
        $sale->load(['items.product', 'customer', 'user', 'returns.item.product']);

        return view('sales.show', compact('sale'));
    }
}
