<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['variants', 'primaryImage'])->where('is_active', true);

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $products = $query->paginate(12);

        return view('pages.public.catalog', compact('products'));
    }

    public function show(Product $product)
    {
        $product->load(['variants', 'images']);

        return view('pages.public.product-detail', compact('product'));
    }
}
