@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card card-soft stat-card"><div class="card-body d-flex gap-3 align-items-center">
            <div class="icon bg-primary-subtle text-primary"><i class="bi bi-box-seam"></i></div>
            <div><div class="text-body-secondary small">Total produk</div><div class="value">{{ $totalProducts }}</div></div>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card card-soft stat-card"><div class="card-body d-flex gap-3 align-items-center">
            <div class="icon bg-success-subtle text-success"><i class="bi bi-stack"></i></div>
            <div><div class="text-body-secondary small">Total stok</div><div class="value">{{ number_format($totalStock, 0, ',', '.') }}</div></div>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card card-soft stat-card"><div class="card-body d-flex gap-3 align-items-center">
            <div class="icon bg-warning-subtle text-warning-emphasis"><i class="bi bi-exclamation-triangle"></i></div>
            <div><div class="text-body-secondary small">Stok menipis</div><div class="value">{{ $lowStockCount }}</div></div>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card card-soft stat-card"><div class="card-body d-flex gap-3 align-items-center">
            <div class="icon bg-info-subtle text-info-emphasis"><i class="bi bi-cash-coin"></i></div>
            <div><div class="text-body-secondary small">Nilai persediaan</div><div class="value fs-4">Rp {{ number_format($inventoryValue, 0, ',', '.') }}</div></div>
        </div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card card-soft h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 mb-0">Perlu diisi ulang</h2>
                    <a href="{{ route('admin.products.index') }}" class="small">Semua produk</a>
                </div>
                @forelse ($lowStock as $product)
                    <div class="d-flex align-items-center gap-3 py-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
                        <div class="product-thumb sm t{{ $product->id % 6 }}">{{ $product->initials }}</div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold">{{ $product->name }}</div>
                            <small class="text-body-secondary">{{ $product->category }}</small>
                        </div>
                        <x-stock-badge :stock="$product->stock" />
                    </div>
                @empty
                    <p class="text-body-secondary mb-0">Semua stok aman.</p>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card card-soft h-100">
            <div class="card-body">
                <h2 class="h6 mb-3">Produk per kategori</h2>
                @foreach (\App\Models\Product::CATEGORIES as $name => $icon)
                    @php($count = $perCategory[$name] ?? 0)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span><i class="bi {{ $icon }} me-1"></i>{{ $name }}</span>
                            <span class="fw-semibold">{{ $count }}</span>
                        </div>
                        <div class="progress" style="height:.5rem">
                            <div class="progress-bar" style="width: {{ $totalProducts > 0 ? round($count / $totalProducts * 100) : 0 }}%; background: var(--brand)"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
