<?php

use App\Http\Controllers\GatewayController;
use App\Http\Controllers\ObservabilityController;
use Illuminate\Support\Facades\Route;

Route::get('/metrics', [ObservabilityController::class, 'metrics']);
Route::get('/auth/test-tokens', [GatewayController::class, 'generateTestTokens']);

Route::any('/{service}/{path?}', [GatewayController::class, 'forward'])
    ->where('service', 'produk|pesanan|pembayaran')
    ->where('path', '.*');