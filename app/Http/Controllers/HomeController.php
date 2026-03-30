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

        // 3. Best Picks (Products) to feature
        $featuredProducts = Product::where('status', 'published')->with('affiliateLinks')->take(4)->get();

        return view('home', compact('categories', 'heroPost', 'featuredProducts'));
    }
}
