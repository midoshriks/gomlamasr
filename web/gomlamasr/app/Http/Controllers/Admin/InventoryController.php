<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Image;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Merchant;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Attribute;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\AttributeOption;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\ProductRequest;
use App\Models\AttributeInventory;
use App\Models\AttributeInventoryOption;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;
use Illuminate\Database\Eloquent\Builder;
use \App\Models\InventoryStockHistory;

class InventoryController extends Controller
{

    /**
     * assign roles
     */
    public function __construct()
    {
        $this->middleware('can:view_inventory',     ['only' => ['index', 'show']]);
        $this->middleware('can:create_inventory',   ['only' => ['create', 'store']]);
        $this->middleware('can:edit_inventory',     ['only' => ['edit', 'update']]);
        $this->middleware('can:delete_inventory',   ['only' => ['destroy']]);
        $this->middleware('can:export_inventory',   ['only' => ['last_index']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $merchants = Merchant::get();
        return view('admin.pages.inventories.list', compact('merchants'));
    }

    public function list(Request $request)
    {
        $isNotSuperAdmin = !auth()->guard('admin')->user()->isSuperAdmin();

        if ($isNotSuperAdmin) {
            $admin_merchant = auth()->guard('admin')->user()->merchants->pluck('id')->toArray();
        }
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
        $merchantId = $request->input('merchantId');
        $products = Inventory::with(['merchant']);

        if ($isNotSuperAdmin) {
            $products->whereIn("merchant_id", $admin_merchant);
        }

        if ($q != "") {
            $products = Inventory::whereHas('product', function (Builder $query) use ($q) {
                return $query
                    ->where('id', $q)
                    ->orWhere('name_ar', 'LIKE', "%{$q}%")
                    ->orWhere('name_en', 'LIKE', "%{$q}%")
                    ->orWhere('type', 'LIKE', "%{$q}%");
            })->orWhere('stock', 'LIKE', "%{$q}%")
                ->orWhere('provider', 'LIKE', "%{$q}%")
                ->orWhere('offer', 'LIKE', "%{$q}%");
        }
        if ($status != "") {
            $products = $products->where("active", '=', $status);
        }
        if ($storehouse != "") {
            $products = $products->where("storehouse", '=', $storehouse);
        }
        if ($merchantId != "") {
            $products = $products->where("merchant_id", '=', $merchantId);
        }

        $columns = array(
            1  => 'id',
            2  => 'name_ar',
            5  => 'type',
            6  => 'storehouse',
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
        $query = $products->orderBy($order, $dir);

        if (empty($merchantId)) {
            // Only apply pagination if merchantId is empty
            $query = $query->offset($start)
                ->limit($limit);
        }

        if (!empty($q) || !empty($status) || !empty($storehouse)) {
            // Only apply pagination if merchantId is empty
            $query = $query->offset($start)
                ->limit($limit);
        }

        $products = $query->get();

        // dd($products);
        $data = array();
        if ($totalFiltered > 0) {
            $total = 0;
            $x = $start + 1;
            foreach ($products as $product) {
                $nestedData['i'] = "<div>" . $x . "</div>";
                $nestedData['id'] = "<div class=\"font-weight-bold text-center\">#" . $product->id . "</div>";
                $nestedData['productId'] = "<div style=\"display:none;\" class=\"font-weight-bold text-center\">#" . $product->product->id . "</div>";

                $merchant = ($product->merchant) ? "<a href=\" " . route('merchants.show', $product->merchant['id']) . "\" class=\"btn btn-default\">
                                <i class=\"fa fa-eye\"></i>  " . optional($product->merchant)->name . "
                            </a>" : "";

                $nestedData['merchant'] = "<div class=\"text-center\">" . $merchant . "</div>";
                $nestedData['name_ar'] = "<div class=\"text-center\">" . $product->name . "</div>";
                $nestedData['serial_number'] = "<div class=\"text-center\">" . $product->serial_number . "</div>";
                $nestedData['type'] = "<div class=\"text-center\">" . $product->type . "</div>";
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
                $view_stock_btn = "<a class=\"btn btn-info btn-sm\" href=\"" . route('inventories.stock', $product->id) . "\" target=\"_blank\"><i class=\"fa fa-info\"></i></a>";
                $edit_btn .= "<div class='text-center actions'>" . $view_stock_btn . "</div>";

                $edit_btn .= "<a class=\"btn btn-primary btn-sm\" href=\"" . route('inventories.edit', $product->id) . "\"><i class=\"fa fa-edit\"></i></a>";
                $edit_btn .= "<button type=\"button\" class=\"btn btn-danger btn-sm\" onclick=\"delete_product('$product->id')\"><i class=\"fa fa-trash\"></i></button>
                 <form method=\"POST\" action=\"" . route('inventories.destroy', $product->id) . "\" id=\"delete-$product->id\">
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


    public function getInventory($id)
    {
        $product = Inventory::find($id);
        return response()->json($product);
    }


    public function getAllInventories(Request $request)
    {
        $q = $request->term;
        $products = Inventory::with('merchant')->whereHas('product', function (Builder $query) use ($q) {
            $query
                ->where('name_ar', 'LIKE', "%{$q}%")
                ->orWhere('name_en', 'LIKE', "%{$q}%");
        })->take(5)->get();
        return $products;
    }

    public function changeStatus($id, $clmn)
    {
        $product = Inventory::find($id);
        if ($product->$clmn) {
            $product->$clmn = false;
            $product->save();
        } else {
            $product->$clmn = true;
            $product->save();
        }
        return response()->json(true);
    }


    public function uploadImages(Request $request)
    {

        if ($request->has('file')) {
            $image = $request->file('file');
            $name = time() . Str::random(10) . "." . $image->getClientOriginalExtension();
            $image->move('uploads/inventories/', $name);
            // create image record
            $product_image = new Image;
            $product_image->name = $name;
            $product_image->imageable_type = 'App\Models\Inventory';

            $product_image->save();

            return response()->json($product_image->name);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Inventory $inventory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $categories = Category::active()->where('parent_id', 0)->get();
        $brands = Brand::get();
        $product = Inventory::where('id', $id)->with(['images', 'users' => function ($q) {
            $q->select('users.id');
        }])->firstOrFail();
        $users = User::all();
        $merchants = Merchant::all();
        $attributes = Attribute::all();
        $attribute_options = AttributeOption::all();
        return view('admin.pages.inventories.edit', compact('categories', 'brands', 'product', 'users', 'merchants', 'attributes', 'attribute_options'));
    }



    function stock(Request $request)
    {
        $product = Inventory::find($request->id);
        return view('admin.pages.inventories.stock_index', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // dd($request->all());
        $inventory = Inventory::find($id);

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
                'admin_id' => auth()->guard('admin')->user()->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $data = [];
        $data['merchant_id'] = $request->merchant_id;
        $data['storehouse'] = $request->storehouse;
        $data['stock'] = $requestedStock;
        $data['type_inventory'] = $request->type;
        $data['barcodes'] = $request->barcodes;
        $data['serial_number'] = $request->serial_number;
        $data['active'] = ($request->has('active')) ?  true :  false;
        $data['price'] = $request->price;
        $data['offer'] = $request->offer;
        $data['offer_limit'] = $request->offer_limit;
        $data['offer_end_date'] = $request->offer_end_date;
        $data['commission'] = $request->commission;
        $data['provider'] = $request->provider;
        $data['brand_id'] = $request->brand_id;
        $data['video_active'] = $request->has('video_active');

        Inventory::where('id', $id)->update($data);

        $inventory_attribute_array = $inventory->attributeswithTrash->pluck('id')->toArray();

        $request_attribute_id_array = collect($request->attribute)->pluck('attribute_inventory_id')->toArray();
        $inventory_diff_attribute_array = $inventory->attributes->pluck('attribute_inventory_id')->toArray();
        $difference_attributes = array_diff($inventory_diff_attribute_array, $request_attribute_id_array);

        $request_attribute_name_array = collect($request->attribute)->pluck('name_ar')->toArray();
        $inventory_attribute_name_array = $inventory->attributes->pluck('id')->toArray();
        $difference_name_attributes = array_diff($inventory_attribute_name_array, $request_attribute_name_array);


        if (!empty($request->attribute)) {
            foreach ($request->attribute as $rkey => $attribute) {
                $attribute_data = [];
                if ($attribute['status'] == 'insert') {
                    $attribute_created = Attribute::create([
                        'name_ar' => $attribute['name_ar']
                    ]);
                    $attribute['name_ar'] = $attribute_created->id;
                }
                $attribute_data['inventory_id'] = $inventory->id;
                $attribute_data['attribute_id'] = $attribute['name_ar'];

                if (!in_array($attribute['name_ar'],  $inventory_attribute_array)) {
                    $attribute_invnetory = \App\Models\AttributeInventory::create($attribute_data);
                } else {
                    $attribute_invnetory = \App\Models\AttributeInventory::where($attribute_data)->where('id', @$attribute['attribute_inventory_id'])->first();
                    if (!$attribute_invnetory) {
                        $attribute_invnetory = \App\Models\AttributeInventory::where($attribute_data)->first();
                        if (!$attribute_invnetory) {
                            $attribute_update_data['deleted_at'] = null;
                            \App\Models\AttributeInventory::withTrashed()->where($attribute_data)->update($attribute_update_data);
                            $attribute_invnetory = \App\Models\AttributeInventory::where($attribute_data)->first();
                        }
                    }
                }

                $original_attribute = \App\Models\Attribute::find($attribute['name_ar']);
                if (!empty($attribute['options'])) {
                    $request_attribute_option_id_array = collect($attribute['options'])->pluck('name_ar')->toArray();
                    $attribute_inventory_options = $original_attribute->attribute_inventory_options($attribute_invnetory->id)->pluck('pivot.attribute_option_id')->toArray();
                    $difference_options = array_diff($attribute_inventory_options, $request_attribute_option_id_array);

                    $delete_data = [];
                    $delete_data['attribute_inventory_id'] =  $attribute_invnetory->id;
                    $delete_data['attribute_id'] = $attribute['name_ar'];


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
                        $option_data['attribute_option_id'] = $option['name_ar'];

                        if (!in_array($option['name_ar'],  $attribute_inventory_options)) {
                            $option_data['stock'] = $option['stock'];
                            \App\Models\AttributeInventoryOption::create($option_data);
                        } else {
                            $update_data['stock'] = $option['stock'];
                            $update_data['deleted_at'] = null;
                            \App\Models\AttributeInventoryOption::withTrashed()->where($option_data)->update($update_data);
                        }
                    }
                    AttributeInventoryOption::where($delete_data)->whereIn('attribute_option_id', $difference_options)->delete();
                } else {
                    $attribute_inventory_option_ids = $original_attribute->attribute_inventory_options($attribute_invnetory->id)->pluck('attribute_inventory_option_id')->toArray();
                    AttributeInventoryOption::whereIn('id', $attribute_inventory_option_ids)->delete();
                }
            }
        }

        if (count($difference_attributes) > 0) {
            $attribute_inventories = AttributeInventory::whereIn('id', $difference_attributes)->get();
            foreach ($attribute_inventories as $key => $attribute_inventory) {
                $original_attribute = \App\Models\Attribute::find($attribute_inventory->attribute_id);
                $attribute_inventory_options = $original_attribute->attribute_inventory_options($attribute_inventory->id, True)->pluck('attribute_inventory_option_id')->toArray();
                AttributeInventoryOption::whereIn('id', $attribute_inventory_options)->delete();
                $attribute_inventory->delete();
            }
        }
        if (count($difference_name_attributes) > 0) {
            foreach ($difference_name_attributes as $key => $difference_name_attribute) {
                $attribute_inventory_name = AttributeInventory::where('inventory_id', $inventory->id)->where('attribute_id', $difference_name_attribute)->first();
                if ($attribute_inventory_name) {
                    $original_attribute = \App\Models\Attribute::find($attribute_inventory_name->attribute_id);
                    $attribute_inventory_name_options = $original_attribute->attribute_inventory_options($attribute_inventory_name->id, True)->pluck('attribute_inventory_option_id')->toArray();
                    AttributeInventoryOption::whereIn('id', $attribute_inventory_name_options)->delete();
                    $attribute_inventory_name->delete();
                }
            }
        }

        if (empty($request->users_id)) {
            $inventory->users()->detach();
            $inventory->private = 0;
            $inventory->save();
        } else {
            $inventory->users()->sync($request->users_id);
            $inventory->private = 1;
            $inventory->save();
        }

        Image::where([['imageable_id', $inventory->id], ['imageable_type', 'App\Models\Inventory']])->delete();

        if ($request->has('images')) {
            foreach ($request->images as $image) {
                Image::create(['imageable_id' => $id, 'imageable_type' => 'App\Models\Inventory', 'name' => $image]);
            }
        }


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
            $video = $request->file('video');
            $video_name = time() . '.' . $video->getClientOriginalExtension();
            $video_path = public_path('uploads/inventories/' . $inventory->video);
            $video->move('uploads/inventories/', $video_name);
            Inventory::where('id', $id)->update([
                'video' => $video_name
            ]);
        }
        Session::flash('success', 'record updated successfully');
        return redirect()->back();
    }




    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Inventory $inventory)
    {
        $inventory = Inventory::find($inventory->id);
        $inventory->users()->detach();
        $inventory->attributes()->detach();
        $inventory->images()->delete();
        $inventory->delete();
        Session::flash('success', 'record deleted successfully');
        return redirect()->back();
    }



    public function trash()
    {
        $inventories = Inventory::onlyTrashed()->notArchive()->with(['merchant'])->get();
        return view('admin.pages.inventories.trash', compact('inventories'));
    }


    public function archive(Request $request)
    {

        $inventory = Inventory::withTrashed()->find($request->query('id'));
        $inventory->archived_at = now();
        $inventory->save();
        Session::flash('success', 'record deleted successfully');
        return redirect()->back();
    }

    public function restore(Request $request)
    {

        $inventory = Inventory::withTrashed()->find($request->query('id'));
        $inventory->archived_at = null;
        $inventory->deleted_at = null;
        $inventory->save();
        Session::flash('success', 'record restored successfully');
        return redirect()->back();
    }

    public function import(Request $request)
    {
        $import = $request->file('file');
        $temp = explode(".", $_FILES["file"]["name"]);
        $newFilename = 'inventories_import' . '.' . end($temp);
        $import->move('import', $newFilename);
        $Filepath = public_path('import/inventories_import.xlsx');
        require_once(__DIR__ . '/../../../spreadsheet-reader-master/php-excel-reader/excel_reader2.php');
        require_once(__DIR__ . '/../../../spreadsheet-reader-master/SpreadsheetReader.php');


        date_default_timezone_set('UTC');
        $Spreadsheet = new \SpreadsheetReader($Filepath);

        try {
            $Spreadsheet = new \SpreadsheetReader($Filepath);

            $BaseMem = memory_get_usage();
            $Sheets = $Spreadsheet->Sheets();
            $new_inventories = [];
            $length = 10;

            foreach ($Sheets as $Index => $Name) {
                $Spreadsheet->ChangeSheet($Index);
                foreach ($Spreadsheet as $Key => $Row) {
                    if ($Row[0] && $Key > 1) {
                        $new_inventory = [];
                        $new_inventory['product_id'] = str_replace('#', '', $Row[1]);
                        $new_inventory['merchant_id'] = $request->merchantId;
                        $new_inventory['price'] = floatval(str_replace(['ج', ''], '', $Row[13]));
                        $new_inventory['stock'] = $Row[7];
                        $new_inventory['type_inventory'] = $Row[5];
                        $new_inventory['offer'] = floatval(str_replace(['ج', ''], '', $Row[14]));
                        $new_inventory['serial_number'] = $Row[4];
                        $new_inventory['storehouse'] = $Row[6] == "رئيسي" ? 'main' : 'private';
                        $new_inventory['InventoryID'] = $request->merchantId . $Row[1];
                        $new_inventory['active'] = @$Row[15] ?? 1;
                        $new_inventory['can_edit'] = @$Row[16] ?? 1;
                        $new_inventories[] = $new_inventory;
                        // dd($new_inventory);
                    }
                }
            }
            Inventory::insert($new_inventories);
            Session::flash('success', 'record created successfully');
            return redirect()->back();
        } catch (Exception $E) {
            echo $E->getMessage();
        }
    }
}
