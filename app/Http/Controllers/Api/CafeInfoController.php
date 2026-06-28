<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCafeInfoRequest;
use App\Http\Resources\CafeInfoResource;
use App\Http\Resources\SocialMediaResource;
use App\Http\Resources\OpeningHourResource;
use App\Models\CafeInfo;
use App\Models\SocialMedia;
use App\Models\OpeningHour;
use Illuminate\Http\Request;

class CafeInfoController extends Controller
{
    public function show()
    {
        $cafeInfo = CafeInfo::with('socialMedia', 'openingHours')->first();

        if (! $cafeInfo) {
            return response()->json(['data' => null]);
        }

        return new CafeInfoResource($cafeInfo);
    }

    public function update(StoreCafeInfoRequest $request)
    {
        $cafeInfo = CafeInfo::firstOrCreate([]);
        $cafeInfo->update($request->validated());

        return new CafeInfoResource($cafeInfo->load('socialMedia', 'openingHours'));
    }

    public function updateSocialMedia(Request $request)
    {
        $cafeInfo = CafeInfo::firstOrCreate([]);

        $request->validate([
            'platforms' => ['required', 'array'],
            'platforms.*.platform' => ['required', 'string', 'max:50'],
            'platforms.*.url' => ['required', 'url', 'max:500'],
        ]);

        // Delete existing and recreate
        $cafeInfo->socialMedia()->delete();
        foreach ($request->platforms as $platform) {
            $cafeInfo->socialMedia()->create($platform);
        }

        return SocialMediaResource::collection($cafeInfo->socialMedia()->get());
    }

    public function updateOpeningHours(Request $request)
    {
        $cafeInfo = CafeInfo::firstOrCreate([]);

        $request->validate([
            'hours' => ['required', 'array'],
            'hours.*.day_of_week' => ['required', 'integer', 'between:0,6'],
            'hours.*.open_time' => ['required', 'date_format:H:i'],
            'hours.*.close_time' => ['required', 'date_format:H:i'],
        ]);

        $cafeInfo->openingHours()->delete();
        foreach ($request->hours as $hour) {
            $cafeInfo->openingHours()->create($hour);
        }

        return OpeningHourResource::collection($cafeInfo->openingHours()->get());
    }
}
