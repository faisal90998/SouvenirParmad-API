<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    @include('layouts.head')
</head>
<body>
<div class="login-wrap">
    <div class="card card-soft p-4 p-md-5" style="width:100%;max-width:26rem">
        <div class="text-center mb-4">
            <div class="brand-mark d-inline-grid mb-3" style="display:inline-grid;place-items:center;width:3rem;height:3rem;border-radius:.9rem;background:var(--brand);color:#fff;font-size:1.4rem">
                <i class="bi bi-bag-heart-fill"></i>
            </div>
            <h1 class="h4 mb-1">Masuk admin</h1>
            <p class="text-body-secondary mb-0">Kelola produk Merch Kampus</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="form-control form-control-lg @error('email') is-invalid @enderror" required autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Password</label>
                <input type="password" id="password" name="password"
                       class="form-control form-control-lg @error('password') is-invalid @enderror" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Ingat saya</label>
            </div>
            <button class="btn btn-brand btn-lg w-100">Masuk</button>
        </form>

        <div class="alert alert-info small mt-4 mb-0">
            Akun praktikum: <code>admin@merch.test</code> / <code>password</code>
        </div>
        <a href="{{ route('home') }}" class="d-block text-center mt-3 small">&larr; Kembali ke beranda</a>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
