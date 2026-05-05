<?php

namespace App\Http\Middleware;

use Closure;

use App\Models\Order;
use App\Models\Product;
use App\Models\Message;
use App\Models\Support;
use App\Models\Document;
use App\Models\Inventory;
use App\Models\OrderReturn;
use App\Models\PaymentRequest;
use App\Models\ProductChangeRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class Admin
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
        if(!Auth::guard('admin')->check())
        {
            return redirect('admin/login');
        }

        $message_notifications=Message::where('read',false)->orderBy('id','desc')->get();
        $pending_order_notifications=Order::where('status',1)->orderBy('id','desc')->get();
        $support_notifications=Support::where('solution',null)->orderBy('id','desc')->get();
        $product_change_request_notifications=ProductChangeRequest::where('seen',0)->orderBy('id','desc')->get();
        $payment_request_notifications=PaymentRequest::with('user')->where('paid',false)->orderBy('id','desc')->get();
        $order_return_notifications=OrderReturn::where('status',false)->orderBy('id','desc')->get();
        $running_out_products = Inventory::where('stock', '<=', 5)->get();
        $document_notifications=Document::where('read',false)->where('comment','!=',null)->get();
        $info=setting('info');

        View::share([
            'message_notifications'=>$message_notifications,
            'pending_order_notifications'=>$pending_order_notifications,
            'support_notifications'=>$support_notifications,
            'product_change_request_notifications'=>$product_change_request_notifications,
            'payment_request_notifications'=>$payment_request_notifications,
            'order_return_notifications'=>$order_return_notifications,
            'running_out_products'=>$running_out_products,
            'document_notifications'=>$document_notifications,
            'info'=>$info
        ]);

        return $next($request);
    }
}
