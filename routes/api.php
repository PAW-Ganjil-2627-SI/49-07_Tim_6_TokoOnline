<?php

use App\Http\Controllers\Api\MerekController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::apiResource('merek', MerekController::class);
});