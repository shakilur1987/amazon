<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Post;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        // 1. Top categories for navigation
        $categories = Category::withCount('posts')->orderByDesc('posts_count')->take(6)->get();

        // 2. Latest Hero Review Post
        $heroPost = Post::where('status', 'published')
                        ->with('author')
                        ->latest('published_at')
                        ->first();

        // 3. Latest Reviews (Products) for the grid
        $latestProducts = Product::where('status', 'published')->orderByDesc('created_at')->take(8)->get();

        // 4. Comparison Table Products (Top 3 Rated)
        $comparisonProducts = Product::where('status', 'published')->orderByDesc('rating')->take(3)->get();

        // 5. Latest Blogs
        $latestPosts = Post::where('status', 'published')
                        ->with('author', 'categories')
                        ->latest('published_at')
                        ->take(3)
                        ->get();

        return view('home', compact('categories', 'heroPost', 'latestProducts', 'comparisonProducts', 'latestPosts'));
    }
}
