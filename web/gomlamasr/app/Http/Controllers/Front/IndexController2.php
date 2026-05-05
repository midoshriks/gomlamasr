<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Brand;
use App\Models\City;
use App\Models\State;
use App\Models\Page;
use App\Models\Setting;
use App\Models\Message;
use URL;
use Input;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Pagination\LengthAwarePaginator;

class IndexController2 extends Controller
{
    public function index()
    {

        $categories_show=Category::active()->where('parent_id',0)->with('category_products')->take(8)->get();

        $new_arrivals=Product::active()->orderBy('id','desc')->take(12)->get();

        $best_selling=Product::active()->orderBy('selling_count','desc')->take(12)->get();

        $brands=Brand::with('image')->get();

        $setting=Setting::where('key','info')->first();

        $setting=json_decode($setting->value);

        $video_title='video_title_'.app()->getLocale();

        $video_description='video_description_'.app()->getLocale();

        $video_title=$setting->$video_title;
        $video_description=$setting->$video_description;


        return view('front.pages.index',compact('categories_show','new_arrivals','best_selling','brands','video_title','video_description'));
    }

    public function brand($slug,Request $request)
    {
        $brand=Brand::where('slug',$slug)->with('products')->firstOrFail();

        $categories_arr=[];

        foreach($brand->products as $product)
        {
            array_push($categories_arr,$product->category_id);
            array_push($categories_arr,$product->subcategory_id);
        }

        if(count($categories_arr))
        {
            $filter_categories=Category::active()->whereIn('id',$categories_arr)->get();//filtering categories
        }
        else{
            $filter_categories=collect();
        }


        //filters for products
        $products=Product::active()->where('brand_id',$brand->id);

        if($request->has('categories')) //filter by categories
        {
            $products->where(function($query)use($request){
                $query->whereIn('category_id',$request->categories)->orWhereIn('subcategory_id',$request->categories);
             });
        }

        if($request->has('prices'))   //filter by prices
        {
            $products->where(function($query)use($request){
                foreach($request->prices as $price)
                {
                    $price=explode('-',$price);
                    $query->OrWhereBetween('price',$price);
                }
            });
        }
        $products=$products->paginate(12);

        return view('front.pages.brands.index',compact('brand','products','filter_categories'));
    }

    public function arrayPaginator($array, $request)
    {
        $page = $request->page;
        $perPage = 10;
        $offset = ($page * $perPage) - $perPage;

        return new LengthAwarePaginator(array_slice($array, $offset, $perPage, true), count($array), $perPage, $page,
        ['path' => $request->url(), 'query' => $request->query()]);
    }

    public function category(Request $request)
    {
        $category = Category::active()->with('brands')->where([['slug',$request->slug],['parent_id',0]])->firstOrFail();


        $user_id = auth()->user()->id;
        // //get products
        // $private_category_products = Product::private()->active()->where('category_id',$category->id)->whereHas('users', function($q) use($user_id) {
        //     $q->where('user_id', $user_id);
        // });

        // dd($private_category_products->toArray() , $category->id);
        // $category_products = Product::notPrivate()->active()->where('category_id',$category->id);
        DB::enableQueryLog();
        $category_products = Product::notPrivate()->active()
            ->where('category_id',$category->id)
            ->orWhereIn('id',function($query) use($user_id) {
                $query->select('products.id')
                      ->from('products')
                      ->where('private','1')
                      ->where('product_user.user_id',$user_id)
                      ->join('product_user', 'products.id', '=', 'product_user.product_id');
            });

        // $products = DB::select('
        // SELECT
        //     products.id,
        //     products.private,
        //     products.name_ar
        // FROM
        //     products
        // WHERE private = ? AND subcategory_id = ?  OR
        // Id IN (
        //     SELECT
        //         products.id
        //     FROM
        //         products
        //     INNER JOIN product_user ON products.id = product_user.product_id
        //     WHERE
        //         products.private = ?  AND
        //         product_user.user_id = ?
        // )',['0' , '51' , '1' , '969']);
        // $products = $this->arrayPaginator($products, $request);
        // dd(DB::getQueryLog());

        if($request->has('categories'))   //filter by subcategories
        {
            $category_products->whereIn('subcategory_id',$request->categories);
        }

        if($request->has('brands'))   //filter by brands
        {
            $category_products->whereIn('brand_id',$request->brands);
        }

        if($request->has('prices'))   //filter by prices
        {
                $category_products->where(function($query)use($request){
                    foreach($request->prices as $price)
                    {
                        $price=explode('-',$price);
                        $query->OrWhereBetween('price',$price);
                    }
                });
        }

        $category_products=$category_products->orderBy('id', 'desc')->paginate(12);
        // dd(DB::getQueryLog());
        // dd($category_products);

        if (session('has_store'))
            return view('front.pages.store.category',compact('category','category_products'));
        else
            return view('front.pages.categories.category',compact('category','category_products'));
    }

    public function subcategory(Request $request)
    {
        $subcategory=Category::active()->with(['parent'])->where([['slug',$request->slug],['parent_id','!=',0]])->firstOrFail();

        //get products
        $subcategory_products=Product::active()->where('subcategory_id',$subcategory->id);

        if($request->has('brands'))   //filter by brands
        {
            $subcategory_products->whereIn('brand_id',$request->brands);
        }

        if($request->has('prices'))   //filter by prices
        {
            $subcategory_products->where(function($query)use($request){
                foreach($request->prices as $price)
                {
                    $price=explode('-',$price);
                    $query->OrWhereBetween('price',$price);
                }
            });
        }

        $subcategory_products=$subcategory_products->orderBy('id','desc')->paginate(12);
        if (session('has_store'))
            return view('front.pages.store.subcategory',compact('subcategory','subcategory_products'));
        else
            return view('front.pages.categories.subcategory',compact('subcategory','subcategory_products'));
    }

    public function setView($view)
    {
        session()->put('view',$view);
        return redirect()->back();
    }


    public function add_to_cart($id , Request $request)
    {
       $cart=session()->get('cart');

        if(!$cart)
            $cart=[];

        $item = [];


        // dd($request['attributes']);




        if(!collect($cart)->contains('id', $id))
        {
            $product=Product::active()->with(['images','merchant'])->where('id' , $id)->first();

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
            foreach($request['attributes'] as $attribute){
                if (Str::contains($attribute['name'], 'radio') ) {
                    $item['attributes'][] = $attribute;
                }
            }

            // dd($product->toArray());

            // dd(count($cart)>0 , $cart[0]['storehouse']  , $product->storehouse);
            if(count($cart)>0 && $cart[0]['storehouse'] != $product->storehouse){
                return response()->json([
                    'status'=> false,
                    'message' => __('All items in the basket must be from a main or private store'),
                ]);
            }

            $merchant_ids = collect($cart)->pluck('merchant_id')->toArray();
            // dd(count($cart)>0 , $product->storehouse == 'private' , count(array_diff($merchant_ids , [$product->merchant_id])) > 0);
            if(count($cart)>0 && $product->storehouse == 'private' && count(array_diff($merchant_ids , [$product->merchant_id])) > 0){
                return response()->json([
                    'status'=> false,
                    'message' => __('The invoice must be completed from a special store: '). $cart[0]['shop_name'],
                ]);
            }

            if($product->stock){
                array_push($cart,$item);
                session()->put('cart',$cart);
                // $product=Product::where('id',$id)->increment('selling_count',1);//increment selling
                return response()->json([
                    'status'=> true,
                    'message' => __('product added to cart successfully'),
                    'product' => $product,
                    'cart' => count(session()->get('cart')),
                ]);
            }else{
                return response()->json([
                    'status'=> false,
                    'message' => __('product not available in stock'),
                ]);

            }
       }else{
        return response()->json([
            'status'=> false,
            'message' => __('product already in cart'),
        ]);
       }

    }

    public function delete_cart_item($id , Request $request)
    {
        $cart=session()->get('cart');
        // dd(in_array($request->id,collect($cart)->pluck('id')->toArray()));
        $carts_id = collect($cart)->pluck('id')->toArray();
        if(in_array($request->id,$carts_id))
        {
            foreach($carts_id as $key=>$value)
            {
                // dd($value);
                if($value==$request->id)
                {
                    unset($cart[$key]);
                }
                session()->put('cart',$cart);
             }
        }

        return $response=[count(session()->get('cart')),formated_price(calculateCart())];
    }

    public function add_to_favourite($id)
    {
       $favourite=session()->get('favourite');

       if(!$favourite)
       $favourite=[];

       if(!in_array($id,$favourite))
       {
            array_push($favourite,$id);
            session()->put('favourite',$favourite);
            return 200;
       }
       else{
            foreach($favourite as $key=>$value)
            {
                if($value==$id)
                {
                    unset($favourite[$key]);
                }
            }
            session()->put('favourite',$favourite);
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
        $cities=City::where('state_id',$state_id)->active()->get();

        return response()->json($cities);
    }

    public function wishlist()
    {
        $favourite_products=Product::active()->whereIn('id',session()->get('favourite'))->get();
        return view('front.pages.cart.wishlist',compact('favourite_products'));
    }

    public function successMessage()
    {
        $message=session()->get('message');
        return view('front.pages.success_message',compact('message'));
    }

    public function getCityShipping($city_id)
    {
        $city=City::find($city_id);
        return response()->json($city->price);
    }

    public function search_ajax(Request $request)
    {
        $products = Product::query()
        ->active()
        ->where(
            function($query) use($request){
             return $query
                ->where('name_ar', 'LIKE', "%{$request->term}%")
                ->orWhere('name_en', 'LIKE', "%{$request->term}%")
                ->orWhere('description_ar', 'LIKE', "%{$request->term}%")
                ->orWhere('description_en', 'LIKE', "%{$request->term}%")
                ->orWhere('ProductID', $request->term);

            })
        ->get();

        return response()->json($products);
    }


    public function search(Request $request)
    {
        $search_products = Product::query()
        ->active()
        ->where(
            function($query) use($request){
             return $query
                ->where('name_ar', 'LIKE', "%{$request->term}%")
                ->orWhere('name_en', 'LIKE', "%{$request->term}%")
                ->orWhere('description_ar', 'LIKE', "%{$request->term}%")
                ->orWhere('description_en', 'LIKE', "%{$request->term}%")
                ->orWhere('ProductID', $request->term);
            })
        ->get();



        //get brands
        $brands_id=[];
        $categories_id=[];

        foreach($search_products as $product)
        {
           array_push($brands_id,$product->brand_id);
           array_push($categories_id,$product->category_id);
           array_push($categories_id,$product->subcategory_id);
        }

        if(count($brands_id))
        {
            $filter_brands=Brand::whereIn('id',$brands_id)->get();//get brands
        }
        else{
            $filter_brands=collect();
        }

        if(count($brands_id))
        {
            $filter_categories=Category::whereIn('id',$categories_id)->get();//get categories
        }
        else{
            $filter_categories=collect();
        }


        $products = Product::query()
        ->active()
        ->where(
            function($query) use($request){
             return $query
                ->where('name_ar', 'LIKE', "%{$request->term}%")
                ->orWhere('name_en', 'LIKE', "%{$request->term}%")
                ->orWhere('description_ar', 'LIKE', "%{$request->term}%")
                ->orWhere('description_en', 'LIKE', "%{$request->term}%")
                ->orWhere('ProductID', $request->term);
            });

        if($request->has('categories'))   //filter by category
        {
           $products->where(function($query)use($request){
               $query->whereIn('category_id',$request->categories)->orWhereIn('subcategory_id',$request->categories);
            });
        }


        if($request->has('brands'))   //filter by brands
        {
           $products->where(function($query)use($request){
               $query->whereIn('brand_id',$request->brands);
            });
        }

        if($request->has('prices'))   //filter by prices
        {
            $products->where(function($query)use($request){
                foreach($request->prices as $price)
                {
                    $price=explode('-',$price);
                    $query->OrWhereBetween('price',$price);
                }
            });
        }

        $products=$products->paginate(12);

        $view = (session('has_store')) ? 'front.pages.store.search.index' : 'front.pages.search.index';
        return view($view,compact('products','filter_brands','filter_categories'));

    }

    public function page($slug)
    {
        $page=Page::active()->where('slug',$slug)->firstOrFail();
        return view('front.pages.page',compact('page'));
    }

    public function contact()
    {
        return view('front.pages.contact');
    }

    public function contact_submit(Request $request)
    {
        Message::create($request->all());
        session()->flash('success',__('Message sent successfully'));
        return redirect()->back();
    }

    public function about()
    {
        return view('front.pages.about');
    }

    public function product(Request $request)
    {
        $product=Product::with('merchant')->active()->where('slug',$request->slug)->firstOrFail();
        $related_products=Product::active()->where('category_id',$product->category_id)->where('id','!=',$product->id)->get();

        if (session('has_store'))
            return view('front.pages.store.product.index',compact('product','related_products'));
        else
            return view('front.pages.product.index',compact('product','related_products'));
    }


    public function change_locale($lang)
    {
        session()->put('locale',$lang);

        return redirect()->back();
    }

    public function add_code_for_all_products(  )
    {
        $products = Product::whereNull('ProductID')->get();
        // dd($products->toArray());

        foreach ($products as $product) {
            // do {
                $product_id = substr(number_format(time()*rand(1,99999) ,0,'',''),0,6);
                // dump($product_id);
                $product->ProductID = $product_id;
                $product->save();
            //  } while ( Product::where( 'ProductID', $product_id )->exists() );
        }
    }




    public function products()
    {
        // dd(\Request::segment(1));
        $categories_show = Category::active()->where('parent_id',0)->with(['category_products' , 'subcategories'=> function($query){
            $query->where('active' ,true);
        }])->take(12)->get();

        return view('front.pages.store.index',compact('categories_show'));
    }

    public function test(Request $request){
        dd(url('imgs/logo.png'));
        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://asstinterview.com/test',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => array(
                'name' => 'ahmed',
                'file'=> new CURLFILE('/C:/Users/ahmed/Desktop/لبس/9fcf7e64-b8d4-4d38-8e23-be9be278e95f.jpg')
            ),
          CURLOPT_HTTPHEADER => array(
            'Cookie: XSRF-TOKEN=eyJpdiI6IkJZMGVxTllYR1pKbjVyVUVTRmdcL1pnPT0iLCJ2YWx1ZSI6InhPbThsdUdyUVhrQ3ZhK2VjYUxoRTJDUDY5ckJhWGttNUZQNk54NExnNnJuRFZTRHlXYXlVV1NTSlJxQ2hKSVwvIiwibWFjIjoiYjE5NzBhODIxNTE1YmQzYjliZjk1ZTFmYTdhZmViMTM2NDY1ZWE2NWJhODYwMmM5YzYzZDBhNzA1NzRhODhiNyJ9; asst_interview_session=eyJpdiI6IjF1VGEwcmh2WkFRTUxjY3hXMHJNbEE9PSIsInZhbHVlIjoibWdWNDNxcUJmYmhqVmRcLzlqQ2dWYWxCUENaMlp2RHFOK3QwZENtQzFWRnhaXC9sRFpXZVZxU2d1bFwvOUZrbWJ3ViIsIm1hYyI6Ijg0ZjI4ZTIxN2Y4NDkzYTkyODg1OWZjNWI3NGE5ODU5NDIwZTBiYWExNjExOWE1ZDgyZmRiNDYxYWU2MjMzYmUifQ%3D%3D'
          ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        // echo $response;

        dd($response);
        // dd($request->slug , $request->category_slug);
        // $users =User::select('id')->get()->pluck('id');
        // // dd($users);
        // Product::find(337)->notification()->attach($users);
    }
}
