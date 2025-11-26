<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\MetricsController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:auth')->post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum', 'throttle:metrics'])->group(function () {
    Route::post('/save-metrics', [MetricsController::class, 'store']);
    Route::get('/metrics/latest', [MetricsController::class, 'latest']);
    Route::get('/metrics/by-date', [MetricsController::class, 'byDate']);
});
