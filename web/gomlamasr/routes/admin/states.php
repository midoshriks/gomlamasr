<?php

use Illuminate\Support\Facades\Route;

//states
Route::group(['prefix'=>'states'],function(){
    Route::resource('/','StatesController');
    Route::resource('cities','CitiesController');
    Route::resource('areas','AreaController');
    // Route::get('getCity/{id}','CitiesController@getCity');
    Route::get('state_change_status/{id}','StatesController@change_status');
    Route::get('city_change_status/{id}','CitiesController@change_status');
  });

?>
