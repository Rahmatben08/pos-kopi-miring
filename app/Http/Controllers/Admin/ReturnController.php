<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductReturn;
use Illuminate\Http\Request;

class ReturnController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductReturn::with(['seller', 'variant.product']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $returns = $query->paginate(15);

        return view('pages.admin.returns.index', compact('returns'));
    }

    public function show(ProductReturn $returnModel)
    {
        $returnModel->load(['seller', 'variant.product']);

        return view('pages.admin.returns.verify', compact('returnModel'));
    }

    public function approve(Request $request, ProductReturn $returnModel)
    {
        $returnModel->update(['status' => 'approved']);

        $variant = $returnModel->variant;
        $variant->increment('stock_quantity', $returnModel->quantity);

        return redirect()->route('admin.returns.index')->with('success', 'Retur berhasil disetujui.');
    }

    public function reject(Request $request, ProductReturn $returnModel)
    {
        $request->validate(['reason' => 'required|string']);
        $returnModel->update(['status' => 'rejected']);

        return redirect()->route('admin.returns.index')->with('success', 'Retur berhasil ditolak.');
    }
}
