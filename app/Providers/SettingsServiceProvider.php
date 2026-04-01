<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class SettingsServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Share settings with all views
        // Using try-catch to prevent application crash if table/migration doesn't exist
        try {
            $settings = \App\Models\Setting::all()->pluck('value', 'key')->toArray();
            view()->share('settings', $settings);
        } catch (\Exception $e) {
            view()->share('settings', []);
        }
    }
}
