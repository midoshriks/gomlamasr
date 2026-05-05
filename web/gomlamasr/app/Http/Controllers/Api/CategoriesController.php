<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Resources\CategoryResource;
use App\Http\Controllers\Api\ApiController;

class CategoriesController extends Controller
{
    protected $api;

    public function __construct(ApiController $api)
    {
        $this->api = $api;
    }

    public function index()
    {
        $categories = Category::where('parent_id', 0)->active()->with(['subcategories'])->paginate(10);

        $data = CategoryResource::collection($categories)->appends('meta');

        return $this->api->response('200', 'success', $data);
    }

    public function show($id)
    {
        $category = Category::active()->where('id', $id)->with('subcategories')->firstOrFail();
        $data = CategoryResource::make($category);

        return $this->api->response('200', 'success', $data);
    }
}
