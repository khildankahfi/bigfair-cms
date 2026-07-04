<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SponsorResource;
use App\Models\Sponsor;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Cache;

class SponsorController extends Controller
{
    /**
     * Display a listing of active sponsors, grouped by level.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $cacheKey = 'api_sponsors_' . md5($request->fullUrl());

        $sponsors = Cache::remember($cacheKey, 3600, function () use ($request) {
            $query = Sponsor::where('is_active', true);

            // Filter by sponsor level
            if ($request->filled('level')) {
                $query->where('level', $request->input('level'));
            }

            // Order: platinum → gold → silver → bronze
            $query->orderByRaw("FIELD(level, 'platinum', 'gold', 'silver', 'bronze')")->orderBy('name');

            return $query->get();
        });

        return SponsorResource::collection($sponsors);
    }
}
