<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AdjustBalance;
use App\Models\Merchant;
use App\Models\User;

class AdjustBalanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $customer = $request->query('customer');
        $not_null = $customer == 'merchants' ? 'merchant_id'  : 'user_id';
        $adjustBalances = AdjustBalance::where($not_null, '!=', 0)->get();
        $customers = [];
        if ($customer == 'merchants') {
            $customers = Merchant::get();
        }
        if ($customer == 'users') {
            $customers = User::get();
        }
        return view('admin.pages.adjust_balance.index', compact('adjustBalances', 'customers'));
    }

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
        if ($request->customer_type == 'merchants') {
            $request->merge(['merchant_id' => $request->customer_id]);
        }
        if ($request->customer_type == 'users') {
            $request->merge(['user_id' => $request->customer_id]);
        }

        AdjustBalance::create($request->except(['customer_id', 'customer_type']));

        if ($request->customer_type == 'merchants') {
            calculate_merchant_balance([$request['customer_id']]);
        }
        if ($request->customer_type == 'users') {
            calculate_user_balance([$request['customer_id']]);
        }
        session()->flash('success', __('Record has saved successfully'));

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $adjustBalance = AdjustBalance::find($id);
        $customer = isset($adjustBalance['user']) ? 'user' : 'merchant';
        $customer_id = isset($adjustBalance['user']) ? $adjustBalance->user_id : $adjustBalance->merchant_id;
        $adjustBalance->delete();
        if ($customer == 'user') {
            calculate_user_balance([$customer_id]);
        }
        if ($customer == 'merchant') {
            calculate_merchant_balance([$customer_id]);
        }
        
        session()->flash('success', __('Record deleted successfully'));

        return redirect()->back();
    }
}
