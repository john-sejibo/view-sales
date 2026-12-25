@extends('layouts.app')
@section('title', 'Profit & loss')
@section('content')
<div class="page-head"><h1><i class="bi bi-bar-chart-line me-2"></i>Profit & loss</h1>
  <button class="btn btn-soft no-print" type="button" data-print data-no-lock><i class="bi bi-printer me-1"></i> Print</button></div>
@include('reports._filter', ['from' => $from, 'to' => $to])
<div class="text-muted mb-3">{{ $from->format('d M Y') }} to {{ $to->format('d M Y') }}</div>

<div class="row g-3 mb-3">
  <div class="col-12 col-lg-5">
    <div class="card h-100"><div class="card-header">Statement</div>
      <div class="card-body">
        <div class="total-row"><span>Gross sales</span><span>{{ money($s['gross_sales']) }}</span></div>
        <div class="total-row text-muted"><span>Less: discounts</span><span>- {{ money($s['discounts']) }}</span></div>
        <div class="total-row text-muted"><span>Less: refunds (returns)</span><span>- {{ money($s['refunds']) }}</span></div>
        <div class="total-row fw-bold"><span>Net sales</span><span>{{ money($s['net_sales']) }}</span></div>
        <div class="total-row text-muted"><span>Less: cost of goods sold</span><span>- {{ money($s['cogs']) }}</span></div>
        <div class="total-row fw-bold"><span>Gross profit ({{ $s['margin'] }}%)</span><span class="{{ $s['gross_profit'] >= 0 ? 'profit-pos' : 'profit-neg' }}">{{ money($s['gross_profit']) }}</span></div>
        <div class="total-row text-muted"><span>Less: expenses</span><span>- {{ money($s['expenses']) }}</span></div>
        <div class="total-row grand"><span>Net profit</span><span class="{{ $s['net_profit'] >= 0 ? 'profit-pos' : 'profit-neg' }}">{{ money($s['net_profit']) }}</span></div>
      </div></div>
  </div>
  <div class="col-12 col-lg-7">
    <div class="card h-100"><div class="card-header">Sales and profit by day</div><div class="card-body" style="height:320px"><canvas id="reportChart"></canvas></div></div>
  </div>
</div>

<div class="row g-3">
  <div class="col-12 col-lg-7"><div class="card h-100"><div class="card-header">Best-selling products</div>
    <div class="table-wrap"><table class="table"><thead><tr><th>Product</th><th class="num">Units</th><th class="num">Revenue</th><th class="num">Profit</th></tr></thead><tbody>
    @forelse($top as $p)<tr><td>{{ $p->name }}</td><td class="num">{{ $p->qty }}</td><td class="num">{{ money($p->revenue) }}</td><td class="num profit-pos">{{ money($p->profit) }}</td></tr>
    @empty <tr><td colspan="4" class="text-muted text-center py-4">No sales in this period.</td></tr> @endforelse</tbody></table></div></div></div>
  <div class="col-12 col-lg-5"><div class="card h-100"><div class="card-header">Expenses by category</div>
    <div class="table-wrap"><table class="table"><thead><tr><th>Category</th><th class="num">Amount</th></tr></thead><tbody>
    @forelse($expenses as $e)<tr><td>{{ $e->category }}</td><td class="num">{{ money($e->tot) }}</td></tr>
    @empty <tr><td colspan="2" class="text-muted text-center py-4">No expenses in this period.</td></tr> @endforelse</tbody></table></div></div></div>
</div>
<script type="application/json" id="chart-report">{!! json_encode(['labels' => array_column($daily, 'label'), 'sales' => array_column($daily, 'sales'), 'profit' => array_column($daily, 'profit')], JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@endsection
@push('scripts')<script src="{{ asset('vendor/chartjs/chart.umd.js') }}"></script>@endpush
