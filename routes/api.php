<?php

use App\Http\Controllers\Api\StorefrontController;
use App\Http\Controllers\Api\OrderProofController;
use App\Http\Controllers\CheckoutController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/menu', [StorefrontController::class, 'menu'])->name('v1.menu');
    Route::post('/orders', [CheckoutController::class, 'procesar'])
        ->middleware('throttle:10,1')
        ->name('v1.orders.store');
    Route::get('/orders/{pedido}/{token}', [StorefrontController::class, 'track'])
        ->middleware('throttle:30,1')
        ->name('v1.orders.track');
    Route::post('/orders/{pedido}/{token}/proof', [OrderProofController::class, 'store'])
        ->middleware('throttle:5,10')
        ->name('v1.orders.proof');
});
