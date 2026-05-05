<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Currency;
use App\Models\State;
use App\Models\City;
use App\Models\Product;
use App\Models\OrderProduct;
use App\Models\OrderReturn;
use Auth;
use Illuminate\Support\Facades\DB;


class OrdersController extends Controller
{
    /**
     * assign roles
     */
    public function __construct()
    {
        // $this->middleware('can:view_order',     ['only' => ['index', 'show']]);
        // $this->middleware('can:create_order',   ['only' => ['create', 'store']]);
        // $this->middleware('can:edit_order',     ['only' => ['edit', 'update']]);
        // $this->middleware('can:delete_order',   ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $statuses = Order::getStatuses();
        // DB::enableQueryLog();
        $orders_id = DB::table('orders')
            ->rightJoin('order_products', 'orders.id', '=', 'order_products.order_id')
            ->join('inventories', function ($join) {
                $join->on('order_products.product_id', '=', 'inventories.id')
                     ->where('inventories.merchant_id', '=', auth()->guard('merchant')->user()->id);
            })
            ->select('orders.id')
            ->get()
            ->pluck('id')
            ;
        $orders = Order::whereIn('id',  $orders_id->toArray()  )->orderBy('id','desc')->get();

        // $query = DB::getQueryLog();
        return view('merchant.pages.orders.index',compact('orders','statuses'));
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
        $order = Order::with(['city','state','order_products.product'])->where('id',$id)->firstOrFail();
        $statuses = Order::getStatuses();
        $states = State::all();
 
        
        return view('merchant.pages.orders.show',compact('order','statuses','states'));
    }

    public function receipt($id)
    {
        $order=Order::with(['city','state'])->where('id',$id)->firstOrFail();
        $statuses=Order::getStatuses();
        $states=State::all();

        return view('merchant.pages.orders.receipt',compact('order','statuses','states'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $order=Order::with(['user','order_products'])->where('id',$id)->firstOrFail();
        $statuses=Order::getStatuses();
        $states=State::all(); 
        $brands = explode(',' , $order->user->brand);
        return view('merchant.pages.orders.edit',compact('order','statuses','states' , 'brands'));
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
        Order::where('id',$id)->update($request->except('_method','_token'));

        $order=Order::find($id);
               
        order_calculations($order->id); //calculate order 
        calculate_user_balance($order->user_id); //calculate user balance after order change
        
        session()->flash('success',trans('Record updated successfully'));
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
        $order=Order::where('id',$id)->firstOrFail();

        Order::where('id',$id)->delete();

        OrderReturn::where('order_id',$id)->delete();

        session()->flash('success',trans('record deleted successfully'));

        calculate_user_balance($order->user_id); //calculate user balance after order change
        
        return redirect()->back();
    }

    public function changeStatus(Request $request,$id)
    {
        $order=Order::where('id',$id)->firstOrFail();

        Order::where('id',$id)->update(['status'=>$request['status'],'comment'=>$request['comment']]);
     
        calculate_user_balance($order->user_id); //calculate user balance after order change

        session()->flash('success',__('Status Changed successfully'));

        return redirect()->back();
    }

    public function deleteProduct($id)
    {
        $product=OrderProduct::where('id',$id)->firstOrFail();
        $product->delete();
        $order=Order::find($product->order_id);

        order_calculations($order->id);  //calculate order
        calculate_user_balance($order->user_id); //calculate user balance after order change

        session()->flash('success',trans('Record deleted successfully'));
        return redirect()->back();
    }

    public function updateProduct($id,Request $request)
    {
        $order_product=OrderProduct::where('id',$id)->firstOrFail();
        $product=Product::find($order_product->product_id);
        $order=Order::find($order_product->order_id);
        if(($product->stock+$order_product->quantity)>=$request->quantity)
        {
            OrderProduct::where('id',$id)->update($request->except('_token','_method'));
            order_calculations($order_product->order_id); //recalculate order
            calculate_user_balance($order->user_id); //calculate user balance after order change
            session()->flash('success',trans('Record updated successfully'));
        }
        else{
            session()->flash('failed',trans('Product stock less than quantity'));
        }
       
        return redirect()->back();
    }

    public function createProduct($id,Request $request)
    {
        $product=Product::find($request->product_id);
        $order=Order::find($request->order_id);
        if($product->stock>=$request->quantity)
        {
            //change product stock
            $product->stock-=$request->quantity;
            $product->save();
            //add product to order
            OrderProduct::create($request->all());
            order_calculations($id);   //calculate order
            calculate_user_balance($order->user_id); //calculate user balance after order change
            session()->flash('success',trans('Record created successfully'));
        }
        else{
            session()->flash('success',trans('Product stock less than quantity'));
        }

        return redirect()->back();
    }
    
    public function getOrderProduct($id)
    {
        $order_product=OrderProduct::with('product')->where('id',$id)->first();
        
        return response()->json($order_product);
    }
  
}
