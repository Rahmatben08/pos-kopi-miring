<?php

namespace App\Http\Controllers\Production;

use App\Http\Controllers\Controller;
use App\Models\ReplacementRequest;
use Illuminate\Http\Request;

class ReplacementController extends Controller
{
    public function index()
    {
        $pendingRequests = ReplacementRequest::with('productVariant.product')
            ->where('status', 'pending')
            ->latest()
            ->get();

        $completedRequests = ReplacementRequest::with('productVariant.product')
            ->where('status', 'completed')
            ->latest()
            ->take(10)
            ->get();

        return view('pages.production.replacement', compact('pendingRequests', 'completedRequests'));
    }
}
