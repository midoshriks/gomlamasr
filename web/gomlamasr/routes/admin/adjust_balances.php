<?php
use Illuminate\Support\Facades\Route;


//adjust_balances
Route::group([],function(){
    Route::resource('adjust_balances','AdjustBalanceController');
  });


?>
