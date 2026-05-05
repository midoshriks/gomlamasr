<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $guarded=[];

    public function getNameAttribute()
    {
       if(app()->getLocale()=='en')
       {
         return $this->name_en;
       }
       elseif(app()->getLocale()=='ar'){
        return $this->name_ar;
       }
    }
}
