@extends('layouts.app')

@section('title', $product->name)

@section('content')
<section class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('shop.index') }}">Produk</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-5 align-items-start">
        <div class="col-md-6">
            <div class="product-thumb lg t{{ $product->id % 6 }}" style="aspect-ratio:1/1">{{ $product->initials }}</div>
        </div>
        <div class="col-md-6">
            <a href="{{ route('shop.index', ['category' => $product->category]) }}" class="badge bg-brand-soft text-brand text-decoration-none mb-3">{{ $product->category }}</a>
            <h1 class="fw-bold mb-3">{{ $product->name }}</h1>
            <p class="price fs-2 mb-3">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            <p class="text-body-secondary">{{ $product->description }}</p>
            <div class="d-flex align-items-center gap-3 my-4">
                <x-stock-badge :stock="$product->stock" />
                <span class="text-body-secondary">Stok: {{ $product->stock }}</span>
                @if ($product->is_featured)
                    <span class="badge rounded-pill text-bg-primary"><i class="bi bi-star-fill me-1"></i>Unggulan</span>
                @endif
            </div>
            <button class="btn btn-brand btn-lg px-4" type="button" disabled><i class="bi bi-cart-plus me-1"></i>Segera hadir</button>
            <p class="small text-body-secondary mt-2 mb-0">Fitur keranjang belum tersedia pada proyek ini.</p>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <h2 class="section-title h4 mt-5 mb-4">Produk terkait</h2>
        <div class="row g-4">
            @foreach ($related as $item)
                <div class="col-6 col-lg-3"><x-product-card :product="$item" /></div>
            @endforeach
        </div>
    @endif
</section>
@endsection
