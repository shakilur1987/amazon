<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Display a listing of the review posts.
     */
    public function index(Request $request)
    {
        $query = Post::where('status', 'published')
            ->whereHas('categories', function($q) {
                $q->where('slug', 'reviews');
            })
            ->with(['author', 'categories'])
            ->latest('published_at');

        // Search functionality
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $reviews = $query->paginate(9)->withQueryString();

        return view('reviews.index', compact('reviews'));
    }

    /**
     * Display the specified review post.
     */
    public function show($slug)
    {
        $review = Post::where('slug', $slug)
            ->where('status', 'published')
            ->whereHas('categories', function($q) {
                $q->where('slug', 'reviews');
            })
            ->with(['author', 'categories', 'products'])
            ->firstOrFail();

        return view('reviews.show', compact('review'));
    }
}
