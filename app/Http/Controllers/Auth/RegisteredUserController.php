<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;

use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('pages.auth.register');
    }

    public function store(Request $request): RedirectResponse
       {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:seller,produksi'],
            'store_name' => ['required_if:role,seller', 'string', 'max:255'],
            'whatsapp' => ['nullable', 'string', 'max:20'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => 'pending',
        ]);

        if ($request->role === 'seller') {
            $user->sellerProfile()->create([
                'store_name' => $request->store_name,
                'whatsapp' => $request->whatsapp,
            ]);
        }

        event(new Registered($user));
        Auth::login($user);

        $redirect = match (true) {
            $user->isSuperAdmin() => route('admin.dashboard'),
            $user->isAdmin() => route('admin.dashboard'),
            $user->isManager() => route('manager.dashboard'),
            $user->isSeller() => route('seller.dashboard'),
            $user->isProduksi() => route('production.dashboard'),
            default => route('home'),
        };

        return redirect($redirect);
    }
}
