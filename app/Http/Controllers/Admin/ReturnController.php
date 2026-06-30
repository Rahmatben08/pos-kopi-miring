<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductReturn;
use App\Models\SellerStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

        return view('pages.admin.returns.verify', ['return' => $returnModel]);
    }

    public function approve(Request $request, ProductReturn $returnModel)
    {
        $request->validate(['return_action' => 'required|in:waste,restock']);

        if ($returnModel->status->value === 'approved') {
            return back()->with('error', 'Retur ini sudah disetujui.');
        }

        DB::transaction(function () use ($request, $returnModel) {
            $returnModel->update(['status' => 'approved']);

            if ($request->return_action === 'restock') {
                // Kembalikan stok ke gudang pusat
                $returnModel->variant()->lockForUpdate()->first()
                    ->increment('stock_quantity', $returnModel->quantity);
            }

            // Kurangi stok seller
            $sellerStock = SellerStock::where('seller_id', $returnModel->seller_id)
                ->where('variant_id', $returnModel->variant_id)
                ->lockForUpdate()
                ->first();

            if ($sellerStock) {
                $sellerStock->decrement('quantity', $returnModel->quantity);
            }
        });

        return redirect()->route('admin.returns.index')
            ->with('success', 'Retur disetujui. Tindakan stok: ' . $request->return_action);
    }

    public function reject(Request $request, ProductReturn $returnModel)
    {
        $request->validate(['reason' => 'required|string']);
        $returnModel->update(['status' => 'rejected']);

        return redirect()->route('admin.returns.index')->with('success', 'Retur berhasil ditolak.');
    }
}
