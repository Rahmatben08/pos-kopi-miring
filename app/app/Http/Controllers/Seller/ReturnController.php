<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Return as ReturnModel;
use App\Models\Sale;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class ReturnController extends Controller
{
    public function create()
    {
        $sales = Sale::with('variant.product')
            ->where('seller_id', auth()->id())
            ->get();

        return view('pages.seller.returns.create', compact('sales'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
            'reason' => 'required|string',
        ]);

        ReturnModel::create([
            'seller_id' => auth()->id(),
            'variant_id' => $request->variant_id,
            'quantity' => $request->quantity,
            'reason' => $request->reason,
        ]);

        return redirect()->route('seller.returns.status')->with('success', 'Retur berhasil diajukan.');
    }

    public function status()
    {
        $returns = ReturnModel::with('variant.product')
            ->where('seller_id', auth()->id())
            ->paginate(15);

        return view('pages.seller.returns.status', compact('returns'));
    }
}
