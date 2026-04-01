@extends('layouts.app')

@section('title', $review->title)

@section('content')
<div class="bg-slate-50 dark:bg-navy min-h-screen pb-24">
    
    <!-- Hero Article Header -->
    <div class="relative h-[65vh] min-h-[500px] flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="{{ $review->featured_image ?? 'https://source.unsplash.com/random/1600x900?tech' }}" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-slate-900/90 via-slate-900/70 to-transparent"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full pt-20">
            <div class="max-w-4xl space-y-8">
                <div class="flex items-center gap-3">
                    @foreach($review->categories as $category)
                        <span class="bg-action/20 backdrop-blur-md text-white text-[10px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest border border-white/10">
                            {{ $category->name }}
                        </span>
                    @endforeach
                </div>
                <h1 class="text-4xl md:text-7xl lg:text-8xl font-black text-white leading-[1.1] font-display tracking-tight">
                    {{ $review->title }}
                </h1>
                
                <!-- Quick Verdict Summary Box -->
                <div class="inline-flex flex-col md:flex-row items-center gap-6 bg-white/5 backdrop-blur-xl p-6 rounded-[2.5rem] border border-white/10 shadow-2xl max-w-2xl">
                    <div class="flex flex-col items-center gap-1 shrink-0 px-6 py-4 bg-slate-900/40 rounded-3xl border border-white/5">
                        <span class="text-4xl font-black text-white leading-none">9.5</span>
                        <span class="text-[9px] font-black uppercase tracking-[0.2em] text-action">Expert Score</span>
                    </div>
                    <div class="space-y-1">
                        <p class="text-slate-200 text-sm font-bold italic leading-relaxed">
                            "After rigorous testing, we've determined this is the gold standard for its category."
                        </p>
                        <div class="text-[10px] uppercase font-black text-slate-400 tracking-widest">
                            Published by {{ $review->author->name ?? 'Expert Team' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
        <div class="flex flex-col lg:flex-row gap-16">
            
            <!-- Main Content: Article -->
            <div class="flex-1 space-y-16">
                
                <!-- Comparison Table -->
                @if($review->products->count() >= 2)
                <section class="bg-white dark:bg-white/5 rounded-[3rem] border border-slate-200 dark:border-white/5 p-8 shadow-xl overflow-hidden">
                    <div class="mb-10 pb-6 border-b border-slate-200 dark:border-white/5">
                        <span class="text-action font-black text-xs uppercase tracking-[0.4em] italic mb-2 block">Quick Comparison</span>
                        <h2 class="text-3xl font-black text-slate-900 dark:text-white font-display tracking-tighter">At a <span class="text-action">Glance</span></h2>
                    </div>
                    <div class="overflow-x-auto pb-4">
                        <table class="w-full text-left border-separate border-spacing-0">
                            <thead>
                                <tr class="text-xs font-black uppercase tracking-widest text-slate-500 bg-slate-50 dark:bg-white/5">
                                    <th class="p-6 rounded-tl-2xl">Model</th>
                                    <th class="p-6 text-center">Score</th>
                                    <th class="p-6 text-center">Rating</th>
                                    <th class="p-6 rounded-tr-2xl text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-white/5">
                                @foreach($review->products->take(4) as $prod)
                                <tr class="group hover:bg-slate-50/50 dark:hover:bg-white/5 transition duration-300">
                                    <td class="p-6">
                                        <div class="flex items-center gap-4">
                                            <div class="w-16 h-16 shrink-0 rounded-xl overflow-hidden shadow-md">
                                                <img src="{{ $prod->featured_image_url }}" class="w-full h-full object-cover">
                                            </div>
                                            <span class="font-black text-slate-900 dark:text-white text-sm line-clamp-1 max-w-[200px]">{{ $prod->name }}</span>
                                        </div>
                                    </td>
                                    <td class="p-6 text-center">
                                        <div class="inline-flex items-center justify-center w-12 h-12 bg-action/10 text-action rounded-2xl font-black text-sm italic">
                                            {{ number_format($prod->rating, 1) }}
                                        </div>
                                    </td>
                                    <td class="p-6 text-center">
                                        <div class="flex items-center justify-center gap-1 text-amber-500 text-[10px]">
                                            @for($i=1; $i<=5; $i++)
                                                <i class="fa-solid fa-star"></i>
                                            @endfor
                                        </div>
                                    </td>
                                    <td class="p-6 text-center">
                                        <a href="{{ $prod->amazon_link }}" target="_blank" rel="nofollow sponsored" class="inline-flex items-center justify-center w-10 h-10 bg-orange-500 hover:bg-orange-600 text-white rounded-xl shadow-lg transition">
                                            <i class="fa-solid fa-cart-shopping text-xs"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
                @endif

                <!-- Review Content -->
                <div class="bg-white dark:bg-white/5 rounded-[3rem] p-8 md:p-14 border border-slate-200 dark:border-white/5 shadow-xl prose prose-slate dark:prose-invert max-w-none prose-headings:font-black prose-headings:tracking-tight prose-a:text-action prose-img:rounded-[2.5rem]">
                    {!! $review->content !!}
                </div>

                <!-- Product Showcase -->
                @if($review->products->isNotEmpty())
                <div class="space-y-16">
                    @foreach($review->products as $product)
                    <div id="product-{{ $product->slug }}" class="group relative bg-white dark:bg-navy rounded-[3.5rem] border border-slate-200 dark:border-white/5 overflow-hidden shadow-xl hover:shadow-2xl transition duration-500">
                        <div class="absolute top-8 left-8 z-20">
                            @php
                                $badgeColor = $loop->first ? 'bg-action' : ($loop->index == 1 ? 'bg-orange-500' : 'bg-slate-900');
                                $badgeText = $loop->first ? '#1 Top Pick' : ($loop->index == 1 ? '#2 Best Value' : '#'.($loop->iteration).' Competitor');
                            @endphp
                            <div class="{{ $badgeColor }} text-white text-[11px] font-black px-6 py-2.5 rounded-full uppercase tracking-widest shadow-xl">
                                {{ $badgeText }}
                            </div>
                        </div>

                        <div class="flex flex-col lg:flex-row">
                            <div class="lg:w-2/5 min-h-[400px] overflow-hidden">
                                <img src="{{ $product->featured_image_url }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                            </div>
                            <div class="flex-1 p-8 lg:p-14 space-y-8 flex flex-col justify-between">
                                <div class="space-y-10">
                                    <div class="space-y-4">
                                        <h3 class="text-3xl lg:text-4xl font-black text-slate-900 dark:text-white leading-tight font-display tracking-tight">
                                            {{ $product->name }}
                                        </h3>
                                        <div class="flex items-center gap-6">
                                            <div class="flex items-center gap-1 text-amber-500 text-lg">
                                                @for($i=1; $i<=5; $i++)
                                                    <i class="fa-solid fa-star{{ $i <= (ceil($product->rating / 2)) ? '' : '-half-stroke' }}"></i>
                                                @endfor
                                            </div>
                                            <span class="text-xs font-black text-slate-500 uppercase tracking-widest italic font-display">Lab Score: {{ number_format($product->rating, 1) }}</span>
                                        </div>
                                    </div>

                                    <p class="text-2xl font-bold text-slate-700 dark:text-slate-300 italic leading-relaxed">
                                        "{{ $product->verdict ?? $product->short_description }}"
                                    </p>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-8 border-t border-slate-100 dark:border-white/5">
                                        <div class="space-y-4">
                                            <span class="text-[10px] font-black uppercase text-emerald-500 tracking-[0.2em] italic">The Upside</span>
                                            <ul class="space-y-3">
                                                @foreach((is_array($product->pros) ? $product->pros : json_decode($product->pros ?? '[]')) as $pro)
                                                <li class="flex items-start gap-2 text-sm font-bold text-slate-700 dark:text-slate-200">
                                                    <i class="fa-solid fa-check text-emerald-500 mt-1"></i> {{ $pro }}
                                                </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                        <div class="space-y-4">
                                            <span class="text-[10px] font-black uppercase text-rose-500 tracking-[0.2em] italic">The Downside</span>
                                            <ul class="space-y-3">
                                                @foreach((is_array($product->cons) ? $product->cons : json_decode($product->cons ?? '[]')) as $con)
                                                <li class="flex items-start gap-2 text-sm font-bold text-slate-700 dark:text-slate-400">
                                                    <i class="fa-solid fa-xmark text-rose-500 mt-1"></i> {{ $con }}
                                                </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col sm:flex-row gap-6">
                                    <a href="{{ $product->amazon_link }}" target="_blank" rel="nofollow sponsored" class="flex-1 flex items-center justify-center gap-3 bg-orange-500 hover:bg-orange-600 text-white font-black py-5 rounded-2xl shadow-xl transition-all uppercase tracking-widest text-xs">
                                        Buy on Amazon <i class="fa-brands fa-amazon text-lg"></i>
                                    </a>
                                    <a href="{{ route('product.show', $product->slug) }}" class="flex items-center justify-center gap-3 bg-slate-900 dark:bg-white/10 text-white font-black py-5 px-10 rounded-2xl hover:bg-action transition-all uppercase tracking-widest text-xs">
                                        Lab Analysis
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif

                <!-- FAQ Section -->
                <section class="bg-white dark:bg-white/5 rounded-[3rem] border border-slate-200 dark:border-white/5 p-8 md:p-14 shadow-xl" x-data="{ active: null }">
                    <h2 class="text-4xl font-black text-slate-900 dark:text-white font-display tracking-tighter mb-12 italic border-b border-slate-200 dark:border-white/5 pb-8">Common <span class="text-action">Concerns</span></h2>
                    
                    <div class="space-y-4">
                        @foreach([['q' => 'Is this product actually worth it?', 'a' => 'Our testing shows that while expensive, the longevity results speak for themselves.'], ['q' => 'How does this compare to modern alternatives?', 'a' => 'Compared to the competition, this model consistently ranks top for reliability.']] as $i => $faq)
                        <div class="rounded-2xl overflow-hidden border border-slate-100 dark:border-white/10">
                            <button @click="active = (active === {{ $i }} ? null : {{ $i }})" class="w-full flex items-center justify-between p-6 bg-slate-50 dark:bg-white/5 text-left transition hover:bg-slate-100 dark:hover:bg-white/10">
                                <span class="font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ $faq['q'] }}</span>
                                <i class="fa-solid transition-transform duration-300" :class="active === {{ $i }} ? 'fa-minus text-action' : 'fa-plus text-slate-400'"></i>
                            </button>
                            <div x-show="active === {{ $i }}" x-collapse x-cloak>
                                <div class="p-6 text-slate-500 dark:text-slate-400 font-medium leading-relaxed italic">
                                    {{ $faq['a'] }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>
            </div>

            <!-- Sidebar -->
            <aside class="w-full lg:w-96 space-y-12 shrink-0">
                @include('posts.sidebar-widgets')
            </aside>
        </div>
    </div>
</div>
@endsection
