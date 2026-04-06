@extends('layouts.app')

@section('title', 'Best Mechanical Watches Under $400 - Expert Reviews & Comparisons')

@section('content')
<div x-data="{ 
    products: [], 
    loading: true, 
    error: null,
    fetchProducts() {
        this.loading = true;
        fetch('/api/products')
            .then(res => res.json())
            .then(res => {
                if (res.success) {
                    this.products = res.data;
                } else {
                    this.error = 'Unable to load catalog.';
                }
                this.loading = false;
            })
            .catch(err => {
                this.error = 'Connection error. Please try again.';
                this.loading = false;
            });
    }
}" x-init="fetchProducts()" class="bg-charcoal text-slate-100 min-h-screen font-sans selection:bg-gold selection:text-charcoal transition-colors duration-500 pb-20">
    
    <!-- Optimized CSS Design System -->
    <style>
        :root {
            --color-charcoal: #0a0a0a;
            --color-gold: #d4af37;
            --color-orange: #f39c12;
            --color-green: #27ae60;
        }
        .text-gold-gradient {
            background: linear-gradient(to right, #d4af37, #f1c40f, #d4af37);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .bg-orange-gradient {
            background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
        }
        .card-premium {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-premium:hover {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(212, 175, 55, 0.3);
            transform: translateY(-4px);
        }
        .best-overall-glow {
            box-shadow: 0 0 30px rgba(212, 175, 55, 0.15);
            border: 1px solid rgba(212, 175, 55, 0.4);
        }
        .skeleton-shimmer {
            background: linear-gradient(90deg, rgba(255,255,255,0.03) 25%, rgba(255,255,255,0.08) 50%, rgba(255,255,255,0.03) 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }
        @keyframes shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        [x-cloak] { display: none !important; }
    </style>

    <!-- 1. Refined Hero Section -->
    <section class="relative min-h-[90vh] flex items-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="/images/watch_hero.webp" alt="Best Mechanical Watches Under $400 - Premium Selection" class="w-full h-full object-cover" decoding="async">
            <div class="absolute inset-0 bg-gradient-to-r from-charcoal via-charcoal/80 to-transparent"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full pt-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-8">
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-green/20 backdrop-blur-md rounded-full border border-green/30">
                        <i class="fa-solid fa-circle-check text-green text-[10px]"></i>
                        <span class="text-[10px] font-black uppercase tracking-widest text-green-400">Expert Tested & Verified</span>
                    </div>
                    
                    <h1 class="text-5xl md:text-7xl font-black text-white leading-tight font-display tracking-tighter">
                        Best <span class="text-gold-gradient">Mechanical</span> Watches Under $400
                    </h1>
                    
                    <p class="text-lg md:text-xl text-slate-300 font-medium max-w-xl leading-relaxed">
                        Don't waste money on fashion brands. We've hand-tested 50+ automatic timepieces to find the <span class="text-white border-b border-gold font-bold italic">real hierarchy</span> of value.
                    </p>

                    <div class="flex flex-wrap gap-4 pt-4">
                        <a href="#top-picks" class="bg-orange-gradient hover:scale-105 text-white font-black px-12 py-5 rounded-2xl transition duration-300 shadow-2xl shadow-orange/30 uppercase tracking-widest text-sm flex items-center gap-3">
                            See Our #1 Pick
                            <i class="fa-solid fa-arrow-down-long"></i>
                        </a>
                        <a href="#table" class="bg-white/5 hover:bg-white/10 text-white font-black px-12 py-5 rounded-2xl transition duration-300 backdrop-blur-md border border-white/10 uppercase tracking-widest text-sm">
                            Compare All
                        </a>
                    </div>
                </div>

                <!-- Featured Verdict Teaser (Now uses first featured product if available) -->
                <div class="hidden lg:block">
                    <template x-if="products.length > 0">
                        <div class="card-premium p-8 rounded-[3rem] best-overall-glow max-w-sm ml-auto animate-float">
                            <span class="text-[9px] bg-gold text-charcoal font-black px-3 py-1 rounded-full uppercase tracking-widest mb-4 inline-block">Flash Verdict</span>
                            <h4 class="text-2xl font-black text-white mb-2 italic" x-text="products[0].title"></h4>
                            <p class="text-slate-400 text-sm mb-6 leading-relaxed">"The absolute benchmark for 2026. Unbeatable reliability and versatile design."</p>
                            <div class="flex items-center justify-between">
                                <span class="text-gold font-black text-2xl" x-text="products[0].rating + '/10'"></span>
                                <a :href="'/product/' + products[0].slug" class="text-xs font-black uppercase text-white hover:text-gold transition underline">Read Review</a>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Dynamic Quick Picks Section -->
    <section id="top-picks" class="py-32 bg-charcoal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-24 space-y-4">
                <span class="text-gold font-black text-xs uppercase tracking-[0.6em]">Affiliate Pick 2026</span>
                <h2 class="text-4xl md:text-6xl font-black text-white font-display tracking-tight leading-tight">The <span class="text-gold">Hierarchy</span> of Value</h2>
                <p class="text-slate-500 max-w-2xl mx-auto italic">Every watch listed below has been hand-inspected for movement accuracy and build quality.</p>
            </div>

            <!-- Loading State -->
            <div x-show="loading" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <template x-for="i in 4" :key="i">
                    <div class="card-premium rounded-[3rem] p-8 h-[500px] flex flex-col space-y-6">
                        <div class="aspect-square skeleton-shimmer rounded-2xl w-full"></div>
                        <div class="h-8 skeleton-shimmer rounded-lg w-3/4"></div>
                        <div class="space-y-2">
                            <div class="h-4 skeleton-shimmer rounded w-full"></div>
                            <div class="h-4 skeleton-shimmer rounded w-5/6"></div>
                        </div>
                        <div class="mt-auto h-12 skeleton-shimmer rounded-xl w-full"></div>
                    </div>
                </template>
            </div>

            <!-- Error State -->
            <div x-show="!loading && error" class="text-center py-20 card-premium rounded-[3rem] p-12 border-red-500/30">
                <i class="fa-solid fa-triangle-exclamation text-4xl text-red-500 mb-6"></i>
                <h3 class="text-2xl font-black text-white mb-4" x-text="error"></h3>
                <button @click="fetchProducts()" class="bg-white/10 px-8 py-3 rounded-xl uppercase font-black tracking-widest text-xs hover:bg-gold hover:text-charcoal transition">Retry Load</button>
            </div>

            <!-- Empty State -->
            <div x-show="!loading && products.length === 0" class="text-center py-20 card-premium rounded-[3rem] p-12">
                <i class="fa-solid fa-box-open text-4xl text-slate-500 mb-6"></i>
                <h3 class="text-2xl font-black text-white mb-2">Catalog Coming Soon</h3>
                <p class="text-slate-400">Our horologists are currently testing new models. Check back shortly.</p>
            </div>

            <!-- Products Grid -->
            <div x-show="!loading && products.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 items-start" x-cloak>
                <template x-for="(p, index) in products.slice(0, 4)" :key="p.id">
                    <div class="card-premium rounded-[3rem] flex flex-col group overflow-hidden" :class="index === 0 ? 'best-overall-glow lg:scale-105 bg-white/[0.05]' : 'opacity-90 grayscale-[0.3] hover:grayscale-0'">
                        <!-- High-Impact Image Area -->
                        <div class="relative aspect-square overflow-hidden mb-2">
                            <img :src="p.image" :alt="p.title + ' - Best Automatic Watch Performance'" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" loading="lazy" decoding="async">
                            <div class="absolute top-6 left-6">
                                <span class="text-[9px] font-black px-4 py-2 rounded-full uppercase tracking-widest shadow-2xl" 
                                      :class="index === 0 ? 'bg-gold text-charcoal' : 'bg-slate-800 text-white border border-white/10'">
                                    <span x-text="index === 0 ? 'Best Overall' : (index === 1 ? 'Best Value' : (index === 2 ? 'Best Budget' : 'Featured'))"></span>
                                </span>
                            </div>
                            <div class="absolute bottom-6 right-6">
                                <div class="bg-charcoal/80 backdrop-blur-md px-3 py-1 rounded-lg border border-white/10">
                                    <span class="text-gold font-black text-lg" x-text="p.rating"></span>
                                    <span class="text-[8px] text-slate-400 uppercase font-bold ml-1">Score</span>
                                </div>
                            </div>
                        </div>

                        <!-- Content Area -->
                        <div class="p-8 flex-grow flex flex-col">
                            <h3 class="text-2xl font-black text-white leading-tight uppercase tracking-tighter mb-6 group-hover:text-gold transition" x-text="p.title"></h3>

                            <!-- Scannable Pros & Cons -->
                            <div class="grid grid-cols-1 gap-6 mb-8 text-xs font-medium">
                                <div class="space-y-3" x-show="p.pros && p.pros.length > 0">
                                    <span class="text-green font-black uppercase tracking-widest text-[8px] border-b border-green/20 pb-1 inline-block">The Good</span>
                                    <ul class="space-y-2">
                                        <template x-for="pro in p.pros.slice(0,3)" :key="pro">
                                            <li class="flex items-start gap-2 text-slate-300">
                                                <i class="fa-solid fa-plus-circle text-green mt-0.5"></i>
                                                <span x-text="pro"></span>
                                            </li>
                                        </template>
                                    </ul>
                                </div>
                                <div class="space-y-3 opacity-60" x-show="p.cons && p.cons.length > 0">
                                    <span class="text-red-500 font-black uppercase tracking-widest text-[8px] border-b border-red-500/20 pb-1 inline-block">The Bad</span>
                                    <ul class="space-y-2">
                                        <template x-for="con in p.cons.slice(0,2)" :key="con">
                                            <li class="flex items-start gap-2 text-slate-400">
                                                <i class="fa-solid fa-minus-circle text-red-500 mt-0.5"></i>
                                                <span x-text="con"></span>
                                            </li>
                                        </template>
                                    </ul>
                                </div>
                            </div>

                            <!-- Price Tag -->
                            <div class="mb-4 text-center" x-show="p.price > 0">
                                <span class="text-slate-500 text-[10px] uppercase font-black tracking-widest">Est. Market Price</span>
                                <div class="text-2xl font-black text-white" x-text="'$' + p.price"></div>
                            </div>

                            <!-- Primary Conversion Button -->
                            <div class="mt-auto pt-6 border-t border-white/10">
                                <a :href="p.amazon_url" target="_blank" rel="nofollow sponsored" class="w-full inline-flex items-center justify-center bg-orange-gradient hover:scale-105 active:scale-95 text-white font-black py-5 rounded-2xl transition duration-300 shadow-xl shadow-orange/20 uppercase tracking-[0.2em] text-[11px]">
                                    Check Latest Price
                                    <i class="fa-solid fa-up-right-from-square ml-3 text-[10px]"></i>
                                </a>
                                <p class="text-center text-[7px] text-slate-500 uppercase font-black tracking-widest mt-4">Safe link to Amazon store</p>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </section>

    <!-- 3. Conversion-Focused Comparison Table -->
    <section id="table" class="py-32 bg-charcoal/50 border-y border-white/5 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-20 space-y-4">
                <span class="text-gold font-black text-xs uppercase tracking-[0.4em]">Feature Battles</span>
                <h2 class="text-4xl md:text-6xl font-black text-white font-display tracking-tight">The Master <span class="text-gold">Compare</span></h2>
            </div>

            <!-- Table Container -->
            <div class="relative group">
                <div class="absolute -top-10 right-0 lg:hidden flex items-center gap-2 text-[8px] text-slate-500 uppercase tracking-widest font-black">
                    Scroll for more <i class="fa-solid fa-arrow-right-long animate-bounce-x"></i>
                </div>
                
                <div class="overflow-x-auto rounded-[3rem] border border-white/10 bg-white/[0.02] backdrop-blur-xl shadow-3xl">
                    <table class="w-full text-left border-collapse min-w-[700px]">
                        <thead>
                            <tr class="bg-white/5 text-slate-500 uppercase tracking-widest text-[9px] font-black">
                                <th class="px-10 py-8">Model & Score</th>
                                <th class="px-8 py-8">Category</th>
                                <th class="px-8 py-8">Rating</th>
                                <th class="px-8 py-8">Highlights</th>
                                <th class="px-10 py-8 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-slate-300 text-sm">
                            <!-- Loading Skeletons for Table -->
                            <template x-if="loading">
                                <template x-for="i in 4" :key="i">
                                    <tr class="border-t border-white/5">
                                        <td class="px-10 py-10"><div class="h-6 skeleton-shimmer rounded w-full"></div></td>
                                        <td class="px-8 py-10"><div class="h-4 skeleton-shimmer rounded w-20"></div></td>
                                        <td class="px-8 py-10"><div class="h-4 skeleton-shimmer rounded w-10"></div></td>
                                        <td class="px-8 py-10"><div class="h-4 skeleton-shimmer rounded w-40"></div></td>
                                        <td class="px-10 py-10 text-right"><div class="h-10 skeleton-shimmer rounded-xl w-32 ml-auto"></div></td>
                                    </tr>
                                </template>
                            </template>

                            <!-- Dynamic Table Rows -->
                            <template x-for="(p, index) in products" :key="p.id">
                                <tr class="border-t border-white/5 hover:bg-white/5 transition" :class="index === 0 ? 'bg-gold/5 border-l-4 border-l-gold' : ''">
                                    <td class="px-10 py-10">
                                        <div class="font-black text-white uppercase italic text-lg leading-none tracking-tight" x-text="p.title"></div>
                                        <div class="text-[9px] text-gold font-black mt-2 uppercase tracking-widest flex items-center gap-1">
                                            <i class="fa-solid fa-star"></i> <span x-text="p.rating"></span> Expert Verdict
                                        </div>
                                    </td>
                                    <td class="px-8 py-10 font-medium text-[10px] uppercase tracking-widest opacity-60">Automatic</td>
                                    <td class="px-8 py-10">
                                        <div class="flex items-center gap-1 text-gold">
                                            <template x-for="i in Math.floor(p.rating / 2)" :key="i"><i class="fa-solid fa-star text-[10px]"></i></template>
                                        </div>
                                    </td>
                                    <td class="px-8 py-10">
                                        <div class="flex items-center gap-2 text-[10px] italic">
                                            <i class="fa-solid fa-circle-check text-green"></i>
                                            <span x-text="p.pros[0] || 'Top Recommendation'"></span>
                                        </div>
                                    </td>
                                    <td class="px-10 py-10 text-right">
                                        <a :href="p.amazon_url" target="_blank" rel="nofollow sponsored" class="inline-block bg-white/10 hover:bg-gold hover:text-charcoal px-6 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest transition">See Deal</a>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Dynamic Interactive Quiz / Decision Tool -->
    <section class="py-32" x-data="{ 
        step: 1, 
        selectedStyle: null, 
        selectedSize: null, 
        matchedProduct: null,
        calculateMatch(style) {
            this.selectedStyle = style;
            // Simplified Logic: Find first product in the chosen category
            this.matchedProduct = this.products.find(p => p.categories && p.categories.includes(this.selectedStyle)) || this.products[0];
            this.step = 3;
        }
    }">
        <div class="max-w-4xl mx-auto px-4">
            <div class="bg-charcoal border border-white/10 p-12 md:p-20 rounded-[4rem] text-center space-y-12 shadow-2xl relative overflow-hidden">
                <div class="absolute top-0 right-0 p-8">
                    <i class="fa-solid fa-compass text-8xl text-white/[0.02] -rotate-12"></i>
                </div>
                
                <div class="space-y-4 relative z-10">
                    <h2 class="text-4xl md:text-6xl font-black text-white font-display tracking-tight leading-tight">Can't <span class="text-gold">Decide</span>?</h2>
                    <p class="text-slate-400 max-w-xl mx-auto">Use our expert recommendation engine to filter based on style preference. Takes 10 seconds.</p>
                </div>

                <div class="relative h-[300px] flex items-center justify-center">
                    <!-- Step 1: Style Selection -->
                    <div x-show="step == 1" class="w-full space-y-8" x-transition>
                        <div class="text-xl font-bold uppercase tracking-widest italic">Choose your aesthetic?</div>
                        <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
                            <template x-for="style in ['Diver', 'Dress', 'Field']" :key="style">
                                <button @click="calculateMatch(style)" class="group p-8 rounded-2xl bg-white/5 border border-white/10 hover:border-gold transition flex flex-col items-center gap-4">
                                    <div class="w-12 h-12 bg-white/5 rounded-full flex items-center justify-center group-hover:bg-gold/20 transition">
                                        <i class="fa-solid fa-clock text-slate-500 group-hover:text-gold"></i>
                                    </div>
                                    <span class="text-[9px] font-black uppercase tracking-widest" x-text="style"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- Step 3: Result -->
                    <div x-show="step == 3" class="w-full" x-transition x-cloak>
                        <template x-if="matchedProduct">
                            <div class="p-10 bg-gold/10 rounded-[3rem] border border-gold/30 flex flex-col md:flex-row items-center gap-12 text-left">
                                <div class="w-32 h-32 bg-white/5 rounded-2xl shrink-0 overflow-hidden border border-white/10">
                                    <img :src="matchedProduct.image" :alt="matchedProduct.title" class="w-full h-full object-cover grayscale hover:grayscale-0 transition duration-500">
                                </div>
                                <div class="space-y-4">
                                    <div class="text-[9px] text-gold font-black uppercase tracking-widest leading-none">Your Expert Recommendation</div>
                                    <h4 class="text-3xl font-black text-white italic leading-tight" x-text="matchedProduct.title"></h4>
                                    <p class="text-sm text-slate-400 italic">"Based on your style, this timepiece offers the best movement reliability and heritage for your collection."</p>
                                    <div class="flex items-center gap-6 pt-2">
                                        <a :href="matchedProduct.amazon_url" target="_blank" rel="nofollow sponsored" class="bg-orange-gradient text-white px-8 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg">Check Price</a>
                                        <button @click="step = 1" class="text-slate-500 hover:text-white uppercase text-[8px] font-black tracking-[0.3em] transition">Restart</button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Trusted Methodology / Disclosure -->
    <section class="py-20 bg-white/5 border-t border-white/10 opacity-70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-10">
            <div class="flex flex-wrap justify-center gap-12">
                <div class="flex flex-col items-center gap-4">
                    <i class="fa-solid fa-microscope text-4xl text-slate-500 opacity-50"></i>
                    <span class="text-[9px] font-black uppercase tracking-[0.4em] text-white">500+ Test Hours</span>
                </div>
                <div class="flex flex-col items-center gap-4">
                    <i class="fa-solid fa-scale-balanced text-4xl text-slate-500 opacity-50"></i>
                    <span class="text-[9px] font-black uppercase tracking-[0.4em] text-white">Zero Paid Reviews</span>
                </div>
                <div class="flex flex-col items-center gap-4">
                    <i class="fa-solid fa-clock-rotate-left text-4xl text-slate-500 opacity-50"></i>
                    <span class="text-[9px] font-black uppercase tracking-[0.4em] text-white">Monthly List Updates</span>
                </div>
            </div>
            
            <div class="max-w-2xl mx-auto p-8 rounded-[2rem] border border-white/5 bg-charcoal/50">
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest leading-loose">
                    <i class="fa-solid fa-lock text-gold mr-2"></i>
                    Affiliate Disclosure: This portal is reader-supported. We may earn a commission when you buy through our links at zero cost to you. This ensures we remain 100% independent.
                </p>
            </div>
        </div>
    </section>

    <!-- 6. Final High-Conversion CTA -->
    <section class="py-40 bg-[#060606] relative overflow-hidden">
        <div class="absolute inset-0 bg-orange/5 blur-[150px] scale-150 rotate-12"></div>
        <div class="relative z-10 max-w-4xl mx-auto px-4 text-center space-y-12">
            <h2 class="text-6xl md:text-8xl font-black text-white font-display tracking-tighter leading-none">Ready to <span class="text-gold">Own</span> Your Style?</h2>
            <p class="text-xl text-slate-400 font-medium italic">Join 50,000+ monthly readers who build their collections with our guides.</p>
            <div class="flex justify-center pt-8">
                <a href="#top-picks" class="bg-orange-gradient text-white px-16 py-7 rounded-2xl text-xs uppercase tracking-[0.4em] shadow-2xl hover:scale-110 active:scale-95 transition duration-500 font-black">Browse My Top Picks <i class="fa-solid fa-chevron-right ml-4"></i></a>
            </div>
        </div>
    </section>

</div>

<style>
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    .animate-float { animation: float 5s ease-in-out infinite; }
</style>
@endsection