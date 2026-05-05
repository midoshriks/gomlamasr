<?php

use App\Models\OrderProduct;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('test2', function () {
  $orders_product = OrderProduct::with('product')->get();
  foreach ($orders_product as $key => $order) {
    // if(empty($order->product_price) && $order->product->net_price() < $order->price){
    $order->product_price = ($order->product->net_price() < $order->price) ? $order->product->net_price() : $order->price;
    $order->save();
    // }
  }
});

include('admin.php');
include('merchant.php');
include('front.php');

Route::post('/secretLogout', function () {
  $secret_url = session()->get('secretUrl');
  session()->forget('secretUrl');

  Auth::guard('web')->logout();
  Auth::guard('merchant')->logout();

  return redirect()->to($secret_url)->with('success', trans('messages.secret_logged_out'));
})->name('secretLogout');

Route::get('clear', function () {
  Artisan::call('cache:clear');
  Artisan::call('config:clear');
  Artisan::call('route:clear');
  Artisan::call('config:clear');
  Artisan::call('view:clear');
});


Route::get('login-me', function () {
  Auth::loginUsingId(1);
  return redirect()->to('/');
});
