<?php
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'merchant','namespace'=>'Merchant'],function(){

    //login to dashboard
    Route::group(['middleware'=>'MerchantAuthenticated'],function(){
        Route::get('login','MerchantController@loginForm')->name('merchant_login');
        Route::post('login','MerchantController@loginSubmit');
    });

    //register to dashboard
    // Route::group(['middleware'=>['front','setLocale' , 'MerchantAuthenticated']],function(){
    // });

    Route::post('email_exist','MerchantController@email_exist');
    Route::post('phone_exist','MerchantController@phone_exist');

    Route::post('logout','MerchantController@logout');

});


?>
