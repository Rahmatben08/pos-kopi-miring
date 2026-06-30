<?php

namespace App\Http\Controllers\Production;

use App\Http\Controllers\Controller;
use App\Models\ProductionBatch;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BatchController extends Controller
{
    public function index()
    {
        $batches = ProductionBatch::with('productVariant.product')
            ->latest()
            ->paginate(10);

        return view('pages.production.batch.index', compact('batches'));
    }

    public function create()
    {
        $variants = ProductVariant::with('product')->get();
        return view('pages.production.batch.create', compact('variants'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'quantity'   => 'required|integer|min:1',
            'notes'      => 'nullable|string',
        ]);

        ProductionBatch::create([
            'variant_id' => $validated['variant_id'],
            'quantity'   => $validated['quantity'],
            'status'     => 'in_progress',
            'notes'      => $validated['notes'] ?? null,
            'started_at' => now(),
        ]);

        return redirect()->route('production.batch')->with('success', 'Batch produksi berhasil dibuat. Tekan "Selesaikan" setelah proses roasting selesai.');
    }

    public function complete(ProductionBatch $batch)
    {
        if ($batch->status === 'completed') {
            return back()->with('error', 'Batch ini sudah diselesaikan.');
        }

        DB::transaction(function () use ($batch) {
            $batch->update([
                'status'       => 'completed',
                'completed_at' => now(),
            ]);

            // lockForUpdate mencegah race condition jika ada batch lain selesai bersamaan
            $variant = ProductVariant::lockForUpdate()->findOrFail($batch->variant_id);
            $variant->increment('stock_quantity', $batch->quantity);
        });

        return back()->with('success', "Batch #{$batch->id} selesai. Stok gudang bertambah {$batch->quantity} pcs.");
    }
}

