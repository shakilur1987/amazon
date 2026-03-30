@extends('admin.layouts.app')
@section('title', 'Product Catalog')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Products Catalog</h2>
            <p class="text-slate-500 text-sm mt-1">Manage affiliate items, FBA inventory, and reviews.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="bg-rose-600 hover:bg-rose-700 text-white font-bold py-2 px-4 rounded-lg shadow transition flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add Product
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-lg p-4 font-bold text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mb-8">
        <div class="p-4 border-b border-slate-200 bg-slate-50 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <form action="{{ route('admin.products.index') }}" method="GET" class="relative w-full md:w-96">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, brand, or ASIN..." 
                       class="w-full pl-10 pr-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none text-sm transition">
                <svg class="w-5 h-5 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </form>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Product Info</th>
                        <th class="px-6 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Brand / ASIN</th>
                        <th class="px-6 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Rating</th>
                        <th class="px-6 py-4 text-right text-xs font-black text-slate-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($products as $product)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($product->featuredImage)
                                    <img src="{{ asset('storage/' . $product->featuredImage->path) }}" alt="Image" class="w-10 h-10 object-cover rounded bg-white shadow-sm border border-slate-200">
                                @elseif($product->featured_image_url)
                                    <img src="{{ $product->featured_image_url }}" alt="Image" class="w-10 h-10 object-cover rounded bg-white shadow-sm border border-slate-200">
                                @else
                                    <div class="w-10 h-10 rounded bg-slate-100 flex items-center justify-center text-xl shadow-sm border border-slate-200">📦</div>
                                @endif
                                <div>
                                    <div class="text-sm font-bold text-slate-900 flex items-center gap-2">
                                        {{ Str::limit($product->name, 40) }}
                                        
                                        @if($product->status === 'draft')
                                            <span class="px-1.5 flex items-center text-[10px] font-bold rounded bg-slate-100 text-slate-600 uppercase">DRAFT</span>
                                        @endif

                                        @if($product->is_fba)
                                            <span class="px-1.5 flex items-center text-[10px] font-bold rounded bg-indigo-100 text-indigo-700 uppercase">FBA</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-slate-500 mt-0.5 truncate max-w-[200px]">{{ $product->slug }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-bold text-slate-900">{{ !empty($product->brand) ? $product->brand : '-' }}</div>
                            <div class="text-xs text-slate-500 mt-0.5 font-mono">{{ !empty($product->asin) ? $product->asin : 'No ASIN' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @if($product->rating)
                                <div class="flex items-center gap-1 text-sm font-bold text-slate-700">
                                    <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    {{ $product->rating }}
                                </div>
                            @else
                                <span class="text-xs text-slate-400 font-medium">No Rating</span>
                            @endif
                        </td>
                            <!-- Removed Static Price -->
                        <td class="px-6 py-4 text-right space-x-3">
                            <a href="{{ route('product.show', $product->slug) }}" target="_blank" class="text-sm font-bold text-slate-500 hover:text-slate-800 transition" title="View Frontend">
                                <svg class="w-5 h-5 inline-block -mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </a>
                            
                            <form action="{{ route('admin.products.toggle_status', $product) }}" method="POST" class="inline" title="Toggle Status">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-sm font-bold transition {{ $product->status === 'draft' ? 'text-emerald-500 hover:text-emerald-700' : 'text-amber-500 hover:text-amber-700' }}">
                                    {{ $product->status === 'draft' ? 'Publish' : 'Draft' }}
                                </button>
                            </form>
                            
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-sm font-bold text-blue-600 hover:text-blue-800 transition">Edit</a>
                            @can('delete-content')
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm font-bold text-rose-600 hover:text-rose-800 transition">Delete</button>
                            </form>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-500 font-medium">
                            No products found matching your criteria.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($products->hasPages())
        <div class="p-4 border-t border-slate-200 bg-white">
            {{ $products->links() }}
        </div>
        @endif
    </div>
@endsection
