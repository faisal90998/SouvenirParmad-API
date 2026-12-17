@extends('layouts.admin')

@section('title', 'Tambah produk')
@section('heading', 'Tambah produk')

@section('content')
<div class="card card-soft" style="max-width:48rem">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.products.store') }}">
            @csrf
            @include('admin.products._form', ['product' => new \App\Models\Product])

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-brand">Simpan</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection