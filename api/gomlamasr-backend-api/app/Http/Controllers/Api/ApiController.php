<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function __construct(Request $request)
    {
        if($request->lang)
        {
            app()->setLocale($request->lang);
        }
    }

    public function response($code,$message,$data)
    {
        return response()->json([
            'code'=>$code,
            'message'=>$message,
            'data'=>$data
        ]);
    }
}
