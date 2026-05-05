<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FollowCustomer extends Model
{
    use HasFactory;

    protected $table = 'follow_customers';

    protected $fillable = [
        'customer_id',
        'shope_id',
        'shope_naw_id',
    ];

    // Relations

    /**
     * العميل اللي عامل follow للمتجر
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * المتجر اللي العميل اختاره (من جدول users)
     */
    public function shop()
    {
        return $this->belongsTo(User::class, 'shope_id');
    }

    /**
     * Scope: جيب كل العملاء اللي بيتبعوا متجر معين
     */
    public function scopeForShop($query, $shopId)
    {
        return $query->where('shope_id', $shopId);
    }

    /**
     * Scope: جيب كل المتاجر اللي العميل بيتبعها
     */
    public function scopeForCustomer($query, $customerId)
    {
        return $query->where('customer_id', $customerId);
    }
}
