@extends('layouts.app')

@section('title', 'Panduan Desain')

@section('content')
@php
    $swatches = [
            ['Brand dark', '#0F2447', 'Sidebar, footer, hero'],
            ['Brand', '#1F4E9C', 'Tombol utama, tautan'],
            ['Brand soft', '#E8F0FC', 'Latar lencana dan ikon'],
            ['Sukses', '#198754', 'Stok tersedia'],
            ['Peringatan', '#FFC107', 'Stok menipis'],
            ['Bahaya', '#DC3545', 'Stok habis, hapus'],
        ];
@endphp
<section class="container py-5">
    <p class="text-brand fw-semibold mb-1">Referensi</p>
    <h1 class="section-title h2 mb-2">Panduan desain</h1>
    <p class="text-body-secondary mb-5" style="max-width:40rem">Halaman ini merangkum warna, tipografi, dan komponen yang dipakai pada proyek. Salin kelas dan pola markup-nya untuk proyek portofolio kalian.</p>

    <h2 class="h5 mb-3">Warna</h2>
    <div class="row g-3 mb-5">
        @foreach ($swatches as [$label, $hex, $use])
            <div class="col-6 col-md-4 col-lg-2">
                <div class="swatch mb-2 border" style="background: {{ $hex }}"></div>
                <div class="fw-semibold small">{{ $label }}</div>
                <code class="small">{{ $hex }}</code>
                <div class="small text-body-secondary">{{ $use }}</div>
            </div>
        @endforeach
    </div>

    <h2 class="h5 mb-3">Tipografi</h2>
    <div class="card card-soft mb-5"><div class="card-body">
        <p class="text-body-secondary small mb-3">Font: Plus Jakarta Sans (Google Fonts)</p>
        <h1 class="display-6 fw-bold">Judul besar (display-6)</h1>
        <h2 class="h3">Judul bagian (h3)</h2>
        <h3 class="h5">Sub judul (h5)</h3>
        <p class="mb-1">Teks isi: paragraf biasa untuk deskripsi dan penjelasan.</p>
        <p class="text-body-secondary mb-0">Teks sekunder: keterangan tambahan dan petunjuk.</p>
    </div></div>

    <h2 class="h5 mb-3">Tombol</h2>
    <div class="card card-soft mb-5"><div class="card-body d-flex flex-wrap gap-2">
        <button class="btn btn-brand">btn-brand</button>
        <button class="btn btn-outline-brand">btn-outline-brand</button>
        <button class="btn btn-outline-secondary">Sekunder</button>
        <button class="btn btn-outline-danger">Hapus</button>
        <button class="btn btn-brand" disabled>Nonaktif</button>
    </div></div>

    <h2 class="h5 mb-3">Lencana</h2>
    <div class="card card-soft mb-5"><div class="card-body d-flex flex-wrap gap-2 align-items-center">
        <span class="badge bg-brand-soft text-brand">Kategori</span>
        <x-stock-badge :stock="20" />
        <x-stock-badge :stock="3" />
        <x-stock-badge :stock="0" />
        <span class="badge rounded-pill text-bg-primary"><i class="bi bi-star-fill me-1"></i>Unggulan</span>
    </div></div>

    <h2 class="h5 mb-3">Kartu produk</h2>
    <div class="row g-4 mb-5">
        @foreach (\App\Models\Product::take(2)->get() as $product)
            <div class="col-6 col-md-3"><x-product-card :product="$product" /></div>
        @endforeach
    </div>

    <h2 class="h5 mb-3">Form</h2>
    <div class="card card-soft mb-5"><div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Normal</label>
                <input type="text" class="form-control" placeholder="Nama produk">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Dengan error</label>
                <input type="text" class="form-control is-invalid" value="">
                <div class="invalid-feedback">Kolom ini wajib diisi.</div>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Pilihan</label>
                <select class="form-select"><option>Pakaian</option><option>Aksesoris</option></select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Harga</label>
                <div class="input-group"><span class="input-group-text">Rp</span><input type="number" class="form-control" placeholder="0"></div>
            </div>
        </div>
    </div></div>

    <h2 class="h5 mb-3">Peringatan</h2>
    <div class="alert alert-success">Produk berhasil disimpan.</div>
    <div class="alert alert-danger mb-0">Terjadi kesalahan. Periksa kembali isian Anda.</div>
</section>
@endsection
