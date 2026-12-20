@extends('layouts.app')
@section('title', $purchase->reference)
@section('content')
<div class="page-head"><h1>{{ $purchase->reference }}</h1><a href="{{ route('purchases.index') }}" class="btn btn-soft"><i class="bi bi-arrow-left me-1"></i> Purchases</a></div>
<div class="card" style="max-width:860px">
  <div class="card-body">
    <div class="row g-3 mb-3">
      <div class="col-6 col-md-3"><div class="text-muted small">Date</div>{{ $purchase->purchase_date->format('d M Y') }}</div>
      <div class="col-6 col-md-3"><div class="text-muted small">Supplier</div>{{ $purchase->supplier?->name ?? '-' }}</div>
      <div class="col-6 col-md-3"><div class="text-muted small">Recorded by</div>{{ $purchase->user?->name }}</div>
      <div class="col-6 col-md-3"><div class="text-muted small">Notes</div>{{ $purchase->notes ?: '-' }}</div>
    </div>
    <div class="table-wrap"><table class="table">
      <thead><tr><th>Product</th><th class="num">Qty</th><th class="num">Unit cost</th><th class="num">Amount</th></tr></thead>
      <tbody>@foreach($purchase->items as $i)<tr><td>{{ $i->product?->name }}</td><td class="num">{{ $i->quantity }}</td><td class="num">{{ money($i->unit_cost) }}</td><td class="num">{{ money($i->subtotal) }}</td></tr>@endforeach</tbody>
      <tfoot><tr><th colspan="3" class="num">Total</th><th class="num">{{ money($purchase->total) }}</th></tr></tfoot>
    </table></div>
  </div>
</div>
@endsection
