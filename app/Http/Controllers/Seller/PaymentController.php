<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::where('seller_id', auth()->id())
            ->paginate(15);

        return view('pages.seller.payments.index', compact('payments'));
    }
}
