<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CafeInfoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'logo' => $this->logo,
            'description' => $this->description,
            'address' => $this->address,
            'phone' => $this->phone,
            'email' => $this->email,
            'social_media' => SocialMediaResource::collection($this->whenLoaded('socialMedia')),
            'opening_hours' => OpeningHourResource::collection($this->whenLoaded('openingHours')),
            'created_at' => $this->created_at,
        ];
    }
}
