<?php

use Illuminate\Support\Facades\Route;

//settings
Route::group(['prefix' => "settings"], function () {
  Route::get('/edit', 'SettingsController@edit');
  Route::post('/update', 'SettingsController@update');
  Route::post('/banner/delete/{banner}', 'SettingsController@deleteBanner')
    ->name('admin.settings.delete-banner');
  // http://127.0.0.1:8000/admin/settings/ajax/products 
  Route::get('/ajax/products', 'SettingsController@ajaxProducts')
    ->name('admin.settings.ajax.products');
  Route::get('/ajax/stores', 'SettingsController@ajaxStores')
    ->name('admin.settings.ajax.stores');
});
