<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoriesController;

Route::prefix('{store_id}')->group(function () {
    Route::prefix('categories')->group(function () {
        Route::get('/', [CategoriesController::class, 'index']);
        Route::get('/{category_id}', [CategoriesController::class, 'category']);
    });
    Route::get('/subcategories/{subcategory_id}', [CategoriesController::class, 'subcategory']);
});
