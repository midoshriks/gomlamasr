<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Attribute extends Model
{
    use SoftDeletes;
    
    public $guarded=[];

    public function options()
    {
        return $this->hasMany(AttributeOption::class,'attribute_id')->orderBy('id','asc');
    }

    public function product()
    {
        return $this->belongsTo(Product::class,'product_id');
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

    public function inventories()
    {
        return $this->belongsToMany(Inventory::class, 'attribute_inventory')
            ->withPivot('id as attribute_inventory_id')
            ->withTimestamps();
    }


    public function attribute_inventory_options($attribute_inventory_id, $null_deleted_at = False)
    {
 
        $attribute_inventory_options =  $this->belongsToMany(AttributeOption::class, 'attribute_inventory_options')
        ->where('attribute_inventory_options.attribute_inventory_id', $attribute_inventory_id)->withPivot(['id as attribute_inventory_option_id', 'attribute_inventory_id', 'attribute_option_id', 'stock'])
        ->withTimestamps();        
        if($null_deleted_at)
            $attribute_inventory_options = $attribute_inventory_options->whereNull('attribute_inventory_options.deleted_at');
        
        // dump($attribute_inventory_options->get());
        return  $attribute_inventory_options->get();

    }
}
