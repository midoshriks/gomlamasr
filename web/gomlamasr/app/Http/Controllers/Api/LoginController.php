<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ApiController;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
// use Auth;
// use Validator;
// use Hash;

class LoginController extends Controller
{
    public $api;

    public function __construct(ApiController $api)
    {
        $this->api = $api;
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if ($validator->fails()) {

            return $this->api->response('403', $validator->errors(), '');
        } else {

            $user = User::with(['city', 'state'])->where('email', $request->email)->first();

            if (Hash::check($request->password, $user->password)) {
                return $this->api->response('200', 'success', UserResource::make($user));
            } else {

                return $this->api->response('403', 'authorization error', '');
            }
        }
    }
}
