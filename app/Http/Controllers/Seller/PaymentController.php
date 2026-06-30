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
    
    public function edit(Payment $payment)
    {
        if ($payment->seller_id !== auth()->id() || $payment->status->value === 'paid') {
            abort(403);
        }

        return view('pages.seller.payments.edit', compact('payment'));
    }

    public function update(Request $request, Payment $payment)
    {
        if ($payment->seller_id !== auth()->id() || $payment->status->value === 'paid') {
            abort(403);
        }

        $request->validate([
            'bank_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:255',
            'proof' => 'required|image|max:2048',
        ]);

        $path = $request->file('proof')->store('payments', 'public');

        $payment->update([
            'bank_name' => $request->bank_name,
            'account_number' => $request->account_number,
            'proof_path' => $path,
            // Status wait for admin verification, maybe add a new status or just leave it unpaid but with proof_path filled
            // Let's just leave status as is, Admin will verify and set to 'paid'
        ]);

        return redirect()->route('seller.payments.index')->with('success', 'Bukti pembayaran berhasil diupload. Menunggu verifikasi admin.');
    }
}
