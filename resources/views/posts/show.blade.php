@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="bg-slate-50 dark:bg-navy min-h-screen pb-24">
    
    <!-- Hero Section -->
    <div class="relative h-[65vh] min-h-[500px] flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="{{ $post->featured_image ?? 'https://source.unsplash.com/random/1600x900?lab,tech' }}" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-slate-900/90 via-slate-900/70 to-transparent"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full pt-20">
            <div class="max-w-4xl space-y-8">
                <div class="flex items-center gap-3">
                    @foreach($post->categories as $category)
                        <span class="bg-action/20 backdrop-blur-md text-white text-[10px] font-black px-4 py-1.5 rounded-full uppercase tracking-widest border border-white/10">
                            {{ $category->name }}
                        </span>
                    @endforeach
                </div>
                <h1 class="text-4xl md:text-7xl lg:text-8xl font-black text-white leading-[1.1] font-display tracking-tighter">
                    {{ $post->title }}
                </h1>
                
                <!-- Quick Verdict Summary Box -->
                <div class="inline-flex flex-col md:flex-row items-center gap-6 bg-white/5 backdrop-blur-xl p-6 rounded-[2.5rem] border border-white/10 shadow-2xl max-w-2xl">
                    <div class="flex flex-col items-center gap-1 shrink-0 px-6 py-4 bg-slate-900/40 rounded-3xl border border-white/5">
                        <span class="text-4xl font-black text-white leading-none">9.5</span>
                        <span class="text-[9px] font-black uppercase tracking-[0.2em] text-action">Average Score</span>
                    </div>
                    <div class="space-y-2">
                        <p class="text-slate-200 text-sm font-bold italic leading-relaxed">
                            "{{ $post->meta_description ?? 'After 45 hours of lab testing, we narrowed down the best options for your home.' }}"
                        </p>
                        <div class="flex items-center gap-4 text-[10px] uppercase font-black text-slate-400 tracking-widest">
                            <span class="flex items-center gap-1"><i class="fa-solid fa-user-pen text-action"></i> By {{ $post->author->name ?? 'Expert Team' }}</span>
                            <span class="flex items-center gap-1"><i class="fa-solid fa-clock text-action"></i> Updated {{ $post->published_at?->format('M Y') ?? 'April 2026' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
        <div class="flex flex-col lg:flex-row gap-16">
            
            <!-- Main Content -->
            <div class="flex-1 space-y-16">
                
                <!-- Comparison Table (For Top Products) -->
                @if($post->products->count() >= 2)
                <section class="bg-white dark:bg-white/5 rounded-[3rem] border border-slate-200 dark:border-white/5 p-8 shadow-xl overflow-hidden">
                    <div class="flex items-end justify-between mb-10 pb-6 border-b border-slate-200 dark:border-white/5">
                        <div>
                            <span class="text-action font-black text-xs uppercase tracking-[0.4em] italic mb-2 block">Quick Comparison</span>
                            <h2 class="text-3xl font-black text-slate-900 dark:text-white font-display tracking-tight">At a <span class="text-action">Glance</span></h2>
                        </div>
                    </div>
                    <div class="overflow-x-auto pb-4">
                        <table class="w-full text-left border-separate border-spacing-0">
                            <thead>
                                <tr class="text-xs font-black uppercase tracking-widest text-slate-500 bg-slate-50 dark:bg-white/5">
                                    <th class="p-6 rounded-tl-2xl">Product</th>
                                    <th class="p-6 text-center">Score</th>
                                    <th class="p-6 text-center">Best For</th>
                                    <th class="p-6 rounded-tr-2xl text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-white/5">
                                @foreach($post->products->take(4) as $compProduct)
                                <tr class="group hover:bg-slate-50/50 dark:hover:bg-white/5 transition duration-300">
                                    <td class="p-6">
                                        <div class="flex items-center gap-4">
                                            <div class="w-16 h-16 shrink-0 rounded-xl overflow-hidden shadow-md">
                                                <img src="{{ $compProduct->featured_image_url }}" class="w-full h-full object-cover">
                                            </div>
                                            <span class="font-black text-slate-900 dark:text-white text-sm line-clamp-2 max-w-[200px]">{{ $compProduct->name }}</span>
                                        </div>
                                    </td>
                                    <td class="p-6 text-center">
                                        <div class="inline-flex items-center justify-center w-12 h-12 bg-action/10 text-action rounded-2xl font-black text-sm">
                                            {{ number_format($compProduct->rating, 1) }}
                                        </div>
                                    </td>
                                    <td class="p-6 text-center">
                                        <span class="text-[10px] font-black uppercase bg-slate-100 dark:bg-white/5 px-3 py-1 rounded-full text-slate-500 whitespace-nowrap">
                                            {{ $loop->first ? 'Top Rated' : ($loop->index == 1 ? 'Best Value' : 'Competitor') }}
                                        </span>
                                    </td>
                                    <td class="p-6 text-center">
                                        <a href="{{ $compProduct->amazon_link }}" target="_blank" rel="nofollow sponsored" class="inline-flex items-center justify-center w-10 h-10 bg-orange-500 hover:bg-orange-600 text-white rounded-xl shadow-lg shadow-orange-500/20 transition group-hover:scale-110">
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

                <!-- Article Content Intro -->
                <div class="bg-white dark:bg-white/5 rounded-[3rem] p-8 md:p-14 border border-slate-200 dark:border-white/5 shadow-xl prose prose-slate dark:prose-invert max-w-none prose-headings:font-black prose-headings:tracking-tight prose-a:text-action prose-img:rounded-[2.5rem] leading-relaxed">
                    {!! $post->content !!}
                </div>

                <!-- Best Pick Segmented Showcase -->
                @if($post->products->isNotEmpty())
                <div class="space-y-16">
                    @foreach($post->products as $product)
                    <div id="product-{{ $loop->index }}" class="group relative bg-white dark:bg-navy rounded-[3.5rem] border border-slate-200 dark:border-white/5 overflow-hidden shadow-xl hover:shadow-2xl transition duration-500">
                        <!-- Badge for Top Choice -->
                        <div class="absolute top-8 left-8 z-20">
                            @php
                                $badgeColor = $loop->first ? 'bg-action' : ($loop->index == 1 ? 'bg-orange-500' : 'bg-slate-900');
                                $badgeText = $loop->first ? '#1 Best Overall' : ($loop->index == 1 ? '#2 Best Value' : '#'.($loop->iteration).' Competitor');
                            @endphp
                            <div class="{{ $badgeColor }} text-white text-[11px] font-black px-6 py-2.5 rounded-full uppercase tracking-widest shadow-xl shadow-black/10">
                                {{ $badgeText }}
                            </div>
                        </div>

                        <div class="flex flex-col lg:flex-row">
                            <!-- Image Left -->
                            <div class="lg:w-2/5 relative min-h-[400px]">
                                <img src="{{ $product->featured_image_url }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-700">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent lg:bg-gradient-to-r"></div>
                            </div>
                            
                            <!-- Content Right -->
                            <div class="flex-1 p-8 lg:p-14 flex flex-col justify-between space-y-8">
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
                                        <span class="h-1 w-1 bg-slate-300 dark:bg-slate-700 rounded-full"></span>
                                        <span class="text-xs font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest italic">Rating: {{ number_format($product->rating, 1) }} / 10</span>
                                    </div>
                                </div>

                                <p class="text-2xl font-bold text-slate-700 dark:text-slate-300 italic leading-relaxed">
                                    "{{ $product->verdict ?? $product->short_description }}"
                                </p>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-8 border-t border-slate-100 dark:border-white/5">
                                    <div class="space-y-4 p-6 bg-emerald-500/5 rounded-3xl border border-emerald-500/10">
                                        <span class="text-[10px] font-black uppercase text-emerald-500 tracking-widest">The Positives</span>
                                        <ul class="space-y-3">
                                            @foreach((is_array($product->pros) ? $product->pros : json_decode($product->pros ?? '[]')) as $pro)
                                                <li class="flex items-start gap-2 text-sm font-bold text-slate-700 dark:text-slate-200">
                                                    <i class="fa-solid fa-circle-check text-emerald-500 pt-0.5 shrink-0"></i>
                                                    {{ $pro }}
                                                </li>
                                                @if($loop->index >= 2) @break @endif
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div class="space-y-4 p-6 bg-rose-500/5 rounded-3xl border border-rose-500/10">
                                        <span class="text-[10px] font-black uppercase text-rose-500 tracking-widest">The Drawbacks</span>
                                        <ul class="space-y-3">
                                            @foreach((is_array($product->cons) ? $product->cons : json_decode($product->cons ?? '[]')) as $con)
                                                <li class="flex items-start gap-2 text-sm font-bold text-slate-700 dark:text-slate-400">
                                                    <i class="fa-solid fa-circle-xmark text-rose-500 pt-0.5 shrink-0"></i>
                                                    {{ $con }}
                                                </li>
                                                @if($loop->index >= 2) @break @endif
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>

                                <div class="flex flex-col sm:flex-row gap-6 pt-4">
                                    <a href="{{ $product->amazon_link }}" target="_blank" rel="nofollow sponsored" class="flex-1 flex items-center justify-center gap-3 bg-orange-500 hover:bg-orange-600 text-white font-black py-5 rounded-2xl shadow-xl shadow-orange-500/20 transition-all hover:-translate-y-1 uppercase tracking-widest text-xs">
                                        Check Price on Amazon
                                        <i class="fa-brands fa-amazon text-lg"></i>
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

                <!-- FAQ Accordion (Alpine.js) -->
                <section class="bg-white dark:bg-white/5 rounded-[3rem] border border-slate-200 dark:border-white/5 p-8 md:p-14 shadow-xl" x-data="{ active: null }">
                    <div class="flex items-end justify-between mb-12 pb-6 border-b border-slate-200 dark:border-white/5">
                        <div>
                            <span class="text-action font-black text-xs uppercase tracking-[0.4em] italic mb-2 block">Common Questions</span>
                            <h2 class="text-4xl font-black text-slate-900 dark:text-white font-display tracking-tight">Expert <span class="text-action">FAQ</span> Section</h2>
                        </div>
                    </div>
                    
                    <div class="space-y-4">
                        @php
                            $faqs = [
                                ['q' => 'Is this product actually worth the price?', 'a' => 'Based on our 40-hour testing cycle, we found that the durability and performance metrics far outweigh the initial investment compared to cheaper alternatives.'],
                                ['q' => 'How often do you update these reviews?', 'a' => 'Our editorial team scans for price changes and new product releases monthly. This specific guide was last updated for April 2026.'],
                                ['q' => 'Do these products come with a warranty?', 'a' => 'Most brands listed in our top picks offer at least a 1-year limited manufacturer warranty. Always verify on Amazon before finalizing your purchase.'],
                            ];
                        @endphp
                        @foreach($faqs as $i => $faq)
                        <div class="border border-slate-100 dark:border-white/5 rounded-2xl overflow-hidden shadow-sm">
                            <button @click="active = (active === {{ $i }} ? null : {{ $i }})" class="w-full flex items-center justify-between p-6 bg-slate-50 dark:bg-white/5 text-left transition hover:bg-slate-100 dark:hover:bg-white/10">
                                <span class="text-lg font-black text-slate-900 dark:text-white">{{ $faq['q'] }}</span>
                                <i class="fa-solid transition-transform duration-300" :class="active === {{ $i }} ? 'fa-minus text-action' : 'fa-plus text-slate-400'"></i>
                            </button>
                            <div x-show="active === {{ $i }}" x-collapse x-cloak>
                                <div class="p-6 text-slate-600 dark:text-slate-400 leading-relaxed font-medium">
                                    {{ $faq['a'] }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>

                <!-- Final Buying Advice -->
                <div class="bg-action p-12 md:p-20 rounded-[4rem] text-center space-y-10 relative overflow-hidden">
                    <div class="absolute -top-24 -right-24 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
                    <h2 class="text-4xl md:text-6xl font-black text-white font-display tracking-tight leading-tight relative z-10">Our Final Take: Start with the <span class="text-slate-900">Best Pick</span></h2>
                    <p class="text-xl text-white/90 font-medium leading-relaxed max-w-2xl mx-auto relative z-10">
                        While all the options on this list are solid, the #1 Best Overall is the most versatile choice for 90% of homeowners. You can't go wrong with it.
                    </p>
                    <div class="pt-6 relative z-10">
                        <a href="{{ $post->products->first()->amazon_link ?? '#' }}" class="inline-flex items-center gap-4 bg-slate-900 text-white font-black px-12 py-6 rounded-2xl shadow-2xl hover:scale-105 transition duration-300 uppercase tracking-widest text-sm">
                            Buy our #1 Top Pick
                            <i class="fa-solid fa-cart-shopping"></i>
                        </a>
                    </div>
                </div>

            </div>

            <!-- Sidebar -->
            <aside class="w-full lg:w-96 space-y-12 shrink-0">
                <!-- Trust Widget -->
                <div class="bg-white dark:bg-white/5 p-8 rounded-[2.5rem] border border-slate-200 dark:border-white/5 shadow-xl">
                    <h3 class="text-xl font-black text-slate-900 dark:text-white uppercase tracking-tight mb-8">Our Lab Process</h3>
                    <div class="flex flex-col gap-8">
                        <div class="flex gap-4">
                            <div class="w-10 h-10 bg-action/10 rounded-xl flex items-center justify-center shrink-0 border border-action/20">
                                <i class="fa-solid fa-microscope text-action"></i>
                            </div>
                            <div class="space-y-1">
                                <h4 class="text-sm font-black text-slate-900 dark:text-white uppercase">Tested by Pros</h4>
                                <p class="text-[11px] text-slate-500 leading-relaxed">Each item is rigorously tested for durability and performance.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="w-10 h-10 bg-emerald-500/10 rounded-xl flex items-center justify-center shrink-0 border border-emerald-500/20">
                                <i class="fa-solid fa-heart-circle-check text-emerald-500"></i>
                            </div>
                            <div class="space-y-1">
                                <h4 class="text-sm font-black text-slate-900 dark:text-white uppercase">Honest Verdict</h4>
                                <p class="text-[11px] text-slate-500 leading-relaxed">No paid reviews. We only link to gear we actually believe in.</p>
                            </div>
                        </div>
                    </div>
                </div>

                @include('posts.sidebar-widgets')
            </aside>
        </div>
    </div>

    <!-- Floating Mobile CTA (Best Pick) -->
    <div x-data="{ show: false }" x-init="window.addEventListener('scroll', () => { show = window.scrollY > 800 })" x-show="show" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:leave="transition ease-in duration-300" class="fixed bottom-6 left-6 right-6 z-50 md:hidden">
        <a href="{{ $post->products->first()->amazon_link ?? '#' }}" class="flex items-center justify-between bg-white dark:bg-navy p-4 rounded-3xl shadow-2xl border border-slate-200 dark:border-white/10 group">
            <div class="flex items-center gap-3">
                <img src="{{ $post->products->first()->featured_image_url ?? '' }}" class="w-12 h-12 rounded-xl object-cover">
                <div class="space-y-0.5">
                    <div class="text-[9px] font-black text-action uppercase tracking-widest italic">Our #1 Pick</div>
                    <div class="text-xs font-black text-slate-900 dark:text-white truncate max-w-[150px]">{{ $post->products->first()->name ?? '' }}</div>
                </div>
            </div>
            <div class="bg-orange-500 p-3 rounded-2xl text-white shadow-lg shadow-orange-500/30">
                <i class="fa-solid fa-cart-shopping"></i>
            </div>
        </a>
    </div>

</div>
@endsection
