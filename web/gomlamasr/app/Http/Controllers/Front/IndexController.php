<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\City;
use App\Models\Customer;
use App\Models\Inventory;
use App\Models\Message;
use App\Models\Order;
use App\Models\Page;
use App\Models\Product;
use App\Models\Setting;
use App\Models\State;
use App\Models\User;
use App\Traits\Crypt;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Input;
use URL;

class IndexController extends Controller
{
    use Crypt;

    public function index()
    {

        $categories_show = Category::active()->where('parent_id', 0)->with('category_products')->take(8)->get();


        $new_arrivals = Product::active()->orderBy('id', 'desc')->take(12)->get();

        $best_selling = Product::active()->orderBy('selling_count', 'desc')->take(12)->get();

        $brands = Brand::with('image')->get();

        $setting = Setting::where('key', 'info')->first();

        $setting = json_decode($setting->value);

        $video_title = 'video_title_' . app()->getLocale();

        $video_description = 'video_description_' . app()->getLocale();

        $video_title = $setting->$video_title;
        $video_description = $setting->$video_description;


        return view('front.pages.index', compact('categories_show', 'new_arrivals', 'best_selling', 'brands', 'video_title', 'video_description'));
    }

    public function brand($slug, Request $request)
    {
        $brand = Brand::where('slug', $slug)->with('products')->firstOrFail();

        $categories_arr = [];

        foreach ($brand->products as $product) {
            array_push($categories_arr, $product->category_id);
            array_push($categories_arr, $product->subcategory_id);
        }

        if (count($categories_arr)) {
            $filter_categories = Category::active()->whereIn('id', $categories_arr)->get(); //filtering categories
        } else {
            $filter_categories = collect();
        }


        //filters for products
        $products = Product::active()->where('brand_id', $brand->id);

        if ($request->has('categories')) //filter by categories
        {
            $products->where(function ($query) use ($request) {
                $query->whereIn('category_id', $request->categories)->orWhereIn('subcategory_id', $request->categories);
            });
        }

        if ($request->has('prices'))   //filter by prices
        {
            $products->where(function ($query) use ($request) {
                foreach ($request->prices as $price) {
                    $price = explode('-', $price);
                    $query->OrWhereBetween('price', $price);
                }
            });
        }
        $products = $products->paginate(12);

        return view('front.pages.brands.index', compact('brand', 'products', 'filter_categories'));
    }

    public function arrayPaginator($array, $request)
    {
        $page = $request->page;
        $perPage = 10;
        $offset = ($page * $perPage) - $perPage;

        return new LengthAwarePaginator(
            array_slice($array, $offset, $perPage, true),
            count($array),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );
    }

    public function category(Request $request)
    {

        $stateId = $_COOKIE['state_id'] ?? null;
        $cityId = $_COOKIE['city_id'] ?? null;
        $areaId = $_COOKIE['area_id'] ?? null;
        $selectedType = $_COOKIE['selected_type'] ?? null;


        $states_array = State::with([
            'cities.areas'
        ])->get(['id', 'name_ar'])->map(function ($state) {
            return [
                'id' => $state->id,
                'name' => $state->name_ar,
                'cities' => $state->cities->map(function ($city) {
                    return [
                        'id' => $city->id,
                        'name' => $city->name_ar,
                        'areas' => $city->areas->map(function ($area) {
                            return [
                                'id' => $area->id,
                                'name' => $area->name,
                            ];
                        })->toArray()
                    ];
                })->toArray()
            ];
        })->toArray();

        $category = Category::active()->with('brands')->where([['slug', $request->slug], ['parent_id', 0]])->firstOrFail();

        $category_products = Inventory::where(function ($q) use ($category, $stateId, $cityId, $areaId, $selectedType) {
            $q->notPrivate()->active()
                ->whereHas('product', function ($q) use ($category) {
                    $q->where('category_id', $category->id);
                    // $q->where('id', 946);
                });
            if (isset($selectedType)) {
                $q->whereHas('merchant', function ($q) use ($stateId, $cityId, $areaId, $selectedType) {
                    if ($selectedType == 'state') {
                        $q->where('state_id', $stateId);
                    } elseif ($selectedType == 'city') {
                        $q->where('city_id', $cityId);
                    } elseif ($selectedType == 'area') {
                        $q->where('area_id', $areaId);
                    }
                });
            }
        })->orWhere(function ($q) use ($category, $stateId, $cityId, $areaId, $selectedType) {
            $q->private()->active()
                ->whereHas('product', function ($q) use ($category) {
                    $q->where('category_id', $category->id);
                })
                ->whereHas('users', function ($q) use ($category) {
                    $q->where('users.id', get_user_id());
                });
            if (isset($selectedType)) {
                $q->whereHas('merchant', function ($q) use ($stateId, $cityId, $areaId, $selectedType) {
                    if ($selectedType == 'state') {
                        $q->where('state_id', $stateId);
                    } elseif ($selectedType == 'city') {
                        $q->where('city_id', $cityId);
                    } elseif ($selectedType == 'area') {
                        $q->where('area_id', $areaId);
                    }
                });
            }
        })->stock();

        if ($request->storehouse) {
            $subcategory_inventories = $category_products->where('storehouse', $request->storehouse);
        }

        if ($request->has('categories'))   //filter by subcategories
        {
            $category_products->whereHas('product', function ($query) use ($request) {
                $query->whereIn('subcategory_id', $request->categories);
            });
        }
        if ($request->has('brands'))   //filter by brands
        {
            $category_products->whereHas('product', function ($q) use ($request) {
                $q->whereIn('product.brand_id', $request->brands);
            });
        }

        if ($request->has('prices'))   //filter by prices
        {
            $category_products->where(function ($query) use ($request) {
                foreach ($request->prices as $price) {
                    $price = explode('-', $price);
                    $query->OrWhereBetween('price', $price);
                }
            });
        }

        $category_products = $category_products->orderBy('id', 'desc')->paginate(12);

        return view('front.pages.categories.category', compact('category', 'category_products', 'states_array'));
    }

    public function subcategory(Request $request)
    {

        // dd($_COOKIE);
        $stateId = $_COOKIE['state_id'] ?? null;
        $cityId = $_COOKIE['city_id'] ?? null;
        $areaId = $_COOKIE['area_id'] ?? null;
        $selectedType = $_COOKIE['selected_type'] ?? null;


        $states_array = State::with([
            'cities.areas'
        ])->get(['id', 'name_ar'])->map(function ($state) {
            return [
                'id' => $state->id,
                'name' => $state->name_ar,
                'cities' => $state->cities->map(function ($city) {
                    return [
                        'id' => $city->id,
                        'name' => $city->name_ar,
                        'areas' => $city->areas->map(function ($area) {
                            return [
                                'id' => $area->id,
                                'name' => $area->name,
                            ];
                        })->toArray()
                    ];
                })->toArray()
            ];
        })->toArray();

        $subcategory = Category::active()->with(['parent'])->where([['slug', $request->slug], ['parent_id', '!=', 0]])->firstOrFail();
        $subcategory_inventories = Inventory::where(function ($q) use ($subcategory, $stateId, $cityId, $areaId, $selectedType) {
            $q->notPrivate()->active()
                ->whereHas('product', function ($q) use ($subcategory,  $stateId, $cityId, $areaId, $selectedType) {
                    $q->where('subcategory_id', $subcategory->id);
                });
            if (isset($selectedType)) {
                $q->whereHas('merchant', function ($q) use ($stateId, $cityId, $areaId, $selectedType) {
                    if ($selectedType == 'state') {
                        $q->where('state_id', $stateId);
                    } elseif ($selectedType == 'city') {
                        $q->where('city_id', $cityId);
                    } elseif ($selectedType == 'area') {
                        $q->where('area_id', $areaId);
                    }
                });
            }
        })->orWhere(function ($q) use ($subcategory, $stateId, $cityId, $areaId, $selectedType) {
            $q->private()->active()
                ->whereHas('product', function ($q) use ($subcategory, $stateId, $cityId, $areaId, $selectedType) {
                    $q->where('subcategory_id', $subcategory->id);
                })
                ->whereHas('users', function ($q) use ($subcategory) {
                    $q->where('users.id', get_user_id());
                });
            if (isset($selectedType)) {
                $q->whereHas('merchant', function ($q) use ($stateId, $cityId, $areaId, $selectedType) {
                    if ($selectedType == 'state') {
                        $q->where('state_id', $stateId);
                    } elseif ($selectedType == 'city') {
                        $q->where('city_id', $cityId);
                    } elseif ($selectedType == 'area') {
                        $q->where('area_id', $areaId);
                    }
                });
            }
        })->stock();

        if ($request->storehouse) {
            $subcategory_inventories = $subcategory_inventories->where('storehouse', $request->storehouse);
        }

        if ($request->has('brands'))   //filter by brands
        {
            $subcategory_inventories->whereHas('product', function ($q) use ($request) {
                $q->whereIn('product.brand_id', $request->brands);
            });
        }

        if ($request->has('prices'))   //filter by prices
        {
            $subcategory_inventories->where(function ($query) use ($request) {
                foreach ($request->prices as $price) {
                    $price = explode('-', $price);
                    $query->OrWhereBetween('price', $price);
                }
            });
        }

        $subcategory_inventories = $subcategory_inventories->orderBy('id', 'desc')->paginate(12);
        // dd($subcategory_inventories->links());
        // dd(session('has_store'));
        // dd($subcategory_inventories);

        // if (session('has_store'))
        //     return view('front.pages.store.subcategory', compact('subcategory', 'subcategory_inventories'));
        // else
        return view('front.pages.categories.subcategory', compact('subcategory', 'subcategory_inventories', 'states_array'));
    }

    public function storehouse(Request $request)
    {
        $inventories = Inventory::where(function ($q) {
            $q->where(function ($q) {
                $q->private()->active()
                    ->whereHas('users', function ($q) {
                        $q->where('users.id', get_user_id());
                    });
            })
                ->orWhere(function ($q) {
                    $q->notPrivate()->active();
                });
        })
            ->stock()
            ->where('merchant_id', $request->id)
            ->get();
        // dd($inventories);

        //get brands
        $brands_id = [];
        $categories_id = [];
        foreach ($inventories as $inventory) {
            array_push($brands_id, $inventory->product->brand_id);
            array_push($categories_id, $inventory->product->category_id);
            array_push($categories_id, $inventory->product->subcategory_id);
        }

        if (count($brands_id)) {
            $filter_brands = Brand::whereIn('id', $brands_id)->get(); //get brands
        } else {
            $filter_brands = collect();
        }

        if (count($brands_id)) {
            $filter_categories = Category::whereIn('id', $categories_id)->get(); //get categories
        } else {
            $filter_categories = collect();
        }

        $storehouse_inventories = Inventory::where(function ($q) {
            $q->where(function ($q) {
                $q->private()->active()
                    ->whereHas('users', function ($q) {
                        $q->where('users.id', get_user_id());
                    });
            })
                ->orWhere(function ($q) {
                    $q->notPrivate()->active();
                });
        })
            ->stock()
            ->where('merchant_id', $request->id);


        if ($request->storehouse) {
            $storehouse_inventories = $storehouse_inventories->where('storehouse', $request->storehouse);
        }


        if ($request->has('categories'))   //filter by category
        {
            $storehouse_inventories->whereHas('product', function ($query) use ($request) {
                $query->whereIn('category_id', $request->categories)->orWhereIn('subcategory_id', $request->categories);
            });
        }


        if ($request->has('brands'))   //filter by brands
        {
            $storehouse_inventories->whereHas('product', function ($q) use ($request) {
                $q->whereIn('product.brand_id', $request->brands);
            });
        }

        if ($request->has('prices'))   //filter by prices
        {
            $storehouse_inventories->where(function ($query) use ($request) {
                foreach ($request->prices as $price) {
                    $price = explode('-', $price);
                    $query->OrWhereBetween('price', $price);
                }
            });
        }

        $storehouse_inventories = $storehouse_inventories->orderBy('id', 'desc')->paginate(12);
        return view('front.pages.store.storehouse', compact('storehouse_inventories', 'filter_brands', 'filter_categories'));
    }

    public function setView($view)
    {
        session()->put('view', $view);
        return redirect()->back();
    }


    public function add_to_cart($id, Request $request)
    {


        $item = [];
        $cart = session()->get('cart');

        if (!$cart) {
            $cart = [];
        }
        if (count($cart) > 0) {
            $attrs = false;
            if ($request->attributes) {
                foreach ($cart as $key => $item) {
                    $out = implode("&", array_map(function ($a) {
                        return implode("~", $a);
                    }, $item['attributes']));

                    $in = implode("&", array_map(function ($a) {
                        return implode("~", $a);
                    }, array_slice($request['attributes'], 0, -1)));

                    if ($out != "") {
                        if (strcmp($out, $in) === 0) {
                            return response()->json([
                                'status' => false,
                                'message' => __('product already in cart'),
                            ]);
                        } else {
                            $attrs = true;
                        }
                    }
                }
            }
        }

        if (!collect($cart)->contains('id', $id) || $attrs) {
            $product = Product::active()->with(['images', 'merchant'])->where('id', $id)->first();

            session()->put('has_store', true);
            $item['id'] = $id;
            $item['name'] = $product->name;
            $item['quantity'] = $request->quantity;
            $item['price'] = $product->new_price;
            $item['image'] = product_image($product);
            $item['description'] = $product->description;
            $item['weight'] = $product->weight;
            $item['storehouse'] = $product->storehouse;
            $item['shop_name'] = $product->merchant->shop_name;
            $item['attributes'] = [];
            foreach ($request['attributes'] as $attribute) {
                if (Str::contains($attribute['name'], 'select')) {
                    $item['attributes'][] = $attribute;
                }
            }
            if (count($cart) > 0 && $cart[0]['storehouse'] != $product->storehouse) {
                return response()->json([
                    'status' => false,
                    'message' => __('All items in the basket must be from a main or private store'),
                ]);
            }

            // $merchant_ids = collect($cart)->pluck('merchant_id')->toArray();
            // if (count($cart) > 0 && $product->storehouse == 'private' && count(array_diff($merchant_ids, [$product->merchant_id])) > 0) {
            //     return response()->json([
            //         'status' => false,
            //         'message' => __('The invoice must be completed from a special store: ') . $cart[0]['shop_name'],
            //     ]);
            // }

            if ($product->stock) {
                array_push($cart, $item);
                session()->put('cart', $cart);
                // $product=Product::where('id',$id)->increment('selling_count',1);//increment selling
                return response()->json([
                    'status' => true,
                    'message' => __('product added to cart successfully'),
                    'product' => $product,
                    'cart' => count(session()->get('cart')),
                ]);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => __('product not available in stock'),
                ]);
            }
        } else {
            return response()->json([
                'status' => false,
                'message' => __('product already in cart'),
            ]);
        }
    }

    public function add_inventory_to_cart($id, Request $request)
    {
        $item = [];
        $cart = session()->get('cart');

        if (!$cart) {
            $cart = [];
        }
        if (count($cart) > 0) {
            $attrs = false;
            if ($request->attributes) {
                foreach ($cart as $key => $item) {
                    $out = implode("&", array_map(function ($a) {
                        return implode("~", $a);
                    }, $item['attributes']));

                    $in = implode("&", array_map(function ($a) {
                        return implode("~", $a);
                    }, array_slice($request['attributes'], 0, -1)));

                    if ($out != "") {
                        if (strcmp($out, $in) === 0) {
                            return response()->json([
                                'status' => false,
                                'message' => __('product already in cart'),
                            ]);
                        } else {
                            $attrs = true;
                        }
                    }
                }
            }
        }

        if (!collect($cart)->contains('id', $id) || $attrs) {
            $inventory = Inventory::active()->with(['images', 'merchant'])->where('id', $id)->first();
            session()->put('has_store', true);

            $item['id'] = $id;
            $item['name'] = $inventory->product->name;
            $item['quantity'] = $request->quantity;
            $item['max_quantity'] = $request->max_quantity;
            $item['price'] = $inventory->new_price;
            $item['image'] = inventory_image($inventory);
            $item['description'] = $inventory->product->description;
            $item['weight'] = $inventory->product->weight;
            $item['storehouse'] = $inventory->storehouse;
            $item['shop_name'] = $inventory->merchant->shop_name;
            $item['attributes'] = [];
            foreach ($request['attributes'] as $attribute) {
                if (Str::contains($attribute['name'], 'select')) {
                    $item['attributes'][] = $attribute;
                }
            }
            if (count($cart) > 0 && $cart[0]['storehouse'] != $inventory->storehouse) {
                return response()->json([
                    'status' => false,
                    'message' => __('All items in the basket must be from a main or private store'),
                ]);
            }

            // $merchant_ids = collect($cart)->pluck('merchant_id')->toArray();
            // if (count($cart) > 0 && $inventory->storehouse == 'private' && count(array_diff($merchant_ids, [$inventory->merchant_id])) > 0) {
            //     return response()->json([
            //         'status' => false,
            //         'message' => __('The invoice must be completed from a special store: ') . $cart[0]['shop_name'],
            //     ]);
            // }

            if ($inventory->stock) {
                array_push($cart, $item);
                session()->put('cart', $cart);
                // $product=Product::where('id',$id)->increment('selling_count',1);//increment selling
                return response()->json([
                    'status' => true,
                    'message' => __('product added to cart successfully'),
                    'product' => $inventory,
                    'cart' => count(session()->get('cart')),
                ]);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => __('product not available in stock'),
                ]);
            }
        } else {
            return response()->json([
                'status' => false,
                'message' => __('product already in cart'),
            ]);
        }
    }

    public function delete_cart_item($id, Request $request)
    {

        $cart_products = collect(session()->get('cart'))->values();

        $cart = $cart_products->toArray();
        $key = (int) $request->id;
        unset($cart[$key]);
        session()->put('cart', $cart);
        return true;
    }

    public function add_to_favourite($id)
    {
        $favourite = session()->get('favourite');

        if (!$favourite)
            $favourite = [];

        if (!in_array($id, $favourite)) {
            array_push($favourite, $id);
            session()->put('favourite', $favourite);
            return 200;
        } else {
            foreach ($favourite as $key => $value) {
                if ($value == $id) {
                    unset($favourite[$key]);
                }
            }
            session()->put('favourite', $favourite);
            return 'no';
        }
    }

    public function getCartHtml()
    {
        return cartHtml();
    }

    public function error_404()
    {
        return view('front.pages.errors.404');
    }

    public function get_cities($state_id)
    {
        $cities = City::where('state_id', $state_id)->active()->get();

        return response()->json($cities);
    }

    public function get_areas($city_id)
    {
        $areas = Area::where('city_id', $city_id)->active()->get();
        return response()->json($areas);
    }

    public function get_customer($phone)
    {
        $customer = Customer::where('phone', $phone)->first();
        return response()->json($customer);
    }

    public function wishlist()
    {
        $favourite_products = Product::active()->whereIn('id', session()->get('favourite'))->get();
        return view('front.pages.cart.wishlist', compact('favourite_products'));
    }

    public function successMessage()
    {
        $message = session()->get('message');
        return view('front.pages.success_message', compact('message'));
    }

    public function getCityShipping($city_id)
    {
        $city = City::find($city_id);
        return response()->json($city->price);
    }

    public function search_ajax(Request $request)
    {
        $term = $request->term;
        if ($request->has('request')) {
            $term = $request['request']['term'];
        }
        $products = Product::notPrivate()
            ->active()
            ->where(
                function ($query) use ($term) {
                    return $query
                        ->where('name_ar', 'LIKE', "%{$term}%")
                        ->orWhere('name_en', 'LIKE', "%{$term}%")
                        ->orWhere('description_ar', 'LIKE', "%{$term}%")
                        ->orWhere('description_en', 'LIKE', "%{$term}%")
                        ->orWhere('type', 'LIKE', "%{$term}%")
                        ->orWhere('ProductID', $term);
                }
            )
            ->orWhere(function ($query) use ($term) {
                $query->whereHas('merchant', function ($query) use ($term) {
                    $query->where('merchant_users.name', 'LIKE', "%{$term}%")
                        ->orWhere('merchant_users.shop_name', 'LIKE', "%{$term}%");
                });
            })
            ->orWhereIn('id', function ($query) use ($term) {
                $query->select('products.id')
                    ->from('products')
                    ->where('private', '1')
                    ->where('active', '1')
                    ->where(
                        function ($query) use ($term) {
                            return $query
                                ->where('name_ar', 'LIKE', "%{$term}%")
                                ->orWhere('name_en', 'LIKE', "%{$term}%")
                                ->orWhere('description_ar', 'LIKE', "%{$term}%")
                                ->orWhere('description_en', 'LIKE', "%{$term}%")
                                ->orWhere('ProductID', $term);
                        }
                    )
                    ->where('product_user.user_id', get_user_id())
                    ->join('product_user', 'products.id', '=', 'product_user.product_id');
            })

            ->get();

        return response()->json($products);
    }


    public function search(Request $request)
    {

        $stateId = $_COOKIE['state_id'] ?? null;
        $cityId = $_COOKIE['city_id'] ?? null;
        $areaId = $_COOKIE['area_id'] ?? null;
        $selectedType = $_COOKIE['selected_type'] ?? null;


        $states_array = State::with([
            'cities.areas'
        ])->get(['id', 'name_ar'])->map(function ($state) {
            return [
                'id' => $state->id,
                'name' => $state->name_ar,
                'cities' => $state->cities->map(function ($city) {
                    return [
                        'id' => $city->id,
                        'name' => $city->name_ar,
                        'areas' => $city->areas->map(function ($area) {
                            return [
                                'id' => $area->id,
                                'name' => $area->name,
                            ];
                        })->toArray()
                    ];
                })->toArray()
            ];
        })->toArray();


        $search_inventories = Inventory::where(function ($q) use ($request) {
            $q->notPrivate()->active()
                ->whereHas('product', function ($query) use ($request) {
                    return $query
                        ->where('name_ar', 'LIKE', "%{$request->term}%")
                        ->orWhere('name_en', 'LIKE', "%{$request->term}%")
                        ->orWhere('description_ar', 'LIKE', "%{$request->term}%")
                        ->orWhere('description_en', 'LIKE', "%{$request->term}%")
                        ->orWhere('type', 'LIKE', "%{$request->term}%")
                        ->orWhere('ProductID', $request->term);
                });
        })->orWhere(function ($q) use ($request) {
            $q->private()->active()
                ->whereHas('product', function ($query) use ($request) {
                    return $query
                        ->where('name_ar', 'LIKE', "%{$request->term}%")
                        ->orWhere('name_en', 'LIKE', "%{$request->term}%")
                        ->orWhere('description_ar', 'LIKE', "%{$request->term}%")
                        ->orWhere('description_en', 'LIKE', "%{$request->term}%")
                        ->orWhere('ProductID', $request->term);
                })
                ->whereHas('users', function ($q) use ($request) {
                    $q->where('users.id', get_user_id());
                });
        })->get();


        //get brands
        $brands_id = [];
        $categories_id = [];
        foreach ($search_inventories as $inventory) {
            array_push($brands_id, $inventory->product->brand_id);
            array_push($categories_id, $inventory->product->category_id);
            array_push($categories_id, $inventory->product->subcategory_id);
        }

        if (count($brands_id)) {
            $filter_brands = Brand::whereIn('id', $brands_id)->get(); //get brands
        } else {
            $filter_brands = collect();
        }

        if (count($brands_id)) {
            $filter_categories = Category::whereIn('id', $categories_id)->get(); //get categories
        } else {
            $filter_categories = collect();
        }



        $inventories = Inventory::where(function ($q) use ($request, $selectedType, $stateId, $cityId, $areaId) {
            $q->notPrivate()->active()
                ->whereHas('product', function ($query) use ($request) {
                    return $query
                        ->where('name_ar', 'LIKE', "%{$request->term}%")
                        ->orWhere('name_en', 'LIKE', "%{$request->term}%")
                        ->orWhere('description_ar', 'LIKE', "%{$request->term}%")
                        ->orWhere('description_en', 'LIKE', "%{$request->term}%")
                        ->orWhere('type', 'LIKE', "%{$request->term}%")
                        ->orWhere('ProductID', $request->term);
                });
            if (isset($selectedType)) {
                $q->whereHas('merchant', function ($q) use ($stateId, $cityId, $areaId, $selectedType) {
                    if ($selectedType == 'state') {
                        $q->where('state_id', $stateId);
                    } elseif ($selectedType == 'city') {
                        $q->where('city_id', $cityId);
                    } elseif ($selectedType == 'area') {
                        $q->where('area_id', $areaId);
                    }
                });
            }
        })->orWhere(function ($q) use ($request, $selectedType, $stateId, $cityId, $areaId) {
            $q->private()->active()
                ->whereHas('product', function ($query) use ($request) {
                    return $query
                        ->where('name_ar', 'LIKE', "%{$request->term}%")
                        ->orWhere('name_en', 'LIKE', "%{$request->term}%")
                        ->orWhere('description_ar', 'LIKE', "%{$request->term}%")
                        ->orWhere('description_en', 'LIKE', "%{$request->term}%")
                        ->orWhere('ProductID', $request->term);
                })
                ->whereHas('users', function ($q) use ($request) {
                    $q->where('users.id', get_user_id());
                });
            if (isset($selectedType)) {
                $q->whereHas('merchant', function ($q) use ($stateId, $cityId, $areaId, $selectedType) {
                    if ($selectedType == 'state') {
                        $q->where('state_id', $stateId);
                    } elseif ($selectedType == 'city') {
                        $q->where('city_id', $cityId);
                    } elseif ($selectedType == 'area') {
                        $q->where('area_id', $areaId);
                    }
                });
            }
        })->orWhere(function ($query) use ($request, $selectedType, $stateId, $cityId, $areaId) {
            $query->whereHas('merchant', function ($query) use ($request) {
                $query->where('merchant_users.name', 'LIKE', "%{$request->term}%")
                    ->orWhere('merchant_users.shop_name', 'LIKE', "%{$request->term}%");
            });
            if (isset($selectedType)) {
                $query->whereHas('merchant', function ($q) use ($stateId, $cityId, $areaId, $selectedType) {
                    if ($selectedType == 'state') {
                        $q->where('state_id', $stateId);
                    } elseif ($selectedType == 'city') {
                        $q->where('city_id', $cityId);
                    } elseif ($selectedType == 'area') {
                        $q->where('area_id', $areaId);
                    }
                });
            }
        });

        // dd($inventories->get());


        if ($request->has('categories'))   //filter by category
        {
            $inventories->whereHas('product', function ($query) use ($request) {
                $query->whereIn('category_id', $request->categories)->orWhereIn('subcategory_id', $request->categories);
            });
        }


        if ($request->has('brands'))   //filter by brands
        {
            $inventories->whereHas('product', function ($query) use ($request) {
                $query->whereIn('brand_id', $request->brands);
            });
        }

        if ($request->has('prices'))   //filter by prices
        {
            $inventories->whereHas('product', function ($query) use ($request) {
                foreach ($request->prices as $price) {
                    $price = explode('-', $price);
                    $query->OrWhereBetween('price', $price);
                }
            });
        }
        $inventories = $inventories->orderBy('id', 'desc')->paginate(12);
        return view('front.pages.search.index', compact('inventories', 'filter_brands', 'filter_categories', 'states_array'));
    }
    public function page($slug)
    {
        $page = Page::active()->where('slug', $slug)->firstOrFail();
        return view('front.pages.page', compact('page'));
    }

    public function contact()
    {
        return view('front.pages.contact');
    }

    public function contact_submit(Request $request)
    {
        Message::create($request->all());
        session()->flash('success', __('Message sent successfully'));
        return redirect()->back();
    }

    public function about()
    {
        return view('front.pages.about');
    }

    public function inventory(Request $request)
    {
        $inventory = Inventory::with('merchant')
            ->active()->whereHas('product', function ($q) use ($request) {
                $q->where('slug', $request->slug);
            })->where('id', $request->inventory)->firstOrFail();

        $related_products = Product::active()->where('category_id', $inventory->product->category_id)->where('id', '!=', $inventory->product_id)->get();
        $related_inventories = Inventory::active()->whereHas('product', function ($q) use ($inventory) {
            $q->where('category_id', $inventory->product->category_id);
            $q->where('id', '!=', $inventory->product_id);
        })->where('id', '!=', $inventory->id)->groupBy('inventories.product_id')->get();
        return view('front.pages.inventory.index', compact('inventory', 'related_inventories'));
    }

    public function product(Request $request)
    {
        if ($request->pr) {
            $product = Product::with('merchant')
                ->active()->where('id', $request->pr)->firstOrFail();
        } else {
            $product = Product::with('merchant')
                ->active()->where('slug', $request->slug)->firstOrFail();
        }

        $related_products = Product::active()->where('category_id', $product->category_id)->where('id', '!=', $product->id)->get();
        // dd($product);
        if (session('has_store'))
            return view('front.pages.store.product.index', compact('product', 'related_products'));
        else
            return view('front.pages.product.index', compact('product', 'related_products'));
    }


    public function change_locale($lang)
    {
        session()->put('locale', $lang);

        return redirect()->back();
    }

    public function add_code_for_all_products()
    {
        $products = Product::whereNull('ProductID')->get();
        // dd($products->toArray());

        foreach ($products as $product) {
            // do {
            $product_id = substr(number_format(time() * rand(1, 99999), 0, '', ''), 0, 6);
            // dump($product_id);
            $product->ProductID = $product_id;
            $product->save();
            //  } while ( Product::where( 'ProductID', $product_id )->exists() );
        }
    }


    public function products()
    {
        $states_array = State::with([
            'cities.areas'
        ])->get(['id', 'name_ar'])->map(function ($state) {
            return [
                'id' => $state->id,
                'name' => $state->name_ar,
                'cities' => $state->cities->map(function ($city) {
                    return [
                        'id' => $city->id,
                        'name' => $city->name_ar,
                        'areas' => $city->areas->map(function ($area) {
                            return [
                                'id' => $area->id,
                                'name' => $area->name,
                            ];
                        })->toArray()
                    ];
                })->toArray()
            ];
        })->toArray();

        $categories_id = DB::table('categories')->select('categories.id')
            ->where('category_user.user_id', get_user_id())
            ->join('category_user', 'categories.id', '=', 'category_user.category_id')->get()->pluck('id')->toArray();

        // $categories_show = Category::active()->where('parent_id', 0)->with(['category_products', 'subcategories' => function ($query) use ($categories_id) {
        //     $query->where('active', true);
        //     if (count($categories_id) > 0) {
        //         $query->whereIn('id', $categories_id);
        //     }
        // }])
        //     ->get();
        if (count($categories_id) > 0) {
            $categories_show = Category::active()->where('parent_id', 0)->with(['category_products', 'subcategories' => function ($query) use ($categories_id) {
                $query->where('active', true);
                $query->whereIn('id', $categories_id);
            }])->get();
        } else {
            $categories_show = collect(); // فاضي - مش عنده categories
        }

        return view('front.pages.store.index', compact('categories_show', 'states_array'));
    }


    public function products2()
    {
        // dd(\Request::segment(1));
        $categories_show = Category::active()->where('parent_id', 0)->with(['category_products', 'subcategories' => function ($query) {
            $query->where('active', true);
            $query->whereIn('id', function ($query) {
                $query->select('categories.id')
                    ->from('categories')
                    ->where('category_user.user_id', get_user_id())
                    ->join('category_user', 'categories.id', '=', 'category_user.category_id');
            });
        }])->get();

        return view('front.pages.store.index', compact('categories_show'));
    }

    public function test(Request $request) {}

    public function orderReceipt($id)
    {
        try {
            $id = $this->decryptAES($id, config('app.encrypt_key'));
            $order = Order::with(['city', 'state'])->where('id', $id)->firstOrFail();
            return view('front.receipt', compact('order'));
        } catch (\Exception $e) {
            abort(404, 'Page not found');
        }
    }


    // MS GET Banners Store
    public function bannerRedirect($store_slug, Banner $banner)
    {
        // التأكد من وجود المتجر
        $storeUser = User::where('store_name_en', $store_slug)->firstOrFail();

        // أمان: البانر تابع للمتجر نفسه
        // if ($banner->user_id != $storeUser->id) {
        //     abort(404);
        // }
        if (!$banner->isPublic && $banner->user_id != $storeUser->id) {
            abort(404);
        }

        switch ($banner->link_type) {

            case 'product':
                if (!$banner->link_id) {
                    return redirect()->route('store.main', ['store_slug' => $store_slug]);
                }

                // جلب الـ Inventory مع المنتج المرتبط
                $inventory = Inventory::with('product')
                    ->where('id', $banner->link_id)
                    ->firstOrFail();

                // dd($inventory->merchant->store_name);

                // تحقق من وجود session('has_store') لتحديد نوع الرابط
                $url = session('has_store')
                    ? route('store_inventory', [
                        'store_slug' => $store_slug,
                        'slug'       => $inventory->product->slug
                    ]) . '?inventory=' . $inventory->id
                    : route('inventory', $inventory->product->slug) . '?inventory=' . $inventory->id;

                return redirect($url);

            case 'external':
                if ($banner->link_url) {
                    return redirect()->away($banner->link_url);
                }
                return redirect()->route('store.main', ['store_slug' => $store_slug]);

            default:
                return redirect()->route('store.main', ['store_slug' => $store_slug]);
        }
    }
}
