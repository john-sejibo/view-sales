@extends('layouts.app')
@section('title', 'Purchases')
@section('content')
<div class="page-head">
  <h1><i class="bi bi-bag-plus me-2"></i>Purchases</h1>
  <div class="d-flex gap-2">
    <form method="GET" class="d-flex gap-2"><input class="form-control" type="search" name="q" value="{{ request('q') }}" placeholder="Reference"><button class="btn btn-soft" type="submit" data-no-lock><i class="bi bi-search"></i></button></form>
    <a href="{{ route('purchases.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> New purchase</a>
  </div>
</div>
<div class="card">
  <div class="table-wrap"><table class="table table-hover">
    <thead><tr><th>Reference</th><th>Date</th><th>Supplier</th><th>Recorded by</th><th class="num">Total</th></tr></thead>
    <tbody>
    @forelse($purchases as $p)
      <tr><td><a href="{{ route('purchases.show', $p) }}" class="fw-semibold">{{ $p->reference }}</a></td><td>{{ $p->purchase_date->format('d M Y') }}</td>
        <td>{{ $p->supplier?->name ?? '-' }}</td><td>{{ $p->user?->name }}</td><td class="num">{{ money($p->total) }}</td></tr>
    @empty <tr><td colspan="5" class="text-center text-muted py-5">No purchases yet. Record the first one to add stock.</td></tr> @endforelse
    </tbody></table></div>
  @include('partials.pager', ['paginator' => $purchases])
</div>
@endsection
