@if(session('success'))
  <div class="alert alert-success d-flex align-items-center gap-2" role="status"><i class="bi bi-check-circle"></i> {{ session('success') }}</div>
@endif
@if(session('error'))
  <div class="alert alert-danger d-flex align-items-center gap-2" role="alert"><i class="bi bi-exclamation-triangle"></i> {{ session('error') }}</div>
@endif
@if($errors->any())
  <div class="alert alert-danger" role="alert">
    <div class="fw-bold mb-1">Please fix the following:</div>
    <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
  </div>
@endif
