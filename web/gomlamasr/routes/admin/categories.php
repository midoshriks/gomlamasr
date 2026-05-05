<?php

//use App\Http\Controllers\Admin\CategoriesController;
use Illuminate\Support\Facades\Route;

//categories
Route::resource('categories',CategoriesController::class);
Route::controller(CategoriesController::class)->group(function(){
//    Route::resource('subcategories',SubCategoriesController::class);
    Route::get('categories/getCategory/{id}','getCategory');
    Route::get('categories/changeStatus/{id}','changeStatus');
    Route::get('categories/getSubcategoies/{id}','getSubcategoies');
    Route::get('categories/subcategoies/getproducts/{id}','getProducts');
  });

?>
