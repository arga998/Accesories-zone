<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    // ─── Tampilkan halaman register ──────────────────────
    public function create(): View
    {
        return view('auth.register');
    }

    // ─── Proses data register ────────────────────────────
    public function store(Request $request): RedirectResponse
    {
        // Validasi input
        $request->validate([
            'name'         => ['required', 'string', 'max:100'],
            'email'        => ['required', 'string', 'email', 'max:100', 'unique:users'],
            'password'     => ['required', 'confirmed', Rules\Password::defaults()],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'address'      => ['nullable', 'string'],
        ]);

        // Buat user baru dengan role customer
        $user = User::create([
            'name'         => $request->name,
            'email'        => $request->email,
            'password'     => Hash::make($request->password),
            'phone_number' => $request->phone_number,
            'address'      => $request->address,
            'role'         => 'customer',
        ]);

        event(new Registered($user));

        // Redirect ke login setelah register berhasil
        return redirect()->route('login')
                         ->with('status', 'Akun berhasil dibuat! Silakan masuk.');
    }
}