<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CustomersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'required|string|max:20',
            'name' => 'nullable|string|max:255',
            'phone_2' => 'nullable|string|max:20',
            'state_id' => 'nullable|string',
            'city_id' => 'nullable|string',
            'street' => 'nullable|string|max:255',
            'home' => 'nullable|string|max:100',
            'flat' => 'nullable|string|max:100',
            'note' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        $customer = Customer::updateOrCreate(
            ['phone' => $validated['phone']],
            [
                'name' => $request->input('name'),
                'phone_2' => $request->input('phone_2'),
                'state_id' => $request->input('state_id'),
                'city_id' => $request->input('city_id'),
                'street' => $request->input('street'),
                'home' => $request->input('home'),
                'flat' => $request->input('flat'),
                'note' => $request->input('note'),
            ]
        );

        // ✅ معالجة الصورة بنفس طريقة register
        if ($request->hasFile('image')) {
            // ✅ حذف الصورة القديمة لو موجودة
            if ($customer->image && file_exists('/home/gomlamasr/public_html/public/uploads/customers/' . $customer->image)) {
                @unlink('/home/gomlamasr/public_html/public/uploads/customers/' . $customer->image);
            }

            // ✅ رفع الصورة الجديدة
            $image = $request->file('image');
            $imageName = time() . Str::random(10) . '.' . $image->getClientOriginalExtension();
            $image->move('/home/gomlamasr/public_html/public/uploads/customers/', $imageName);

            // ✅ تحديث اسم الصورة في قاعدة البيانات
            $customer->update(['image' => $imageName]);
        }

        return response()->json([
            'message' => 'تم حفظ البيانات بنجاح',
            'status' => 'success',
            'data' => [
                'id' => $customer->id,
                'name' => $customer->name,
                'phone' => $customer->phone,
                'phone_2' => $customer->phone_2,
                'street' => $customer->street,
                'home' => $customer->home,
                'flat' => $customer->flat,
                'note' => $customer->note,
                'image_url' => $customer->image_url, // ✅ الـ accessor هيرجع الـ URL كامل
            ],
            'stores' => $customer->users()->get()
        ], 200);
    }

    // public function store(Request $request)
    // {
    //     $validated = $request->validate([
    //         'phone' => 'required|string|max:20',
    //         // يمكنك لاحقًا إضافة:
    //         // 'name' => 'nullable|string|max:255',
    //         // 'email' => 'nullable|email|max:255|unique:customers,email',
    //         // 'address' => 'nullable|string|max:500',
    //         // 'state_id' => 'nullable|exists:states,id',
    //         // 'city_id' => 'nullable|exists:cities,id',
    //     ]);

    //     // 🔍 نحاول إيجاد العميل حسب رقم الهاتف
    //     $customer = Customer::where('phone', $validated['phone'])->first();

    //     // ✅ الحالة 1: العميل موجود ومكتمل البيانات
    //     if ($customer && !empty($customer->name)) {
    //         return response()->json([
    //             'message' => 'Customer already exists',
    //             'status' => 'complete',
    //             'data' => $customer,
    //             'stores' => $customer->users()->get()

    //         ], 200);
    //     }

    //     // ✅ الحالة 2: إنشاء أو تحديث العميل بناءً على رقم الهاتف
    //     $customer = Customer::updateOrCreate(
    //         ['phone' => $validated['phone']],
    //         // يمكنك لاحقًا إضافة حقول أخرى هنا
    //         [
    //             'name' => $request->input('name'),
    //             'phone_2' => $request->input('phone_2'),
    //             'state_id' => $request->input('state_id'),
    //             'city_id' => $request->input('city_id'),
    //             'street' => $request->input('street'),
    //             'home' => $request->input('home'),
    //             'flat' => $request->input('flat'),
    //             'note' => $request->input('note'),
    //         ]
    //     );


    //     return response()->json([
    //         'message' => 'Customer created successfully',
    //         'status' => 'pending',
    //         'data' => $customer,
    //         'stores' => $customer->users()->get()
    //     ], 200);
    // }

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        //
    }
}
