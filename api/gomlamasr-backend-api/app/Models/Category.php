<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use softDeletes;

    protected $guarded = [];
    protected $appends = ['name'];

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id', 'id');
    }

    public function subCategories()
    {
        return $this->hasMany(Category::class, 'parent_id', 'id');
    }

    public function getNameAttribute()
    {
        if (app()->getLocale() == 'ar') {
            return $this->name_ar;
        } else {
            return $this->name_en;
        }
    }

    public function category_products()
    {
        return $this->hasMany(Product::class, 'category_id', 'id');
    }

    public function subcategory_products()
    {
        return $this->hasMany(Product::class, 'subcategory_id', 'id');
    }

    public function category_brands()
    {
        return $this->hasMany(Brand::class, 'category_id', 'id');
    }

    public function subcategory_brands()
    {
        return $this->hasMany(Brand::class, 'subcategory_id', 'id');
    }

    public function main()
    {
        if ($this->parent_id > 0) {
            return false;
        } else {
            return true;
        }
    }

    public function brands()
    {
        return $this->belongsToMany(Brand::class, 'category_brand', 'category_id', 'brand_id');
    }

    public function image()
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'category_user');
    }

    // العلاقه بين الكاتيجوري والـ products
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }
}
