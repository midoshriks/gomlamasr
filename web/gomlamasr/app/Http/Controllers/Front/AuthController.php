<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Front\LoginUserRequest;
use App\Http\Requests\Front\RegisterUserRequest;
use App\Http\Requests\Front\ResetPasswordRequest;
use App\Models\User;
use App\Models\State;
use App\Models\City;
use App\Mail\ForgetPasswordEmail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Anhskohbo\NoCaptcha\Rules\Captcha; 


class AuthController extends Controller
{
    public function LoginForm()
    {
        // $states=State::all();
        return view('front.pages.auth.login');
    }

    public function LoginSubmit(LoginUserRequest $request)
    {
        $user = Auth::attempt(['email' => $request->email, 'password' => $request->password]);
        // dd($request->all(), $user);

        if ($user) {
            $get_user = User::where('email', $request->email)->first();
            Auth::login($get_user, $request->remember);
            session()->flash('success', __('login success'));
            return redirect('/account/notes');
        } else {
            session()->flash('failed', __('Wrong email or password'));
            return redirect()->back();
        }
    }

    public function registerForm()
    {
        $states = State::all();
        return view('front.pages.auth.register', compact('states'));
    }

    public function register(RegisterUserRequest $request)
    {
        
        // dd($request->all());
        // // @20250421
        // $request->validate([
        //     'g-recaptcha-response' => 'required|captcha',
        //     // 'g-recaptcha-response' => ['required', new Captcha()],
        //     // 'g-recaptcha-response' => ['required', new \Anhskohbo\NoCaptcha\Rules\Captcha],
            
        // ]);
        // // @20250421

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
            // dd($request->all(),$responseKeys["success"]);
            return redirect()->back()->withErrors(['captcha' => 'Captcha validation failed.']);
        }
        // end@captcha

        // dd($request->all());

        //create new user
        $user = new User;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->state_id = $request->state_id;
        $user->city_id = $request->city_id;
        $user->address = $request->address;
        $user->active = true;
        $user->password = bcrypt($request->password);
        $user->api_token = Str::random(40);
        $user->remember_token = Str::random(40);
        $user->save();
        //login after register
        Auth::login($user);
        session()->flash('success', __('registration success'));
        return redirect('account');
    }


    public function email_exist(Request $request)
    {
        $count = User::where('email', $request->email)->count();
        ($count) ? $exist = true : $exist = false;
        return response()->json($exist);
    }

    public function phone_exist(Request $request)
    {
        $count = User::where('phone', $request->phone)->count();
        ($count) ? $exist = true : $exist = false;
        return response()->json($exist);
    }

    public function getCities($id)
    {
        $cities = City::where('state_id', $id)->get();
        return response()->json($cities);
    }



    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }


    public function forgetPassword()
    {
        return view('front.pages.auth.forget_password');
    }

    public function forgetPasswordSubmit(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if ($user) {
            Mail::to($user->email)->send(new ForgetPasswordEmail($user));
            session()->flash('success', __('Please check your mail to complete resseting your password'));
        } else {
            session()->flash('failed', __('there is not account registered with this email'));
        }

        return redirect()->back();
    }

    public function resetPassword($token)
    {
        $user = User::where('remember_token', $token)->first();
        if (!$user) {
            return redirect('404');
        }
        return view('front.pages.auth.reset_password', compact('token'));
    }

    public function resetPasswordSubmit(ResetPasswordRequest $request)
    {
        $user = User::where('remember_token', $request->token)->first();

        if ($user) {
            $user->password = bcrypt($request->password);
            $user->remember_token = Str::random(40);
            $user->save();
            session()->flash('success', __('password reset successfully'));
            Auth::login($user);//login after reseting
            return redirect('account');//redirect to account            
        } else {
            session()->flash('failed', __('token is not valid'));
            return redirect()->back();
        }
    }


}
