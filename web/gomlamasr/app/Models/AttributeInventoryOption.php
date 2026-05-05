<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AttributeInventoryOption extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = [];

    public function option()
    {
        return $this->belongsTo(AttributeOption::class, 'attribute_option_id', 'id');
    }   

}
