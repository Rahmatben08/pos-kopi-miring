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

    public function replacement()
    {
        $products = Product::with('variants')->get();

        return view('pages.admin.production.replacement', compact('products'));
    }
}
