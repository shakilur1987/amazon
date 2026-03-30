<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ClicBits - @yield('title', 'Smart Reviews for the American Home')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-50 text-slate-900 font-sans antialiased selection:bg-rose-500 selection:text-white flex flex-col min-h-screen">
    <!-- Navbar -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                <div class="bg-rose-600 text-white rounded-lg p-1.5 shadow-sm group-hover:bg-rose-700 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <span class="text-xl font-bold tracking-tight text-slate-800">ClicBits</span>
            </a>
            <nav class="hidden md:flex flex-1 justify-center space-x-8">
                @foreach(\App\Models\Category::take(5)->get() as $navCategory)
                    <a href="#" class="text-sm font-medium text-slate-600 hover:text-rose-600 transition">{{ $navCategory->name }}</a>
                @endforeach
            </nav>
            <div class="flex items-center w-[120px] justify-end">
                <button class="p-2 text-slate-400 hover:text-slate-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>
            </div>
        </div>
    </header>

    <main class="flex-grow flex flex-col">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-400 py-12 border-t border-slate-800 mt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col items-center">
            <div class="flex items-center gap-2 mb-6 opacity-50 grayscale hover:grayscale-0 hover:opacity-100 transition duration-300">
                <div class="bg-rose-600 text-white rounded-lg p-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <span class="text-lg font-bold text-white tracking-tight">ClicBits</span>
            </div>
            <p class="mb-4 text-center text-sm max-w-2xl">
                As an Amazon Associate, I earn from qualifying purchases.
            </p>
            <p class="text-xs text-slate-600">&copy; {{ date('Y') }} ClicBits Media. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
