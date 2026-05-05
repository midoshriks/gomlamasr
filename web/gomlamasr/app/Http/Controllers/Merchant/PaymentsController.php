<?php

namespace App\Http\Controllers\Merchant;

use App\Models\User;
use App\Models\Payment;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\PaymentRequest;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\AdjustBalance;
use Illuminate\Support\Facades\Auth;
use App\Models\MerchantPaymentMethod;

class PaymentsController extends Controller
{
    /**
     * assign roles
     */
    public function __construct()
    {
        // $this->middleware('can:view_payment',     ['only' => ['index', 'show']]);
        // $this->middleware('can:create_payment',   ['only' => ['create', 'store']]);
        // $this->middleware('can:edit_payment',     ['only' => ['edit', 'update']]);
        // $this->middleware('can:delete_payment',   ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $payment_requests=PaymentRequest::with('user')->orderBy('id','desc')->get();

        $payment_requests = PaymentRequest::where('merchant_id', Auth::guard('merchant')->user()->id)->orderBy('id', 'desc')->paginate(10);

        calculate_merchant_balance([auth()->guard('merchant')->user()->id]);

        return view('merchant.pages.payments.index', compact('payment_requests'));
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
    public function store(Request $request) {}

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $payment_request = PaymentRequest::findOrFail($id);
        return view('merchant.pages.payments.show', compact('payment_request'));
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
    public function update(Request $request, $id) {}

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id) {}


    public function payment_request()
    {
        return view('merchant.pages.payments.payment_request');
    }


    public function payment_request_submit(Request $request)
    {


        $this->validate($request, [
            'payment_method_id' => 'required',
            'amount' => 'required',
        ]);


        // if (auth()->guard('merchant')->user()->total_balance < $request['amount']) {
        //     session()->flash('failed', __('Your balance is less than the requested amount'));

        //     return redirect()->back();
        // }

        $payment_request = PaymentRequest::create([
            'merchant_id' => auth()->guard('merchant')->user()->id,
            'payment_method_id' => $request['payment_method_id'],
            'amount' => $request['amount']
        ]);

        $merchantId = auth()->guard('merchant')->user()->id;
        $merchant = DB::table('merchant_users')->where('id', $merchantId)->update(['hold_balance' => $payment_request->amount]);
        calculate_merchant_balance([$merchantId]);

        // dd($payment_request, $merchant);

        $user_payment_method = MerchantPaymentMethod::create([
            'merchant_id' => auth()->guard('merchant')->user()->id,
            'name' => $request['name'],
            'bank_name' => $request['bank_name'],
            'account_number' => $request['account_number'],
            'phone_number' => $request['phone_number'],
            'id_card' => $request['id_card'],
            'payment_request_id' => $payment_request['id'],
        ]);

        // dd($user_payment_method);
        if ($request->hasFile('id_card')) {
            $card = $request->file('id_card');
            $name = time() . Str::random(4) . '.' . $card->getClientOriginalExtension();
            $card->move('uploads/cards', $name);
            $user_payment_method->update(['id_card' => $name]);
        }
        // dd($request->all());

        session()->flash('success', __('Payment request sent successfully'));

        return redirect()->route('merchant.payments.index');
    }

    public function details()
    {
        $adjustBalances = AdjustBalance::where('merchant_id',auth()->guard('merchant')->user()->id)->orderBy('id', 'desc')->get();
        return view('merchant.pages.payments.details', compact('adjustBalances'));
    }
}
