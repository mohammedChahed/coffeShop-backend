<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OpeningHour extends Model
{
    /** @use HasFactory<\Database\Factories\OpeningHourFactory> */
    use HasFactory;

    protected $fillable = ['cafe_info_id', 'day_of_week', 'open_time', 'close_time'];

    protected function casts(): array
    {
        return [
            'day_of_week' => 'integer',
        ];
    }

    public function cafeInfo(): BelongsTo
    {
        return $this->belongsTo(CafeInfo::class);
    }
}
