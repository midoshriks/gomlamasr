<?php
use Illuminate\Support\Facades\Route;


//shipping
Route::group([],function(){
    Route::resource('support','SupportController');
});


?>
