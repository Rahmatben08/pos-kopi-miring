<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Http\Request;

class EvaluationController extends Controller
{
    public function index()
    {
        $seller = auth()->user();

        $monthlySales = Sale::selectRaw('MONTH(sale_date) as month, SUM(total_price) as total')
            ->where('seller_id', $seller->id)
            ->whereYear('sale_date', now()->year)
            ->groupByRaw('MONTH(sale_date)')
            ->orderByRaw('MONTH(sale_date)')
            ->get();

        $totalRevenue = Sale::where('seller_id', $seller->id)
            ->whereMonth('sale_date', now()->month)
            ->sum('total_price');

        $totalTransactions = Sale::where('seller_id', $seller->id)
            ->whereMonth('sale_date', now()->month)
            ->count();

        return view('pages.seller.evaluation', compact('monthlySales', 'totalRevenue', 'totalTransactions'));
    }
}
