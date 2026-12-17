<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    @include('layouts.head')
</head>
<body>

{{-- Sidebar: tetap di layar besar, offcanvas di ponsel --}}
<aside class="offcanvas-lg offcanvas-start admin-sidebar d-flex flex-column p-3" tabindex="-1" id="sidebar">
    <div class="d-flex align-items-center justify-content-between mb-4 px-2 pt-2">
        <a href="{{ route('home') }}" class="brand text-white text-decoration-none"><i class="bi bi-bag-heart-fill me-2"></i>Merch Admin</a>
        <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Tutup"></button>
    </div>
    <ul class="nav flex-column gap-1">
        <li><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i>Dashboard</a></li>
        <li><a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}"><i class="bi bi-box-seam"></i>Produk</a></li>
        <li><a class="nav-link" href="{{ route('home') }}" target="_blank"><i class="bi bi-box-arrow-up-right"></i>Lihat situs</a></li>
    </ul>
    <div class="mt-auto pt-4">
        <div class="px-2 small text-white-50 mb-2">Masuk sebagai</div>
        <div class="px-2 fw-semibold mb-3">{{ auth()->user()->name }}</div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-light w-100 rounded-3"><i class="bi bi-box-arrow-left me-1"></i>Keluar</button>
        </form>
    </div>
</aside>

<div class="admin-main">
    <header class="bg-body border-bottom px-3 px-lg-4 py-3 d-flex align-items-center gap-3 sticky-top">
        <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="Buka menu">
            <i class="bi bi-list"></i>
        </button>
        <h1 class="h5 mb-0 flex-grow-1">@yield('heading')</h1>
        <button type="button" class="btn btn-outline-secondary rounded-3" data-theme-toggle aria-label="Ganti tema">
            <i class="bi bi-moon-stars"></i>
        </button>
    </header>

    <div class="p-3 p-lg-4">
        @yield('content')
    </div>
</div>

{{-- Toast notifikasi flash (dipakai pada praktikum CRUD: with('success', ...)) --}}
<div class="toast-container position-fixed top-0 end-0 p-3">
    @if (session('success'))
        <div class="toast align-items-center text-bg-success border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
            </div>
        </div>
    @endif
    @if (session('error'))
        <div class="toast align-items-center text-bg-danger border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body"><i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
            </div>
        </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
