<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ClicBits Admin Dashboard</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="h-full font-sans antialiased text-slate-800">
    <div class="min-h-full flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-slate-900 border-r border-slate-800 flex flex-col hidden md:flex h-screen sticky top-0">
            <div class="h-16 flex items-center px-6 border-b border-slate-800 bg-slate-900/50">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 group">
                    <div class="bg-rose-600 text-white rounded p-1.5 shadow-sm group-hover:bg-rose-500 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <span class="text-xl font-bold text-white tracking-tight">ClicBits HQ</span>
                </a>
            </div>
            
            <div class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2.5 text-sm font-bold tracking-wide rounded-lg {{ request()->routeIs('admin.dashboard') ? 'text-white bg-rose-600 shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800 transition' }} group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-400 group-hover:text-white transition' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    Dashboard
                </a>
                <a href="{{ route('admin.profile.edit') }}" class="flex items-center px-4 py-2.5 text-sm font-bold tracking-wide rounded-lg {{ request()->routeIs('admin.profile.*') ? 'text-white bg-rose-600 shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800 transition' }} group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.profile.*') ? 'text-white' : 'text-slate-400 group-hover:text-white transition' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    My Profile
                </a>
                <a href="{{ route('admin.categories.index') }}" class="flex items-center px-4 py-2.5 text-sm font-bold tracking-wide rounded-lg {{ request()->routeIs('admin.categories.*') ? 'text-white bg-rose-600 shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800 transition' }} group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.categories.*') ? 'text-white' : 'text-slate-400 group-hover:text-white transition' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    Categories
                </a>
                <a href="{{ route('admin.products.index') }}" class="flex items-center px-4 py-2.5 text-sm font-bold tracking-wide rounded-lg {{ request()->routeIs('admin.products.*') ? 'text-white bg-rose-600 shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800 transition' }} group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.products.*') ? 'text-white' : 'text-slate-400 group-hover:text-white transition' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    Products & Catalog
                </a>
                <a href="{{ route('admin.media.index') }}" class="flex items-center px-4 py-2.5 text-sm font-bold tracking-wide rounded-lg {{ request()->routeIs('admin.media.*') ? 'text-white bg-rose-600 shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800 transition' }} group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.media.*') ? 'text-white' : 'text-slate-400 group-hover:text-white transition' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    Media Library
                </a>
                <a href="#" class="flex items-center px-4 py-2.5 text-sm font-bold tracking-wide rounded-lg text-slate-300 hover:text-white hover:bg-slate-800 transition group">
                    <svg class="w-5 h-5 mr-3 text-slate-400 group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    Posts Center
                </a>
                    Affiliate Links
                </a>

                @can('manage-team')
                <a href="{{ route('admin.team.index') }}" class="flex items-center px-4 py-2.5 text-sm font-bold tracking-wide rounded-lg {{ request()->routeIs('admin.team.*') ? 'text-white bg-rose-600 shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800 transition' }} group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.team.*') ? 'text-white' : 'text-slate-400 group-hover:text-white transition' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    Team Management
                </a>
                @endcan
                
                <h3 class="px-5 mt-8 mb-3 text-[11px] font-black text-slate-500 uppercase tracking-widest">Advanced Setup</h3>
                <a href="#" class="flex items-center px-4 py-2 text-sm font-bold tracking-wide rounded-lg text-slate-300 hover:text-white hover:bg-slate-800 transition">
                    <svg class="w-5 h-5 mr-3 text-slate-400 group-hover:text-rose-400 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    SEO & Meta Hub
                </a>
                @can('access-settings')
                <a href="{{ route('admin.settings.ai') }}" class="flex items-center px-4 py-2 text-sm font-bold tracking-wide rounded-lg {{ request()->routeIs('admin.settings.ai') ? 'text-white bg-rose-600 shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800 transition' }} group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.settings.ai') ? 'text-white' : 'text-slate-400 group-hover:text-indigo-400 transition' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    AI Content Engine
                </a>
                <a href="{{ route('admin.settings.platform') }}" class="flex items-center px-4 py-2 text-sm font-bold tracking-wide rounded-lg {{ request()->routeIs('admin.settings.platform') ? 'text-white bg-rose-600 shadow-sm' : 'text-slate-300 hover:text-white hover:bg-slate-800 transition' }} group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.settings.platform') ? 'text-white' : 'text-slate-400 group-hover:text-slate-100 transition' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Platform Settings
                </a>
                @endcan
            </div>
            
            <div class="p-4 border-t border-slate-800">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center w-full px-4 py-2.5 text-sm font-bold text-slate-400 rounded-lg hover:bg-slate-800 hover:text-white transition">
                        <svg class="w-5 h-5 mr-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Secure Log Out
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0 bg-slate-50">
            <!-- Topbar -->
            <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 sm:px-6 lg:px-8 shadow-sm z-10">
                <h1 class="text-xl font-extrabold text-slate-800 tracking-tight">@yield('title', 'Dashboard')</h1>
                <div class="flex items-center gap-4 border-l border-slate-100 pl-4">
                    <div class="flex flex-col text-right">
                        <span class="text-sm text-slate-700 font-bold leading-tight">{{ optional(Auth::user())->name ?? 'Admin User' }}</span>
                        <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">
                            {{ optional(Auth::user())->role === 'admin' ? 'Site Administrator' : 'Content Editor' }}
                        </span>
                    </div>
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold text-white shadow-inner bg-gradient-to-br from-rose-500 to-rose-600">
                        {{ substr(optional(Auth::user())->name ?? 'A', 0, 1) }}
                    </div>
                </div>
            </header>
            
            <main class="flex-1 p-4 sm:p-6 lg:p-8 overflow-y-auto w-full max-w-7xl mx-auto">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
