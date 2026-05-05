<?php

// use App\Models\City;
use App\Models\State;
// use App\Models\Category;
// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Api\StoreController;
// use App\Http\Controllers\Api\ProductsController;
// use App\Http\Controllers\Api\CategoriesController;
use App\Http\Controllers\Api\CustomerAuthController; // ✅ أضف الـ import ده

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });



Route::group(['prefix' => 'gomlamasr'], function () {
    Route::get('/', function () {
        return response()->json([
            'message' => 'Welcome to this API',
            'status' => 'success'
        ]);
    });
});

Route::get('/cities', function () {
    // $cities = City::with('state')->active()->get();
    // test push
    $cities = State::with('cities')->active()->get();
    return response()->json([
        'status' => 'success',
        'data' => $cities
    ]);
});

Route::get('stors/fatch', [StoreController::class, 'fatch']);

include('api/customers.php');

// ✅ Customer Auth Routes
Route::prefix('customer')->group(function () {

    // ========================================================================
    // ✅ PUBLIC - بدون auth (المستخدم مش مسجل دخول)
    // ========================================================================
    Route::post('register',        [CustomerAuthController::class, 'register']);
    Route::post('login',           [CustomerAuthController::class, 'login']);

    // ✅ Forgot Password - public عشان المستخدم نسي الباسورد أصلاً
    Route::post('forgot-password',       [CustomerAuthController::class, 'forgotPassword']);
    Route::post('forgot-password-email', [CustomerAuthController::class, 'forgotPasswordByEmail']);
    Route::post('reset-password',        [CustomerAuthController::class, 'resetPassword']);

    // ========================================================================
    // ✅ PROTECTED - محتاج token
    // ========================================================================
    Route::middleware('auth:customer')->group(function () {
        Route::post('logout',         [CustomerAuthController::class, 'logout']);
        Route::get('profile',         [CustomerAuthController::class, 'profile']);
        Route::post('update-profile', [CustomerAuthController::class, 'updateProfile']);
        Route::post('change-shop',    [CustomerAuthController::class, 'changeShop']);
    });
});

Route::prefix('store')->middleware('Store')->group(function () {

    //store
    include('api/store.php');

    //categories
    include('api/categories.php');

    //products
    include('api/products.php');

    //orders
    include('api/orders.php');
});


// <?php

// // use App\Models\City;
// use App\Models\State;
// // use App\Models\Category;
// // use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Route;
// // use Illuminate\Support\Facades\Artisan;
// use App\Http\Controllers\Api\StoreController;
// // use App\Http\Controllers\Api\ProductsController;
// // use App\Http\Controllers\Api\CategoriesController;
// use App\Http\Controllers\Api\CustomerAuthController; // ✅ أضف الـ import ده

// /*
// |--------------------------------------------------------------------------
// | API Routes
// |--------------------------------------------------------------------------
// |
// | Here is where you can register API routes for your application. These
// | routes are loaded by the RouteServiceProvider and all of them will
// | be assigned to the "api" middleware group. Make something great!
// |
// */

// // Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
// //     return $request->user();
// // });



// Route::group(['prefix' => 'gomlamasr'], function () {
//     Route::get('/', function () {
//         return response()->json([
//             'message' => 'Welcome to this API',
//             'status' => 'success'
//         ]);
//     });
// });

// Route::get('/cities', function () {
//     // $cities = City::with('state')->active()->get();
//     // test push
//     $cities = State::with('cities')->active()->get();
//     return response()->json([
//         'status' => 'success',
//         'data' => $cities
//     ]);
// });

// Route::get('stors/fatch', [StoreController::class, 'fatch']);

// include('api/customers.php');
// // ✅ Customer Auth Routes
// Route::prefix('customer')->group(function () {
//     // Public - بدون auth
//     Route::post('register', [CustomerAuthController::class, 'register']);
//     Route::post('login',    [CustomerAuthController::class, 'login']);

//     // Protected - محتاج token
//     Route::middleware('auth:customer')->group(function () {
//         Route::post('logout',  [CustomerAuthController::class, 'logout']);
//         Route::get('profile',  [CustomerAuthController::class, 'profile']);
//         Route::post('update-profile', [CustomerAuthController::class, 'updateProfile']); // ✅ جديد
//         Route::post('change-shop',    [CustomerAuthController::class, 'changeShop']);    // ✅ جديد
//     });
// });

// Route::prefix('store')->middleware('Store')->group(function () {

//     //store
//     include('api/store.php');

//     //categories
//     include('api/categories.php');

//     //products
//     include('api/products.php');

//     //orders
//     include('api/orders.php');
// });
