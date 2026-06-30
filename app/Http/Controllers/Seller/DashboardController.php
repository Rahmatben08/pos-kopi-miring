<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductReturn as ReturnModel;
use App\Models\Payment;
use App\Models\SellerStock;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $seller   = auth()->user();
        $sellerId = $seller->id;

        $activeStock = SellerStock::where('seller_id', $sellerId)->sum('quantity');

        // Qty sold today — dari sale_details (kolom quantity sudah tidak ada di tabel sales)
        $soldToday = \App\Models\SaleDetail::whereHas(
            'sale', fn($q) => $q->where('seller_id', $sellerId)->whereDate('sale_date', today())
        )->sum('quantity');

        $unsettledAmount = Sale::where('seller_id', $sellerId)
            ->where('status', \App\Enums\SaleStatus::Recorded->value)
            ->sum('total_price');

        $monthlySales = Sale::where('seller_id', $sellerId)
            ->whereMonth('sale_date', now()->month)
            ->whereYear('sale_date', now()->year)
            ->count(); // count transaksi, bukan qty (tidak ada kolom qty lagi)

        $stats = [
            'active_stock'       => $activeStock,
            'sold_today'         => $soldToday,
            'unsettled_amount'   => $unsettledAmount ?? 0,
            'monthly_sales'      => $monthlySales,
            'monthly_growth'     => 0,
            'pending_returns'    => \App\Models\ProductReturn::where('seller_id', $sellerId)->where('status', 'pending')->count(),
            'processing_returns' => \App\Models\ProductReturn::where('seller_id', $sellerId)->whereIn('status', ['approved', 'shipped'])->count(),
        ];

        // Eager-load details agar tidak N+1
        $recentSales = Sale::with('details.variant.product')
            ->where('seller_id', $sellerId)
            ->latest()
            ->limit(5)
            ->get()
            ->map(function ($sale) {
                $sale->is_settled = $sale->status->value !== 'recorded';
                return $sale;
            });

        $sellerStocks = SellerStock::with('variant.product')
            ->where('seller_id', $sellerId)
            ->get();

        // Hitung qty terjual dari sale_details (bukan kolom sales.quantity yang sudah dihapus)
        $stockItems = $sellerStocks->map(function ($stock) use ($sellerId) {
            $sold = \App\Models\SaleDetail::whereHas(
                'sale', fn($q) => $q->where('seller_id', $sellerId)
            )->where('variant_id', $stock->variant_id)->sum('quantity');

            return (object) [
                'variant'   => $stock->variant,
                'stock_in'  => $stock->quantity + $sold,
                'sold'      => $sold,
                'remaining' => $stock->quantity,
            ];
        });

        $notifications = \App\Models\Notification::where('user_id', $sellerId)
            ->where('is_read', false)
            ->latest()
            ->limit(5)
            ->get();

        return view('pages.seller.dashboard', compact('stats', 'recentSales', 'stockItems', 'notifications'));
    }
}
