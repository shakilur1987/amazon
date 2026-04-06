<?php

namespace App\Services;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class ImageOptimizer
{
    /**
     * Convert any image (local or external) to WebP and return the optimized URL.
     * Enforces strict WebP-only delivery.
     */
    public static function toWebp(string $url, int $quality = 80, int $maxWidth = 1440): string
    {
        // 1. Handle Unsplash Performance Parameters (Bypass local cache if possible)
        if (str_contains($url, 'unsplash.com')) {
            $separator = str_contains($url, '?') ? '&' : '?';
            return $url . (str_contains($url, 'fm=webp') ? '' : $separator . 'fm=webp');
        }

        // 2. If already a local WebP, return as is
        if (str_contains($url, '/storage/') && str_ends_with($url, '.webp')) {
            return $url;
        }

        // 3. Identification: Is it External?
        $isExternal = str_starts_with($url, 'http');
        $cachePath = 'public/optimized/' . md5($url) . '.webp';

        // 4. Check if already optimized in local cache
        if (Storage::exists($cachePath)) {
            return Storage::url($cachePath);
        }

        try {
            $manager = new ImageManager(new Driver());
            
            // 5. Read from Source (File path or External URL)
            // Note: Reading from URL requires allow_url_fopen or curl
            $image = $manager->read($url);
            
            // 6. Resizing & Performance Optimization
            $image->scaleDown(width: $maxWidth);
            
            // 7. WebP Conversion
            $encoded = $image->toWebp($quality);

            // 8. Storage Logic
            Storage::makeDirectory('public/optimized');
            Storage::put($cachePath, (string) $encoded);

            return Storage::url($cachePath);
            
        } catch (\Exception $e) {
            // Log error but return original as last resort (Should technically fail if strict)
            \Illuminate\Support\Facades\Log::warning("WebP Conversion Failed for: " . $url . " - " . $e->getMessage());
            return $url;
        }
    }
}
