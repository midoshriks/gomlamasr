<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\SubCategoryResource;

class CategoryResource extends JsonResource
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
            'id' => $this->id,
            'name' => $this->name,
            // 20225-08-13
            'image_front_small_url' => config('app.upload_url') . '/categories/'  . $this->image?->name, // من علاقة image
            // 20225-08-13
            'subcategories' => SubCategoryResource::collection($this->whenLoaded('subcategories')),
            // 'products' => ProductResource::collection($this->whenLoaded('products')),
        ];
    }
}
