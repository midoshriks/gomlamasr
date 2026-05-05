<?php

use Illuminate\Support\Facades\Route;

//shipping
Route::group(['prefix'=>'shipping'],function(){
    Route::resource('states','StatesController');
    // Route::get('getCity/{id}','CitiesController@getCity');
    Route::get('state_change_status/{id}','StatesController@change_status');
    Route::get('city_change_status/{id}','CitiesController@change_status');
  });

?>
