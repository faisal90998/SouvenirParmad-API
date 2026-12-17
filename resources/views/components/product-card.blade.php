@props(['product'])

<a href="{{ route('shop.show', $product->slug) }}" class="card card-soft h-100 text-decoration-none text-reset">
    <div class="product-thumb t{{ $product->id % 6 }}">{{ $product->initials }}</div>
    <div class="card-body">
        <span class="badge bg-brand-soft text-brand mb-2">{{ $product->category }}</span>
        <h3 class="h6 mb-2">{{ $product->name }}</h3>
        <div class="d-flex justify-content-between align-items-center">
            <span class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
            <x-stock-badge :stock="$product->stock" />
        </div>
    </div>
</a>
