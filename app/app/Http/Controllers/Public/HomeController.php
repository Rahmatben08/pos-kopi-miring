<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::with(['variants', 'primaryImage'])
            ->where('is_active', true)
            ->limit(6)
            ->get();

        return view('pages.public.home', compact('featuredProducts'));
    }
}
