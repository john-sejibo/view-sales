<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleReturn;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

/**
 * Single place where profit is calculated:
 *   Net sales    = sales total (after discounts) - refunds
 *   COGS         = cost of items sold - cost of items returned
 *   Gross profit = net sales - COGS
 *   Net profit   = gross profit - expenses
 */
class ProfitService
{
    public function summary(CarbonInterface $from, CarbonInterface $to): array
    {
        $f = $from->toDateString();
        $t = $to->toDateString();

        $s = Sale::whereBetween('sale_date', [$f, $t])
            ->selectRaw('COUNT(*) c, COALESCE(SUM(subtotal),0) sub, COALESCE(SUM(discount),0) disc, COALESCE(SUM(total),0) tot, COALESCE(SUM(cost_total),0) cost, COALESCE(SUM(amount_paid),0) paid')
            ->first();

        $r = SaleReturn::whereBetween('return_date', [$f, $t])
            ->selectRaw('COALESCE(SUM(refund_amount),0) refund, COALESCE(SUM(cost_amount),0) cost')->first();

        $expenses = (int) Expense::whereBetween('expense_date', [$f, $t])->sum('amount');

        $netSales = (int) $s->tot - (int) $r->refund;
        $cogs = (int) $s->cost - (int) $r->cost;
        $gross = $netSales - $cogs;

        return [
            'sales_count' => (int) $s->c,
            'gross_sales' => (int) $s->sub,
            'discounts' => (int) $s->disc,
            'refunds' => (int) $r->refund,
            'net_sales' => $netSales,
            'cogs' => $cogs,
            'gross_profit' => $gross,
            'expenses' => $expenses,
            'net_profit' => $gross - $expenses,
            'margin' => $netSales > 0 ? round($gross / $netSales * 100, 1) : 0,
            'unpaid' => (int) $s->tot - (int) $s->paid,
        ];
    }

    /** Daily sales + profit (before expenses) for charts. */
    public function daily(CarbonInterface $from, CarbonInterface $to): array
    {
        $rows = Sale::whereBetween('sale_date', [$from->toDateString(), $to->toDateString()])
            ->selectRaw('sale_date d, SUM(total) tot, SUM(cost_total) cost')
            ->groupBy('sale_date')->get()->keyBy(fn ($r) => substr((string) $r->d, 0, 10));

        $out = [];
        for ($d = $from->copy()->startOfDay(); $d->lte($to); $d = $d->copy()->addDay()) {
            $key = $d->toDateString();
            $row = $rows->get($key);
            $out[] = [
                'date' => $key,
                'label' => $d->format('d M'),
                'sales' => (int) ($row->tot ?? 0),
                'profit' => (int) (($row->tot ?? 0) - ($row->cost ?? 0)),
            ];
        }

        return $out;
    }

    public function topProducts(CarbonInterface $from, CarbonInterface $to, int $limit = 5)
    {
        return DB::table('sale_items')
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->join('products', 'products.id', '=', 'sale_items.product_id')
            ->whereBetween('sales.sale_date', [$from->toDateString(), $to->toDateString()])
            ->groupBy('products.id', 'products.name')
            ->selectRaw('products.name, SUM(sale_items.quantity - sale_items.returned_qty) qty, SUM(sale_items.subtotal) revenue, (SUM(sale_items.unit_price * (sale_items.quantity - sale_items.returned_qty)) - SUM(sale_items.unit_cost * (sale_items.quantity - sale_items.returned_qty))) profit')
            ->orderByDesc('qty')->limit($limit)->get();
    }

    public function paymentBreakdown(CarbonInterface $from, CarbonInterface $to)
    {
        return Sale::whereBetween('sale_date', [$from->toDateString(), $to->toDateString()])
            ->selectRaw('payment_method, COUNT(*) c, SUM(total) tot')->groupBy('payment_method')->get();
    }

    public function expensesByCategory(CarbonInterface $from, CarbonInterface $to)
    {
        return Expense::whereBetween('expense_date', [$from->toDateString(), $to->toDateString()])
            ->selectRaw('category, SUM(amount) tot')->groupBy('category')->orderByDesc('tot')->get();
    }

    public function stockSnapshot(): array
    {
        $r = Product::where('is_active', true)
            ->selectRaw('COUNT(*) c, COALESCE(SUM(stock_qty),0) units, COALESCE(SUM(stock_qty * cost_price),0) cost_value, COALESCE(SUM(stock_qty * selling_price),0) retail_value')
            ->first();

        return [
            'products' => (int) $r->c,
            'units' => (int) $r->units,
            'cost_value' => (int) $r->cost_value,
            'retail_value' => (int) $r->retail_value,
            'low' => Product::lowStock()->count(),
        ];
    }
}
