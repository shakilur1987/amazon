<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingRequest;
use App\Models\Setting;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class SettingController extends Controller
{
    /**
     * Display the platform settings page.
     */
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        
        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Update the platform settings.
     */
    public function update(SettingRequest $request)
    {
        $validated = $request->validated();
        
        // Handle Toggles (if not present in request, set to 'off')
        $toggles = ['enable_check_price', 'maintenance_mode'];
        foreach ($toggles as $toggle) {
            Setting::set($toggle, $request->has($toggle) ? 'on' : 'off', 'toggle');
        }

        // Handle Text Fields
        $textFields = [
            'site_name', 'site_tagline', 'amazon_associate_id', 
            'affiliate_disclosure', 'google_analytics_id', 'facebook_pixel_code',
            'default_meta_title', 'default_meta_description', 'facebook_url',
            'youtube_url', 'twitter_url', 'instagram_url', 'contact_email'
        ];

        foreach ($textFields as $field) {
            if ($request->has($field)) {
                Setting::set($field, $validated[$field], 'text');
            }
        }

        // Handle File Uploads
        $files = ['logo_light', 'logo_dark', 'favicon'];
        $manager = new ImageManager(new Driver());

        foreach ($files as $fileKey) {
            if ($request->hasFile($fileKey)) {
                $file = $request->file($fileKey);
                
                // Define path and filename
                $filename = $fileKey . '.' . $file->getClientOriginalExtension();
                $path = 'settings/' . $filename;

                // Process image based on type
                $image = $manager->read($file);
                
                if ($fileKey === 'favicon') {
                    $image->resize(64, 64);
                } else {
                    // Just ensure it's not crazy big, e.g., max width 500
                    if ($image->width() > 500) {
                        $image->scale(width: 500);
                    }
                }

                // Save to public disk
                $encoded = $image->encode();
                Storage::disk('public')->put($path, (string) $encoded);

                // Update setting with the path
                Setting::set($fileKey, '/storage/' . $path, 'file');
            }
        }

        return redirect()->back()->with('success', 'Platform settings updated successfully.');
    }

    /**
     * Clear application cache.
     */
    public function clearCache()
    {
        Artisan::call('optimize:clear');
        
        return redirect()->back()->with('success', 'Application cache cleared successfully!');
    }
}
