<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Services\ProfitService;

class DashboardController extends Controller
{
    public function index(ProfitService $profit)
    {
        $user = auth()->user();
        $today = now()->startOfDay();
        $monthStart = now()->startOfMonth();
        $trendFrom = now()->subDays(13)->startOfDay();

        $data = [
            'today' => $profit->summary($today, $today),
            'month' => $profit->summary($monthStart, now()),
            'daily' => $profit->daily($trendFrom, now()),
            'top' => $profit->topProducts($monthStart, now(), 5),
            'payments' => $profit->paymentBreakdown($monthStart, now()),
            'stock' => $profit->stockSnapshot(),
            'lowStock' => Product::lowStock()->orderBy('stock_qty')->limit(6)->get(),
            'recent' => Sale::with(['customer', 'user'])->latest('id')->limit(6)->get(),
            'showProfit' => $user->canSeeProfit(),
        ];

        return view('dashboard.index', $data);
    }
}
