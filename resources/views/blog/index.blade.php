@extends('layouts.app')

@section('title', 'Expert Guides & In-Depth Reviews | Blog')

@section('content')
<div class="bg-slate-50 dark:bg-navy min-h-screen pb-24">
    
    <!-- Hero Header -->
    <div class="bg-slate-900 py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-action/20 to-purple-600/20 opacity-50"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-4">
            <h1 class="text-4xl md:text-6xl font-black text-white font-display tracking-tight">
                Our <span class="text-action">Expert</span> Blog
            </h1>
            <p class="text-xl text-slate-300 max-w-2xl mx-auto font-medium">
                In-depth analysis, buying guides, and the latest trends in modern home technology.
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12">
        <div class="flex flex-col lg:flex-row gap-12">
            
            <!-- Main Content: Blog Grid -->
            <div class="flex-1 space-y-12">
                @if($posts->isEmpty())
                    <div class="bg-white dark:bg-white/5 rounded-[3rem] p-20 text-center border border-dashed border-slate-300 dark:border-white/10">
                        <div class="w-20 h-20 bg-slate-100 dark:bg-white/5 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fa-solid fa-folder-open text-3xl text-slate-400"></i>
                        </div>
                        <h3 class="text-2xl font-black text-slate-900 dark:text-white">No posts found</h3>
                        <p class="text-slate-500 mt-2">Try adjusting your search or category filters.</p>
                        <a href="{{ route('blog.index') }}" class="inline-block mt-8 text-action font-black uppercase tracking-widest text-xs hover:underline">Clear all filters</a>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        @foreach($posts as $post)
                            <a href="{{ route('blog.show', $post->slug) }}" class="group bg-white dark:bg-white/5 rounded-[3rem] border border-slate-200 dark:border-white/5 overflow-hidden hover:shadow-2xl hover:border-action/30 transition-all duration-500 flex flex-col">
                                <!-- Image Container -->
                                <div class="relative h-64 overflow-hidden">
                                    <img src="{{ $post->featured_image ?? 'https://source.unsplash.com/random/800x600?tech,' . $loop->index }}" 
                                         alt="{{ $post->title }}" 
                                         class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent opacity-0 group-hover:opacity-100 transition duration-500"></div>
                                    <div class="absolute top-6 left-6">
                                        @if($post->categories->first())
                                            <span class="bg-action text-white text-[10px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest shadow-lg">
                                                {{ $post->categories->first()->name }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Post Content -->
                                <div class="p-8 flex-grow flex flex-col space-y-4">
                                    <div class="flex items-center gap-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                        <span>{{ $post->published_at?->format('M d, Y') ?? $post->created_at->format('M d, Y') }}</span>
                                        <span class="w-1 h-1 bg-slate-300 dark:bg-white/10 rounded-full"></span>
                                        <span>5 min read</span>
                                    </div>
                                    
                                    <h2 class="text-2xl font-black text-slate-900 dark:text-white leading-tight group-hover:text-action transition line-clamp-2">
                                        {{ $post->title }}
                                    </h2>
                                    
                                    <p class="text-slate-500 dark:text-slate-400 text-sm line-clamp-3 leading-relaxed">
                                        {{ Str::limit(strip_tags($post->content), 150) }}
                                    </p>

                                    <div class="pt-6 mt-auto">
                                        <span class="inline-flex items-center gap-2 text-xs font-black uppercase tracking-widest text-slate-900 dark:text-white group-hover:text-action transition-all">
                                            Read Full Guide
                                            <i class="fa-solid fa-arrow-right-long transition-transform group-hover:translate-x-2 text-action"></i>
                                        </span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="pt-12">
                        {{ $posts->links() }}
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <aside class="w-full lg:w-96 space-y-12">
                <!-- Search Widget -->
                <div class="bg-white dark:bg-white/5 p-8 rounded-[2.5rem] border border-slate-200 dark:border-white/5 shadow-xl">
                    <h3 class="text-xl font-black text-slate-900 dark:text-white uppercase tracking-tighter mb-6 font-display">Search Blog</h3>
                    <form action="{{ route('blog.index') }}" method="GET" class="relative group">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Find articles..." 
                               class="w-full bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl py-4 pl-12 pr-4 text-sm focus:ring-2 focus:ring-action transition-all dark:text-white placeholder:text-slate-400">
                        <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-action transition"></i>
                    </form>
                </div>

                <!-- Categories -->
                <div class="bg-white dark:bg-white/5 p-8 rounded-[2.5rem] border border-slate-200 dark:border-white/5 shadow-xl">
                    <h3 class="text-xl font-black text-slate-900 dark:text-white uppercase tracking-tighter mb-6 font-display">Categories</h3>
                    <div class="space-y-4">
                        @foreach($categories as $category)
                            <a href="{{ route('blog.index', ['category' => $category->slug]) }}" class="flex items-center justify-between group p-1 text-slate-600 dark:text-slate-400">
                                <span class="text-sm font-bold uppercase tracking-widest group-hover:text-action transition">{{ $category->name }}</span>
                                <span class="text-[10px] font-black bg-slate-100 dark:bg-white/5 px-2.5 py-1 rounded-lg text-slate-400 group-hover:bg-action group-hover:text-white transition">{{ $category->posts_count }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>
@endsection
