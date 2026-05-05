<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AttributeOption extends Model
{
    use SoftDeletes;

    public $guarded=[];

    public function attribute()
    {
        return $this->belongsTo(Attribute::class,'attribute_id');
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
}
