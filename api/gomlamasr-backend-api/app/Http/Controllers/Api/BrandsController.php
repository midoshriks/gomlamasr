<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Product;
use App\Http\Resources\ProductResource;
use App\Http\Resources\BrandResource;
use App\Http\Controllers\Api\ApiController;


class BrandsController extends Controller
{
    protected $api;

    public function __construct(ApiController $api)
    {
        $this->api=$api;
    }

    public function index()
    {
       $brands=Brand::paginate(10);

        $data=Brand::collection($brands)->appends('meta');

        return $this->api->response('200','success',$data);
    }

    public function show($brand_id)
    {
        $brand=Brand::where('id',$brand_id)->firstOrFail();
        
        $data=BrandResource::make($brand);
        
        return $this->api->response('200','success',$data);
    }

    
    public function products($brand_id)
    {
        $products=Product::active()->where('brand_id',$brand_id)->with(['category','subcategory'])->paginate(10);
      
        $data=ProductResource::collection($products)->appends('meta');
        
        return $this->api->response('200','success',$data);
    }
}
