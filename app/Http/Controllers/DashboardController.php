<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'total_revenue' => Sale::sum('total_amount'),
            'month_revenue' => Sale::whereDate('sale_date', '>=', now()->startOfMonth())->whereDate('sale_date', '<=', now()->endOfMonth())->sum('total_amount'),
            'total_sales' => Sale::count(),
            'customers' => Customer::count(),
            'products' => Product::count(),
            'low_stock' => Product::lowStock()->count(),
        ];

        $recentSales = Sale::with('customer')->latest('sale_date')->latest('id')->limit(5)->get();
        $lowStockProducts = Product::lowStock()->orderBy('stock')->limit(5)->get();
        $topProducts = Product::query()
            ->join('sale_product', 'sale_product.product_id', '=', 'products.id')
            ->join('sales', 'sales.id', '=', 'sale_product.sale_id')
            ->whereNull('sales.deleted_at')
            ->groupBy('products.id', 'products.name')
            ->select('products.name', DB::raw('SUM(sale_product.quantity) as sold_quantity'))
            ->orderByDesc('sold_quantity')->limit(5)->get();

        return view('dashboard', compact('stats', 'recentSales', 'lowStockProducts', 'topProducts'));
    }
}
