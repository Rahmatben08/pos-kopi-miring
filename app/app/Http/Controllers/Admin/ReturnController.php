<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Return as ReturnModel;
use Illuminate\Http\Request;

class ReturnController extends Controller
{
    public function index(Request $request)
    {
        $query = ReturnModel::with(['seller', 'variant.product']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $returns = $query->paginate(15);

        return view('pages.admin.returns.index', compact('returns'));
    }

    public function show(ReturnModel $return)
    {
        $return->load(['seller', 'variant.product']);

        return view('pages.admin.returns.verify', compact('return'));
    }

    public function approve(Request $request, ReturnModel $return)
    {
        $return->update(['status' => 'approved']);

        $variant = $return->variant;
        $variant->increment('stock_quantity', $return->quantity);

        return redirect()->route('admin.returns.index')->with('success', 'Retur berhasil disetujui.');
    }

    public function reject(Request $request, ReturnModel $return)
    {
        $request->validate(['reason' => 'required|string']);
        $return->update(['status' => 'rejected']);

        return redirect()->route('admin.returns.index')->with('success', 'Retur berhasil ditolak.');
    }
}
