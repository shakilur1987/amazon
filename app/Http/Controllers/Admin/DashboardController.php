<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Product;
use App\Models\AffiliateLink;

class DashboardController extends Controller
{
    public function index()
    {
        // Use American terminology and formats for timezone in views, but here we gather backend summary
        $totalPosts = Post::count();
        $totalProducts = Product::count();
        $totalClicks = 0; // Placeholder until Analytics table expands
        
        $latestDrafts = Post::where('status', 'draft')
                            ->latest()
                            ->take(5)
                            ->get();

        return view('admin.dashboard', compact('totalPosts', 'totalProducts', 'totalClicks', 'latestDrafts'));
    }
}
