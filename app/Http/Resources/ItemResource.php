<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ItemResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'category' => $this->category->name ?? null,
            'name' => $this->name,
            'description' => $this->description,
            'price' => (float)$this->price,
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
