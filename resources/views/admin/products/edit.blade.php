@extends('layouts.admin')

@section('title', 'Ubah produk')
@section('heading', 'Ubah produk')

@section('content')
<div class="card card-soft" style="max-width:48rem">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.products.update', $product) }}">
            @csrf
            @method('PUT')
            @include('admin.products._form')

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-brand">Simpan perubahan</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection