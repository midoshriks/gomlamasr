<?php

use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix'=>'admin','namespace'=>'Admin'],function(){

    //login to dashboard
    Route::group(['middleware'=>'AdminAuthenticated'],function(){
        // dd('ff');
        Route::get('login',[AdminController::class, 'loginForm']);
        Route::post('login',[AdminController::class, 'loginSubmit']);
    });

    Route::post('logout',[AdminController::class, 'logout']);


});


?>
