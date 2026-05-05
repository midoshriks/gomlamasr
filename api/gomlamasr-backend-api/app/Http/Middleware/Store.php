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
        // dd($request->phone);
        // Handle by middleware [Store] slug with Mido
        $store = User::active()
        ->where('id', $request->store_id)
        ->orwhere('store_name_en', $request->store_slug)
        ->orwhere('phone', $request->phone)
        ->first();
        // $store = User::active()->where('store_name_en', $request->store_slug)->first();
        // dd($store);
        // dd($request->store_slug);

        if ($store) {
            if (!$store->store_active) {
                $msg = __('This store is temporarily down');
                return response("<h3 style='margin-top:20%;text-align:center;display:block;color: red;font-weight:bold;'> {$msg} </h3>");
            }
            // dd($store->store_active);
            session()->put('has_store', true);
            // Handle by middleware [Store] slug with Mido
            session()->put('store_slug', $request->store_slug);
            session()->put('phone', $request->phone);
            session()->put('store_id', $request->store_id);
        } else {
            abort(404);
        }


        return $next($request);
    }
}
