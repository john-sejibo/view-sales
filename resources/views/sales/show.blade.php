@extends('layouts.app')
@section('title', $sale->invoice_no)
@section('content')
@php($canReturn = auth()->user()->canSeeProfit())
<div class="page-head no-print">
  <h1>{{ $sale->invoice_no }}</h1>
  <div class="d-flex gap-2">
    <a href="{{ route('sales.index') }}" class="btn btn-soft"><i class="bi bi-arrow-left me-1"></i> Sales</a>
    <button class="btn btn-primary" type="button" data-print data-no-lock><i class="bi bi-printer me-1"></i> Print receipt</button>
  </div>
</div>

<div class="invoice">
  <div class="card mb-3"><div class="card-body">
    <div class="d-flex justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <div class="h4 mb-1">{{ setting('business_name', config('app.name')) }}</div>
        <div class="text-muted">{{ setting('business_address') }}@if(setting('business_phone')) &middot; {{ setting('business_phone') }}@endif</div>
      </div>
      <div class="text-md-end">
        <div class="fw-bold">{{ $sale->invoice_no }}</div>
        <div class="text-muted">{{ $sale->sale_date->format('d M Y') }}</div>
        <div class="text-muted">Cashier: {{ $sale->user?->name }}</div>
      </div>
    </div>
    <div class="mb-3"><span class="text-muted">Customer:</span> {{ $sale->customer?->name ?? 'Walk-in customer' }}</div>

    <div class="table-wrap"><table class="table">
      <thead><tr><th>Item</th><th class="num">Qty</th><th class="num">Price</th><th class="num">Amount</th></tr></thead>
      <tbody>
      @foreach($sale->items as $i)
        <tr><td>{{ $i->product?->name }}@if($i->returned_qty)<span class="badge-soft b-amber ms-2">{{ $i->returned_qty }} returned</span>@endif</td>
          <td class="num">{{ $i->quantity }}</td><td class="num">{{ money($i->unit_price) }}</td><td class="num">{{ money($i->subtotal) }}</td></tr>
      @endforeach
      </tbody></table></div>

    <div class="ms-auto mt-3" style="max-width:320px">
      <div class="total-row"><span class="text-muted">Subtotal</span><span>{{ money($sale->subtotal) }}</span></div>
      <div class="total-row"><span class="text-muted">Discount</span><span>- {{ money($sale->discount) }}</span></div>
      <div class="total-row grand"><span>Total</span><span>{{ money($sale->total) }}</span></div>
      <div class="total-row"><span class="text-muted">Paid ({{ config('business.payment_methods')[$sale->payment_method] ?? $sale->payment_method }})</span><span>{{ money($sale->amount_paid) }}</span></div>
      @if($sale->balance > 0)<div class="total-row profit-neg fw-bold"><span>Balance due</span><span>{{ money($sale->balance) }}</span></div>@endif
    </div>
    <div class="text-center text-muted mt-4 small">Thank you for your business.</div>
  </div></div>

  @if($canReturn)
  <div class="card mb-3 no-print">
    <div class="card-header">Profit on this sale</div>
    <div class="card-body d-flex flex-wrap gap-4">
      <div><div class="text-muted small">Revenue</div><div class="h5 mb-0">{{ money($sale->total) }}</div></div>
      <div><div class="text-muted small">Cost of goods</div><div class="h5 mb-0">{{ money($sale->cost_total) }}</div></div>
      <div><div class="text-muted small">Profit</div><div class="h5 mb-0 profit-pos">{{ money($sale->total - $sale->cost_total) }}</div></div>
    </div>
  </div>

  <div class="card no-print">
    <div class="card-header">Return items</div>
    <div class="card-body">
      @php($returnable = $sale->items->filter(fn ($i) => $i->returnable > 0))
      @if($returnable->isEmpty())
        <div class="text-muted">Nothing left to return on this sale.</div>
      @else
        <form method="POST" action="{{ route('sales.returns.store', $sale) }}" class="row g-2 align-items-end" data-confirm="Record this return and put the items back in stock?">
          @csrf
          <div class="col-12 col-md-5"><label class="form-label" for="sale_item_id">Item</label>
            <select class="form-select" id="sale_item_id" name="sale_item_id">
              @foreach($returnable as $i)<option value="{{ $i->id }}">{{ $i->product?->name }} (up to {{ $i->returnable }})</option>@endforeach
            </select></div>
          <div class="col-4 col-md-2"><label class="form-label" for="rq">Qty</label><input class="form-control" id="rq" type="number" min="1" name="quantity" value="1" required></div>
          <div class="col-8 col-md-3"><label class="form-label" for="rr">Reason</label><input class="form-control" id="rr" type="text" name="reason" maxlength="200"></div>
          <div class="col-12 col-md-2"><button class="btn btn-primary w-100" type="submit">Return</button></div>
        </form>
      @endif
      @if($sale->returns->isNotEmpty())
        <hr style="border-color:var(--line)">
        @foreach($sale->returns as $r)
          <div class="d-flex justify-content-between small py-1"><span>{{ $r->return_date->format('d M Y') }}: {{ $r->quantity }} x {{ $r->item?->product?->name }} @if($r->reason)<span class="text-muted">({{ $r->reason }})</span>@endif</span><span class="profit-neg">- {{ money($r->refund_amount) }}</span></div>
        @endforeach
      @endif
    </div>
  </div>
  @endif
</div>
@endsection
