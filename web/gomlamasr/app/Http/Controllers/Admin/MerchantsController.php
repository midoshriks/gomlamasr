<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\CreateMerchant;
use App\Http\Requests\UpdateMerchant;
use App\Models\Merchant;
use App\Models\Order;
use App\Models\State;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Gate;

class MerchantsController extends Controller
{
    /**
     * assign roles
     */
    public function __construct()
    {

        // $this->authorize('edit_merchant');
        // dd(Gate::allows('edit_merchant'));
        $this->middleware('can:view_merchant',     ['only' => ['index', 'show']]);
        $this->middleware('can:create_merchant',   ['only' => ['create', 'store']]);
        $this->middleware('can:edit_merchant',     ['only' => ['edit', 'updae']]);
        $this->middleware('can:delete_merchant',   ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function last_index()
    {
        $merchants = Merchant::query();
        /* if admin has roles for custom merchants */
        if (Auth::guard('admin')->user()->merchants()->count() > 0) {
            $merchants_id = Auth::guard('admin')->user()->merchants()->select('merchant_id')->get()->pluck('merchant_id')->toArray();
            $merchants->whereIn('id', $merchants_id);
        }
        $merchants = $merchants->get();
        $states = State::all();
        return view('admin.pages.merchants.index', compact('merchants', 'states'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $states = State::all();
        return view('admin.pages.merchants.list', compact('states'));
    }


    public function list(Request $request)
    {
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
        $state = $request->input('state');
        $status = $request->input('status');

        // $merchants = Merchant::query();
        // DB::enableQueryLog();
        $merchants = Merchant::with(['state']);

        /* if admin has roles for custom merchants */
        if (Auth::guard('admin')->user()->merchants()->count() > 0) {
            $merchants_id = Auth::guard('admin')->user()->merchants()->select('merchant_id')->get()->pluck('merchant_id')->toArray();
            $merchants->whereIn('id', $merchants_id);
        }

        // dd(DB::getQueryLog());
        if ($q != "") {
            DB::enableQueryLog();
            $merchants->where(function (Builder $query) use ($q) {
                return $query
                    ->where('name', 'LIKE', "%{$q}%")
                    ->orWhere('phone', 'LIKE', "%{$q}%")
                    ->orWhere('email', $q)
                    ->orWhere('id', $q)
                    ->orWhere('address', 'LIKE', "%{$q}%");
            });
            // $merchants->get();
            // dd(DB::getQueryLog());
        }

        if ($state != "") {
            $merchants = $merchants->whereHas('state', function (Builder $query) use ($state) {
                $query->where('id', $state);
                //   ->orWhere('name_en', 'like', '%'.$state.'%');
            });
        }

        if ($status != "") {
            $merchants = $merchants->where("active", '=', $status);
        }

        // if ($find_date != "") {
        //     $merchants = $merchants->where("created_at",'>=' , Helper::dateForDB($find_date));
        // }

        $columns = array(
            1 => 'id',
            3 => 'active',
            4 => 'total_balance',
            5 =>  'confirmed_balance',
            6 => 'paid_balance',
            7 => 'store_active',
            8 => 'paid_balance',
            9 => 'total_sales',
            10 => 'total_balance',
        );
        $order = @$columns[$request->input('order.0.column')];
        if ($order == "") {
            $order = "id";
        }

        $totalData = $merchants->count();
        $totalFiltered = $totalData;
        //order, paginate
        $merchants = $merchants->offset($start)
            ->limit($limit)
            ->orderBy($order, $dir)
            ->orderBy("id", "desc")
            ->get();

        // dd($merchants);
        $data = array();
        if ($totalFiltered > 0) {
            $total = 0;
            $x = $start + 1;
            foreach ($merchants as $merchant) {
                $nestedData['i'] = "<div>" . $x . "</div>";
                $nestedData['id'] = "<div class=\"font-weight-bold text-center\">#" . $merchant->id . "</div>";
                $phone = "";
                if ($merchant->phone) {
                    $whatsAppUrl = "https://api.whatsapp.com/send?phone=+2" . $merchant->phone . "&text=" . __('Hello, I am talking to you from the Gomlamasr website') . "";
                    $phone = "
                    <dl><dt><i class='fa fa-phone text-success inline' aria-hidden='true'></i></dt><dd><a href='tel:$merchant->phone'>" . $merchant->phone . "</a></dd></dl>
                    <dl><dt><i class='fa fa-whatsapp text-success inline' aria-hidden='true'></i></dt><dd><a target='_blank' class='btn whatsApp' href='" . $whatsAppUrl . "'><i class='fa fa-whatsapp' aria-hidden='true'></i></a></dd></dl>
                    ";
                }

                $merchant_data = "
                    <dl><dt><i class='fa fa-merchant text-success inline'></i></dt><dd>" . $merchant->name . "</dd></dl>
                    $phone
                    <dl><dt><i class='fa fa-envelope-o text-success inline'></i></dt><dd>" . $merchant->email . "</dd></dl>
                    <dl><dt><i class='fa fa-map-marker text-success inline'></i></dt><dd>" . optional($merchant->state)->name . "</dd></dl>";

                $nestedData['name']               = "<div class=\"font-weight-bold\">" . $merchant_data . "</div>";

                $current_date = new \DateTime("today");
                $expire_date = new \DateTime($merchant->expire_date);
                $checked = ($merchant->active && (!$merchant->expire_date || $current_date < $expire_date)) ? 'checked' : '';
                if ($merchant->expire_date != null && $current_date > $expire_date) {
                    $merchant->active = 0;
                    $merchant->save();
                }
                $disabled = (Gate::allows('edit_merchant')) ? '' : 'disabled';
                $change_status = "<label class=\"switch\">
                                    <input type=\"checkbox\" name=\"active\" $checked $disabled onclick=\"change_status('$merchant->id')\">
                                    <span class=\"slider round\"></span>
                                </label>";
                $nestedData['change_status']      = "<div class=\"font-weight-bold text-center\">" .  $change_status . "</div>";
                calculate_merchant_balance([$merchant->id]);
                $merchant  = Merchant::find($merchant->id);

                $nestedData['total_balance']       = "<div class=\"font-weight-bold text-center\">" . formated_price($merchant->total_balance) . "</div>";
                $nestedData['confirmed_balance']   = "<div class=\"font-weight-bold text-center\">" . formated_price($merchant->confirmed_balance) . "</div>";
                $nestedData['paid_balance']       = "<div class=\"font-weight-bold text-center\">" . formated_price($merchant->paid_balance) . "</div>";
                $nestedData['created_at']         = "<div class=\"font-weight-bold text-center\">" . date('d-m-Y', strtotime($merchant->created_at)) . "</div>";

                $edit_btn = "";
                if (Gate::allows('edit_merchant')) {
                    $edit_btn .= "<a class=\"btn btn-sm btn-default\" href=\" " . route('merchant.secretLogin', $merchant->id) . " \" data-toggle=\"tooltip\" data-original-title=\" Secret Login\"><i class=\"fa fa-sign-in\" aria-hidden=\"true\"></i></a>";
                }
                $edit_btn .= "<a class=\"btn btn-info btn-sm\" href=\"" . route('merchants.show', $merchant->id) . " \"><i class=\"fa fa-eye\"></i></a>";
                if (Gate::allows('edit_merchant')) {
                    $edit_btn .= "<a class=\"btn btn-primary btn-sm\" onclick=\"edit_merchant('$merchant->id')\"><i class=\"fa fa-edit\"></i></a>";
                }

                if (Gate::allows('delete_merchant')) {
                    $edit_btn .= "<button type=\"button\" class=\"btn btn-danger btn-sm\" onclick=\"delete_merchant('$merchant->id')\"><i class=\"fa fa-trash\"></i></button>
                     <form method=\"POST\" action=\"" . route('merchants.destroy', $merchant->id) . "\" id=\"delete-$merchant->id\">
                       <input type='hidden' name='_token' value='" . csrf_token() . "'>
                       <input type='hidden' name='_method' value='delete'>
                     </form>";
                }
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
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CreateMerchant $request)
    {
        Merchant::create([
            'name' => $request->name,
            'shop_name' => $request->shop_name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'phone' => $request->phone,
            'address' => $request->address,
            'state_id' => $request->state_id,
            'city_id' => $request->city_id,
        ]);

        session()->flash('success', trans('record created successfully'));

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function show($id)
    {
        calculate_merchant_balance([$id]);
        $merchant = Merchant::findOrFail($id);
        $statuses = Order::getStatuses();
        $states = State::all();
        $orders_id = DB::table('orders')
            ->rightJoin('order_products', 'orders.id', '=', 'order_products.order_id')
              ->join('inventories', function ($join) use ($id) {
                $join->on('order_products.product_id', '=', 'inventories.id')
                    ->where('inventories.merchant_id', '=', $id);
            })
            ->select('orders.id')
            ->get()
            ->pluck('id');
        $orders = Order::whereIn('id',  $orders_id->toArray())->orderBy('id', 'desc')->get();


        $total_orders = DB::table('orders')
            ->rightJoin('order_products', 'orders.id', '=', 'order_products.order_id')
            ->join('products', function ($join) use ($id) {
                $join->on('order_products.product_id', '=', 'products.id')
                    ->where('products.merchant_id', '=', $id);
            })->count();
        $confirmed_orders = DB::table('orders')
            ->rightJoin('order_products', 'orders.id', '=', 'order_products.order_id')
            ->join('products', function ($join) use ($id) {
                $join->on('order_products.product_id', '=', 'products.id')
                    ->where('products.merchant_id', '=', $id);
            })->whereIn('status', [5])->count();
        $pending_orders = DB::table('orders')
            ->rightJoin('order_products', 'orders.id', '=', 'order_products.order_id')
            ->join('products', function ($join) use ($id) {
                $join->on('order_products.product_id', '=', 'products.id')
                    ->where('products.merchant_id', '=', $id);
            })->whereIn('status', [1])->count();
        $hold_orders  = DB::table('orders')
            ->rightJoin('order_products', 'orders.id', '=', 'order_products.order_id')
            ->join('products', function ($join) use ($id) {
                $join->on('order_products.product_id', '=', 'products.id')
                    ->where('products.merchant_id', '=', $id);
            })->whereIn('status', [4])->count();
        $delivered_orders  = DB::table('orders')
            ->rightJoin('order_products', 'orders.id', '=', 'order_products.order_id')
            ->join('products', function ($join) use ($id) {
                $join->on('order_products.product_id', '=', 'products.id')
                    ->where('products.merchant_id', '=', $id);
            })->whereIn('status', [3])->count();
        $price_being_received_orders  = DB::table('orders')
            ->rightJoin('order_products', 'orders.id', '=', 'order_products.order_id')
            ->join('products', function ($join) use ($id) {
                $join->on('order_products.product_id', '=', 'products.id')
                    ->where('products.merchant_id', '=', $id);
            })->whereIn('status', [7])->count();
        $canceled_orders  = DB::table('orders')
            ->rightJoin('order_products', 'orders.id', '=', 'order_products.order_id')
            ->join('products', function ($join) use ($id) {
                $join->on('order_products.product_id', '=', 'products.id')
                    ->where('products.merchant_id', '=', $id);
            })->whereIn('status', [2])->count();
        $sending_orders  = DB::table('orders')
            ->rightJoin('order_products', 'orders.id', '=', 'order_products.order_id')
            ->join('products', function ($join) use ($id) {
                $join->on('order_products.product_id', '=', 'products.id')
                    ->where('products.merchant_id', '=', $id);
            })->whereIn('status', [6])->count();

        $confirmed_profit = $merchant->confirmed_balance;
        $paid_profit = $merchant->paid_balance;
        $pending_profit = $merchant->hold_balance;
        $total_commission = $merchant->total_balance;



        // $pending_orders = Order::where('merchant_id',$id)->where('status',1)->count();
        // $canceled_orders = Order::where('merchant_id',$id)->where('status',2)->count();
        // $delivered_orders = Order::where('merchant_id',$id)->where('status',3)->count();
        // $hold_orders = Order::where('merchant_id',$id)->where('status',4)->count();
        // $confirmed_orders = Order::where('merchant_id',$id)->where('status',5)->count();
        // $sending_orders = Order::where('merchant_id',$id)->where('status',6)->count();
        // $price_being_received_orders = Order::where('merchant_id',$id)->where('status',7)->count();
        // //statistics
        // $orders = Order::where('merchant_id',$id)->get();
        // $total_orders = count($orders);
        //calculate total payments
        $total_payments = 0;
        // $total_commission = 0;
        // foreach($orders as $order)
        // {
        //     $total_payments+= $order['total'];
        //     $total_commission+=$order['commission'];
        // }

        return view('admin.pages.merchants.show', compact(
            'orders',
            'merchant',
            'statuses',
            'states',
            'pending_orders',
            'canceled_orders',
            'delivered_orders',
            'hold_orders',
            'confirmed_orders',
            'sending_orders',
            'price_being_received_orders',
            'total_orders',
            'total_payments',
            'total_commission'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateMerchant $request, $id)
    {
        if (!$request->has('area_id')) {
            $request->merge(['area_id' => null]);
        }
        $merchant = Merchant::findOrFail($id);
        $merchant->update($request->except('_method', '_token', 'password'));

        if ($request->has('password') && $request->password != null) {
            $merchant->password = bcrypt($request->password);
            $merchant->save();
        }

        session()->flash('success', trans('record updated successfully'));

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

        Merchant::where('id', $id)->delete();
        session()->flash('success', trans('record deleted successfully'));
        return redirect()->back();
    }

    public function changeStatus($id)
    {
        $this->authorize('edit_merchant');

        $merchants = Merchant::findOrFail($id);

        $merchants->active = !$merchants->active;

        $merchants->save();

        session()->flash('success', trans('record updated successfully'));

        return response()->json(true);
    }

    public function getAllMerchants(Request $request)
    {
        $merchants = Merchant::where('name', 'like', '%' . $request->term . '%')->take(5)->get();

        return $merchants;
    }

    public function getMerchant($id)
    {
        $merchants = Merchant::find($id);

        return response()->json($merchants);
    }


    public function secretLogin(Request $request, $id)
    {
        session(['secretUrl' => URL::previous()]);

        $merchant = Merchant::where('id', $id)->first();
        Auth::guard('merchant')->login($merchant);

        return redirect()->route('merchant.merchant.dashboard')->with('doneMessage', 'Secret Login successfully.');
    }
}
