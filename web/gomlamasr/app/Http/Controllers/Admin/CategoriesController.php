<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Models\Image;
use App\Models\Product;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
class CategoriesController extends Controller
{
     /**
     * assign roles
     */
    public function __construct()
    {
        $this->middleware('can:view_category',     ['only' => ['index', 'show']]);
        $this->middleware('can:create_category',   ['only' => ['create', 'store']]);
        $this->middleware('can:edit_category',     ['only' => ['edit', 'update']]);
        $this->middleware('can:delete_category',   ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $categories=Category::where('parent_id',0)->with('image:name,imageable_id')->get();
        return view('admin.pages.category.index',compact('categories'));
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
    public function store(CategoryRequest $request)
    {
        $category=Category::create($request->except('image'));
        $category->update(['slug'=>$this->check_slug(Str::slug($request->name_en))]);
        //image
        if($request->has('image'))
        {
            $image=$request->file('image');
            $extension=$image->getClientOriginalExtension();
            $name=time().Str::random(4).'.'.$extension;
            Image::create([
                'imageable_id'=>$category->id,
                'imageable_type'=>'App\Models\Category',
                'name'=>$name
                ]);
            $image->move('uploads/categories',$name);
        }
        //
        Session::flash('success','record created successfully');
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
        $category=Category::where('id',$id)->with('subCategories.image:name,imageable_id','image')->firstOrFail();
        return view('admin.pages.category.subcategories',compact('category'));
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
    public function update(CategoryRequest $request, $id)
    {
        Category::where('id',$id)->update($request->except('_token','_method','image'));
        Category::where('id',$id)->update(['slug'=>$this->check_slug(Str::slug($request->name_en),$id)]);
        //image
        if($request->has('image'))
        {
            Image::where([['imageable_id',$id],['imageable_type','App\Models\Category']])->delete();
            $image=$request->file('image');
            $extension=$image->getClientOriginalExtension();
            $name=time().Str::random(4).'.'.$extension;
            Image::create([
                'imageable_id'=>$id,
                'imageable_type'=>'App\Models\Category',
                'name'=>$name
                ]);
            $image->move('uploads/categories',$name);
        }
        //
        Session::flash('success',trans('recored updated successfully'));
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
        Category::where('id',$id)->delete();//delete category
        Category::where('parent_id',$id)->delete();//delete childs

        Session::flash('success',trans('recored deleted successfully'));
        return redirect()->back();
    }

    public function getCategory($id)
    {
        $category=Category::find($id);
        return response()->json($category);
    }

    public function changeStatus($id)
    {
        $category=Category::find($id);
        if($category->active)
        {
            $category->active=false;
            $category->save();
        }
        else{
            $category->active=true;
            $category->save();
        }

        return response()->json(true);

    }


    public function getSubcategoies($id)
    {
        if(isset($id))
        {
            $categories=Category::where('parent_id',$id)->get();
            return response()->json($categories);
        }
        else{
            return '';
        }
    }

    public function getProducts($id)
    {
        if(isset($id))
        {
            $products=Product::where('subcategory_id',$id)->get();
            return response()->json($products);
        }
        else{
            return '';
        }
    }

    public function check_slug($slug,$id=0)
    {
        while(Category::withTrashed()->where('slug',$slug)->where('id','!=',$id)->first())
        {
            $slug.=Str::random(4);
        }

        return $slug;
    }

}
