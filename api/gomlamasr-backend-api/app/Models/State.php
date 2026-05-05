<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class State extends Model
{
    use softDeletes;
    
    protected $appends=['name'];

    protected $guarded=[];

    public $timestamps=false;

    public function cities()
    {
        return $this->hasMany(City::class,'state_id')->active();
    }

    public function trans_states()
    {
       return $this->hasMany(StatesTranslation::class,'state_id');
    }

    public function getNameAttribute()
    {
        if(app()->getLocale()=='ar')
        {
            return $this->name_ar;
        }
        else{
            return $this->name_en;            
        }
    }

    public function scopeActive($query)
    {
        return $query->where('active',true);
    }
}
