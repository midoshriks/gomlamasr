<?php

namespace App\Http\Controllers\Front;

use App\Models\City;
use App\Models\Order;
use App\Models\State;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Inventory;
use App\Models\OrderReturn;
use App\Models\OrderProduct;
use Illuminate\Http\Request;
use App\Models\AttributeOption;
use App\Models\OrderProductOption;
use App\Models\OrderReturnProduct;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\AttributeInventoryOption;
use App\Http\Requests\Front\EditOrderRequest;
use App\Http\Requests\Front\OrderOwnerRequest;

class CheckoutController extends Controller
{

    public function index()
    {
        $cart_products = Product::active()->with('images')->whereIn('id', session()->get('cart'))->get();
        return view('front.pages.store.cart.index', compact('cart_products'));
    }

    public function checkout()
    {
        // session()->forget('cart');
        $cart_products = collect(session()->get('cart'))->values();
        // dd($cart_products);
        $cart_ids = $cart_products->pluck('id');
        $inventories = Inventory::active()->with(['images', 'attributes.options'])->whereIn('id', $cart_ids)->where('stock', '>', 0)->get();

        $states = State::active()->get();
        $delivery_setting = Setting::where('key', 'delivery')->first();
        $delivery_setting = json_decode($delivery_setting['value'], true);
        $brands = explode(',', optional(Auth::user())->brand);
        $favourite_products = Inventory::active()->whereIn('id', session()->get('favourite'))->get();
        return view('front.pages.checkout.index', compact(['cart_products', 'inventories', 'states', 'favourite_products', 'delivery_setting', 'brands']));
    }

    public function store_checkout()
    {

        // session()->forget('cart');
        $cart_products = collect(session()->get('cart'))->values();
        // dd($cart_products);
        $cart_ids = $cart_products->pluck('id');
        $inventories = Inventory::active()->with(['images', 'attributes.options'])->whereIn('id', $cart_ids)->where('stock', '>', 0)->get();

        $states = State::active()->get();
        $delivery_setting = Setting::where('key', 'delivery')->first();
        $delivery_setting = json_decode($delivery_setting['value'], true);
        $brands = explode(',', optional(Auth::user())->brand);
        return view('front.pages.store.checkout.index', compact(['cart_products', 'inventories', 'states', 'delivery_setting', 'brands']));
    }

    public function checkout_submit(Request $request)
    {
        // order_calculations(864);
        // dd(Auth::user()->id);
        // dd($request->product);
        // dd($request->all());
        
        if (Auth::user() && !session('has_store')) {
            $request->merge([
                'brand' => Auth::user()->id,
            ]);
        }
        // dd($request->all());
        $request->validate([
            'name' => 'required',
            'phone_required',
            'phone_2' => 'required',
            'state_id' => 'required',
            'city_id' => 'required',
            'street' => 'required',
            'home' => 'required',
            'flat' => 'required',
            'product' => 'required',
            'brand' => (session('has_store')) ? '' : 'required',
        ]);

        //calculate shipping
        $shipping = City::findOrFail($request->city_id)['price'];
        //end calculate shipping
        $customer =
            \App\Models\Customer::updateOrCreate(['phone' => $request->phone], [
                'name' => $request->name,
                'phone' => $request->phone,
                'phone_2' => $request->phone_2,
                'state_id' => $request->state_id,
                'city_id' => $request->city_id,
                'street' => $request->street,
                'home' => $request->home,
                'flat' => $request->flat,
                'note' => $request->note,
            ]);

        // dd($customer);
        foreach ($request->product as $new_product) {
            if (filled($new_product['product_id'] ?? [])) {
                $inventory = Inventory::findOrFail($new_product['product_id']);
                if ($inventory->price !== $inventory->net_price() || $inventory->offer && $inventory->offer_valid) {
                    $total_quantity = $new_product['quantity'];
                    $orders_paid = Order::where('customer_id', $customer->id)
                        ->whereHas('order_products', function ($query) use ($new_product, $inventory) {
                            $query->where('product_id', $new_product['product_id']);
                            $query->where('product_price', $inventory->net_price());
                        })->get();
                    if (count($orders_paid) > 0) {
                        foreach ($orders_paid as $key => $order_paid) {
                            foreach ($order_paid->order_products as $key => $order_paid_product) {
                                if ($order_paid_product->product_id == $inventory->id) {
                                    $total_quantity += $order_paid_product->quantity;
                                    if ($inventory->offer_limit < $total_quantity) {
                                        $p_name = $inventory->product['name_ar'];
                                        $p_q =  $total_quantity - $new_product['quantity'];
                                        session()->flash('failed', "الحد الأقصى لشراء  $p_name هو $inventory->offer_limit قطع فقط أثناء العرض حيث قمت بشراء $p_q قطع من قبل");
                                        return redirect()->back();
                                    }
                                }
                            }
                        }
                    } else if ($inventory->offer_limit < $new_product['quantity']) {
                        $p_name = $inventory->product['name_ar'];
                        session()->flash('failed', "الحد الأقصى ل $p_name هو $inventory->offer_limit قطع فقط أثناء العرض ");
                        return redirect()->back();
                    }
                }
            }
        }
        // dd('ggg');




        $order = Order::create([
            'order_id' => time(),
            'user_id' => (session('has_store')) ? session()->get('store_id', 0) : Auth::user()->id,
            'status' => (session('has_store')) ? 4 : 1, // 4=> hodd , 1 => pendding
            'shipping' => $shipping,
            'brand' => $request->brand,
            'customer_id' => ($customer) ? $customer->id : null
        ]);
        // dd($order);

        foreach ($request->product as $new_product) {
            if (filled($new_product['product_id'] ?? [])) {
                $inventory = Inventory::findOrFail($new_product['product_id']);
                // dd($inventory->store_commission(), $inventory->net_price(),  $inventory->site_commission());
                # decrement product stock
                $inventory->stock -= $new_product['quantity'];
                $inventory->save();
                $price = $inventory->price;
                //create order product
                $order_product = OrderProduct::create([
                    'order_id' => $order->id,
                    'product_id' => $new_product['product_id'],
                    'quantity' => $new_product['quantity'],
                    'price' => $price,
                    'has_decrement' => 1, // edit 1
                    'commission' => (session('has_store')) ? $inventory->store_commission() : @$new_product['commission'],
                    'product_price' => $inventory->net_price(),
                    'site_commission' => $inventory->site_commission()
                ]);
                if (filled($new_product['option'] ?? [])) {
                    $attribute_options = AttributeInventoryOption::whereIn('id', $new_product['option'])->get();
                    // @20241206
                    foreach ($attribute_options as $key => $attribute_option) {
                        if ((int) $attribute_option->stock > 0) {
                            $attribute_option->stock -= $new_product['quantity'];
                            $attribute_option->save();
                        }

                        OrderProductOption::create([
                            'order_product_id' => $order_product->id,
                            'option_id' => $attribute_option['id']
                        ]);
                    }
                    // endEdit@20241206

                }
            }
        }
        // dd($order->toArray());
        order_calculations($order->id);
        // dd('f');
        session()->forget('cart');
        $message = (session('has_store')) ? __('Your order has been successfully registered and you will receive a call from customer service to confirm your order')
            : __('Order created successfully');
        session()->flash('success', $message);
        $redirectTo = (session('has_store')) ? route('store.main', ['store_slug' => $request->segment(1)]) : 'account/orders';
        return redirect()->to($redirectTo);
    }

    public function edit_order(EditOrderRequest $request, $id)
    {
        $order = Order::findOrFail($id);
        $states = State::active()->get();
        $cart_products = Product::active()->with('images')->whereIn('id', session()->get('cart'))->where('stock', '>', 0)->get();
        $delivery_setting = Setting::where('key', 'delivery')->first();
        $delivery_setting = json_decode($delivery_setting['value'], true);
        $favourite_products = Product::active()->whereIn('id', session()->get('favourite'))->get();
        $brands = explode(',', Auth::user()->brand);
        // dd($order->order_products[0]->options);
        // dd($order->order_products[0]->inventory);
        return view('front.pages.account.edit_order', compact('order', 'states', 'cart_products', 'favourite_products', 'delivery_setting', 'brands'));
    }

    public function update_order(EditOrderRequest $request, $id)
    {
        $order = Order::findOrFail($id);
        // dd($request->all(), $order['order_products']);

        //return old to stock
        foreach ($order['order_products'] as $product) {
            $old_product = Product::find($product['product_id']);
            //decrement
            $old_product->stock += $product['quantity'];
            $old_product->save();
            //delete old options
            OrderProductOption::where('order_product_id', $product['id'])->delete();
        }

        //delete old product
        OrderProduct::where('order_id', $id)->delete();

        //calculate shipping
        $shipping = City::findOrFail($request->city_id)['price'];

        $customer =
            \App\Models\Customer::updateOrCreate(['phone' => $request->phone], [
                'name' => $request->name,
                'phone' => $request->phone,
                'phone_2' => $request->phone_2,
                'state_id' => $request->state_id,
                'city_id' => $request->city_id,
                'street' => $request->street,
                'home' => $request->home,
                'flat' => $request->flat,
                'note' => $request->note,
            ]);

        //add products to order
        if ($request->has('product')) {
            foreach ($request->product as $new_product) {
                $inventory = Inventory::findOrFail($new_product['product_id']);
                # decrement product stock
                $inventory->stock -= $new_product['quantity'];
                $inventory->save();
                //product price
                $price = $inventory->price;
                // $price = ($product->offer) ? $product->price : $product->offer;
                // dd($new_product , $price , $product->offer);
                //create order product
                $order_product = OrderProduct::create([
                    'order_id' => $order->id,
                    'product_id' => $new_product['product_id'],
                    'quantity' => $new_product['quantity'],
                    'price' => $price,
                    'product_price' => $inventory->net_price(),
                    'commission' => (session('has_store')) ? $inventory->store_commission() : $new_product['commission'],
                    'site_commission' => $inventory->site_commission()
                ]);

                //product options
                if (filled($new_product['option'] ?? [])) {
                    $attribute_options = AttributeInventoryOption::whereIn('id', $new_product['option'])->get();
                    foreach ($attribute_options as $key => $attribute_option) {
                        if ((int) $attribute_option->stock > 0) {
                            $attribute_option->stock -= $new_product['quantity'];
                            $attribute_option->save();
                        }
                        OrderProductOption::create([
                            'order_product_id' => $order_product->id,
                            'option_id' => $attribute_option['id']
                        ]);
                    }
                }
            }
        }

        order_calculations($order->id);

        session()->forget('cart');

        session()->flash('success', __('Order created successfully'));

        return redirect()->to('account/orders');
    }

    public function return_products(OrderOwnerRequest $request, $id)
    {
        $order = Order::with('order_products.product')->findOrFail($id);
        // dd($order->toArray());
        if ($order['status'] == 3 || $order['status'] == 7) {
            return view('front.pages.account.return_products', compact('order'));
        } else {

            session()->flash('failed', __('You don\'t have permission'));

            return redirect()->back();
        }
    }

    public function return_products_submit(OrderOwnerRequest $request, $id)
    {
        $order = Order::findOrFail($id);

        if ($order['status'] == 3 || $order['status'] == 7) {
            $order_return = OrderReturn::create([
                'order_id' => $id,
                'user_id' => auth()->user()->id
            ]);

            // dd($order->id, $request['product']);
            foreach ($request['product'] as $key => $value) {
                // dd($value['quantity']);
                OrderReturnProduct::create([
                    'order_return_id' => $order_return['id'],
                    'order_product_id' => $value['product'],
                    'quantity' => $value['quantity'],
                    'reason' => $value['reason']
                ]);
            }

            session()->flash('success', __('Product return request sent successfully'));
        } else {

            session()->flash('failed', __('You don\'t have permission'));
        }

        return redirect()->back();
    }

    public function return_delete($id)
    {
        $order_return = OrderReturn::findOrFail($id);

        if (!$order_return['status']) {
            OrderReturnProduct::where('order_return_id', $id)->delete();

            $order_return->delete();

            session()->flash('success', __('Return request canceled successfully'));
        } else {
            session()->flash('success', __('You can\'t cancel return request'));
        }

        return redirect()->back();
    }
}
