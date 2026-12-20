<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Services\ProfitService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private function range(Request $request): array
    {
        $from = $request->filled('from') ? Carbon::parse($request->query('from'))->startOfDay() : now()->startOfMonth();
        $to = $request->filled('to') ? Carbon::parse($request->query('to'))->endOfDay() : now()->endOfDay();
        if ($from->gt($to)) {
            [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
        }

        return [$from, $to];
    }

    public function profit(Request $request, ProfitService $profit)
    {
        [$from, $to] = $this->range($request);

        return view('reports.profit', [
            'from' => $from, 'to' => $to,
            's' => $profit->summary($from, $to),
            'daily' => $profit->daily($from, $to),
            'top' => $profit->topProducts($from, $to, 10),
            'expenses' => $profit->expensesByCategory($from, $to),
        ]);
    }

    public function sales(Request $request)
    {
        [$from, $to] = $this->range($request);
        $q = Sale::with(['customer', 'user'])->whereBetween('sale_date', [$from->toDateString(), $to->toDateString()])->orderBy('sale_date')->orderBy('id');

        if ($request->query('export') === 'csv') {
            return $this->csv('sales-'.$from->toDateString().'-to-'.$to->toDateString().'.csv',
                ['Invoice', 'Date', 'Customer', 'Cashier', 'Payment', 'Subtotal', 'Discount', 'Total', 'Cost', 'Profit', 'Paid'],
                $q->cursor()->map(fn ($s) => [$s->invoice_no, $s->sale_date->toDateString(), $s->customer?->name, $s->user?->name,
                    $s->payment_method, $s->subtotal, $s->discount, $s->total, $s->cost_total, $s->total - $s->cost_total, $s->amount_paid]));
        }

        return view('reports.sales', ['from' => $from, 'to' => $to, 'sales' => $q->paginate(25)->withQueryString()]);
    }

    public function stock(Request $request, ProfitService $profit)
    {
        $q = Product::with('category')->orderBy('name');

        if ($request->query('export') === 'csv') {
            return $this->csv('stock-report-'.now()->toDateString().'.csv',
                ['SKU', 'Product', 'Category', 'Stock', 'Cost', 'Price', 'Stock value (cost)', 'Stock value (retail)'],
                $q->cursor()->map(fn ($p) => [$p->sku, $p->name, $p->category?->name, $p->stock_qty, $p->cost_price, $p->selling_price,
                    $p->stock_qty * $p->cost_price, $p->stock_qty * $p->selling_price]));
        }

        return view('reports.stock', ['products' => $q->paginate(30)->withQueryString(), 'snap' => $profit->stockSnapshot()]);
    }

    private function csv(string $filename, array $header, iterable $rows)
    {
        return response()->streamDownload(function () use ($header, $rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // so Excel reads UTF-8 correctly
            fputcsv($out, $header);
            foreach ($rows as $row) {
                // Neutralise spreadsheet formula injection from user-entered text.
                fputcsv($out, array_map(fn ($v) => is_string($v) && preg_match('/^[=+\-@]/', $v) ? "'".$v : $v, $row instanceof \Illuminate\Support\Collection ? $row->all() : (array) $row));
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
