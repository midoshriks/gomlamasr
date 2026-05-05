<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductsController;

Route::prefix('{store_id}/products')->group(function () {
    Route::get('/search', [ProductsController::class, 'search']);
    Route::get('/', [ProductsController::class, 'index']);
    Route::get('{id}', [ProductsController::class, 'show']);
    // Route::post('/orders', [ProductsController::class, 'createOrder']);
});
