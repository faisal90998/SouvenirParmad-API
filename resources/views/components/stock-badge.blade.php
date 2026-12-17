@props(['stock'])

@if ($stock <= 0)
    <span class="badge rounded-pill text-bg-danger">Habis</span>
@elseif ($stock <= \App\Models\Product::LOW_STOCK)
    <span class="badge rounded-pill text-bg-warning">Menipis ({{ $stock }})</span>
@else
    <span class="badge rounded-pill text-bg-success">Tersedia</span>
@endif
