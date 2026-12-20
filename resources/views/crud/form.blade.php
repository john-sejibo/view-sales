@extends('layouts.app')
@section('title', ($item->exists ? 'Edit ' : 'Add ').$c['single'])
@section('content')
<div class="page-head">
  <h1>{{ $item->exists ? 'Edit' : 'Add' }} {{ strtolower($c['single']) }}</h1>
  <a href="{{ route($c['route'].'.index') }}" class="btn btn-soft"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>

<div class="card" style="max-width:860px">
  <div class="card-body">
    <form method="POST" action="{{ $item->exists ? route($c['route'].'.update', $item->id) : route($c['route'].'.store') }}">
      @csrf
      @if($item->exists) @method('PUT') @endif
      <div class="row g-3">
        @foreach($fields as $name => $f)
          @php($type = $f['type'] ?? 'text')
          @php($val = old($name, $type === 'password' ? '' : ($item->exists ? $item->{$name} : ($f['default'] ?? null))))
          @if($val instanceof \Carbon\CarbonInterface) @php($val = $val->toDateString()) @endif
          <div class="col-12 col-md-{{ $f['col'] ?? 12 }}">
            @if($type === 'checkbox')
              <div class="form-check form-switch mt-2">
                <input class="form-check-input" type="checkbox" role="switch" id="f_{{ $name }}" name="{{ $name }}" value="1" {{ $val ? 'checked' : '' }}>
                <label class="form-check-label" for="f_{{ $name }}">{{ $f['label'] }}</label>
              </div>
            @else
              <label class="form-label" for="f_{{ $name }}">{{ $f['label'] }}</label>
              @if($type === 'select')
                <select class="form-select @error($name) is-invalid @enderror" id="f_{{ $name }}" name="{{ $name }}">
                  @if(!empty($f['blank']))<option value="">None</option>@endif
                  @foreach($f['options'] as $k => $label)
                    <option value="{{ $k }}" {{ (string) $val === (string) $k ? 'selected' : '' }}>{{ $label }}</option>
                  @endforeach
                </select>
              @else
                <input class="form-control @error($name) is-invalid @enderror" id="f_{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ $val }}"
                  {{ $type === 'number' ? 'min=0' : '' }} {{ $type === 'password' ? 'autocomplete=new-password' : '' }}>
              @endif
              @error($name)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
              @if(!empty($f['help']))<div class="form-text">{{ $f['help'] }}</div>@endif
            @endif
          </div>
        @endforeach
      </div>
      <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary" type="submit"><i class="bi bi-check2 me-1"></i> Save</button>
        <a href="{{ route($c['route'].'.index') }}" class="btn btn-soft">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
