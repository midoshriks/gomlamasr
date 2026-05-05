<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderProduct extends Model
{
    use SoftDeletes;

    public $appends = [
        'real_quantity',
        'total_product_price',
        'total_product_price_with_site_commission',
        'total_product_price_with_site_commission_and_marketer'
    ];

    protected $guarded = [];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id')->withTrashed();
    }

    public function product()
    {
        return $this->belongsTo(Inventory::class, 'product_id')->withTrashed();
    }

    // in data locale
    // public function product()
    // {
    //     return $this->belongsTo(Product::class, 'product_id')->withTrashed();
    // }


    public function options()
    {
        return $this->hasMany(OrderProductOption::class, 'order_product_id');
    }

    public function option(): HasOne
    {
        return $this->hasOne(OrderProductOption::class, 'order_product_id');
    }

    public function return()
    {
        return $this->hasOne(OrderReturnProduct::class, 'order_product_id', 'id');
    }

    public function getRealQuantityAttribute()
    {
        return ($this->quantity - $this->return_quantity);
    }
    public function getTotalProductPriceAttribute()
    {
        return  price($this->subtotal + ($this->site_commission * $this->real_quantity));
    }
    public function getTotalProductPriceWithSiteCommissionAttribute()
    {
        // 20250507 Mido
        return ($this->product_price + $this->site_commission) * $this->real_quantity;
        // return ($this->price + $this->site_commission) * $this->real_quantity;
    }

    public function getTotalProductPriceWithSiteCommissionAndMarketerAttribute()
    {
        return ($this->price + $this->site_commission + $this->commission) * $this->real_quantity;
    }
}
