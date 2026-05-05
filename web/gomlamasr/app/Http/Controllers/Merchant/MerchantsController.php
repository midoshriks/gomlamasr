<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Merchant;
use App\Models\Role;
use App\Models\MerchantRole;
use App\Models\Permission;

class MerchantsController extends Controller
{

    /**
     * assign roles
     */
    public function __construct()
    {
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
    public function index()
    {
       $merchants=Merchant::where('id','!=',1)->where('id','!=',auth()->guard('merchant')->user()->id)->get();

       return view('merchant.pages.merchants.index',compact('merchants'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $roles=Role::all();

        return view('merchant.pages.merchants.create',compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'username'=>'required|unique:merchants'
        ]);

        //create new user
        $user=new Merchant;
        $user->username=$request->username;
        $user->password=bcrypt($request->password);
        $user->save();

        //assign roles to user
        if($request->has('roles'))
        {
            foreach($request['roles'] as $role)
            {
                MerchantRole::firstOrCreate([
                    'merchant_id'=>$user['id'],
                    'role_id'=>$role
                ]);
                
            }
        }

        session()->flash('success',__('User created successfully'));

        return redirect()->route('merchants.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $merchant=Merchant::findOrFail($id);
        $roles=Role::all();

        if($merchant['id']==1)
        {
           return abort(504);
        }

        return view('merchant.pages.merchants.edit',compact('merchant','roles'));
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
        //create new user
        $user=Merchant::findOrFail($id);
        $user->username=$request->username;
        //optional updating password
        if(!empty($request['password']))
        {
            $user->password=bcrypt($request->password);
        }
        $user->save();

        //assign roles to user
        MerchantRole::where('merchant_id',$id)->delete();

        if($request->has('roles'))
        {
            foreach($request['roles'] as $role)
            {
                MerchantRole::firstOrCreate([
                    'merchant_id'=>$id,
                    'role_id'=>$role
                ]);

            }
        }

        session()->flash('success',__('Merchant updated successfully'));

        return redirect()->route('merchants.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $merchant=Merchant::findorFail($id);
        //delete assigned roles
        $merchant->roles()->delete();

        //delete merchant finally
        $merchant->delete();

        session()->flash('success',__('merchant deleted successfully'));

        return redirect()->route('merchants.index');
    }
}
