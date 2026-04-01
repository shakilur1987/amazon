@extends('admin.layouts.app')
@section('title', 'Platform Settings (Remote Control)')

@section('content')
<div x-data="{ tab: 'general' }" class="pb-12">
    <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Platform Settings</h2>
            <p class="text-slate-500 text-sm mt-1">Control every visual and technical aspect of ClicBits without touching the code.</p>
        </div>
        <div class="flex items-center gap-3">
            <form action="{{ route('admin.settings.clear_cache') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center gap-2 px-4 py-2.5 bg-amber-50 text-amber-700 border border-amber-200 rounded-xl font-bold text-xs hover:bg-amber-100 transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    Clear Application Cache
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-8 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-2xl p-4 font-bold text-sm flex items-center gap-3 shadow-sm animate-in fade-in slide-in-from-top-4 duration-300">
            <div class="bg-emerald-500 text-white rounded-full p-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
            </div>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/60 border border-slate-200 overflow-hidden">
        <div class="flex flex-col lg:flex-row h-full min-h-[600px]">
            <!-- Sidebar Tabs -->
            <div class="w-full lg:w-72 bg-slate-50 border-r border-slate-200 p-6 space-y-2">
                <button @click="tab = 'general'" :class="tab === 'general' ? 'bg-rose-600 text-white shadow-lg shadow-rose-200' : 'text-slate-600 hover:bg-slate-200'" class="w-full flex items-center gap-3 px-4 py-3.5 rounded-2xl font-bold text-sm transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"></path></svg>
                    General Branding
                </button>
                <button @click="tab = 'affiliate'" :class="tab === 'affiliate' ? 'bg-rose-600 text-white shadow-lg shadow-rose-200' : 'text-slate-600 hover:bg-slate-200'" class="w-full flex items-center gap-3 px-4 py-3.5 rounded-2xl font-bold text-sm transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Affiliate & Compliance
                </button>
                <button @click="tab = 'seo'" :class="tab === 'seo' ? 'bg-rose-600 text-white shadow-lg shadow-rose-200' : 'text-slate-600 hover:bg-slate-200'" class="w-full flex items-center gap-3 px-4 py-3.5 rounded-2xl font-bold text-sm transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path></svg>
                    SEO & Tracking
                </button>
                <button @click="tab = 'social'" :class="tab === 'social' ? 'bg-rose-600 text-white shadow-lg shadow-rose-200' : 'text-slate-600 hover:bg-slate-200'" class="w-full flex items-center gap-3 px-4 py-3.5 rounded-2xl font-bold text-sm transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path></svg>
                    Social & Contact
                </button>
                <button @click="tab = 'performance'" :class="tab === 'performance' ? 'bg-rose-600 text-white shadow-lg shadow-rose-200' : 'text-slate-600 hover:bg-slate-200'" class="w-full flex items-center gap-3 px-4 py-3.5 rounded-2xl font-bold text-sm transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    Performance
                </button>
            </div>

            <!-- Tab Content -->
            <div class="flex-1 p-8 lg:p-12 overflow-y-auto">
                <form action="{{ route('admin.settings.platform.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- General Branding -->
                    <div x-show="tab === 'general'" x-cloak class="space-y-8 animate-in fade-in duration-500">
                        <h3 class="text-xl font-black text-slate-800 flex items-center gap-3">
                            General Branding
                            <div class="h-1 flex-1 bg-slate-100 rounded-full"></div>
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-1">
                                <label class="text-sm font-bold text-slate-700">Site Name</label>
                                <input type="text" name="site_name" value="{{ $settings['site_name'] ?? 'ClicBits' }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-rose-500 outline-none transition font-medium">
                            </div>
                            <div class="space-y-1">
                                <label class="text-sm font-bold text-slate-700">Site Tagline</label>
                                <input type="text" name="site_tagline" value="{{ $settings['site_tagline'] ?? '' }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-rose-500 outline-none transition font-medium">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            <div class="space-y-4">
                                <label class="text-sm font-bold text-slate-700">Logo (Light Version)</label>
                                <div class="bg-slate-100 rounded-2xl p-4 flex items-center justify-center min-h-[120px] border-2 border-dashed border-slate-300 overflow-hidden relative group">
                                    @if(isset($settings['logo_light']))
                                        <img src="{{ $settings['logo_light'] }}" class="max-h-16 object-contain group-hover:opacity-20 transition">
                                    @else
                                        <svg class="w-8 h-8 text-slate-400 group-hover:text-rose-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    @endif
                                    <input type="file" name="logo_light" class="absolute inset-0 opacity-0 cursor-pointer">
                                </div>
                                <p class="text-[10px] text-slate-400 font-bold uppercase text-center">Transparent PNG or SVG</p>
                            </div>

                            <div class="space-y-4">
                                <label class="text-sm font-bold text-slate-700">Logo (Dark Version)</label>
                                <div class="bg-slate-800 rounded-2xl p-4 flex items-center justify-center min-h-[120px] border-2 border-dashed border-slate-700 overflow-hidden relative group">
                                    @if(isset($settings['logo_dark']))
                                        <img src="{{ $settings['logo_dark'] }}" class="max-h-16 object-contain group-hover:opacity-20 transition">
                                    @else
                                        <svg class="w-8 h-8 text-slate-600 group-hover:text-rose-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    @endif
                                    <input type="file" name="logo_dark" class="absolute inset-0 opacity-0 cursor-pointer">
                                </div>
                                <p class="text-[10px] text-slate-400 font-bold uppercase text-center">For dark/night mode usage</p>
                            </div>

                            <div class="space-y-4">
                                <label class="text-sm font-bold text-slate-700">Favicon</label>
                                <div class="bg-slate-50 rounded-2xl p-4 flex items-center justify-center min-h-[120px] border-2 border-dashed border-slate-300 overflow-hidden relative group">
                                    @if(isset($settings['favicon']))
                                        <img src="{{ $settings['favicon'] }}" class="w-12 h-12 object-contain group-hover:opacity-20 transition">
                                    @else
                                        <svg class="w-8 h-8 text-slate-400 group-hover:text-rose-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    @endif
                                    <input type="file" name="favicon" class="absolute inset-0 opacity-0 cursor-pointer">
                                </div>
                                <p class="text-[10px] text-slate-400 font-bold uppercase text-center">ICO or PNG (64x64)</p>
                            </div>
                        </div>
                    </div>

                    <!-- Affiliate & Compliance -->
                    <div x-show="tab === 'affiliate'" x-cloak class="space-y-8 animate-in fade-in duration-500">
                        <h3 class="text-xl font-black text-slate-800 flex items-center gap-3">
                            Affiliate & Compliance
                            <div class="h-1 flex-1 bg-slate-100 rounded-full"></div>
                        </h3>

                        <div class="space-y-6">
                            <div class="space-y-1">
                                <label class="text-sm font-bold text-slate-700 uppercase tracking-wide">Amazon Associate ID</label>
                                <input type="text" name="amazon_associate_id" value="{{ $settings['amazon_associate_id'] ?? '' }}" placeholder="tag-20" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-rose-500 outline-none transition font-mono">
                            </div>

                            <div class="space-y-1">
                                <label class="text-sm font-bold text-slate-700 uppercase tracking-wide">Global Affiliate Disclosure (Footer)</label>
                                <textarea name="affiliate_disclosure" rows="4" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-rose-500 outline-none transition font-medium">{{ $settings['affiliate_disclosure'] ?? 'As an Amazon Associate, I earn from qualifying purchases.' }}</textarea>
                            </div>

                            <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl border border-slate-100">
                                <div class="flex items-center gap-3">
                                    <div class="bg-rose-100 text-rose-600 p-2 rounded-lg">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-slate-800">Display 'Check Price' Buttons</h4>
                                        <p class="text-xs text-slate-500">Enable or disable affiliate buttons site-wide instantly.</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="enable_check_price" {{ ($settings['enable_check_price'] ?? 'on') === 'on' ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-14 h-7 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-rose-600"></div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- SEO & Tracking -->
                    <div x-show="tab === 'seo'" x-cloak class="space-y-8 animate-in fade-in duration-500">
                        <h3 class="text-xl font-black text-slate-800 flex items-center gap-3">
                            SEO & Tracking
                            <div class="h-1 flex-1 bg-slate-100 rounded-full"></div>
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-1">
                                <label class="text-sm font-bold text-slate-700">Google Analytics ID</label>
                                <input type="text" name="google_analytics_id" value="{{ $settings['google_analytics_id'] ?? '' }}" placeholder="G-XXXXXXXXXX" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-rose-500 outline-none transition font-mono">
                            </div>
                            <div class="space-y-1">
                                <label class="text-sm font-bold text-slate-700">Facebook Pixel Code</label>
                                <input type="text" name="facebook_pixel_code" value="{{ $settings['facebook_pixel_code'] ?? '' }}" placeholder="XXXXXXXXXXXX" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-rose-500 outline-none transition font-mono">
                            </div>
                        </div>

                        <div class="space-y-6 bg-slate-50 p-6 rounded-3xl border border-slate-100">
                            <h4 class="text-sm font-black text-rose-600 uppercase tracking-widest">Homepage Defaults</h4>
                            <div class="space-y-4">
                                <div class="space-y-1">
                                    <label class="text-xs font-bold text-slate-500 uppercase">Default Meta Title</label>
                                    <input type="text" name="default_meta_title" value="{{ $settings['default_meta_title'] ?? '' }}" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-rose-500 outline-none transition">
                                </div>
                                <div class="space-y-1">
                                    <label class="text-xs font-bold text-slate-500 uppercase">Default Meta Description</label>
                                    <textarea name="default_meta_description" rows="3" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-rose-500 outline-none transition">{{ $settings['default_meta_description'] ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Social & Contact -->
                    <div x-show="tab === 'social'" x-cloak class="space-y-8 animate-in fade-in duration-500">
                        <h3 class="text-xl font-black text-slate-800 flex items-center gap-3">
                            Social & Contact
                            <div class="h-1 flex-1 bg-slate-100 rounded-full"></div>
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-1">
                                <label class="text-sm font-bold text-slate-700 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                    Facebook Profile URL
                                </label>
                                <input type="url" name="facebook_url" value="{{ $settings['facebook_url'] ?? '' }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-rose-500 outline-none transition">
                            </div>
                            <div class="space-y-1">
                                <label class="text-sm font-bold text-slate-700 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-red-600" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                                    YouTube Channel URL
                                </label>
                                <input type="url" name="youtube_url" value="{{ $settings['youtube_url'] ?? '' }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-rose-500 outline-none transition">
                            </div>
                            <div class="space-y-1">
                                <label class="text-sm font-bold text-slate-700 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-slate-900" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                                    Twitter / X URL
                                </label>
                                <input type="url" name="twitter_url" value="{{ $settings['twitter_url'] ?? '' }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-rose-500 outline-none transition">
                            </div>
                            <div class="space-y-1">
                                <label class="text-sm font-bold text-slate-700 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-pink-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zM18.406 5.594a1.44 1.44 0 110 2.88 1.44 1.44 0 010-2.88z"/></svg>
                                    Instagram URL
                                </label>
                                <input type="url" name="instagram_url" value="{{ $settings['instagram_url'] ?? '' }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-rose-500 outline-none transition">
                            </div>
                        </div>

                        <div class="space-y-1 pt-4">
                            <label class="text-sm font-bold text-slate-700">Official Contact Email</label>
                            <input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}" placeholder="contact@clicbits.com" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-rose-500 outline-none transition font-medium">
                        </div>
                    </div>

                    <!-- Performance -->
                    <div x-show="tab === 'performance'" x-cloak class="space-y-8 animate-in fade-in duration-500">
                        <h3 class="text-xl font-black text-slate-800 flex items-center gap-3">
                            Performance & System
                            <div class="h-1 flex-1 bg-slate-100 rounded-full"></div>
                        </h3>

                        <div class="space-y-6">
                            <div class="flex items-center justify-between p-6 bg-slate-900 rounded-3xl border border-slate-800 shadow-xl">
                                <div class="flex items-center gap-4">
                                    <div class="bg-amber-500/20 text-amber-500 p-3 rounded-2xl">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-white text-lg">Maintenance Mode</h4>
                                        <p class="text-xs text-slate-400">Put the site offline for visitors while you work. (Admins still have access).</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="maintenance_mode" {{ ($settings['maintenance_mode'] ?? 'off') === 'on' ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-16 h-8 bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[4px] after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-amber-500"></div>
                                </label>
                            </div>

                            <div class="p-6 bg-rose-50 rounded-3xl border border-rose-100">
                                <div class="flex items-start gap-4">
                                    <div class="bg-rose-100 text-rose-600 p-3 rounded-2xl">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-bold text-slate-800 text-lg">Cache Management</h4>
                                        <p class="text-sm text-slate-600 mt-1">If you make changes to templates or configurations and don't see them on the frontend, try clearing the cache.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Action -->
                    <div class="mt-12 pt-8 border-t border-slate-100 flex items-center justify-between">
                        <p class="text-xs text-slate-400 font-bold uppercase tracking-widest">Last Updated: {{ date('F j, Y') }}</p>
                        <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-black py-4 px-12 rounded-2xl shadow-xl shadow-rose-200 transition-all transform hover:-translate-y-1 active:scale-95 flex items-center gap-3">
                            <svg class="w-5 h-5 text-rose-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            Apply Hub Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
</style>
@endsection
