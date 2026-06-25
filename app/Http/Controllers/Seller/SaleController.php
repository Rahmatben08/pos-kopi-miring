<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function create()
    {
        $products = Product::with('variants')->where('is_active', true)->get();

        return view('pages.seller.sales.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
            'sale_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $variant = ProductVariant::findOrFail($request->variant_id);

        if ($variant->stock_quantity < $request->quantity) {
            return back()->withErrors(['quantity' => 'Stok tidak mencukupi.'])->withInput();
        }

        $sale = Sale::create([
            'seller_id' => auth()->id(),
            'variant_id' => $request->variant_id,
            'quantity' => $request->quantity,
            'total_price' => $variant->selling_price * $request->quantity,
            'sale_date' => $request->sale_date,
            'notes' => $request->notes,
        ]);

        $variant->decrement('stock_quantity', $request->quantity);

        return redirect()->route('seller.sales.success')->with('success', 'Penjualan berhasil dicatat.');
    }

    public function history(Request $request)
    {
        $query = Sale::with('variant.product')->where('seller_id', auth()->id());

        if ($request->filled('date_from')) {
            $query->where('sale_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('sale_date', '<=', $request->date_to);
        }

        $sales = $query->paginate(15);

        return view('pages.seller.sales.history', compact('sales'));
    }

    public function success()
    {
        return view('pages.seller.sales.success');
    }
}
