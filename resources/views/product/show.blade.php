@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="bg-slate-50 dark:bg-navy min-h-screen pb-24">
    
    <!-- Hero Product Section -->
    <section class="relative pt-12 pb-24 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <nav class="flex text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 mb-12 gap-2">
                <a href="{{ route('home') }}" class="hover:text-action transition">Home</a>
                <span>/</span>
                <span class="text-slate-400 font-bold italic">Product Analysis</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-start">
                <!-- Gallery/Image Column -->
                <div class="lg:col-span-5 space-y-6">
                    <div class="group relative bg-white dark:bg-white/5 rounded-[3.5rem] border border-slate-200 dark:border-white/10 shadow-2xl overflow-hidden p-6">
                        <img src="{{ $product->featured_image_url }}" alt="{{ $product->name }}" 
                             class="w-full h-auto rounded-[2.5rem] object-cover shadow-2xl group-hover:scale-105 transition duration-700">
                    </div>
                    
                    @if($product->gallery && $product->gallery->count() > 0)
                    <div class="grid grid-cols-4 gap-4">
                        @foreach($product->gallery as $image)
                        <div class="aspect-square bg-white dark:bg-white/5 rounded-2xl border border-slate-200 dark:border-white/10 overflow-hidden p-1">
                            <img src="{{ $image->url }}" class="w-full h-full object-cover rounded-xl">
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>

                <!-- Info Column -->
                <div class="lg:col-span-7 space-y-10">
                    <div class="space-y-6">
                        <div class="flex items-center gap-4">
                            <div class="bg-action/10 px-4 py-2 rounded-full border border-action/20">
                                <span class="text-[10px] font-black uppercase tracking-widest text-action">Verified Review</span>
                            </div>
                            <div class="flex items-center gap-1 text-amber-500">
                                @for($i=1; $i<=5; $i++)
                                    <i class="fa-solid fa-star{{ $i <= (ceil($product->rating / 2)) ? '' : '-half-stroke' }}"></i>
                                @endfor
                            </div>
                        </div>
                        <h1 class="text-4xl md:text-6xl font-black text-slate-900 dark:text-white leading-[1.1] font-display tracking-tighter">
                            {{ $product->name }}
                        </h1>
                        <p class="text-2xl font-bold text-slate-500 dark:text-slate-400 italic leading-relaxed">
                            "{{ $product->verdict ?? $product->short_description }}"
                        </p>
                    </div>

                    <!-- CTA & Prime Badge -->
                    <div class="bg-white dark:bg-white/5 rounded-[2.5rem] p-8 border border-slate-200 dark:border-white/10 shadow-xl space-y-6">
                        <div class="flex items-center justify-between">
                            <div class="space-y-1">
                                <div class="text-xs font-black text-slate-400 uppercase tracking-widest">Pricing</div>
                                <div class="text-3xl font-black text-slate-900 dark:text-white">Check Availability</div>
                            </div>
                            @if($product->is_fba)
                            <div class="bg-[#232f3e] px-4 py-2 rounded-xl flex items-center gap-2 border border-white/5">
                                <i class="fa-brands fa-amazon text-white"></i>
                                <span class="text-[10px] font-black text-white uppercase tracking-tighter italic">Prime Available</span>
                            </div>
                            @endif
                        </div>
                        <a href="{{ $product->amazon_link }}" target="_blank" rel="nofollow sponsored" 
                           class="w-full flex items-center justify-center gap-4 bg-orange-500 hover:bg-orange-600 text-white font-black py-6 rounded-2xl shadow-xl shadow-orange-500/20 transition-all hover:-translate-y-1 uppercase tracking-[0.2em] text-xs">
                            Buy it on Amazon
                            <i class="fa-brands fa-amazon text-xl"></i>
                        </a>
                        <p class="text-[9px] text-center text-slate-500 uppercase font-bold tracking-widest">
                            As an Amazon Associate, we earn from qualifying purchases.
                        </p>
                    </div>

                    <!-- Scores & Specs Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-4">
                            <h3 class="text-xs font-black uppercase text-slate-400 tracking-widest px-2">Lab Performance</h3>
                            <div class="bg-white dark:bg-white/5 rounded-3xl p-6 border border-slate-200 dark:border-white/10 space-y-6">
                                <div class="space-y-2">
                                    <div class="flex justify-between text-[10px] font-black uppercase text-slate-500 italic">
                                        <span>Performance</span>
                                        <span>{{ number_format($product->performance_score ?? 9.0, 1) }}</span>
                                    </div>
                                    <div class="h-2 bg-slate-100 dark:bg-white/5 rounded-full overflow-hidden">
                                        <div class="h-full bg-action" style="width:{{ ($product->performance_score ?? 9.0) * 10 }}%"></div>
                                    </div>
                                </div>
                                <div class="space-y-2">
                                    <div class="flex justify-between text-[10px] font-black uppercase text-slate-500 italic">
                                        <span>Design & Build</span>
                                        <span>{{ number_format($product->design_score ?? 8.5, 1) }}</span>
                                    </div>
                                    <div class="h-2 bg-slate-100 dark:bg-white/5 rounded-full overflow-hidden">
                                        <div class="h-full bg-action" style="width:{{ ($product->design_score ?? 8.5) * 10 }}%"></div>
                                    </div>
                                </div>
                                <div class="space-y-2">
                                    <div class="flex justify-between text-[10px] font-black uppercase text-slate-500 italic">
                                        <span>Value for Money</span>
                                        <span>{{ number_format($product->value_score ?? 9.5, 1) }}</span>
                                    </div>
                                    <div class="h-2 bg-slate-100 dark:bg-white/5 rounded-full overflow-hidden">
                                        <div class="h-full bg-action" style="width:{{ ($product->value_score ?? 9.5) * 10 }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <h3 class="text-xs font-black uppercase text-slate-400 tracking-widest px-2">Key Features</h3>
                            <div class="bg-white dark:bg-white/5 rounded-3xl p-6 border border-slate-200 dark:border-white/10 h-full">
                                <ul class="space-y-4">
                                    @foreach((is_array($product->key_features) ? $product->key_features : json_decode($product->key_features ?? '[]')) as $feature)
                                    <li class="flex items-start gap-3">
                                        <div class="w-5 h-5 bg-action/10 rounded-lg flex items-center justify-center shrink-0 mt-0.5">
                                            <i class="fa-solid fa-check text-[10px] text-action"></i>
                                        </div>
                                        <span class="text-sm font-bold text-slate-700 dark:text-slate-300 leading-tight">{{ $feature }}</span>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pros/Cons and Description Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 border-t border-slate-200 dark:border-white/10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
            <!-- Detailed Content -->
            <div class="space-y-12">
                <div class="bg-white dark:bg-white/5 rounded-[3rem] p-10 md:p-14 border border-slate-200 dark:border-white/10 shadow-xl prose prose-slate dark:prose-invert max-w-none prose-headings:font-black prose-headings:tracking-tight prose-a:text-action">
                    <h2 class="text-3xl font-black mb-8 italic">Expert lab analysis</h2>
                    {!! $product->full_description ?? $product->description !!}
                </div>
            </div>

            <!-- Pros/Cons Sidebar -->
            <div class="space-y-12 h-fit lg:sticky lg:top-32">
                <div class="grid grid-cols-1 gap-8">
                    <div class="bg-emerald-500/5 rounded-[3rem] p-10 border border-emerald-500/10 space-y-8">
                        <h3 class="text-emerald-500 font-black uppercase tracking-[0.4em] text-xs italic">Why we love it</h3>
                        <ul class="space-y-6">
                            @foreach((is_array($product->pros) ? $product->pros : json_decode($product->pros ?? '[]')) as $pro)
                            <li class="flex items-start gap-4">
                                <i class="fa-solid fa-circle-check text-emerald-500 text-xl shrink-0 mt-1"></i>
                                <span class="text-lg font-bold text-slate-800 dark:text-white leading-snug">{{ $pro }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="bg-rose-500/5 rounded-[3rem] p-10 border border-rose-500/10 space-y-8">
                        <h3 class="text-rose-500 font-black uppercase tracking-[0.4em] text-xs italic">Points of concern</h3>
                        <ul class="space-y-6">
                            @foreach((is_array($product->cons) ? $product->cons : json_decode($product->cons ?? '[]')) as $con)
                            <li class="flex items-start gap-4 text-slate-500">
                                <i class="fa-solid fa-circle-xmark text-rose-500 text-xl shrink-0 mt-1"></i>
                                <span class="text-lg font-bold leading-snug">{{ $con }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Final CTA Box -->
                <div class="bg-slate-900 dark:bg-white/5 rounded-[3rem] p-10 border border-white/5 shadow-2xl relative overflow-hidden group">
                    <div class="absolute -top-12 -right-12 w-48 h-48 bg-action/20 rounded-full blur-3xl group-hover:bg-action/40 transition duration-1000"></div>
                    <div class="relative z-10 space-y-6">
                        <h4 class="text-2xl font-black text-white font-display tracking-tight leading-tight">Ready to upgrade your home?</h4>
                        <p class="text-slate-400 text-sm leading-relaxed font-medium">Join over 5,000 smart owners who picked the same model this month.</p>
                        <a href="{{ $product->amazon_link }}" target="_blank" rel="nofollow sponsored" class="inline-flex items-center gap-3 bg-action text-white font-black px-10 py-5 rounded-2xl shadow-xl shadow-action/30 hover:scale-105 transition duration-300 uppercase tracking-widest text-xs">
                            View Current Price
                            <i class="fa-brands fa-amazon text-lg"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Products -->
    @if(isset($relatedProducts) && $relatedProducts->count() > 0)
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 border-t border-slate-200 dark:border-white/10">
        <div class="mb-14 text-center space-y-4">
            <span class="text-action font-black text-xs uppercase tracking-[0.4em] italic">The Competition</span>
            <h2 class="text-4xl lg:text-6xl font-black text-slate-900 dark:text-white font-display tracking-tight">Similar <span class="text-action">Lab Reports</span></h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($relatedProducts as $rel)
            <a href="{{ route('product.show', $rel->slug) }}" class="group bg-white dark:bg-white/5 rounded-[3rem] border border-slate-200 dark:border-white/10 overflow-hidden hover:shadow-2xl hover:border-action/30 transition-all duration-500">
                <div class="p-6 space-y-6">
                    <div class="relative h-64 overflow-hidden rounded-[2rem]">
                        <img src="{{ $rel->featured_image_url }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between text-[11px] font-black uppercase text-slate-500 italic tracking-widest">
                            <span>Analysis Report</span>
                            <span class="text-action">{{ number_format($rel->rating, 1) }} / 10</span>
                        </div>
                        <h4 class="text-xl font-black text-slate-900 dark:text-white line-clamp-1 group-hover:text-action transition">{{ $rel->name }}</h4>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </section>
    @endif

</div>
@endsection
