<?php

use Illuminate\Support\Facades\Route;

//payments
Route::group([], function () {
    Route::get('payments/{id}/details', 'PaymentsController@details')->name('payment.details');
    Route::resource('payments', 'PaymentsController');
    Route::resource('payments_merchants', 'PaymentsMerchantController');
    Route::get('payments_merchants/{id}/details', 'PaymentsMerchantController@details')->name('payments_merchants.details');
});
