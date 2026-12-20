@extends('layouts.app')
@section('title', 'Profile')
@section('content')
<div class="page-head"><h1><i class="bi bi-person-circle me-2"></i>My profile</h1></div>
<div class="card" style="max-width:620px"><div class="card-body">
  <form method="POST" action="{{ route('profile.update') }}">
    @csrf @method('PUT')
    <div class="mb-3"><label class="form-label" for="name">Name</label><input class="form-control" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required></div>
    <div class="mb-3"><label class="form-label">Email</label><input class="form-control" value="{{ auth()->user()->email }}" disabled></div>
    <hr style="border-color:var(--line)">
    <div class="fw-semibold mb-2">Change password (optional)</div>
    <div class="mb-3"><label class="form-label" for="current_password">Current password</label><input class="form-control" type="password" id="current_password" name="current_password" autocomplete="current-password"></div>
    <div class="mb-3"><label class="form-label" for="password">New password</label><input class="form-control" type="password" id="password" name="password" autocomplete="new-password">
      <div class="form-text">At least 10 characters with upper and lower case letters and a number.</div></div>
    <div class="mb-3"><label class="form-label" for="password_confirmation">Confirm new password</label><input class="form-control" type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password"></div>
    <button class="btn btn-primary" type="submit"><i class="bi bi-check2 me-1"></i> Save changes</button>
  </form>
</div></div>
@endsection
