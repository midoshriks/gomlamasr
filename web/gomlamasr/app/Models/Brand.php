<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Brand extends Model
{
    use softDeletes;
    
    protected $guarded=[];

    public function scopeActive($query)
    {
        return $query->where('active',true);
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

    public function products()
    {
        return $this->hasMany(Product::class,'brand_id','id');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class,'category_brand','brand_id','category_id');
    }

    public function  image()
    {
        return $this->morphOne(Image::class,'imageable');
    }
}
