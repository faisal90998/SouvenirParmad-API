<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * Katalog produk dengan filter kategori (?category=Pakaian).
     */
    public function index(Request $request)
    {
        $category = $request->query('category');

        $products = Product::query()
            ->when($category, fn ($query) => $query->where('category', $category))
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('shop.index', [
            'products' => $products,
            'activeCategory' => $category,
        ]);
    }

    /**
     * Detail produk. Route model binding memakai kolom slug (lihat routes/web.php).
     */
    public function show(Product $product)
    {
        $related = Product::where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('shop.show', [
            'product' => $product,
            'related' => $related,
        ]);
    }
}
