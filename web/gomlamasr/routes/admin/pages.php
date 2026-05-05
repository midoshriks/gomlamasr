<?php
use Illuminate\Support\Facades\Route;

Route::group([],function(){
    Route::resource('pages','PagesController');
    Route::post('pages/change_status/{id}','PagesController@change_status');
});


?>
