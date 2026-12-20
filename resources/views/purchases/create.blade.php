@extends('layouts.app')
@section('title', 'New purchase')
@section('content')
<div class="page-head"><h1>New purchase</h1><a href="{{ route('purchases.index') }}" class="btn btn-soft"><i class="bi bi-arrow-left me-1"></i> Back</a></div>
<form method="POST" action="{{ route('purchases.store') }}" id="purchaseForm">
  @csrf
  <div class="card mb-3"><div class="card-body"><div class="row g-3">
    <div class="col-12 col-md-4"><label class="form-label" for="supplier_id">Supplier</label>
      <select class="form-select" id="supplier_id" name="supplier_id"><option value="">No supplier</option>
        @foreach($suppliers as $s)<option value="{{ $s->id }}" {{ old('supplier_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>@endforeach</select></div>
    <div class="col-12 col-md-3"><label class="form-label" for="purchase_date">Date</label>
      <input class="form-control" type="date" id="purchase_date" name="purchase_date" value="{{ old('purchase_date', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required></div>
    <div class="col-12 col-md-5"><label class="form-label" for="notes">Notes</label><input class="form-control" id="notes" name="notes" maxlength="200" value="{{ old('notes') }}"></div>
  </div></div></div>

  <div class="card">
    <div class="card-header d-flex justify-content-between"><span>Items bought</span><button type="button" class="btn btn-soft btn-sm" id="addRow" data-no-lock><i class="bi bi-plus-lg me-1"></i> Add row</button></div>
    <div class="table-wrap"><table class="table">
      <thead><tr><th>Product</th><th style="width:120px">Quantity</th><th style="width:170px">Unit cost (TSh)</th><th class="num">Amount</th><th style="width:50px"></th></tr></thead>
      <tbody id="purchaseRows"></tbody>
    </table></div>
    <div class="card-body d-flex justify-content-between align-items-center border-top" style="border-color:var(--line)!important">
      <div class="h5 mb-0">Total: <span id="purchaseTotal">TSh 0</span></div>
      <button class="btn btn-primary" type="submit"><i class="bi bi-check2 me-1"></i> Save purchase</button>
    </div>
  </div>
</form>
<div class="text-muted small mt-2">Saving adds the quantities to stock and updates each product's cost using the weighted average of old and new cost.</div>
<script type="application/json" id="purchase-products">@json($products)</script>
@endsection
