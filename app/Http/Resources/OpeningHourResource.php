<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OpeningHourResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $days = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];

        return [
            'id' => $this->id,
            'day_of_week' => $this->day_of_week,
            'day_name' => $days[$this->day_of_week] ?? 'Unknown',
            'open_time' => $this->open_time,
            'close_time' => $this->close_time,
        ];
    }
}
