<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Category;
use App\Models\CategoryBrand;
use App\Models\Image;
use Illuminate\Support\Str;

class BrandsController extends Controller
{
    /**
     * assign roles
     */
    public function __construct()
    {
        $this->middleware('can:view_brand',     ['only' => ['index', 'show']]);
        $this->middleware('can:create_brand',   ['only' => ['create', 'store']]);
        $this->middleware('can:edit_brand',     ['only' => ['edit', 'update']]);
        $this->middleware('can:delete_brand',   ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $brands=Brand::with(['categories','image:name,imageable_id'])->get();
        $categories=Category::active()->get();
        return view('admin.pages.brands.index',compact('brands','categories'));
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
        $brand=Brand::create($request->except('category_id','image'));

        Brand::where('id',$brand->id)->update(['slug'=>Str::slug($brand->name_en)]);

        foreach($request->category_id as $category)
        {
            $brand_category=new CategoryBrand;
            $brand_category->brand_id=$brand->id;
            $brand_category->category_id=$category;
            $brand_category->save();
        }

        if($request->has('image'))
        {
            $image=$request->file('image');
            $extension=$image->getClientOriginalExtension();
            $name=time().Str::random(4).'.'.$extension;
            Image::create([
                'imageable_id'=>$brand->id,
                'imageable_type'=>'App\Models\Brand',
                'name'=>$name
                ]);
            $image->move('uploads/brands',$name);
        }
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
        Brand::where('id',$id)->update($request->except('_method','_token','category_id','image'));
        CategoryBrand::where('brand_id',$id)->delete();
       
        foreach($request->category_id as $category)
        {
            $brand_category=new CategoryBrand;
            $brand_category->brand_id=$id;
            $brand_category->category_id=$category;
            $brand_category->save();
        }


        if($request->has('image'))
        {
            Image::where([['imageable_id',$id],['imageable_type','App\Models\Brand']])->delete();
            $image=$request->file('image');
            $extension=$image->getClientOriginalExtension();
            $name=time().Str::random(4).'.'.$extension;
            Image::create([
                'imageable_id'=>$id,
                'imageable_type'=>'App\Models\Brand',
                'name'=>$name
                ]);
            $image->move('uploads/brands',$name);
        }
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
        Brand::where('id',$id)->delete();
        session()->flash('success',trans('Record deleted successfully'));
        return redirect()->back();
    }

    public function getBrand($id)
    {
        $brand=Brand::find($id);
        return response()->json($brand);
    }

    public function changeStatus($id)
    {
        $brand=Brand::find($id);
        if($brand->active)
        {
            $brand->active=false;
            $brand->save();
        }
        else{
            $brand->active=true;
            $brand->save();
        }

        return response()->json(true);
    }

}
