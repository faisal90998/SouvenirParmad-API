@extends('layouts.admin')

@section('title', 'Produk')
@section('heading', 'Produk')

@section('content')
<div class="card card-soft">
    <div class="card-body">
        {{-- Pencarian dan filter (metode GET, tanpa @csrf) --}}
        <div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
            <form method="GET" action="{{ route('admin.products.index') }}" class="d-flex flex-wrap gap-2">
                <div class="input-group" style="max-width:18rem">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama produk">
                </div>
                <select name="category" class="form-select" style="width:auto">
                    <option value="">Semua kategori</option>
                    @foreach (array_keys(\App\Models\Product::CATEGORIES) as $name)
                        <option value="{{ $name }}" @selected(request('category') === $name)>{{ $name }}</option>
                    @endforeach
                </select>
                <button class="btn btn-outline-brand">Terapkan</button>
            </form>

            {{-- KELAS: tombol ini akan mengarah ke route admin.products.create --}}
                        <a href="{{ route('admin.products.create') }}" class="btn btn-brand">
                <i class="bi bi-plus-lg me-1"></i>Tambah produk
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-admin table-hover mb-0">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th class="text-end">Harga</th>
                        <th>Stok</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="product-thumb sm t{{ $product->id % 6 }}">{{ $product->initials }}</div>
                                    <div>
                                        <div class="fw-semibold">
                                            {{ $product->name }}
                                            @if ($product->is_featured)<i class="bi bi-star-fill text-warning ms-1" title="Unggulan"></i>@endif
                                        </div>
                                        <small class="text-body-secondary">{{ $product->slug }}</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-brand-soft text-brand">{{ $product->category }}</span></td>
                            <td class="text-end">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td><span class="me-2">{{ $product->stock }}</span><x-stock-badge :stock="$product->stock" /></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('shop.show', $product->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Lihat di situs"><i class="bi bi-eye"></i></a>
                                {{-- KELAS: Ubah dan Hapus dibuat pada praktikum CRUD --}}
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-secondary" title="Ubah"><i class="bi bi-pencil"></i></a>
                                <button class="btn btn-sm btn-outline-danger" type="button" disabled title="Dibuat pada praktikum CRUD"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-body-secondary">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>Tidak ada produk yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-body-secondary">Menampilkan {{ $products->count() }} dari {{ $products->total() }} produk</small>
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection
