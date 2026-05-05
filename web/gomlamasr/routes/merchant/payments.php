<?php
use Illuminate\Support\Facades\Route;

//payments
Route::group([],function(){
    Route::get('payments/details','PaymentsController@details')->name('payment.details');
    Route::resource('payments','PaymentsController');

    Route::get('payment_request','PaymentsController@payment_request')->name('payment_request');
    Route::post('payment_request','PaymentsController@payment_request_submit')->name('payment_request_submit');

});



?>
