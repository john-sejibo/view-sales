@extends('layouts.app')
@section('title', 'Sales report')
@section('content')
<div class="page-head"><h1><i class="bi bi-bar-chart-line me-2"></i>Sales report</h1>
  <a class="btn btn-soft" href="{{ route('reports.sales', array_merge(request()->only('from','to'), ['export' => 'csv'])) }}"><i class="bi bi-filetype-csv me-1"></i> Export CSV</a></div>
@include('reports._filter', ['from' => $from, 'to' => $to])
<div class="card"><div class="table-wrap"><table class="table table-hover">
  <thead><tr><th>Invoice</th><th>Date</th><th>Customer</th><th>Payment</th><th class="num">Total</th><th class="num">Cost</th><th class="num">Profit</th></tr></thead><tbody>
  @forelse($sales as $s)
    <tr><td><a href="{{ route('sales.show', $s) }}">{{ $s->invoice_no }}</a></td><td>{{ $s->sale_date->format('d M Y') }}</td><td>{{ $s->customer?->name ?? 'Walk-in' }}</td>
      <td>{{ config('business.payment_methods')[$s->payment_method] ?? $s->payment_method }}</td><td class="num">{{ money($s->total) }}</td><td class="num">{{ money($s->cost_total) }}</td>
      <td class="num profit-pos">{{ money($s->total - $s->cost_total) }}</td></tr>
  @empty <tr><td colspan="7" class="text-center text-muted py-5">No sales in this period.</td></tr> @endforelse</tbody></table></div>
  @include('partials.pager', ['paginator' => $sales])</div>
@endsection
