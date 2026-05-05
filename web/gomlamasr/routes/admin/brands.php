<?php

//use App\Http\Controllers\Admin\BrandsController;
use Illuminate\Support\Facades\Route;

//brands
Route::group([],function(){
    Route::resource('brands', BrandsController::class);
    Route::get('brands/changeStatus/{id}',[BrandsController::class, 'changeStatus']);
    Route::get('brands/getBrand/{id}',[BrandsController::class, 'getBrand']);
});


?>
