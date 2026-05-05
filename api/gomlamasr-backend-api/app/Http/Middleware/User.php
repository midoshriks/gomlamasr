<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use App\Models\Document;
use Illuminate\Support\Facades\DB;

class User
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

        if(auth()->check()&&!auth()->user()->check_expire()){
            Auth::logout();            
            session()->flash('failed',__('Sorry , Your account has been expired'));
            return redirect('auth/login');
        }
        
        if(auth()->check()&&!auth()->user()->active)
        {
            Auth::logout();
            
            session()->flash('failed',__('Sorry , Your account has been suspended'));

            return redirect('auth/login');
        }

        $document_notifications_count=Document::where('user_id',auth()->user()->id)->where('comment',null)->count();
        $product_notifications_count= DB::table('product_user_notification')->where('user_id',auth()->user()->id)->count();

        view()->share([
            'document_notifications_count'=>$document_notifications_count,
            'product_notifications_count'=>$product_notifications_count
        ]);

        return $next($request);
    }
}
