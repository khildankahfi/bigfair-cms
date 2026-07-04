<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\HeroSectionController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('throttle:api')->group(function () {
    
    // Aggregated Home API
    Route::get('/home', [\App\Http\Controllers\Api\HomeController::class, 'index']);

    // Hero Module API
    Route::get('/hero-sections', [HeroSectionController::class, 'index']);

    // About Module API
    Route::get('/about-sections', [\App\Http\Controllers\Api\AboutSectionController::class, 'index']);

    // Event Module API
    Route::get('/events', [\App\Http\Controllers\Api\EventController::class, 'index']);
    Route::get('/events/{slug}', [\App\Http\Controllers\Api\EventController::class, 'show']);

    // Speaker Module API
    Route::get('/speakers', [\App\Http\Controllers\Api\SpeakerController::class, 'index']);
    Route::get('/speakers/{speaker}', [\App\Http\Controllers\Api\SpeakerController::class, 'show']);

    // Sponsor Module API
    Route::get('/sponsors', [\App\Http\Controllers\Api\SponsorController::class, 'index']);

    // Partner Module API
    Route::get('/partners', [\App\Http\Controllers\Api\PartnerController::class, 'index']);

    // Gallery Module API
    Route::get('/gallery', [\App\Http\Controllers\Api\GalleryController::class, 'index']);
    Route::get('/gallery/{gallery}', [\App\Http\Controllers\Api\GalleryController::class, 'show']);

    // FAQ Module API
    Route::get('/faqs', [\App\Http\Controllers\Api\FaqController::class, 'index']);

    // Testimonial Module API
    Route::get('/testimonials', [\App\Http\Controllers\Api\TestimonialController::class, 'index']);

    // Contact Module API
    Route::get('/contact', [\App\Http\Controllers\Api\ContactController::class, 'index']);

    // Settings Module API
    Route::get('/settings', [\App\Http\Controllers\Api\SettingController::class, 'index']);

});
