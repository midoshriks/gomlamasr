<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class City extends Model
{
    use softDeletes;

    protected $appends = ['name'];

    protected $guarded = [];

    public $timestamps = false;

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    public function city_translations()
    {
        return $this->hasMany(CitiesTranslation::class, 'city_id');
    }

    public function getNameAttribute()
    {
        if (app()->getLocale() == 'ar') {
            return $this->name_ar;
        } else {
            return $this->name_en;
        }
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }


    public function areas()
    {
        return $this->hasMany(Area::class);
    }
}
