<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMerchant extends FormRequest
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
            'name'=>'required',
            'shop_name'=>'required|unique:merchant_users,shop_name,'.request()->merchant_id,
            'email'=>'required|unique:merchant_users,email,'.request()->merchant_id,
            'password'=>'nullable|confirmed|min:6',
        ];
    }
}
