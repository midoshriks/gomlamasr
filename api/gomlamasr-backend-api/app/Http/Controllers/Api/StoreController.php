<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\CustomerUser;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\StoreResource;
use App\Http\Controllers\Api\ApiController;

class StoreController extends Controller
{
    protected $api;
    public function __construct(ApiController $api)
    {
        $this->api = $api;
    }

    /**
     * Display a listing of the resource.
     */

    public function index(Request $request)
    {
        $store = User::active()
            ->where('id', session()->get('store_slug'))
            ->orWhere('store_name_en', session()->get('store_slug'))
            ->orWhere('phone', session()->get('store_slug'))
            ->first();

        if (!$store) {
            return response()->json([
                'store' => null
            ]);
        }

        $banners = \App\Models\Banner::where(function ($q) use ($store) {
            $q->where('user_id', $store->id)
                ->orWhere('isPublic', 1);
        })
            ->where('status', 1)
            ->select('id', 'user_id', 'path', 'name', 'status', 'link_type', 'link_id', 'link_url', 'isPublic')
            ->get();

        $store->banners = $banners;

        return response()->json([
            'store' => $store
        ]);
    }

    // public function index(Request $request)
    // {
    //     // dd(session()->all());
    //     // dd($store->store_name_en);

    //     $store = User::active()
    //         ->where('id', session()->get('store_slug'))
    //         ->orwhere('store_name_en', session()->get('store_slug'))
    //         ->orwhere('phone', session()->get('store_slug'))
    //         // ->with(['banners:id,user_id,path,name,status'])
    //         // ->with(['banners:id,user_id,path,name,status,link_type,link_id,link_url,isPublic'])
    //         ->with(['visibleBanners:id,user_id,path,name,status,link_type,link_id,link_url,isPublic'])
    //         ->first();



    //     return response()->json([
    //         'store' => $store,
    //     ]);

    //     // $store = User::active()->where('store_name_en', session()->get('store_slug'))->first();
    //     // $store = User::active()->where('phone', session()->get('store_slug'))->first();

    //     // return $this->api->response(
    //     //     200,
    //     //     'success',
    //     //     new StoreResource($store)
    //     // );
    // }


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
    public function show(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }
    public function fatch(User $user)
    {
        // $stores = User::all();
        $stores = User::active()
            ->where('store_active', 1)
            ->orderBy('updated_at', 'desc')
            ->get();
        return $this->api->response(200, 'success', StoreResource::collection($stores));
    }

    public function banners()
    {
        return User::active()
            ->where('store_active', 1)
            ->with([
                'banners:id,user_id,path,name,status'
            ])
            ->orderBy('updated_at', 'desc')
            ->get();
    }

    public function follow(Request $request)
    {
        if ($request->follow == false) {
            CustomerUser::where('customer_id', $request->customerId)
                ->where('shope_id', session()->get('store_slug'))
                ->delete();

            return response()->json([
                'message' => 'Unfollowed the store successfully',
                'status' => 'success'
            ]);
        }
        CustomerUser::create([
            'customer_id' => $request->customerId,
            'shope_id' => session()->get('store_slug'),
            'shope_naw_id' => session()->get('store_slug'),
        ]);

        return response()->json([
            'message' => 'Followed the store successfully',
            'status' => 'success'
        ]);

        // Assuming you have a many-to-many relationship between users and stores for followers

    }
}
