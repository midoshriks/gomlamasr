<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\SubCategoryResource;
use App\Models\Category;

class ProductResource extends JsonResource
{
    /*** Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    function imageUrl($imageName, $type = 'products')
    {
        if ($imageName) {
            return config('app.upload_url') . '/' . $type . '/' . $imageName;
        } else {
            return asset('assets/front/img/no-image.jpg');
        }
    }

    public function toArray($request)
    {
        $image = $this->images->first() ?? $this->product?->images->first();
        $image_type = $this->images->count() ? 'inventories' : 'products';
        return [
            "id" => (string) $this->id,
            "product_name" => $this->product?->name_ar,
            "categories" => $this->product?->category_id,
            // صورة المنتج الرئيسي
            'image_front_url' => $image ? $this->imageUrl($image->name, $image_type) : $this->imageUrl(null),
            // الصور كله (foreach)
            'images' => $this->images->count()
                ? $this->images->pluck('name')->map(function ($name) {
                    return $this->imageUrl($name, 'inventories');
                })->all()
                : (
                    $this->product?->images->count()
                    ? $this->product->images->pluck('name')->map(function ($name) {
                        return $this->imageUrl($name);
                    })->all()
                    :
                    [$this->imageUrl(null)]
                ),

            "manufacturing_places" => $this->product?->manufacturing_places,
            "quantity" => $this->stock,
            "brand" => $this->brand?->name,
            "storehouse" => $this->storehouse,
            "shop_name" => $this->merchant->shop_name,
            "offer_name" => $this->type_inventory,
            "offer_limit" => $this->offer_limit,
            "description" => $this->product?->description_ar,
            "attributes" => $this->attributes->map(function ($attribute) {
                return [
                    'id' => $attribute->id,
                    'name' => $attribute->name_ar,
                    'options' => $attribute->attribute_inventory_options($attribute->attribute_inventory_id, true)
                        ->map(function ($option) {
                            return [
                                'id' => $option->id,
                                'name' => $option->name_ar,
                                'stock' => $option->pivot->stock,
                            ];
                        })->values(),
                ];
            }),

            "price" => formated_price($this->new_price),       // بعد الخصم
            "regularPrice" => formated_price($this->regularPrice()), // قبل الخصم
            "discount" => $this->calculateDiscount(),
        ];
    }


    protected function regularPrice()
    {
        if ($this->offer && $this->offer_valid) {
            return  $this->price + $this->price_product_commission() + $this->price_store_commission();
        } else {
            return $this->new_price;
        }
    }

    private function calculateDiscount()
    {
        if ($this->offer && $this->offer_valid) {
            $originalPrice = $this->price + $this->price_product_commission() + $this->price_store_commission();

            if ($originalPrice > 0 && $this->new_price < $originalPrice) {
                $discount = (($originalPrice - $this->new_price) / $originalPrice) * 100;
                return (int) round($discount) . '%';
            }
        }
        return "0%";
    }
}
