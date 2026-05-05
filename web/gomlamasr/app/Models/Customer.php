<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;
    protected $guarded = [];


    public function state()
    {
        return $this->belongsTo(State::class, 'state_id')->withTrashed();
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id')->withTrashed();
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'customer_id')->orderBy('id', 'desc');
    }


    public function getTotalCalOrders()
    {
        // $orders =  $this->orders()->sum('total');
        $pending_orders =  $this->orders()->whereIn('status', [1, 4, 5, 6])->sum('total');
        $canceled_orders =  $this->orders()->where('status', 2)->sum('total');
        $delivered_orders =  $this->orders()->where('status', 3)->sum('total');

        return  [
            'count_pending' => $this->orders()->whereIn('status', [1, 4, 5, 6])->count(),
            'pending' => formated_price($pending_orders),
            'canceled' => formated_price($canceled_orders),
            'count_canceled' => $this->orders()->where('status', 2)->count(),
            'completed' => formated_price($delivered_orders),
            'count_completed' => $this->orders()->where('status', 3)->count(),
        ];
    }
}
