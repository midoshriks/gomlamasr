<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\State;
use App\Models\City;

class StatesController extends Controller
{
    /**
    * assign roles
    */
    public function __construct()
    {
        $this->middleware('can:view_state',     ['only' => ['index', 'show']]);
        $this->middleware('can:create_state',   ['only' => ['create', 'store']]);
        $this->middleware('can:edit_state',     ['only' => ['edit', 'update']]);
        $this->middleware('can:delete_state',   ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $states=State::all();

        return view('merchant.pages.shipping.states',compact('states'));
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
        $state=State::create($request->all());
        session()->flash('success',trans('Record created successfully'));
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
        $cities=City::Where('state_id',$id)->get();
        $state=State::findOrFail($id);
        return view('merchant.pages.shipping.cities',compact('cities','state'));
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
        State::where('id',$id)->update($request->except('_method','_token'));
        session()->flash('success',trans('Record updated successfully'));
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
        State::where('id',$id)->delete();
        session()->flash('success',trans('Record deleted successfully'));
        return redirect()->back();
    }

    public function getCities($id)
    {
        $cities=City::where('state_id',$id)->get();
        return response()->json($cities);
    }

    public function change_status($id)
    {
        $state=State::findOrFail($id);

        if($state['active'])
        {
            $state->update(['active'=>false]);
        }
        else{
            $state->update(['active'=>true]);
        }

        return 'yes';
    }
}
