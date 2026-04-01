@extends('layouts.app')

@section('title', 'Find the Best Products for Your Needs')

@section('content')
<div class="bg-white dark:bg-navy min-h-screen">
    
    <!-- Hero Section -->
    <section class="relative min-h-[85vh] flex items-center justify-center overflow-hidden">
        <!-- Hero Background Image with Overlay -->
        <div class="absolute inset-0 z-0">
            <img src="/images/hero_bg_home.png" alt="Modern Home" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-slate-900/90 via-slate-900/60 to-transparent dark:from-navy dark:via-navy/80"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full pt-20 pb-32">
            <div class="max-w-3xl space-y-8">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-action/20 backdrop-blur-md rounded-full border border-action/30">
                    <span class="flex h-2 w-2 rounded-full bg-action animate-pulse"></span>
                    <span class="text-[10px] font-black uppercase tracking-[0.2em] text-white">Expertly Curated for 2026</span>
                </div>
                
                <h1 class="text-5xl md:text-7xl lg:text-8xl font-black text-white leading-tight font-display tracking-tighter">
                    Find the <span class="text-action">Best Products</span> for Your Needs
                </h1>
                
                <p class="text-xl md:text-2xl text-slate-200 font-medium max-w-2xl leading-relaxed">
                    Stop guessing. We test, compare, and review the latest gear so you don't have to. Real experts. Honest opinions.
                </p>

                <!-- Modern Search Bar -->
                <div class="relative max-w-2xl group">
                    <div class="absolute -inset-1 bg-gradient-to-r from-action to-purple-600 rounded-3xl blur opacity-25 group-hover:opacity-50 transition duration-1000 group-hover:duration-200"></div>
                    <div class="relative flex items-center bg-white dark:bg-slate-900 rounded-3xl p-2 shadow-2xl">
                        <div class="pl-6 pr-4">
                            <i class="fa-solid fa-magnifying-glass text-slate-400"></i>
                        </div>
                        <input type="text" placeholder="Search for products, categories or brands..." 
                               class="flex-1 bg-transparent border-none focus:ring-0 text-slate-800 dark:text-white font-medium py-4 text-lg">
                        <button class="bg-action hover:bg-action/90 text-white font-black px-8 py-4 rounded-2xl transition duration-300 shadow-lg shadow-action/30 uppercase tracking-widest text-xs hidden sm:block">
                            Search Now
                        </button>
                    </div>
                </div>

                <div class="flex flex-wrap gap-8 items-center pt-4">
                    <button class="group flex items-center gap-3 text-white font-bold hover:text-action transition duration-300">
                        <span class="flex items-center justify-center w-12 h-12 rounded-full border-2 border-white/30 group-hover:border-action transition">
                            <i class="fa-solid fa-play"></i>
                        </span>
                        How we test gear
                    </button>
                    <div class="flex -space-x-3">
                        @foreach(range(1,4) as $i)
                            <img src="https://i.pravatar.cc/100?u={{ $i }}" class="w-10 h-10 rounded-full border-2 border-slate-900 shadow-xl">
                        @endforeach
                        <div class="w-10 h-10 rounded-full bg-action text-white text-[10px] font-black flex items-center justify-center border-2 border-slate-900 shadow-xl">
                            10k+
                        </div>
                    </div>
                    <span class="text-slate-300 text-sm font-medium">Trusted by over 10,000 monthly readers</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Grid Section -->
    <section class="py-24 bg-slate-50 dark:bg-navy/50 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16 space-y-4">
                <span class="text-action font-black text-xs uppercase tracking-[0.4em] italic">Explore by Category</span>
                <h2 class="text-4xl md:text-6xl font-black text-slate-900 dark:text-white font-display tracking-tight">Smart Solutions for <span class="text-action">Every Room</span></h2>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
                @php
                    $fixedCats = [
                        ['name' => 'Electronics', 'icon' => 'fa-laptop-code', 'color' => 'blue'],
                        ['name' => 'Kitchen', 'icon' => 'fa-utensils', 'color' => 'orange'],
                        ['name' => 'Fitness', 'icon' => 'fa-dumbbell', 'color' => 'green'],
                        ['name' => 'Home Office', 'icon' => 'fa-desk', 'color' => 'purple'],
                        ['name' => 'Outdoors', 'icon' => 'fa-mountain-sun', 'color' => 'emerald'],
                        ['name' => 'Smart Home', 'icon' => 'fa-house-signal', 'color' => 'cyan']
                    ];
                @endphp

                @foreach($fixedCats as $cat)
                <a href="#" class="group flex flex-col items-center p-8 bg-white dark:bg-white/5 rounded-[2.5rem] border border-slate-200 dark:border-white/5 shadow-sm hover:shadow-xl hover:border-action/30 transition-all duration-500 hover:-translate-y-2">
                    <div class="w-16 h-16 rounded-2xl bg-{{ $cat['color'] }}-500/10 flex items-center justify-center mb-4 group-hover:scale-110 transition duration-300">
                        <i class="fa-solid {{ $cat['icon'] }} text-2xl text-{{ $cat['color'] }}-500"></i>
                    </div>
                    <span class="text-sm font-black text-slate-800 dark:text-white uppercase tracking-widest text-center">{{ $cat['name'] }}</span>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Trending Products Section -->
    <section class="py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-6">
            <div class="space-y-4">
                <span class="text-action font-black text-xs uppercase tracking-[0.4em] italic">Hot Right Now</span>
                <h2 class="text-4xl md:text-6xl font-black text-slate-900 dark:text-white font-display tracking-tight">Trending <span class="text-action">Affiliate</span> Mini-Reviews</h2>
            </div>
            <a href="#" class="inline-flex items-center gap-3 bg-slate-900 dark:bg-white/10 text-white font-black px-8 py-4 rounded-2xl hover:bg-action transition duration-300 uppercase tracking-widest text-xs">
                View All Products
                <i class="fa-solid fa-arrow-right-long"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($latestProducts as $prod)
            <a href="{{ route('product.show', $prod->slug) }}" class="group relative flex flex-col bg-white dark:bg-navy rounded-[3rem] border border-slate-100 dark:border-white/5 shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden">
                <!-- Image Container -->
                <div class="relative h-64 overflow-hidden p-4">
                    <img src="{{ $prod->featured_image_url }}" alt="{{ $prod->name }}" 
                         class="w-full h-full object-cover rounded-[2.5rem] group-hover:scale-110 transition duration-700">
                    <div class="absolute top-8 left-8">
                        <div class="bg-action/90 backdrop-blur-md text-white text-[10px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest shadow-lg">
                            Rating: {{ number_format($prod->rating, 1) }}
                        </div>
                    </div>
                </div>

                <div class="px-8 pb-8 flex-grow flex flex-col space-y-4">
                    <h3 class="text-xl font-black text-slate-900 dark:text-white line-clamp-2 leading-tight">
                        {{ $prod->name }}
                    </h3>
                    
                    <div class="flex items-center gap-1 text-amber-500">
                        @for($i=1; $i<=5; $i++)
                            <i class="fa-solid fa-star text-xs"></i>
                        @endfor
                    </div>

                    <p class="text-slate-500 dark:text-slate-400 text-sm line-clamp-2 font-medium leading-relaxed italic">
                        {{ $prod->short_description }}
                    </p>

                    <div class="pt-4 mt-auto">
                        <object>
                            <a href="{{ $prod->amazon_link }}" target="_blank" rel="nofollow sponsored" 
                               class="w-full flex items-center justify-center gap-3 bg-orange-500 hover:bg-orange-600 text-white font-black py-4 rounded-2xl shadow-lg shadow-orange-500/20 transition duration-300 uppercase tracking-widest text-[10px]">
                                Buy on Amazon
                                <i class="fa-brands fa-amazon text-lg"></i>
                            </a>
                        </object>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </section>

    <!-- Latest Blogs Section -->
    <section class="py-24 bg-slate-900 dark:bg-black/40 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 space-y-4">
                <span class="text-action font-black text-xs uppercase tracking-[0.4em] italic">Knowledge Base</span>
                <h2 class="text-4xl md:text-6xl font-black font-display tracking-tight">Latest <span class="text-action">Guides</span> & Insights</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                @foreach($latestPosts as $post)
                <a href="#" class="group relative flex flex-col bg-white/5 rounded-[3rem] border border-white/10 overflow-hidden hover:bg-white/10 transition duration-500">
                    <div class="h-64 relative overflow-hidden">
                        <img src="{{ $post->featured_image ?? 'https://source.unsplash.com/random/800x600?tech' }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 to-transparent opacity-60"></div>
                        <div class="absolute bottom-6 left-8">
                            <span class="text-xs font-black uppercase text-action tracking-widest">{{ $post->categories->first()->name ?? 'Uncategorized' }}</span>
                        </div>
                    </div>
                    <div class="p-8 space-y-4">
                        <div class="flex items-center gap-4 text-[10px] uppercase font-bold text-slate-400 tracking-widest">
                            <span>{{ $post->published_at?->format('M d, Y') ?? 'April 2026' }}</span>
                            <span class="w-1 h-1 bg-white/20 rounded-full"></span>
                            <span>{{ $post->author->name ?? 'Admin' }}</span>
                        </div>
                        <h3 class="text-2xl font-black leading-tight group-hover:text-action transition">
                            {{ $post->title }}
                        </h3>
                        <p class="text-slate-400 text-sm line-clamp-3 leading-relaxed">
                            {{ Str::limit(strip_tags($post->description ?? $post->content), 120) }}
                        </p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Why Trust Us Section -->
    <section class="py-24 bg-white dark:bg-navy">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
                <div class="relative">
                    <div class="absolute -top-10 -left-10 w-40 h-40 bg-action/20 rounded-full blur-3xl"></div>
                    <div class="relative bg-slate-50 dark:bg-white/5 rounded-[4rem] p-12 border border-slate-200 dark:border-white/5">
                        <div class="space-y-12">
                            <div class="flex gap-6">
                                <div class="w-16 h-16 rounded-2xl bg-action text-white flex items-center justify-center shrink-0 shadow-lg shadow-action/30">
                                    <i class="fa-solid fa-microscope text-2xl"></i>
                                </div>
                                <div class="space-y-2">
                                    <h4 class="text-xl font-black text-slate-900 dark:text-white uppercase tracking-tight">Expert Reviews</h4>
                                    <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed">Our team spent over 500 hours testing these products in real-world scenarios to ensure they perform as promised.</p>
                                </div>
                            </div>
                            <div class="flex gap-6">
                                <div class="w-16 h-16 rounded-2xl bg-orange-500 text-white flex items-center justify-center shrink-0 shadow-lg shadow-orange-500/30">
                                    <i class="fa-solid fa-scale-balanced text-2xl"></i>
                                </div>
                                <div class="space-y-2">
                                    <h4 class="text-xl font-black text-slate-900 dark:text-white uppercase tracking-tight">Honest Opinions</h4>
                                    <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed">We don't accept free products for reviews. Our findings are unbiased and focused on what's best for you.</p>
                                </div>
                            </div>
                            <div class="flex gap-6">
                                <div class="w-16 h-16 rounded-2xl bg-blue-500 text-white flex items-center justify-center shrink-0 shadow-lg shadow-blue-500/30">
                                    <i class="fa-solid fa-arrows-rotate text-2xl"></i>
                                </div>
                                <div class="space-y-2">
                                    <h4 class="text-xl font-black text-slate-900 dark:text-white uppercase tracking-tight">Updated Content</h4>
                                    <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed">The consumer tech world moves fast. We update our lists monthly to reflect price changes and new releases.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-8">
                    <span class="text-action font-black text-xs uppercase tracking-[0.4em] italic">Our Promise</span>
                    <h2 class="text-5xl md:text-7xl font-black text-slate-900 dark:text-white font-display tracking-tight leading-tight">We do the <span class="text-action">homework</span>. You get the results.</h2>
                    <p class="text-xl text-slate-500 dark:text-slate-400 leading-relaxed font-medium">
                        At {{ $settings['site_name'] ?? 'ClicBits' }}, we believe that buying for your home should be exciting, not exhausting. Our goal is to filter out the noise and present only the gear that truly adds value to your life.
                    </p>
                    <div class="pt-4">
                        <a href="#" class="inline-flex items-center gap-4 text-action font-black uppercase tracking-widest text-sm hover:translate-x-2 transition duration-300">
                            Learn more about our mission
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA Section -->
    <section class="py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative rounded-[4rem] overflow-hidden bg-action px-8 py-24 text-center">
            <div class="absolute inset-0 bg-gradient-to-br from-action via-purple-600 to-indigo-700"></div>
            <div class="relative z-10 max-w-3xl mx-auto space-y-10">
                <h2 class="text-4xl md:text-6xl font-black text-white font-display tracking-tight leading-tight">Ready to find your next favorite thing?</h2>
                <p class="text-xl text-white/80 font-medium leading-relaxed">
                    Join over 50,000 smart homeowners who trust our recommendations. Start exploring our latest reviews today.
                </p>
                <div class="flex flex-col sm:flex-row gap-6 justify-center">
                    <a href="#" class="bg-white text-action font-black px-10 py-6 rounded-2xl shadow-2xl hover:scale-105 transition duration-300 uppercase tracking-widest text-xs">
                        Start Exploring Now
                    </a>
                    <a href="#" class="bg-slate-900/20 backdrop-blur-md border border-white/30 text-white font-black px-10 py-6 rounded-2xl hover:bg-white/10 transition duration-300 uppercase tracking-widest text-xs">
                        Sign up for Newsletter
                    </a>
                </div>
            </div>
            <!-- Decorative Elements -->
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-black/10 rounded-full blur-3xl"></div>
        </div>
    </section>

</div>

<style>
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    .animate-float { animation: float 3s ease-in-out infinite; }
</style>
@endsection