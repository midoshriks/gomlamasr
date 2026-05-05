<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MerchantRole extends Model
{
    public $guarded=[];
    
    public function merchant()
    {
        return $this->belongsTo(Merchant::class,'merchant_id','id');
    }

    public function role()
    {
        return $this->belongsTo(Role::class,'role_id','id');
    }

}
