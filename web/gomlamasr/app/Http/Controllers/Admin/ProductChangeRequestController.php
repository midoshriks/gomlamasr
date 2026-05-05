<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductChangeRequest;

class ProductChangeRequestController extends Controller
{
    /**
    * assign roles
    */
    public function __construct()
    {
        $this->middleware('can:view_product_change_request',     ['only' => ['index', 'show']]);
        $this->middleware('can:create_product_change_request',   ['only' => ['create', 'store']]);
        $this->middleware('can:edit_product_change_request',     ['only' => ['edit', 'update']]);
        $this->middleware('can:delete_product_change_request',   ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $product_change_requests=ProductChangeRequest::with(['merchant' , 'product'])->orderBy('id','desc')->get();
        
        // Make all records have seen
        // ProductChangeRequest::where('seen','0')->update(['seen'=>1]);

        return view('admin.pages.product_change_request.index',compact('product_change_requests'));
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
        $product_change_request = ProductChangeRequest::with(['merchant' , 'product'])->where('id',$id)->firstOrFail();
        
        // Make record have seen
        ProductChangeRequest::where('id',$id)->where('seen','0')->update(['seen'=>1]);

        return view('admin.pages.product_change_request.show',compact('product_change_request'));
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
        ProductChangeRequest::where('id',$id)->update([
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
        ProductChangeRequest::where('id',$id)->delete();

        session()->flash('Success','Support deleted successfully');

        return redirect()->back();
    }
}
