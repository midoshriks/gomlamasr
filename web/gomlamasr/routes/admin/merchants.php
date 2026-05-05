<?php

use Illuminate\Support\Facades\Route;

//merchants
Route::group([],function(){
    Route::resource('merchants','MerchantsController');
    Route::get('merchants/changeStatus/{id}','MerchantsController@changeStatus');
    Route::get('getAllMerchants','MerchantsController@getAllMerchants');
    Route::get('getMerchant/{id}','MerchantsController@getMerchant');
  });

    Route::get('/last-merchant'             ,'MerchantsController@last_index')->name('lastMerchants');
    Route::get('/merchantQ'                    ,'MerchantsController@index')->name('merchantQ');
    Route::post('/merchantQ-list'               ,'MerchantsController@list')->name('merchantQList');
    Route::get('/merchantQ/{id}'                ,'MerchantsController@view')->name('merchantQView');
    Route::post('/merchantQ/changeStatus'       ,'MerchantsController@changeStatus')->name('changeMerchantQStatus');
    Route::get('/merchantQ/destroy/{id?}'       ,'MerchantsController@destroy')->name('merchantQDestroy');

?>
