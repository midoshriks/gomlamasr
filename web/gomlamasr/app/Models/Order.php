<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use softDeletes;
    const ORDER_PENDING = 1;
    const ORDER_CANCELED = 2;
    const ORDER_DELIVERED = 3;
    const ORDER_HANGING = 4;
    const ORDER_CONFIRMED = 5;
    const ORDER_SENDING = 6;
    const ORDER_RECEIVED_PACKAGE = 7;
    const ORDER_RECEIVED_PRIVATE = 8;
    const ORDER_REPLACING = 9;
    const ORDER_PRIVATE_DELIVER = 10;
    const ORDER_READY_TO_DELIVER = 11;
    const ORDER_DUPLICATED = 12;
    const ORDER_CUSTOMER_REFUSED = 13;


    protected $guarded = [];

    public $appends = [
        'totalWithCommission',
        'total_order_price',
        'total_order_product_with_commission',
        'total_order_product_with_commission_and_marketer',
    ];
    //relations

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id')->withTrashed();
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id')->withTrashed();
    }

    // functions
    public function getStatus()
    {
        $status = [
            '1' => trans('Pending'),
            '2' => trans('Canceled'),
            '3' => trans('Delivered'),
            '4' => trans('Hold'),
            '5' => trans('Confirmed'),
            '6' => trans('Sending'),
            '7' => trans('The price is being received'),
            '8' => trans('Warehouse income'),
            '9' => trans('Replacing'),
            '10' => trans('Delivered to the merchant'),
            '11' => trans('Ready for delivery'),
            '12' => trans('Duplicate'),
            '13' => trans('Customer refused to receive'),
            // '7'=>trans('Commission Paid'),
        ];

        return @$status[$this->status];
    }

    public function statusColor()
    {
        $btn = [
            '1' => '#00c0ef',
            '2' => '#dd4b39',
            '3' => '#00a65a',
            '4' => '#f39c12',
            '5' => '#000080',
            '6' => '#0073b7',
            '7' => '#eb7134',
            '8' => '#50a14f',
            '9' => '#a626a4',
            '10' => '#2ca5e0',
            '11' => '#c4ceaa',
            '12' => '#95bdd0',
            '13' => '#ff048f'
        ];

        return @$btn[$this->status];
    }

    public static function getStatusColor()
    {
        $btn = [
            '1' => '#00c0ef',
            '2' => '#dd4b39',
            '3' => '#00a65a',
            '4' => '#f39c12',
            '5' => '#000080',
            '6' => '#0073b7',
            '7' => '#eb7134',
            '8' => '#50a14f',
            '9' => '#a626a4',
            '10' => '#2ca5e0',
            '11' => '#c4ceaa',
            '12' => '#95bdd0',
            '13' => '#ff048f'
        ];
        return $btn;
    }

    public static function getStatuses()
    {
        $statuses = collect(
            [
                [
                    'id' => 1,
                    'name' => 'Pending',
                    'sort' => 2
                ],
                [
                    'id' => 2,
                    'name' => 'Canceled',
                    'sort' => 8
                ],
                [
                    'id' => 3,
                    'name' => 'Delivered',
                    'sort' => 12
                ],
                [
                    'id' => 4,
                    'name' => 'Hold',
                    'sort' => 1
                ],
                [
                    'id' => 5,
                    'name' => 'Confirmed',
                    'sort' => 5,
                ],
                [
                    'id' => 6,
                    'name' => 'Sending',
                    'sort' => 7
                ],
                [
                    'id' => 7,
                    'name' => 'The price is being received',
                    'sort' => 13
                ],
                [
                    'id' => 8,
                    'name' => 'Warehouse income',
                    'sort' => 4
                ],
                [
                    'id' => 9,
                    'name' => 'Replacing',
                    'sort' => 9
                ],
                [
                    'id' => 10,
                    'name' => 'Delivered to the merchant',
                    'sort' => 6
                ],
                [
                    'id' => 11,
                    'name' => 'Ready for delivery',
                    'sort' => 11
                ],
                [
                    'id' => 12,
                    'name' => 'Duplicate',
                    'sort' => 10
                ],
                [
                    'id' => 13,
                    'name' => 'Customer refused to receive',
                    'sort' => 11
                ],
            ]
        );

        $statuses_sorted = $statuses->sortBy('sort');
        $statuses_sorted->values()->all();
        return $statuses_sorted;
    }

    //relations
    public function order_products(): HasMany
    {
        return $this->hasMany(OrderProduct::class, 'order_id', 'id');
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'currency_id');
    }

    public function supports(): HasMany
    {
        return $this->hasMany(Support::class, 'order_id', 'id')->orderBy('id', 'desc');
    }

    public function returns(): HasMany
    {
        return $this->hasMany(OrderReturn::class, 'order_id', 'id');
    }

    public function getMerchantsID()
    {
        return DB::table('orders')
            ->join('order_products', 'orders.id', '=', 'order_products.order_id')
            ->join('inventories', 'order_products.product_id', '=', 'inventories.id')
            ->select('inventories.merchant_id')
            ->where('orders.id', $this->id)
            ->whereNull('order_products.deleted_at')
            ->get()
            ->pluck('merchant_id')
            ->toArray();
    }


    public function getMerchantsNames()
    {
        return DB::table('orders')
            ->join('order_products', 'orders.id', '=', 'order_products.order_id')
            ->join('inventories', 'order_products.product_id', '=', 'inventories.id')
            ->join('merchant_users', 'inventories.merchant_id', '=', 'merchant_users.id')
            ->select('merchant_users.shop_name')
            ->where('orders.id', $this->id)
            ->whereNull('order_products.deleted_at')
            ->get()
            ->pluck('shop_name')
            ->unique()->toArray();
    }

    public function scopeUser($query, $value)
    {
        if (empty($value)) {
            return $query;
        }
        return $query->whereIn('user_id', (array)$value);
    }

    public function getOrderCommissionAmountAttribute()
    {
        return collect($this->order_products()->pluck('site_commission'))->sum();
    }

    public function getTotalWithCommissionAttribute()
    {
        return $this->total + collect($this->order_products()->pluck('site_commission'))->sum();
    }

    public function getTotalOrderProductWithCommissionAttribute()
    {
        return collect($this->order_products)->sum('total_product_price_with_site_commission');
    }
    
    public function getTotalOrderProductWithCommissionAndMarketerAttribute()
    {
        return collect($this->order_products)->sum('total_product_price_with_site_commission_and_marketer');
    }

    public function getTotalOrderPriceAttribute()
    {
        return $this->total_order_product_with_commission + $this->commission + $this->shipping + $this->overweight_price;
    }

    public function customer_order()
    {
        // dd('customer_orders');
        $customer_orders = Order::whereHas('customer', function ($query) {
            // dd($query);
            $query->where('customer_id', 614);
        })
            ->where('status', 3)
            ->where('user_id', Auth::user()->id)
            ->orderBy('id', 'desc')
            // ->count();
            ->get();
        // dd($customer_orders);

        // $count = 0;


        // foreach ($customer_orders as $customer_order) {
        //     $count += $customer_order['status'];
        // }
        // return $count;
        return $customer_orders->count();
    }
}
