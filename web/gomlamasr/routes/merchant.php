<?php
use Illuminate\Support\Facades\Route;


Route::group(['prefix'=>'merchant','as'=>'merchant.','namespace'=>'Merchant','middleware'=>['Merchant','setLocale']],function(){

    include('merchant/dashboard.php');

    include('merchant/categories.php');

    include('merchant/products.php');

    include('merchant/orders.php');

    include('merchant/settings.php');

    // include('merchant/users.php');

    // include('merchant/shipping.php');

    // include('merchant/brands.php');

    include('merchant/payments.php');

    // include('merchant/mails.php');

    // include('merchant/translations.php');

    // include('merchant/pages.php');

    // include('merchant/messages.php');

    // include('merchant/support.php');

    // include('merchant/order_returns.php');

    // include('merchant/documents.php');

    // include('merchant/roles.php');

    include('merchant/merchants.php');


});

include('merchant/login.php');























?>
