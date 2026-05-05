<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\City;
class CitiesController extends Controller
{
    /**
     * assign roles
     */
    public function __construct()
    {
        $this->middleware('can:view_city',     ['only' => ['index', 'show']]);
        $this->middleware('can:create_city',   ['only' => ['create', 'store']]);
        $this->middleware('can:edit_city',     ['only' => ['edit', 'update']]);
        $this->middleware('can:delete_city',   ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
        City::create($request->all());
        session()->flash('success',trans('Record created successully'));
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
        $city = City::with(['areas', 'state'])->findOrFail($id);
        return view('admin.pages.shipping.areas', compact('city'));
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
        City::where('id',$id)->update($request->except('_method','_token'));
        session()->flash('success',trans('Record updated successully'));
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
        City::where('id',$id)->delete();
        session()->flash('success',trans('Record deleted successully'));
        return redirect()->back();
    }

    public function getCity($id)
    {
        $city=City::find($id);
        return response()->json($city);
    }

    public function change_status($id)
    {
        $city=City::findOrFail($id);

        if($city['active'])
        {
            $city->update(['active'=>false]);
        }
        else{
            $city->update(['active'=>true]);
        }

        return 'yes';
    }
}
