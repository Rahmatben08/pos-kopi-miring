<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\ProductReturn;
use App\Models\Sale;
use App\Models\ProductVariant;
use App\Models\SellerStock;
use Illuminate\Http\Request;

class ReturnController extends Controller
{
    public function create()
    {
        $sellerStocks = SellerStock::with('variant.product')
            ->where('seller_id', auth()->id())
            ->where('quantity', '>', 0)
            ->get();

        return view('pages.seller.returns.create', compact('sellerStocks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
            'reason' => 'required|string',
        ]);

        $sellerStock = SellerStock::where('seller_id', auth()->id())
            ->where('variant_id', $request->variant_id)
            ->first();

        if (!$sellerStock || $sellerStock->quantity < $request->quantity) {
            return back()->withErrors(['quantity' => 'Stok Anda tidak mencukupi untuk diretur.'])->withInput();
        }

        ProductReturn::create([
            'seller_id' => auth()->id(),
            'variant_id' => $request->variant_id,
            'quantity' => $request->quantity,
            'reason' => $request->reason,
        ]);

        return redirect()->route('seller.returns.status')->with('success', 'Retur berhasil diajukan.');
    }

    public function status()
    {
        $returns = ProductReturn::with('variant.product')
            ->where('seller_id', auth()->id())
            ->paginate(15);

        return view('pages.seller.returns.status', compact('returns'));
    }
}
