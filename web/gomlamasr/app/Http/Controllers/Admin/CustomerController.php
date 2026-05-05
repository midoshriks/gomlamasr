<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Customer;
use App\Models\State;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     $customers = Customer::with(['state', 'city'])
    //         ->withCount('orders')
    //         ->orderBy('id', 'desc')
    //         ->get();
    //     $states = State::all();
    //     return view('admin.pages.customers.index', compact('customers', 'states'));
    // }

    public function index()
    {
        $states = State::all();
        return view('admin.pages.customers.index', compact('states'));
    }

    public function list(Request $request)
    {
        $limit = $request->input('length', 20);  // default 20
        $start = $request->input('start', 0);    // default 0
        $dir   = in_array($request->input('order.0.dir'), ['asc', 'desc'])
            ? $request->input('order.0.dir')
            : 'desc';

        $q      = $request->input('find_q');
        $state  = $request->input('state');
        $status = $request->input('status');

        $customers = Customer::with(['state', 'city'])->withCount('orders');

        if ($q != "") {
            $customers->where(function ($query) use ($q) {
                $query->where('name',  'LIKE', "%{$q}%")
                    ->orWhere('phone', 'LIKE', "%{$q}%")
                    ->orWhere('email', $q);
            });
        }

        if ($state != "") {
            $customers->where('state_id', $state);
        }

        if ($status != "") {
            $customers->where('active', $status);
        }

        $totalData     = $customers->count();
        $totalFiltered = $totalData;

        $customers = $customers->offset($start)
            ->limit($limit)
            ->orderBy('id', $dir)
            ->get();

        $data = [];
        $x = $start + 1;

        foreach ($customers as $customer) {
            $phone = "";
            if ($customer->phone) {
                $whatsAppUrl = "https://api.whatsapp.com/send?phone=+2{$customer->phone}&text=مرحبا من موقع جملة مصر";
                $phone .= "<dl><dt><i class='fa fa-phone text-success'></i></dt><dd><a href='tel:{$customer->phone}'>{$customer->phone}</a></dd></dl>";
                $phone .= "<dl><dt><i class='fa fa-whatsapp text-success'></i></dt><dd><a target='_blank' class='btn whatsApp' href='{$whatsAppUrl}'><i class='fa fa-whatsapp'></i></a></dd></dl>";
            }

            $customer_data = "
            <dl><dt><i class='fa fa-user text-success'></i></dt><dd><strong>{$customer->name}</strong></dd></dl>
            {$phone}
            <dl><dt><i class='fa fa-envelope-o text-success'></i></dt><dd>{$customer->email}</dd></dl>
            <dl><dt><i class='fa fa-map-marker text-success'></i></dt><dd>" . optional($customer->state)->name . "</dd></dl>
        ";

            $summaryCal = $customer->getTotalCalOrders();

            $status_toggle = "<label class='switch'>
            <input type='checkbox' " . ($customer->active ? 'checked' : '') . " onclick=\"changeStatus('{$customer->id}')\">
            <span class='slider round'></span>
        </label>";

            $actions = "
            <div class='actions text-center'>
                <a class='btn btn-primary btn-sm' href='" . route('customers.edit', $customer->id) . "'><i class='fa fa-edit'></i></a>
                <button class='btn btn-danger btn-sm' onclick=\"deleteCustomer('{$customer->id}')\"><i class='fa fa-trash'></i></button>
                <form method='POST' action='" . route('customers.destroy', $customer->id) . "' id='delete-{$customer->id}'>
                    <input type='hidden' name='_token' value='" . csrf_token() . "'>
                    <input type='hidden' name='_method' value='DELETE'>
                </form>
            </div>
        ";

            $data[] = [
                'i'          => $x,
                'id'         => $customer->id,
                'name'       => $customer_data,
                'orders'     => $customer->orders_count,
                'pending'    => "
                <span class='btn btn-info'>عدد الطلبات: {$summaryCal['count_pending']}</span><hr>
                <span class='btn btn-primary'>الإجمالي: {$summaryCal['pending']}</span>",
                'completed'  => "
                <span class='btn btn-info'>عدد الطلبات: {$summaryCal['count_completed']}</span><hr>
                <span class='btn btn-primary'>الإجمالي: {$summaryCal['completed']}</span>",
                'canceled'   => "
                <span class='btn btn-info'>عدد الطلبات: {$summaryCal['count_canceled']}</span><hr>
                <span class='btn btn-primary'>الإجمالي: {$summaryCal['canceled']}</span>",
                'status'     => $status_toggle,
                'actions'    => $actions,
            ];
            $x++;
        }

        echo json_encode([
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data,
        ]);
    }


    // public function index()
    // {
    //     $customers = Customer::orderBy('id', 'desc')->get();
      
    //     return view('admin.pages.customers.index', compact('customers'));
    // }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        $states = State::all();
        $cities = City::where('state_id', $customer->state_id)->get();
        return view('admin.pages.customers.edit', compact('customer', 'states', 'cities'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email,' . $id,
            'phone' => 'required|unique:customers,phone,' . $id,
        ]);

        $customer = Customer::findOrFail($id);
        $customer->update($request->except('_token', '_method'));

        session()->flash('success', 'تم تحديث بيانات العميل بنجاح');
        return redirect()->route('customers.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        $customer->delete();
        session()->flash('success', 'تم حذف العميل بنجاح');
        return redirect()->route('customers.index');
    }

    public function changeStatus($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->active = !$customer->active;
        $customer->save();
        return response()->json(true);
    }
}
