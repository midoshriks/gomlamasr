<?php
use Illuminate\Support\Facades\Route;

Route::group([],function(){

Route::post('mails/sendMail','MailsController@sendMail');

});

?>
