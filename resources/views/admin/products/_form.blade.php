{{-- Dipakai bersama oleh create dan edit. Membutuhkan variabel $product. --}}
<div class="row g-3">
    <div class="col-md-8">
        <label for="name" class="form-label fw-semibold">Nama produk</label>
        <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}"
               class="form-control @error('name') is-invalid @enderror" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="category" class="form-label fw-semibold">Kategori</label>
        <select id="category" name="category" class="form-select @error('category') is-invalid @enderror" required>
            <option value="">Pilih kategori</option>
            @foreach (array_keys(\App\Models\Product::CATEGORIES) as $name)
                <option value="{{ $name }}" @selected(old('category', $product->category) === $name)>{{ $name }}</option>
            @endforeach
        </select>
        @error('category')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="price" class="form-label fw-semibold">Harga</label>
        <div class="input-group @error('price') has-validation @enderror">
            <span class="input-group-text">Rp</span>
            <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" min="0"
                   class="form-control @error('price') is-invalid @enderror" required>
            @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <label for="stock" class="form-label fw-semibold">Stok</label>
        <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" min="0"
               class="form-control @error('stock') is-invalid @enderror" required>
        @error('stock')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label fw-semibold">Deskripsi</label>
        <textarea id="description" name="description" rows="4"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="is_featured" name="is_featured" value="1"
                   @checked(old('is_featured', $product->is_featured))>
            <label class="form-check-label" for="is_featured">Tampilkan sebagai produk unggulan</label>
        </div>
    </div>
</div>