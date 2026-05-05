<?php

use App\Http\Controllers\Admin\CustomerController;
use Illuminate\Support\Facades\Route;

//customers
Route::group([], function () {
    Route::get('customers/list', [CustomerController::class, 'list'])->name('customers.list');
    Route::get('customers/changeStatus/{id}', 'CustomerController@changeStatus')->name('customers.changeStatus');
    Route::resource('customers', 'CustomerController');
});
