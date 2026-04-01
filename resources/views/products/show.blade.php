@extends('layouts.app')

@section('content')
    @php
        // ডেটা না থাকলেও যেন এরর না দেয় তার জন্য ডিফেন্সিভ চেক
        $rating = (float) ($product->rating ?? 0);
        $pros = is_array($product->pros) ? $product->pros : (json_decode($product->pros, true) ?? []);
        $cons = is_array($product->cons) ? $product->cons : (json_decode($product->cons, true) ?? []);
        $specs = is_array($product->specifications) ? $product->specifications : (json_decode($product->specifications, true) ?? []);
        $related = isset($relatedProducts) ? $relatedProducts : collect();
    @endphp

    <div class="bg-[#0f172a] min-h-screen text-slate-300 font-sans pb-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <nav class="flex text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 mb-6 gap-2">
                <a href="/" class="hover:text-blue-500 transition">Home</a>
                <span>/</span>
                <span class="text-slate-400 font-bold italic">Expert Review</span>
            </nav>
            <h1 class="text-4xl lg:text-7xl font-black text-white leading-tight tracking-tighter">
                {{ $product->name ?? $product->title }}
            </h1>
        </div>

        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-stretch">
                <div class="lg:col-span-5 flex flex-col gap-6">
                    <div class="relative bg-white/5 p-4 rounded-[3rem] border border-white/10 shadow-2xl overflow-hidden">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="Product Image"
                            class="w-full h-auto rounded-[2.5rem] object-cover shadow-2xl">
                    </div>
                    <a href="{{ $product->affiliate_link ?? $product->amazon_link }}" target="_blank"
                        rel="nofollow sponsored"
                        class="flex items-center justify-center gap-3 bg-orange-500 hover:bg-orange-600 text-white font-black py-6 rounded-2xl shadow-2xl shadow-orange-500/20 transition-all uppercase tracking-widest text-sm w-full">
                        Check Price on Amazon
                    </a>
                </div>

                <div class="lg:col-span-7">
                    <div
                        class="bg-white/5 p-10 lg:p-14 rounded-[3rem] border border-white/10 shadow-2xl h-full flex flex-col justify-center space-y-8 relative overflow-hidden">
                        <div class="flex items-center justify-between relative z-10">
                            <span class="text-[11px] font-black uppercase tracking-[0.4em] text-blue-400">The Verdict</span>
                            <div
                                class="bg-[#0f172a]/80 px-6 py-4 rounded-3xl border border-white/10 shadow-2xl flex items-baseline gap-2">
                                <span
                                    class="text-6xl font-black text-white leading-none">{{ number_format($rating, 1) }}</span>
                                <span class="text-xs font-bold text-slate-500 uppercase">/ 10</span>
                            </div>
                        </div>
                        <p class="text-3xl lg:text-4xl font-bold text-white leading-[1.3] relative z-10 italic">
                            "{{ $product->verdict ?? $product->short_description }}"
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 border-t border-white/5">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">
                <div class="bg-emerald-500/5 border border-emerald-500/10 rounded-[3rem] p-10 lg:p-14 space-y-8">
                    <h3 class="text-emerald-400 font-black uppercase tracking-widest text-xs">The Upside</h3>
                    <ul class="space-y-6">
                        @if(isset($pros) && count($pros) > 0)
                            @foreach($pros as $pro)
                                <li class="font-bold text-white flex items-start gap-4 text-xl">
                                    <span class="text-emerald-500 mt-1">✔</span>
                                    <span>{{ $pro }}</span>
                                </li>
                            @endforeach
                        @endif
                    </ul>
                </div>
                <div class="bg-rose-500/5 border border-rose-500/10 rounded-[3rem] p-10 lg:p-14 space-y-8">
                    <h3 class="text-rose-400 font-black uppercase tracking-widest text-xs">The Downside</h3>
                    <ul class="space-y-6">
                        @if(isset($cons) && count($cons) > 0)
                            @foreach($cons as $con)
                                <li class="font-bold text-slate-400 flex items-start gap-4 text-xl">
                                    <span class="text-rose-500 mt-1">✘</span>
                                    <span>{{ $con }}</span>
                                </li>
                            @endforeach
                        @endif
                    </ul>
                </div>
            </div>
        </section>

        <article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-24 border-t border-white/5">
            <div class="prose prose-invert prose-2xl max-w-none text-slate-400 font-sans">
                {!! $product->full_description ?? $product->description !!}
            </div>
        </article>

        @if(isset($related) && $related->count() > 0)
            <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 border-t border-white/5">
                <h2 class="text-3xl lg:text-4xl font-black text-white mb-14 tracking-tight text-center italic">More Lab Reports
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($related as $item)
                        @if($item->id !== $product->id)
                            <a href="{{ route('product.show', $item->slug) }}"
                                class="group bg-white/5 p-6 rounded-[2.5rem] border border-white/5 hover:border-blue-400/40 transition-all duration-500">
                                <img src="{{ asset('storage/' . $item->image) }}"
                                    class="w-full h-56 object-cover rounded-3xl mb-6 grayscale group-hover:grayscale-0 transition duration-700">
                                <h4 class="font-black text-white text-xl mb-3 group-hover:text-blue-400 transition-colors truncate">
                                    {{ $item->name ?? $item->title }}</h4>
                                <div
                                    class="flex items-center justify-between text-[11px] font-black uppercase tracking-widest text-slate-500">
                                    <span>Score</span>
                                    <span class="text-white bg-blue-500/20 px-3 py-1 rounded-lg">{{ number_format($item->rating, 1) }} /
                                        10</span>
                                </div>
                            </a>
                        @endif
                    @endforeach
                </div>
            </section>
        @endif

        <footer class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 border-t border-white/5 text-center">
            <p class="text-[11px] font-black text-slate-500 uppercase tracking-[0.2em]">
                Affiliate Disclosure: As an Amazon Associate, we earn from qualifying purchases.
            </p>
        </footer>
    </div>
@endsection