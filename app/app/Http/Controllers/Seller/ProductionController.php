<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Http\Request;

class ProductionController extends Controller
{
    public function receive()
    {
        $receivedBatches = Sale::with(['seller', 'variant.product'])
            ->where('seller_id', auth()->id())
            ->where('status', 'paid')
            ->paginate(15);

        return view('pages.seller.production.receive', compact('receivedBatches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'sale_id' => 'required|exists:sales,id',
            'notes' => 'nullable|string',
        ]);

        $sale = Sale::where('seller_id', auth()->id())->findOrFail($request->sale_id);
        $sale->update(['notes' => $request->notes]);

        return redirect()->route('seller.production.receive')->with('success', 'Serah terima berhasil dicatat.');
    }
}
