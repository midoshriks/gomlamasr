<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentRequest extends Model
{
    public $guarded = [];

    public function payment_method()
    {
        return $this->belongsTo(PaymentMethod::class, 'payment_method_id', 'id');
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class, 'payment_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function merchant()
    {
        return $this->belongsTo(Merchant::class, 'merchant_id', 'id');
    }

    public function merchant_payment_method()
    {
        return $this->hasOne(MerchantPaymentMethod::class, 'payment_request_id', 'id');
    }


    public function user_payment_method()
    {
        return $this->hasOne(UserPaymentMethod::class, 'payment_request_id', 'id');
    }
}
