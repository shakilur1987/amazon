@extends('admin.layouts.app')
@section('title', 'Dashboard Overview')

@section('content')
    <div class="mb-8">
        <h2 class="text-3xl font-extrabold text-slate-900">Welcome back, {{ explode(' ', Auth::user()->name)[0] }}!</h2>
        <p class="text-slate-500 mt-2 font-medium text-lg">Here is the performance overview for ClicBits USA.</p>
    </div>

    <!-- Widgets Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <!-- Widget 1: Total Posts -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md hover:border-blue-200 transition-all group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1 group-hover:text-blue-500 transition-colors">Total Posts</p>
                    <p class="text-4xl font-black text-slate-900">{{ $totalPosts }}</p>
                </div>
                <div class="w-14 h-14 bg-blue-50 flex items-center justify-center rounded-xl group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H14"></path></svg>
                </div>
            </div>
            <p class="mt-4 text-sm font-medium text-slate-500">Active Reviews & Guides</p>
        </div>

        <!-- Widget 2: Total Products -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md hover:border-rose-200 transition-all group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1 group-hover:text-rose-500 transition-colors">Total Products</p>
                    <p class="text-4xl font-black text-slate-900">{{ $totalProducts }}</p>
                </div>
                <div class="w-14 h-14 bg-rose-50 flex items-center justify-center rounded-xl group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
            </div>
            <p class="mt-4 text-sm font-medium text-slate-500">Inventory localized in Imperial Units</p>
        </div>

        <!-- Widget 3: Affiliate Clicks -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md hover:border-emerald-200 transition-all group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1 group-hover:text-emerald-500 transition-colors">Outbound Clicks</p>
                    <p class="text-4xl font-black text-slate-900">{{ $totalClicks }}</p>
                </div>
                <div class="w-14 h-14 bg-emerald-50 flex items-center justify-center rounded-xl group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                </div>
            </div>
            <p class="mt-4 text-sm font-bold text-emerald-500">&uarr; Redirect System Pending</p>
        </div>
        
        <!-- Widget 4: Alerts -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">System Status</p>
                    <p class="text-2xl font-black text-emerald-500 flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-emerald-500 shrink-0 inline-block animate-pulse"></span>
                        Operational
                    </p>
                </div>
            </div>
            <p class="mt-4 text-sm font-medium text-slate-500">All North American servers secure</p>
        </div>
    </div>

    <!-- Latest Drafts Table -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mb-12">
        <div class="px-6 py-5 border-b border-slate-200 bg-white flex justify-between items-center">
            <h3 class="text-lg font-bold text-slate-900">Latest Drafts & Need Attention</h3>
            <button class="text-sm font-bold text-rose-600 hover:text-rose-700">View All &rarr;</button>
        </div>
        
        @if($latestDrafts->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full whitespace-nowrap">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Review Title</th>
                            <th class="px-6 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Created Date (US)</th>
                            <th class="px-6 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-right text-xs font-black text-slate-500 uppercase tracking-wider">Quick Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($latestDrafts as $draft)
                        <tr class="hover:bg-slate-50 transition-colors group">
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-slate-900">{{ Str::limit($draft->title, 50) }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-slate-500 group-hover:text-slate-800 transition-colors">{{ $draft->created_at->format('m/d/Y h:i A') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 inline-flex text-xs font-bold rounded-md bg-amber-100 text-amber-800 uppercase tracking-wide border border-amber-200">
                                    {{ $draft->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="#" class="inline-flex items-center text-sm font-bold text-rose-600 hover:text-rose-800 bg-rose-50 hover:bg-rose-100 rounded-lg px-3 py-1.5 transition">
                                    Edit Review
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-16 text-center flex flex-col items-center justify-center">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <p class="text-slate-800 font-bold text-xl mb-1">No pending drafts found.</p>
                <p class="text-slate-500 font-medium">All reviews are published and currently generating traffic!</p>
            </div>
        @endif
    </div>
@endsection
