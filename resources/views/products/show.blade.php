@extends('layouts.app')

@push('title', $product->name . ' Review')
@push('meta_description', Str::limit($product->short_description ?? $product->description, 150))

@section('content')
<main class="bg-slate-50 min-h-screen py-10 lg:py-16">
    <article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumbs -->
        <nav class="flex items-center text-sm font-medium text-slate-500 mb-8" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-rose-600 transition-colors">Home</a>
            <svg class="h-4 w-4 mx-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            <span class="text-slate-800" aria-current="page">{{ Str::limit($product->name, 40) }}</span>
        </nav>

        <!-- Product Hero: Gallery and Short Description -->
        <div class="flex flex-col md:flex-row gap-8 items-start bg-white rounded-2xl shadow-sm border border-slate-200 p-8 mb-10" x-data="{ 
            activeImage: '{{ $product->featuredImage ? asset('storage/' . $product->featuredImage->path) : ($product->featured_image_url ?: '') }}',
            images: [
                @if($product->featuredImage) { url: '{{ asset('storage/' . $product->featuredImage->path) }}', alt: '{{ $product->featuredImage->alt_text }}' }, @endif
                @if($product->featured_image_url) { url: '{{ $product->featured_image_url }}', alt: '{{ $product->name }}' }, @endif
                @foreach($product->gallery as $img)
                    { url: '{{ asset('storage/' . $img->path) }}', alt: '{{ $img->alt_text }}' },
                @endforeach
            ]
        }">
            <!-- Left: Gallery Carousel -->
            <div class="w-full md:w-1/2 space-y-4">
                <div class="aspect-square bg-slate-50 rounded-2xl border border-slate-100 flex items-center justify-center overflow-hidden p-4 group relative">
                    <template x-if="activeImage">
                        <img :src="activeImage" class="max-w-full max-h-full object-contain mix-blend-multiply transition-all duration-500 transform group-hover:scale-105">
                    </template>
                    <template x-if="!activeImage">
                         <div class="flex items-center justify-center w-full h-full text-slate-300">
                            <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                    </template>
                </div>
                
                <!-- Thumbnails -->
                <div class="flex gap-2 overflow-x-auto pb-2 scrollbar-hide" x-show="images.length > 1">
                    <template x-for="img in images" :key="img.url">
                        <button @click="activeImage = img.url" 
                                class="w-16 h-16 rounded-lg border-2 flex-shrink-0 transition-all overflow-hidden bg-white"
                                :class="activeImage === img.url ? 'border-rose-600 ring-2 ring-rose-100 shadow-sm' : 'border-slate-100 hover:border-slate-300'">
                            <img :src="img.url" class="w-full h-full object-cover">
                        </button>
                    </template>
                </div>
            </div>

            <!-- Right: Content -->
            <div class="w-full md:w-1/2">
                <h1 class="text-3xl lg:text-4xl font-black text-slate-900 mb-4 leading-tight">{{ $product->name }}</h1>
                @if($product->brand)
                    <p class="text-sm font-bold text-rose-600 uppercase tracking-widest mb-4">By {{ $product->brand }}</p>
                @endif

                @if($product->short_description)
                    <p class="text-lg text-slate-600 leading-relaxed font-medium mb-6">
                        {{ $product->short_description }}
                    </p>
                @endif

                <div class="flex flex-wrap gap-4 items-center mt-6">
                    <a href="{{ $product->amazon_url ?? ($product->affiliateLinks->first()?->url ?? '#') }}" 
                       target="_blank" 
                       rel="nofollow sponsored"
                       class="bg-amber-400 hover:bg-amber-500 text-amber-950 font-black py-3 px-8 rounded-xl shadow-lg transition-all transform hover:-translate-y-1 flex items-center gap-2">
                        Check Current Price
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- Verdict Box -->
        <x-product-verdict-box :product="$product" />

        <!-- Detailed Description -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 lg:p-12 mb-10 prose prose-slate prose-lg max-w-none prose-headings:font-extrabold prose-a:text-rose-600 hover:prose-a:text-rose-700">
            <h2 class="text-3xl font-extrabold text-slate-900 mb-6">Detailed Overview</h2>
            
            @if($product->full_description)
                {!! $product->full_description !!}
            @else
                <p class="text-slate-700 leading-relaxed text-lg">{{ $product->description }}</p>
                <p class="text-slate-700 leading-relaxed text-lg mt-4">We are currently updating our deeper analysis on this model. The key specifications and features listed above provide our preliminary assessment based on standard testing models in an American-market context.</p>
            @endif
        </div>

        <!-- Specifications Table -->
        @if($product->specifications && count($product->specifications) > 0)
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 lg:p-12 mb-10">
                <h3 class="text-2xl font-extrabold text-slate-900 mb-6">Technical Specifications</h3>
                <div class="overflow-hidden ring-1 ring-slate-200 rounded-lg">
                    <table class="min-w-full divide-y divide-slate-200">
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach($product->specifications as $key => $value)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <th scope="row" class="py-4 pl-4 pr-3 text-sm font-bold text-slate-900 sm:pl-6 bg-slate-50/50 w-1/3">{{ $key }}</th>
                                    <td class="py-4 pl-4 pr-3 text-sm text-slate-700 sm:pl-6">{{ is_array($value) ? implode(', ', $value) : $value }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
        
    </article>
</main>
@endsection
