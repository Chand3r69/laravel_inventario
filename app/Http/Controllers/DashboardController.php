<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $lowStockProducts = Product::whereColumn('stock', '<=', 'stock_min')
            ->where('stock', '>', 0)
            ->count();
        $outOfStockProducts = Product::where('stock', 0)->count();

        $productsByCategory = Category::withCount('products')
            ->orderBy('products_count', 'desc')
            ->get()
            ->map(fn ($c) => ['name' => $c->name, 'count' => $c->products_count]);

        $totalStock = Product::sum('stock');
        $lowStockCount = Product::whereColumn('stock', '<=', 'stock_min')
            ->where('stock', '>', 0)
            ->sum('stock');
        $healthyStock = $totalStock - $lowStockCount;

        $lowestStock = Product::with('category')
            ->where('status', true)
            ->orderBy('stock')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalCategories',
            'lowStockProducts',
            'outOfStockProducts',
            'productsByCategory',
            'totalStock',
            'lowStockCount',
            'healthyStock',
            'lowestStock',
        ));
    }
}
