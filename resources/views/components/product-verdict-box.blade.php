@props(['product'])

@php
    $rating = (float) ($product->rating ?? 0);
    $fullStars = floor($rating);
    $halfStar = ($rating - $fullStars) >= 0.5 ? 1 : 0;
    $emptyStars = 5 - $fullStars - $halfStar;
    
    $pros = $product->pros ?? [];
    $cons = $product->cons ?? [];
    $keyFeatures = $product->key_features ?? [];
    $ctaLink = $product->affiliateLinks->first()?->url ?? '#';
@endphp

<div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden mb-10 w-full">
    <!-- Header Section -->
    <div class="bg-gradient-to-b from-slate-50 to-white px-6 py-6 border-b border-slate-100 flex flex-col items-center text-center">
        <h2 class="text-2xl md:text-3xl font-extrabold text-slate-900 mb-3 tracking-tight">{{ $product->name }}</h2>
        
        <!-- Star Rating -->
        <div class="flex items-center gap-2 mb-2">
            <div class="flex text-yellow-500 drop-shadow-sm">
                @for ($i = 0; $i < $fullStars; $i++)
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                @endfor
                @if ($halfStar)
                    <!-- Half star approach -->
                    <div class="relative w-6 h-6">
                        <svg class="absolute top-0 left-0 w-6 h-6 text-slate-200" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        <svg class="w-6 h-6 overflow-hidden" style="clip-path: inset(0 50% 0 0);" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                    </div>
                @endif
                @for ($i = 0; $i < $emptyStars; $i++)
                    <svg class="w-6 h-6 text-slate-200" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                @endfor
            </div>
            <span class="text-sm font-bold text-slate-700 bg-slate-100 py-1 px-2.5 rounded-full">{{ number_format($rating, 1) }} / 5.0</span>
        </div>
        <span class="text-xs font-semibold tracking-wider text-slate-400 uppercase">Aggregated Rating</span>
    </div>

    <!-- Details Section -->
    <div class="p-6 md:p-8 space-y-8">
        <!-- Pros and Cons -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Pros -->
            @if(count($pros) > 0)
                <div class="bg-emerald-50/50 rounded-xl border border-emerald-100 p-5 w-full">
                    <h3 class="text-emerald-800 font-extrabold text-lg mb-4 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                        Pros
                    </h3>
                    <ul class="space-y-3">
                        @foreach($pros as $pro)
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-emerald-500 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                <span class="text-slate-700 font-medium">{{ $pro }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Cons -->
            @if(count($cons) > 0)
                <div class="bg-rose-50/50 rounded-xl border border-rose-100 p-5 w-full">
                    <h3 class="text-rose-800 font-extrabold text-lg mb-4 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"></path></svg>
                        Cons
                    </h3>
                    <ul class="space-y-3">
                        @foreach($cons as $con)
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-rose-500 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                <span class="text-slate-700 font-medium">{{ $con }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Key Features -->
        @if(count($keyFeatures) > 0)
            <div class="pt-6 border-t border-slate-100">
                <h3 class="text-slate-900 font-extrabold text-xl mb-5 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                    Key Features
                </h3>
                <ul class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-3">
                    @foreach($keyFeatures as $feature)
                        <li class="flex items-start">
                            <span class="w-2 h-2 rounded-full bg-indigo-500 mt-2 mr-3 flex-shrink-0"></span>
                            <span class="text-slate-600 font-medium leading-relaxed">{{ $feature }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- CTA Footer -->
    <div class="bg-slate-50 p-6 md:p-8 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="text-xs text-slate-500 font-semibold uppercase tracking-wide text-center sm:text-left">
            Found the perfect match?
            <span class="block text-slate-400 mt-1 capitalize normal-case font-normal">Pricing and availability may change on retail sites.</span>
        </p>
        <a href="{{ $ctaLink }}" 
           target="_blank" 
           rel="nofollow noopener" 
           class="w-full sm:w-auto inline-flex justify-center items-center px-8 py-4 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-extrabold text-lg rounded-xl shadow-[0_4px_14px_0_rgba(245,158,11,0.39)] hover:shadow-[0_6px_20px_rgba(245,158,11,0.23)] hover:-translate-y-0.5 transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-amber-500/50">
            Check Latest Price on Amazon
            <svg class="w-5 h-5 ml-2 -mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
        </a>
    </div>
</div>
