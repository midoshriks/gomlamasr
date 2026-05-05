<?php

//use App\Http\Controllers\Admin\AdminsController;
use Illuminate\Support\Facades\Route;

Route::resource('admins', AdminsController::class);

?>
