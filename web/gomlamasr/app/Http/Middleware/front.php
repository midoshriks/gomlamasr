<?php

namespace App\Http\Middleware;
use App\Models\Category;
use App\Models\Product;
use App\Models\Page;
use App\Models\Setting;
use Closure;
use View;

class front
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (empty($request->store_slug)) {
            session()->forget('has_store');
        }
        $categories=Category::active()->where('parent_id',0)->with(['subcategories','category_products'])->get();

        $pages=Page::active()->get();

        $info=Setting::where('key','info')->first();

        $info=json_decode($info->value);

        $locale=app()->getLocale();

        $website_name='website_name_'.$locale;
        $address='address_'.$locale;
        $copyright='copyright_'.$locale;

        View::share([
            'categories'=>$categories,
            'pages'=>$pages,
            'facebook'=>$info->facebook,
            'twitter'=>$info->twitter,
            'instagram'=>$info->instagram,
            'telegram'=>$info->telegram,
            'youtube'=>$info->youtube,
            'whatsapp'=>$info->whatsapp,
            'website_name'=>$info->$website_name,
            'address'=>$info->$address,
            'phone'=>$info->phone,
            'email'=>$info->email,
            'copyright'=>$info->$copyright
        ]);

        if(!session()->has('favourite'))
        {
            session()->put('favourite',[]);
        }

        if(!session()->has('cart'))
        {
            session()->put('cart',[]);
        }

        return $next($request);
    }
}
