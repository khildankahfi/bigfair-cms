<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SpeakerResource;
use App\Models\Speaker;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Cache;

class SpeakerController extends Controller
{
    /**
     * Display a listing of all speakers (with optional event relationship).
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $cacheKey = 'api_speakers_' . md5($request->fullUrl());

        $speakers = Cache::remember($cacheKey, 3600, function () use ($request) {
            $query = Speaker::query();

            // Search by name, position, or company
            if ($request->filled('search')) {
                $search = $request->input('search');
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('position', 'like', "%{$search}%")
                      ->orWhere('company', 'like', "%{$search}%");
                });
            }

            // Filter speakers belonging to a specific event
            if ($request->filled('event_id')) {
                $query->whereHas('events', fn ($q) => $q->where('events.id', $request->input('event_id')));
            }

            $query->with('events')->orderBy('name');

            $perPage = $request->input('per_page', 10);
            return $query->paginate($perPage);
        });

        return SpeakerResource::collection($speakers);
    }

    /**
     * Display a single speaker with their events.
     */
    public function show(Speaker $speaker): SpeakerResource
    {
        $cacheKey = "api_speaker_{$speaker->id}";

        $cachedSpeaker = Cache::remember($cacheKey, 3600, function () use ($speaker) {
            $speaker->load('events');
            return $speaker;
        });

        return new SpeakerResource($cachedSpeaker);
    }
}
