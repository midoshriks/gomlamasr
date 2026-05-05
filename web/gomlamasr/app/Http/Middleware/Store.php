<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use App\Models\Document;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use App\Models\User;

class Store
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $store = User::active()->where('store_name_en', $request->store_slug)->first();
        // dd($request->store_slug);

        if ($store) {
            if (!$store->store_active) {
                $msg = __('This store is temporarily down');
                return response("<h3 style='margin-top:20%;text-align:center;display:block;color: red;font-weight:bold;'> {$msg} </h3>");
            }
            // dd($store->store_active);
            session()->put('has_store', true);
            session()->put('store_slug', $request->store_slug);
            session()->put('store_id', $store->id);
        } else {
            abort(404);
        }

        View::share([
            'store_logo' => $store->store_logo,
            'store_background' => $store->store_background,
            'meta_title' => $store->meta_title,
            'meta_description' => $store->meta_description,
            'store_address' => $store->store_address,
            'store_phone' => $store->phone,
            'store_email' => $store->email,
            'store_outlet' => $store->store_outlet,
            'facebook_link' => $store->facebook_link,
            'telegram_link' => $store->telegram_link,
            'whatsapp_link' => $store->whatsapp_link,
            'store_name_en' => $store->store_name_en,        
            'store_id' => $store->id,        
            'cart' => count(session()->get('cart'))
        ]);

        return $next($request);
    }
}
