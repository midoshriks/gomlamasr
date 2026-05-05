<?php

namespace App\Http\Requests\Front;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
class UserUpdateStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'store_name_en'=>'required|unique:users,store_name_en,'.Auth::user()->id,
            'store_address'=>'required',
            'store_outlet'=>'',
            'pickup_points'=>'',
            'store_commission'=>'',
            "news"=>'nullable',
            "news.*" =>'required|array',
        ];


    }
}
