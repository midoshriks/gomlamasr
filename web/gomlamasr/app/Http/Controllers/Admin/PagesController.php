<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;
use Illuminate\Support\Str;

class PagesController extends Controller
{
    /**
     * assign roles
     */
    public function __construct()
    {
        $this->middleware('can:view_page',     ['only' => ['index', 'show']]);
        $this->middleware('can:create_page',   ['only' => ['create', 'store']]);
        $this->middleware('can:edit_page',     ['only' => ['edit', 'update']]);
        $this->middleware('can:delete_page',   ['only' => ['destroy']]);
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $pages=Page::all();
        return view('admin.pages.pages.index',compact('pages'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.pages.pages.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $page=Page::create($request->except('active'));
        Page::where('id',$page->id)->update(['slug'=>Str::slug($page->name_en)]);
        if($request->has('active'))
        {
            $page=Page::where('id',$page->id)->update(['active'=>true]);
        }
        else{
            $page=Page::where('id',$page->id)->update(['active'=>false]);
        }
        session()->flash('success',__('Record created successfully'));
        return redirect('admin/pages');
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
        $page=Page::find($id);
        return view('admin.pages.pages.edit',compact('page'));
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
        $page=Page::where('id',$id)->update($request->except('_method','_token','active'));
        Page::where('id',$id)->update(['slug'=>Str::slug($request->name_en)]);
        if($request->has('active'))
        {
            $page=Page::where('id',$id)->update(['active'=>true]);
        }
        else{
            $page=Page::where('id',$id)->update(['active'=>false]);
        }
        session()->flash('success',__('Record updated successfully'));
        return redirect('admin/pages');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Page::where('id',$id)->delete();
        session()->flash('success',__('Record deleted successfully'));
        return redirect()->back();
    }

    public function change_status($id)
    {
        $page=Page::find($id);

        if($page->active)
        {
            Page::where('id',$id)->update(['active'=>false]);
        }
        else{
            Page::where('id',$id)->update(['active'=>true]);
        }

        return response()->json(200);
    }
}
