<?php

namespace App\Http\Controllers\Production;

use App\Http\Controllers\Controller;
use App\Models\ProductionBatch;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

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
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        ProductionBatch::create([
            'variant_id' => $validated['variant_id'],
            'quantity' => $validated['quantity'],
            'status' => 'in_progress',
            'notes' => $validated['notes'] ?? null,
            'started_at' => now(),
        ]);

        return redirect()->route('production.batch')->with('success', 'Batch produksi berhasil dibuat');
    }
}
