<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
// 'middleware'=>'api_token'

Route::group(['namespace'=>'Api'],function(){

    //login
    Route::post('login','LoginController@login');

    //categories
    Route::group(['prefix'=>'categories'],function(){
        Route::get('/','CategoriesController@index');
        Route::get('/{id}','CategoriesController@show');
    });

    //products
    Route::group(['prefix'=>'products'],function(){
        Route::get('/','ProductsController@index');
        Route::get('/{id}','ProductsController@show');
        Route::get('category_products/{id}','ProductsController@category_products');
        Route::get('subcategory_products/{id}','ProductsController@subcategory_products');
    });

    //brands
    Route::group(['prefix'=>'brands'],function(){
        Route::get('/','BrandsController@index');
        Route::get('/{id}','BrandsController@show');
        Route::get('/{id}/products','BrandsController@products');
    });



});
