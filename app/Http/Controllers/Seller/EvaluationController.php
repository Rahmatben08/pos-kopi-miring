<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\ProductReturn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EvaluationController extends Controller
{
    public function index()
    {
        $seller = auth()->user();
        $sellerId = $seller->id;
        $now = now();

        // --- Metric Bulan Ini vs Bulan Lalu ---
        $currentMonthRevenue = Sale::where('seller_id', $sellerId)
            ->whereYear('sale_date', $now->year)
            ->whereMonth('sale_date', $now->month)
            ->where('status', 'paid')
            ->sum('total_price');

        $lastMonthRevenue = Sale::where('seller_id', $sellerId)
            ->whereYear('sale_date', $now->copy()->subMonth()->year)
            ->whereMonth('sale_date', $now->copy()->subMonth()->month)
            ->where('status', 'paid')
            ->sum('total_price');

        $revenueGrowth = $lastMonthRevenue > 0
            ? round((($currentMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1)
            : ($currentMonthRevenue > 0 ? 100 : 0);

        $totalTransactions = Sale::where('seller_id', $sellerId)
            ->whereMonth('sale_date', $now->month)
            ->count();

        $verifiedTransactions = Sale::where('seller_id', $sellerId)
            ->whereMonth('sale_date', $now->month)
            ->where('status', 'paid')
            ->count();

        $verifiedRatio = $totalTransactions > 0
            ? round(($verifiedTransactions / $totalTransactions) * 100)
            : 0;

        // --- Total Retur Bulan Ini ---
        $totalReturns = ProductReturn::where('seller_id', $sellerId)
            ->whereMonth('created_at', $now->month)
            ->count();

        // --- Data 12 Bulan untuk Chart ---
        $monthlySales = collect();
        for ($i = 11; $i >= 0; $i--) {
            $month = $now->copy()->subMonths($i);
            $total = Sale::where('seller_id', $sellerId)
                ->whereYear('sale_date', $month->year)
                ->whereMonth('sale_date', $month->month)
                ->where('status', 'paid')
                ->sum('total_price');

            $monthlySales->push((object)[
                'month'      => $month->month,
                'month_name' => $month->isoFormat('MMM'),
                'year'       => $month->year,
                'total'      => $total,
            ]);
        }

        // --- Bulan Terbaik Tahun Ini ---
        $bestMonth = $monthlySales->sortByDesc('total')->first();

        // --- Top 5 Produk Terlaris Seller Ini ---
        $topProducts = SaleDetail::whereHas('sale', fn($q) => $q->where('seller_id', $sellerId)->where('status', 'paid'))
            ->select('variant_id', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_revenue'))
            ->groupBy('variant_id')
            ->orderByDesc('total_qty')
            ->with('variant.product')
            ->take(5)
            ->get();

        // --- Skor Kinerja (0–100) ---
        $performanceScore = $this->calculatePerformanceScore(
            $revenueGrowth, $verifiedRatio, $totalReturns, $totalTransactions
        );

        return view('pages.seller.evaluation', compact(
            'monthlySales',
            'currentMonthRevenue',
            'lastMonthRevenue',
            'revenueGrowth',
            'totalTransactions',
            'verifiedTransactions',
            'verifiedRatio',
            'totalReturns',
            'bestMonth',
            'topProducts',
            'performanceScore',
        ));
    }

    private function calculatePerformanceScore(float $growth, int $verifiedRatio, int $returns, int $transactions): int
    {
        $score = 50; // Base score

        // Growth contribution (+/- 20)
        $score += min(20, max(-20, $growth / 5));

        // Verification ratio (+15 max)
        $score += ($verifiedRatio / 100) * 15;

        // Returns deduction (up to -15)
        if ($transactions > 0) {
            $returnRate = ($returns / $transactions) * 100;
            $score -= min(15, $returnRate * 3);
        }

        return (int) max(0, min(100, round($score)));
    }
}
