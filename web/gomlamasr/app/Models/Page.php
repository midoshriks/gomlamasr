<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    public $guarded=[];

    public $appends=['name','body'];
    
    public function getNameAttribute()
    {
        $locale='name_'.app()->getLocale();

        return $this->$locale;
    }

    public function getBodyAttribute()
    {
        $locale='body_'.app()->getLocale();

        return $this->$locale;
    }

    public function scopeActive($query)
    {
        return $query->where('active',true);
    }
}
