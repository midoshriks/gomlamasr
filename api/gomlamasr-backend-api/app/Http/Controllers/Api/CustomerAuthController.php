<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\CustomerPasswordResetMail;
use App\Models\City;
use App\Models\Customer;
use App\Models\FollowCustomer;
use App\Models\State;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CustomerAuthController extends Controller
{

    // ✅ Register
    public function register(Request $request)
    {
        // $request->validate([
        //     'name'         => 'required|string|max:255',
        //     'phone'        => 'required|string|unique:customers,phone',
        //     'email'        => 'nullable|email|unique:customers,email',
        //     'password'     => 'required|string|min:6|confirmed',
        //     'image'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        //     'shope_id'     => 'required|exists:users,id',
        //     // ✅ بيانات العنوان (اختيارية في التسجيل)
        //     'state_id'     => 'nullable|exists:states,id',
        //     'city_id'      => 'nullable|exists:cities,id',
        //     'street'       => 'nullable|string',
        //     'home'         => 'nullable|string',
        //     'flat'         => 'nullable|string',
        //     'note'         => 'nullable|string',
        // ]);

        // ✅ تحقق يدوي عشان نرجع error_code محدد
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'phone'    => 'required|string|unique:customers,phone',
            'email'    => 'nullable|email|unique:customers,email',
            'password' => 'required|string|min:6|confirmed',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'shope_id' => 'required|exists:users,id',
            // ✅ بيانات العنوان (اختيارية في التسجيل)
            'state_id' => 'nullable|exists:states,id',
            'city_id'  => 'nullable|exists:cities,id',
            'street'   => 'nullable|string',
            'home'     => 'nullable|string',
            'flat'     => 'nullable|string',
            'note'     => 'nullable|string',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors();

            if ($errors->has('phone')) {
                return response()->json([
                    'error_code' => 'PHONE_TAKEN',
                    'message'    => 'رقم الهاتف مسجل بالفعل.',
                ], 422);
            }

            if ($errors->has('email')) {
                return response()->json([
                    'error_code' => 'EMAIL_TAKEN',
                    'message'    => 'البريد الإلكتروني مسجل بالفعل.',
                ], 422);
            }

            if ($errors->has('shope_id')) {
                return response()->json([
                    'error_code' => 'STORE_NOT_FOUND',
                    'message'    => 'كود المتجر غير صحيح.',
                ], 422);
            }

            // باقي الـ errors
            return response()->json([
                'error_code' => 'VALIDATION_ERROR',
                'message'    => $errors->first(),
                'errors'     => $errors->toArray(),
            ], 422);
        }

        // ✅ رفع الصورة
        $imageName = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . Str::random(10) . '.' . $image->getClientOriginalExtension();
            $image->move('/home/gomlamasr/public_html/public/uploads/customers/', $imageName);
        }

        // ✅ إنشاء العميل
        $customer = Customer::create([
            'name'     => $request->name,
            'phone'    => $request->phone,
            'phone_2'  => $request->phone_2,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'image'    => $imageName,
            // ✅ بيانات العنوان
            'state_id' => $request->state_id,
            'city_id'  => $request->city_id,
            'street'   => $request->street,
            'home'     => $request->home,
            'flat'     => $request->flat,
            'note'     => $request->note,
        ]);

        // ✅ حفظ المتجر المتابع في follow_customers
        FollowCustomer::create([
            'customer_id'   => $customer->id,
            'shope_id'      => $request->shope_id,
            'shope_naw_id'  => $request->shope_naw_id ?? $request->shope_id,
        ]);

        // ✅ إنشاء التوكن
        $token = $customer->createToken('mobile-app')->plainTextToken;

        // ✅ جلب بيانات المتجر
        $shop = User::find($request->shope_id);

        return response()->json([
            'message'  => 'تم التسجيل بنجاح',
            'token'    => $token,
            'customer' => $this->formatCustomer($customer->fresh()),
            'current_shop' => $this->formatShop($shop),
        ], 201);
    }

    // ✅ Login
    public function login(Request $request)
    {
        $request->validate([
            'phone'    => 'required|string',
            'password' => 'required|string|min:6',
        ]);

        $phone = preg_replace('/[^0-9]/', '', $request->phone);

        // ✅ رقم الهاتف مش موجود
        $customer = Customer::where('phone', $phone)->first();
        if (!$customer) {
            return response()->json([
                'error_code' => 'PHONE_NOT_FOUND',
                'message'    => 'رقم الهاتف غير مسجل.',
            ], 404);
        }

        // ✅ باسورد غلط
        if (!Hash::check($request->password, $customer->password)) {
            return response()->json([
                'error_code' => 'WRONG_PASSWORD',
                'message'    => 'كلمة المرور غلط.',
            ], 401);
        }

        // $phone = preg_replace('/[^0-9]/', '', $request->phone);

        // $customer = Customer::where('phone', $phone)->first();

        // if (!$customer || !Hash::check($request->password, $customer->password)) {
        //     throw ValidationException::withMessages([
        //         'phone' => ['رقم الهاتف أو كلمة المرور غلط.'],
        //     ]);
        // }

        $customer->tokens()->delete();
        $token = $customer->createToken('mobile-app')->plainTextToken;

        $currentFollow = FollowCustomer::where('customer_id', $customer->id)
            ->orderBy('created_at', 'desc')
            ->first();

        $currentShop = null;
        if ($currentFollow) {
            $currentShop = User::find($currentFollow->shope_naw_id ?? $currentFollow->shope_id);
        }

        $followedShops = FollowCustomer::where('customer_id', $customer->id)
            ->with('shop')
            ->get()
            ->map(function ($follow) {
                return $this->formatShop($follow->shop);
            })
            ->filter();

        return response()->json([
            'message'  => 'تم تسجيل الدخول بنجاح',
            'token'    => $token,
            'customer' => $this->formatCustomer($customer),
            'current_shop' => $this->formatShop($currentShop),
            'followed_shops' => $followedShops,
        ], 200);
    }

    // ✅ Logout
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'تم تسجيل الخروج']);
    }

    // ✅ Profile
    public function profile(Request $request)
    {
        $customer = $request->user();

        $currentFollow = FollowCustomer::where('customer_id', $customer->id)
            ->orderBy('created_at', 'desc')
            ->first();

        $currentShop = null;
        if ($currentFollow) {
            $currentShop = User::find($currentFollow->shope_naw_id ?? $currentFollow->shope_id);
        }

        $followedShops = FollowCustomer::where('customer_id', $customer->id)
            ->with('shop')
            ->get()
            ->map(function ($follow) {
                return $this->formatShop($follow->shop);
            })
            ->filter();

        return response()->json([
            'customer' => $this->formatCustomer($customer),
            'current_shop' => $this->formatShop($currentShop),
            'followed_shops' => $followedShops,
        ]);
    }

    // ✅ Update Profile - تحديث بيانات العميل والعنوان
    public function updateProfile(Request $request)
    {
        $customer = $request->user();

        $request->validate([
            'name'     => 'sometimes|string|max:255',
            'phone_2'  => 'nullable|string',
            'email'    => 'nullable|email|unique:customers,email,' . $customer->id,
            'state_id' => 'nullable|exists:states,id',
            'city_id'  => 'nullable|exists:cities,id',
            'street'   => 'nullable|string',
            'home'     => 'nullable|string',
            'flat'     => 'nullable|string',
            'note'     => 'nullable|string',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // ✅ رفع الصورة لو موجودة
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . Str::random(10) . '.' . $image->getClientOriginalExtension();
            $image->move('/home/gomlamasr/public_html/public/uploads/customers/', $imageName);
            $customer->image = $imageName;
        }

        // ✅ تحديث البيانات
        $customer->fill($request->only([
            'name',
            'phone_2',
            'email',
            'state_id',
            'city_id',
            'street',
            'home',
            'flat',
            'note'
        ]));
        $customer->save();

        return response()->json([
            'message'  => 'تم تحديث البيانات بنجاح',
            'customer' => $this->formatCustomer($customer->fresh()),
        ], 200);
    }

    // ✅ Change Shop - تغيير المتجر الحالي
    public function changeShop(Request $request)
    {
        $request->validate([
            'shope_id'     => 'required|exists:users,id',
            'shope_naw_id' => 'nullable|integer',
        ]);

        $customer = $request->user();

        // ✅ لو المتجر ده مش موجود في follow_customers، ضيفه
        $follow = FollowCustomer::where('customer_id', $customer->id)
            ->where('shope_id', $request->shope_id)
            ->first();

        if (!$follow) {
            FollowCustomer::create([
                'customer_id'   => $customer->id,
                'shope_id'      => $request->shope_id,
                'shope_naw_id'  => $request->shope_naw_id ?? $request->shope_id,
            ]);
        } else {
            // ✅ لو موجود، حدث الـ updated_at عشان يبقى الأحدث
            $follow->touch();
        }

        $shop = User::find($request->shope_id);

        return response()->json([
            'message'  => 'تم تغيير المتجر بنجاح',
            'current_shop' => $this->formatShop($shop),
        ], 200);
    }

    // ✅ Helper: تنسيق بيانات العميل مع المحافظة والمدينة
    private function formatCustomer($customer)
    {
        if (!$customer) return null;

        $state = $customer->state_id ? State::find($customer->state_id) : null;
        $city  = $customer->city_id ? City::find($customer->city_id) : null;

        return [
            'id'        => $customer->id,
            'name'      => $customer->name,
            'phone'     => $customer->phone,
            'phone_2'   => $customer->phone_2,
            'email'     => $customer->email,
            'state_id'  => $customer->state_id,
            'state'     => $state ? [
                'id'      => $state->id,
                'name'    => $state->name,
                'name_ar' => $state->name_ar,
                'name_en' => $state->name_en,
            ] : null,
            'city_id'   => $customer->city_id,
            'city'      => $city ? [
                'id'      => $city->id,
                'name_ar' => $city->name_ar,
                'name_en' => $city->name_en,
                'price'   => $city->price,
            ] : null,
            'street'    => $customer->street,
            'home'      => $customer->home,
            'flat'      => $customer->flat,
            'note'      => $customer->note,
            'image'     => $customer->image,
            'image_url' => $customer->image_url ?? null,
            'created_at' => $customer->created_at,
            'updated_at' => $customer->updated_at,
        ];
    }

    // ✅ Helper: تنسيق بيانات المتجر مع المحافظة والمدينة
    private function formatShop($shop)
    {
        if (!$shop) return null;

        $state = $shop->state_id ? State::find($shop->state_id) : null;
        $city  = $shop->city_id ? City::find($shop->city_id) : null;

        return [
            'id'            => $shop->id,
            'name'          => $shop->name,
            'email'         => $shop->email,
            'phone'         => $shop->phone,
            'store_name'    => $shop->store_name_en,
            'store_address' => $shop->store_address,
            'state_id'      => $shop->state_id,
            'state'         => $state ? [
                'id'      => $state->id,
                'name'    => $state->name,
                'name_ar' => $state->name_ar,
                'name_en' => $state->name_en,
            ] : null,
            'city_id'       => $shop->city_id,
            'city'          => $city ? [
                'id'      => $city->id,
                'name_ar' => $city->name_ar,
                'name_en' => $city->name_en,
                'price'   => $city->price,
            ] : null,
        ];
    }

    // ✅ Step 1 - العميل يبعت رقمه، إحنا نبعتله كود على إيميله
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
        ]);

        $phone = preg_replace('/[^0-9]/', '', $request->phone);
        $customer = Customer::where('phone', $phone)->first();

        if (!$customer) {
            return response()->json([
                'message' => 'إذا كان الرقم مسجلاً، ستصلك رسالة',
            ], 200);
        }

        // ✅ توليد كود 6 أرقام
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // ✅ حفظ الكود
        DB::table('customer_password_resets')->updateOrInsert(
            ['phone' => $customer->phone],
            [
                'code'       => $code,
                'expires_at' => now()->addMinutes(15),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // ✅ أولاً → جرب واتساب دايماً
        $whatsappSent = $this->sendWhatsApp($customer->phone, $customer->name, $code);

        if ($whatsappSent) {
            return response()->json([
                'message'  => 'تم إرسال الكود على واتساب',
                'sent_via' => 'whatsapp',
                'masked'   => '******' . substr($customer->phone, -3),
            ], 200);
        }

        // ✅ لو واتساب فشل → جرب الإيميل
        if (!empty($customer->email)) {
            try {
                Mail::to($customer->email)
                    ->send(new CustomerPasswordResetMail($code, $customer->name));

                return response()->json([
                    'message'  => 'تم إرسال الكود على بريدك الإلكتروني',
                    'sent_via' => 'email',
                    'masked'   => $this->maskEmail($customer->email),
                ], 200);
            } catch (\Exception $e) {
                Log::error('Mail failed: ' . $e->getMessage());
            }
        }

        // ✅ لو الاتنين فشلوا
        return response()->json([
            'message' => 'فشل إرسال الكود. تأكد إن واتساب شغال على رقمك',
        ], 500);
    }

    // ✅ Forgot Password by Email
    public function forgotPasswordByEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        // ✅ إيميل مش موجود
        $customer = Customer::where('email', $request->email)->first();
        if (!$customer) {
            return response()->json([
                'error_code' => 'EMAIL_NOT_FOUND',
                'message' => 'البريد الإلكتروني غير مسجل، يرجى التحقق أو إنشاء حساب جديد.',
            ], 404);
        }

        // ✅ إيميل موجود بس مفيش email مسجل (phone فقط)
        if (empty($customer->email)) {
            return response()->json([
                'error_code' => 'NO_EMAIL_REGISTERED',
                'message' => 'لا يوجد بريد إلكتروني مرتبط بهذا الحساب، يرجى استخدام رقم الهاتف.',
            ], 422);
        }

        // ✅ توليد كود
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        DB::table('customer_password_resets')->updateOrInsert(
            ['phone' => $customer->phone],
            [
                'code'       => $code,
                'expires_at' => now()->addMinutes(15),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // ✅ إرسال الإيميل
        try {
            Mail::to($customer->email)
                ->send(new CustomerPasswordResetMail($code, $customer->name));
        } catch (\Exception $e) {
            Log::error('Mail failed: ' . $e->getMessage());
            return response()->json([
                'error_code' => 'MAIL_FAILED',
                'message'    => $e->getMessage(), // ← مؤقتاً للـ debug
            ], 500);
            // Log::error('Mail failed: ' . $e->getMessage());
            // return response()->json([
            //     'error_code' => 'MAIL_FAILED',
            //     'message' => 'تعذّر إرسال البريد الإلكتروني، يرجى المحاولة لاحقاً.',
            // ], 500);
        }

        return response()->json([
            'message'      => 'تم إرسال الكود على بريدك الإلكتروني',
            'sent_via'     => 'email',
            'masked'       => $this->maskEmail($customer->email),
            'phone'        => $customer->phone,
            'phone_masked' => '******' . substr($customer->phone, -3),
        ], 200);
    }


    // ✅ Helper - إرسال واتساب عن طريق Wassenger
    private function sendWhatsApp(string $phone, string $name, string $code): bool
    {
        // ✅ تحويل الرقم لصيغة دولية مصر
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($phone, '0')) {
            $phone = '2' . $phone; // 01009999999 → 201009999999
        }

        $message = "مرحباً {$name} 👋\n\nكود التحقق الخاص بك:\n\n*{$code}*\n\n⏰ صالح لمدة 15 دقيقة فقط\n\nلو مش طلبت الكود ده تجاهل الرسالة ✅";

        try {
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'token' => env('WASSENGER_API_KEY'),
            ])->post('https://api.wassenger.com/v1/messages', [
                'phone'   => '+' . $phone,
                'message' => $message,
                'device'  => env('WASSENGER_DEVICE_ID'),
            ]);

            Log::info('WhatsApp response: ' . $response->body());

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('WhatsApp failed: ' . $e->getMessage());
            return false;
        }
    }

    // ✅ Step 2 - العميل يدخل الكود + الباسورد الجديد
    public function resetPassword(Request $request)
    {
        $request->validate([
            'phone'                 => 'required|string',
            'code'                  => 'required|string|size:6',
            'password'              => 'required|string|min:6|confirmed',
        ]);

        $phone = preg_replace('/[^0-9]/', '', $request->phone);

        // ✅ جيب الكود من الداتابيز
        $reset = DB::table('customer_password_resets')
            ->where('phone', $phone)
            ->first();

        // ✅ تأكد إن الكود صح وما انتهاش
        if (!$reset || $reset->code !== $request->code) {
            return response()->json([
                'message' => 'الكود غير صحيح',
            ], 422);
        }

        if (now()->isAfter($reset->expires_at)) {
            return response()->json([
                'message' => 'الكود انتهت صلاحيته. اطلب كود جديد',
            ], 422);
        }

        // ✅ غير الباسورد
        $customer = Customer::where('phone', $phone)->first();

        if (!$customer) {
            return response()->json(['message' => 'العميل غير موجود'], 404);
        }

        $customer->password = Hash::make($request->password);
        $customer->save();

        // ✅ احذف الكود بعد الاستخدام
        DB::table('customer_password_resets')->where('phone', $phone)->delete();

        // ✅ احذف كل التوكنات القديمة وسجل دخول تلقائي
        $customer->tokens()->delete();
        $token = $customer->createToken('mobile-app')->plainTextToken;

        return response()->json([
            'message'  => 'تم تغيير كلمة المرور بنجاح',
            'token'    => $token,
            'customer' => $this->formatCustomer($customer),
        ], 200);
    }

    // ✅ Helper: إخفاء الإيميل جزئياً
    private function maskEmail(string $email): string
    {
        $parts = explode('@', $email);
        if (count($parts) !== 2) return $email;

        $name   = $parts[0];
        $domain = $parts[1];

        if (strlen($name) <= 2) {
            $masked = str_repeat('*', strlen($name));
        } else {
            $masked = substr($name, 0, 1)
                . str_repeat('*', strlen($name) - 2)
                . substr($name, -1);
        }

        return $masked . '@' . $domain;
    }
}
