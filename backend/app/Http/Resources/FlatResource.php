<?php

// App/Http/Resources/FlatResource.php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FlatResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'owner_id' => $this->owner_id,
            'floor' => $this->floor,
            'price' => $this->price,
            'building_id' => $this->building_id,
            'number' => $this->number,
            'tenant_id' => $this->tenant_id,
            // Prevent N+1 (works only if eager-loaded)
            'owner' => new UserResource($this->whenLoaded('owner')),

            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}


