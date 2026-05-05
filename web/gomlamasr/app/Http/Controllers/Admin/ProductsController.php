<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\ProductRequest;
use App\Models\Product;
use App\Models\Image;
use App\Models\Category;
use App\Models\Attribute;
use App\Models\AttributeOption;
use App\Models\Brand;
use App\Models\User;
use App\Models\Merchant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class ProductsController extends Controller
{
    /**
     * assign roles
     */
    public function __construct()
    {
        $this->middleware('can:view_product',     ['only' => ['index', 'show']]);
        $this->middleware('can:create_product',   ['only' => ['create', 'store']]);
        $this->middleware('can:edit_product',     ['only' => ['edit', 'update']]);
        $this->middleware('can:delete_product',   ['only' => ['destroy']]);
        $this->middleware('can:export_product',   ['only' => ['last_index']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function last_index()
    {
        // $products=Product::find(337);

        // dd($products  ,$products->selling_times());

        $products = Product::orderBy('id', 'desc')->with(['merchant']);
        /* if admin has roles for custom merchants */
        if (Auth::guard('admin')->user()->merchants()->count() > 0) {
            $merchants_id = Auth::guard('admin')->user()->merchants()->select('merchant_id')->get()->pluck('merchant_id')->toArray();
            $products = $products->merchant($merchants_id);
        }
        $products = $products->get();
        $categories = Category::where('parent_id', 0)->get();
        return view('admin.pages.products.index', compact('products', 'categories'));
    }

    public function index()
    {
        // $products=Product::orderBy('id','desc')->with(['merchant'])->get();
        // $categories=Category::where('parent_id',0)->get();
        return view('admin.pages.products.list');
    }


    public function list(Request $request)
    {
        // dd($request->input('order.0.column'));
        $limit = $request->input('length');
        $start = $request->input('start');
        $dir = $request->input('order.0.dir');

        Cookie::queue("user_documents_page_order", 3, 31104000);

        //search inputs
        $folder_id = $request->input('folder_id');
        \Session()->put('current_admin_temp_folder_id', $folder_id);

        $q = $request->input('find_q');
        $find_date = $request->input('find_date');
        $status = $request->input('status');
        $storehouse = $request->input('storehouse');

        // $merchants = Product::query();
        $products = Product::with(['merchant']);
        // DB::enableQueryLog();
        // ->leftJoin('orders', 'users.id', '=', 'orders.user_id');
        // $products->get();
        // dd(DB::getQueryLog());
        // DB::enableQueryLog();

        /* if admin has roles for custom merchants */
        if (Auth::guard('admin')->user()->merchants()->count() > 0) {
            $merchants_id = Auth::guard('admin')->user()->merchants()->select('merchant_id')->get()->pluck('merchant_id')->toArray();
            $products = $products->merchant($merchants_id);
        }

        if ($q != "") {
            $products = Product::with(['merchant'])
                ->where(function (Builder $query) use ($q) {
                    return $query
                        ->where('id', $q)
                        ->orWhere('name_ar', 'LIKE', "%{$q}%")
                        ->orWhere('name_en', 'LIKE', "%{$q}%")
                        ->orWhere('type', 'LIKE', "%{$q}%")
                        ->orWhere('stock', 'LIKE', "%{$q}%")
                        ->orWhere('provider', 'LIKE', "%{$q}%")
                        ->orWhere('offer', 'LIKE', "%{$q}%");
                })

                // ->orWhereHas('merchant', function (Builder $query) use ($q){
                //     $query->where('name', 'like', '%'.$q.'%')
                //           ->orWhere('shop_name', 'like', '%'.$q.'%')
                //           ->orWhere('email',$q)
                //           ->orWhere('phone',$q)
                //           ->orWhere('address', 'like', '%'.$q.'%')
                //           ;
                // })
            ;
            // $products->get();
        }
        // dd(  $q , DB::getQueryLog());
        // dd(  $q ,$products);


        if ($status != "") {
            $products = $products->where("active", '=', $status);
        }
        if ($storehouse != "") {
            $products = $products->where("storehouse", '=', $storehouse);
        }
        // if ($find_date != "") {
        //     $products = $products->where("created_at",'>=' , Helper::dateForDB($find_date));
        // }

        $columns = array(
            1  => 'id',
            2  => 'name_ar',
            5  => 'type',
            6  => 'storehouse',
            // 7  => 'total_stock',
            8  => 'stock',
            13 => 'provider',
            14 => 'price',
            15 => 'offer',
            16 => 'active',
        );
        $order = @$columns[$request->input('order.0.column')];
        if ($order == "") {
            $order = "id";
        }
        // dd($order);
        $totalData = $products->count();
        $totalFiltered = $totalData;
        //order, paginate
        $products = $products->offset($start)
            ->limit($limit)
            ->orderBy($order, $dir)
            // ->orderBy("id", "desc")
            ->get();

        // dd($products);
        $data = array();
        if ($totalFiltered > 0) {
            $total = 0;
            $x = $start + 1;
            foreach ($products as $product) {
                $nestedData['i'] = "<div>" . $x . "</div>";
                $nestedData['id'] = "<div class=\"font-weight-bold text-center\">#" . $product->id . "</div>";

                $merchant = ($product->merchant) ? "<a href=\" " . route('merchants.show', $product->merchant['id']) . "\" class=\"btn btn-default\">
                                <i class=\"fa fa-eye\"></i>  " . optional($product->merchant)->name . "
                            </a>" : "";

                $nestedData['merchant'] = "<div class=\"text-center\">" . $merchant . "</div>";
                $nestedData['name_ar'] = "<div class=\"text-center\">" . $product->name_ar . "</div>";
                $nestedData['category'] = "<div class=\"text-center\">" . @$product->category->name .' : ' . @$product->subcategory->name . "</div>";
                $nestedData['serial_number'] = "<div class=\"text-center\">" . $product->serial_number . "</div>";
                $nestedData['type'] = "<div class=\"text-center\">" . $product->type . "</div>";
                $nestedData['commission'] = "<div class=\"text-center\">" . (($product->commission_type == 'fixed') ? __('Fixed amount') : __('Percentage')) . " : " . $product->commission_value . "</div>";
                $nestedData['storehouse'] = "<div class=\"text-center\">" . __($product->storehouse) . "</div>";
                $nestedData['total_stock'] = "<div class=\"text-center\">" . $product->total_stock() . "</div>";
                $nestedData['stock'] = "<div class=\"text-center\">" . $product->stock . "</div>";
                $nestedData['selling_times'] = "<div class=\"text-center\">" . $product->selling_times() . "</div>";
                $nestedData['hold_times'] = "<div class=\"text-center\">" . $product->hold_times() . "</div>";
                $nestedData['pending_times'] = "<div class=\"text-center\">" . $product->pending_times() . "</div>";
                $nestedData['canceled_times'] = "<div class=\"text-center\">" . $product->canceled_times() . "</div>";
                $nestedData['provider'] = "<div class=\"text-center\">" . $product->provider . "</div>";
                $nestedData['price'] = "<div class=\"text-center\">" . formated_price($product->the_price()) . "</div>";
                $nestedData['offer'] = "<div class=\"text-center\">" . formated_price($product->offer) . "</div>";

                $checked = ($product->active) ? 'checked' : '';
                $change_status = "<label class=\"switch\">
                                    <input type=\"checkbox\" name=\"active\" $checked onclick=\"change_status('$product->id', 'active')\">
                                    <span class=\"slider round\"></span>
                                </label>";
                $nestedData['change_status']      = "<div class=\"font-weight-bold text-center\">" .  $change_status . "</div>";

                $checked_edit = ($product->can_edit) ? 'checked' : '';

                $can_edit = "<label class=\"switch\">
                <input type=\"checkbox\" name=\"can_edit\" $checked_edit onclick=\"change_status('$product->id', 'can_edit')\">
                <span class=\"slider round\"></span>
            </label>";
                $nestedData['can_edit']      = "<div class=\"font-weight-bold text-center\">" .  $can_edit . "</div>";

                $edit_btn = "";
                $edit_btn .= "<a class=\"btn btn-primary btn-sm\" href=\"" . route('products.edit', $product->id) . "\"><i class=\"fa fa-edit\"></i></a>";
                $edit_btn .= "<button type=\"button\" class=\"btn btn-danger btn-sm\" onclick=\"delete_product('$product->id')\"><i class=\"fa fa-trash\"></i></button>
                 <form method=\"POST\" action=\"" . route('products.destroy', $product->id) . "\" id=\"delete-$product->id\">
                   <input type='hidden' name='_token' value='" . csrf_token() . "'>
                   <input type='hidden' name='_method' value='delete'>
                 </form>";
                $nestedData['actions'] = "<div class='text-center actions'>" . $edit_btn . "</div>";

                $data[] = $nestedData;
                $x++;
            }
        }

        $statics = [];
        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
            "statics" => $statics
        );
        echo json_encode($json_data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // print(substr(number_format(time() ,0,'',''),4));
        // echo '<br>';
        // print(substr(number_format(time() ,0,'',''),4));
        // exit;
        $categories = Category::active()->where('parent_id', 0)->get();
        $brands = Brand::get();
        $users = User::all();
        $merchants = Merchant::all();

        return view('admin.pages.products.create', compact('categories', 'brands', 'users', 'merchants'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ProductRequest $request)
    {
        $product_data = [];
        $product_data['type'] = $request->type;
        $product_data['category_id'] = $request->category_id;
        $product_data['subcategory_id'] = $request->subcategory_id;
        $product_data['name_ar'] = $request->name_ar;
        $product_data['description_ar'] = $request->description_ar;
        $product_data['commission'] = $request->commission;
        $product_data['commission_value'] = $request->commission_value;
        $product_data['commission_type'] = $request->commission_type;
        $product_data['weight'] = $request->weight;
        $product_data['height'] = $request->height;
        $product_data['width'] = $request->width;
        $product_data['length'] = $request->length;
        $product = Product::create($product_data);
        ($request->has('active')) ? $product->active = true : $product->active = false;
        ($request->has('breakable')) ? $product->breakable = true : $product->breakable = false;
        $product->slug = $product->ProductID . '-' . Str::slug($request->name_en);
        $product->save();
        //video active

        $product->video_active = $request->has('video_active');
        $product->save();

        Session::flash('success', 'record created successfully');
        return redirect('admin/products');

        if (!empty($request->users_id)) {
            $product->users()->attach($request->users_id);
            $product->private = 1;
            $product->save();

            /* send notification for private users */
            $product->notification()->attach($request->users_id);
        } else {

            /* send notification for all users */
            $users = User::select('id')->get()->pluck('id');
            $product->notification()->attach($users);
            /* endnotification */
        }

        if ($request->has('images')) {
            foreach ($request->images as $image) {
                Image::where('name', $image)->update(['imageable_id' => $product->id]);
            }
        }

        //attributes
        if (!empty($request->attribute)) {
            foreach ($request->attribute as $attribute) {
                $new_attribute = Attribute::create([
                    'name_en' => $attribute['name_en'],
                    'name_ar' => $attribute['name_ar'],
                    'product_id' => $product->id,
                ]);

                if (!empty($attribute['options'])) {
                    foreach ($attribute['options'] as $option) {
                        $option = AttributeOption::create([
                            'name_en' => $option['name_en'],
                            'name_ar' => $option['name_ar'],
                            'attribute_id' => $new_attribute->id
                        ]);
                    }
                }
            }
        }


        //video
        if ($request->hasFile('video')) {
            $video = $request->file('video');
            $video_name = $video->getClientOriginalExtension();
            $video->move('uploads/products', $video_name);
            $product->update([
                'video' => $video_name
            ]);
        }

        Session::flash('success', 'record created successfully');
        return redirect('admin/products');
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
        $categories = Category::active()->where('parent_id', 0)->get();
        $brands = Brand::get();
        $product = Product::where('id', $id)->with(['images', 'users' => function ($q) {
            $q->select('users.id');
        }])->firstOrFail();
        $users = User::all();
        $merchants = Merchant::all();
        // dd($product->users->pluck('id'));
        // dd($product->new_price);
        return view('admin.pages.products.edit', compact('categories', 'brands', 'product', 'users', 'merchants'));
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
        Product::where('id', $id)->update($request->except('_token', '_method', 'active', 'images', 'attribute', 'video', 'video_active', 'users_id', 'private', 'breakable'));
        $product = Product::with('attributes.options')->where('id', $id)->first();
        ($request->has('active')) ? $product->active = true : $product->active = false;
        ($request->has('breakable')) ? $product->breakable = true : $product->breakable = false;
        ($request->has('video_active')) ? $product->video_active = true : $product->video_active = false;
        $product->slug = $product->ProductID . '-' . Str::slug($request->name_en);
        $product->save();

        Image::where([['imageable_id', $product->id], ['imageable_type', 'App\Models\Product']])->delete();
        if ($request->has('images')) {
            foreach ($request->images as $image) {
                Image::create(['imageable_id' => $id, 'imageable_type' => 'App\Models\Product', 'name' => $image]);
            }
        }

        //video
        if ($request->hasFile('video')) {
            $video = $request->file('video');
            $video_name = $video->getClientOriginalExtension();
            $video->move('uploads/products', $video_name);
            Product::where('id', $id)->update([
                'video' => $video_name
            ]);
        }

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
        Product::where('id', $id)->delete();
        Session::flash('success', 'record deleted successfully');
        return redirect()->back();
    }

    public function changeStatus($id, $clmn)
    {
        $product = Product::find($id);
        if ($product->$clmn) {
            $product->$clmn = false;
            $product->save();
        } else {
            $product->$clmn = true;
            $product->save();
        }
        return response()->json(true);
    }

    public function getProduct($id)
    {
        $product = Product::find($id);
        return response()->json($product);
    }

    public function uploadImages(Request $request)
    {
        if ($request->has('file')) {
            $image = $request->file('file');
            $name = time() . Str::random(10) . "." . $image->getClientOriginalExtension();
            $image->move('uploads/products/', $name);
            // create image record
            $product_image = new Image;
            $product_image->name = $name;
            $product_image->imageable_type = 'App\Models\Product';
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


    public function import(Request $request)
    {
        $import = $request->file('file');
        $temp = explode(".", $_FILES["file"]["name"]);
        $newfilename = 'products_import' . '.' . end($temp);
        $import->move('public/import', $newfilename);
        $Filepath = public_path('import/products_import.xlsx');

        require_once(__DIR__ . '/../../../spreadsheet-reader-master/php-excel-reader/excel_reader2.php');
        require_once(__DIR__ . '/../../../spreadsheet-reader-master/SpreadsheetReader.php');


        date_default_timezone_set('UTC');
        $Spreadsheet = new \SpreadsheetReader($Filepath);

        try {
            $Spreadsheet = new \SpreadsheetReader($Filepath);

            $BaseMem = memory_get_usage();
            $Sheets = $Spreadsheet->Sheets();
            $new_products = [];
            $length = 10;

            foreach ($Sheets as $Index => $Name) {
                $Spreadsheet->ChangeSheet($Index);
                foreach ($Spreadsheet as $Key => $Row) {
                    if ($Row[0] && $Key > 0) {
                        $new_product = [];
                        $new_product['name_ar'] = $Row[0];
                        $new_product['name_en'] = $Row[0];
                        $new_product['slug'] =  substr(number_format(time(), 0, '', ''), 4) . '-' . substr(str_shuffle(str_repeat($x = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ', ceil($length / strlen($x)))), 1, $length);
                        $new_product['type'] = $Row[1];
                        $category = Category::where('name_ar', $Row[2])->where('parent_id', 0)->first();
                        $new_product['category_id'] = $category ? $category->id : 0;
                        $subcategory = Category::where(['name_ar' => $Row[3], 'parent_id' => $category->id])->first();
                        $new_product['subcategory_id'] =  $subcategory ? $subcategory->id : 0;
                        $new_product['description_ar'] = $Row[4];
                        $new_product['description_en'] = $Row[4];
                        $new_product['commission'] = $Row[5];
                        $new_product['weight'] = $Row[6];
                        $new_product['height'] = $Row[7];
                        $new_product['width'] = $Row[8];
                        $new_product['length'] = $Row[9];
                        $new_product['breakable'] = ($Row[10] == 'yes') ? 1 : 0;
                        $new_product['commission_type'] = $Row[11];
                        $new_product['commission_value'] = $Row[12];
                        $new_product['active'] = ($Row[13] == true) ? 1 : 0;
                        $new_product['created_at'] = now();
                        $new_product['updated_at'] = now();
                        $new_products[] = $new_product;
                    }
                }
            }
            Product::insert($new_products);
            Session::flash('success', 'record created successfully');
            return redirect()->back();
        } catch (Exception $E) {
            echo $E->getMessage();
        }
    }
}
