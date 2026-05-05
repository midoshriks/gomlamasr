<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin  extends Authenticatable
{
    use Notifiable;

    protected $guard = "admin";

    // @20250508_mo2men
    public function isSuperAdmin()
    {
        return in_array(13, auth()->guard('admin')->user()->roles->pluck('role_id')->toArray());
    }
    // e@20250508_mo2men
    
    public function roles()
    {
        return $this->hasMany(AdminRole::class,'admin_id','id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class , 'admin_user');
    }

    public function merchants()
    {
        return $this->belongsToMany(Merchant::class , 'admin_merchant'); //->withPivot('admin_id', 'merchant_id')->select('admin_id', 'merchant_id');
    }

}
