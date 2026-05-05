<?php

use Illuminate\Support\Facades\Route;
// Route::get('edit-db', function () {

//authentication with social
Route::get('login/{provider}', 'Auth\LoginController@redirectToProvider')->name('social_login');
Route::any('login/{provider}/redirect', 'Auth\LoginController@handleProviderCallback');

//front authentications
Route::group(['namespace' => 'Auth', 'middleware' => ['front', 'setLocale']], function () {
    Route::get('merchant-register', 'RegisterController@registerForm')->name('merchant-register');
    Route::post('merchant-register', 'RegisterController@registerSubmit');
});


Route::get('edit-db', function () {
    exit();
    $products = \App\Models\Product::all();
    // $products = \App\Models\Product::whereHas('images')->take(1)->get();
    foreach ($products as $key => $product) {
        $inventories = $product->inventories;
        foreach ($inventories as $inventory) {
            $inventory->type_inventory = $product->type;
            $inventory->save();
        }
    }

    dd('success');
});

Route::group(['namespace' => 'Front', 'middleware' => ['front', 'setLocale']], function () {
    Route::get('/order-receipt/{id}/{t}', 'IndexController@orderReceipt')->name('order-receipt');
    Route::get('/', 'IndexController@index');
    Route::get('/add_code_for_all_products', 'IndexController@add_code_for_all_products');

    Route::post('get_csrf_token', 'IndexController@get_csrf_token');
    Route::post('submit_data', 'IndexController@submit_data');



    Route::post('add_to_cart/{id}', 'IndexController@add_to_cart');
    Route::post('add_to_cart/inventory/{id}', 'IndexController@add_inventory_to_cart');
    Route::post('delete_cart_item/{id}', 'IndexController@delete_cart_item');
    Route::get('category/{slug}', 'IndexController@category')->name('category');
    // //subcategory
    Route::get('subcategory/{slug}', 'IndexController@subcategory')->name('subcategory');
    Route::get('storehouse/{storehouse?}/{id?}', 'IndexController@storehouse')->name('user-storehouse');
    //vertical or row view
    Route::get('setView/{view}', 'IndexController@setView');
    //brand
    Route::get('brand/{slug}', 'IndexController@brand')->name('brand');
    //product
    Route::get('product/{slug}', 'IndexController@product')->name('product');
    Route::get('inventory/{slug}', 'IndexController@inventory')->name('inventory');
    //add to cart
    Route::post('add_to_favourite/{id}', 'IndexController@add_to_favourite');
    //search
    Route::get('search_ajax', 'IndexController@search_ajax')->name('ajax.search');
    Route::get('search', 'IndexController@search')->name('search');
    //ajax
    Route::name('ajax.')->group(function () {
        Route::get('get_categories', 'AjaxController@get_categories')->name('get_categories');
        Route::get('get_subcategories/{id}', 'AjaxController@get_subcategories')->name('get_subcategories');
        Route::get('get_subcategory_products/{id}', 'AjaxController@get_subcategory_products')->name('get_subcategory_products');
        Route::get('get_product/{id}', 'AjaxController@get_product')->name('get_product');
        Route::get('product-details/{id}/{store_slug?}', 'AjaxController@productDetails')->name('productDetails');
        Route::get('get_favourite_products', 'AjaxController@get_favourite_products')->name('get_favourite_products');
        Route::get('get_user_cities/{id}', 'AjaxController@get_user_cities')->name('get_user_cities');
        Route::get('search_products/{term}', 'AjaxController@search_products')->name('search_products');
    });
    // });
    Route::get('404', 'IndexController@error_404');
    Route::get('success_message', 'IndexController@successMessage')->name('successMessage');
    //newsletter
    Route::post('newsletter', 'IndexController@newsletter')->name('newsletter');
    //page
    Route::get('page/{slug}', 'IndexController@page')->name('page');
    //lang
    Route::get('lang/{lang}', 'IndexController@change_locale')->name('lang');
    //contact
    Route::get('contact', 'IndexController@contact')->name('contact');
    Route::post('contact', 'IndexController@contact_submit')->name('contact_submit');
    //about
    Route::get('about', 'IndexController@about')->name('about');

    Route::group(['prefix' => 'auth', 'middleware' => 'RedirectIfAuthenticated'], function () {
        Route::post('email_exist', 'AuthController@email_exist');
        Route::post('phone_exist', 'AuthController@phone_exist');
        Route::get('login', 'AuthController@loginForm')->name('login');
        Route::get('register', 'AuthController@registerForm')->name('register');
        Route::post('login', 'AuthController@loginSubmit');
        Route::post('register', 'AuthController@register');
        Route::get('forgetpassword', 'AuthController@forgetPassword')->name('forgetPassword');
        Route::post('forgetpassword', 'AuthController@forgetPasswordSubmit')->name('forgetPasswordSubmit');
        Route::get('resetpassword/{token}', 'AuthController@resetPassword')->name('resetPassword');
        Route::post('resetpassword', 'AuthController@resetPasswordSubmit')->name('resetPasswordSubmit');
    });


    //checkout
    Route::group(['middleware' => ['auth']], function () {
        Route::get('checkout', 'CheckoutController@checkout')->name('checkout');
        Route::post('checkout', 'CheckoutController@checkout_submit')->name('checkout.submit');
        Route::post('checkout/delete_cart_item/{id}', 'IndexController@delete_cart_item');
    });

    //account
    Route::group(['prefix' => 'account', 'middleware' => ['auth', 'User']], function () {
        Route::get('/', 'AccountController@index')->name('account');
        Route::get('/my_account', 'AccountController@my_account')->name('my_account');
        Route::post('/update', 'AccountController@account_update')->name('account_update');
        Route::get('/store', 'AccountController@show_store')->name('show_store');
        Route::post('/delete-banner/{banner}', 'AccountController@deleteBanner')->name('delete-banner');
        Route::post('/store_update', 'AccountController@store_update')->name('store_update');
        Route::get('wishlist', 'AccountController@wishlist')->name('wishlist');
        Route::get('orders', 'AccountController@orders')->name('orders');
        Route::get('orders/{id}', 'AccountController@order_details')->name('order_details');
        Route::post('orders/support_submit/{id}', 'AccountController@support_submit')->name('orders.support.submit');
        //return product
        Route::get('return_products/{id}', 'CheckoutController@return_products')->name('orders.return_products');
        Route::post('return_products_submit/{id}', 'CheckoutController@return_products_submit')->name('orders.return_products_submit');
        Route::get('return_delete/{id}', 'CheckoutController@return_delete')->name('orders.return_delete');
        //edit order
        Route::get('edit_order/{id}', 'CheckoutController@edit_order')->name('edit_order');
        Route::post('update_order/{id}', 'CheckoutController@update_order')->name('update_order');
        //change order status
        Route::get('cancel_order/{id}', 'AccountController@cancel_order')->name('cancel_order');
        Route::get('hold_order/{id}', 'AccountController@hold_order')->name('hold_order');
        Route::get('resume_order/{id}', 'AccountController@resume_order')->name('resume_order');
        //payments
        Route::get('payments', 'AccountController@payments')->name('payments');
        Route::get('payments/details', 'AccountController@details')->name('account_payments.details');
        Route::get('payment_request', 'AccountController@payment_request')->name('payment_request');
        Route::post('payment_request', 'AccountController@payment_request_submit')->name('payment_request_submit');

        Route::get('change_password', 'AccountController@change_password')->name('change_password');
        Route::post('password_update', 'AccountController@password_update')->name('password_update');
        Route::get('support', 'AccountController@support')->name('support');
        Route::post('payment_method_submit', 'AccountController@payment_method')->name('payment_method');
        Route::get('notes', 'AccountController@notes')->name('notes');
        Route::get('notifications', 'AccountController@notifications')->name('notifications');
        Route::post('logout', 'AuthController@logout')->name('logout');
        //documents
        Route::get('documents', 'DocumentsController@index')->name('documents');
        Route::get('documents/show/{id}', 'DocumentsController@show')->name('document_show');
        Route::post('documents/update/{id}', 'DocumentsController@update')->name('document_update');
        //wishlist
        Route::get('wishlist', 'IndexController@wishlist')->name('wishlist');
        // MS GET ProductID
        // http://127.0.0.1:8000/account/ajax/products?q=1
        Route::get('/ajax/products', 'AccountController@ajaxProducts')->name('account.ajax.products');
    });

    Route::get('getCartHtml', 'IndexController@getCartHtml');

    // Route::get('cart','CartController@index')->name('cart');

    Route::get('get_cities/{state_id}', 'IndexController@get_cities');
    Route::get('get_areas/{city_id}', 'IndexController@get_areas');
    Route::get('get_customer/{phone}', 'IndexController@get_customer');

    Route::get('get_city_shipping/{id}', 'IndexController@getCityShipping');

    Route::get('products', 'ProductsController@index')->name('products')->middleware('auth');


    Route::group(['middleware' => ['Store']], function () {
        Route::get('{store_slug}',                        'IndexController@products')->name('store.main');
        // MS GET Banners Store
        Route::get('{store_slug}/banner/{banner}', 'IndexController@bannerRedirect')->name('store_banner_redirect');
        Route::get('{store_slug}/storehouse/{storehouse?}/{id?}', 'IndexController@storehouse')->name('storehouse');
        Route::get('{store_slug}/storehouse/{storehouse?}', 'IndexController@storehouse');
        Route::get('{store_slug}/category/{slug}/{storehouse?}', 'IndexController@category')->name('store_category'); //this
        Route::get('{store_slug}/subcategory/{slug}/{storehouse?}', 'IndexController@subcategory')->name('store_subcategory');
        Route::get('{store_slug}/product/{slug?}',         'IndexController@product')->name('store_product');
        Route::get('{store_slug}/inventory/{slug?}',         'IndexController@inventory')->name('store_inventory');
        Route::post('{store_slug}/delete_cart_item/{id}', 'IndexController@delete_cart_item')->name('store_delete_cart_item');
        Route::get('{store_slug}/cart',                   'CheckoutController@index')->name('store_cart');
        Route::get('{store_slug}/checkout',               'CheckoutController@store_checkout')->name('store_checkout');
        Route::post('{store_slug}/checkout',              'CheckoutController@checkout_submit')->name('store_checkout.submit');
        Route::get('{store_slug}/search',                 'IndexController@search')->name('store_search');
    });
});
