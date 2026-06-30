<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Payment;
use App\Models\User;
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

        return view('pages.manager.reports.financial', compact('totalSales', 'totalPayments', 'salesByDay', 'dateFrom', 'dateTo'));
    }

    public function sellers(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->startOfMonth()->toDateString());
        $dateTo   = $request->get('date_to',   now()->endOfMonth()->toDateString());

        $sellers = User::where('role', 'seller')
            ->where('status', 'active')
            ->with('sellerProfile')
            ->get()
            ->map(function ($seller) use ($dateFrom, $dateTo) {
                $sales = Sale::where('seller_id', $seller->id)
                    ->whereBetween('sale_date', [$dateFrom, $dateTo])
                    ->with('details')
                    ->get();

                $seller->total_sales_amount = $sales->sum('total_price');
                // Hitung total items dari detail (kolom quantity tidak ada di sales)
                $seller->total_items_sold = $sales->sum(fn($s) => $s->details->sum('quantity'));

                return $seller;
            })
            ->sortByDesc('total_sales_amount');

        return view('pages.manager.reports.sellers', compact('sellers', 'dateFrom', 'dateTo'));
    }
}
