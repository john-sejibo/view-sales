@extends('layouts.app')
@section('title', 'Stock movements')
@section('content')
<div class="page-head">
  <h1><i class="bi bi-arrow-left-right me-2"></i>Stock movements</h1>
  <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#adjustModal"><i class="bi bi-sliders me-1"></i> Adjust stock</button>
</div>

<form method="GET" class="row g-2 mb-3">
  <div class="col-12 col-md-5"><select class="form-select" name="product_id" aria-label="Product"><option value="">All products</option>
    @foreach($products as $p)<option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>{{ $p->name }} ({{ $p->sku }})</option>@endforeach</select></div>
  <div class="col-8 col-md-4"><select class="form-select" name="type" aria-label="Type"><option value="">All types</option>
    @foreach(['purchase','sale','return','adjustment'] as $t)<option value="{{ $t }}" {{ request('type') === $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>@endforeach</select></div>
  <div class="col-4 col-md-3"><button class="btn btn-soft w-100" type="submit" data-no-lock>Filter</button></div>
</form>

<div class="card">
  <div class="table-wrap"><table class="table table-hover">
    <thead><tr><th>When</th><th>Product</th><th>Type</th><th class="num">Change</th><th class="num">Balance</th><th>Reference</th><th>By</th></tr></thead>
    <tbody>
    @forelse($movements as $m)
      <tr><td>{{ $m->created_at->format('d M Y H:i') }}</td><td>{{ $m->product?->name }}</td>
        <td><span class="badge-soft {{ ['purchase'=>'b-green','sale'=>'b-violet','return'=>'b-amber','adjustment'=>'b-grey'][$m->type] ?? 'b-grey' }}">{{ ucfirst($m->type) }}</span></td>
        <td class="num {{ $m->quantity >= 0 ? 'profit-pos' : 'profit-neg' }}">{{ $m->quantity > 0 ? '+' : '' }}{{ $m->quantity }}</td>
        <td class="num">{{ $m->balance_after }}</td><td>{{ $m->reference }}</td><td>{{ $m->user?->name }}</td></tr>
    @empty <tr><td colspan="7" class="text-center text-muted py-5">No movements yet.</td></tr> @endforelse
    </tbody></table></div>
  @include('partials.pager', ['paginator' => $movements])
</div>

<div class="modal fade" id="adjustModal" tabindex="-1" aria-labelledby="adjustTitle" aria-hidden="true">
  <div class="modal-dialog"><form class="modal-content" method="POST" action="{{ route('stock.adjust') }}" data-confirm="Apply this stock correction?">
    @csrf
    <div class="modal-header"><h5 class="modal-title" id="adjustTitle">Adjust stock after a count</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
    <div class="modal-body">
      <div class="mb-3"><label class="form-label" for="adj_p">Product</label>
        <select class="form-select" id="adj_p" name="product_id" required>@foreach($products as $p)<option value="{{ $p->id }}">{{ $p->name }} (now {{ $p->stock_qty }})</option>@endforeach</select></div>
      <div class="mb-3"><label class="form-label" for="adj_q">Counted quantity</label><input class="form-control" id="adj_q" type="number" min="0" name="new_quantity" required></div>
      <div class="mb-1"><label class="form-label" for="adj_r">Reason</label><input class="form-control" id="adj_r" name="reason" maxlength="150" placeholder="e.g. damaged, stock count" required></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-soft" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary" type="submit">Apply</button></div>
  </form></div>
</div>
@endsection
