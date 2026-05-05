<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use Notifiable, SoftDeletes, HasApiTokens;

    protected $guard = "web";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'state_id',
        'city_id',
        'address',
        'provider',
        'privder_id',
        'brand',
        'facebook_link',
        'telegram_link',
        'note',
        'store_active',
        'store_name_en',
        'store_address',
        'store_outlet',
        'pickup_points',
        'store_commission',
        'meta_title',
        'meta_description',
        'whatsapp_link',
        'expire_date'
    ];
    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
        'pivot'
    ];
    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];


    //relations

    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id')->orderBy('id', 'desc');
    }


    public function pending_orders()
    {
        return $this->hasMany(Order::class, 'user_id')->where('status', 1);
    }

    public function canceled_orders()
    {
        return $this->hasMany(Order::class, 'user_id')->where('status', 2);
    }

    public function delivered_orders()
    {
        return $this->hasMany(Order::class, 'user_id')->where('status', 3);
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id')->withTrashed();
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id')->withTrashed();
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'user_id');
    }

    public function payment_method()
    {
        return $this->hasOne(UserPaymentMethod::class, 'user_id');
    }

    public function products()
    {
        return $this->belongsToMany(Product::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_user');
    }

    public function admins()
    {
        return $this->belongsToMany(Admin::class, 'admin_user');
    }

    public function notification()
    {
        return $this->belongsToMany(Product::class, 'product_user_notification');
    }


    public function total_sales()
    {
        $orders = \App\Models\Order::where('user_id', $this->id)->get();
        $total = 0;

        foreach ($orders as $order) {
            $total += $order['total'];
        }

        return $total;
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeStore_active($query)
    {
        return $query->where('store_active', true);
    }

    public function news(): HasMany
    {
        return $this->hasMany(News::class, 'user_id');
    }

    public function banners(): HasMany
    {
        return $this->hasMany(Banner::class, 'user_id');
    }

    public function visibleBanners()
    {
        return Banner::where(function ($q) {
            $q->where('user_id', $this->id)
                ->orWhere('isPublic', 1);
        })->where('status', 1);
    }
    function check_expire()
    {
        $current_date = new \DateTime("today");
        $expire_date = new \DateTime($this->expire_date);
        if ($this->expire_date != null && $current_date > $expire_date) {
            return false;
        }
        return true;
    }

    public function customers()
    {
        return $this->belongsToMany(Customer::class, 'customer_users', 'user_id', 'customer_id')->withTimestamps();
    }

    /**
     * العملاء اللي بيتبعوا المتجر ده
     */
    public function followers()
    {
        return $this->belongsToMany(Customer::class, 'follow_customers', 'shope_id', 'customer_id')
            ->withTimestamps();
    }

    /**
     * سجل الـ followers
     */
    public function followRecords()
    {
        return $this->hasMany(FollowCustomer::class, 'shope_id');
    }
}
