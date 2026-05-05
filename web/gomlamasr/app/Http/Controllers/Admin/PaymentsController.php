<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\PaymentRequest;
use App\Models\User;
use App\Models\AdjustBalance;

class PaymentsController extends Controller
{
    /**
     * assign roles
     */
    public function __construct()
    {
        $this->middleware('can:view_payment',     ['only' => ['index', 'show']]);
        $this->middleware('can:create_payment',   ['only' => ['create', 'store']]);
        $this->middleware('can:edit_payment',     ['only' => ['edit', 'update']]);
        $this->middleware('can:delete_payment',   ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $payment_requests = PaymentRequest::whereNotNull('user_id')->with('user')->orderBy('id', 'desc')->get();
        // @20250508_mo2men
        $isNotSuperAdmin = !auth()->guard('admin')->user()->isSuperAdmin();

        if ($isNotSuperAdmin) {
            $admin_user = auth()->guard('admin')->user()->users->pluck('id')->toArray();
            $payment_requests = PaymentRequest::whereNotNull('user_id')->whereIn('user_id', $admin_user)->with('merchant')->orderBy('id', 'desc')->get();
        } else {
            $payment_requests = PaymentRequest::whereNotNull('user_id')->with('merchant')->orderBy('id', 'desc')->get();
        }


        // e@20250508_mo2men
        return view('admin.pages.payments.index', compact('payment_requests'));
    }



    public function details($id)
    {
        $adjustBalances = AdjustBalance::where('user_id', $id)->orderBy('id', 'desc')->get();
        $user = User::find($id);
        return view('admin.pages.payments.details', compact('adjustBalances', 'user'));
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
        $user = User::find($request->user_id);

        if ($user->total_balance >= $request->amount) {
            Payment::create($request->all());

            calculate_user_balance($user->id); //update user balance

            session()->flash('success', trans('Record created successfully'));
        } else {
            session()->flash('failed', trans('User balance less than amount'));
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
        $payment_request = PaymentRequest::with('user')->findOrFail($id);
        // dd($payment_request);
        return view('admin.pages.payments.show', compact('payment_request'));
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
        $user = User::find($payment_request['user_id']);

        if ($payment_request['paid']) {
            $payment = Payment::where('payment_request_id', $payment_request['id'])->delete();

            $payment_request->update([
                'paid' => false
            ]);
        } else {
            if ($user['total_balance'] >= $payment_request['amount']) {
                $payment = Payment::create([
                    'payment_request_id' => $payment_request['id'],
                    'amount' => $payment_request['amount'],
                    'user_id' => $payment_request['user_id']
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

        calculate_user_balance($payment_request['user_id']);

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
        $user = User::find($payment_request->user_id);

        PaymentRequest::where('id', $id)->delete();
        Payment::where('payment_request_id', $id)->delete();

        calculate_user_balance($user->id); //update user balance

        session()->flash('success', trans('Record deleted successfully'));
        return redirect()->back();
    }
}
