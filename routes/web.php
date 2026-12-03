<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Rute Login (untuk mencegah error redirect auth)
Route::get('/login', function () {
    return 'Silakan login terlebih dahulu.';
})->name('login');

// Route untuk login otomatis sebagai Admin (untuk keperluan testing/screenshot cepat)
Route::get('/login-admin', function () {
    $user = User::where('role', 'admin')->first();
    Auth::login($user);

    return redirect('/modul');
});

// Route untuk login otomatis sebagai Staff (untuk keperluan testing/screenshot cepat)
Route::get('/login-staff', function () {
    $user = User::where('role', 'staff')->first();
    Auth::login($user);

    return redirect('/modul');
});

// Route Modul yang dilindungi middleware auth
Route::middleware(['auth'])->group(function () {
    Route::get('/modul', function () {
        return view('modul.index');
    })->name('modul.index');

    Route::delete('/modul/{id}', function ($id) {
        // Logika hapus
    })->middleware('role:admin')->name('modul.destroy');
});

// Rute Logout untuk tombol keluar di navbar
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
})->name('logout');