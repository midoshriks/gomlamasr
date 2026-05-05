<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'namespace' => 'Admin', 'middleware' => ['Admin', 'setLocale']], function () {

    Route::get('backups', 'BackupController@index')->name('admin.backups');
    Route::get('backups/download/{file}', 'BackupController@download')
        ->name('admin.backups.download');


    include('admin/dashboard.php');

    include('admin/categories.php');

    include('admin/products.php');

    include('admin/inventories.php');

    include('admin/adjust_balances.php');

    include('admin/customers.php');

    include('admin/orders.php');

    include('admin/settings.php');

    include('admin/users.php');

    include('admin/merchants.php');

    include('admin/shipping.php');

    include('admin/states.php');

    include('admin/brands.php');

    include('admin/payments.php');

    include('admin/mails.php');

    include('admin/translations.php');

    include('admin/pages.php');

    include('admin/messages.php');

    include('admin/support.php');

    include('admin/order_returns.php');

    include('admin/documents.php');

    include('admin/roles.php');

    include('admin/admins.php');

    include('admin/product_change_request.php');

    Route::get('secretLogin/{merchant}', 'MerchantsController@secretLogin')->name('merchant.secretLogin');
    Route::get('userScretLogin/{user}', 'UsersController@secretLogin')->name('user.secretLogin');
});

include('admin/login.php');
