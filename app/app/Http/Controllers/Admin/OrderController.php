<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function create()
    {
        $sales = Sale::with(['seller', 'variant.product'])->where('status', 'paid')->get();
        $products = Product::with('variants')->where('is_active', true)->get();
        $users = User::where('role', 'seller')->where('status', 'active')->get();

        return view('pages.admin.orders.create', compact('sales', 'products', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'seller_id' => 'required|exists:users,id',
            'variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $variant = ProductVariant::findOrFail($request->variant_id);

        $sale = Sale::create([
            'seller_id' => $request->seller_id,
            'variant_id' => $request->variant_id,
            'quantity' => $request->quantity,
            'total_price' => $variant->selling_price * $request->quantity,
            'sale_date' => now(),
            'notes' => $request->notes,
            'status' => 'recorded',
        ]);

        return redirect()->route('admin.orders.show', $sale)->with('success', 'Surat order berhasil dibuat.');
    }

    public function show(Sale $order)
    {
        $order->load(['seller', 'variant.product']);

        return view('pages.admin.orders.preview', compact('order'));
    }
}
