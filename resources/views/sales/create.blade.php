@extends('layouts.app')
@section('title', 'New sale')
@section('content')
<div class="page-head"><h1><i class="bi bi-cart-check me-2"></i>New sale</h1></div>
<form method="POST" action="{{ route('sales.store') }}" id="pos">
  @csrf
  <div class="pos-grid">
    <div class="card">
      <div class="card-body">
        <input type="search" id="posSearch" class="form-control mb-3" placeholder="Search product name or code..." autofocus autocomplete="off">
        <div class="product-tiles" id="tiles"></div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">Cart</div>
      <div class="card-body">
        <div id="cartLines"></div>
        <div id="hiddenItems"></div>

        <div class="row g-2 mt-3">
          <div class="col-12">
            <label class="form-label" for="customer_id">Customer</label>
            <select class="form-select" id="customer_id" name="customer_id">
              <option value="">Walk-in customer</option>
              @foreach($customers as $c)<option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}{{ $c->phone ? ' ('.$c->phone.')' : '' }}</option>@endforeach
            </select>
          </div>
          <div class="col-6">
            <label class="form-label" for="payment_method">Payment</label>
            <select class="form-select" id="payment_method" name="payment_method">
              @foreach(config('business.payment_methods') as $k => $label)<option value="{{ $k }}">{{ $label }}</option>@endforeach
            </select>
          </div>
          <div class="col-6">
            <label class="form-label" for="discount">Discount (TSh)</label>
            <input type="number" min="0" class="form-control" id="discount" name="discount" value="{{ old('discount', 0) }}">
          </div>
          <div class="col-12 d-none" id="paidBox">
            <label class="form-label" for="amount_paid">Amount paid now (TSh)</label>
            <input type="number" min="0" class="form-control" id="amount_paid" name="amount_paid" value="0">
          </div>
        </div>

        <div class="mt-3">
          <div class="total-row"><span class="text-muted">Subtotal</span><span id="sumSub">TSh 0</span></div>
          <div class="total-row"><span class="text-muted">Discount</span><span id="sumDisc">- TSh 0</span></div>
          <div class="total-row grand"><span>Total</span><span id="sumTotal">TSh 0</span></div>
        </div>
        <button type="submit" id="completeBtn" class="btn btn-primary w-100 py-2 mt-3" disabled><i class="bi bi-check2-circle me-1"></i> Complete sale</button>
      </div>
    </div>
  </div>
</form>
<script type="application/json" id="pos-products">@json($products)</script>
@endsection
