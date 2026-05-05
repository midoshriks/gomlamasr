<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use App\Models\Merchant;
use App\Models\Image;

use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use App\Http\Requests\RegisterMerchantRequest;
use Illuminate\Http\Request;
use Anhskohbo\NoCaptcha\Captcha;


class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\User
     */
    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }




    public function registerForm()
    {
        return view('front.pages.auth.merchant_register');
    }



    /**
     * Handle a registration request for the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function registerSubmit(RegisterMerchantRequest $request)
    {
        // @captcha
        $request->validate([
            'g-recaptcha-response' => 'required', // Custom captcha validation
        ]);
        $response = $request->input('g-recaptcha-response');
        $secret = '6LdWbCArAAAAANSxIgYRoaZx9zxGLyZVj4Vvzd7b';
        $remoteIp = $request->ip();

        $verifyResponse = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$secret}&response={$response}&remoteip={$remoteIp}");
        $responseKeys = json_decode($verifyResponse, true);
        if (intval($responseKeys["success"]) !== 1) {
            return redirect()->back()->withErrors(['captcha' => 'Captcha validation failed.']);
        }
        // end@captcha
        // Start transaction!
        DB::beginTransaction();
        try {
            $merchant = $this->merchant_create($request->all());
            // dd($merchant);
            // Dispatching Shop create job
            // CreateShopForMerchant::dispatch($merchant, $request->all());

            // if ($request->hasFile('shop_logo')) {
            //     // $merchant->saveImage($request->file('shop_logo'));
            //     Image::where('name',$request->shop_logo)->update(['imageable_id'=>$merchant->id]);
            // }

            Auth::guard('merchant')->login($merchant);
        } catch (\Exception $e) {

            // rollback the transaction and log the error
            DB::rollback();
            Log::error('Vendor Registration Failed: ' . $e->getMessage());

            // Set error messages:
            $error = new \Illuminate\Support\MessageBag();
            $error->add('errors', trans('responses.vendor_config_failed'));

            return redirect()->route('merchant-register')->withErrors($error)->withInput();
        }

        // Everything is fine. Now commit the transaction
        DB::commit();

        // // Trigger after registration events
        // $this->triggerAfterEvents($merchant);

        // // Send notification to Admin
        // if(config('system_settings.notify_when_vendor_registered')){
        //     $system = System::orderBy('id', 'asc')->first();
        //     $system->superAdmin()->notify(new VerdorRegisteredNotification($merchant));
        // }

        return redirect('merchant/dashboard');
    }

    /**
     * Create a new user instance after a valid registration.
     * @param  array  $data
     * @return \App\Models\Merchant
     */
    protected function merchant_create(array $data)
    {
        // @20250421
        // $request->validate([
        //     'g-recaptcha-response' => 'required|captcha',
        //     // 'g-recaptcha-response' => ['required', new Captcha()],
        //     // 'g-recaptcha-response' => ['required', new \Anhskohbo\NoCaptcha\Rules\Captcha],
        // ]);
        // @20250421
        //    dd($data);
        return Merchant::create([
            'name'      => $data['name'],
            'shop_name' => $data['shop_name'],
            'email'     => $data['email'],
            'phone'     => $data['phone'],
            'password'  => bcrypt($data['password']),
            // 'verification_token' => str_random(40)
        ]);
    }
}
