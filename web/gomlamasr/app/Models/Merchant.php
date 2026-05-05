<?php
namespace App\Models;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Passport\HasApiTokens;

class Merchant extends Authenticatable
{
    use Notifiable,SoftDeletes,HasApiTokens;

    protected $table = 'merchant_users';

    protected $guard = "merchant";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'shop_name',
        'password',
        'phone',
        'state_id',
        'city_id',
        'area_id',
        'address',
        'provider',
        'privder_id',
        'brand',
        'facebook_link',
        'telegram_link',
        'note',
        'private_warhouses_address',
        'expire_date'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];


    // //relations

    public function admin_merchant()
    {
        return $this->hasMany(Order::class,'merchant_id');
    }

    // public function orders()
    // {
    //     return $this->hasMany(Order::class,'merchant_id');
    // }


    // public function pending_orders()
    // {
    //     return $this->hasMany(Order::class,'merchant_id')->where('status',1);
    // }

    // public function canceled_orders()
    // {
    //     return $this->hasMany(Order::class,'merchant_id')->where('status',2);
    // }

    // public function delivered_orders()
    // {
    //     return $this->hasMany(Order::class,'merchant_id')->where('status',3);
    // }

    public function state()
    {
        return $this->belongsTo(State::class,'state_id')->withTrashed();
    }

    public function city()
    {
        return $this->belongsTo(City::class,'city_id')->withTrashed();
    }

    public function area()
    {
        return $this->belongsTo(Area::class,'area_id')->withTrashed();
    }

    public function payments()
    {
        return $this->hasMany(Payment::class,'merchant_id');
    }

    public function payment_method()
    {
        return $this->hasOne(MerchantPaymentMethod::class,'merchant_id');
    }

    public function admins()
    {
        return $this->belongsToMany(Admin::class , 'admin_merchant');
    }

    // public function total_sales()
    // {
    //     $orders=\App\Models\Order::where('merchant_id',$this->id)->get();
    //     $total=0;

    //     foreach($orders as $order)
    //     {
    //       $total+=$order['total'];
    //     }

    //     return $total;
    // }


    public function images()
    {
        return $this->morphMany(Image::class,'imageable');
    }

    function check_expire()
    {
        $current_date = new \DateTime("today");
        $expire_date = new \DateTime($this->expire_date);
        // dd($this->expire_date != null, $current_date , $expire_date);
        if ($this->expire_date != null && $current_date > $expire_date) {
            return false;
        }
        return true;
    }

    public function inventories()
    {
        return $this->hasMany(Inventory::class)->orderBy('id', 'desc');
    }
}
