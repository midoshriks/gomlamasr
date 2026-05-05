<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupPermission extends Model
{
    public $guarded=[];
    protected $table="group_permissions";

    public function permissions()
    {
        return $this->hasMany(Permission::class,'group_permission_id');
    }

}
