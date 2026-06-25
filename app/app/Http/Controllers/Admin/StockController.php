<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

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

        return view('pages.admin.stock.index', compact('products'));
    }
}
