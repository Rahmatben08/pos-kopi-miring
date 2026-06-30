<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\SellerStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function create()
    {
        $sellerId = auth()->id();
        $sellerStocks = SellerStock::with('variant.product')
            ->where('seller_id', $sellerId)
            ->where('quantity', '>', 0)
            ->get();

        return view('pages.seller.sales.create', compact('sellerStocks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.variant_id' => 'required|exists:product_variants,id',
            'items.*.quantity' => 'required|integer|min:1',
            'sale_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $totalPrice = 0;
                
                // Create Sale Record
                $sale = Sale::create([
                    'seller_id' => auth()->id(),
                    'total_price' => 0, // Will be updated later
                    'sale_date' => $request->sale_date,
                    'notes' => $request->notes,
                ]);

                foreach ($request->items as $item) {
                    $variant = ProductVariant::findOrFail($item['variant_id']);
                    
                    // Gunakan lockForUpdate untuk menghindari race condition
                    $sellerStock = SellerStock::where('seller_id', auth()->id())
                        ->where('variant_id', $item['variant_id'])
                        ->lockForUpdate()
                        ->first();

                    if (!$sellerStock || $sellerStock->quantity < $item['quantity']) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'items' => ["Stok untuk " . $variant->product->name . " tidak mencukupi."]
                        ]);
                    }

                    $subtotal = $variant->selling_price * $item['quantity'];
                    $totalPrice += $subtotal;

                    // Create Sale Detail
                    \App\Models\SaleDetail::create([
                        'sale_id' => $sale->id,
                        'variant_id' => $item['variant_id'],
                        'quantity' => $item['quantity'],
                        'subtotal' => $subtotal,
                    ]);

                    // Kurangi stok
                    $sellerStock->quantity -= $item['quantity'];
                    $sellerStock->save();
                }

                // Update final total price
                $sale->update(['total_price' => $totalPrice]);
            });
            
            return redirect()->route('seller.sales.success')->with('success', 'Penjualan berhasil dicatat.');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal mencatat transaksi: ' . $e->getMessage()])->withInput();
        }
    }

    public function history(Request $request)
    {
        $query = Sale::with('details.variant.product')->where('seller_id', auth()->id());

        if ($request->filled('date_from')) {
            $query->where('sale_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('sale_date', '<=', $request->date_to);
        }

        $sales = $query->paginate(15);

        return view('pages.seller.sales.history', compact('sales'));
    }

    public function printReceipt(Sale $sale)
    {
        // Ensure seller owns this sale
        if ($sale->seller_id !== auth()->id()) {
            abort(403);
        }
        $sale->load('details.variant.product', 'seller');
        return view('pages.seller.sales.print', compact('sale'));
    }

    public function success()
    {
        return view('pages.seller.sales.success');
    }
}
