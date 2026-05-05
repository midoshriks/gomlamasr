<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderProductOption extends Model
{
    use SoftDeletes;

    public $guarded=[];

    public function order_product()
    {
        return $this->belongsTo(OrderProduct::class,'order_prodcut_id');
    }

    public function option()
    {
        return $this->belongsTo(AttributeInventoryOption::class, 'option_id', 'id');
    }
}
