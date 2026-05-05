<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\ProductResource;
use App\Http\Controllers\Api\ApiController;
use App\Models\Product;
use Illuminate\Pagination\Paginator;

class ProductsController extends Controller
{
    protected $api;

    public function __construct(ApiController $api)
    {
        $this->api=$api;
    }

    public function index()
    {
        $products=Product::active()->with(['category','subcategory'])->paginate(10);

        $data=ProductResource::collection($products)->appends('meta');

        return $this->api->response('200','success',$data);

    }

    public function show($id)
    {
        $product=Product::with(['category','subcategory'])->where('id',$id)->firstOrFail();
        $data=ProductResource::make($product);

        return $this->api->response('200','success',$data);
        
    }

    public function category_products($category_id,Request $request)
    {
        $products=Product::active()->with(['category','subcategory'])->where('category_id',$category_id)->paginate(10);

        $data=ProductResource::collection($products)->appends('meta');

        return $this->api->response('200','success',$data);
    }

    public function subcategory_products($subcategory_id,Request $request)
    {
        $products=Product::active()->with(['category','subcategory'])->where('subcategory_id',$subcategory_id)->paginate(10);

        $data=ProductResource::collection($products)->appends('meta');

        return $this->api->response('200','success',$data);
    }
}
