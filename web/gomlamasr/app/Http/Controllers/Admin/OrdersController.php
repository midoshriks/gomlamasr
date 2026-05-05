<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\Crypt;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Currency;
use App\Models\State;
use App\Models\City;
use App\Models\Product;
use App\Models\Inventory;
use App\Models\OrderProduct;
use App\Models\OrderReturn;
use Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class OrdersController extends Controller
{
    use Crypt;

    /**
     * assign roles
     */
    public function __construct()
    {
        $this->middleware('can:view_order', ['only' => ['index', 'show']]);
        $this->middleware('can:create_order', ['only' => ['create', 'store']]);
        $this->middleware('can:edit_order', ['only' => ['edit', 'update']]);
        $this->middleware('can:delete_order', ['only' => ['destroy']]);
        $this->middleware('can:export_order', ['only' => ['last_index']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function last_index()
    {
        $orders = Order::orderBy('id', 'desc')->with(['user', 'order_products.product']);
        /* if admin has roles for custom merchants */
        if (\Illuminate\Support\Facades\Auth::guard('admin')->user()->users()->count() > 0) {
            $users_id = Auth::guard('admin')->user()->users()->select('user_id')->get()->pluck('user_id')->toArray();
            $orders = $orders->user($users_id);
        }
        $orders = $orders->get();
        // dd($orders[0]);
        $statuses = Order::getStatuses();
        $getStatusColor = Order::getStatusColor();
        return view('admin.pages.orders.index', compact('orders', 'statuses', 'getStatusColor'));
    }


    public function index()
    {
        $statuses = Order::getStatuses();
        $getStatusColor = Order::getStatusColor();
        return view('admin.pages.orders.list', compact('statuses', 'getStatusColor'));
    }


    public function list(Request $request)
    {
        // @20250508_mo2men
        $isNotSuperAdmin = !auth()->guard('admin')->user()->isSuperAdmin();

        if ($isNotSuperAdmin) {
            $admin_user = auth()->guard('admin')->user()->users->pluck('id')->toArray();
        }
        // e@20250508_mo2men


        // dd($request->input('order.0.column'));
        $limit = $request->input('length');
        $start = $request->input('start');
        $dir = $request->input('order.0.dir');

        Cookie::queue("user_documents_page_order", 3, 31104000);

        //search inputs
        $folder_id = $request->input('folder_id');
        \Session()->put('current_admin_temp_folder_id', $folder_id);

        $q = $request->input('find_q');
        $find_date = $request->input('find_date');
        $status = $request->input('status');

        // $merchants = Product::query();
        // DB::enableQueryLog();
        $orders = Order::with(['user', 'order_products.product']);

        // @20250508_mo2men
        if ($isNotSuperAdmin) {
            $orders->whereIn("user_id", $admin_user);
        }
        // e@20250508_mo2men
        // ->leftJoin('orders', 'users.id', '=', 'orders.user_id');
        // $orders->get();
        // dd(DB::getQueryLog());
        /* if admin has roles for custom merchants */
        if (\Illuminate\Support\Facades\Auth::guard('admin')->user()->users()->count() > 0) {
            $users_id = Auth::guard('admin')->user()->users()->select('user_id')->get()->pluck('user_id')->toArray();
            $orders = $orders->user($users_id);
        }
        if ($q != "") {
            DB::enableQueryLog();
            $orders = Order::with(['user', 'order_products.product'])
                ->where(function (Builder $query) use ($q) {
                    return $query
                        ->where('name', 'LIKE', "%{$q}%")
                        ->orWhere('name', 'LIKE', "%{$q}%")
                        ->orWhere('order_id', $q)
                        ->orWhere('address', 'LIKE', "%{$q}%")
                        ->orWhere('phone', 'LIKE', "%{$q}%")
                        ->orWhere('phone_2', 'LIKE', "%{$q}%")
                        ->orWhere('brand', 'LIKE', "%{$q}%")
                        //    ->orWhere('storehouse'       , 'LIKE', "%{$q}%")
                        ->orWhere('total', 'LIKE', "%{$q}%")
                        //    ->orWhere('status'           , 'LIKE', "%{$q}%")
                        ->orWhere('shipping_company', 'LIKE', "%{$q}%");
                })
                ->orWhereHas('user', function (Builder $query) use ($q) {
                    $query->where('name', 'like', '%' . $q . '%')
                        ->orWhere('email', 'like', '%' . $q . '%')
                        ->orWhere('phone', 'like', '%' . $q . '%');
                })
                ->orWhereHas('order_products.product', function (Builder $query) use ($q) {
                    $query->where('InventoryId', $q);
                    $query->orWhereHas('product', function (Builder $query2) use ($q) {
                        $query2->where('type', 'like', '%' . $q . '%')
                            ->orWhere('name_ar', 'like', '%' . $q . '%')
                            ->orWhere('name_en', 'like', '%' . $q . '%');
                    });

                    // ->orWhere('order_products.product.name_ar', 'like', '%' . $q . '%')
                    // ->orWhere('order_products.product.name_en', 'like', '%' . $q . '%');
                })
                ->orWhereHas('customer', function (Builder $query) use ($q) {
                    $query->where('name', 'like', '%' . $q . '%')
                        ->orWhere('phone', 'like', '%' . $q . '%')
                        ->orWhere('phone_2', 'like', '%' . $q . '%');
                });
            // $orders->get();
            // dd(DB::getQueryLog());
        }


        if ($status != "") {
            $orders = $orders->where("status", '=', $status);
        }
        // if ($find_date != "") {
        //     $orders = $orders->where("created_at",'>=' , Helper::dateForDB($find_date));
        // }

        $columns = array(
            1 => 'id',
            // 2  => 'user',
            3 => 'name',
            4 => 'address',
            5 => 'phone',
            6 => 'phone_2',
            5 => 'brand',
            // 8  => 'order_products',
            // 9  => 'storehouse',
            8 => 'total',
            // 11 => 'status',
            10 => 'shipping_company',
            11 => 'created_at',
        );
        $order = @$columns[$request->input('order.0.column')];
        if ($order == "") {
            $order = "id";
        }

        $totalData = $orders->count();
        $totalFiltered = $totalData;
        //order, paginate
        $orders = $orders->offset($start)
            ->limit($limit)
            ->orderBy($order, $dir)
            ->orderBy("id", "desc")
            ->get();

        // dd($orders);
        $data = array();
        if ($totalFiltered > 0) {
            $total = 0;
            $x = $start + 1;
            foreach ($orders as $order) {
                $nestedData['i'] = "<div>" . $x . "</div>";
                $nestedData['id'] = "<div class=\"font-weight-bold text-center\">#" . $order->order_id . "</div>";

                $user = ($order->user) ? "<a href=\" " . route('users.show', $order->user['id']) . "\" class=\"btn btn-default\">
                        <i class=\"fa fa-eye\"></i>  " . optional($order->user)->name . "
                    </a>" : "";

                $nestedData['user'] = "<div class=\"text-center\">" . $user . "</div>";

                $nestedData['name'] = "<div class=\"text-center\">" . @@$order->customer->name . "</div>";


                $address = "";
                // dd(@$order->customer->state);
                $address .= (isset($order->customer->state)) ? "-" . @$order->customer->state->name : "";
                $address .= (isset($order->customer->city)) ? "<br>-" . @$order->customer->city->name : "";
                $address .= (isset($order->customer->street)) ? "<br>-" . @$order->customer->street : "";
                $nestedData['address'] = "<div class=\"text-center\">" . $address . "</div>";

                $phone = "";
                if (@$order->customer->phone) {
                    $whatsAppUrl = "https://api.whatsapp.com/send?phone=+2" . @$order->customer->phone . "&text=" . __('Hello, I am talking to you from the Gomlamasr website') . "";
                    $phone .= "
                    <dl><dt><i class='fa fa-phone text-success inline' aria-hidden='true'></i></dt><dd><a href='tel:" . @$order->customer->phone . "'>" . @$order->customer->phone . "</a></dd></dl>
                    <dl><dt><i class='fa fa-whatsapp text-success inline' aria-hidden='true'></i></dt><dd><a target='_blank' class='btn whatsApp' href='" . $whatsAppUrl . "'><i class='fa fa-whatsapp' aria-hidden='true'></i></a></dd></dl>
                    ";
                }
                if (@$order->customer->phone_2) {
                    $whatsAppUrl = "https://api.whatsapp.com/send?phone_2=+2" . @$order->customer->phone_2 . "&text=" . __('Hello, I am talking to you from the Gomlamasr website') . "";
                    $phone .= "
                    <dl><dt><i class='fa fa-phone text-success inline' aria-hidden='true'></i></dt><dd><a href='tel:" . @$order->customer->phone_2 . "'>" . @$order->customer->phone_2 . "</a></dd></dl>
                    <dl><dt><i class='fa fa-whatsapp text-success inline' aria-hidden='true'></i></dt><dd><a target='_blank' class='btn whatsApp' href='" . $whatsAppUrl . "'><i class='fa fa-whatsapp' aria-hidden='true'></i></a></dd></dl>
                    ";
                }
                $client_data = "
                <dl><dt><i class='fa fa-merchant text-success inline'></i></dt><dd>" . @$order->customer->name . "</dd></dl>
                $phone";
                $nestedData['name'] = "<div class=\"font-weight-bold\">" . $client_data . "</div>";

                // $nestedData['phone'] = "<div class=\"text-center\">" . $order->phone . "</div>";
                // $nestedData['phone_2'] = "<div class=\"text-center\">" . $order->phone_2 . "</div>";
                $nestedData['brand'] = "<div class=\"text-center\">" . $order->user->brand . "</div>";

                $products = "";
                foreach ($order->order_products as $order_products) {
                    $products .= "<p>• <small>" . @$order_products->product->name . "</small></p>";
                }
                $nestedData['order_products'] = "<div class=\"text-center\">" . $products . "</div>";


                $storehouse = __('Storehouse ' . @$order->order_products[0]->product->storehouse);
                if (count($order->getMerchantsNames()) > 0) {
                    $storehouse .= "<hr style='margin: 8px 0;'>";
                    foreach ($order->getMerchantsNames() as $merchant) {
                        $storehouse .= "<p>• <small>$merchant </small></p>";
                    }
                }
                $nestedData['storehouse'] = "<div class=\"text-center\">" . $storehouse . "</div>";
                $nestedData['total'] = "<div class=\"text-center\">" . formated_price($order->total_order_price) . "</div>";

                $order_status = "<td><button type=\"button\" class=\"btn  btn-sm order_id_" . $order["id"] . "\" style=\"background-color:" . $order->statusColor() . ";color:white;\"
                data-toggle=\"modal\" data-target=\"#status_modal\" onclick=\"edit_status('" . $order["id"] . "','" . $order['status'] . "')\" data-comment=\"" . $order["comment"] . "\">
                <i class=\"fa fa-edit\"></i>" . $order->getStatus() . "</button></td>";
                $nestedData['order_status'] = "<div class=\"text-center\">" . $order_status . "</div>";
                $nestedData['shipping_company'] = "<div class=\"text-center\">" . $order->shipping_company . "</div>";
                $nestedData['created_at'] = "<div class=\"text-center\">" . date('d-m-Y', strtotime($order->created_at)) . "</div>";

                $edit_btn = "";
                $edit_btn .= "<a class=\"btn btn-info btn-sm\" href=\"" . route('orders.show', $order->id) . "\"><i class=\"fa fa-eye\"></i></a>";
                $edit_btn .= "<a class=\"btn btn-warning btn-sm\" href=\"" . route('orders.receipt', $order->id) . "\"><i class=\"fa fa-print\"></i></a>";
                $edit_btn .= "<a class=\"btn btn-primary btn-sm\" href=\"" . route('orders.edit', $order->id) . "\"><i class=\"fa fa-edit\"></i></a>";
                $edit_btn .= "<button type=\"button\" class=\"btn btn-danger btn-sm\" onclick=\"delete_order('" . $order->id . "')\"><i class=\"fa fa-trash\"></i></button>
                <form method=\"POST\" action=\"" . route('orders.destroy', $order->id) . "\" id=\"delete-" . $order->id . "\">
                  <input type='hidden' name='_token' value='" . csrf_token() . "'>
                  <input type='hidden' name='_method' value='delete'>
                </form>";

                $nestedData['actions'] = "<div class='text-center actions'>" . $edit_btn . "</div>";

                $data[] = $nestedData;
                $x++;
            }
        }

        $statics = [];
        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
            "statics" => $statics
        );
        echo json_encode($json_data);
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
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $order = Order::with(['city', 'state', 'user', 'order_products.product.merchant'])->where('id', $id)->firstOrFail();
        // dd($order);
        $statuses = Order::getStatuses();
        $states = State::all();
        $count_commission = 0;

        foreach ($order->order_products as $order_product) {
            # code...
            $count_commission += $order_product->site_commission;
        }
        // dd($count_commission);

        // dd($order->getMerchantsID());
        // calculate_merchant_balance($order->getMerchantsID()); only for test
        return view('admin.pages.orders.show', compact('order', 'statuses', 'states', 'count_commission'));
    }

    public function receipt($id)
    {
        $order = Order::with(['city', 'state'])->where('id', $id)->firstOrFail();
        $statuses = Order::getStatuses();
        $states = State::all();
        $encryptedId = $this->encryptAES($id, config('app.encrypt_key'));
        $text = __('Your bills are at your fingertips at any time');
        $buttons = \Share::page(route('order-receipt', ['id' => $encryptedId, 't' => $text]), null, [], '<ul>', '</ul>')
            ->facebook()->whatsapp()->twitter()->linkedin()->telegram();
        return view('admin.pages.orders.receipt', compact('order', 'statuses', 'states', 'buttons'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $order = Order::with(['user', 'order_products'])->where('id', $id)->firstOrFail();
        $statuses = Order::getStatuses();
        $states = State::all();
        $brands = explode(',', $order->user->brand);
        return view('admin.pages.orders.edit', compact('order', 'statuses', 'states', 'brands'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $shipping = City::findOrFail($request->city_id)['price'];
        $request->merge(['shipping' => $shipping]);
        // @20250505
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
        Order::where('id', $id)->update($request->except('_method', '_token'));

        $order = Order::find($id);

        order_calculations($order->id); //calculate order
        calculate_user_balance($order->user_id); //calculate user balance after order change
        calculate_merchant_balance($order->getMerchantsID());
        session()->flash('success', trans('Record updated successfully'));
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $order = Order::where('id', $id)->firstOrFail();

        Order::where('id', $id)->delete();

        OrderReturn::where('order_id', $id)->delete();

        session()->flash('success', trans('record deleted successfully'));

        calculate_user_balance($order->user_id); //calculate user balance after order change
        calculate_merchant_balance($order->getMerchantsID());
        return redirect()->back();
    }

    public function changeStatus(Request $request, $id)
    {
        $order = Order::with(['order_products.product', 'order_products.option.option'])->where('id', $id)->firstOrFail();
        /* if status = pennding decremnet stock */
        foreach ($order->order_products as $order_products) {
            //increment
            if (in_array($request->status, [2, 13, 12])) { // ملغي , العميل رفض الاستلام
                if ($order_products->has_decrement == 1) {
                    $product = Inventory::find($order_products->product_id);
                    $product->stock += $order_products['quantity'];
                    $product->save();
                    $order_products->has_decrement = 0;
                    $order_products->save();

                    if ($order_products) {
                        if ($order_products->options) {
                            foreach ($order_products->options as $key => $option) {
                                $option = $option->option;
                                if ($option && is_numeric($option->stock)) {
                                    $option->stock += $order_products['quantity'];
                                    $option->save();
                                }
                            }
                        }
                    }
                }
            } else { //decrement
                $product = Inventory::find($order_products->product_id);
                if ($order_products->has_decrement == 0) {
                    if ($product->stock < $order_products['quantity']) {
                        session()->flash('failed', __('Not enough stock'));
                        return redirect()->back();
                    }

                    $product->stock -= $order_products['quantity'];
                    $product->save();
                    $order_products->has_decrement = 1;
                    $order_products->save();

                    //update attributes
                    foreach ($order_products->options as $key => $option) {
                        $option = $option->option;
                        if ($option && is_numeric($option->stock) && $option->stock > 0) {
                            $option->stock -= $order_products['quantity'];
                            $option->save();
                        }
                    }
                }
            }
        }

        Order::where('id', $id)->update(['status' => $request['status'], 'comment' => $request['comment']]);

        calculate_user_balance($order->user_id); //calculate user balance after order change
        calculate_merchant_balance($order->getMerchantsID()); //calculate merchant balance after order change

        session()->flash('success', __('Status Changed successfully'));

        return redirect()->back();
    }

    public function deleteProduct($id)
    {
        $order_product = OrderProduct::where('id', $id)->firstOrFail();
        $product = Inventory::findOrFail($order_product['product_id']);
        $product->stock += $order_product->quantity;
        $product->save();

        $order_product->delete();
        $order = Order::find($order_product->order_id);

        order_calculations($order->id);  //calculate order
        calculate_user_balance($order->user_id); //calculate user balance after order change
        calculate_merchant_balance($order->getMerchantsID());

        session()->flash('success', trans('Record deleted successfully'));
        return redirect()->back();
    }

    public function updateProduct($id, Request $request)
    {
        $order_product = OrderProduct::where('id', $id)->firstOrFail();
        $product = Inventory::find($order_product->product_id);
        $order = Order::find($order_product->order_id);
        if (($product->stock + $order_product->quantity) >= $request->quantity) {
            $product->stock += ($order_product->quantity - $request->quantity);
            $product->save();

            OrderProduct::where('id', $id)->update($request->except('_token', '_method'));
            order_calculations($order_product->order_id); //recalculate order
            calculate_user_balance($order->user_id); //calculate user balance after order change
            calculate_merchant_balance($order->getMerchantsID());
            session()->flash('success', trans('Record updated successfully'));
        } else {
            session()->flash('failed', trans('Product stock less than quantity'));
        }

        return redirect()->back();
    }

    public function createProduct($id, Request $request)
    {
        // dd($request->all());
        $product = Inventory::find($request->product_id);
        $order = Order::find($request->order_id);
        if ($product->stock >= $request->quantity) {
            //change product stock
            $product->stock -= $request->quantity;
            $product->save();
            $request->merge(['site_commission' => $product->site_commission(),  'product_price' => $product->net_price()]);
            //add product to order
            OrderProduct::create($request->all());
            order_calculations($id);   //calculate order
            calculate_user_balance($order->user_id); //calculate user balance after order change
            calculate_merchant_balance($order->getMerchantsID());

            session()->flash('success', trans('Record created successfully'));
        } else {
            session()->flash('success', trans('Product stock less than quantity'));
        }

        return redirect()->back();
    }

    public function getOrderProduct($id)
    {
        $order_product = OrderProduct::with('product')->where('id', $id)->first();

        return response()->json($order_product);
    }
}
