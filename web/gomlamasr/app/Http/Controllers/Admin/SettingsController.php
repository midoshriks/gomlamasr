<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Currency;
use App\Models\Inventory;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\JsonResponse;

class SettingsController extends Controller
{
    /**
     * assign roles
     */
    public function __construct()
    {
        $this->middleware('can:edit_setting',     ['only' => ['edit', 'update']]);
    }

    public function edit()
    {
        $setting = Setting::where('key', 'info')->first();
        $setting = json_decode($setting->value);

        $delivery_setting = Setting::where('key', 'delivery')->first();
        $delivery_setting = json_decode($delivery_setting->value);

        // dd($delivery_setting);

        return view('admin.pages.settings.edit', compact('setting', 'delivery_setting'));
    }

    public function update(Request $request)
    {
        $setting = [];


        foreach ($request->except('_token', '_method', 'delivery') as $key => $value) {
            $setting[$key] = $value;
        }
        // dd($setting);
        $setting = json_encode($setting);

        Setting::where('key', 'info')->update(['value' => $setting]);

        if ($request->has('logo')) {
            $logo = $request->file('logo');
            $logo->move('imgs', 'logo.png');
        }

        if ($request->has('category_cover')) {
            $category_cover = $request->file('category_cover');
            $category_cover->move('assets/front/img', 'no-cover.jpg');
        }

        if ($request->has('product_image')) {
            $product_image = $request->file('product_image');
            $product_image->move('assets/front/img', 'no-image.jpg');
        }

        if ($request->has('video_cover')) {
            $video_cover = $request->file('video_cover');
            $video_cover->move('assets/front/img/slides', 'slide_home_1.jpg');
        }

        if ($request->has('video')) {
            $video = $request->file('video');
            $video->move('assets\front\video', 'intro.mp4');
        }


        if ($request->banners) {

            foreach ($request->banners as $banner) {
                if (isset($banner['file'])) {
                    $file = $banner['file'];
                    $name = time() . Str::random(4) . '.' . $file->getClientOriginalExtension();
                    $file->move('uploads/banners', $name);
                    Banner::create([
                        'name' => $name,
                        'path' => 'uploads/banners/' . $name,
                        'link_type' => $banner['link_type'] ?? null,
                        'link_id' => $banner['link_id'] ?? null,
                        'link_url' => $banner['link_url'] ?? null,
                        'user_id' => $banner['user_id'] ?? 0,
                        'isPublic' => isset($banner['user_id']) ? 0 : 1,
                        // 'user_id' => 0,
                        // 'isPublic' => 1,
                        'status' => 1
                    ]);
                }
            }
        }

        Setting::where('key', 'delivery')->update([
            'value' => json_encode($request->delivery)
        ]);

        session()->flash('success', 'Settings updated successfully');

        return redirect()->back();
    }

    public function deleteBanner(Banner $banner): JsonResponse
    {
        $banner->delete();
        return response()->json([
            'status' => 'success',
            'message' => __("banner deleted successfully")
        ]);
    }

    public function ajaxProducts(Request $request)
    {
        $q = $request->get('q');

        $inventories = Inventory::with(['product', 'product.category', 'images', 'merchant'])
            ->whereHas('users', function ($query) {
                // $query->where('users.id', 1737);
                // $query->where('users.id', session()->get('store_id'));
                // $query->where('users.id', Auth::user()->id);
            })
            ->stock()
            ->when($q, function ($query) use ($q) {
                $query->whereHas('product', function ($p) use ($q) {
                    $p->where('name_ar', 'like', "%{$q}%")
                        ->orWhere('name_en', 'like', "%{$q}%")
                        ->orWhere('ProductID', 'like', "%{$q}%");
                });
            })
            ->orderBy('id', 'desc')
            ->limit(20)
            ->get();

        $results = [];

        foreach ($inventories as $inv) {
            if (!$inv->product) {
                continue;
            }

            $name = $inv->product->name_ar
                ?? $inv->product->name_en
                ?? 'بدون اسم';

            $productID = $inv->product->ProductID ?? '';

            $results[] = [
                'id' => $inv->id,
                'text' => "{$name} | PID: {$productID}",
            ];
        }

        return response()->json([
            'results' => $results
        ]);
    }


    public function ajaxStores(Request $request)
    {
        $q = $request->get('q');

        $stores = User::query()
            ->store_active()
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('store_name_en', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%");
                });
            })
            ->orderBy('id', 'desc')
            ->limit(20)
            ->get();

        $results = [];

        foreach ($stores as $store) {
            $storeName = $store->store_name_en ?: $store->name ?: 'بدون اسم متجر';

            $results[] = [
                'id' => $store->id,
                'text' => $storeName . ' | ID: ' . $store->id,
            ];
        }

        return response()->json([
            'results' => $results
        ]);
    }
}
