<?php
use Illuminate\Support\Facades\Route;

Route::resource('order_returns','OrderReturnsController');
Route::get('order_returns/change_status/{id}','OrderReturnsController@change_status')->name('order_returns.change_status');

?>
