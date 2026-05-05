<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Front\UserUpdateRequest;
use App\Http\Requests\Front\PasswordUpdateRequest;
// use App\Http\Requests\Front\OrderOwnerRequest;  
use App\Models\State;
use App\Models\City;
use App\Models\Merchant;
// use App\Models\Product;
// use App\Models\Order;
// use App\Models\Payment;
// use App\Models\Page;
// use App\Models\Support;
// use App\Models\PaymentRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{

    public function index()
    {
        $states=State::get();

        return view('merchant.pages.account.account',compact('states'));
    }

 
    public function account_update(UserUpdateRequest $request)
    {
        Merchant::where('id',Auth::guard('merchant')->user()->id)->update($request->except('_token','_method','photo'));
        if($request->hasFile('photo'))
        {
            $photo=$request->file('photo');
            $name=time().Str::random(4).'.'.$photo->getClientOriginalExtension();
            
            $photo->move('uploads/users',$name);
            
            Merchant::where('id',Auth::user()->id)->update([
                'photo'=>$name
            ]);
        }
        session()->flash('success',trans('account updated successfully'));
        return redirect()->back();
    }

    public function change_password()
    {
        return view('front.pages.account.change_password');
    }

    public function password_update(PasswordUpdateRequest $request)
    {
        $user=Merchant::find(Auth::user()->id);
        if(Hash::check($request->old_password,$user->password))
        {
            Merchant::where('id',Auth::user()->id)->update([
                'password'=>bcrypt($request->password)
            ]);
    
            session()->flash('success',trans('password updated successfully'));
    
        }
        else{

            session()->flash('failed',trans('wrong old password'));

        }

        return redirect()->back();

       
    }


    public function email_exist(Request $request)
    {
        $count=Merchant::where('email',$request->email)->count();
        ($count)?$exist=true:$exist=false;
        return response()->json($exist);
    }

}

