<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Http\Request;

class LiveTrackingController extends Controller
{
    public function index()
    {
        $todaySales = Sale::with(['seller', 'variant.product'])
            ->whereDate('sale_date', now()->toDateString())
            ->orderByDesc('created_at')
            ->get();

        $totalToday = $todaySales->sum('total_price');
        $transactionCount = $todaySales->count();

        return view('pages.manager.live-tracking', compact('todaySales', 'totalToday', 'transactionCount'));
    }
}
