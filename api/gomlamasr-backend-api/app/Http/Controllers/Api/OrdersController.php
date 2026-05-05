<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ApiController;
use App\Http\Controllers\Controller;
use App\Http\Resources\RequestOrdersResource;
use App\Models\AttributeInventoryOption;
use App\Models\City;
use App\Models\Customer;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\OrderProductOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Validator;
// use App\Http\Resources\RequestOrdersResource;

class OrdersController extends Controller
{
    protected $api;

    public function __construct(ApiController $api)
    {
        $this->api = $api;
    }

    public function index()
    {
        //
    }
    public function createOrder(Request $request)
    {
        try {

            // Inject brand from auth user if no store session
            if (Auth::user() && !session('has_store')) {
                $request->merge([
                    'brand' => Auth::user()->id,
                ]);
            }

            // Validation
            $request->validate([
                'name' => 'required',
                'phone' => 'required',
                'phone_2' => 'required',
                'state_id' => 'required',
                'city_id' => 'required',
                'street' => 'required',
                'home' => 'required',
                'flat' => 'required',
                'product' => 'required|array',
                'brand' => session('has_store') ? 'nullable' : 'required',
            ]);

            // Shipping calculation
            $shipping = City::findOrFail($request->city_id)->price;

            // Create or update customer
            $customer = Customer::updateOrCreate(
                ['phone' => $request->phone],
                [
                    'name'    => $request->name,
                    'phone_2' => $request->phone_2,
                    'state_id' => $request->state_id,
                    'city_id' => $request->city_id,
                    'street'  => $request->street,
                    'home'    => $request->home,
                    'flat'    => $request->flat,
                    'note'    => $request->note,
                ]
            );

            // ----- Check Offer Limits -----
            foreach ($request->product as $new_product) {

                if (!filled($new_product['product_id'])) continue;

                $inventory = Inventory::findOrFail($new_product['product_id']);

                if ($inventory->price != $inventory->net_price() || ($inventory->offer && $inventory->offer_valid)) {

                    $total_quantity = $new_product['quantity'];

                    // Previous orders
                    $previous_orders = Order::where('customer_id', $customer->id)
                        ->whereHas('order_products', function ($q) use ($new_product, $inventory) {
                            $q->where('product_id', $new_product['product_id'])
                                ->where('product_price', $inventory->net_price());
                        })
                        ->get();

                    foreach ($previous_orders as $order_paid) {
                        foreach ($order_paid->order_products as $order_paid_product) {
                            if ($order_paid_product->product_id == $inventory->id) {
                                $total_quantity += $order_paid_product->quantity;

                                if ($total_quantity > $inventory->offer_limit) {

                                    return response()->json([
                                        'status' => 'error',
                                        'message' => "الحد الأقصى لشراء {$inventory->product->name_ar} هو {$inventory->offer_limit} قطع فقط أثناء العرض",
                                    ], 422);
                                }
                            }
                        }
                    }

                    // Check current quantity
                    if ($new_product['quantity'] > $inventory->offer_limit) {
                        return response()->json([
                            'status' => 'error',
                            'message' => "الحد الأقصى للمنتج {$inventory->product->name_ar} هو {$inventory->offer_limit} فقط",
                        ], 422);
                    }
                }
            }

            // Create Order
            $order = Order::create([
                'order_id'    => time(),
                'user_id'     => session('has_store') ? session('store_id') : Auth::id(),
                'status'      => session('has_store') ? 4 : 1,
                'shipping'    => $shipping,
                'brand'       => $request->brand,
                'customer_id' => $customer->id
            ]);

            // Add Products
            foreach ($request->product as $new_product) {

                if (!filled($new_product['product_id'])) continue;

                $inventory = Inventory::findOrFail($new_product['product_id']);

                // Decrement stock
                $inventory->decrement('stock', $new_product['quantity']);

                $order_product = OrderProduct::create([
                    'order_id'        => $order->id,
                    'product_id'      => $new_product['product_id'],
                    'quantity'        => $new_product['quantity'],
                    'price'           => $inventory->price,
                    'has_decrement'   => 1,
                    'commission'      => session('has_store') ? $inventory->store_commission() : ($new_product['commission'] ?? 0),
                    'product_price'   => $inventory->net_price(),
                    'site_commission' => $inventory->site_commission()
                ]);
                // Handle attribute options
                // dd($order_product, $new_product['option']);
                if (!empty($new_product['option'])) {

                    // Force array (fix)
                    $options = is_array($new_product['option'])
                        ? $new_product['option']
                        : [$new_product['option']];

                    // dd($options[0]);
                    $attribute_options = AttributeInventoryOption::whereIn('attribute_option_id', $options)->get();
                    // dd($attribute_options);

                    foreach ($attribute_options as $attribute_option) {

                        if ($attribute_option->stock > 0) {
                            $attribute_option->decrement('stock', $new_product['quantity']);
                        }

                        OrderProductOption::create([
                            'order_product_id' => $order_product->id,
                            'option_id'        => $attribute_option->id
                        ]);
                    }
                }
            }

            order_calculations($order->id);

            return response()->json([
                'status' => 'success',
                'message' => 'تم إنشاء الطلب بنجاح',
                'order_id' => $order->id,
            ], 201);
        } catch (\Exception $e) {

            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function OrderCustomer(Request $request, $storeId, $phone)
    {
        $customer = Customer::where('phone', $phone)->first();

        // ✅ تحقق إن العميل موجود
        if (!$customer) {
            return $this->api->response(
                404,
                'error',
                ['message' => 'Customer not found']
            );
        }

        $RequestOrders = Order::with('order_products')
            ->where('customer_id', $customer->id)
            ->orderBy('updated_at', 'desc')
            ->get();

        return $this->api->response(
            200,
            'success',
            RequestOrdersResource::collection($RequestOrders)
        );

        // return response()->json([
        //     'status' => 'success',
        //     'message' => 'متابة الطلب ',
        //     'data' => $RequestOrders,
        // ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }
}
