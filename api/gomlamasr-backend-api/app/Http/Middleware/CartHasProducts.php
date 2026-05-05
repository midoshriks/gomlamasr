<?php

namespace App\Http\Middleware;

use Closure;

class CartHasProducts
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
        if(session()->has('cart')&&count(session('cart')))
        {
            return $next($request);
        }
        else{
            session()->flash('failed',trans('Cart empty'));
            return redirect('/');
        }
    }
}
