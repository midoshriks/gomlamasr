<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\City;
use Illuminate\Support\Facades\DB;

class AjaxController extends Controller
{
    public function get_categories()
    {
        $categories = Category::active()->where('parent_id', 0)->get();

        //modal header
        $html = '<div class="modal-header">
          <h5 class="modal-title" id="exampleModalLongTitle">
            <i class="fa fa-undo go_back" aria-hidden="true" style="cursor:pointer" onclick="show_categories()"></i>
          </h5>
          <h5>' . __("Categories") . '</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">';
        $html .= '<div class="row"><div class="search-input">
            <form action="" class="search_products">
                <input type="text" placeholder="' . __('Search here') . '" class="search_term"  value="" required>
                <button type="submit"><i class="ti-search"></i></button>
            </form>
        </div></div><br>';
        $html .= '<div class="row">';

        foreach ($categories as $category) {
            $html .= '
            <div class="col-12 col-md-4 col-xl-4">
                <div class="box_general summary">
                    <div class="grid_item">

                        <figure>
                            <a href="#" onclick="show_subcategories(' . $category->id . ')">
                                <img class="img-fluid lazy" src="' . category_cover($category) . '" data-src="' . category_cover($category) . '" alt="">
                                <img class="img-fluid lazy" src="' . category_cover($category) . '" data-src="' . category_cover($category) . '" alt="">
                            </a>
                        </figure>
                        <div class="step">
                            <h3><a href="#" style="color:white;cursor:pointer" onclick="show_subcategories(' . $category->id . ')">' . $category->name . '</a></h3>
                        </div>

                    </div>

                </div>
            </div>';
        }

        $html .= '</div>
        </div>';

        return $html;
    }

    public function get_subcategories($id)
    {
        $category = Category::active()->where('id', $id)->with(['subcategories' => function ($query) {
            $query->where('active', true);
        }])->first();
        //modal header
        $html = '<div class="modal-header">
          <h5 class="modal-title" id="exampleModalLongTitle">
            <i class="fa fa-undo go_back" aria-hidden="true" style="cursor:pointer" onclick="show_categories()"></i>
          </h5>
          <h5>' . $category->name . '</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">';
        $html .= '<div class="row"><div class="search-input">
                    <form action="" class="search_products">
                        <input type="text" placeholder="' . __('Search here') . '" class="search_term"  value="" required>
                        <button type="submit"><i class="ti-search"></i></button>
                    </form>
                </div></div><br>';
        $html .= '<div class="row">';

        foreach ($category->subcategories as $category) {
            $html .= '
            <div class="col-12 col-md-4 col-xl-4">
                <div class="box_general summary">
                    <div class="grid_item">

                        <figure>
                            <a href="#" onclick="show_subcategory_products(' . $category->id . ')">
                                <img class="img-fluid lazy" src="' . category_cover($category) . '" data-src="' . category_cover($category) . '" alt="">
                                <img class="img-fluid lazy" src="' . category_cover($category) . '" data-src="' . category_cover($category) . '" alt="">
                            </a>
                        </figure>
                        <div class="step">
                            <h3><a href="#" style="color:white;cursor:pointer" onclick="show_subcategory_products(' . $category->id . ')">' . $category->name . '</a></h3>
                        </div>

                    </div>

                </div>
            </div>';
        }

        $html .= '</div></div>';

        return $html;
    }


    public function get_subcategory_products($category_id)
    {
        // $products=Product::active()->with(['merchant'])->where('subcategory_id',$category_id)->orderBy('id','desc')->get();
        $user_id = get_user_id();
        // DB::enableQueryLog();
        $products = \App\Models\Inventory::where(function ($q) use ($category_id) {
            $q->notPrivate()->active()
                ->whereHas('product', function ($q) use ($category_id) {
                    $q->where('subcategory_id', $category_id);
                    // $q->where('id', 946);
                });
        })->orWhere(function ($q) use ($category_id) {
            $q->private()->active()
                ->whereHas('product', function ($q) use ($category_id) {
                    $q->where('subcategory_id', $category_id);
                })
                ->whereHas('users', function ($q) use ($category_id) {
                    $q->where('users.id', get_user_id());
                });
        })->stock()->orderBy('id', 'desc')->get();
        // $query = DB::getQueryLog();
        // dd($products);

        // print_r($query);
        $category = Category::find($category_id);
        // dd($products);
        //modal header
        $html = '<div class="modal-header">
         <h5 class="modal-title" id="exampleModalLongTitle">
           <i class="fa fa-undo go_back" aria-hidden="true" style="cursor:pointer" onclick="show_subcategories(' . $category->parent_id . ')"></i>
         </h5>
         <h5>' . $category->name . '</h5>
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
           <span aria-hidden="true">&times;</span>
         </button>
       </div>
       <div class="modal-body">';

        $html .= '<div class="row"><div class="search-input">
                    <form action="" class="search_products">
                        <input type="text" placeholder="' . __('Search here') . '" class="search_term"  value="" required>
                        <button type="submit"><i class="ti-search"></i></button>
                    </form>
                </div></div><br>';

        $html .= '<div class="row small-gutters">';

        foreach ($products as $product) {
            $favourite = (session()->has('favourite') && in_array($product->id, session()->get('favourite'))) ? "color:red" : "";
            $shop_name = (!empty($product->merchant['shop_name'])) ? ' (' . $product->merchant['shop_name'] . ')' : '';
            $is_private = ($product->private) ? '<span class="product_private"><i class="ti-star" style="float:left"></i></span>' : '';
            $html .= '<div class="col-12 col-md-4">
                    <div class="grid_item">
                    ' . $is_private . '
                    <span class="product_storehouse"> <a target="_blank" href="/storehouse/' . $product->storehouse . '/' .  $product->merchant['id'] . '">' . __('Storehouse ' . $product->storehouse) . $shop_name . ' </a></span>
                    <span class="product_type">' . $product->type_inventory . '</span>
                    <span class="product_add_to_favourite">
                    <a href="javascript:void(0);" destinationurl="' . url("add_to_favourite/" . $product->id) . '" class="add_to_favourite_product" style="' . $favourite . '"><i class="ti-heart" style="float:left"></i></a>
                    </span>

                        <figure>
                            <a href="#" onclick="show_product(' . $product->id . ')">
                                    <img class="img-fluid lazy" src="' . inventory_image($product) . '" data-src="' . inventory_image($product) . '">
                                </a>
                        </figure>
                        ' . $this->product_details($product) . '


                    </div>
            </div>';
        }

        $html .= '</div>';

        return $html;
    }

    /**
     * @param $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function productDetails($id, $store_slug = null): JsonResponse
    {
        $inventory = \App\Models\Inventory::with(['merchant', 'attributes.options'])->where('id', $id)->first();
        $html = view('front.pages.product._product_details', compact('inventory'))->render();
        return response()->json([
            'data' => $html,
        ], 200);
    }
    public function get_product($id)
    {
        $product = \App\Models\Inventory::active()->with(['merchant', 'attributes.options'])->where('id', $id)->first();
        //modal header
        $html = '<div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">
        <i class="fa fa-undo go_back" aria-hidden="true" style="cursor:pointer" onclick="show_subcategory_products(' . $product->subcategory_id . ')"></i>
        </h5>
        <h5>' . $product->name . '</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
        </div>
        <div class="modal-body">';

        $html .= '<div class="row small-gutters">';

        $html .= '
        <div class="col-md-6">

            <div class="row justify-content-center" style="direction:ltr">
                <div class="col-lg-8">
                    <div class="owl-carousel owl-theme prod_pics magnific-gallery">';
        foreach ($product->images as $image) {
            $html .= '
                        <div class="item">
                            <a href="' . url('uploads/inventories/' . $image->name) . '" title="Photo title" data-effect="mfp-zoom-in"><img src="' . url('uploads/inventories/' . $image->name) . '" alt=""></a>
                        </div>';
        }
        $html .= '
                    </div>
                </div>
            </div>
            ';

        if (!empty($product['video']) && $product['video_active']) {
            $html .= '<div class="row">
                    <video width="100%" height="200px" preload="none" style="position: unset!important" poster="' . url('uploads/inventories/' . $product['images'][0]['name']) . '" controls>
                        <source src="' . url('uploads/inventories/' . $product['video']) . '" type="video/mp4">
                    </video>
                </div>';
        }

        $html .= '<div class="prod_info rtl">
                <h1 id="product_name">' . $product->name . '</h1>
                <input type="hidden" id="product_image" value="' . inventory_image($product) . '">
                <input type="hidden" id="product_id" value="' . $product->id . '">

                <div class="prod_options">
                    <div class="row">
                        <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>' . __("ProductID") . '</strong></label>
                        <div class="col-xl-7 col-lg-7 col-md-6 col-6">
                            ' . $product['InventoryId'] . '
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>' . __("Brand") . '</strong></label>
                        <div class="col-xl-7 col-lg-7 col-md-6 col-6">
                            ';
        if (!empty($product['brand'])) {
            $html .= $product->brand['name'];
        }
        $html .= '
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>' . __("Shop name") . '</strong></label>
                        <div class="col-xl-7 col-lg-7 col-md-6 col-6">
                            ' . $product->merchant['shop_name'] . '
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>' . __("Serial number") . '</strong></label>
                        <div class="col-xl-7 col-lg-7 col-md-6 col-6">
                            ' . $product->serial_number . '
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>' . __('Stock') . '</strong></label>
                        <div class="col-xl-7 col-lg-7 col-md-6 col-6">
                            ' . $product->stock . '
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>' . __('Weight') . '</strong></label>
                        <div class="col-xl-7 col-lg-7 col-md-6 col-6">
                            ' . $product->weight . '
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>' . __('Cost price') . '</strong></label>
                        <div class="col-xl-7 col-lg-7 col-md-6 col-6">';
        if ($product->offer && $product->offer_valid)
            $html .= '<span class="new_price" id="price">' . formated_price($product->new_price) . '</span>
                                    <span class="old_price">' . formated_price($product->price + $product->store_commission())  . '</span>
                                    <input type="hidden" value="' . $product->new_price . '" id="product_price">
                                    ';
        else
            $html .= '<span class="new_price">' . formated_price($product->new_price) . '</span>
                                    <input type="hidden" value="' . $product->new_price . '" id="product_price">
                                    ';
        $html .= '
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>' . __('Suggested commission') . '</strong></label>
                        <div class="col-xl-7 col-lg-7 col-md-6 col-6">
                            ' . formated_price($product->commission) . '
                        </div>
                    </div>
                    <div class="row">
                        <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>' . __('Storehouse') . '</strong></label>
                        <div class="col-xl-7 col-lg-7 col-md-6 col-6">
                            ' . __('Storehouse ' . $product->storehouse) . '
                        </div>
                        <span id="storehouse" class="storehouse hide" data-value="' . $product->storehouse . '"></span>
                        <span id="merchant_data" class="merchant_data hide" data-merchant_id="' . $product->merchant['id'] . '" data-merchant_shop_name="' . $product->merchant['shop_name'] . '"></span>
                    </div>
                    <div class="row">
                    <label class="col-xl-5 col-lg-5 col-md-6 col-6"><strong>' . __('Product Description') . '</strong></label>
                    <div class="col-xl-7 col-lg-7 col-md-6 col-6" id="product_description">
                            ' . $product->description . '
                        </div>
                    </div>
                </div>
            </div>

        </div>';


        $html .= '
        <div class="col-md-6 bg_gray">
        <form id="add_product_form">
            <div class="row">
              <div class="col-md-12 step" style="margin:0px">
                <h3>' . __('Add product') . '</h3>
              </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label>' . __('Quantity') . '</label>
                        <input type="number" id="quantity" step="1" class="form-control" name="quantity" min="1" max="' . $product->stock . '" value="1" required>
                    </div>
                </div>
            </div>
        ';

        foreach ($product->attributes as $key => $attribute) {
            $html .= '
            <div class="row">
              <div class="col-md-12">
                <div class="form-group">
                    <label>' . $attribute->name . '</label>
                ';
            foreach ($attribute->attribute_inventory_options($attribute->attribute_inventory_id, true) as $option) {
                $html .= '
                    <div class="form-check">
                        <input class="form-check-input option" type="radio" name="radio_' . $attribute->id . '" value="' . $option->id . '" attribute_name="' . $attribute->name . '" option_name="' . $option->name . '" required>
                        <label class="form-check-label">' . $option->name . '</label>
                        <span disabled>' . $option->pivot->stock . '</span>
                        <label class="form-check-label">' . 'Stock' . '</label>
                    </div>';
            }

            $html .= '</div>
                    </div>
                </div>';
        }

      
        $html .= '
            <div class="row">
                <div class="col-md-12">
                        <div class="form-group">
                            <label>' . __('Commission') . '</label>
                            <input type="number" id="commission" step="any" class="form-control" name="commission" min="0" value="' . $product->commission . '">
                        </div>
                </div>
            </div>
            <div class="row">
            <div class="col-md-12">
               <div class="form-group">
                <button type="button" class="btn_1" onclick="add_new_product()" style="width:100%">' . __('Add') . '</button>
               </div>
            </div>
            </div>
        </div>
        </div>
        </div>
        </form>
        </div>
        <input type="hidden" id="product_weight" value="' . $product->weight . '">
        ';


        return $html;
    }

    public function get_favourite_products()
    {
        $products = Product::active()->whereIn('id', session()->get('favourite'))->orderBy('id', 'desc')->get();

        //modal header
        $html = '<div class="modal-header">
         <h5 class="modal-title" id="exampleModalLongTitle">
           <i class="fa fa-undo go_back" aria-hidden="true" style="cursor:pointer" onclick="show_categories()"></i>
         </h5>
         <h5>' . __('Favourites') . '</h5>
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
           <span aria-hidden="true">&times;</span>
         </button>
       </div>
       <div class="modal-body">';

        $html .= '<div class="row"><div class="search-input">
                    <form action="" class="search_products">
                        <input type="text" placeholder="' . __('Search here') . '" class="search_term"  value="" required>
                        <button type="submit"><i class="ti-search"></i></button>
                    </form>
                </div></div><br>';
        $html .= '<div class="row small-gutters">';
        foreach ($products as $product) {
            $favourite = (session()->has('favourite') && in_array($product->id, session()->get('favourite'))) ? "color:red" : "";
            $shop_name = (!empty($product->merchant['shop_name'])) ? ' (' . $product->merchant['shop_name'] . ')' : '';
            $is_private = ($product->private) ? '<span class="product_private"><i class="ti-star" style="float:left"></i></span>' : '';
            $html .= '<div class="col-12 col-md-4">
                    <div class="grid_item">
                    ' . $is_private . '
                    <span class="product_storehouse"> <a target="_blank" href="/storehouse/' . $product->storehouse . '/' .  $product->merchant['id'] . '">' . __('Storehouse ' . $product->storehouse) . $shop_name . ' </a></span>
                    <span class="product_type">' . $product->type_inventory . '</span>
                    <span class="product_add_to_favourite">
                    <a href="javascript:void(0);" destinationurl="' . url("add_to_favourite/" . $product->id) . '" class="add_to_favourite_product" style="' . $favourite . '"><i class="ti-heart" style="float:left"></i></a>
                    </span>

                        <figure>
                            <a href="#" onclick="show_product(' . $product->id . ')">
                                    <img class="img-fluid lazy" src="' . inventory_image($product) . '" data-src="' . inventory_image($product) . '">
                                </a>
                        </figure>
                        ' . $this->product_details($product) . '


                    </div>
            </div>';
        }

        $html .= '</div>';

        return $html;
    }

    public function get_user_cities($state_id)
    {
        $cities = City::where('state_id', $state_id)->get();

        return response()->json($cities);
    }

    public function search_products($term)
    {
        $products = \App\Models\Inventory::where(function ($q) use ($term) {
            $q->notPrivate()->active()
                ->whereHas('product', function ($query) use ($term) {
                    return $query
                        ->where('name_ar', 'LIKE', "%{$term}%")
                        ->orWhere('name_en', 'LIKE', "%{$term}%")
                        ->orWhere('description_ar', 'LIKE', "%{$term}%")
                        ->orWhere('description_en', 'LIKE', "%{$term}%")
                        ->orWhere('type', 'LIKE', "%{$term}%")
                        ->orWhere('ProductID', $term);
                });
        })->orWhere(function ($q) use ($term) {
            $q->private()->active()
                ->whereHas('product', function ($query) use ($term) {
                    return $query
                        ->where('name_ar', 'LIKE', "%{$term}%")
                        ->orWhere('name_en', 'LIKE', "%{$term}%")
                        ->orWhere('description_ar', 'LIKE', "%{$term}%")
                        ->orWhere('description_en', 'LIKE', "%{$term}%")
                        ->orWhere('ProductID', $term);
                })
                ->whereHas('users', function ($q) use ($term) {
                    $q->where('users.id', get_user_id());
                });
        })->get();




        // $products = Product::query()->active()
        //             ->where(
        //                 function($query) use($term){
        //                     return $query
        //                     ->where('name_ar', 'LIKE', "%{$term}%")
        //                     ->orWhere('name_en', 'LIKE', "%{$term}%")
        //                     ->orWhere('description_ar', 'LIKE', "%{$term}%")
        //                     ->orWhere('description_en', 'LIKE', "%{$term}%")
        //                     ->orWhere('ProductID', $term);
        //             })
        //             ->orWhereIn('id',function($query) use( $user_id) {
        //                 $query->select('products.id')
        //                     ->from('products')
        //                     ->where('private','1')
        // ->where('active','1')
        //                     ->where('product_user.user_id',$user_id)
        //                     ->join('product_user', 'products.id', '=', 'product_user.product_id');
        //             })
        //             ->orderBy('id','desc')->get();

        // dd($products);
        //modal header
        $html = '<div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">
          <i class="fa fa-undo go_back" aria-hidden="true" style="cursor:pointer" onclick="show_categories()"></i>
        </h5>
        <h5>' . __('Search') . '</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">';
        $html .= '<div class="row"><div class="search-input">
                    <form action="" class="search_products">
                        <input type="text" placeholder="' . __('Search here') . '" class="search_term"  value="' . $term . '" required>
                        <button type="submit"><i class="ti-search"></i></button>
                    </form>
                </div></div><br>';

        $html .= '<div class="row small-gutters">';

        foreach ($products as $product) {
            $favourite = (session()->has('favourite') && in_array($product->id, session()->get('favourite'))) ? "color:red" : "";
            $shop_name = (!empty($product->merchant['shop_name'])) ? ' (' . $product->merchant['shop_name'] . ')' : '';
            $is_private = ($product->private) ? '<span class="product_private"><i class="ti-star" style="float:left"></i></span>' : '';
            $html .= '<div class="col-12 col-md-4">
                    <div class="grid_item">
                    ' . $is_private . '
                    <span class="product_storehouse"> <a target="_blank" href="/storehouse/' . $product->storehouse . '/' .  $product->merchant['id'] . '">' . __('Storehouse ' . $product->storehouse) . $shop_name . ' </a></span>
                    <span class="product_type">' . $product->type_inventory . '</span>
                    <span class="product_add_to_favourite">
                    <a href="javascript:void(0);" destinationurl="' . url("add_to_favourite/" . $product->id) . '" class="add_to_favourite_product" style="' . $favourite . '"><i class="ti-heart" style="float:left"></i></a>
                    </span>

                        <figure>
                            <a href="#" onclick="show_product(' . $product->id . ')">
                                    <img class="img-fluid lazy" src="' . inventory_image($product) . '" data-src="' . inventory_image($product) . '">
                                </a>
                        </figure>
                        ' . $this->product_details($product) . '


                    </div>
            </div>';
        }

        $html .= '</div>';

        return $html;
    }

    public function product_details($product)
    {
        $html = '
            <div class="price_box">
                <a href="#" onclick="show_product(' . $product->id . ')">
                    <h3>' . $product->name . '</h3>
                </a>
            </div>
            <div class="price_box">
                <span class="text-center">' . __('ProductID') . ' : ' . $product['InventoryId'] . '</span>
            </div>
            <div class="price_box">' . __('Cost price') . ' :';
        if ($product->offer && $product->offer_valid)
            $html .= '<span class="new_price">' . formated_price($product->new_price) . '</span>
                    <span class="old_price">' . formated_price($product->price + $product->store_commission()) . '</span>';
        else
            $html .= '<span class="new_price">' . formated_price($product->new_price) . '</span>';
        $html .= '</div>
            <div class="price_box">
                <span class="text-center">' . __('Suggested commission') . ' : ' . formated_price($product['commission']) . '</span>
            </div>
            <div class="price_box">
                <span class="text-center">' . __('Stock') . ' : ' . $product['stock'] . '</span>
            </div>';
        return $html;
    }
}
