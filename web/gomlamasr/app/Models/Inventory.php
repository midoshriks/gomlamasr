<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inventory extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'inventories';
    protected $guarded = [];
    protected $appends = ['new_route', 'new_price',  'store_commission', 'name', 'type', 'weight', 'offer_valid'];


    
    public function getStoreCommissionAttribute()
    {
        $store = User::active()->store_active()->where('store_name_en', session()->get('store_slug'))->first();
        $store_commission = 0;
        // dd($store->store_commission);
        if (!empty($store->store_commission) && is_numeric($store->store_commission))
            $store_commission = $this->the_price() * $store->store_commission / 100;
        return $store_commission;
    }

    public function getNameAttribute()
    {
        return $this->product->name;
    }

    public function getWeightAttribute()
    {
        return $this->product->weight;
    }


    public function getTypeAttribute()
    {
        return $this->product->type;
    }


    public function getNewRouteAttribute()
    {
        return (session('has_store')) ? route('store_inventory', ['store_slug' => \Request::segment(1), 'slug' => $this->product->slug]) . '?inventory=' . $this->id : route('inventory', $this->product->slug) . '?inventory=' . $this->id;
    }

    public function getNewPriceAttribute()
    {
        // dd(session('has_store'));
        return $this->the_price() + $this->store_commission();
    }


    public function getOfferValidAttribute()
    {
        return $this->offer_end_date && Carbon::parse($this->offer_end_date)->isFuture();
    }

    public function the_price()
    {
        if ($this->product->commission_type == 'fixed') {
            return $this->net_price() + $this->product->commission_value;
        } elseif ($this->product->commission_type == 'percentage') {
            return  $this->net_price() + ($this->net_price() * $this->product->commission_value / 100);
        }
    }

    public function store_commission()
    {
        if (session('has_store')) {
            $store = User::active()->store_active()->where('store_name_en', session()->get('store_slug'))->first();
            // dd($store->store_commission);
            $store_commission = 0;
            if (!empty($store->store_commission) && is_numeric($store->store_commission))
                $store_commission = $this->the_price() * $store->store_commission / 100;
            return $store_commission;
        } else {
            return null;
        }
    }

      public function price_store_commission()
    {
        if (session('has_store')) {
            $store = User::active()->store_active()->where('store_name_en', session()->get('store_slug'))->first();
            // dd($store->store_commission);
            $store_commission = 0;
            if (!empty($store->store_commission) && is_numeric($store->store_commission))
                $store_commission = ($this->price + $this->price_product_commission()) * $store->store_commission / 100;
            return $store_commission;
        } else {
            return null;
        }
    }

     public function price_product_commission()
    {
        if ($this->product->commission_type == 'fixed') {
            return $this->product->commission_value;
        } elseif ($this->product->commission_type == 'percentage') {
            return ($this->price * $this->product->commission_value / 100);
        }
    }

    public function site_commission()
    {
        if ($this->product->commission_type == 'fixed') {
            return $this->product->commission_value;
        } elseif ($this->product->commission_type == 'percentage') {
            return ($this->net_price() * $this->product->commission_value / 100);
        }
    }

    public function net_price()
    {
        return ($this->offer && $this->offer_valid) ? $this->offer : $this->price;
    }


    public function total_stock()
    {
        $order_products = OrderProduct::where('product_id', $this->id)
            ->where('has_decrement', 1)->get();
        $count = 0;
        $return = 0;
        $sum = 0;
        foreach ($order_products as $order_product) {
            $count += $order_product->quantity;
            $return += $order_product->return_quantity;
            $sum = $count - $return;
        }
        return $sum + $this->stock;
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

    public function product()
    {
        return $this->belongsTo(Product::class)->withDefault();
    }


    public function attributes()
    {
        return $this->belongsToMany(Attribute::class, 'attribute_inventory')->whereNull('attribute_inventory.deleted_at')->withPivot(['id as attribute_inventory_id']);
    }

    public function attributeswithTrash()
    {
        return $this->belongsToMany(Attribute::class, 'attribute_inventory')->withPivot(['id as attribute_inventory_id']);
    }

    public function users()
    {
        return $this->belongsToMany(User::class);
    }


    public function images()
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function scopeNotArchive($query)
    {
        return $query->where('archived_at', null);
    }

    public function scopeActive($query)
    {
        return $query->where('active', 1);
    }

    public function scopePrivate($query)
    {
        return $query->where('private', 1);
    }

    public function scopeStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    public function scopeNotPrivate($query)
    {
        return $query->where('private', 0);
    }

    public function merchant()
    {
        return $this->belongsTo(Merchant::class, 'merchant_id')->withTrashed();
    }


    public function inventoryStockHistories()
    {
        return $this->hasMany(InventoryStockHistory::class, 'inventory_id');
    }
}
