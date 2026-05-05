<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\News;
use App\Models\Product;
use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;
// use Anhskohbo\NoCaptcha\NoCaptcha;

// use View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //        Passport::ignoreRoutes();
        Schema::defaultStringLength(191);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Paginator::useBootstrapFive();
        View::composer(['front.*', 'merchants.*'], function ($view) {
            if (session()->has('has_store')) {
                $store = User::find(session()->get('store_id'));
                $view->with('news', $store->news);
                // $view->with('banners', $store->banners);
                $view->with('banners', $store->visibleBanners()->get());
            }
        });

        

        // Validator::extend('captcha', function ($attribute, $value, $parameters, $validator) {
        //     $captcha = new NoCaptcha();
        //     return $captcha->verify($value); // This will check the captcha response
        // });
    }
}
