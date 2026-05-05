<?php
use Illuminate\Support\Facades\Route;

//settings
Route::group(['prefix'=>"settings"],function(){
    Route::get('/edit','SettingsController@edit');
    Route::post('/update','SettingsController@update');
    Route::get('/change_password','SettingsController@change_password')->name('change_password');
    Route::post('password_update','SettingsController@password_update')->name('password_update');
  });


?>
