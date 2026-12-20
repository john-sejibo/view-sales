@extends('layouts.app')
@section('title', $c['title'])
@section('content')
<div class="page-head">
  <h1><i class="bi {{ $c['icon'] }} me-2"></i>{{ $c['title'] }}</h1>
  <div class="d-flex gap-2">
    @if($c['searchable'])
      <form method="GET" class="d-flex gap-2">
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search..." aria-label="Search">
        <button class="btn btn-soft" type="submit" data-no-lock><i class="bi bi-search"></i></button>
      </form>
    @endif
    @if($c['canCreate'])
      <a href="{{ route($c['route'].'.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add {{ strtolower($c['single']) }}</a>
    @endif
  </div>
</div>

<div class="card">
  <div class="table-wrap">
    <table class="table table-hover align-middle">
      <thead><tr>
        @foreach($c['columns'] as $col)<th class="{{ in_array($col['type'] ?? '', ['money','percent']) ? 'num' : '' }}">{{ $col['label'] }}</th>@endforeach
        @if($c['canEdit'] || $c['canDelete'])<th class="num">Actions</th>@endif
      </tr></thead>
      <tbody>
      @forelse($rows as $row)
        <tr>
          @foreach($c['columns'] as $col)
            @php($v = data_get($row, $col['key']))
            @php($type = $col['type'] ?? 'text')
            <td class="{{ in_array($type, ['money','percent']) ? 'num' : '' }}">
              @switch($type)
                @case('money') {{ money($v) }} @break
                @case('percent') {{ $v }}% @break
                @case('date') {{ $v?->format('d M Y') }} @break
                @case('datetime') {{ $v ? $v->format('d M Y H:i') : 'Never' }} @break
                @case('bool') <span class="badge-soft {{ $v ? 'b-green' : 'b-grey' }}">{{ $v ? 'Active' : 'Inactive' }}</span> @break
                @case('role') <span class="badge-soft b-violet">{{ \App\Models\User::ROLES[$v] ?? $v }}</span> @break
                @case('stock')
                  <span class="badge-soft {{ $v <= $row->reorder_level ? ($v <= 0 ? 'b-red' : 'b-amber') : 'b-green' }}">{{ $v }}</span>
                  @break
                @default {{ $v ?? '-' }}
              @endswitch
            </td>
          @endforeach
          @if($c['canEdit'] || $c['canDelete'])
            <td class="num text-nowrap">
              @if($c['canEdit'])<a href="{{ route($c['route'].'.edit', $row->id) }}" class="btn btn-soft btn-icon" aria-label="Edit"><i class="bi bi-pencil"></i></a>@endif
              @if($c['canDelete'])
                <form method="POST" action="{{ route($c['route'].'.destroy', $row->id) }}" class="d-inline" data-confirm="Delete this {{ strtolower($c['single']) }}? This cannot be undone.">
                  @csrf @method('DELETE')
                  <button class="btn btn-soft btn-icon" type="submit" data-no-lock aria-label="Delete"><i class="bi bi-trash"></i></button>
                </form>
              @endif
            </td>
          @endif
        </tr>
      @empty
        <tr><td colspan="20" class="text-center text-muted py-5">Nothing here yet.@if($c['canCreate']) Use "Add {{ strtolower($c['single']) }}" to create the first one.@endif</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  @include('partials.pager', ['paginator' => $rows])
</div>
@endsection
