<?php

use Illuminate\Support\Facades\Route;

//users
Route::group([], function () {
  Route::resource('users', 'UsersController');
  Route::get('users/changeStatus/{id}', 'UsersController@changeStatus');
  // @20250529
  Route::get('users/canEdit/{id}', 'UsersController@canEdit');
  // @20250529
  Route::get('getAllUsers', 'UsersController@getAllUsers');
  Route::get('getUser/{id}', 'UsersController@getUser');
});


Route::get('/last-users', 'UsersController@last_index')->name('lastUsers');
Route::get('/usersQ', 'UsersController@index')->name('usersQ');
Route::post('/userQ-list', 'UsersController@list')->name('userQList');
Route::get('/userQ/{id}', 'UsersController@view')->name('userQView');
Route::post('/userQ/changeStatus', 'UsersController@changeStatus')->name('changeUserQStatus');
// @20250529
Route::post('/userQ/canEdit', 'UsersController@canEdit')->name('canUserQEdit');
// @20250529
Route::get('/userQ/destroy/{id?}', 'UsersController@destroy')->name('userQDestroy');
