<!-- Search Widget -->
<div class="bg-white dark:bg-white/5 p-8 rounded-[2.5rem] border border-slate-200 dark:border-white/5 shadow-sm">
    <h3 class="text-xl font-black text-slate-900 dark:text-white uppercase tracking-tighter mb-6 font-display">Search Blog</h3>
    <form action="{{ route('blog.index') }}" method="GET" class="relative group">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Find articles..." 
               class="w-full bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl py-4 pl-12 pr-4 text-sm focus:ring-2 focus:ring-action transition-all dark:text-white placeholder:text-slate-400">
        <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-action transition"></i>
    </form>
</div>

<!-- Categories Widget -->
<div class="bg-white dark:bg-white/5 p-8 rounded-[2.5rem] border border-slate-200 dark:border-white/5 shadow-sm">
    <h3 class="text-xl font-black text-slate-900 dark:text-white uppercase tracking-tighter mb-6 font-display">Categories</h3>
    <div class="space-y-4">
        @foreach($categories as $category)
            <a href="{{ route('blog.index', ['category' => $category->slug]) }}" 
               class="flex items-center justify-between group p-1 {{ request('category') == $category->slug ? 'text-action' : 'text-slate-600 dark:text-slate-400' }}">
                <div class="flex items-center gap-3">
                    <div class="w-1.5 h-1.5 rounded-full {{ request('category') == $category->slug ? 'bg-action' : 'bg-slate-300 dark:bg-white/10' }}"></div>
                    <span class="text-sm font-bold uppercase tracking-widest group-hover:text-action transition">{{ $category->name }}</span>
                </div>
                <span class="text-[10px] font-black bg-slate-100 dark:bg-white/5 px-2.5 py-1 rounded-lg text-slate-400 group-hover:bg-action group-hover:text-white transition">
                    {{ $category->posts_count }}
                </span>
            </a>
        @endforeach
    </div>
</div>

<!-- Popular Posts Widget -->
<div class="bg-white dark:bg-white/5 p-8 rounded-[2.5rem] border border-slate-200 dark:border-white/5 shadow-sm">
    <h3 class="text-xl font-black text-slate-900 dark:text-white uppercase tracking-tighter mb-8 font-display">Popular Guides</h3>
    <div class="space-y-8">
        @foreach($popularPosts as $popPost)
            <a href="{{ route('blog.show', $popPost->slug) }}" class="flex gap-4 group">
                <div class="w-20 h-20 shrink-0 rounded-[1.2rem] overflow-hidden shadow-lg">
                    <img src="{{ $popPost->featured_image ?? 'https://source.unsplash.com/random/200x200?tech,' . $loop->index }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                </div>
                <div class="space-y-1.5 flex-1">
                    <h4 class="text-sm font-black text-slate-900 dark:text-white group-hover:text-action transition line-clamp-2 leading-tight">
                        {{ $popPost->title }}
                    </h4>
                    <div class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">
                        Published: {{ $popPost->published_at?->format('M d, Y') ?? $popPost->created_at->format('M d, Y') }}
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</div>

<!-- Amazon Native Widget Placeholder -->
<div class="bg-slate-900 p-10 rounded-[3rem] text-white space-y-6 relative overflow-hidden group">
    <div class="absolute -top-12 -right-12 w-40 h-40 bg-action/20 rounded-full blur-3xl group-hover:bg-action/40 transition duration-1000"></div>
    <div class="w-14 h-14 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center border border-white/10">
        <i class="fa-brands fa-amazon text-2xl text-action"></i>
    </div>
    <h3 class="text-2xl font-black uppercase tracking-tight leading-tight font-display">Save Big with Primary Picks</h3>
    <p class="text-sm text-slate-400 leading-relaxed font-medium">
        Shop our curated Amazon storefront for the building blocks of a smarter home.
    </p>
    <a href="#" class="block w-full py-4 bg-action hover:bg-action/90 text-white text-center font-black rounded-2xl uppercase tracking-widest text-[10px] transition shadow-lg shadow-action/30">
        Visit Storefront
    </a>
</div>
