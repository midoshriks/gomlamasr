<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Role;
use App\Models\AdminRole;
use App\Models\Merchant;
use App\Models\Permission;
use App\Models\User;

class AdminsController extends Controller
{

    /**
     * assign roles
     */
    public function __construct()
    {
        $this->middleware('can:view_admin',     ['only' => ['index', 'show']]);
        $this->middleware('can:create_admin',   ['only' => ['create', 'store']]);
        $this->middleware('can:edit_admin',     ['only' => ['edit', 'updae']]);
        $this->middleware('can:delete_admin',   ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       $admins=Admin::with('roles.role')->where('id','!=',1)->where('id','!=',auth()->guard('admin')->user()->id)->get();
// dd( $admins[0]->roles);
       return view('admin.pages.admins.index',compact('admins'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $roles=Role::all();
        $users = User::all();
        $merchants = Merchant::all();

        return view('admin.pages.admins.create',compact('roles' , 'users' , 'merchants'));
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
            'username'=>'required|unique:admins'
        ]);

        //create new user
        $user=new Admin;
        $user->username=$request->username;
        $user->password=bcrypt($request->password);
        $user->save();

        //assign roles to user
        if($request->has('roles'))
        {
            foreach($request['roles'] as $role)
            {
                AdminRole::firstOrCreate([
                    'admin_id'=>$user['id'],
                    'role_id'=>$role
                ]);

            }
        }

        if(!empty($request->users_id)){
            $user->users()->sync($request->users_id);
            $user->save();
        }

        if(!empty($request->merchants_id)){
            $user->merchants()->sync($request->merchants_id);
            $user->save();
        }


        session()->flash('success',__('User created successfully'));

        return redirect()->route('admins.index');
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
        $admin=Admin::with('roles')->findOrFail($id);
        $roles=Role::all();
        $users = User::all();
        $merchants = Merchant::all();

        if($admin['id']==1)
        {
           return abort(504);
        }
        // dd($admin['roles']);
        return view('admin.pages.admins.edit',compact('admin','roles' , 'users' , 'merchants'));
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
        // dd($request->all());
        //create new user
        $user=Admin::findOrFail($id);
        $user->username=$request->username;
        //optional updating password
        if(!empty($request['password']))
        {
            $user->password=bcrypt($request->password);
        }
        $user->save();

        //assign roles to user
        AdminRole::where('admin_id',$id)->delete();

        if($request->has('roles'))
        {
            foreach($request['roles'] as $role)
            {
                AdminRole::firstOrCreate([
                    'admin_id'=>$id,
                    'role_id'=>$role
                ]);
            }
        }

        if(!empty($request->users_id)){
            $user->users()->sync($request->users_id);
            $user->save();
        }else{
            $user->users()->detach();
        }

        if(!empty($request->merchants_id)){
            $user->merchants()->sync($request->merchants_id);
            $user->save();
        }else{
            $user->merchants()->detach();
        }


        session()->flash('success',__('Admin updated successfully'));

        return redirect()->route('admins.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $admin=Admin::findorFail($id);
        //delete assigned roles
        $admin->roles()->delete();

        //delete admin finally
        $admin->delete();

        session()->flash('success',__('admin deleted successfully'));

        return redirect()->route('admins.index');
    }
}
