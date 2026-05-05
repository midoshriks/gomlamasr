<?php

namespace App\Http\Middleware;
use App\Models\User;

use Closure;

class api_token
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

        $user=User::where('api_token',$request->header('api_token'))->count();
       
        if(!$user)
        {
            return response()->json(['code'=>403,'message'=>'Unauthorized','data'=>[]]);
        }
        
        return $next($request);
    }
}
