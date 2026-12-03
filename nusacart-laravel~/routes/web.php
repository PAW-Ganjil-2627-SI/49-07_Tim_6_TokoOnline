<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PengirimanController;

Route::get('/', [PengirimanController::class, 'index'])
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
