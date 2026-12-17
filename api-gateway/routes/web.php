<?php

use App\Http\Controllers\ObservabilityController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [ObservabilityController::class, 'dashboard']);
