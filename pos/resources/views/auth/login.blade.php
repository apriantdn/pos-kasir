<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login - {{ config('pos.name') }}</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
<div class="login-bg">
  <div class="card p-4 page-fade" style="width:100%;max-width:410px">
    <div class="text-center mb-4">
      <div class="stat-icon mx-auto mb-3 text-white" style="background:linear-gradient(135deg,#4f46e5,#7c3aed);width:64px;height:64px;font-size:2rem"><i class="bi bi-shop"></i></div>
      <h4 class="fw-bold mb-1">{{ config('pos.name') }}</h4>
      <p class="text-muted small mb-0">Masuk untuk mengelola penjualan</p>
    </div>
    <form method="POST" action="{{ route('login.attempt') }}">
      @csrf
      <div class="mb-3">
        <label class="form-label small fw-semibold">Email</label>
        <div class="input-group"><span class="input-group-text"><i class="bi bi-envelope"></i></span>
          <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
        </div>
        @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
      </div>
      <div class="mb-3">
        <label class="form-label small fw-semibold">Password</label>
        <div class="input-group"><span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input type="password" name="password" id="pw" class="form-control" required>
          <button type="button" class="btn btn-outline-secondary" onclick="pw.type = pw.type==='password'?'text':'password'"><i class="bi bi-eye"></i></button>
        </div>
      </div>
      <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="rem"><label class="form-check-label small" for="rem">Ingat saya</label></div>
      <button class="btn btn-brand w-100 py-2 fw-semibold">Masuk</button>
    </form>
    <div class="alert alert-light border small mt-4 mb-0">
      <div class="fw-semibold mb-1"><i class="bi bi-info-circle me-1"></i>Akun contoh</div>
      Admin: <code>admin@pos.test</code> / <code>password</code><br>Kasir: <code>kasir@pos.test</code> / <code>password</code>
    </div>
  </div>
</div>
</body>
</html>
