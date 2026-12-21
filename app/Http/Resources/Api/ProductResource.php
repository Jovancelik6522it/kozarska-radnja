<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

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
            'id' => $this->id,
            'category_id' => $this->category_id,
            'name' => $this->name,
            'description' => $this->description,
            'base_price' => $this->base_price,
            'consumption_factor' => $this->consumption_factor,
            'image' => $this->image,
            'is_available' => $this->is_available,
            'orders' => OrderCollection::make($this->whenLoaded('orders')),
        ];
    }
}
