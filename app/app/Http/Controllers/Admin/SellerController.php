<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class SellerController extends Controller
{
    public function pending()
    {
        $sellers = User::where('role', 'seller')
            ->where('status', 'pending')
            ->with('sellerProfile')
            ->paginate(15);

        return view('pages.admin.sellers.pending', compact('sellers'));
    }

    public function approve(User $seller)
    {
        $seller->update(['status' => 'active']);

        if ($seller->sellerProfile) {
            $seller->sellerProfile->update(['verified_at' => now()]);
        }

        return redirect()->route('admin.sellers.pending')->with('success', 'Seller berhasil disetujui.');
    }

    public function reject(User $seller)
    {
        $seller->update(['status' => 'inactive']);

        return redirect()->route('admin.sellers.pending')->with('success', 'Seller berhasil ditolak.');
    }
}
