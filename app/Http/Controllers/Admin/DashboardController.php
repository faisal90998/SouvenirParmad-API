<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalProducts' => Product::count(),
            'totalStock' => (int) Product::sum('stock'),
            'lowStockCount' => Product::where('stock', '<=', Product::LOW_STOCK)->count(),
            'inventoryValue' => (int) Product::selectRaw('SUM(price * stock) as total')->value('total'),
            'lowStock' => Product::where('stock', '<=', Product::LOW_STOCK)->orderBy('stock')->take(5)->get(),
            'perCategory' => Product::selectRaw('category, COUNT(*) as total')
                ->groupBy('category')
                ->pluck('total', 'category'),
        ]);
    }
}
