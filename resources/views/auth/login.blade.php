<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex,nofollow">
  <title>Sign in | {{ setting('business_name', config('app.name')) }}</title>
  <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('vendor/icons/bootstrap-icons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ @filemtime(public_path('css/app.css')) ?: 1 }}">
  <script src="{{ asset('js/app.js') }}?v={{ @filemtime(public_path('js/app.js')) ?: 1 }}"></script>
  <link rel="manifest" href="{{ asset('manifest.json') }}">
  <meta name="theme-color" content="#08402a">
  <meta name="mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-title" content="View Sales">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('app-icons/favicon-48.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('app-icons/apple-touch-icon.png') }}">
  <script src="{{ asset('js/pwa.js') }}?v={{ @filemtime(public_path('js/pwa.js')) ?: 1 }}" defer></script>
</head>
<body>
<div class="login-wrap">
  <section class="login-art">
    <div class="brand text-white"><span class="brand-mark"><i class="bi bi-graph-up-arrow"></i></span> {{ setting('business_name', config('app.name')) }}</div>
    <div>
      <h1>Know your stock. See your profit.</h1>
      <p class="mt-3" style="max-width:38ch;color:rgba(255,255,255,.8)">Sales, purchases, expenses and stock in one place, with profit worked out after every sale.</p>
    </div>
    <div class="small" style="color:rgba(255,255,255,.65)"><i class="bi bi-shield-lock me-1"></i> Protected sign-in with lockout after repeated failed attempts</div>
  </section>
  <section class="login-form">
    <form method="POST" action="{{ route('login') }}" class="w-100" style="max-width:380px" autocomplete="on">
      @csrf
      <h2 class="mb-1 h3">Welcome back</h2>
      <p class="text-muted mb-4">Sign in to continue.</p>

      @if($errors->any())
        <div class="alert alert-danger py-2" role="alert">{{ $errors->first() }}</div>
      @endif

      <div class="mb-3">
        <label class="form-label" for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus autocomplete="username">
      </div>
      <div class="mb-3">
        <label class="form-label" for="password">Password</label>
        <input id="password" type="password" name="password" class="form-control" required autocomplete="current-password">
      </div>
      <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" name="remember" id="remember">
        <label class="form-check-label text-muted" for="remember">Keep me signed in on this device</label>
      </div>
      <button class="btn btn-primary w-100 py-2" type="submit">Sign in</button>
      <button class="btn btn-soft w-100 mt-2" type="button" data-theme-toggle data-no-lock><i class="bi bi-circle-half me-1"></i> Switch theme</button>
    </form>
  </section>
</div>
</body>
</html>
