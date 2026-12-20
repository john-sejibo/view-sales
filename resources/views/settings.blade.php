@extends('layouts.app')
@section('title', 'Settings')
@section('content')
<div class="page-head"><h1><i class="bi bi-gear me-2"></i>Settings</h1></div>
<div class="card" style="max-width:760px"><div class="card-body">
  <form method="POST" action="{{ route('settings.update') }}">
    @csrf @method('PUT')
    <div class="row g-3">
      <div class="col-12 col-md-8"><label class="form-label" for="business_name">Business name</label>
        <input class="form-control" id="business_name" name="business_name" value="{{ old('business_name', setting('business_name', config('app.name'))) }}" required></div>
      <div class="col-12 col-md-4"><label class="form-label" for="currency">Currency label</label>
        <input class="form-control" id="currency" name="currency" value="{{ old('currency', setting('currency', 'TSh')) }}" maxlength="8" required></div>
      <div class="col-12 col-md-6"><label class="form-label" for="business_phone">Phone</label>
        <input class="form-control" id="business_phone" name="business_phone" value="{{ old('business_phone', setting('business_phone')) }}"></div>
      <div class="col-12 col-md-6"><label class="form-label" for="business_address">Address</label>
        <input class="form-control" id="business_address" name="business_address" value="{{ old('business_address', setting('business_address')) }}"></div>
      <div class="col-12"><hr style="border-color:var(--line)"></div>
      <div class="col-12 col-md-7"><label class="form-label" for="admin_email">Email that receives alerts</label>
        <input class="form-control" type="email" id="admin_email" name="admin_email" value="{{ old('admin_email', setting('admin_email', config('business.admin_email'))) }}" required></div>
      <div class="col-12 col-md-5 d-flex align-items-end"><div class="form-check form-switch mb-2">
        <input class="form-check-input" type="checkbox" role="switch" id="low_stock_email" name="low_stock_email" value="1" {{ setting('low_stock_email', '1') === '1' ? 'checked' : '' }}>
        <label class="form-check-label" for="low_stock_email">Email me when stock runs low</label></div></div>
    </div>
    <button class="btn btn-primary mt-4" type="submit"><i class="bi bi-check2 me-1"></i> Save settings</button>
  </form>
</div></div>
@endsection
