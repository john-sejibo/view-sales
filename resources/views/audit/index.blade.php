@extends('layouts.app')
@section('title', 'Audit log')
@section('content')
<div class="page-head"><h1><i class="bi bi-shield-check me-2"></i>Audit log</h1></div>
<form method="GET" class="row g-2 mb-3">
  <div class="col-6 col-md-3"><select class="form-select" name="type" aria-label="Record type"><option value="">All records</option>
    @foreach($types as $t)<option value="{{ $t }}" {{ request('type') === $t ? 'selected' : '' }}>{{ $t }}</option>@endforeach</select></div>
  <div class="col-6 col-md-3"><select class="form-select" name="action" aria-label="Action"><option value="">All actions</option>
    @foreach(['created','updated','deleted','login','login_failed','logout'] as $a)<option value="{{ $a }}" {{ request('action') === $a ? 'selected' : '' }}>{{ $a }}</option>@endforeach</select></div>
  <div class="col-12 col-md-2"><button class="btn btn-soft w-100" type="submit" data-no-lock>Filter</button></div>
</form>
<div class="card"><div class="table-wrap"><table class="table table-hover">
  <thead><tr><th>When</th><th>User</th><th>Action</th><th>Record</th><th>Details</th><th>IP</th></tr></thead><tbody>
  @forelse($logs as $l)
    <tr><td class="text-nowrap">{{ $l->created_at->format('d M Y H:i') }}</td><td>{{ $l->user?->name ?? 'System' }}</td>
      <td><span class="badge-soft {{ ['created'=>'b-green','updated'=>'b-violet','deleted'=>'b-red','login_failed'=>'b-red'][$l->action] ?? 'b-grey' }}">{{ $l->action }}</span></td>
      <td>{{ $l->auditable_type }}@if($l->auditable_id) #{{ $l->auditable_id }}@endif</td>
      <td class="small text-muted" style="max-width:420px">
        @if($l->old_values && $l->new_values)
          @foreach($l->new_values as $k => $v)<div>{{ $k }}: {{ is_scalar($l->old_values[$k] ?? null) ? $l->old_values[$k] : '-' }} &rarr; {{ is_scalar($v) ? $v : json_encode($v) }}</div>@endforeach
        @elseif($l->new_values)
          {{ \Illuminate\Support\Str::limit(collect($l->new_values)->map(fn ($v, $k) => $k.': '.(is_scalar($v) ? $v : json_encode($v)))->implode(', '), 160) }}
        @elseif($l->old_values)
          {{ \Illuminate\Support\Str::limit(collect($l->old_values)->map(fn ($v, $k) => $k.': '.(is_scalar($v) ? $v : json_encode($v)))->implode(', '), 160) }}
        @endif
      </td><td>{{ $l->ip_address }}</td></tr>
  @empty <tr><td colspan="6" class="text-center text-muted py-5">No activity recorded yet.</td></tr> @endforelse</tbody></table></div>
  @include('partials.pager', ['paginator' => $logs])</div>
@endsection
