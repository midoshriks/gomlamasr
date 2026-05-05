<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $guarded = [];
    protected $appends = ['name', 'new_price', 'actual_price', 'commission_subtotal', 'offer_price', 'offer_valid'];

    //relations
    
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id')->withTrashed();
    }

    public function subcategory()
    {
        return $this->belongsTo(Category::class, 'subcategory_id')->withTrashed();
    }

    public function images()
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    public function attributes()
    {
        return $this->hasMany(Attribute::class, 'product_id')->orderBy('id', 'asc');
        // return $this->belongsTo(Attribute::class,'product_id')->orderBy('id','asc');
    }

    public function inventories()
    {
        return $this->hasMany(Inventory::class, 'product_id')->orderBy('id', 'asc');
    }

    public function merchant()
    {
        return $this->belongsTo(Merchant::class, 'merchant_id')->withTrashed();
    }

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function notification()
    {
        return $this->belongsToMany(User::class, 'product_user_notification');
    }


    //accessores

    public function getNameAttribute()
    {
        if (app()->getLocale() == 'ar') {
            return $this->name_ar;
        } else {
            return $this->name_en;
        }
    }

    public function getDescriptionAttribute()
    {
        if (app()->getLocale() == 'ar') {
            return $this->description_ar;
        } else {
            return $this->description_en;
        }
    }

    public function getNewPriceAttribute()
    {
        return (session('has_store')) ?  $this->the_price() + $this->store_commission() : $this->the_price();
    }

    public function store_commission()
    {
        if (session('has_store')) {
            $store = User::active()->store_active()->where('store_name_en', session()->get('store_slug'))->first();
            $store_commission = 0;
            if (!empty($store->store_commission) && is_numeric($store->store_commission))
                $store_commission = $this->the_price() * $store->store_commission / 100;
            return $store_commission;
        } else {
            return null;
        }
    }

    public function the_price()
    {
        if ($this->commission_type == 'fixed') {
            return $this->net_price() + $this->commission_value;
        } elseif ($this->commission_type == 'percentage') {
            return  $this->net_price() + ($this->net_price() * $this->commission_value / 100);
        }
    }

    public function site_commission()
    {
        //        if ($this->merchant_id != 1) // product from merchant
        //        {
        if ($this->commission_type == 'fixed') {
            return $this->commission_value;
        } elseif ($this->commission_type == 'percentage') {
            return ($this->net_price() * $this->commission_value / 100);
        }
        //        } else {
        //            return 0;
        //        }
    }

    public function net_price()
    {
        return ($this->offer && $this->offer_valid) ? $this->offer : $this->price;
    }

    public function getCommissionSubtotalAttribute()
    {
        //        if ($this->merchant_id != 1) // product from merchant
        //        {
        if ($this->commission_type == 'fixed') {
            return $this->commission_value;
        } elseif ($this->commission_type == 'percentage') {
            return  $this->price * $this->commission_value / 100;
        }
        //        } else {
        //            return 0;
        //        }
    }

    public function getProductWithCommissionAmountAttribute()
    {
        return $this->net_price() + $this->commissionSubtotal;
    }

    //scopes

    public function total_stock()
    {
        $order_products = OrderProduct::where('product_id', $this->id)
            ->where('has_decrement', 1)
            // ->where('return_quantity', 0)
            ->where('product_id', $this->id)->get();
        // dd($order_products);

        $count = 0;
        $return = 0;
        $sum = 0;
        foreach ($order_products as $order_product) {
            $count += $order_product->quantity;
            $return += $order_product->return_quantity;

            $sum = $count - $return;
        }
        // dd('quant '.$count , 'return '.$return, 'sum '.$sum  , 'stock '. $this->stock);

        return $sum + $this->stock;

        // if ($this->stock < $sum + $this->stock) {
        //     // dd('x');
        //     return $this->stock;
        // } else {
        //     return $sum + $this->stock;
        // }
    }

    public function selling_times()
    {
        $order_products = OrderProduct::where('return_quantity', 0)
            ->whereHas('order', function ($query) {
                $query->whereIn('status', [3, 7]);
            })->with('order')->where('product_id', $this->id)->get();
        $count = 0;
        if ($order_products) {
            $order_products = OrderProduct::where('has_decrement', 1)
                ->whereHas('order', function ($query) {
                    $query->whereIn('status', [3, 7]);
                })->with('order')->where('product_id', $this->id)->get();
        }

        // dd($order_products->toArray());
        foreach ($order_products as $order_product) {
            $count += $order_product['quantity'] - $order_product['return_quantity'];
        }
        return $count;
    }

    public function hold_times()
    {
        $order_products = OrderProduct::whereHas('order', function ($query) {
            $query->whereIn('status', [1]);
        })->with('order')->where('product_id', $this->id)->get();
        $count = 0;
        foreach ($order_products as $order_product) {
            $count += $order_product['quantity'];
        }
        return $count;
    }

    public function pending_times()
    {
        $order_products = OrderProduct::whereHas('order', function ($query) {
            $query->whereIn('status', [4, 5, 6, 8, 10, 11]);
        })->with('order')->where('product_id', $this->id)->get();
        $count = 0;
        foreach ($order_products as $order_product) {
            $count += $order_product['quantity'];
        }
        return $count;
    }

    public function canceled_times()
    {
        $order_products = OrderProduct::whereHas('order', function ($query) {
            $query->whereIn('status', [3]);
        })->with('order')->where('product_id', $this->id)->get();
        $count = 0;
        $return = 0;
        $sum = 0;
        $canceled = 0;

        foreach ($order_products as $order_product) {
            if ($order_product->return_quantity > 0) {
                # code...
                // dd($order_product);
                $count += $order_product->quantity;
                $return += $order_product->return_quantity;
            }


            $sum = $count - $return;
            //    2        5        3
            $canceled = $count - $sum;
        }
        // dd($sum , $count , $return);

        // return abs($sum); // استخدام الدالة Abs
        return abs($canceled); // استخدام الدالة Abs Abs
    }



    public function scopeActive($query)
    {
        return $query->where('active', 1);
    }

    public function scopePrivate($query)
    {
        return $query->where('private', 1);
    }

    public function scopeNotPrivate($query)
    {
        return $query->where('private', 0);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function scopeMerchant($query, $value)
    {
        if (empty($value)) {
            return $query;
        }
        return $query->whereIn('merchant_id', (array)$value);
    }

    public function getOfferPriceAttribute()
    {
        return $this->offer_valid ? $this->offer + $this->commissionSubtotal : 0;
    }
    public function getActualPriceAttribute()
    {
        return $this->new_price + $this->commissionSubtotal;
    }

    public function getOfferValidAttribute()
    {
        return $this->offer_end_date && Carbon::parse($this->offer_end_date)->isFuture();
    }
}
