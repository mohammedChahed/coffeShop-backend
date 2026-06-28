<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialMedia extends Model
{
    /** @use HasFactory<\Database\Factories\SocialMediaFactory> */
    use HasFactory;

    protected $fillable = ['cafe_info_id', 'platform', 'url'];

    public function cafeInfo(): BelongsTo
    {
        return $this->belongsTo(CafeInfo::class);
    }
}
