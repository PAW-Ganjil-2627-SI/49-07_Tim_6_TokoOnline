<?php

use App\Http\Controllers\AlamatController;
use App\Http\Controllers\ProfilController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/login-admin', function () {
    $user = User::where('role', 'admin')->first();

    if (!$user) {
        return redirect()->route('home')->with('error', 'Akun admin belum tersedia.');
    }

    Auth::login($user);

    return redirect()->route('modul.index');
})->name('login.admin');

Route::get('/login-staff', function () {
    $user = User::where('role', 'staff')->first();

    if (!$user) {
        return redirect()->route('home')->with('error', 'Akun staff belum tersedia.');
    }

    Auth::login($user);

    return redirect()->route('modul.index');
})->name('login.staff');

Route::middleware(['auth'])->group(function () {
    Route::get('/modul', function () {
        return view('modul.index');
    })->name('modul.index');

    Route::delete('/modul/{id}', function ($id) {
        return redirect()->route('modul.index')->with('pesan', 'Modul berhasil dihapus oleh Admin.');
    })->middleware('role:admin')->name('modul.destroy');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');

Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
Route::get('/alamat', [AlamatController::class, 'index'])->name('alamat.index');
Route::post('/alamat', [AlamatController::class, 'store'])->name('alamat.store');
Route::put('/alamat/{id}', [AlamatController::class, 'update'])->name('alamat.update');
Route::delete('/alamat/{id}', [AlamatController::class, 'destroy'])->name('alamat.destroy');
