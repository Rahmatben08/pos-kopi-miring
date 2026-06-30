<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductionBatch;
use App\Models\ReplacementRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductionController extends Controller
{
    public function batch()
    {
        $products = Product::with('variants')->get();

        return view('pages.admin.production.batch', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.variant_id' => 'required|exists:product_variants,id',
            'items.*.quantity' => 'required|integer|min:1',
            'production_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::transaction(function () use ($validated, $request) {
                // Create the production batch record
                $batch = ProductionBatch::create([
                    'batch_number' => 'PB-' . date('Ymd') . '-' . rand(1000, 9999),
                    'status' => 'completed',
                    'notes' => $validated['notes'],
                    'started_at' => $validated['production_date'],
                    'completed_at' => now(),
                ]);

                foreach ($request->items as $item) {
                    // Gunakan lockForUpdate untuk menghindari race condition pada saat Admin mengupdate stok secara bersamaan
                    $variant = ProductVariant::lockForUpdate()->findOrFail($item['variant_id']);

                    \App\Models\ProductionBatchDetail::create([
                        'production_batch_id' => $batch->id,
                        'variant_id' => $variant->id,
                        'quantity' => $item['quantity'],
                    ]);

                    // Update the variant stock
                    $variant->stock_quantity += $item['quantity'];
                    $variant->save();
                }
            });

            return redirect()->route('admin.production.batch')
                ->with('success', 'Batch produksi berhasil ditambahkan dan stok telah diperbarui.');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menyimpan batch produksi: ' . $e->getMessage()])->withInput();
        }
    }

    public function replacement()
    {
        $products = Product::with('variants')->get();
        $pendingRequests = ReplacementRequest::with(['productVariant.product'])->where('status', 'pending')->get();
        $completedRequests = ReplacementRequest::with(['productVariant.product'])->where('status', 'completed')->get();

        return view('pages.admin.production.replacement', compact('products', 'pendingRequests', 'completedRequests'));
    }
}
