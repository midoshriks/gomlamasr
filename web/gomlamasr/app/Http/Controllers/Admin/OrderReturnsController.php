<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\OrderProduct;
use App\Models\OrderReturnProduct;
use App\Models\Product;

class OrderReturnsController extends Controller
{
    /**
     * assign roles
     */
    public function __construct()
    {
        $this->middleware('can:view_order_return',     ['only' => ['index', 'show']]);
        $this->middleware('can:create_order_return',   ['only' => ['create', 'store']]);
        $this->middleware('can:edit_order_return',     ['only' => ['edit', 'update']]);
        $this->middleware('can:delete_order_return',   ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $isNotSuperAdmin = !auth()->guard('admin')->user()->isSuperAdmin();
        if ($isNotSuperAdmin) {
            $admin_user = auth()->guard('admin')->user()->users->pluck('id')->toArray();
            $order_returns = OrderReturn::orderBy('id', 'desc')->whereIn('user_id', $admin_user)->get();
        } else {
            $order_returns = OrderReturn::orderBy('id', 'desc')->get();
        }


        return view('admin.pages.order_returns.index', compact('order_returns'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $order_return = OrderReturn::with(['return_products.order_product', 'order.order_products.product'])->findOrFail($id);

        $total_return = 0;

        // dd($order_return);
        foreach ($order_return['return_products'] as $order_return_product) {
            if (isset($order_return_product['order_product'])) {
                $return_quantity = $order_return_product['order_product']['return_quantity'];
                $return_price = $order_return_product['order_product']['price'] * $return_quantity;
                $return_commission = $order_return_product['order_product']['commission'] * $return_quantity;

                $total_return += ($return_price + $return_commission);
            }
            $reason = $order_return_product->reason;
            $quantity = $order_return_product->quantity;
        }
        // dd($reason,'o');
        // dd($order_return['order']->order_products);
        return view('admin.pages.order_returns.show', compact('order_return', 'total_return', 'quantity', 'reason'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $order_return = OrderReturn::findOrFail($id);

        return view('admin.pages.order_returns.edit', compact('order_return'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {

        $order_return = OrderReturn::findOrFail($id);

        OrderReturnProduct::where('order_return_id', $id)->delete();

        foreach ($request['product'] as $key => $value) {
            OrderReturnProduct::create([
                'order_return_id' => $id,
                'order_product_id' => $key,
                'quantity' => $value['quantity'],
                'reason' => $value['reason']
            ]);
        }

        calculate_order_return($order_return['order_id'], $order_return['id'], false);
        order_calculations($order_return['order_id']); //calculate order
        calculate_user_balance($order_return['user_id']); //calculate user balance
        calculate_merchant_balance($order_return->order->getMerchantsID());


        session()->flash('success', __('Order return updated successfully'));

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $order_return = OrderReturn::findOrFail($id);

        $order_return->delete();

        OrderReturnProduct::where('order_return_id', $id)->delete();

        calculate_order_return($order_return['order_id'], $order_return['id']); //calculate retrun quantity

        order_calculations($order_return['order_id']); //calculate order

        calculate_user_balance($order_return['user_id']); //calculate user balance
        calculate_merchant_balance($order_return->order->getMerchantsID());
        session()->flash('success', __('Status changed successfully'));

        return redirect()->back();
    }


    public function change_status($id)
    {
        $order_return = OrderReturn::with(['return_products', 'order.order_products.options'])->findOrFail($id);
        if ($order_return['status']) {
            $order_return->update([
                'status' => 0
            ]);
        } else {

            $order_return->update([
                'status' => 1
            ]);
        }


        calculate_order_return($order_return['order_id'], $order_return['id']); //calculate retrun quantity

        order_calculations($order_return['order_id']); //calculate order

        calculate_user_balance($order_return['user_id']); //calculate user balance
        calculate_merchant_balance($order_return->order->getMerchantsID());
        session()->flash('success', __('Return status changed successfully'));
        return redirect()->back();
    }
}
