<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Setting;
class client_auth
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
        $api_secret=get_setting('api_secret');

        if($api_secret!=$request->header('api_secret')||empty($request->header('api_secret')))
        {
          return response()->json(['code'=>403,'message'=>'unauthorized','data'=>'']);
        }
        else{
            return $next($request);
        }
    }
}
