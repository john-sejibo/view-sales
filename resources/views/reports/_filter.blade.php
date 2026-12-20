<form method="GET" class="row g-2 align-items-end mb-3 no-print">
  <div class="col-6 col-md-3"><label class="form-label" for="from">From</label><input class="form-control" type="date" id="from" name="from" value="{{ $from->toDateString() }}"></div>
  <div class="col-6 col-md-3"><label class="form-label" for="to">To</label><input class="form-control" type="date" id="to" name="to" value="{{ $to->toDateString() }}"></div>
  <div class="col-12 col-md-2"><button class="btn btn-primary w-100" type="submit" data-no-lock>Apply</button></div>
  <div class="col-12 col-md-4 d-flex gap-2 justify-content-md-end">
    <a class="btn btn-soft {{ request()->routeIs('reports.profit') ? 'active' : '' }}" href="{{ route('reports.profit', request()->only('from','to')) }}">Profit & loss</a>
    <a class="btn btn-soft {{ request()->routeIs('reports.sales') ? 'active' : '' }}" href="{{ route('reports.sales', request()->only('from','to')) }}">Sales</a>
    <a class="btn btn-soft {{ request()->routeIs('reports.stock') ? 'active' : '' }}" href="{{ route('reports.stock') }}">Stock</a>
  </div>
</form>
