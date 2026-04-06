@extends('layouts.app')

@section('title', $product->name . ' - Expert Watch Analysis')

@section('content')
<div class="bg-charcoal min-h-screen pb-24 text-white">
    
    <!-- 1. Technical Hero Header -->
    <section class="relative pt-16 pb-20 overflow-hidden border-b border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Breadcrumb -->
            <nav class="flex text-[10px] font-black uppercase tracking-[0.4em] text-slate-500 mb-16 gap-3 items-center">
                <a href="{{ route('home') }}" class="hover:text-gold transition">Catalog</a>
                <span class="text-white/20">/</span>
                <span class="text-gold font-bold italic">Master Report</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-20 items-start">
                <!-- Advanced Image/Gallery Column -->
                <div class="lg:col-span-5 space-y-8 animate-fade-in-up">
                    <div class="group relative bg-white/5 rounded-[4rem] border border-white/10 shadow-3xl overflow-hidden p-8 hover:border-gold/30 transition-all duration-700">
                        <img src="{{ $product->featured_image_url . (str_contains($product->featured_image_url, 'unsplash.com') ? '&fm=webp' : '') }}" 
                             alt="{{ $product->name }} - High Fidelity View" 
                             class="w-full h-auto rounded-[3rem] object-cover group-hover:scale-110 transition duration-1000"
                             decoding="async">
                        <div class="absolute top-12 right-12">
                            <div class="bg-gold text-charcoal px-6 py-2 rounded-full font-black text-[10px] uppercase tracking-widest shadow-2xl">Verified Sample</div>
                        </div>
                    </div>
                    
                    @if($product->gallery && $product->gallery->count() > 0)
                    <div class="grid grid-cols-4 gap-4 px-4">
                        @foreach($product->gallery as $image)
                        <div class="aspect-square bg-white/5 rounded-2xl border border-white/10 overflow-hidden p-1 hover:border-gold transition">
                            <img src="{{ $image->url . (str_contains($image->url, 'unsplash.com') ? '&fm=webp' : '') }}" class="w-full h-full object-cover rounded-xl" loading="lazy">
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>

                <!-- Strategic Info Column -->
                <div class="lg:col-span-7 space-y-12">
                    <div class="space-y-8">
                        <div class="flex items-center gap-6">
                            <div class="flex items-center gap-1 text-gold text-xs">
                                @for($i=1; $i<=5; $i++)
                                    <i class="fa-solid fa-star{{ $i <= (ceil($product->rating / 2)) ? '' : '-half-stroke text-white/10' }}"></i>
                                @endfor
                            </div>
                            <span class="h-4 w-px bg-white/10"></span>
                            <span class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-500 italic">Score: {{ number_format($product->rating, 1) }} / 10.0</span>
                        </div>
                        
                        <h1 class="text-5xl md:text-7xl font-black text-white leading-[1] font-display tracking-tighter">
                            {{ $product->name }}
                        </h1>
                        
                        <p class="text-2xl font-black text-gold italic leading-relaxed max-w-2xl translate-y-1">
                            "{{ $product->verdict ?? $product->short_description }}"
                        </p>
                    </div>

                    <!-- CTA Decision Engine -->
                    <div class="bg-white/5 rounded-[4rem] p-10 md:p-14 border border-white/10 shadow-2xl space-y-10 relative group overflow-hidden">
                        <div class="absolute -top-20 -right-20 w-64 h-64 bg-gold/10 rounded-full blur-[80px] group-hover:bg-gold/20 transition duration-1000"></div>
                        
                        <div class="flex flex-col md:flex-row items-center justify-between gap-10 relative z-10">
                            <div class="space-y-3">
                                <div class="text-[9px] font-black text-slate-500 uppercase tracking-[0.4em]">Current Status</div>
                                <div class="text-3xl font-black text-white flex items-center gap-3">
                                    <i class="fa-solid fa-check-circle text-gold"></i>
                                    Limited Supply
                                </div>
                            </div>
                            
                            <a href="{{ $product->amazon_link }}" target="_blank" rel="nofollow sponsored" 
                               class="w-full md:w-auto inline-flex items-center justify-center gap-6 bg-gold hover:bg-white text-charcoal font-black px-12 py-6 rounded-3xl shadow-3xl shadow-gold/20 transition-all duration-300 hover:-translate-y-2 uppercase tracking-[0.3em] text-[10px]">
                                Secure Pricing
                                <i class="fa-brands fa-amazon text-lg"></i>
                            </a>
                        </div>
                        <p class="text-[9px] text-center text-slate-500 uppercase font-black tracking-widest italic opacity-60">
                            Transparent Disclosure: Partner revenue enables our independent laboratory testing.
                        </p>
                    </div>

                    <!-- Performance Score Matrix -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <div class="space-y-6">
                            <h3 class="text-[10px] font-black uppercase text-slate-500 tracking-[0.4em] italic px-2">Lab Performance</h3>
                            <div class="bg-white/5 rounded-[2.5rem] p-8 border border-white/10 space-y-8">
                                @foreach([
                                    ['Metric' => 'Movement Quality', 'Value' => $product->performance_score ?? 9.2],
                                    ['Metric' => 'Material Build', 'Value' => $product->design_score ?? 8.7],
                                    ['Metric' => 'Value Equation', 'Value' => $product->value_score ?? 9.5]
                                ] as $metric)
                                <div class="space-y-3">
                                    <div class="flex justify-between text-[9px] font-black uppercase text-white/60 tracking-widest italic">
                                        <span>{{ $metric['Metric'] }}</span>
                                        <span class="text-gold">{{ number_format($metric['Value'], 1) }}</span>
                                    </div>
                                    <div class="h-1.5 bg-white/5 rounded-full overflow-hidden">
                                        <div class="h-full bg-gold shadow-[0_0_15px_rgba(212,175,55,0.5)]" style="width:{{ ($metric['Value']) * 10 }}%"></div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="space-y-6">
                            <h3 class="text-[10px] font-black uppercase text-slate-500 tracking-[0.4em] italic px-2">Technical Specs</h3>
                            <div class="bg-white/5 rounded-[2.5rem] p-8 border border-white/10 h-full">
                                <ul class="space-y-5">
                                    @foreach((is_array($product->key_features) ? $product->key_features : json_decode($product->key_features ?? '[]')) as $feature)
                                    <li class="flex items-start gap-4">
                                        <div class="w-6 h-6 bg-gold/10 rounded-xl flex items-center justify-center shrink-0 mt-0.5">
                                            <i class="fa-solid fa-bolt text-[10px] text-gold"></i>
                                        </div>
                                        <span class="text-[12px] font-black text-white/80 leading-relaxed uppercase tracking-wide">{{ $feature }}</span>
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

    <!-- 2. Analytical Deep Dive Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-20">
            <!-- Full Review Body -->
            <div class="space-y-16">
                <div class="space-y-8">
                    <h2 class="text-[10px] font-black uppercase text-gold tracking-[0.5em] italic">Independent Evaluation</h2>
                    <h3 class="text-5xl font-black text-white italic tracking-tighter leading-tight font-display">How it fits your <br><span class="text-gold">Daily Collection</span></h3>
                </div>

                <div class="prose prose-invert prose-gold max-w-none prose-headings:font-black prose-headings:tracking-tighter prose-headings:italic prose-p:text-slate-400 prose-p:leading-loose prose-p:text-lg prose-strong:text-white border-l-2 border-gold/20 pl-12">
                    {!! $product->full_description ?? $product->description !!}
                </div>
            </div>

            <!-- Pros/Cons Sidebar (The Battleground) -->
            <div class="space-y-12 h-fit lg:sticky lg:top-32">
                <div class="grid grid-cols-1 gap-8">
                    <div class="bg-emerald-500/5 rounded-[4rem] p-12 border border-emerald-500/10 space-y-10 group hover:border-emerald-500/30 transition-all duration-700">
                        <h3 class="text-emerald-500 font-black uppercase tracking-[0.5em] text-[10px] italic">Strategic Advantages</h3>
                        <ul class="space-y-8">
                            @foreach((is_array($product->pros) ? $product->pros : json_decode($product->pros ?? '[]')) as $pro)
                            <li class="flex items-start gap-6">
                                <i class="fa-solid fa-circle-check text-emerald-500 text-2xl shrink-0 mt-1"></i>
                                <span class="text-xl font-black text-white leading-tight italic">{{ $pro }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="bg-rose-500/5 rounded-[4rem] p-12 border border-rose-500/10 space-y-10 group hover:border-rose-500/30 transition-all duration-700">
                        <h3 class="text-rose-500 font-black uppercase tracking-[0.5em] text-[10px] italic">Points of Tension</h3>
                        <ul class="space-y-8 opacity-60">
                            @foreach((is_array($product->cons) ? $product->cons : json_decode($product->cons ?? '[]')) as $con)
                            <li class="flex items-start gap-6">
                                <i class="fa-solid fa-circle-xmark text-rose-500 text-2xl shrink-0 mt-1"></i>
                                <span class="text-xl font-bold text-slate-400 leading-tight italic">{{ $con }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Final Decision Prompt -->
                <div class="bg-gradient-to-br from-slate-900 to-charcoal rounded-[4rem] p-14 border border-white/10 shadow-3xl relative overflow-hidden group">
                    <div class="absolute -bottom-12 -left-12 w-48 h-48 bg-gold/10 rounded-full blur-3xl group-hover:bg-gold/20 transition duration-1000"></div>
                    <div class="relative z-10 space-y-8">
                        <h4 class="text-3xl font-black text-white font-display tracking-tight leading-tight">Elevate your wrist <br><span class="text-gold">Permanently</span>.</h4>
                        <p class="text-slate-500 text-sm leading-relaxed font-medium">This model consistently sells out after our reviews. We recommend securing current stock today.</p>
                        <a href="{{ $product->amazon_link }}" target="_blank" rel="nofollow sponsored" class="inline-flex items-center gap-4 bg-white text-charcoal font-black px-12 py-6 rounded-3xl shadow-3xl hover:bg-gold hover:text-charcoal hover:-translate-y-1 transition duration-500 uppercase tracking-[0.3em] text-[10px]">
                            Check Amazon Availability
                            <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Expert Alternatives -->
    @if(isset($relatedProducts) && $relatedProducts->count() > 0)
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32 border-t border-white/5">
        <div class="mb-20 space-y-6">
            <span class="text-gold font-black text-[10px] uppercase tracking-[0.5em] italic">The Competition</span>
            <h2 class="text-5xl lg:text-7xl font-black text-white font-display tracking-tighter">Wait, <span class="text-gold">Compare</span> These First</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            @foreach($relatedProducts as $rel)
            <a href="{{ route('product.show', $rel->slug) }}" class="group bg-white/5 rounded-[4rem] border border-white/10 overflow-hidden hover:border-gold/40 transition-all duration-700">
                <div class="p-8 space-y-8">
                    <div class="relative h-72 overflow-hidden rounded-[3rem]">
                        <img src="{{ $rel->featured_image_url . (str_contains($rel->featured_image_url, 'unsplash.com') ? '&fm=webp' : '') }}" 
                             class="w-full h-full object-cover group-hover:scale-125 transition duration-1000"
                             loading="lazy">
                        <div class="absolute inset-0 bg-charcoal/20 group-hover:bg-transparent transition duration-700"></div>
                    </div>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between text-[9px] font-black uppercase text-slate-500 italic tracking-[0.3em]">
                            <span>Lab Report No. {{ str_pad($loop->iteration, 3, '0', STR_PAD_LEFT) }}</span>
                            <span class="text-gold">{{ number_format($rel->rating, 1) }} / 10</span>
                        </div>
                        <h4 class="text-2xl font-black text-white line-clamp-1 group-hover:text-gold transition italic">{{ $rel->name }}</h4>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </section>
    @endif

</div>
@endsection
