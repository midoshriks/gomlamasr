<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductsController;
use App\Http\Controllers\Api\StoreController;

Route::get('/{store_slug}', [StoreController::class, 'index']);
Route::get('/{store_slug}/banners', [StoreController::class, 'banners']);
Route::post('/{store_slug}/follow', [StoreController::class, 'follow']);

