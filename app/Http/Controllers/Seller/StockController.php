<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index()
    {
        $products = Product::with(['variants', 'primaryImage'])
            ->where('is_active', true)
            ->paginate(15);

        return view('pages.seller.stock.index', compact('products'));
    }
}
