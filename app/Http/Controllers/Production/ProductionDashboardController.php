<?php

namespace App\Http\Controllers\Production;

use App\Http\Controllers\Controller;
use App\Models\ProductionBatch;
use Illuminate\Http\Request;

class ProductionDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_batches' => ProductionBatch::count(),
            'active_batches' => ProductionBatch::where('status', 'in_progress')->count(),
            'completed_today' => ProductionBatch::whereDate('completed_at', today())->count(),
        ];

        $recentBatches = ProductionBatch::with('productVariant.product')
            ->latest()
            ->take(5)
            ->get();

        return view('pages.production.dashboard', compact('stats', 'recentBatches'));
    }
}
