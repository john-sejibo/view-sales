<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex,nofollow">
  <title>@yield('title', 'Dashboard') | {{ setting('business_name', config('app.name')) }}</title>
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
@php($u = auth()->user())
<aside class="sidebar" id="sidebar">
  <a href="{{ route('dashboard') }}" class="brand">
    <span class="brand-mark"><i class="bi bi-graph-up-arrow"></i></span>
    <span>{{ \Illuminate\Support\Str::limit(setting('business_name', config('app.name')), 22) }}</span>
  </a>

  <a class="side-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>

  <div class="nav-group">SELL</div>
  <a class="side-link {{ request()->routeIs('sales.create') ? 'active' : '' }}" href="{{ route('sales.create') }}"><i class="bi bi-cart-check"></i> New sale (POS)</a>
  <a class="side-link {{ request()->routeIs('sales.index','sales.show') ? 'active' : '' }}" href="{{ route('sales.index') }}"><i class="bi bi-receipt-cutoff"></i> Sales</a>
  <a class="side-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}"><i class="bi bi-people"></i> Customers</a>

  <div class="nav-group">STOCK</div>
  <a class="side-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}"><i class="bi bi-box-seam"></i> Products</a>
  @if($u->canSeeProfit())
    <a class="side-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}"><i class="bi bi-tags"></i> Categories</a>
    <a class="side-link {{ request()->routeIs('purchases.*') ? 'active' : '' }}" href="{{ route('purchases.index') }}"><i class="bi bi-bag-plus"></i> Purchases</a>
    <a class="side-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}" href="{{ route('suppliers.index') }}"><i class="bi bi-truck"></i> Suppliers</a>
    <a class="side-link {{ request()->routeIs('stock.*') ? 'active' : '' }}" href="{{ route('stock.index') }}"><i class="bi bi-arrow-left-right"></i> Stock movements</a>

    <div class="nav-group">MONEY</div>
    <a class="side-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}" href="{{ route('expenses.index') }}"><i class="bi bi-wallet2"></i> Expenses</a>
    <a class="side-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.profit') }}"><i class="bi bi-bar-chart-line"></i> Reports</a>
  @endif

  @if($u->isAdmin())
    <div class="nav-group">ADMIN</div>
    <a class="side-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}"><i class="bi bi-person-gear"></i> Users</a>
    <a class="side-link {{ request()->routeIs('audit.*') ? 'active' : '' }}" href="{{ route('audit.index') }}"><i class="bi bi-shield-check"></i> Audit log</a>
    <a class="side-link {{ request()->routeIs('settings') ? 'active' : '' }}" href="{{ route('settings') }}"><i class="bi bi-gear"></i> Settings</a>
  @endif
</aside>
<div class="sidebar-backdrop"></div>

<div class="main">
  <header class="topbar">
    <button class="btn btn-soft btn-icon d-lg-none" data-sidebar-toggle aria-label="Menu"><i class="bi bi-list"></i></button>
    <div class="text-muted d-none d-md-block">{{ now()->format('l, d M Y') }}</div>
    <div class="ms-auto d-flex align-items-center gap-2">
      <button class="btn btn-soft d-none align-items-center gap-1" data-install type="button" data-no-lock><i class="bi bi-download"></i><span class="d-none d-sm-inline">Install app</span></button>
      <a href="{{ route('sales.create') }}" class="btn btn-primary btn-sm d-none d-sm-inline-flex align-items-center gap-1"><i class="bi bi-plus-lg"></i> New sale</a>
      <button class="btn btn-soft btn-icon" data-theme-toggle aria-label="Switch theme"><i class="bi bi-circle-half"></i></button>
      <div class="dropdown">
        <button class="btn btn-soft d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="bi bi-person-circle"></i><span class="d-none d-sm-inline">{{ $u->name }}</span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
          <li class="px-3 py-2 small text-muted">{{ \App\Models\User::ROLES[$u->role] ?? $u->role }}</li>
          <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="bi bi-key me-2"></i>Profile & password</a></li>
          <li><form method="POST" action="{{ route('logout') }}">@csrf<button class="dropdown-item" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Sign out</button></form></li>
        </ul>
      </div>
    </div>
  </header>

  <main class="content">
    @include('partials.flash')
    @yield('content')
  </main>
</div>

<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
@stack('scripts')
</body>
</html>
