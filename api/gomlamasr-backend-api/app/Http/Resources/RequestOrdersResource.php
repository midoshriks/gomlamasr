<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Controllers\Front\IndexController;

class RequestOrdersResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        // ✅ Build receipt URL (AES encrypted id)
        $receiptUrl = url('/order-receipt/' . $this->id . '/' . rawurlencode('فواتيرك بين ايديك'). '?db=pro');

        return [
            //
            'id' => $this->id,
            'order_id' => $this->order_id,
            'user_id' => $this->user_id,
            'customer_id' => $this->customer_id,

            'name' => $this->name,
            'phone' => $this->phone,
            'phone_2' => $this->phone_2,

            'address' => $this->address,
            'street' => $this->street,
            'home' => $this->home,
            'flat' => $this->flat,

            'state_id' => $this->state_id,
            'city_id' => $this->city_id,

            'subtotal' => $this->subtotal,
            'shipping' => $this->shipping,
            'overweight_price' => $this->overweight_price,
            'commission' => $this->commission,
            'total' => $this->total,

            'totalWithCommission' => $this->totalWithCommission,
            'total_order_price' => $this->total_order_price,
            'total_order_product_with_commission' => $this->total_order_product_with_commission,
            'total_order_product_with_commission_and_marketer' => $this->total_order_product_with_commission_and_marketer,

            // ✅ NEW: receipt url
            'receipt_url' => $receiptUrl,

            // تحويل الحالة إلى كود ونص
            'status' => [
                'code' => $this->status,
                'text' => $this->getStatus() ?: 'غير معروف',
                'color' => $this->statusColor(),  // لو عايز ترجع اللون مع الحالة
            ],
            'brand' => $this->brand,
            'shipping_company' => $this->shipping_company,

            'comment' => $this->comment,
            'note' => $this->note,

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,

            'order_products' => $this->whenLoaded('order_products', function () {
                return $this->order_products->map(function ($product) {
                    return [
                        'id' => $product->id,
                        'order_id' => $product->order_id,
                        'product_id' => $product->product_id,
                        'quantity' => $product->quantity,
                        'return_quantity' => $product->return_quantity,
                        'real_quantity' => $product->real_quantity,
                        'has_decrement' => $product->has_decrement,

                        'price' => $product->price,
                        'product_price' => $product->product_price,
                        'subtotal' => $product->subtotal,

                        'site_commission' => $product->site_commission,
                        'commission' => $product->commission,
                        'total_commission' => $product->total_commission,

                        'total_product_price' => $product->total_product_price,
                        'total_product_price_with_site_commission' => $product->total_product_price_with_site_commission,
                        'total_product_price_with_site_commission_and_marketer' => $product->total_product_price_with_site_commission_and_marketer,

                        'created_at' => $product->created_at,
                        'updated_at' => $product->updated_at,
                        'deleted_at' => $product->deleted_at,
                    ];
                });
            }),
        ];
    }
}
