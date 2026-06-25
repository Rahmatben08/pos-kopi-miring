<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with(['seller', 'variant.product']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->where('sale_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('sale_date', '<=', $request->date_to);
        }

        $sales = $query->paginate(15);

        return view('pages.admin.sales.index', compact('sales'));
    }

    public function verify(Sale $sale)
    {
        return view('pages.admin.sales.verify', compact('sale'));
    }

    public function approve(Request $request, Sale $sale)
    {
        $sale->update(['status' => 'paid']);

        return redirect()->route('admin.sales.index')->with('success', 'Penjayaran berhasil diverifikasi.');
    }
}
