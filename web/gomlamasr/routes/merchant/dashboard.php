<?php

use Illuminate\Support\Facades\Route;

//dashboard
Route::group([], function () {
  Route::get('dashboard', 'MerchantController@index')->name('merchant.dashboard');
  Route::get('/', 'MerchantController@index');
  Route::get('changeLocale/{lang}', 'MerchantController@changeLocale');

  // Route::get('edit-account','AccountController@index')->name('edit-account');

  //  @20250422
  Route::post('search/merchant_statistics', 'MerchantController@merchant_statistics')->name('search.merchant_statistics');
  Route::get('statistics', 'MerchantController@statistics');
  //  @20250422
});
