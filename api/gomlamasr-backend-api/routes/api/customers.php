<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CustomersController;

Route::prefix('customers')->group(function () {
    Route::get('/', [CustomersController::class, 'index']);
    Route::post('/create', [CustomersController::class, 'store']);
});
