<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CafeInfo extends Model
{
    /** @use HasFactory<\Database\Factories\CafeInfoFactory> */
    use HasFactory;

    protected $fillable = ['name', 'logo', 'description', 'address', 'phone', 'email'];

    public function socialMedia(): HasMany
    {
        return $this->hasMany(SocialMedia::class);
    }

    public function openingHours(): HasMany
    {
        return $this->hasMany(OpeningHour::class);
    }
}
