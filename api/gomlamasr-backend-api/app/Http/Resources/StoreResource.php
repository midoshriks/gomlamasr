<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StoreResource extends JsonResource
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
            'id'                 => $this->id,
            'name'               => $this->name,
            'email'              => $this->email,
            'phone'              => $this->phone,

            'state_id'           => $this->state_id,
            'city_id'            => $this->city_id,
            'address'            => $this->address,

            'total_balance'      => (float) $this->total_balance,
            'paid_balance'       => (float) $this->paid_balance,
            'hold_balance'       => (float) $this->hold_balance,
            'confirmed_balance'  => (float) $this->confirmed_balance,

            'active'             => (bool) $this->active,
            'areas_active'       => (bool) $this->areas_active,
            'store_active'       => (bool) $this->store_active,
            'can_edit'           => (bool) $this->can_edit,

            'brand'              => $this->brand,
            'note'               => $this->note,

            'store_name_en'      => $this->store_name_en,
            'store_logo'         => $this->store_logo,
            'store_background'   => $this->store_background,

            'store_address'      => $this->store_address,
            'store_outlet'       => $this->store_outlet,
            'pickup_points'      => $this->pickup_points,

            'meta_title'         => $this->meta_title,
            'meta_description'   => $this->meta_description,

            'store_commission'   => (float) $this->store_commission,
            'expire_date'        => $this->expire_date,

            'facebook_link'      => $this->facebook_link,
            'telegram_link'      => $this->telegram_link,
            'whatsapp_link'      => $this->whatsapp_link,

            'created_at'         => $this->created_at,
            'updated_at'         => $this->updated_at,
        ];
    }
}
