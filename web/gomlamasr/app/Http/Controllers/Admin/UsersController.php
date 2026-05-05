<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\CreateUser;
use App\Http\Requests\UpdateUser;
use App\Models\User;
use App\Models\Order;
use App\Models\State;
use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class UsersController extends Controller
{
    /**
     * assign roles
     */
    public function __construct()
    {
        $this->middleware('can:view_user',     ['only' => ['index', 'show']]);
        $this->middleware('can:create_user',   ['only' => ['create', 'store']]);
        $this->middleware('can:edit_user',     ['only' => ['edit', 'updae']]);
        $this->middleware('can:delete_user',   ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function last_index()
    {
        $users = User::query();
        /* if admin has roles for custom users */
        if (Auth::guard('admin')->user()->users()->count() > 0) {
            $users_id = Auth::guard('admin')->user()->users()->select('user_id')->get()->pluck('user_id')->toArray();
            $users->whereIn('id', $users_id);
        }
        $users = $users->get();
        $states = State::all();
        return view('admin.pages.users.index', compact('users', 'states'));
    }

    public function index()
    {
        $states = State::all();
        $categories_show = Category::active()->where('parent_id', 0)->with('category_products')->get();
        return view("admin.pages.users.list", compact('states', 'categories_show'));
    }



    public function list(Request $request)
    {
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
        $store_active = $request->input('store_active');

        $users = User::with(['state'])->withCount('orders');

        /* if admin has roles for custom users */
        if (Auth::guard('admin')->user()->users()->count() > 0) {
            $users_id = Auth::guard('admin')->user()->users()->select('user_id')->get()->pluck('user_id')->toArray();
            $users->whereIn('id', $users_id);
        }


        if ($q != "") {
            DB::enableQueryLog();
            $users->where(function (Builder $query) use ($q) {
                return $query
                    ->where('name', 'LIKE', "%{$q}%")
                    ->orWhere('phone', 'LIKE', "%{$q}%")
                    ->orWhere('email', $q)
                    ->orWhere('id', $q)
                    ->orWhere('store_outlet', 'LIKE', "%{$q}%")
                    ->orWhere('pickup_points', 'LIKE', "%{$q}%")
                    ->orWhere('meta_title', 'LIKE', "%{$q}%")
                ;
            });
        }

        if ($state != "") {
            $users = $users->whereHas('state', function (Builder $query) use ($state) {
                $query->where('id', $state);
            });
        }

        if ($status != "") {
            $users = $users->where("active", '=', $status);
        }


        if ($store_active != "") {
            $users = $users->where("store_active", '=', $store_active);
        }

        // if ($find_date != "") {
        //     $users = $users->where("created_at",'>=' , Helper::dateForDB($find_date));
        // }

        $columns = array(
            1 => 'id',
            3 => 'active',
            4 => 'orders_count',
            5 => 'store_commission',
            6 => 'store_outlet',
            7 => 'store_active',
            8 => 'paid_balance',
            9 => 'total_sales',
            10 => 'total_balance',
        );
        $order = @$columns[$request->input('order.0.column')];
        if ($order == "") {
            $order = "id";
        }

        $totalData = $users->count();
        $totalFiltered = $totalData;
        //order, paginate
        $users = $users->offset($start)
            ->limit($limit)
            ->orderBy($order, $dir)
            ->orderBy("id", "desc")
            ->get();

        // dd($users);
        $data = array();
        if ($totalFiltered > 0) {
            $total = 0;
            $x = $start + 1;
            foreach ($users as $user) {

                $nestedData['i'] = "<div>" . $x . "</div>";
                $nestedData['id'] = "<div class=\"font-weight-bold text-center\">#" . $user->id . "</div>";
                $phone = "";
                if ($user->phone) {
                    $whatsAppUrl = "https://api.whatsapp.com/send?phone=+2" . $user->phone . "&text=" . __('Hello, I am talking to you from the Gomlamasr website') . "";
                    $phone = "
                    <dl><dt><i class='fa fa-phone text-success inline' aria-hidden='true'></i></dt><dd><a href='tel:$user->phone'>" . $user->phone . "</a></dd></dl>
                    <dl><dt><i class='fa fa-whatsapp text-success inline' aria-hidden='true'></i></dt><dd><a target='_blank' class='btn whatsApp' href='" . $whatsAppUrl . "'><i class='fa fa-whatsapp' aria-hidden='true'></i></a></dd></dl>
                    ";
                }
                $state_name = (optional($user->state)->name) ?  "<dl><dt><i class='fa fa-map-marker text-success inline' aria-hidden='true'></i></dt><dd>" . optional($user->state)->name . "</dd></dl>" : '';
                $user_data = "
                    <dl><dt><i class='fa fa-user text-success inline' aria-hidden='true'></i></dt><dd>" . $user->name . "</dd></dl>
                    $phone
                    <dl><dt><i class='fa fa-envelope-o text-success inline' aria-hidden='true'></i></dt><dd>" . $user->email . "</dd></dl>
                    $state_name
                    ";
                $nestedData['name']               = "<div class=\"font-weight-bold\">" . $user_data . "</div>";

                $current_date = new \DateTime("today");
                $expire_date = new \DateTime($user->expire_date);
                $checked = ($user->active  && (!$user->expire_date || $current_date < $expire_date)) ? 'checked' : '';
                if ($user->expire_date != null && $current_date > $expire_date) {
                    $user->active = 0;
                    $user->save();
                }
                $disabled = (Gate::allows('edit_user')) ? '' : 'disabled';
                $change_status = "<label class=\"switch\">
                                    <input type=\"checkbox\" name=\"active\" $checked $disabled onclick=\"change_status('$user->id')\">
                                    <span class=\"slider round\"></span>
                                </label>";
                $nestedData['change_status']      = "<div class=\"font-weight-bold text-center\">" .  $change_status . "</div>";

                $nestedData['orders_count']       = "<div class=\"font-weight-bold text-center\">" . $user->orders_count . "</div>";
                // $nestedData['email']              = "<div class=\"font-weight-bold text-center\">" . $user->email . "</div>";
                $nestedData['store_commission']   = "<div class=\"font-weight-bold text-center\">" . $user->store_commission . "</div>";
                // $nestedData['pickup_points']      = "<div class=\"font-weight-bold text-center\">" . $user->pickup_points . "</div>";
                $nestedData['store_outlet']       = "<div class=\"font-weight-bold text-center\">" . $user->store_outlet . "<br>" . date('d-m-Y', strtotime($user->created_at)) . "</div>";
                // $nestedData['meta_title']         = "<div class=\"font-weight-bold text-center\">" . $user->meta_title . "</div>";

                if ($user->store_active) {
                    $store_active = "<span class='text-success'>" . __('Active') . "</span>";
                } else {
                    $store_active = "<span class=\"text-danger\">" . __('Unactive') . "</span>";
                }

                $nestedData['store_active']       = "<div class=\"font-weight-bold text-center\">" . $store_active . "</div>";
                $nestedData['paid_balance']       = "<div class=\"font-weight-bold text-center\">" . $user->paid_balance . "</div>";
                $nestedData['total_sales']        = "<div class=\"font-weight-bold text-center\">" . formated_price($user->total_sales()) . "</div>";
                $nestedData['total_balance']      = "<div class=\"font-weight-bold text-center\">" . formated_price($user->total_balance) . "</div>";

                // @20250529 stopped
                // $checked_can_edit = ($user->can_edit == 1) ? 'checked' : '';
                // $disabled = (Gate::allows('edit_user')) ? '' : 'disabled';
                // $can_edit = "<label class=\"switch\">
                //                     <input type=\"checkbox\" name=\"can_edit\" $checked_can_edit $disabled onclick=\"can_edit('$user->id')\">
                //                     <span class=\"slider round\"></span>
                //                 </label>";
                // $nestedData['can_edit']      = "<div class=\"font-weight-bold text-center\">" .  $can_edit . "</div>";
                // @20250529

                $edit_btn = "";
                if (Gate::allows('edit_user')) {
                    $edit_btn .= "<a class=\"btn btn-sm btn-default\" href=\" " . route('user.secretLogin', $user->id) . " \" data-toggle=\"tooltip\" data-original-title=\" Secret Login\"><i class=\"fa fa-sign-in\" aria-hidden=\"true\"></i></a>";
                }
                $edit_btn .= "<a class=\"btn btn-info btn-sm\" href=\"" . route('users.show', $user->id) . " \"><i class=\"fa fa-eye\"></i></a>";
                if (Gate::allows('edit_user')) {
                    $edit_btn .= "<a class=\"btn btn-primary btn-sm\" href=\"" . route('users.edit', $user->id) . " \"><i class=\"fa fa-edit\"></i></a>";
                }
                if (Gate::allows('delete_user')) {
                    $edit_btn .= "<button type=\"button\" class=\"btn btn-danger btn-sm\" onclick=\"delete_user('$user->id')\"><i class=\"fa fa-trash\"></i></button>
                    <form method=\"POST\" action=\"" . route('users.destroy', $user->id) . "\" id=\"delete-$user->id\">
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
    public function store(CreateUser $request)
    {
        User::create([
            'name' => $request->name,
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
        $user = User::with('orders')->findOrFail($id);
        $statuses = Order::getStatuses();
        $states = State::all();
        //orders count
        $pending_orders = Order::where('user_id', $id)->where('status', 1)->count();
        $canceled_orders = Order::where('user_id', $id)->where('status', 2)->count();
        $delivered_orders = Order::where('user_id', $id)->where('status', 3)->count();
        $hold_orders = Order::where('user_id', $id)->where('status', 4)->count();
        $confirmed_orders = Order::where('user_id', $id)->where('status', 5)->count();
        $sending_orders = Order::where('user_id', $id)->where('status', 6)->count();
        $price_being_received_orders = Order::where('user_id', $id)->where('status', 7)->count();
        //statistics
        $orders = Order::where('user_id', $id)->get();
        $total_orders = count($orders);
        //calculate total payments
        $total_payments = 0;
        $total_commission = 0;
        foreach ($orders as $order) {
            $total_payments += $order['total'];
            $total_commission += $order['commission'];
        }

        return view('admin.pages.users.show', compact(
            'user',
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
        $user = User::findOrFail($id);
        $states = State::all();
        $categories_show = Category::active()->where('parent_id', 0)->with('category_products')->get();
        return view('admin.pages.users.form', compact('user', 'states', 'categories_show'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateUser $request, $id)
    {

        $user = User::findOrFail($id);
        $user->update($request->except('_method', '_token', 'password'));

        // Handle checkbox values properly
        $user->can_edit = $request->input('can_edit', 0);
        $user->areas_active = $request->input('areas_active', 0);

        if ($request->has('password') && $request->password != null) {
            $user->password = bcrypt($request->password);
        }

        if (!empty($request->categories_id)) {
            $user->categories()->sync($request->categories_id);
        } else {
            $user->categories()->sync([]);
        }

        $user->save();
        // dd($user, $user->can_edit);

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
        User::where('id', $id)->delete();
        session()->flash('success', trans('record deleted successfully'));
        return redirect()->back();
    }

    public function changeStatus($id)
    {
        $this->authorize('edit_user');
        $user = User::findOrFail($id);
        $user->active = !$user->active;
        $user->save();

        session()->flash('success', trans('record updated successfully'));

        return response()->json(true);
    }

    // @20250529
    public function canEdit($id)
    {
        $this->authorize('edit_user');
        $user = User::findOrFail($id);
        $user->can_edit = !$user->can_edit;
        $user->save();

        session()->flash('success', trans('record updated successfully'));

        return response()->json(true);
    }
    // @20250529

    public function getAllUsers(Request $request)
    {
        $users = User::where('name', 'like', '%' . $request->term . '%')
            ->take(5)->get();

        return $users;
    }

    public function getUser($id)
    {
        $user = User::with('categories')->find($id);

        return response()->json($user);
    }

    public function secretLogin(Request $request, $id)
    {
        session(['secretUrl' => URL::previous()]);

        $user = User::where('id', $id)->first();
        Auth::guard('web')->login($user);

        return redirect()->route('my_account')->with('doneMessage', 'Secret Login successfully.');
    }
}
