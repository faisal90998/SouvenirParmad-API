@extends('layouts.app')

@section('title', 'Produk')

@section('content')
<section class="container py-5">
    <div class="mb-4">
        <p class="text-brand fw-semibold mb-1">Katalog</p>
        <h1 class="section-title h2 mb-0">Semua produk</h1>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('shop.index') }}" class="chip {{ $activeCategory ? '' : 'active' }}"><i class="bi bi-grid"></i>Semua</a>
        @foreach (\App\Models\Product::CATEGORIES as $name => $icon)
            <a href="{{ route('shop.index', ['category' => $name]) }}" class="chip {{ $activeCategory === $name ? 'active' : '' }}">
                <i class="bi {{ $icon }}"></i>{{ $name }}
            </a>
        @endforeach
    </div>

    <div class="row g-4">
        @forelse ($products as $product)
            <div class="col-6 col-md-4 col-lg-3"><x-product-card :product="$product" /></div>
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="bi bi-inbox fs-1 text-body-secondary"></i>
                    <p class="mt-2 mb-3 text-body-secondary">Belum ada produk pada kategori ini.</p>
                    <a href="{{ route('shop.index') }}" class="btn btn-outline-brand">Lihat semua produk</a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $products->links() }}</div>
</section>
@endsection
