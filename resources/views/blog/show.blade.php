@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="bg-slate-50 dark:bg-navy min-h-screen pb-24">
    
    <!-- Hero Article Header -->
    <div class="relative h-[60vh] min-h-[500px] flex items-end overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="{{ $post->featured_image ?? 'https://source.unsplash.com/random/1600x900?tech' }}" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/40 to-transparent"></div>
        </div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 pb-16 space-y-6">
            <div class="flex items-center gap-3">
                @foreach($post->categories as $category)
                    <span class="bg-action text-white text-[10px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest shadow-lg">
                        {{ $category->name }}
                    </span>
                @endforeach
            </div>
            <h1 class="text-4xl md:text-7xl font-black text-white leading-tight font-display tracking-tight">
                {{ $post->title }}
            </h1>
            <div class="flex items-center gap-6 text-[10px] uppercase font-black text-slate-300 tracking-[0.2em]">
                <div class="flex items-center gap-2">
                    <img src="https://i.pravatar.cc/100" class="w-8 h-8 rounded-full border-2 border-white/20">
                    <span>By {{ $post->author->name ?? 'Expert Team' }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-calendar-star text-action"></i>
                    <span>Updated: {{ $post->published_at?->format('F d, Y') ?? $post->created_at->format('F d, Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white dark:bg-white/5 rounded-[3rem] p-8 md:p-16 border border-slate-200 dark:border-white/5 shadow-xl prose prose-slate dark:prose-invert max-w-none prose-headings:font-black prose-headings:tracking-tight prose-a:text-action prose-img:rounded-[2.5rem]">
                {!! $post->content !!}
            </div>
        </div>
    </div>
</div>
@endsection
