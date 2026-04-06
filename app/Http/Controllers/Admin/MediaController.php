<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class MediaController extends Controller
{
    public function index()
    {
        $media = Media::latest()->paginate(24);
        return view('admin.media.index', compact('media'));
    }

    public function apiIndex()
    {
        return response()->json(Media::latest()->get());
    }

    public function store(Request $request)
    {
        // 1. Simple Validation
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120'
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            
            // 2. Generate SEO-Friendly Slug
            $slug = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
            $filename = $slug . '.webp';
            $path = 'media/' . $filename;

            // 3. Prevent Overwrites
            $counter = 1;
            while (Storage::disk('public')->exists($path)) {
                $filename = $slug . '-' . $counter . '.webp';
                $path = 'media/' . $filename;
                $counter++;
            }

            // 4. WebP Processing & Compression (Performance Optimized)
            $manager = new ImageManager(new Driver());
            $image = $manager->read($file);
            $image->scaleDown(width: 1440);
            $encoded = $image->toWebp(quality: 80);

            // 5. Store to Disk
            Storage::disk('public')->put($path, (string) $encoded);

            // 6. Save Record
            $media = Media::create([
                'filename' => $filename,
                'path' => $path,
                'size_bytes' => strlen((string)$encoded),
                'mime_type' => 'image/webp',
                'alt_text' => ucwords(str_replace('-', ' ', $slug))
            ]);

            // 7. Success Response
            return response()->json([
                'success' => true,
                'media' => $media,
                'path' => Storage::url($path)
            ]);
        }

        return response()->json(['success' => false, 'message' => 'No file uploaded'], 400);
    }

    public function update(Request $request, Media $medium)
    {
        $request->validate([
            'filename' => 'required|string|max:255',
            'alt_text' => 'nullable|string|max:255',
        ]);

        $requestedSlug = Str::slug(pathinfo($request->filename, PATHINFO_FILENAME));
        $newFilename = $requestedSlug . '.webp';
        $newPath = 'media/' . $newFilename;

        if ($medium->path !== $newPath) {
            $counter = 1;
            while (Storage::disk('public')->exists($newPath)) {
                $newFilename = $requestedSlug . '-' . $counter . '.webp';
                $newPath = 'media/' . $newFilename;
                $counter++;
            }
            if (Storage::disk('public')->exists($medium->path)) {
                Storage::disk('public')->move($medium->path, $newPath);
            }
            $medium->path = $newPath;
            $medium->filename = $newFilename;
        }

        $medium->alt_text = $request->alt_text;
        $medium->save();

        return response()->json(['success' => true, 'media' => $medium]);
    }

    public function destroy(Media $medium)
    {
        \Illuminate\Support\Facades\Gate::authorize('delete-content');
        if (Storage::disk('public')->exists($medium->path)) {
            Storage::disk('public')->delete($medium->path);
        }
        $medium->delete();

        return response()->json(['success' => true]);
    }
}
