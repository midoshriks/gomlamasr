<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderReturnProduct extends Model
{
    public $guarded=[];

    public function order_return()
    {
        return $this->belongsTo(OrderReturn::class,'order_return_id','id');
    }

    public function order_product()
    {
        return $this->belongsTo(OrderProduct::class,'order_product_id','id');
    }



}
