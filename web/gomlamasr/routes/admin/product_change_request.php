<?php
use Illuminate\Support\Facades\Route;


//shipping
Route::group([],function(){
    Route::resource('product_change_request','ProductChangeRequestController');
});


?>
