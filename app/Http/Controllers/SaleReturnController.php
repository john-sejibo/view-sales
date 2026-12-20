<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Services\ReturnService;
use Illuminate\Http\Request;

class SaleReturnController extends Controller
{
    public function store(Request $request, Sale $sale, ReturnService $service)
    {
        $data = $request->validate([
            'sale_item_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:1'],
            'reason' => ['nullable', 'string', 'max:200'],
        ]);

        $service->create($sale, (int) $data['sale_item_id'], (int) $data['quantity'], $data['reason'] ?? null, $request->user());

        return back()->with('success', 'Return recorded and stock updated.');
    }
}
