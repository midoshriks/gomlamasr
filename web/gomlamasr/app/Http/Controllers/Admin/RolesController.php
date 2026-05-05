<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GroupPermission;
use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Permission;
use App\Models\RolePermission;
use Gate;

class RolesController extends Controller
{
    /**
     * assign roles
     */
    public function __construct()
    {
        $this->middleware('can:view_role',     ['only' => ['index', 'show']]);
        $this->middleware('can:create_role',   ['only' => ['create', 'store']]);
        $this->middleware('can:edit_role',     ['only' => ['edit', 'update']]);
        $this->middleware('can:delete_role',   ['only' => ['destroy']]);
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $roles = Role::all();

        // @20250509 mido shriks
        $roles = Role::where('id', '!=', 13)->get();
        // @20250509 mido shriks

        return view('admin.pages.roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        $group_permissions = GroupPermission::with('permissions')->get();

        return view('admin.pages.roles.create', compact('group_permissions'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $role = Role::create($request->except('_token', 'permissions'));

        if ($request->has('permissions')) {
            foreach ($request->permissions as $permission) {
                RolePermission::create([
                    'role_id' => $role['id'],
                    'permission_id' => $permission
                ]);
            }
        }

        session()->flash('success', __('Role created successfully'));

        return redirect()->route('roles.index');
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
        $role = Role::with('permissions')->findOrFail($id);
        $group_permissions = GroupPermission::with('permissions')->get();
        // dd($role->toArray());
        return view('admin.pages.roles.edit', compact('role', 'group_permissions'));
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
        Role::where('id', $id)->update($request->except('_token', '_method', 'permissions'));

        RolePermission::where('role_id', $id)->delete();

        if ($request->has('permissions')) {
            foreach ($request->permissions as $permission) {
                RolePermission::create([
                    'role_id' => $id,
                    'permission_id' => $permission
                ]);
            }
        }

        session()->flash('success', __('Role updated successfully'));

        return redirect()->route('roles.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $role = Role::findOrFail($id);

        $role->permissions()->delete();

        $role->delete();

        session()->flash('success', __('Role deleted successfully'));

        return redirect()->route('roles.index');
    }
}
