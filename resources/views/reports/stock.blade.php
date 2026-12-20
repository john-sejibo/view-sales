@extends('layouts.app')
@section('title', 'Stock report')
@section('content')
@php($from = now()->startOfMonth())@php($to = now())
<div class="page-head"><h1><i class="bi bi-bar-chart-line me-2"></i>Stock report</h1>
  <a class="btn btn-soft" href="{{ route('reports.stock', ['export' => 'csv']) }}"><i class="bi bi-filetype-csv me-1"></i> Export CSV</a></div>
@include('reports._filter', ['from' => $from, 'to' => $to])
<div class="row g-3 mb-3">
  <div class="col-6 col-md-3"><div class="card kpi"><div class="label">Active products</div><div class="value">{{ $snap['products'] }}</div></div></div>
  <div class="col-6 col-md-3"><div class="card kpi"><div class="label">Units on hand</div><div class="value">{{ number_format($snap['units']) }}</div></div></div>
  <div class="col-6 col-md-3"><div class="card kpi"><div class="label">Value at cost</div><div class="value">{{ money($snap['cost_value']) }}</div></div></div>
  <div class="col-6 col-md-3"><div class="card kpi"><div class="label">Value at selling price</div><div class="value">{{ money($snap['retail_value']) }}</div></div></div>
</div>
<div class="card"><div class="table-wrap"><table class="table table-hover">
  <thead><tr><th>SKU</th><th>Product</th><th>Category</th><th class="num">Stock</th><th class="num">Cost</th><th class="num">Price</th><th class="num">Value (cost)</th></tr></thead><tbody>
  @foreach($products as $p)
    <tr><td>{{ $p->sku }}</td><td>{{ $p->name }}</td><td>{{ $p->category?->name ?? '-' }}</td>
      <td class="num"><span class="badge-soft {{ $p->stock_qty <= $p->reorder_level ? ($p->stock_qty <= 0 ? 'b-red' : 'b-amber') : 'b-green' }}">{{ $p->stock_qty }}</span></td>
      <td class="num">{{ money($p->cost_price) }}</td><td class="num">{{ money($p->selling_price) }}</td><td class="num">{{ money($p->stock_qty * $p->cost_price) }}</td></tr>
  @endforeach</tbody></table></div>
  @include('partials.pager', ['paginator' => $products])</div>
@endsection
