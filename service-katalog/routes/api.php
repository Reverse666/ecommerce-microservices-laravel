<?php

use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

Route::apiResource('produk', ProdukController::class);