<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the blog posts.
     */
    public function index(Request $request)
    {
        $query = Post::where('status', 'published')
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

        // Category filter
        if ($request->has('category')) {
            $categorySlug = $request->get('category');
            $query->whereHas('categories', function($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        $posts = $query->paginate(6)->withQueryString();

        // Sidebar Data
        $categories = Category::withCount('posts')
            ->orderByDesc('posts_count')
            ->get();

        $popularPosts = Post::where('status', 'published')
            ->latest('published_at')
            ->take(5)
            ->get();

        return view('posts.index', compact('posts', 'categories', 'popularPosts'));
    }

    /**
     * Display the specified blog post.
     */
    public function show($slug)
    {
        $post = Post::where('slug', $slug)
            ->where('status', 'published')
            ->with(['author', 'categories', 'products'])
            ->firstOrFail();

        // Sidebar Data (redundant but needed for the view)
        $categories = Category::withCount('posts')
            ->orderByDesc('posts_count')
            ->get();

        $popularPosts = Post::where('status', 'published')
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(5)
            ->get();

        return view('posts.show', compact('post', 'categories', 'popularPosts'));
    }
}
