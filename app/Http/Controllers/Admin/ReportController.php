<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Payment;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function financial(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->startOfMonth()->toDateString());
        $dateTo = $request->get('date_to', now()->endOfMonth()->toDateString());

        $totalSales = Sale::whereBetween('sale_date', [$dateFrom, $dateTo])->sum('total_price');
        $totalPayments = Payment::where('status', 'paid')->whereBetween('paid_at', [$dateFrom, $dateTo])->sum('amount');
        $salesByDay = Sale::selectRaw('sale_date, SUM(total_price) as total')
            ->whereBetween('sale_date', [$dateFrom, $dateTo])
            ->groupBy('sale_date')
            ->orderBy('sale_date')
            ->get();

        return view('pages.admin.reports.financial', compact('totalSales', 'totalPayments', 'salesByDay', 'dateFrom', 'dateTo'));
    }

    public function profitLoss(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->startOfMonth()->toDateString());
        $dateTo   = $request->get('date_to',   now()->endOfMonth()->toDateString());

        $totalRevenue = Sale::whereBetween('sale_date', [$dateFrom, $dateTo])->sum('total_price');

        // HPP dihitung dari sale_details JOIN product_variants (kolom lama sudah dihapus dari sales)
        $totalHpp = \App\Models\SaleDetail::join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->join('product_variants', 'sale_details.variant_id', '=', 'product_variants.id')
            ->whereBetween('sales.sale_date', [$dateFrom, $dateTo])
            ->sum(\DB::raw('product_variants.hpp * sale_details.quantity'));

        $grossProfit = $totalRevenue - $totalHpp;

        return view('pages.admin.reports.profit-loss', compact('totalRevenue', 'totalHpp', 'grossProfit', 'dateFrom', 'dateTo'));
    }
}
