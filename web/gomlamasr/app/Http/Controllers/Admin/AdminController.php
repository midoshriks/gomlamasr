<?php

namespace App\Http\Controllers\Admin;

use Auth;
use Hash;
use App\Models\Admin;
use App\Models\Order;
use App\Models\Payment;
use App\Models\OrderProduct;
use Illuminate\Http\Request;
use App\Models\PaymentRequest;
use Illuminate\Support\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    public function index()
    {
        $pending_orders = Order::where('status', 1)->count();
        $canceled_orders = Order::where('status', 2)->count();
        $delivered_orders = Order::where('status', 3)->count();
        $hold_orders = Order::where('status', 4)->count();
        $confirmed_orders = Order::where('status', 5)->count();
        $sending_orders = Order::where('status', 6)->count();
        $the_price_being_received_orders = Order::where('status', 7)->count();

        //statistics
        $total_orders = Order::count();
        $total_commissions = 0;
        // @20250505
        $overweight_price = 0;
        $shipping = 0;
        $total_sales = 0;

        $orders = Order::whereIn('status', [3, 5, 6])->get();

        foreach ($orders as $order) {
            $total_commissions += $order['commission'];
            $overweight_price += $order['overweight_price'];
            $shipping += $order['shipping'];
            $total_sales += $order['subtotal'];
            // $total_sales += $order['total'];
        }

        //profit 
        $pending_commissions = Order::whereIn('status', [1, 4, 5, 6])->get();
        $confirmed_commissions = Order::where('status', 3)->get();
        $paid_commissions = PaymentRequest::where('paid', true)->get();

        //profit
        $pending_profit = 0;
        foreach ($pending_commissions as $item) {
            $pending_profit += $item['commission'];
        }

        $confirmed_profit = 0;
        foreach ($confirmed_commissions as $item) {
            $confirmed_profit += $item['commission'];
        }

        $paid_profit = 0;
        foreach ($paid_commissions as $item) {
            // @20250616
            // dd($item,$item->merchant_id == null);
            if ($item->merchant_id == null || $item->merchant_id == false) {
                // dd('Paid commission without user_id', $item);
                $paid_profit += $item['amount'];
            }
            // dd($paid_profit);
        }

        $remaining_profit = $confirmed_profit - $paid_profit;
        // dd($remaining_profit);

        // sales merchant
        // --------------- @20250616 ----------------------
        $pending_sales = 0;
        foreach ($pending_commissions as $item) {
            $pending_sales += $item['subtotal'];
        }

        $confirmed_sales = 0;
        foreach ($confirmed_commissions as $item) {
            $confirmed_sales += $item['subtotal'];
        }
        // dd($confirmed_sales);
        // $paid_commissions = PaymentRequest::where('paid', true)->where('user_id', null)->get();
        $paid_sales = 0;
        foreach ($paid_commissions as $item) {
            // @20250616
            // dd($item, $item->user_id == null);
            if ($item->user_id == false || $item->user_id == null) {
                // dd('Paid commission without user_id', $item);
                $paid_sales += $item['amount'];
            }
        }
        // dd($paid_sales);
        // dd($paid_sales, $confirmed_sales);
        $remaining_sales = $confirmed_sales - $paid_sales;
        // dd($confirmed_sales, $pending_sales, $remaining_sales);
        // --------------- @20250616    ----------------------

        // @20250422
        $site_commission_orders = Order::whereIn('status', [3, 7])->get();
        $site_commission = 0;
        foreach ($site_commission_orders as $key => $site_commission_order) {
            foreach ($site_commission_order->order_products as $key => $order_product) {
                $site_commission += $order_product->site_commission * $order_product->quantity;
            }
        }
        $confirmed_site_commission =  ceil($site_commission * 100) / 100;

        $return_quantity_orders = Order::whereHas('order_products', function ($q) {
            $q->where('return_quantity', '>', 0);
        })->get();
        $return_quantity = 0;
        foreach ($return_quantity_orders as $key => $return_quantity_order) {
            foreach ($return_quantity_order->order_products as $key => $order_product_return) {
                $return_quantity += $order_product_return->return_quantity;
            }
        }


        return view(
            'admin.pages.index',
            compact(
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
                // @20250616
                'paid_sales',
                'pending_sales',
                'remaining_sales',
                // @20250422
                'confirmed_site_commission',
                'return_quantity',
                // @20250422
                'overweight_price',
                'shipping'
            )
        );
    }

    public function loginForm()
    {
        return view('admin.pages.login');
    }

    public function loginSubmit(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);
        validation($request);
        $admin = Admin::where('username', $request->username)->first();
        // dd('fff', $admin);

        if ($admin) {
            if (Hash::check($request->password, $admin->password)) {
                Auth::guard('admin')->login($admin);
                Session::flash('success', trans('login success'));
                return redirect('admin/dashboard');
            } else {
                Session::flash('failed', trans('login failed'));
                return redirect('admin/login');
            }
        }

        Session::flash('failed', trans('login failed'));
        return redirect('admin/login');
    }

    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect('admin/login');
    }

    function changeLocale($lang)
    {
        session()->put('locale', $lang);
        return redirect()->back();
    }

    // @20250422
    function statistics(Request $request)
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
            ->get();

        // dd($orders);
        $total_orders = $orders->count();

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
            ->where('status', 7)
            ->count();
        // dd($the_price_being_received_orders);

        // dd($delivered_orders);

        // dd($from, $to, $pending_orders, $canceled_orders, $delivered_orders, $hold_orders, $confirmed_orders, $sending_orders, $the_price_being_received_orders);

        // $orderss = Order::whereIn('status', [3, 5, 6])->get();
        // dd($orderss);

        $orders = Order::query()
            ->when($from && $to, function ($query) use ($from, $to) {
                $query->whereBetween('created_at', [
                    Carbon::parse($from)->startOfDay(),
                    Carbon::parse($to)->endOfDay()
                ]);
            })
            ->orderBy('created_at', 'desc')
            ->where('status', [3, 5, 6])
            ->get();
        
        //statistics
        $total_commissions = 0;
        $overweight_price = 0;
        $shipping = 0;
        $total_sales = 0;

        foreach ($orders as $order) {
            $total_commissions += $order['commission'];
            $overweight_price += $order['overweight_price'];
            $shipping += $order['shipping'];
            $total_sales += $order['subtotal'];
            // $total_sales += $order['total'];
        }
        // @20250505


        // --------------- @20250616 ----------------------
        // ===============================================
        // whereIn('status', [1, 4, 5, 6])->get();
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
        // where('status', 3)->get();
        // dd($pending_commissions);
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
        // dd($confirmed_commissions);
        // $paid_commissions = PaymentRequest::where('paid', true)->get();
        $paid_commissions = PaymentRequest::where('paid', true)->when($from && $to, function ($query) use ($from, $to) {
            $query->whereBetween('created_at', [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay()
            ]);
        })->get();
        // dd($paid_commissions);
        //profit
        // --------------- @20250422 ----------------------
        $pending_profit = 0;
        foreach ($pending_commissions as $item) {
            $pending_profit += $item['commission'];
        }

        $confirmed_profit = 0;
        foreach ($confirmed_commissions as $item) {
            $confirmed_profit += $item['commission'];
        }

        $paid_profit = 0;
        foreach ($paid_commissions as $item) {
            // @20250616
            // dd($item,$item->merchant_id == null);
            if ($item->merchant_id == null || $item->merchant_id == false) {
                // dd('Paid commission without user_id', $item);
                $paid_profit += $item['amount'];
            }
            // dd($paid_profit);
        }


        $remaining_profit = $confirmed_profit - $paid_profit;
        // --------------- @20250422 ----------------------

        //sales
        // --------------- @20250616 ----------------------
        $pending_sales = 0;
        foreach ($pending_commissions as $item) {
            $pending_sales += $item['subtotal'];
        }

        $confirmed_sales = 0;
        foreach ($confirmed_commissions as $item) {
            $confirmed_sales += $item['subtotal'];
        }

        // $paid_commissions = PaymentRequest::where('paid', true)->where('user_id', null)->get();
        $paid_sales = 0;
        foreach ($paid_commissions as $item) {
            // @20250616
            // dd($item, $item->user_id == null);
            if ($item->user_id == false || $item->user_id == null) {
                // dd('Paid commission without user_id', $item);
                $paid_sales += $item['amount'];
            }
            // dd($paid_sales);
        }

        $remaining_sales = $confirmed_sales - $paid_sales;


        // --------------- @20250616 ---------------------
        // ===============================================


        // @20250422
        // $site_commission_orders = Order::whereIn('status', [3, 7])->get();
        $site_commission_orders = Order::query()
            ->when($from && $to, function ($query) use ($from, $to) {
                $query->whereBetween('created_at', [
                    Carbon::parse($from)->startOfDay(),
                    Carbon::parse($to)->endOfDay()
                ]);
            })
            ->orderBy('created_at', 'desc')
            ->where('status', [3, 7])
            ->get();
        $site_commission = 0;
        foreach ($site_commission_orders as $key => $site_commission_order) {
            foreach ($site_commission_order->order_products as $key => $order_product) {
                $site_commission += $order_product->site_commission * $order_product->quantity;
            }
        }
        // dd($site_commission);
        $confirmed_site_commission =  ceil($site_commission * 100) / 100;

        // $return_quantity_orders = Order::whereHas('order_products', function ($q) {
        $return_quantity_orders = Order::query()
            ->when($from && $to, function ($query) use ($from, $to) {
                $query->whereBetween('created_at', [
                    Carbon::parse($from)->startOfDay(),
                    Carbon::parse($to)->endOfDay()
                ]);
            })
            ->orderBy('created_at', 'desc')
            ->whereHas('order_products', function ($q) {
                $q->where('return_quantity', '>', 0);
            })->get();
        // dd($return_quantity_orders);
        $return_quantity = 0;
        foreach ($return_quantity_orders as $key => $return_quantity_order) {
            foreach ($return_quantity_order->order_products as $key => $order_product_return) {
                $return_quantity += $order_product_return->return_quantity;
            }
        }

        // @20250422


        return view(
            'admin.pages.statistics',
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
                // @20250616
                'paid_sales',
                'pending_sales',
                'remaining_sales',
                'confirmed_site_commission',
                'return_quantity',
                'overweight_price',
                'shipping'
            )
        );
    }
    // @20250422
}
