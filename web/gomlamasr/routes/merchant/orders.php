<?php
use Illuminate\Support\Facades\Route;

//orders
Route::group([],function(){
    Route::resource('orders','OrdersController');
    Route::post('orders/changeStatus/{id}','OrdersController@changeStatus');
    Route::get('orders/getOrder/{id}','OrdersController@getOrder');
    Route::get('orders/receipt/{id}','OrdersController@receipt')->name('orders.receipt');
    Route::post('orders/delete_product/{id}','OrdersController@deleteProduct');
    Route::post('orders/update_product/{id}','OrdersController@updateProduct');
    Route::post('orders/create_product/{id}','OrdersController@createProduct');
    Route::get('orders/get_order_product/{id}','OrdersController@getOrderProduct');
  });


?>
