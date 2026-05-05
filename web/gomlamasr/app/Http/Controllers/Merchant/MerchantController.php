<?php

namespace App\Http\Controllers\Merchant;

use App\Models\Order;
use App\Models\Merchant;
use App\Models\OrderProduct;
use Illuminate\Http\Request;
use App\Models\PaymentRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Http\Requests\Front\LoginUserRequest;


class MerchantController extends Controller
{

    public function index()
    {
        $total_orders = DB::table('orders')
            ->rightJoin('order_products', 'orders.id', '=', 'order_products.order_id')
            ->join('inventories', function ($join) {
                $join->on('order_products.product_id', '=', 'inventories.id')
                    ->where('inventories.merchant_id', '=', auth()->guard('merchant')->user()->id);
            })->count(DB::raw('DISTINCT orders.id'));

        $confirmed_orders = DB::table('orders')
            ->rightJoin('order_products', 'orders.id', '=', 'order_products.order_id')
            ->join('inventories', function ($join) {
                $join->on('order_products.product_id', '=', 'inventories.id')
                    ->where('inventories.merchant_id', '=', auth()->guard('merchant')->user()->id);
            })->whereIn('status', [5])->count(DB::raw('DISTINCT orders.id'));

        $pending_orders = DB::table('orders')
            ->rightJoin('order_products', 'orders.id', '=', 'order_products.order_id')
            ->join('inventories', function ($join) {
                $join->on('order_products.product_id', '=', 'inventories.id')
                    ->where('inventories.merchant_id', '=', auth()->guard('merchant')->user()->id);
            })->whereIn('status', [1, 8, 10, 11])->count(DB::raw('DISTINCT orders.id'));
        $hold_orders  = DB::table('orders')
            ->rightJoin('order_products', 'orders.id', '=', 'order_products.order_id')
            ->join('inventories', function ($join) {
                $join->on('order_products.product_id', '=', 'inventories.id')
                    ->where('inventories.merchant_id', '=', auth()->guard('merchant')->user()->id);
            })->whereIn('status', [4])->count(DB::raw('DISTINCT orders.id'));
        $delivered_orders  = DB::table('orders')
            ->rightJoin('order_products', 'orders.id', '=', 'order_products.order_id')
            ->join('inventories', function ($join) {
                $join->on('order_products.product_id', '=', 'inventories.id')
                    ->where('inventories.merchant_id', '=', auth()->guard('merchant')->user()->id);
            })->whereIn('status', [3])->count(DB::raw('DISTINCT orders.id'));
        $the_price_being_received_orders  = DB::table('orders')
            ->rightJoin('order_products', 'orders.id', '=', 'order_products.order_id')
            ->join('inventories', function ($join) {
                $join->on('order_products.product_id', '=', 'inventories.id')
                    ->where('inventories.merchant_id', '=', auth()->guard('merchant')->user()->id);
            })->whereIn('status', [7])->count(DB::raw('DISTINCT orders.id'));
        $canceled_orders  = DB::table('orders')
            ->rightJoin('order_products', 'orders.id', '=', 'order_products.order_id')
            ->join('inventories', function ($join) {
                $join->on('order_products.product_id', '=', 'inventories.id')
                    ->where('inventories.merchant_id', '=', auth()->guard('merchant')->user()->id);
            })->whereIn('status', [2, 9, 12])->count(DB::raw('DISTINCT orders.id'));
        // dd($confirmed_orders);

        // ->get()
        // ->pluck('id')->unique();

        // $pending_orders=Order::where('status',1)->count();
        // $canceled_orders=Order::where('status',2)->count();
        // $delivered_orders=Order::where('status',3)->count();
        // $hold_orders=Order::where('status',4)->count();
        // $confirmed_orders=Order::where('status',5)->count();
        // $sending_orders=Order::where('status',6)->count();
        // $the_price_being_received_orders=Order::where('status',7)->count();

        // //statistics
        // $total_orders=Order::count();
        $total_sales = 0;

        // //profit
        // $pending_commissions=Order::whereIn('status',[1,4,5,6])->get();
        // $confirmed_commissions=Order::where('status',3)->get();
        // $paid_commissions=PaymentRequest::where('paid',true)->get();

        // $pending_profit=0;
        // foreach($pending_commissions as $item)
        // {
        //     $pending_profit+=$item['commission'];
        // }

        calculate_merchant_balance([auth()->guard('merchant')->user()->id]);
        $merchant  = Merchant::find(auth()->guard('merchant')->user()->id);
        $confirmed_profit =  $merchant->confirmed_balance;
        $paid_profit =  $merchant->paid_balance;
        $pending_profit =  $merchant->hold_balance;
        $total_commissions =  $merchant->total_balance;



        // foreach($paid_commissions as $item)
        // {
        //     $paid_profit+=$item['amount'];
        // }

        // $remaining_profit=$confirmed_profit-$paid_profit;

        return view('merchant.pages.index', compact(
            'pending_orders',
            'canceled_orders',
            'delivered_orders',
            'hold_orders',
            'confirmed_orders',
            'the_price_being_received_orders',
            'total_orders',
            'total_commissions',
            'total_sales',
            'pending_profit',
            'confirmed_profit',
            'paid_profit'
        ));
    }

    public function loginForm()
    {
        return view('merchant.pages.login');
    }

    public function loginSubmit(LoginUserRequest $request)
    {


        // $user=Auth::attempt(['email'=>$request->email,'password'=>$request->password]);

        // if($user)
        // {
        //    $get_user=User::where('email',$request->email)->first();
        //    Auth::login($get_user,$request->remember);
        //    session()->flash('success',__('login success'));
        //    return redirect('/account/notes');
        // }
        // else{
        //     session()->flash('failed',__('Wrong email or password'));
        //     return redirect()->back();
        // }


        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');
        $merchant = Auth::guard('merchant')->attempt($credentials);

        // $merchant=Merchant::where('email',$request->email)->first();
        // dd($merchant  ,$credentials);

        if (Auth::guard('merchant')->attempt($credentials)) {
            // if(Hash::check($request->password,$merchant->password))
            // {
            $merchant = Merchant::where('email', $request->email)->first();
            Auth::guard('merchant')->login($merchant);
            Session::flash('success', trans('login success'));
            return redirect('merchant/dashboard');
            // }
            // else{
            // Session::flash('failed',trans('login failed'));
            // return redirect('merchant/login');
            // }
        }

        Session::flash('failed', trans('login failed'));
        return redirect('merchant/login');
    }

    public function logout()
    {
        Auth::guard('merchant')->logout();
        return redirect('merchant/login');
    }

    function changeLocale($lang)
    {
        session()->put('locale', $lang);
        return redirect()->back();
    }

    public function email_exist(Request $request)
    {
        $count = Merchant::where('email', $request->email)->count();
        ($count) ? $exist = true : $exist = false;
        return response()->json($exist);
    }

    public function phone_exist(Request $request)
    {
        $count = Merchant::where('phone', $request->phone)->count();
        ($count) ? $exist = true : $exist = false;
        return response()->json($exist);
    }


    //         /**
    //  * Handle a registration request for the application.
    //  *
    //  * @param  \Illuminate\Http\Request  $request
    //  * @return \Illuminate\Http\Response
    //  */
    // public function merchantRregister(Request $request)
    // {
    //     $this->validator($request->all())->validate();

    //     dd($request->all());
    //     // event(new Registered($user = $this->create($request->all())));

    //     // $this->guard()->login($user);

    //     // return $this->registered($request, $user)
    //     //                 ?: redirect($this->redirectPath());
    // }


    // @20250422
    function merchant_statistics(Request $request)
    {
        $request->validate([
            'from' => 'required',
            'to' => 'required'
        ]);

        $from = $request->from;
        $to = $request->to;


        $orders = Order::query()
            ->when($from && $to, function ($query) use ($from, $to) {
                $query->whereBetween('created_at', [
                    Carbon::parse($from)->startOfDay(),
                    Carbon::parse($to)->endOfDay()
                ]);
            })
            ->orderBy('created_at', 'desc')
            ->whereHas('order_products', function ($query) {
                $query->whereHas('product', function ($query) {
                    $query->where('merchant_id', auth()->guard('merchant')->user()->id);
                });
            })
            ->get();

        // dd($orders);


        // pending_orders
        $pending_orders = 0;
        $pending_orders = Order::query()
            ->when($from && $to, function ($query) use ($from, $to) {
                $query->whereBetween('created_at', [
                    Carbon::parse($from)->startOfDay(),
                    Carbon::parse($to)->endOfDay()
                ]);
            })
            ->orderBy('created_at', 'desc')
            ->whereHas('order_products', function ($query) {
                $query->whereHas('product', function ($query) {
                    $query->where('merchant_id', auth()->guard('merchant')->user()->id);
                });
            })
            ->where('status', 1)
            ->count();
        // dd($pending_orders);


        // canceled_orders
        $canceled_orders = 0;
        $canceled_orders = Order::query()
            ->when($from && $to, function ($query) use ($from, $to) {
                $query->whereBetween('created_at', [
                    Carbon::parse($from)->startOfDay(),
                    Carbon::parse($to)->endOfDay()
                ]);
            })
            ->orderBy('created_at', 'desc')
            ->whereHas('order_products', function ($query) {
                $query->whereHas('product', function ($query) {
                    $query->where('merchant_id', auth()->guard('merchant')->user()->id);
                });
            })
            ->where('status', 2)
            ->count();
        // dd($canceled_orders);


        // delivered_orders
        $delivered_orders = 0;
        $delivered_orders = Order::query()
            ->when($from && $to, function ($query) use ($from, $to) {
                $query->whereBetween('created_at', [
                    Carbon::parse($from)->startOfDay(),
                    Carbon::parse($to)->endOfDay()
                ]);
            })
            ->orderBy('created_at', 'desc')
            ->whereHas('order_products', function ($query) {
                $query->whereHas('product', function ($query) {
                    $query->where('merchant_id', auth()->guard('merchant')->user()->id);
                });
            })
            ->where('status', 3)
            ->count();
        // dd($delivered_orders);

        // hold_orders
        $hold_orders = 0;
        $hold_orders = Order::query()
            ->when($from && $to, function ($query) use ($from, $to) {
                $query->whereBetween('created_at', [
                    Carbon::parse($from)->startOfDay(),
                    Carbon::parse($to)->endOfDay()
                ]);
            })
            ->whereHas('order_products', function ($query) {
                $query->whereHas('product', function ($query) {
                    $query->where('merchant_id', auth()->guard('merchant')->user()->id);
                });
            })
            ->orderBy('created_at', 'desc')
            ->where('status', 4)
            ->count();
        // dd($hold_orders);

        // confirmed_orders
        $confirmed_orders = 0;
        $confirmed_orders = Order::query()
            ->when($from && $to, function ($query) use ($from, $to) {
                $query->whereBetween('created_at', [
                    Carbon::parse($from)->startOfDay(),
                    Carbon::parse($to)->endOfDay()
                ]);
            })
            ->whereHas('order_products', function ($query) {
                $query->whereHas('product', function ($query) {
                    $query->where('merchant_id', auth()->guard('merchant')->user()->id);
                });
            })
            ->orderBy('created_at', 'desc')
            ->where('status', 5)
            ->count();
        // dd($confirmed_orders);

        // sending_orders
        $sending_orders = 0;
        $sending_orders = Order::query()
            ->when($from && $to, function ($query) use ($from, $to) {
                $query->whereBetween('created_at', [
                    Carbon::parse($from)->startOfDay(),
                    Carbon::parse($to)->endOfDay()
                ]);
            })
            ->whereHas('order_products', function ($query) {
                $query->whereHas('product', function ($query) {
                    $query->where('merchant_id', auth()->guard('merchant')->user()->id);
                });
            })
            ->orderBy('created_at', 'desc')
            ->where('status', 6)
            ->count();
        // dd($sending_orders);

        // the_price_being_received_orders
        $the_price_being_received_orders = 0;
        $the_price_being_received_orders = Order::query()
            ->when($from && $to, function ($query) use ($from, $to) {
                $query->whereBetween('created_at', [
                    Carbon::parse($from)->startOfDay(),
                    Carbon::parse($to)->endOfDay()
                ]);
            })
            ->orderBy('created_at', 'desc')
            ->whereHas('order_products', function ($query) {
                $query->whereHas('product', function ($query) {
                    $query->where('merchant_id', auth()->guard('merchant')->user()->id);
                });
            })
            ->where('status', 7)
            ->count();
        // dd($the_price_being_received_orders);



        //statistics
        $total_orders = $orders->count();
        $total_commissions = 0;
        $total_sales = 0;

        // $orderss = Order::whereIn('status', [3, 5, 6])->get();
        // dd($orderss);

        foreach ($orders as $order) {
            // dd($orders);
            // dd($order = Order::whereIn('status', [3, 5, 6])->get());
            if ($order->status == 3) {
                $total_commissions += $order['commission'];
                $total_sales += $order['total'];
            } elseif ($order->status == 5) {
                $total_commissions += $order['commission'];
                $total_sales += $order['total'];
            } elseif ($order->status == 6) {
                $total_commissions += $order['commission'];
                $total_sales += $order['total'];
            }
        }

        //profit
        // $pending_commissions = Order::whereIn('status', [1, 4, 5, 6])->get();
        $pending_commissions = Order::query()
            ->when($from && $to, function ($query) use ($from, $to) {
                $query->whereBetween('created_at', [
                    Carbon::parse($from)->startOfDay(),
                    Carbon::parse($to)->endOfDay()
                ]);
            })
            ->orderBy('created_at', 'desc')
            ->whereIn('status', [1, 4, 5, 6])
            ->get();

        // $confirmed_commissions = Order::where('status', 3)->get();
        $confirmed_commissions = Order::query()
            ->when($from && $to, function ($query) use ($from, $to) {
                $query->whereBetween('created_at', [
                    Carbon::parse($from)->startOfDay(),
                    Carbon::parse($to)->endOfDay()
                ]);
            })
            ->orderBy('created_at', 'desc')
            ->where('status', 3)
            ->get();
        $paid_commissions = PaymentRequest::where('paid', true)->when($from && $to, function ($query) use ($from, $to) {
            $query->whereBetween('created_at', [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay()
            ]);
        })->get();

        $pending_profit = 0;
        foreach ($pending_commissions as $item) {
            $pending_profit += $item['commission'];
        }
        // foreach ($orders as $order) {
        //     // dd($orders);
        //     if ($order->status == 1) {
        //         $pending_profit += $order['commission'];
        //     } elseif ($order->status == 4) {
        //         $pending_profit += $order['commission'];
        //     } elseif ($order->status == 5) {
        //         $pending_profit += $order['commission'];
        //     } elseif ($order->status == 6) {
        //         $pending_profit += $order['commission'];
        //     }
        // }

        // dd($pending_profit);


        $confirmed_profit = 0;
        foreach ($confirmed_commissions as $item) {
            $confirmed_profit += $item['commission'];
        }
        // foreach ($orders as $order) {
        //     // dd($orders);
        //     if ($order->status == 3) {
        //         $confirmed_profit += $order['commission'];
        //     }
        // }
        // dd($confirmed_profit);

        $paid_profit = 0;
        foreach ($paid_commissions as $item) {
            // $paid_profit += $item['amount'];
            // @20250616
            // dd($item, $item->user_id == null);
            if ($item->user_id == false || $item->user_id == null) {
                // dd('Paid commission without user_id', $item);
                $paid_profit += $item['amount'];
            }
        }

        $remaining_profit = $confirmed_profit - $paid_profit;
        // dd($remaining_profit);

        // @20250422
        //statistics commission & profit gomlamasr
        // $orders = Order::with(['city', 'state', 'user', 'order_products.product.merchant'])->where('id', '912')->firstOrFail();
        // $orders = Order::with(['city', 'state', 'user', 'order_products.product.merchant'])->get();

        $orders_products = OrderProduct::query()
            ->when($from && $to, function ($query) use ($from, $to) {
                $query->whereBetween('created_at', [
                    Carbon::parse($from)->startOfDay(),
                    Carbon::parse($to)->endOfDay()
                ]);
            })
            ->orderBy('created_at', 'desc')
            ->whereHas('product', function ($query) {
                $query->where('merchant_id', auth()->guard('merchant')->user()->id);
            })
            ->get();

        // $orders = Order::whereIn('status', [3])->get();

        // $orders_paid = Order::whereIn('status', [1, 2, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13])->get();
        $orders_paid = Order::query()
            ->when($from && $to, function ($query) use ($from, $to) {
                $query->whereBetween('created_at', [
                    Carbon::parse($from)->startOfDay(),
                    Carbon::parse($to)->endOfDay()
                ]);
            })
            ->whereHas('order_products', function ($query) {
                $query->whereHas('product', function ($query) {
                    $query->where('merchant_id', auth()->guard('merchant')->user()->id);
                });
            })
            ->whereIn('status', [1, 2, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13])
            ->orderBy('created_at', 'desc')
            ->get();

        $site_commission = 0;
        $paid_commission = 0;
        $return_quantity = 0;
        // dd($orders_products);


        // Foreach Confirmed Site Commission
        foreach ($orders_products as $order_product) {
            // dd($order_product->order_id);

            // 3 => Delivered ->status == 3
            if ($orders) {
                // dd($orders);
                foreach ($orders as $order) {
                    // dd($order->id,$order_product->order_id);
                    if ($order_product->order_id == $order->id) {
                        $site_commission += $order_product->site_commission;
                    }
                }
            }
        }
        // dd($site_commission);

        // Foreach Paid Site Commission
        foreach ($orders_products as $order_product) {
            // dd($order_product->order_id);
            if ($orders_paid) {
                // dd($orders_paid);
                foreach ($orders_paid as $order) {
                    // dd($order->id,$order_product->order_id);
                    if ($order_product->order_id == $order->id) {
                        $paid_commission += $order->site_commission;
                    }
                }
            }
        }
        // dd($paid_commission);

        $confirmed_site_commission = $site_commission - $paid_commission;
        // dd($confirmed_site_commission);


        // Foreach Return Quantity
        foreach ($orders_products as $order_product) {
            $return_quantity += $order_product->return_quantity;
        }

        // dd($return_quantity);

        // @20250422


        return view(
            'merchant.pages.statistics',
            compact(
                'from',
                'to',
                'pending_orders',
                'canceled_orders',
                'delivered_orders',
                'hold_orders',
                'confirmed_orders',
                'sending_orders',
                'the_price_being_received_orders',
                'total_orders',
                'total_commissions',
                'total_sales',
                'pending_profit',
                'confirmed_profit',
                'paid_profit',
                'remaining_profit',
                'confirmed_site_commission',
                'return_quantity'
            )
        );
    }
    // @20250422

}
