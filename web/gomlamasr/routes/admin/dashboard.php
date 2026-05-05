<?php

//use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Route;

//dashboard
Route::controller(AdminController::class)->group(function () {
  Route::get('dashboard', 'index');
  Route::get('/', 'index');
  Route::get('changeLocale/{lang}', 'changeLocale');
  //  @20250425
  Route::post('search/statistics', 'statistics')->name('search.statistics');
  Route::get('statistics', 'statistics');
  //  @20250425
});
