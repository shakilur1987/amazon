<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\ImageOptimizer;
use Illuminate\Http\JsonResponse;

class ProductApiController extends Controller
{
    /**
     * Get all products for the affiliate catalog.
     */
    public function index(): JsonResponse
    {
        $products = Product::where('status', 'published')
            ->orderBy('is_featured', 'desc')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($product) {
                // Strictly Enforce WebP Across All Sources
                $imageUrl = ImageOptimizer::toWebp($product->featured_image_url);

                return [
                    'id' => $product->id,
                    'title' => $product->name,
                    'price' => $product->price ?? 0,
                    'image' => $imageUrl,
                    'rating' => (float) $product->rating,
                    'slug' => $product->slug,
                    'is_featured' => (bool) $product->is_featured,
                    'pros' => $product->pros,
                    'cons' => $product->cons,
                    'categories' => $product->categories->pluck('name'),
                    'amazon_url' => $product->amazon_link, // Uses model getter
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $products,
            'count' => $products->count()
        ])->setPublic()->setMaxAge(3600); // 1 hour browser/CDN cache
    }
}
