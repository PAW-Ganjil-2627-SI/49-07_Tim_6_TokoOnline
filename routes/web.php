<?php

use App\Http\Controllers\MerekController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\VarianController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('merek.index');
});

Route::resource('merek', MerekController::class);
Route::resource('produk', ProdukController::class);
Route::resource('varian', VarianController::class)->except(['edit', 'update']);
