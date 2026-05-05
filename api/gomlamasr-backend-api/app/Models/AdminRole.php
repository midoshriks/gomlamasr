<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminRole extends Model
{
    public $guarded=[];
    
    public function admin()
    {
        return $this->belongsTo(Admin::class,'admin_id','id');
    }

    public function role()
    {
        return $this->belongsTo(Role::class,'role_id','id');
    }

}
