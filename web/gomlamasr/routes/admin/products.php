<?php
use Illuminate\Support\Facades\Route;


//products
Route::group([],function(){
    Route::post('products/import','ProductsController@import');
    Route::resource('products','ProductsController');
    Route::get('products/changeStatus/{id}/{clmn}','ProductsController@changeStatus');
    Route::get('products/getProduct/{id}','ProductsController@getProduct');
    Route::post('product/uploadImages','ProductsController@uploadImages');
    Route::get('getAllProducts','ProductsController@getAllProducts');

    Route::get('/last-products'             ,'ProductsController@last_index')->name('lastProducts');
    Route::get('/productQ'                    ,'ProductsController@index')->name('productQ');
    Route::post('/productQ-list'               ,'ProductsController@list')->name('productQList');
    Route::get('/productQ/destroy/{id?}'       ,'ProductsController@destroy')->name('productQDestroy');
  });


?>
