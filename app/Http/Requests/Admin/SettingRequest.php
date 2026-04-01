<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // General
            'site_name' => 'nullable|string|max:255',
            'site_tagline' => 'nullable|string|max:255',
            'logo_light' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'logo_dark' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'favicon' => 'nullable|image|mimes:ico,png,jpg,webp|max:512',

            // Affiliate
            'amazon_associate_id' => 'nullable|string|max:255',
            'affiliate_disclosure' => 'nullable|string',
            'enable_check_price' => 'nullable|in:on,off,1,0',

            // SEO
            'google_analytics_id' => 'nullable|string|max:50',
            'facebook_pixel_code' => 'nullable|string',
            'default_meta_title' => 'nullable|string|max:255',
            'default_meta_description' => 'nullable|string',

            // Social
            'facebook_url' => 'nullable|url',
            'youtube_url' => 'nullable|url',
            'twitter_url' => 'nullable|url',
            'instagram_url' => 'nullable|url',
            'contact_email' => 'nullable|email',

            // Performance
            'maintenance_mode' => 'nullable|in:on,off,1,0',
        ];
    }
}
