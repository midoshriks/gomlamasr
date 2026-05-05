<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Database\Eloquent\Model;

use Illuminate\Foundation\Auth\User as Authenticatable; // ✅ غيّر الـ import ده
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens; // ✅ أضف ده

class Customer extends Authenticatable // ✅ غيّر من Model لـ Authenticatable
{
    use HasFactory, HasApiTokens; // ✅ أضف HasApiTokens
    protected $guarded = [];

    protected $hidden = ['password'];

    protected $casts = [
        'password' => 'hashed',
    ];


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

    public function users()
    {
        return $this->belongsToMany(User::class, 'customer_users', 'customer_id', 'user_id')->withTimestamps();
    }

    // --- Image Helper ---
    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? 'https://gomlamasr.com/uploads/customers/' . $this->image
            : '';
    }

    public function getTotalCalOrders()
    {
        $pending_orders   = $this->orders()->whereIn('status', [1, 4, 5, 6])->sum('total');
        $canceled_orders  = $this->orders()->where('status', 2)->sum('total');
        $delivered_orders = $this->orders()->where('status', 3)->sum('total');

        return [
            'count_pending'    => $this->orders()->whereIn('status', [1, 4, 5, 6])->count(),
            'pending'          => formated_price($pending_orders),
            'canceled'         => formated_price($canceled_orders),
            'count_canceled'   => $this->orders()->where('status', 2)->count(),
            'completed'        => formated_price($delivered_orders),
            'count_completed'  => $this->orders()->where('status', 3)->count(),
        ];
    }

    /**
     * المتاجر اللي العميل بيتبعها
     */
    public function followedShops()
    {
        return $this->belongsToMany(User::class, 'follow_customers', 'customer_id', 'shope_id')
            ->withTimestamps();
    }

    /**
     * سجل الـ follows
     */
    public function follows()
    {
        return $this->hasMany(FollowCustomer::class, 'customer_id');
    }


}
