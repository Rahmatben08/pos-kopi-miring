<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_revenue' => Sale::sum('total_price'),
            'total_sellers' => User::where('role', 'seller')->where('status', 'active')->count(),
            'total_products' => Product::where('is_active', true)->count(),
            'monthly_revenue' => Sale::whereMonth('sale_date', now()->month)->sum('total_price'),
        ];

        $topSellers = User::where('role', 'seller')
            ->withCount(['sales' => function ($q) {
                $q->whereMonth('sale_date', now()->month);
            }])
            ->orderByDesc('sales_count')
            ->limit(5)
            ->get();

        $recentSales = Sale::with(['seller', 'variant.product'])->latest()->limit(10)->get();

        return view('pages.manager.dashboard', compact('stats', 'topSellers', 'recentSales'));
    }
}
