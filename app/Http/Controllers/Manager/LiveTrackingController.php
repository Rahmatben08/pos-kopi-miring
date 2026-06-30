<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Http\Request;

class LiveTrackingController extends Controller
{
    public function index(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->toDateString());
        $dateTo = $request->get('date_to', now()->toDateString());

        $todaySales = Sale::with(['seller', 'variant.product'])
            ->whereBetween('sale_date', [$dateFrom, $dateTo])
            ->orderByDesc('created_at')
            ->get();

        $totalToday = $todaySales->sum('total_price');
        $transactionCount = $todaySales->count();

        return view('pages.manager.live-tracking', compact('todaySales', 'totalToday', 'transactionCount', 'dateFrom', 'dateTo'));
    }
}
