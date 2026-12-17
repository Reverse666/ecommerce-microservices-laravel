<?php

use App\Http\Controllers\PesananController;
use Illuminate\Support\Facades\Route;

Route::middleware('jwt.auth')->group(function () {
    Route::get('/pesanan', [PesananController::class, 'index']);
    Route::post('/pesanan', [PesananController::class, 'store']);
    Route::get('/pesanan/{id}', [PesananController::class, 'show']);
    Route::put('/pesanan/{id}/status', [PesananController::class, 'updateStatus']);
    Route::delete('/pesanan/{id}', [PesananController::class, 'destroy']);
});