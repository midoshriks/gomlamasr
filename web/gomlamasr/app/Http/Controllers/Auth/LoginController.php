<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Models\User;
use Socialite;
use Auth;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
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
        $this->middleware('guest')->except('logout');
    }


    public function redirectToProvider($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    /**
     * Obtain the user information from GitHub.
     *
     * @return \Illuminate\Http\Response
     */
    public function handleProviderCallback($provider)
    {
        // dd($provider);
        $user = Socialite::driver($provider)->stateless()->user();

        $get_user = User::query();

        $get_user->where([
            ['provider', $provider],
            ['provider_id', $user["id"]],
        ]);

        if (isset($user['email'])) {
            $get_user->orWhere('email', $user['email']);
        }

        $get_user = $get_user->first();

        if (isset($get_user)) {
            $get_user->update([
                'provider' => $provider,
                'provider_id' => $user["id"]
            ]);
        } else {
            $get_user = User::create([
                'name' => $user["name"],
                'email' => (isset($user['email'])) ? $user["email"] : '',
                'provider' => $provider,
                'provider_id' => $user["id"]
            ]);
        }

        Auth::login($get_user);

        return redirect('account/notes');

    }
}
