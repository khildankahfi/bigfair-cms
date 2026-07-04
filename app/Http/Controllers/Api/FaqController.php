<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FaqResource;
use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Cache;

class FaqController extends Controller
{
    /**
     * Display all active FAQs ordered by sort_order.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $cacheKey = 'api_faqs_' . md5($request->fullUrl());

        $faqs = Cache::remember($cacheKey, 3600, function () use ($request) {
            $query = Faq::where('is_active', true);

            // Optional search on question
            if ($request->filled('search')) {
                $search = $request->input('search');
                $query->where(function ($q) use ($search) {
                    $q->where('question', 'like', "%{$search}%")
                      ->orWhere('answer', 'like', "%{$search}%");
                });
            }

            return $query->orderBy('sort_order')->get();
        });

        return FaqResource::collection($faqs);
    }
}
