<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Support;

class SupportController extends Controller
{
    /**
    * assign roles
    */
    public function __construct()
    {
        $this->middleware('can:view_support',     ['only' => ['index', 'show']]);
        $this->middleware('can:create_support',   ['only' => ['create', 'store']]);
        $this->middleware('can:edit_support',     ['only' => ['edit', 'update']]);
        $this->middleware('can:delete_support',   ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
            $isNotSuperAdmin = !auth()->guard('admin')->user()->isSuperAdmin();
        if ($isNotSuperAdmin) {
            $admin_user = auth()->guard('admin')->user()->users->pluck('id')->toArray();
            $supports=Support::orderBy('id','desc')->whereIn('user_id', $admin_user)->get();
        }else{
            $supports=Support::orderBy('id','desc')->get();
        }

        return view('admin.pages.support.index',compact('supports'));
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $support=Support::with('order')->where('id',$id)->firstOrFail();
        
        return view('admin.pages.support.show',compact('support'));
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
        Support::where('id',$id)->update([
            'solution'=>$request['solution']
        ]);

        session()->flash('success',__('Support solution saved successfully'));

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
        Support::where('id',$id)->delete();

        session()->flash('Success','Support deleted successfully');

        return redirect()->back();
    }
}
