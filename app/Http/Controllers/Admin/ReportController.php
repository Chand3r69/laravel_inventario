<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function products()
    {
        $products = Product::with('category')
            ->where('status', true)
            ->orderBy('name')
            ->get();

        $pdf = Pdf::loadView('admin.reports.products', compact('products'));

        return $pdf->download('inventario-productos.pdf');
    }

    public function lowStock()
    {
        $products = Product::with('category')
            ->where('status', true)
            ->whereColumn('stock', '<=', 'stock_min')
            ->orderBy('stock')
            ->get();

        $pdf = Pdf::loadView('admin.reports.low-stock', compact('products'));

        return $pdf->download('productos-stock-bajo.pdf');
    }

    public function byCategory(Category $category)
    {
        $products = $category->products()
            ->where('status', true)
            ->orderBy('name')
            ->get();

        $pdf = Pdf::loadView('admin.reports.products', compact('products'));

        return $pdf->download("productos-{$category->name}.pdf");
    }
}
