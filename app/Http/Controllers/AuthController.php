<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('home'))
                ->with('pesan', 'Berhasil login sebagai ' . Auth::user()->name . '.');
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    }

    public function loginAdmin(Request $request)
    {
        $user = User::where('role', 'admin')->first();

        if (!$user) {
            return redirect()->route('home')
                ->with('error', 'Akun admin belum tersedia. Jalankan php artisan db:seed terlebih dahulu.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('modul.index');
    }

    public function loginStaff(Request $request)
    {
        $user = User::where('role', 'staff')->first();

        if (!$user) {
            return redirect()->route('home')
                ->with('error', 'Akun staff belum tersedia. Jalankan php artisan db:seed terlebih dahulu.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('modul.index');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('pesan', 'Anda telah berhasil logout.');
    }
}
