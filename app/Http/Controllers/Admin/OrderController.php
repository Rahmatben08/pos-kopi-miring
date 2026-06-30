<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\SellerStock;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function create()
    {
        $products = Product::with('variants')->where('is_active', true)->get();
        $users = User::where('role', 'seller')->where('status', 'active')->get();

        return view('pages.admin.orders.create', compact('products', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'seller_id' => 'required|exists:users,id',
            'shipping_date' => 'nullable|date',
            'shipping_address' => 'nullable|string',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.variant_id' => 'required|exists:product_variants,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            $order = Order::create([
                'seller_id' => $request->seller_id,
                'order_number' => 'SO-' . time() . rand(10, 99),
                'total_amount' => 0,
                'status' => 'pending',
                'notes' => $request->notes,
            ]);

            $totalAmount = 0;

            foreach ($request->items as $item) {
                $variant = ProductVariant::findOrFail($item['variant_id']);
                $subtotal = $variant->selling_price * $item['quantity'];
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'variant_id' => $variant->id,
                    'quantity' => $item['quantity'],
                    'price' => $variant->selling_price,
                    'subtotal' => $subtotal,
                ]);

                $totalAmount += $subtotal;
            }

            $order->update(['total_amount' => $totalAmount]);

            DB::commit();

            return redirect()->route('admin.orders.show', $order)->with('success', 'Surat order berhasil dibuat dan menunggu persetujuan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat membuat pesanan: ' . $e->getMessage());
        }
    }

    public function show(Order $order)
    {
        $order->load(['seller', 'items.variant.product']);
        return view('pages.admin.orders.preview', compact('order'));
    }
    
    public function approve(Order $order)
    {
        if ($order->status !== 'pending') {
            return back()->with('error', 'Pesanan sudah diproses.');
        }

        try {
            DB::beginTransaction();
            
            $order->load('items.variant');
            
            foreach ($order->items as $item) {
                $variant = $item->variant;
                
                // 1. Check central stock
                if ($variant->stock_quantity < $item->quantity) {
                    throw new \Exception("Stok pusat tidak mencukupi untuk varian {$variant->product->name} - {$variant->weight_grams}g. Sisa stok: {$variant->stock_quantity}");
                }
                
                // 2. Decrement central stock
                $variant->decrement('stock_quantity', $item->quantity);
                
                // 3. Increment seller stock
                SellerStock::updateOrCreate(
                    ['seller_id' => $order->seller_id, 'variant_id' => $item->variant_id],
                    ['quantity' => DB::raw("quantity + {$item->quantity}")]
                );
            }
            
            $order->update(['status' => 'approved']);
            
            DB::commit();
            
            return back()->with('success', 'Pesanan berhasil disetujui. Stok gudang pusat telah dikurangi dan stok etalase seller telah ditambah.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyetujui pesanan: ' . $e->getMessage());
        }
    }
}
