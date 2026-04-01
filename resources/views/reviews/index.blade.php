@extends('layouts.app')

@section('title', 'Product Reviews & Expert Analysis')

@section('content')
<div class="bg-slate-50 dark:bg-navy min-h-screen pb-24 text-slate-300">
    
    <!-- Hero Review Header -->
    <div class="bg-slate-900 py-24 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-action/20 to-purple-600/20 opacity-50"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-4">
            <span class="text-action font-black text-xs uppercase tracking-[0.4em] italic">The Lab Reports</span>
            <h1 class="text-4xl md:text-7xl font-black text-white font-display tracking-tight">
                Authentic <span class="text-action">Reviews</span>
            </h1>
            <p class="text-xl text-slate-300 max-w-2xl mx-auto font-medium">
                We put products through 40+ hours of rigorous laboratory testing so you can buy with total confidence.
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
        @if($reviews->isEmpty())
            <div class="bg-white dark:bg-white/5 rounded-[3rem] p-20 text-center border border-dashed border-slate-300 dark:border-white/10 shadow-xl">
                <i class="fa-solid fa-microscope text-5xl text-slate-500 mb-6"></i>
                <h3 class="text-2xl font-black text-slate-900 dark:text-white uppercase tracking-tight">No reviews found</h3>
                <p class="text-slate-500 mt-2 font-medium">Our lab team is currently preparing new reports. Check back soon!</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @foreach($reviews as $review)
                    <a href="{{ route('reviews.show', $review->slug) }}" class="group bg-white dark:bg-white/5 rounded-[3rem] border border-slate-200 dark:border-white/10 overflow-hidden hover:shadow-2xl hover:border-action/30 transition-all duration-500">
                        <div class="p-6 space-y-6">
                            <div class="relative h-64 overflow-hidden rounded-[2.5rem]">
                                <img src="{{ $review->featured_image ?? 'https://source.unsplash.com/random/800x600?tech,' . $loop->index }}" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent"></div>
                                <div class="absolute bottom-6 left-6">
                                    <div class="bg-action text-white text-[10px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest shadow-xl">
                                        Rating: 9.8 / 10
                                    </div>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <div class="flex items-center gap-2 text-[10px] font-black text-slate-500 uppercase tracking-widest italic">
                                    <i class="fa-solid fa-flask-vial text-action"></i>
                                    Expert Analysis
                                </div>
                                <h2 class="text-2xl font-black text-slate-900 dark:text-white leading-tight group-hover:text-action transition line-clamp-2">
                                    {{ $review->title }}
                                </h2>
                                <p class="text-slate-500 dark:text-slate-400 text-sm line-clamp-2 font-medium leading-relaxed italic">
                                    {{ Str::limit(strip_tags($review->content), 100) }}
                                </p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="pt-16">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
