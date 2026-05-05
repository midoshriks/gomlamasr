<?php

use Illuminate\Support\Facades\Route;

//users
Route::group([],function(){
    Route::resource('users','UsersController');
    Route::get('users/changeStatus/{id}','UsersController@changeStatus');
    Route::get('getAllUsers','UsersController@getAllUsers');
    Route::get('getUser/{id}','UsersController@getUser');
  });


?>
