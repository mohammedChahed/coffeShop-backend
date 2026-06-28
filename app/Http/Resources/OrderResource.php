<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_id' => 'CMD-' . str_pad((string) $this->id, 3, '0', STR_PAD_LEFT),
            'user_id' => $this->user_id,
            'order_date' => $this->order_date,
            'total_amount' => (float) $this->total_amount,
            'status' => $this->status,
            'delivery_address' => $this->delivery_address,
            'client_name' => $this->client_name,
            'client_phone' => $this->client_phone,
            'notes' => $this->notes,
            'items' => OrderItemResource::collection($this->whenLoaded('items')),
            'created_at' => $this->created_at,
        ];
    }
}
