<?php

namespace App\Http\Controllers\Api;

use App\Models\City;
use App\Models\User;
use App\Models\Brand;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Inventory;
use App\Models\OrderProduct;
use Illuminate\Http\Request;
use App\Models\OrderProductOption;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\ProductResource;
use App\Models\AttributeInventoryOption;
use App\Http\Resources\InventoryResource;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Api\ApiController;

class ProductsController extends Controller
{
    protected $api;

    public function __construct(ApiController $api)
    {
        $this->api = $api;
    }

    public function index()
    {
        $inventories = Inventory::with(['product', 'product.category', 'images', 'merchant']) // 'storehouse'
            ->whereHas('users', function ($query) {
                $query->where('users.id', session()->get('store_id'));
            })
            ->stock()
            ->orderBy('id', 'desc')
            ->paginate(18);
        // // 18 منتج في الصفحة



        return response()->json([
            'products' => ProductResource::collection($inventories),
            'meta' => [
                'total' => $inventories->total(),
                'per_page' => $inventories->perPage(),
                'current_page' => $inventories->currentPage(),
                'last_page' => $inventories->lastPage(),
            ]
        ]);
    }
    public function show($store_id, $product_id)
    {

        $store = User::active()->where('id', $store_id)->first();

        $inventory = Inventory::with('merchant')
            ->active()
            ->where('id', $product_id)
            ->firstOrFail();

        $related_inventories = Inventory::active()
            ->whereHas('product', function ($q) use ($inventory) {
                $q->where('category_id', $inventory->product->category_id)
                    ->where('id', '!=', $inventory->product_id);
            })
            ->where('id', '!=', $inventory->id)
            ->distinct('product_id')
            ->get();



        // 5- الرد النهائي
        return response()->json([
            'status'  => 'success',
            'store'  => $store->store_name_en,
            'product' => new ProductResource($inventory),
            'related_products' => ProductResource::collection($related_inventories),
        ]);
    }

    public function search(Request $request, $store_id)
    {
        $term = $request->term;
        $stateId = $request->state_id;
        $cityId = $request->city_id;
        $areaId = $request->area_id;
        $selectedType = $request->selected_type;
        $merchantId = User::active()->where('id', $store_id)->first();
        // dd($merchantId);


        $inventories = Inventory::with([
            'product',
            'images',
            'merchant',
            'brand'
        ])->where(function ($main) use ($term, $merchantId) {

            // ================= PUBLIC PRODUCTS =================
            $main->where(function ($q) use ($term) {
                $q->notPrivate()->active()
                    ->whereHas('product', function ($query) use ($term) {
                        $query->where('name_ar', 'LIKE', "%$term%")
                            ->orWhere('name_en', 'LIKE', "%$term%")
                            ->orWhere('description_ar', 'LIKE', "%$term%")
                            ->orWhere('description_en', 'LIKE', "%$term%")
                            ->orWhere('ProductID', $term);
                    });
            })

                // ================= PRIVATE PRODUCTS =================
                ->orWhere(function ($q) use ($term, $merchantId) {
                    $q->private()->active()
                        ->whereHas('product', function ($query) use ($term) {
                            $query->where('name_ar', 'LIKE', "%$term%")
                                ->orWhere('name_en', 'LIKE', "%$term%")
                                ->orWhere('description_ar', 'LIKE', "%$term%")
                                ->orWhere('description_en', 'LIKE', "%$term%");
                        });

                    $q->whereHas('users', function ($u) use ($merchantId) {
                        $u->where('users.id', $merchantId->id);
                    });
                    // dd($q);
                });

            // ================= SEARCH BY INVENTORY ID =================
            if (is_numeric($term)) {
                $main->orWhere('inventories.id', $term);
            }
        });
        // dd($inventories);

        /* ================= LOCATION FILTER ================= */
        if ($selectedType) {
            $inventories->whereHas('merchant', function ($q) use ($selectedType, $stateId, $cityId, $areaId) {
                if ($selectedType === 'state') {
                    $q->where('state_id', $stateId);
                } elseif ($selectedType === 'city') {
                    $q->where('city_id', $cityId);
                } elseif ($selectedType === 'area') {
                    $q->where('area_id', $areaId);
                }
            });
        }

        /* ================= CATEGORY FILTER ================= */
        if ($request->filled('categories')) {
            $inventories->whereHas('product', function ($q) use ($request) {
                $q->whereIn('category_id', $request->categories)
                    ->orWhereIn('subcategory_id', $request->categories);
            });
        }

        /* ================= BRAND FILTER ================= */
        if ($request->filled('brands')) {
            $inventories->whereHas('product', function ($q) use ($request) {
                $q->whereIn('brand_id', $request->brands);
            });
        }

        /* ================= PRICE FILTER ================= */
        if ($request->filled('prices')) {
            $inventories->whereHas('product', function ($q) use ($request) {
                $q->where(function ($priceQuery) use ($request) {
                    foreach ($request->prices as $price) {
                        [$from, $to] = explode('-', $price);
                        $priceQuery->orWhereBetween('price', [$from, $to]);
                    }
                });
            });
        }

        /* ================= PAGINATION ================= */
        $inventories = $inventories
            ->orderByDesc('id')
            ->paginate(12);

        /* ================= FILTER DATA ================= */
        $brandIds = $inventories->pluck('product.brand_id')->unique()->filter();
        $categoryIds = $inventories->pluck('product.category_id')
            ->merge($inventories->pluck('product.subcategory_id'))
            ->unique()
            ->filter();

        return response()->json([
            'status' => 'success',
            'products' => ProductResource::collection($inventories),
            'filters' => [
                'brands' => Brand::whereIn('id', $brandIds)->get(['id', 'name_ar']),
                'categories' => Category::whereIn('id', $categoryIds)->get(['id', 'name_ar']),
            ],
            'pagination' => [
                'total' => $inventories->total(),
                'current_page' => $inventories->currentPage(),
                'last_page' => $inventories->lastPage(),
            ]
        ]);
    }
}
