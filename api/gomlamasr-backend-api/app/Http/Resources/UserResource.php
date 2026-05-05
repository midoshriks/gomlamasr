<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
          'email'=>$this->email,
          'api_token'=>$this->api_token,
          'phone'=>$this->phone,
          'state'=>$this->state['name'],
          'city'=>$this->city['name'],
          'address'=>$this->address,
          'total_balance'=>formated_price($this->total_balance),
          'created_at'=>($this->created_at)?$this->created_at->diffForHumans():'',
        ];
    }
}
