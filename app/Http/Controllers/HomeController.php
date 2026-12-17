<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
    /**
     * Landing page: produk unggulan dan daftar kategori.
     */
    public function index()
    {
        $featured = Product::where('is_featured', true)->latest()->take(4)->get();

        $counts = Product::selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        return view('home', [
            'featured' => $featured,
            'counts' => $counts,
            'totalProducts' => Product::count(),
        ]);
    }
}
