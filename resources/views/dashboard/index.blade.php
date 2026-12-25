@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
@php($m = $month)
<div class="page-head">
  <div>
    <h1>Business overview</h1>
    <div class="text-muted">{{ now()->format('F Y') }} so far</div>
  </div>
  <a href="{{ route('sales.create') }}" class="btn btn-primary"><i class="bi bi-cart-plus me-1"></i> New sale</a>
</div>

<div class="row g-3 mb-3">
  @if($showProfit)
  <div class="col-12 col-xl-4">
    <div class="card kpi hero-profit">
      <div class="label">Net profit this month</div>
      <div class="value">{{ money($m['net_profit']) }}</div>
      <div class="sub">Gross profit {{ money($m['gross_profit']) }} &minus; expenses {{ money($m['expenses']) }}<br>Margin {{ $m['margin'] }}% on net sales</div>
    </div>
  </div>
  @endif
  <div class="col-6 col-md-4 {{ $showProfit ? 'col-xl-2' : 'col-xl-3' }}">
    <div class="card kpi"><span class="ico ico-green"><i class="bi bi-cash-stack"></i></span>
      <div class="label">Sales today</div><div class="value">{{ money($today['net_sales']) }}</div>
      <div class="sub">{{ $today['sales_count'] }} sale(s)</div></div>
  </div>
  <div class="col-6 col-md-4 {{ $showProfit ? 'col-xl-2' : 'col-xl-3' }}">
    <div class="card kpi"><span class="ico ico-blue"><i class="bi bi-calendar-month"></i></span>
      <div class="label">Sales this month</div><div class="value">{{ money($m['net_sales']) }}</div>
      <div class="sub">{{ $m['sales_count'] }} sale(s)</div></div>
  </div>
  @if($showProfit)
  <div class="col-6 col-md-4 col-xl-2">
    <div class="card kpi"><span class="ico ico-red"><i class="bi bi-wallet2"></i></span>
      <div class="label">Expenses</div><div class="value">{{ money($m['expenses']) }}</div>
      <div class="sub">This month</div></div>
  </div>
  @endif
  <div class="col-6 col-md-4 {{ $showProfit ? 'col-xl-2' : 'col-xl-3' }}">
    <div class="card kpi"><span class="ico ico-amber"><i class="bi bi-exclamation-triangle"></i></span>
      <div class="label">Low stock</div><div class="value">{{ $stock['low'] }}</div>
      <div class="sub">of {{ $stock['products'] }} active products</div></div>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-12 col-xl-8">
    <div class="card h-100">
      <div class="card-header">Last 14 days</div>
      <div class="card-body" style="height:310px"><canvas id="trendChart"></canvas></div>
    </div>
  </div>
  <div class="col-12 col-xl-4">
    <div class="card h-100">
      <div class="card-header">Payment methods (month)</div>
      <div class="card-body" style="height:310px">
        @if($payments->isEmpty())<div class="text-muted text-center py-5">No sales yet this month.</div>@else<canvas id="payChart"></canvas>@endif
      </div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-12 col-lg-6 col-xl-4">
    <div class="card h-100">
      <div class="card-header">Top products (month)</div>
      <div class="table-wrap"><table class="table">
        <thead><tr><th>Product</th><th class="num">Sold</th>@if($showProfit)<th class="num">Profit</th>@endif</tr></thead>
        <tbody>
        @forelse($top as $p)
          <tr><td>{{ $p->name }}</td><td class="num">{{ $p->qty }}</td>@if($showProfit)<td class="num profit-pos">{{ money($p->profit) }}</td>@endif</tr>
        @empty <tr><td colspan="3" class="text-muted text-center py-4">No data yet.</td></tr> @endforelse
        </tbody></table></div>
    </div>
  </div>
  <div class="col-12 col-lg-6 col-xl-4">
    <div class="card h-100">
      <div class="card-header d-flex justify-content-between"><span>Low stock alerts</span>
        @if($showProfit)<a href="{{ route('purchases.create') }}" class="small">Restock</a>@endif</div>
      <div class="table-wrap"><table class="table">
        <thead><tr><th>Product</th><th class="num">Left</th><th class="num">Alert at</th></tr></thead>
        <tbody>
        @forelse($lowStock as $p)
          <tr><td>{{ $p->name }}</td><td class="num"><span class="badge-soft {{ $p->stock_qty <= 0 ? 'b-red' : 'b-amber' }}">{{ $p->stock_qty }}</span></td><td class="num">{{ $p->reorder_level }}</td></tr>
        @empty <tr><td colspan="3" class="text-muted text-center py-4"><i class="bi bi-check-circle me-1"></i> All stock levels are healthy.</td></tr> @endforelse
        </tbody></table></div>
    </div>
  </div>
  <div class="col-12 col-xl-4">
    <div class="card h-100">
      <div class="card-header d-flex justify-content-between"><span>Recent sales</span><a href="{{ route('sales.index') }}" class="small">View all</a></div>
      <div class="table-wrap"><table class="table">
        <thead><tr><th>Invoice</th><th>Customer</th><th class="num">Total</th></tr></thead>
        <tbody>
        @forelse($recent as $s)
          <tr><td><a href="{{ route('sales.show', $s) }}">{{ $s->invoice_no }}</a></td><td>{{ $s->customer?->name ?? 'Walk-in' }}</td><td class="num">{{ money($s->total) }}</td></tr>
        @empty <tr><td colspan="3" class="text-muted text-center py-4">No sales yet.</td></tr> @endforelse
        </tbody></table></div>
    </div>
  </div>
</div>

@if($showProfit)
<div class="card mt-3"><div class="card-body d-flex flex-wrap gap-4 justify-content-between">
  <div><div class="text-muted small">Stock value at cost</div><div class="h5 mb-0">{{ money($stock['cost_value']) }}</div></div>
  <div><div class="text-muted small">Stock value at selling price</div><div class="h5 mb-0">{{ money($stock['retail_value']) }}</div></div>
  <div><div class="text-muted small">Units on hand</div><div class="h5 mb-0">{{ number_format($stock['units']) }}</div></div>
  <div><div class="text-muted small">Unpaid credit this month</div><div class="h5 mb-0 {{ $m['unpaid'] > 0 ? 'profit-neg' : '' }}">{{ money($m['unpaid']) }}</div></div>
</div></div>
@endif

<script type="application/json" id="chart-trend">{!! json_encode(['labels' => array_column($daily, 'label'), 'sales' => array_column($daily, 'sales'), 'profit' => array_column($daily, 'profit'), 'showProfit' => $showProfit], JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
<script type="application/json" id="chart-pay">{!! json_encode(['labels' => $payments->map(fn ($p) => config('business.payment_methods')[$p->payment_method] ?? $p->payment_method)->values(), 'values' => $payments->pluck('tot')->map(fn ($v) => (int) $v)->values()], JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@endsection
@push('scripts')<script src="{{ asset('vendor/chartjs/chart.umd.js') }}"></script>@endpush
