<?php
use App\Http\Controllers\Api\OrdersController;
use Illuminate\Support\Facades\Route;
Route::prefix('{store_id}/orders')->group(function () {
    Route::post('/create', [OrdersController::class, 'createOrder']);
    Route::get('/{phone}', [OrdersController::class, 'OrderCustomer']);
});
