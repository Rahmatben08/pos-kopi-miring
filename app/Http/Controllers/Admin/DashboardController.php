<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Models\ProductReturn as ReturnModel;
use App\Models\User;
use App\Models\Payment;
use App\Models\Notification;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_products' => Product::count(),
            'total_sales' => Sale::count(),
            'total_sellers' => User::where('role', 'seller')->where('status', 'active')->count(),
            'pending_returns' => ReturnModel::where('status', 'pending')->count(),
        ];

        $recentSales = Sale::with(['seller', 'details.variant.product'])->latest()->limit(5)->get();
        $notifications = Notification::where('user_id', auth()->id())->where('is_read', false)->limit(5)->get();

        return view('pages.admin.dashboard', compact('stats', 'recentSales', 'notifications'));
    }
}
