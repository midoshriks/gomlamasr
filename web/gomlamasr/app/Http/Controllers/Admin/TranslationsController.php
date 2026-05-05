<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TranslationsController extends Controller
{
    /**
    * assign roles
    */
    public function __construct()
    {
        $this->middleware('can:view_translation',     ['only' => ['index', 'show']]);
        $this->middleware('can:create_translation',   ['only' => ['create', 'store']]);
        $this->middleware('can:edit_translation',     ['only' => ['edit', 'update']]);
        $this->middleware('can:delete_translation',   ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $translations=file_get_contents(resource_path('lang/ar.json'));
        $translations=json_decode($translations);
        return view('admin.pages.translations.index',compact('translations'));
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
        $translations=file_get_contents(resource_path('lang/ar.json'));
        $translations=json_decode($translations);
        $translations->$id=$request->value;
        $translations=json_encode($translations,JSON_PRETTY_PRINT);
        file_put_contents(resource_path('lang/ar.json'),$translations);
        
        session()->flash(trans('Record updated successfully'));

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
        //
    }
}
