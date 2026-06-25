<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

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
            'product_variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
            'production_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        // TODO: Implement actual batch production logic
        // For now, just redirect back with success message
        return redirect()->route('admin.production.batch')
            ->with('success', 'Batch produksi berhasil ditambahkan.');
    }

    public function replacement()
    {
        $products = Product::with('variants')->get();
        $pendingRequests = collect(); // Empty collection for now - replacement_requests table not yet created
        $completedRequests = collect(); // Empty collection for now - replacement_requests table not yet created

        return view('pages.admin.production.replacement', compact('products', 'pendingRequests', 'completedRequests'));
    }
}
