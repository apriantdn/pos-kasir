<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title') - {{ config('pos.name') }}</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="{{ asset('css/app.css') }}" rel="stylesheet">
<script>document.documentElement.dataset.bsTheme = localStorage.getItem('theme') || 'light'</script>
</head>
<body>
@php
  $nav = [
    ['dashboard', 'bi-speedometer2', 'Dashboard', 'dashboard', false],
    ['pos', 'bi-cart-check', 'Kasir (POS)', 'pos', false],
    ['sales.index', 'bi-receipt', 'Riwayat Transaksi', 'sales.*', false],
    ['products.index', 'bi-box-seam', 'Produk', 'products.*', true],
    ['categories.index', 'bi-tags', 'Kategori', 'categories.*', true],
    ['stock.index', 'bi-clipboard-data', 'Stok', 'stock.*', true],
    ['reports.index', 'bi-bar-chart-line', 'Laporan Penjualan', 'reports.*', true],
    ['users.index', 'bi-people', 'Pengguna', 'users.*', true],
  ];
@endphp
<aside class="sidebar" id="sidebar">
  <div class="brand"><i class="bi bi-shop"></i><span>{{ config('pos.name') }}</span></div>
  <nav class="nav flex-column">
    @foreach($nav as [$route, $icon, $label, $pattern, $adminOnly])
      @if(!$adminOnly || auth()->user()->isAdmin())
        <a class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}" href="{{ route($route) }}"><i class="bi {{ $icon }}"></i>{{ $label }}</a>
      @endif
    @endforeach
  </nav>
  <div class="user-box">
    <div class="d-flex align-items-center gap-2 mb-2">
      <div class="stat-icon bg-white bg-opacity-10 text-white" style="width:40px;height:40px;font-size:1.1rem"><i class="bi bi-person"></i></div>
      <div class="lh-sm"><div class="text-white fw-semibold small">{{ auth()->user()->name }}</div><span class="badge bg-light text-dark">{{ ucfirst(auth()->user()->role) }}</span></div>
    </div>
    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-light w-100"><i class="bi bi-box-arrow-right me-1"></i>Keluar</button></form>
  </div>
</aside>

<div class="main">
  <header class="topbar d-flex align-items-center gap-3 px-3 px-lg-4 py-3 sticky-top">
    <button class="btn btn-light d-lg-none" id="menuToggle"><i class="bi bi-list fs-5"></i></button>
    <h5 class="mb-0 fw-bold flex-grow-1">@yield('title')</h5>
    <span class="text-muted small d-none d-md-inline"><i class="bi bi-calendar3 me-1"></i><span id="clock"></span></span>
    <button class="btn btn-light" id="themeToggle" title="Mode gelap/terang"><i id="themeIcon" class="bi bi-moon-stars"></i></button>
  </header>

  <main class="p-3 p-lg-4 page-fade">
    @if($errors->any())
      <div class="alert alert-danger alert-dismissible fade show"><ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul><button class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @yield('content')
  </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/app.js') }}"></script>
<script>
  const tick = () => document.getElementById('clock') && (document.getElementById('clock').textContent = new Date().toLocaleString('id-ID', {dateStyle:'full', timeStyle:'medium'}));
  tick(); setInterval(tick, 1000);
  @if(session('success')) toast('success', @json(session('success'))); @endif
  @if(session('error')) toast('error', @json(session('error'))); @endif
</script>
@stack('scripts')
</body>
</html>
