<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user()->load('sellerProfile');

        return view('pages.seller.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'store_name' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'whatsapp' => 'nullable|string|max:20',
            'photo' => 'nullable|image|max:2048',
        ]);

        $user = auth()->user();
        $user->update(['name' => $request->name]);

        $profileData = $request->only(['store_name', 'address', 'city', 'whatsapp']);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('sellers', 'public');
            $profileData['photo_path'] = $path;
        }

        if ($user->sellerProfile) {
            $user->sellerProfile->update($profileData);
        } else {
            $user->sellerProfile()->create($profileData);
        }

        return redirect()->route('seller.profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }
}
