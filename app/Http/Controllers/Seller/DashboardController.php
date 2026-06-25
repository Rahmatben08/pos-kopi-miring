<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductReturn as ReturnModel;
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

        // Build stock items from product variants for this seller
        $variants = ProductVariant::with('product')
            ->whereHas('product', function ($q) use ($seller) {
                $q->where('is_active', true);
            })
            ->get();

        $stockItems = $variants->map(function ($variant) use ($seller) {
            $sold = Sale::where('seller_id', $seller->id)
                ->where('variant_id', $variant->id)
                ->sum('quantity');

            return (object) [
                'variant' => $variant,
                'stock_in' => $variant->stock_quantity + $sold,
                'sold' => $sold,
                'remaining' => $variant->stock_quantity,
            ];
        });

        $notifications = \App\Models\Notification::where('user_id', $seller->id)
            ->where('is_read', false)
            ->latest()
            ->limit(5)
            ->get();

        return view('pages.seller.dashboard', compact('stats', 'recentSales', 'stockItems', 'notifications'));
    }
}
