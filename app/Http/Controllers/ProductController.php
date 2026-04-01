<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display the specified product.
     */
    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('status', 'published')
            ->with(['categories', 'gallery', 'affiliateLinks'])
            ->firstOrFail();

        // Fetch 2 related products from the same category, excluding the current one
        $relatedProducts = Product::where('status', 'published')
            ->where('id', '!=', $product->id)
            ->whereHas('categories', function($query) use ($product) {
                // Get all category IDs of the current product
                $query->whereIn('categories.id', $product->categories->pluck('id'));
            })
            ->take(3) // Loading 3 as requested for related section
            ->get();

        return view('product.show', compact('product', 'relatedProducts'));
    }
}
