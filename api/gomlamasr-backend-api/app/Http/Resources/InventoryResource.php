<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InventoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $image = $this->images->first();
        
        return [
            'id' => (string) $this->id,

            // Product details from related Product model
            'product_name' => $this->product?->name_ar ?? '',
            'category_id' => $this->product?->category_id ?? null,
            'manufacturing_places' => $this->product?->manufacturing_places ?? '',

            // Images
            'image_front_url' => $image ? asset('uploads/' . $image->name) : asset('assets/front/img/no-image.jpg'),
            'image_front_small_url' => $image ? asset('uploads/' . $image->name) : asset('assets/front/img/no-image.jpg'),
            'image_nutrition_url' => $image ? asset('uploads/' . $image->name) : asset('assets/front/img/no-image.jpg'),

            // Inventory-specific details
            'quantity' => $this->stock,
            'price' => \formated_price($this->new_price),        // discounted price
            'regular_price' => \formated_price($this->offer),    // original price
            'discount' => $this->calculateDiscount(),
        ];
    }

    /**
     * Calculate discount percentage based on original price (offer) and discounted price (new_price).
     *
     * @return string
     */
    private function calculateDiscount()
    {
        if ($this->offer > 0 && $this->new_price < $this->offer) {
            $discount = 100 - (($this->new_price / $this->offer) * 100);
            return round($discount, 2) . '%';
        }
        return '0%';
    }
}
