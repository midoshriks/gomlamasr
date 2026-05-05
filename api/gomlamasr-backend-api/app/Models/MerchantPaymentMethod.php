<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MerchantPaymentMethod extends Model
{
    public $guarded=[];

    public function request()
    {
        return $this->belongsTo(PaymentRequest::class,'payment_request_id','id');
    }
    
}
