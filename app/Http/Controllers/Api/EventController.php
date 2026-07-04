<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EventResource;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Cache;

class EventController extends Controller
{
    /**
     * Display a listing of events with search, filter, and pagination.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Event::query();

        // Optional Filter by status (default is published if not specified)
        if ($request->has('status')) {
            $query->where('status', $request->input('status'));
        } else {
            $query->where('status', 'published');
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        // Filter by featured
        if ($request->filled('featured')) {
            $query->where('featured', filter_var($request->input('featured'), FILTER_VALIDATE_BOOLEAN));
        }

        // Search by title, location, description
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Sort by date ascending (upcoming events first)
        $query->orderBy('date', 'asc')->orderBy('time', 'asc');

        // Pagination
        $perPage = $request->input('per_page', 10);
        $events = $query->paginate($perPage);

        return EventResource::collection($events);
    }

    /**
     * Display the specified event by slug.
     */
    public function show($slug): EventResource
    {
        $event = Cache::remember("api_event_{$slug}", 3600, function () use ($slug) {
            return Event::where('slug', $slug)->firstOrFail();
        });

        return new EventResource($event);
    }
}
