<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: false }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $settings['site_name'] ?? 'ClicBits' }} - @yield('title', $settings['site_tagline'] ?? 'Smart Reviews for the American Home')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">

    @if(isset($settings['favicon']))
        <link rel="icon" type="image/x-icon" href="{{ $settings['favicon'] }}">
    @endif

    <!-- Preload Critical Hero Asset -->
    <link rel="preload" as="image" href="/images/watch_hero.webp" type="image/webp">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        [x-cloak] { display: none !important; }
        .font-display { font-family: 'Montserrat', sans-serif; }
        .font-sans { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 dark:bg-navy text-slate-900 dark:text-slate-100 font-sans antialiased selection:bg-action selection:text-white flex flex-col min-h-screen transition-colors duration-300">
    
    <!-- Modern Sticky Navbar -->
    <header 
        x-data="{ scrolled: false }" 
        @scroll.window="scrolled = (window.pageYOffset > 20)"
        class="sticky top-0 z-50 transition-all duration-300"
        :class="scrolled ? 'bg-white/80 dark:bg-navy/80 backdrop-blur-xl shadow-lg border-b border-slate-200/50 dark:border-white/5 py-2' : 'bg-transparent py-4'"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-8 h-16">
                
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2 group shrink-0">
                    <div class="bg-action text-white rounded-xl p-2 shadow-lg group-hover:scale-110 transition duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <span class="text-xl font-black tracking-tighter text-slate-800 dark:text-white uppercase italic font-display">
                        {{ $settings['site_name'] ?? 'ClicBits' }}
                    </span>
                </a>

                <!-- Centered Search Bar -->
                <div class="hidden md:flex flex-1 max-w-xl relative">
                    <input type="text" placeholder="Search expert reviews..." 
                           class="w-full bg-slate-100 dark:bg-white/5 border-none rounded-2xl py-3 pl-12 pr-4 text-sm focus:ring-2 focus:ring-action transition-all dark:text-white">
                    <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>

                <!-- Right Nav -->
                <div class="flex items-center gap-6 shrink-0">
                    <nav class="hidden md:flex items-center gap-8">
                        <a href="{{ route('home') }}" class="text-xs font-black text-slate-800 dark:text-white hover:text-gold transition uppercase tracking-widest">Home</a>
                        <a href="#" class="text-xs font-black text-slate-600 dark:text-slate-400 hover:text-gold transition uppercase tracking-widest">Best Picks</a>
                        <a href="#" class="text-xs font-black text-slate-600 dark:text-slate-400 hover:text-gold transition uppercase tracking-widest">Comparisons</a>
                        <a href="{{ route('reviews.index') }}" class="text-xs font-black text-slate-600 dark:text-slate-400 hover:text-gold transition uppercase tracking-widest">Reviews</a>
                        <a href="#" class="text-xs font-black text-slate-600 dark:text-slate-400 hover:text-gold transition uppercase tracking-widest">Buying Guide</a>
                    </nav>

                    <!-- Categories Dropdown -->
                    <div class="relative hidden lg:block" x-data="{ open: false }">
                        <button @click="open = !open" @click.away="open = false" class="flex items-center gap-2 text-sm font-bold text-slate-600 dark:text-slate-300 hover:text-action transition uppercase tracking-widest">
                            Categories
                            <svg class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="open" x-cloak x-transition class="absolute right-0 mt-4 w-64 bg-white dark:bg-slate-900 rounded-[2rem] shadow-2xl border border-slate-200 dark:border-white/10 p-4 grid gap-2 overflow-hidden">
                            @foreach(\App\Models\Category::all() as $navCat)
                                <a href="#" class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 dark:hover:bg-white/5 transition group">
                                    <i class="fa-solid {{ $navCat->icon }} text-action/50 group-hover:text-action transition"></i>
                                    <span class="text-sm font-bold text-slate-700 dark:text-slate-200">{{ $navCat->name }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- Dark Mode Toggle -->
                    <button @click="darkMode = !darkMode" class="p-3 bg-slate-100 dark:bg-white/5 rounded-2xl text-slate-600 dark:text-slate-300 hover:bg-action hover:text-white transition duration-300 shadow-sm border border-slate-200/50 dark:border-white/5">
                        <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                        <svg x-show="darkMode" class="w-5 h-5" x-cloak fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M16.242 16.242l.707.707M7.757 7.757l.707.707M12 8a4 4 0 100 8 4 4 0 000-8z"></path></svg>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white dark:bg-navy py-20 border-t border-slate-200 dark:border-white/5 mt-0 pb-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
                <div class="col-span-1 md:col-span-2">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 mb-6">
                        <div class="bg-action text-white rounded-lg p-1.5 shadow-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <span class="text-2xl font-black text-slate-800 dark:text-white tracking-tighter font-display uppercase italic">{{ $settings['site_name'] ?? 'ClicBits' }}</span>
                    </a>
                    <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed max-w-sm">
                        Expertly curated reviews and guides for the modern home. Quality gear shouldn't be a guessing game.
                    </p>
                </div>
                <div>
                    <h4 class="text-slate-900 dark:text-white font-bold mb-6 font-display uppercase tracking-widest text-xs">Categories</h4>
                    <ul class="space-y-4 text-sm">
                        @foreach(\App\Models\Category::take(4)->get() as $footCat)
                            <li><a href="#" class="text-slate-600 dark:text-slate-400 hover:text-action transition">{{ $footCat->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h4 class="text-slate-900 dark:text-white font-bold mb-6 font-display uppercase tracking-widest text-xs">Site Info</h4>
                    <div class="bg-slate-50 dark:bg-white/5 p-4 rounded-2xl border border-slate-200 dark:border-white/5">
                        <p class="text-[10px] text-slate-500 uppercase tracking-widest leading-loose">
                            As an Amazon Associate, {{ $settings['site_name'] ?? 'ClicBits' }} earns from qualifying purchases.
                        </p>
                    </div>
                </div>
            </div>
            <div class="pt-8 border-t border-slate-200 dark:border-white/5 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} {{ $settings['site_name'] ?? 'ClicBits' }} Media.</p>
                <div class="flex items-center gap-6">
                    <a href="#" class="hover:text-action transition">Privacy Policy</a>
                    <a href="#" class="hover:text-action transition">Editorial Policy</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Sticky Disclosure Overlay -->
    <div x-data="{ show: true }" x-show="show" x-cloak class="fixed bottom-0 left-0 w-full p-4 z-[100] md:hidden">
        <div class="bg-white/90 dark:bg-navy/90 backdrop-blur-md p-4 rounded-2xl shadow-2xl border border-slate-200 dark:border-white/5 flex items-center justify-between gap-4">
            <p class="text-[10px] font-bold text-slate-600 dark:text-slate-400 uppercase tracking-widest">
                Affiliate Disclosure: This site earns from qualifying purchases.
            </p>
            <button @click="show = false" class="bg-slate-100 dark:bg-white/10 p-2 rounded-lg text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    </div>

</body>
</html>
