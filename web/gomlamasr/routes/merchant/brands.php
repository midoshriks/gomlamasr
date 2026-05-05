<?php
use Illuminate\Support\Facades\Route;

//brands
Route::group([],function(){
    Route::resource('brands','BrandsController');
    Route::get('brands/changeStatus/{id}','BrandsController@changeStatus');
    Route::get('brands/getBrand/{id}','BrandsController@getBrand');
});


?>
