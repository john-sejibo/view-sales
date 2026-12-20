@extends('layouts.app')
@section('title', 'Sales')
@section('content')
<div class="page-head">
  <h1><i class="bi bi-receipt-cutoff me-2"></i>Sales</h1>
  <a href="{{ route('sales.create') }}" class="btn btn-primary"><i class="bi bi-cart-plus me-1"></i> New sale</a>
</div>
<form method="GET" class="row g-2 mb-3">
  <div class="col-12 col-md-4"><input class="form-control" type="search" name="q" value="{{ request('q') }}" placeholder="Invoice number"></div>
  <div class="col-6 col-md-3"><input class="form-control" type="date" name="from" value="{{ request('from') }}" aria-label="From"></div>
  <div class="col-6 col-md-3"><input class="form-control" type="date" name="to" value="{{ request('to') }}" aria-label="To"></div>
  <div class="col-12 col-md-2"><button class="btn btn-soft w-100" type="submit" data-no-lock>Filter</button></div>
</form>
<div class="card">
  <div class="table-wrap"><table class="table table-hover">
    <thead><tr><th>Invoice</th><th>Date</th><th>Customer</th><th>Cashier</th><th>Payment</th><th class="num">Total</th>@if(auth()->user()->canSeeProfit())<th class="num">Profit</th>@endif<th></th></tr></thead>
    <tbody>
    @forelse($sales as $s)
      <tr>
        <td><a href="{{ route('sales.show', $s) }}" class="fw-semibold">{{ $s->invoice_no }}</a></td>
        <td>{{ $s->sale_date->format('d M Y') }}</td>
        <td>{{ $s->customer?->name ?? 'Walk-in' }}</td>
        <td>{{ $s->user?->name }}</td>
        <td><span class="badge-soft {{ $s->payment_method === 'credit' ? 'b-amber' : 'b-violet' }}">{{ config('business.payment_methods')[$s->payment_method] ?? $s->payment_method }}</span>
            @if($s->balance > 0)<span class="badge-soft b-red">Owes {{ money($s->balance) }}</span>@endif</td>
        <td class="num">{{ money($s->total) }}</td>
        @if(auth()->user()->canSeeProfit())<td class="num profit-pos">{{ money($s->total - $s->cost_total) }}</td>@endif
        <td class="num"><a class="btn btn-soft btn-icon" href="{{ route('sales.show', $s) }}" aria-label="Open"><i class="bi bi-eye"></i></a></td>
      </tr>
    @empty <tr><td colspan="8" class="text-center text-muted py-5">No sales found.</td></tr> @endforelse
    </tbody></table></div>
  @include('partials.pager', ['paginator' => $sales])
</div>
@endsection
