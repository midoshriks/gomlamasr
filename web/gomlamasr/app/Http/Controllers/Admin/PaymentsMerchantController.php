<?php

namespace App\Http\Controllers\Admin;

use App\Models\Payment;
use App\Models\Merchant;
use Illuminate\Http\Request;
use App\Models\PaymentRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\MerchantPaymentMethod;
use App\Models\AdjustBalance;

class PaymentsMerchantController extends Controller
{
    /**
     * assign roles
     */
    public function __construct()
    {
        $this->middleware('can:view_payment_merchant',     ['only' => ['index', 'show']]);
        $this->middleware('can:create_payment_merchant',   ['only' => ['create', 'store']]);
        $this->middleware('can:edit_payment_merchant',     ['only' => ['edit', 'update']]);
        $this->middleware('can:delete_payment_merchant',   ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // @20250508_mo2men
        $isNotSuperAdmin = !auth()->guard('admin')->user()->isSuperAdmin();

        if ($isNotSuperAdmin) {
            $admin_merchant = auth()->guard('admin')->user()->merchants->pluck('id')->toArray();
            $payment_requests = PaymentRequest::whereNotNull('merchant_id')->whereIn('merchant_id', $admin_merchant)->with('merchant')->orderBy('id', 'desc')->get();
        } else {
            $payment_requests = PaymentRequest::whereNotNull('merchant_id')->with('merchant')->orderBy('id', 'desc')->get();
        }


        // e@20250508_mo2men
        return view('admin.pages.payments_merchants.index', compact('payment_requests'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $merchant = Merchant::find($request->merchant_id);

        if ($merchant->total_balance >= $request->amount) {
            Payment::create($request->all());

            calculate_user_balance($merchant->id); //update user balance

            session()->flash('success', trans('Record created successfully'));
        } else {
            session()->flash('failed', trans('Merchant balance less than amount'));
        }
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
        $payment_request = PaymentRequest::with('merchant')->findOrFail($id);
        // dd($payment_request);
        return view('admin.pages.payments_merchants.show', compact('payment_request'));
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
    public function update(Request $request, $id)
    {

        $payment_request = PaymentRequest::where('id', $id)->firstOrFail();
        $merchant = Merchant::find($payment_request['merchant_id']);
        if ($payment_request['paid']) {
            $payment = Payment::where('payment_request_id', $payment_request['id'])->delete();

            $payment_request->update([
                'paid' => false
            ]);
        } else {
            if ($merchant['total_balance'] >= ($payment_request['amount'])) {
                $payment = Payment::create([
                    'payment_request_id' => $payment_request['id'],
                    'amount' => $payment_request['amount'],
                    'merchant_id' => $payment_request['merchant_id']
                ]);

                $payment_request->update([
                    'paid' => true,
                    'payment_id' => $payment['id']
                ]);
            } else {
                session()->flash('failed', __('Confirmed balance less than the requested amount'));
                return redirect()->back();
            }
        }

        calculate_merchant_balance([$payment_request['merchant_id']]);

        session()->flash('success', __('Payment updated successfully'));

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
        $payment_request = PaymentRequest::find($id);
        $merchant = Merchant::find($payment_request->merchant_id);

        PaymentRequest::where('id', $id)->delete();
        Payment::where('payment_request_id', $id)->delete();

        calculate_user_balance($merchant->id); //update user balance

        session()->flash('success', trans('Record deleted successfully'));
        return redirect()->back();
    }


    public function details($id)
    {
        $adjustBalances = AdjustBalance::where('merchant_id', $id)->orderBy('id', 'desc')->get();
        $merchant = Merchant::findOrFail($id);
        return view('admin.pages.payments_merchants.details', compact('adjustBalances', 'merchant'));
    }
}
