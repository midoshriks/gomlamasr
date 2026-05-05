<?php
use Illuminate\Support\Facades\Route;

//categories
Route::group([],function(){
    Route::resource('categories','CategoriesController');
    Route::resource('subcategories','SubCategoriesController');
    Route::get('categories/getCategory/{id}','CategoriesController@getCategory');
    Route::get('categories/changeStatus/{id}','CategoriesController@changeStatus');
    Route::get('categories/getSubcategoies/{id}','CategoriesController@getSubcategoies');
  });

?>
