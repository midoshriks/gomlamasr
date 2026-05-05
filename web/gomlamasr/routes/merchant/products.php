<?php

use Illuminate\Support\Facades\Route;

//products
Route::group([],function(){
  Route::get('products/select','ProductsController@select');
  Route::post('products/select','ProductsController@select');
  Route::resource('products','ProductsController');
  Route::get('products/changeStatus/{id}','ProductsController@changeStatus');
  Route::get('products/getProduct/{id}','ProductsController@getProduct');
  Route::post('product/uploadImages/{inventory?}','ProductsController@uploadImages');
  Route::get('getAllProducts','ProductsController@getAllProducts');
  Route::post('products/product_change_request','ProductsController@product_change_request')->name('product_change_request');

});

?>
