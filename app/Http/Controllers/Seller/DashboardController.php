<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Return as ReturnModel;
use App\Models\Payment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $seller = auth()->user();

        $stats = [
            'total_sales' => Sale::where('seller_id', $seller->id)->count(),
            'total_revenue' => Sale::where('seller_id', $seller->id)->sum('total_price'),
            'pending_returns' => ReturnModel::where('seller_id', $seller->id)->where('status', 'pending')->count(),
            'low_stock' => ProductVariant::where('stock_quantity', '<', 50)->count(),
        ];

        $recentSales = Sale::with('variant.product')
            ->where('seller_id', $seller->id)
            ->latest()
            ->limit(5)
            ->get();

        return view('pages.seller.dashboard', compact('stats', 'recentSales'));
    }
}
