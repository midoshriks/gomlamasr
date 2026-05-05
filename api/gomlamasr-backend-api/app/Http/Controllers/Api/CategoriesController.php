<?php

namespace App\Http\Controllers\Api;

use App\Models\Category;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\InventoryResource;
use App\Http\Controllers\Api\ApiController;

class CategoriesController extends Controller
{
    protected $api;

    public function __construct(ApiController $api)
    {
        $this->api = $api;
    }

    public function index($store_id)
    {
        $categories_id = DB::table('category_user')
            ->where('user_id', $store_id)
            ->pluck('category_id')
            ->toArray();

        // parent categories اللي ليها Subcategory ضمن ids
        $parent_ids = Category::whereIn('id', $categories_id)
            ->pluck('parent_id')
            ->unique()
            ->toArray();

        $categories = Category::active()
            ->whereIn('id', $parent_ids)  // فلترة ال parents بس
            ->with([
                'subcategories' => function ($query) use ($categories_id) {
                    $query->where('active', true)
                        ->whereIn('id', $categories_id);
                }
            ])
            ->paginate(10);

        $vat = CategoryResource::collection($categories)->additional([
            'meta' => [
                'total'        => $categories->total(),
                'per_page'     => $categories->perPage(),
                'current_page' => $categories->currentPage(),
            ]
        ]);

        return $this->api->response('200', 'success', $vat);
    }

    public function category($store_id, $category_id)
    {
        // 1. نتأكد إن الـcategory مرتبط بالمتجر
        $categories_id = DB::table('categories')
            ->join('category_user', 'categories.id', '=', 'category_user.category_id')
            ->where('category_user.user_id', $store_id)
            ->pluck('categories.id')
            ->toArray();
        // dd($category_id, $categories_id);


        $category = Category::active()
            ->where('id', $category_id)
            ->where('parent_id', 0)
            ->with(['brands', 'subcategories' => function ($q) {
                $q->active();
            }])
            ->firstOrFail();

        // 3. منتجات الكاتيجوري الأساسي
        $main_products = Inventory::where(function ($q) use ($category) {
            $q->notPrivate()->active()
                ->whereHas('product', fn($p) => $p->where('category_id', $category->id));
        })
            ->orWhere(function ($q) use ($category, $store_id) {
                $q->private()->active()
                    ->whereHas('product', fn($p) => $p->where('category_id', $category->id))
                    ->whereHas('users', fn($u) => $u->where('users.id', $store_id));
            })
            ->stock()
            ->orderByDesc('id')
            ->paginate(12);

        // 4. لكل subcategory هات بياناته مع منتجاته
        $subcategoriesData = [];
        foreach ($category->subcategories as $sub) {
            $subProducts = Inventory::where(function ($q) use ($sub) {
                $q->notPrivate()->active()
                    ->whereHas('product', fn($p) => $p->where('subcategory_id', $sub->id));
            })
                ->orWhere(function ($q) use ($sub, $store_id) {
                    $q->private()->active()
                        ->whereHas('product', fn($p) => $p->where('subcategory_id', $sub->id))
                        ->whereHas('users', fn($u) => $u->where('users.id', $store_id));
                })
                ->stock()
                ->orderByDesc('id')
                ->paginate(12);

            $subcategoriesData[] = [
                'id'       => $sub->id,
                'name'     => $sub->name,
                'products' => ProductResource::collection($subProducts),
                'meta'     => [
                    'total'        => $subProducts->total(),
                    'per_page'     => $subProducts->perPage(),
                    'current_page' => $subProducts->currentPage(),
                ],
            ];
        }

        // 5. الـResponse النهائي
        return $this->api->response('200', 'success', [
            'category' => [
                'id'          => $category->id,
                'name'        => $category->name,
                'brands'      => $category->brands->pluck('name'),
            ],
            'products'      => ProductResource::collection($main_products)->additional([
                'meta' => [
                    'store_id'        => $store_id,
                ]
            ]),
            'products_meta' => [
                'total'        => $main_products->total(),
                'per_page'     => $main_products->perPage(),
                'current_page' => $main_products->currentPage(),
            ],
            'subcategories' => $subcategoriesData,
        ]);
    }


    public function subcategory(Request $request, $store_id, $subcategory_id)
    {
        $categories_id = DB::table('categories')
            ->join('category_user', 'categories.id', '=', 'category_user.category_id')
            ->where('category_user.user_id', $store_id)
            ->pluck('categories.id')
            ->toArray();

        if (!in_array($subcategory_id, $categories_id)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Sub-category not found for this store'
            ], 404);
        }

        $subcategory = Category::active()
            ->where('id', $subcategory_id)
            ->where('parent_id', '!=', 0) // parent_id مش 0 عشان يبقى تابع لرئيسي
            ->firstOrFail();

        $subcategory_products = Inventory::where(function ($q) use ($subcategory) {
            $q->notPrivate()->active()
                ->whereHas('product', function ($q) use ($subcategory) {
                    $q->where('subcategory_id', $subcategory->id);
                    $q->where('category_id', $subcategory->parent_id); // لازم يكون تابع للكاتيجوري الرئيسي
                });
        })
            ->orWhere(function ($q) use ($subcategory, $store_id) {
                $q->private()->active()
                    ->whereHas('product', function ($q) use ($subcategory) {
                        $q->where('subcategory_id', $subcategory->id);
                        $q->where('category_id', $subcategory->parent_id); // لازم يكون تابع للكاتيجوري الرئيسي
                    })
                    ->whereHas('users', function ($q) use ($store_id) {
                        $q->where('users.id', $store_id); // get_user_id()
                    });
            })
            ->stock()
            ->orderByDesc('id')
            // ->paginate(12);
            // ->paginate(200);
            // ✅ بعد — خلّيه يقبل page_size من الـ request
            ->paginate($request->get('page_size', 50));


        // 4:  Response
        return $this->api->response('200', 'success', [
            'subcategory' => new CategoryResource($subcategory),
            'products'    => ProductResource::collection($subcategory_products)
                ->additional([
                    'meta' => [
                        'total'        => $subcategory_products->total(),
                        'per_page'     => $subcategory_products->perPage(),
                        'current_page' => $subcategory_products->currentPage(),
                    ]
                ]),
        ]);
    }
}
