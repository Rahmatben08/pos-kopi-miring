<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use App\Models\ProductVariant;
use App\Models\SellerStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['variants', 'primaryImage']);

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        if ($request->filled('low_stock')) {
            $query->whereHas('variants', function ($q) {
                $q->where('stock_quantity', '<', 50);
            });
        }

        $products = $query->paginate(15);
        $sellers = User::where('role', 'seller')->where('status', 'active')->get();

        return view('pages.admin.stock.index', compact('products', 'sellers'));
    }

    public function allocate(Request $request)
    {
        $request->validate([
            'seller_id' => 'required|exists:users,id',
            'variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {
            $variant = ProductVariant::lockForUpdate()->findOrFail($request->variant_id);
            
            if ($variant->stock_quantity < $request->quantity) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => ['Stok gudang tidak mencukupi.'],
                ]);
            }

            // Reduce global stock
            $variant->stock_quantity -= $request->quantity;
            $variant->save();

            // Add to seller stock
            $sellerStock = SellerStock::firstOrCreate(
                ['seller_id' => $request->seller_id, 'variant_id' => $request->variant_id],
                ['quantity' => 0]
            );
            
            $sellerStock->quantity += $request->quantity;
            $sellerStock->save();
        });

        return redirect()->route('admin.stock.index')->with('success', 'Stok berhasil dialokasikan ke seller.');
    }
}
