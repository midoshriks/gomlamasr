<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductChangeRequest extends Model
{
    
    protected $guarded=[];
    protected $table ='product_change_request';

    public function merchant()
    {
        return $this->belongsTo(Merchant::class,'merchant_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class,'product_id');
    }

}
