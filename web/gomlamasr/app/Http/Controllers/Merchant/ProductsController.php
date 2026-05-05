<?php

namespace App\Http\Controllers\Merchant;

use App\Models\User;
use App\Models\Image;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Category;
use App\Models\Attribute;
use App\Models\Inventory;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\AttributeOption;
use App\Models\ProductChangeRequest;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use Illuminate\Support\Facades\Session;
use App\Models\AttributeInventoryOption;
use \App\Models\InventoryStockHistory;

class ProductsController extends Controller
{
    /**
     * assign roles
     */
    public function __construct()
    {
        // $this->middleware('can:view_product',     ['only' => ['index', 'show']]);
        // $this->middleware('can:create_product',   ['only' => ['create', 'store']]);
        // $this->middleware('can:edit_product',     ['only' => ['edit', 'update']]);
        // $this->middleware('can:delete_product',   ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $inventories = auth()->guard('merchant')->user()->inventories;
        $categories = Category::where('parent_id', 0)->get();
        return view('merchant.pages.products.index', compact('inventories', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Category::active()->where('parent_id', 0)->get();
        $brands = Brand::get();
        $users = User::all();
        $attributes = Attribute::all();
        $attribute_options = AttributeOption::all();
        // dd($attributes);
        return view('merchant.pages.products.create', compact('categories', 'brands', 'users', 'attributes', 'attribute_options'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ProductRequest $request)
    // public function store(Request $request)
    {
        // dd($request->all());
        if (isset($request->product_selected) && $request->product_selected == true) {
            $this->selected($request);

            Session::flash('success', 'record created successfully');
            return redirect('merchant/products');
        }
        $length = 10;

        $product_data = [];
        $product_data['type'] = $request->type;
        $product_data['category_id'] = $request->category_id;
        $product_data['subcategory_id'] = $request->subcategory_id;
        $product_data['name_ar'] = $request->name_ar;
        $product_data['description_ar'] = $request->description_ar;
        $product_data['commission'] = $request->commission;
        $product_data['weight'] = $request->weight;
        $product_data['height'] = $request->height;
        $product_data['width'] = $request->width;
        $product_data['length'] = $request->length;
        $product = Product::create($product_data);
        //active
        // $product->active = ($request->has('active')) ? true : false;
        $product->breakable = ($request->has('breakable')) ? true : false;
        $product->slug =  substr(number_format(time(), 0, '', ''), 4) . '-' . substr(str_shuffle(str_repeat($x = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ', ceil($length / strlen($x)))), 1, $length);
        // $product->merchant_id = auth()->guard('merchant')->user()->id;
        $product->save();
        //video active
        // $product->video_active = $request->has('video_active');
        // do {
        //     $product_id = substr(number_format(time(), 0, '', ''), 4);
        //     $product->ProductID = $product_id;
        // } while (Product::where('ProductID', $product_id)->exists());

        $product->save();

        $request->merge(['product_id' => $product->id]);
        // dd($request->all());
        $this->selected($request);

        // dd('f');

        Session::flash('success', 'record created successfully');
        return redirect('merchant/products');

    }


    function selected(Request $request)
    {
        $product = Product::find($request->product_id);
        $data = [];
        $data['product_id'] = $product->id;
        $data['merchant_id'] = auth()->guard('merchant')->user()->id;
        $data['price'] = $request->price;
        $data['stock'] = $request->stock;
        // mido@20250528
        $data['type_inventory'] = $request->type;
        $data['offer'] = $request->offer;
        // 20250505
        $data['offer_limit'] = $request->offer_limit;
        $data['offer_end_date'] = $request->offer_end_date;
        $data['provider'] = $request->provider;
        $data['barcodes'] = $request->barcodes;
        $data['serial_number'] = $request->serial_number;
        $data['storehouse'] = $request->storehouse;
        $data['brand_id'] = $request->brand_id;
        $data['commission'] = $request->commission;
        $data['video_active'] = $request->has('video_active');
        $data['active'] = 0;
        $inventory = \App\Models\Inventory::create($data);
        do {
            $inventory_id = substr(number_format(time(), 0, '', ''), 4);
            $inventory->InventoryID = $inventory_id;
        } while (Inventory::where('InventoryID', $inventory_id)->exists());
        $inventory->save();

        // Create a record in InventoryStockHistory
        InventoryStockHistory::create([
            'inventory_id' => $inventory->id,
            'requested_stock' => $request->stock,
            'previews_stock' => 0,
            'quantity' => $request->stock,
            'type' => 'plus',
            'merchant_id' => auth()->guard('merchant')->user()->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);


        // dd($inventory);
        if (!empty($request->attribute)) {
            foreach ($request->attribute as $attribute) {
                $attribute_data = [];
                if ($attribute['status'] == 'insert') {
                    $attribute_created = Attribute::create([
                        'name_ar' => $attribute['name_ar']
                    ]);
                    $attribute['name_ar'] = $attribute_created->id;
                }
                $attribute_data['inventory_id'] = $inventory->id;
                $attribute_data['attribute_id'] = $attribute['name_ar'];
                $attribute_invnetory = \App\Models\AttributeInventory::create($attribute_data);

                if (!empty($attribute['options'])) {
                    foreach ($attribute['options'] as $option) {
                        $option_data = [];

                        if ($option['status'] == 'insert') {
                            $option_created = AttributeOption::create([
                                'name_ar' => $option['name_ar'],
                                'attribute_id' => $attribute['name_ar']
                            ]);
                            $option['name_ar'] = $option_created->id;
                        }

                        $option_data['attribute_inventory_id'] =  $attribute_invnetory->id;
                        $option_data['attribute_id'] = $attribute['name_ar'];
                        $option_data['stock'] = $option['stock'];
                        $option_data['attribute_option_id'] = $option['name_ar'];
                        \App\Models\AttributeInventoryOption::create($option_data);
                    }
                }
            }
        }


        if (!empty($request->users_id)) {
            $inventory->users()->attach($request->users_id);
            $inventory->private = 1;
            $inventory->save();
        }

        if ($request->has('images')) {
            foreach ($request->images as $image) {
                Image::where('name', $image)->update(['imageable_id' => $inventory->id]);
            }
        }


        // if ($request->hasFile('video')) {
        //     $video = $request->file('video');
        //     $video_name = $video->getClientOriginalExtension();
        //     $video->move('uploads/inventories/', $video_name);
        //     Inventory::where('id', $inventory->id)->update([
        //         'video' => $video_name
        //     ]);
        // }

        // @20250428

        if ($request->has('delete_video')) {
            $video_path = public_path('uploads/inventories/' . $inventory->video);
            if (file_exists($video_path)) {
                unlink($video_path);
            }
            Inventory::where('id', $id)->update([
                'video' => null
            ]);
            $inventory->video = null;
            $inventory->save();
            // dd('delete video');
        }


        if ($request->hasFile('video')) {

            // dd($request->file('video'));
            $video = $request->file('video');
            // $video_name = $video->getClientOriginalExtension();
            // تحديد اسم الملف
            $video_name = time() . '.' . $video->getClientOriginalExtension();

            $video_path = public_path('uploads/inventories/' . $inventory->video);
            $video->move('uploads/inventories/', $video_name);
            // dd($video_path, $video);
            Inventory::where('id', $id)->update([
                'video' => $video_name
            ]);
        }
        // @20250428

        // dd($request->all());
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
        // dd($id);

        $categories = Category::active()->where('parent_id', 0)->get();
        $brands = Brand::get();
        $inventory = Inventory::where('id', $id)->with('product.images')->firstOrFail();
        // dd($inventory);
        $product = $inventory->product;
        // $inventory = Inventory::where('id', $id)->with('images')->firstOrFail();
        // dd($inventory);
        $attributes = Attribute::all();
        $attribute_options = AttributeOption::all();
        $users = User::all();
        // dd($inventory);
        return view('merchant.pages.products.edit', compact('categories', 'brands', 'inventory', 'users', 'product', 'attributes', 'attribute_options'));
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



        $inventory = Inventory::find($id);


        // Check inventory stock and request stock if they are different
        $requestedStock = $request->stock;
        $previewsStock = $inventory->stock;

        if ($requestedStock != $previewsStock) {
            // Create a record in InventoryStockHistory
            InventoryStockHistory::create([
                'inventory_id' => $inventory->id,
                'requested_stock' => $requestedStock,
                'previews_stock' => $previewsStock,
                'quantity' => $requestedStock - $previewsStock,
                'type' => $requestedStock > $previewsStock ? 'plus' : 'sub',
                'merchant_id' => auth()->guard('merchant')->user()->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }


        $product = $inventory->product;
        $inventory->stock = $requestedStock;
        $inventory->price = $request->price;
        $inventory->offer = $request->offer;
        $inventory->commission = $request->commission;
        $inventory->offer_end_date = $request->offer_end_date;
        $inventory->offer_limit = $request->offer_limit;
        $inventory->type_inventory = $request->type;
        $inventory->video_active = $request->has('video_active');
        $inventory->save();

        //images
        Image::where([['imageable_id', $inventory->id], ['imageable_type', 'App\Models\Inventory']])->delete();
        if ($request->has('images')) {
            foreach ($request->images as $image) {
                Image::create(['imageable_id' => $inventory->id, 'imageable_type' => 'App\Models\Inventory', 'name' => $image]);
            }
        }

        //attributes   
        if (!empty($request->attribute)) {
            foreach ($request->attribute as $attribute) {
                if (!empty($attribute['options'])) {
                    foreach ($attribute['options'] as $option) {
                        $option = AttributeInventoryOption::updateOrCreate([
                            'id' => $option['option_id'],
                        ], [
                            'stock' => $option['stock']
                        ]);
                    }
                }
            }
        }


        //video

        // if ($request->hasFile('video')) {
        //     $video = $request->file('video');
        //     $video_name = $video->getClientOriginalExtension();
        //     $video->move('uploads/inventories/', $video_name);
        //     Inventory::where('id', $inventory->id)->update([
        //         'video' => $video_name
        //     ]);
        // }

        // @20250428

        if ($request->has('delete_video')) {
            $video_path = public_path('uploads/inventories/' . $inventory->video);
            if (file_exists($video_path)) {
                unlink($video_path);
            }
            Inventory::where('id', $id)->update([
                'video' => null
            ]);
            $inventory->video = null;
            $inventory->save();
            // dd('delete video');
        }


        if ($request->hasFile('video')) {

            // dd($request->file('video'));
            $video = $request->file('video');
            // $video_name = $video->getClientOriginalExtension();
            // تحديد اسم الملف
            $video_name = time() . '.' . $video->getClientOriginalExtension();

            $video_path = public_path('uploads/inventories/' . $inventory->video);
            $video->move('uploads/inventories/', $video_name);
            // dd($video_path, $video);
            Inventory::where('id', $id)->update([
                'video' => $video_name
            ]);
        }
        // @20250428


        Session::flash('success', 'record updated successfully');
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
        // @20250430
        $inventory = Inventory::find($id);
        // dd($inventory);
        $inventory->delete();
        // $product = Product::where('id', $id)->with('inventories')->first();
        // dd($product);
        // dd($product->inventories);
        // $product->inventories()->delete();
        // @20250430

        // Product::where('id', $id)->delete();
        Session::flash('success', 'record deleted successfully');
        return redirect()->back();
    }

    public function changeStatus($id)
    {
        $product = Product::find($id);
        if ($product->active) {
            $product->active = false;
            $product->save();
        } else {
            $product->active = true;
            $product->save();
        }
        return response()->json(true);
    }

    public function getProduct($id)
    {
        $product = Product::find($id);
        return response()->json($product);
    }

    public function uploadImages(Request $request, $inventory = null)
    {

        if ($request->has('file')) {
            $image = $request->file('file');
            $name = time() . Str::random(10) . "." . $image->getClientOriginalExtension();
            if (!$inventory)
                $image->move('uploads/products/', $name);
            else
                $image->move('uploads/inventories/', $name);
            // create image record
            $product_image = new Image;
            $product_image->name = $name;
            if (!$inventory)
                $product_image->imageable_type = 'App\Models\Product';
            else
                $product_image->imageable_type = 'App\Models\Inventory';

            $product_image->save();

            return response()->json($product_image->name);
        }
    }

    public function getAllProducts(Request $request)
    {
        $products = Product::where('name_ar', 'like', '%' . $request->term . '%')
            ->orWhere('name_en', 'like', '%' . $request->term . '%')
            ->take(5)->get();
        return $products;
    }



    /**
     * product change request .
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function product_change_request(Request $request)
    {
        // dd($request->all());
        $productChangeRequest = ProductChangeRequest::create($request->except('_token', 'image'));

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name = time() . Str::random(4) . '.' . $image->getClientOriginalExtension();

            $image->move('uploads/product_change_request', $name);

            $productChangeRequest->image = $name;
            $productChangeRequest->save();
        }

        Session::flash('success', 'record updated successfully');
        return redirect()->back();
    }

    function select(Request $request)
    {
        if (!$request->isMethod('post')) {
            $inventories = auth()->guard('merchant')->user()->inventories()->pluck('product_id');
            $products = Product::active()->whereNotIn('id', $inventories)->get();
            $categories = Category::active()->where('parent_id', 0)->get();
            return view('merchant.pages.products.select', compact('products', 'categories'));
        }
        $product = Product::find($request->product_id);
        $product['select'] = true;
        $categories = Category::active()->where('parent_id', 0)->get();
        $brands = Brand::get();
        // dd($request->all(), $product);
        $attributes = Attribute::all();
        $attribute_options = AttributeOption::all();
        $users = User::all();

        return view('merchant.pages.products.create', compact('categories', 'brands', 'users', 'product', 'attributes', 'attribute_options'));
    }
}
