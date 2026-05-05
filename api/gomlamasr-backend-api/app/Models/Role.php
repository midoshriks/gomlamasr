<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    public $guarded=[];

    public function permissions()
    {
        return $this->hasMany(RolePermission::class,'role_id','id');
    }

}
