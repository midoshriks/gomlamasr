<?php

use App\Http\Controllers\Front\IndexController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/order-receipt/{id}/{slug?}', [IndexController::class, 'orderReceipt']);

Route::get('/check-env', function () {
    $appEnv = env('APP_ENV', 'not set');
    $envFile = base_path('.env' . ($appEnv ? '.' . $appEnv : ''));
    return "Laravel is using: " . (file_exists($envFile) ? $envFile : '.env');
});
