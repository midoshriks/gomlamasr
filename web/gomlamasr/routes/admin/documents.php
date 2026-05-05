<?php
use Illuminate\Support\Facades\Route;

//documents
Route::group([],function(){
    Route::resource('documents','DocumentsController');
});


?>
