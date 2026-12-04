<?php

use App\Http\Controllers\AlamatController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MerekController;
use App\Http\Controllers\PengirimanController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\VarianController;
use App\Http\Controllers\VoucherController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Rute Autentikasi (Login & Logout)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/login-admin', [AuthController::class, 'loginAdmin'])->name('login.admin');
Route::get('/login-staff', [AuthController::class, 'loginStaff'])->name('login.staff');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route Modul Pembelajaran & RBAC (dilindungi middleware auth)
Route::middleware(['auth'])->group(function () {
    Route::get('/modul', function () {
        return view('modul.index');
    })->name('modul.index');

    Route::delete('/modul/{id}', function ($id) {
        return redirect()->route('modul.index')->with('pesan', 'Modul berhasil dihapus oleh Admin.');
    })->middleware('role:admin')->name('modul.destroy');
});

// Modul C — Ekspedisi Kirim / Pengiriman (Teuku)
Route::get('/pengiriman', [PengirimanController::class, 'index'])
    ->name('pengiriman.index');

Route::get('/layanan', [PengirimanController::class, 'create'])
    ->name('pengiriman.create');

Route::post('/layanan', [PengirimanController::class, 'store'])
    ->name('pengiriman.store');

Route::get('/pengiriman/{id}/edit', [PengirimanController::class, 'edit'])
    ->name('pengiriman.edit');

Route::put('/pengiriman/{id}', [PengirimanController::class, 'update'])
    ->name('pengiriman.update');

Route::delete('/pengiriman/{id}', [PengirimanController::class, 'destroy'])
    ->name('pengiriman.destroy');

// Modul Pelanggan & Kelola Alamat (Claudia)
Route::get('/profil', [ProfilController::class, 'index'])
    ->name('profil.index');

Route::get('/alamat', [AlamatController::class, 'index'])
    ->name('alamat.index');

Route::post('/alamat', [AlamatController::class, 'store'])
    ->name('alamat.store');

Route::put('/alamat/{id}', [AlamatController::class, 'update'])
    ->name('alamat.update');

Route::delete('/alamat/{id}', [AlamatController::class, 'destroy'])
    ->name('alamat.destroy');

// Modul Produk, Merek, dan Varian (Rio)
Route::resource('merek', MerekController::class);
Route::resource('produk', ProdukController::class);
Route::resource('varian', VarianController::class)->except(['edit', 'update']);

// Modul Voucher & Promo (Rahma)
Route::resource('voucher', VoucherController::class)->except(['show']);
