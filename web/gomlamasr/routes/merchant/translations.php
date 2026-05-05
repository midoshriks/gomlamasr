<?php
use Illuminate\Support\Facades\Route;

Route::group([],function(){
    Route::resource('translations','TranslationsController');
});

?>
