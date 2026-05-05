<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\News;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Requests\Front\UserUpdateRequest;
use App\Http\Requests\Front\UserUpdateStoreRequest;
use App\Http\Requests\Front\PasswordUpdateRequest;
use App\Http\Requests\Front\OrderOwnerRequest;
use App\Models\AdjustBalance;
use App\Models\Category;
use App\Models\State;
use App\Models\City;
use App\Models\User;
use App\Models\Product;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Page;
use App\Models\UserPaymentMethod;
use App\Models\Support;
use App\Models\PaymentRequest;

// use Auth;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class AccountController extends Controller
{
    public function my_account()
    {
        $total_orders = auth()->user()->orders()->count();
        $total_payments =  auth()->user()->total_sales();
        $total_commission = auth()->user()->paid_balance;

        return view('front.pages.account.my_account', compact('total_orders', 'total_payments', 'total_commission'));
    }

    public function index()
    {
        $states = State::get();

        return view('front.pages.account.account', compact('states'));
    }

    public function wishlist()
    {
        $favourite_products = Product::active()->whereIn('id', session()->get('favourite'))->get();
        return view('front.pages.account.wishlist', compact('favourite_products'));
    }

    public function orders()
    {
        $orders = Order::where('user_id', Auth::user()->id)->orderBy('id', 'desc')->get();
        $statuses = Order::getStatuses();

        $pending_count = Order::where('user_id', Auth::user()->id)->whereIn('status', [1, 8, 10, 11])->count();
        $canceled_count = Order::where('user_id', Auth::user()->id)->whereIn('status', [2, 9, 12])->count();
        $delivered_count = Order::where('user_id', Auth::user()->id)->where('status', 3)->count();
        $hold_count = Order::where('user_id', Auth::user()->id)->where('status', 4)->count();
        $confirmed_count = Order::where('user_id', Auth::user()->id)->where('status', 5)->count();
        $shipping_count = Order::where('user_id', Auth::user()->id)->where('status', 6)->count();
        $the_price_being_received_count = Order::where('user_id', Auth::user()->id)->where('status', 7)->count();


        return view('front.pages.account.orders', compact(
            'orders',
            'statuses',
            'pending_count',
            'canceled_count',
            'delivered_count',
            'hold_count',
            'confirmed_count',
            'shipping_count',
            'the_price_being_received_count'
        ));
    }

    public function order_details($id)
    {
        $order = Order::with(['order_products' => function ($query) {
            $query->with('product');
        }])->findOrFail($id);
        return view('front.pages.account.order_details', compact('order'));
    }

    public function payments()
    {
        $payment_requests = PaymentRequest::where('user_id', Auth::user()->id)->orderBy('id', 'desc')->paginate(10);

        calculate_user_balance(auth()->user()->id);

        return view('front.pages.account.payments', compact('payment_requests'));
    }

    public function details()
    {
        $adjustBalances = AdjustBalance::where('user_id', Auth::user()->id)->orderBy('id', 'desc')->get();
        return view('front.pages.account.details', compact('adjustBalances'));
    }


    public function account_update(UserUpdateRequest $request)
    {
        User::where('id', Auth::user()->id)->update($request->except('_token', '_method', 'photo'));
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $name = time() . Str::random(4) . '.' . $photo->getClientOriginalExtension();

            $photo->move('uploads/users', $name);

            User::where('id', Auth::user()->id)->update([
                'photo' => $name
            ]);
        }
        session()->flash('success', trans('account updated successfully'));
        return redirect()->back();
    }

    public function show_store()
    {
        $states = State::get();
        $categories = Category::active()->where('parent_id', 0)->get();
        $categories_show = Category::active()->where('parent_id', 0)->with('category_products')->get();
        $news = Auth::user()->news()->get();
        // dd($categories_show);
        return view('front.pages.account.store', compact('states', 'categories_show', 'news'));
    }

    public function store_update(UserUpdateStoreRequest $request)
    {

        //        dd($request->all());
        $user = User::where('id', Auth::user()->id)->first();
        $user->update($request->except('_token', '_method', 'store_name_en', 'store_logo', 'store_background'));
        $user->update(['store_name_en' => Str::slug($request->store_name_en, '-')]);

        if ($request->hasFile('store_logo')) {
            $store_logo = $request->file('store_logo');
            $name = time() . Str::random(4) . '.' . $store_logo->getClientOriginalExtension();
            $store_logo->move('uploads/users/store_logo', $name);
            $user->store_logo = $name;
            $user->save();
        }

        if ($request->hasFile('store_background')) {
            $store_background = $request->file('store_background');
            $name = time() . Str::random(4) . '.' . $store_background->getClientOriginalExtension();
            $store_background->move('uploads/users/store_background', $name);
            $user->store_background = $name;
            $user->save();
        }

        if (!empty($request->categories_id)) {
            $user->categories()->sync($request->categories_id);
            $user->save();
        }

        // $user->categories()->sync($request->categories_id ?? []);
        // $user->save();


        $user->news()->delete();
        if ($request->news) {
            foreach ($request->news as $key => $new) {
                News::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'title_en' => $new['title_en'],
                        'title_ar' => $new['title_ar'],
                    ]
                );
            }
        }

        // if ($request->has('files')) {
        //     foreach ($request['files'] as $file) {
        //         $name = time() . Str::random(4) . '.' . $file->getClientOriginalExtension();
        //         $path = "uploads/users/banners/{$name}";
        //         $file->move('uploads/users/banners', $name);
        //         $user->banners()->create(['name' => $name, 'path' => $path]);
        //     }
        // }

        if ($request->has('banners')) {
            foreach ($request->banners as $banner) {

                if (!isset($banner['file'])) continue; // لو صف فاضي

                $file = $banner['file'];
                $name = time() . Str::random(4) . '.' . $file->getClientOriginalExtension();
                $path = "uploads/users/banners/{$name}";
                $file->move('uploads/users/banners', $name);

                $user->banners()->create([
                    'name' => $name,
                    'path' => $path,
                    'status' => 1,
                    'link_type' => $banner['link_type'] ?? null,
                    'link_id' => $banner['link_id'] ?? null,
                    'link_url' => $banner['link_url'] ?? null,
                ]);
            }
        }


        session()->flash('success', trans('account updated successfully'));
        return redirect()->back();
    }

    // MS GET ProductID
    public function ajaxProducts(Request $request)
    {
        $q = $request->get('q');

        $inventories = Inventory::with(['product', 'product.category', 'images', 'merchant'])
            ->whereHas('users', function ($query) {
                // $query->where('users.id', 1737);
                // $query->where('users.id', session()->get('store_id'));
                $query->where('users.id', Auth::user()->id);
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

    public function change_password()
    {
        return view('front.pages.account.change_password');
    }

    public function password_update(PasswordUpdateRequest $request)
    {
        $user = User::find(Auth::user()->id);
        if (Hash::check($request->old_password, $user->password)) {
            User::where('id', Auth::user()->id)->update([
                'password' => bcrypt($request->password)
            ]);

            session()->flash('success', trans('password updated successfully'));
        } else {

            session()->flash('failed', trans('wrong old password'));
        }

        return redirect()->back();
    }

    public function notes()
    {
        $notes = Page::where('id', '7')->first();

        return view('front.pages.account.notes', compact('notes'));
    }

    public function support()
    {
        return view('front.pages.account.support');
    }

    public function payment_method(Request $request)
    {
        $request->validate(['payment_method' => 'required']);

        $payment_method = UserPaymentMethod::updateOrCreate(
            [
                'user_id' => Auth::user()->id,
            ],
            [
                'payment_method' => $request->payment_method,
                'name' => $request->name,
                'account_number' => $request->account_number,
                'phone_number' => $request->phone_number
            ]
        );


        if ($request->hasFile('id_card')) {
            $card = $request->file('id_card');
            $name = time() . Str::random(4) . '.' . $card->getClientOriginalExtension();
            $card->move('uploads/cards', $name);
            $payment_method->update(['id_card' => $name]);
        }

        session()->flash('success', __('Payment method saved successfully'));

        return redirect()->back();
    }

    public function email_exist(Request $request)
    {
        $count = User::where('email', $request->email)->count();
        ($count) ? $exist = true : $exist = false;
        return response()->json($exist);
    }

    public function cancel_order(OrderOwnerRequest $request, $id)
    {
        $order = Order::with(['order_products.option.option'])->findOrFail($id);
        $order->update([
            'status' => 2
        ]);

        foreach ($order->order_products as $order_products) {
            $product = Inventory::find($order_products->product_id);
            $product->stock += $order_products['quantity'];
            $product->save();
            $order_products->has_decrement = 0;
            $order_products->save();

            if ($order_products) {
                if ($order_products->options) {
                    foreach ($order_products->options as $key => $option) {
                        $option = $option->option;
                        if ($option && is_numeric($option->stock)) {
                            $option->stock += $order_products['quantity'];
                            $option->save();
                        }
                    }
                }
            }
        }

        return redirect()->back();
    }

    public function hold_order(OrderOwnerRequest $request, $id)
    {
        $order = Order::findOrFail($id);

        $order->update([
            'status' => 4
        ]);

        return redirect()->back();
    }

    public function resume_order(OrderOwnerRequest $request, $id)
    {
        $order = Order::with('order_products.product')->findOrFail($id);

        $order->update([
            'status' => 1
        ]);

        foreach ($order->order_products as $order_products) {

            $product = Product::find($order_products->product_id);
            $product->stock -= $order_products['quantity'];
            $product->save();

            $order_products->has_decrement = 1;
            $order_products->save();
        }
        return redirect()->back();
    }

    public function support_submit(Request $request, $id)
    {

        $support = Support::create([
            'order_id' => $id,
            'user_id' => auth()->user()->id,
            'type' => $request['type'],
            'body' => $request['body']
        ]);
        session()->flash('success', __('Support request sent successfully'));
        return redirect()->back();
    }

    public function payment_request()
    {
        return view('front.pages.account.payment_request');
    }

    public function payment_request_submit(Request $request)
    {
        if (auth()->user()->total_balance < $request['amount']) {
            session()->flash('failed', __('Your balance is less than the requested amount'));

            return redirect()->back();
        }

        $payment_request = PaymentRequest::create([
            'user_id' => auth()->user()->id,
            'payment_method_id' => $request['payment_method_id'],
            'amount' => $request['amount']
        ]);

        $user_payment_method = UserPaymentMethod::create([
            'user_id' => auth()->user()->id,
            'name' => $request['name'],
            'bank_name' => $request['bank_name'],
            'account_number' => $request['account_number'],
            'phone_number' => $request['phone_number'],
            'id_card' => $request['id_card'],
            'payment_request_id' => $payment_request['id'],
        ]);

        if ($request->hasFile('id_card')) {
            $card = $request->file('id_card');
            $name = time() . Str::random(4) . '.' . $card->getClientOriginalExtension();
            $card->move('uploads/cards', $name);
            $user_payment_method->update(['id_card' => $name]);
        }

        session()->flash('success', __('Payment request sent successfully'));

        return redirect()->route('payments');
    }

    public function notifications()
    {
        $id = auth()->user()->id;
        $user = User::find($id);
        $product_user_notification = $user->notification()->get();
        /* delete records for this users */
        $user->notification()->detach();
        /* delete records from 7 days */
        DB::table('product_user_notification')->where('created_at', '<', Carbon::now()->subDays(7))->delete();
        // dd($product_user_notification);
        return view('front.pages.account.notifications', compact('product_user_notification'));
    }

    public function deleteBanner(Banner $banner): JsonResponse
    {
        $banner->delete();
        return response()->json([
            'status' => 'success',
            'message' => __("banner deleted successfully")
        ]);
    }
}
