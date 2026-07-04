<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SettingResource;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    /**
     * Display the global settings.
     */
    public function index(): SettingResource
    {
        $setting = Cache::remember('api_settings', 86400, function () {
            return Setting::first() ?? new Setting();
        });

        return new SettingResource($setting);
    }
}
