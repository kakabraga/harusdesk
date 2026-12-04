<?php

use App\Http\Controllers\Plan\PlanController;
use Illuminate\Support\Facades\Route;

Route::prefix('plans')
    ->name('plans.')
    ->group(function () {
        Route::get('/', [PlanController::class, 'index']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/', [PlanController::class, 'store']);
            Route::delete('/{plan}', [PlanController::class, 'destroy']);
        });
    });
