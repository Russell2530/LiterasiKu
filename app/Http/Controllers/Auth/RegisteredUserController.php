<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 🔹 Buat user baru dengan role default 'siswa'
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'siswa', // tambahkan role default
        ]);

        event(new Registered($user));

        Auth::login($user);

        // 🔹 Arahkan sesuai role
        if ($user->role === 'guru') {
            return redirect()->intended(route('dashboard', absolute: false));
        } elseif ($user->role === 'siswa') {
            return redirect()->intended(route('jurnal.index', absolute: false));
        }

        // 🔹 fallback
        return redirect('/');
    }
}
