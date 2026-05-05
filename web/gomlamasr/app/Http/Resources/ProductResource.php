<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\SubCategoryResource;
use App\Models\Category;
class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id'=>$this->id,
            'name'=>$this->name,
            'description'=>$this->description,
            'stock'=>$this->stock,
            'price'=>$this->price,
            'offer'=>$this->offer,
            'brand'=>$this->brand['name'],
            'barcodes'=>$this->barcodes,
            'serial_number'=>$this->serial_number,
            'commission'=>formated_price($this->commission),
            'active'=>$this->active,
            'category'=>new CategoryResource($this->whenLoaded('category')),
            'subcategory'=>new SubCategoryResource($this->whenLoaded('subcategory')),
            'created_at'=>$this->created_at->diffForHumans(),
        ];
    }


}
