@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-slate-900 overflow-hidden isolate shadow-inner">
        <!-- Abstract gradient background -->
        <div class="absolute inset-0 bg-gradient-to-br from-rose-800/40 via-slate-900 to-indigo-900/20 -z-10"></div>
        <!-- Light flare -->
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-rose-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 -z-10 animate-pulse"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32 relative z-10 flex flex-col items-center text-center">
            <h1 class="text-5xl md:text-7xl font-extrabold text-white tracking-tight mb-6 leading-tight drop-shadow-sm">
                Honest Reviews for <br/><span class="text-transparent bg-clip-text bg-gradient-to-r from-rose-400 to-orange-400">the American Home</span>
            </h1>
            <p class="text-lg md:text-xl text-slate-300 max-w-2xl mb-12 font-medium">We rigorously test and review top-tier home electronics, bringing you detailed specs (in inches & °F) so you buy exactly what you need.</p>
            
            @if($heroPost)
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-1 border border-white/10 text-left max-w-4xl w-full shadow-2xl hover:bg-white/15 transition duration-500 cursor-pointer group">
                    <div class="bg-slate-900/80 rounded-xl p-6 sm:p-8 flex flex-col md:flex-row gap-6 relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-r from-rose-600/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="flex-1 relative z-10">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider bg-rose-500/20 text-rose-300 mb-4 border border-rose-500/30">
                                ⭐ Featured Read
                            </span>
                            <h2 class="text-3xl font-bold text-white mb-3 leading-snug group-hover:text-rose-100 transition-colors">{{ $heroPost->title }}</h2>
                            <p class="text-slate-400 line-clamp-2 mb-2 text-sm">{{ strip_tags($heroPost->content) }}</p>
                            
                            <a href="#" class="inline-flex items-center text-sm font-bold text-rose-400 hover:text-rose-300 mt-4 outline-none">
                                Read Full Review 
                                <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- Best Picks (Products) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="flex items-end justify-between mb-10 border-b border-slate-200 pb-4">
            <div>
                <h3 class="text-3xl font-extrabold text-slate-900 flex items-center gap-3">
                    <svg class="w-8 h-8 text-yellow-500 drop-shadow-sm" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                    Top Recommended Gear
                </h3>
                <p class="text-slate-500 mt-2 font-medium">Our current top picks that deliver the best value and performance.</p>
            </div>
            <a href="#" class="hidden md:flex items-center text-sm font-bold text-rose-600 hover:text-rose-700 transition">
                View All Categories <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($featuredProducts as $product)
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group flex flex-col h-full">
                    <div class="h-56 bg-gradient-to-b from-slate-50 to-slate-100 flex items-center justify-center p-6 relative border-b border-slate-100">
                        <!-- Mock Image Placeholder -->
                        <div class="text-slate-300 text-6xl group-hover:scale-110 transition-transform duration-500 drop-shadow-md">📦</div>
                        @if($product->is_fba)
                            <span class="absolute top-3 right-3 bg-indigo-600 text-white text-[10px] font-bold px-2.5 py-1 rounded shadow-sm uppercase tracking-wider backdrop-blur-sm">ClicBits Exclusive</span>
                        @endif
                    </div>
                    <div class="p-6 flex-1 flex flex-col relative">
                        <!-- Decorative top gradient line -->
                        <div class="absolute top-0 left-0 w-full h-[2px] bg-gradient-to-r from-transparent via-rose-500 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        
                        <span class="text-[11px] font-bold text-rose-600 mb-1.5 uppercase tracking-wider">
                            {{ $product->categories->first()?->name ?? 'Gear' }}
                        </span>
                        <h4 class="font-bold text-slate-900 text-[1.1rem] leading-tight mb-2 group-hover:text-rose-600 transition-colors">{{ $product->name }}</h4>
                        <p class="text-sm text-slate-500 mb-6 line-clamp-2 leading-relaxed">{{ $product->description }}</p>
                        
                        <div class="mt-auto pt-4 border-t border-slate-50 border-dashed">
                            @if($link = $product->affiliateLinks->first())
                                <a href="{{ $link->url }}" target="_blank" rel="nofollow noopener" class="flex justify-center items-center w-full bg-amber-500 hover:bg-amber-600 active:bg-amber-700 text-white font-bold py-3 px-4 rounded-xl transition duration-200 shadow-sm">
                                    Check Latest Price on Amazon
                                </a>
                                <a href="{{ route('product.show', $product->slug) }}" class="block w-full text-center mt-2 text-slate-500 hover:text-rose-600 text-sm font-bold transition">
                                    Read Full Review
                                </a>
                            @else
                                <a href="{{ route('product.show', $product->slug) }}" class="block w-full text-center bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-3 px-4 rounded-xl transition">
                                    View Details
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Categories Grid -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 mb-12">
        <div class="bg-slate-900 rounded-[2.5rem] p-8 md:p-14 relative overflow-hidden shadow-2xl isolate">
            <!-- Decorative background elements -->
            <div class="absolute inset-0 bg-rose-500/5 mix-blend-multiply rounded-[2.5rem] pointer-events-none -z-10"></div>
            <div class="absolute -bottom-48 -left-48 w-96 h-96 bg-indigo-500 rounded-full mix-blend-plus-lighter filter blur-3xl opacity-20 pointer-events-none -z-10"></div>
            
            <div class="text-left mb-12 md:flex md:items-end md:justify-between border-b border-slate-800 pb-8">
                <div>
                    <h3 class="text-3xl md:text-4xl font-extrabold text-white mb-3">Browse by Category</h3>
                    <p class="text-slate-400 max-w-2xl text-lg font-medium">Find exactly what you need organized by room and utility.</p>
                </div>
            </div>
            
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                @foreach($categories as $category)
                    <a href="#" class="bg-slate-800/50 backdrop-blur-sm border border-slate-700/50 hover:bg-slate-800 hover:border-slate-600 rounded-2xl p-6 transition-all duration-300 group">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-slate-700/50 rounded-xl flex items-center justify-center text-rose-400 group-hover:bg-rose-500 group-hover:text-white transition-colors duration-300 shadow-inner">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            </div>
                            <span class="text-xs font-bold text-slate-500 bg-slate-900/50 px-2 py-1 rounded-md">{{ $category->posts_count }}</span>
                        </div>
                        <h4 class="font-bold text-slate-200 text-lg group-hover:text-white transition-colors">{{ $category->name }}</h4>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
