@extends('admin.layouts.app')
@section('title', (isset($product) ? 'Edit' : 'Create') . ' Product')

@push('head')
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
    <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
@endpush

@section('content')
    <div x-data="productForm()" @keydown.escape.window="showAiModal = false" class="mb-6 relative">

        <!-- [SELF-CONTAINED] URL-ONLY AI Scraper Modal -->
        <div x-show="showAiModal" id="ai-scraper-modal"
            class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
            style="display: none;" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0">

            <div @click.away="showAiModal = false"
                class="bg-white rounded-3xl shadow-2xl border border-slate-200 w-full max-w-lg overflow-hidden transform transition-all">
                <div class="p-8">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <div class="bg-indigo-100 p-2.5 rounded-2xl text-indigo-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-black text-slate-900">AI Magic Scraper</h3>
                        </div>
                        <button @click="showAiModal = false" class="text-slate-400 hover:text-slate-600 transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <p class="text-slate-600 text-sm mb-6 leading-relaxed">
                        Paste the Amazon/Product URL below. Our AI will scrape the page content, generate a review, and download the media automatically.
                    </p>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2">Product URL</label>
                            <input type="url" id="ai_url" placeholder="https://www.amazon.com/dp/..."
                                class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:bg-white focus:border-indigo-500 outline-none transition text-sm font-medium">
                        </div>

                        <button type="button" id="generate-ai-btn"
                            class="w-full bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white font-black py-4 rounded-2xl shadow-xl shadow-indigo-100 transition-all flex justify-center items-center gap-2">
                            <span>Start Magic Scraper</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-6">
            <a href="{{ route('admin.products.index') }}"
                class="text-sm font-bold text-slate-500 hover:text-slate-800 flex items-center gap-1 mb-2">
                &larr; Back to Catalog
            </a>
            <h2 class="text-2xl font-bold text-slate-900">
                {{ isset($product) ? 'Edit Product: ' . $product->name : 'Add New Product' }}</h2>
        </div>

        <form id="productMainForm"
            action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}"
            method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @if(isset($product)) @method('PUT') @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Details -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8">
                        <h3 class="text-lg font-bold text-slate-800 mb-4 border-b border-slate-100 pb-2">Basic Info</h3>
                        <div class="space-y-4">
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="block text-sm font-bold text-slate-700">Product Name *</label>
                                    <button type="button" @click="showAiModal = true"
                                        class="text-[10px] font-black uppercase tracking-widest text-indigo-600 hover:text-indigo-800 transition-all flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                        </svg>
                                        Magic Scraper
                                    </button>
                                </div>
                                <input type="text" name="name" id="product_name"
                                    value="{{ old('name', $product->name ?? '') }}" required
                                    class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-rose-500 outline-none transition">
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 mb-1">Brand</label>
                                    <input type="text" name="brand" id="brand" value="{{ old('brand', $product->brand ?? '') }}"
                                        class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none transition uppercase text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 mb-1">ASIN</label>
                                    <input type="text" name="asin" id="asin" value="{{ old('asin', $product->asin ?? '') }}"
                                        class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none transition uppercase text-sm font-mono">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-1">Product Source URL (Amazon)</label>
                                <input type="url" name="amazon_url" id="amazon_url"
                                    value="{{ old('amazon_url', $product->amazon_url ?? '') }}"
                                    class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-rose-500 outline-none transition font-mono text-xs">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-1">Short Description</label>
                                <textarea name="short_description" id="short_description" rows="2"
                                    class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg outline-none transition text-sm">{{ old('short_description', $product->short_description ?? '') }}</textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-1">Expert Review (Full Content)</label>
                                <input id="full_description" type="hidden" name="full_description"
                                    value="{{ old('full_description', $product->full_description ?? '') }}">
                                <trix-editor input="full_description"
                                    class="trix-content bg-white border border-slate-200 rounded-lg py-2 px-4 outline-none transition min-h-[300px]"></trix-editor>
                            </div>
                        </div>
                    </div>

                    <!-- Dynamic Lists -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <div class="flex items-center justify-between mb-2">
                                    <label class="block text-sm font-bold text-slate-700 uppercase tracking-widest text-[10px]">Key Features</label>
                                    <button type="button" @click="addArrField('features-container', 'key_features[]')"
                                        class="text-[10px] font-bold text-indigo-600">+ Add</button>
                                </div>
                                <div id="features-container" class="space-y-2">
                                    @foreach(old('key_features', $product->key_features ?? ['']) as $val)
                                        <div class="flex gap-2">
                                            <input type="text" name="key_features[]" value="{{ $val }}" class="flex-1 px-3 py-1.5 text-sm bg-slate-50 border border-slate-200 rounded-md">
                                            <button type="button" onclick="this.parentElement.remove()" class="text-slate-400">&times;</button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-emerald-600 mb-2 text-[10px]">PROS</label>
                                <div id="pros-container" class="space-y-2">
                                    @foreach(old('pros', $product->pros ?? ['']) as $val)
                                        <div class="flex gap-2">
                                            <input type="text" name="pros[]" value="{{ $val }}" class="flex-1 px-3 py-1.5 text-sm bg-emerald-50 border border-emerald-100 rounded-md">
                                            <button type="button" onclick="this.parentElement.remove()" class="text-slate-400">&times;</button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-rose-600 mb-2 text-[10px]">CONS</label>
                                <div id="cons-container" class="space-y-2">
                                    @foreach(old('cons', $product->cons ?? ['']) as $val)
                                        <div class="flex gap-2">
                                            <input type="text" name="cons[]" value="{{ $val }}" class="flex-1 px-3 py-1.5 text-sm bg-rose-50 border border-rose-100 rounded-md">
                                            <button type="button" onclick="this.parentElement.remove()" class="text-slate-400">&times;</button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="mt-6 pt-4 border-t border-slate-100">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Final Verdict</label>
                            <textarea name="verdict" id="verdict" rows="2" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm">{{ old('verdict', $product->verdict ?? '') }}</textarea>
                        </div>
                    </div>

                    <!-- Product Gallery -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8">
                        <div class="flex items-center justify-between mb-4 border-b border-slate-100 pb-2">
                            <h3 class="text-lg font-bold text-slate-800">Product Gallery</h3>
                            <button type="button" @click="openMediaModal('gallery')" class="text-xs bg-slate-900 text-white font-bold py-1.5 px-3 rounded hover:bg-slate-800 transition">+ Add Images</button>
                        </div>
                        <div id="gallery_container" class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-5 gap-4 min-h-[100px] bg-slate-50 p-4 rounded-xl border-2 border-dashed border-slate-200" x-ref="gallerySortable">
                            <template x-for="(img, index) in gallery" :key="img.id">
                                <div class="relative aspect-square group bg-white rounded-lg shadow-sm border border-slate-200 overflow-hidden cursor-move">
                                    <img :src="img.url" class="w-full h-full object-cover">
                                    <input type="hidden" name="gallery_ids[]" :value="img.id">
                                    <button type="button" @click="removeFromGallery(index)" class="absolute top-1 right-1 bg-rose-600 text-white rounded-full p-1 opacity-0 group-hover:opacity-100">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-width="3" stroke="currentColor"></path></svg>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Settings Sidebar -->
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8">
                        <h3 class="text-lg font-bold text-slate-800 mb-4 border-b border-slate-100 pb-2">Image Info</h3>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Featured Image</label>
                        <input type="hidden" name="featured_image_id" id="featured_image_id" value="{{ old('featured_image_id', $product->featured_image_id ?? '') }}">
                        <div id="img_preview_container" class="mb-4 aspect-video bg-slate-50 rounded-xl border-2 border-dashed border-slate-200 overflow-hidden flex flex-col items-center justify-center {{ (isset($product) && $product->featuredImage) ? '' : '' }}">
                            @if(isset($product) && $product->featuredImage)
                                <img id="img_preview" src="{{ asset('storage/' . $product->featuredImage->path) }}" class="max-w-full max-h-full object-contain mix-blend-multiply">
                            @else
                                <div id="img_placeholder" class="flex flex-col items-center justify-center text-slate-400 p-6 text-center">
                                    <svg class="w-12 h-12 mb-2 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <p class="text-[10px] font-black uppercase tracking-widest">No Image Selected</p>
                                    <p class="text-[8px] font-medium mt-1 leading-tight opacity-60">Upload a custom AI image to satisfy Amazon compliance</p>
                                </div>
                                <img id="img_preview" src="" class="max-w-full max-h-full object-contain mix-blend-multiply hidden">
                            @endif
                        </div>
                        <button type="button" @click="openMediaModal('featured')" class="w-full bg-slate-900 text-white font-bold py-2 rounded-lg text-sm transition transition hover:bg-slate-800 uppercase tracking-widest text-[10px]">Select Image</button>

                        <div class="mt-6 pt-6 border-t border-slate-100">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-indigo-600 mb-2">AI Image Generation Prompt</label>
                            <textarea name="image_prompt" id="image_prompt" rows="4" 
                                placeholder="The AI result will appear here..."
                                class="w-full px-4 py-3 bg-indigo-50/30 border border-indigo-100 rounded-xl text-xs font-medium text-slate-700 outline-none focus:border-indigo-300 transition">{{ old('image_prompt', $product->image_prompt ?? '') }}</textarea>
                            <p class="mt-2 text-[9px] text-slate-400 leading-tight">Copy this prompt into Midjourney or DALL-E to generate a safe, unique image for this product.</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Product Rating</label>
                        <input type="number" step="0.1" name="rating" value="{{ old('rating', $product->rating ?? '') }}" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg font-mono">
                        <div class="mt-4 flex items-center">
                            <input type="checkbox" name="is_fba" value="1" {{ old('is_fba', $product->is_fba ?? false) ? 'checked' : '' }} class="w-4 h-4 rounded text-rose-600">
                            <span class="ml-2 text-sm font-bold text-slate-700">Internal FBA Stock</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3">
                        <button type="submit" name="status" value="published" class="w-full bg-rose-600 hover:bg-rose-700 text-white font-black py-4 rounded-2xl shadow-xl transition-all uppercase tracking-widest text-sm">Update Product</button>
                        <button type="submit" name="status" value="draft" class="w-full bg-slate-800 hover:bg-slate-900 text-white font-black py-4 rounded-2xl transition-all text-sm uppercase">Save Draft</button>
                    </div>
                </div>
            </div>
        </form>

        <!-- [SELF-CONTAINED] Master Media Modal Popup -->
        <div id="media_modal" class="fixed inset-0 bg-slate-900/60 hidden flex items-center justify-center z-[70] p-4 font-sans backdrop-blur-sm">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl h-[85vh] flex flex-col overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 flex justify-between items-center bg-slate-50">
                    <h3 class="text-xl font-bold text-slate-900 uppercase tracking-widest text-sm">Media Engine <span class="text-[10px] font-normal text-slate-500 ml-2" x-text="selectMode === 'gallery' ? '(Multi-Select)' : '(Single Select)'"></span></h3>
                    <button type="button" @click="closeMediaModal()" class="text-slate-400 hover:text-slate-900 transition font-black text-2xl">&times;</button>
                </div>
                
                <div class="px-6 py-4 border-b border-slate-100 bg-white flex justify-between items-center">
                    <div class="flex items-center gap-4">
                        <p class="text-[10px] font-black uppercase text-slate-400 tracking-wider" x-show="selectMode === 'featured'">Select featured image</p>
                        <p class="text-[10px] font-black uppercase text-rose-600 tracking-wider" x-show="selectMode === 'gallery'" x-text="`Selected: ${tempSelection.length}`"></p>
                    </div>
                    <div class="shrink-0 flex items-center gap-3">
                        <span id="modal_upload_progress" class="text-[10px] font-black text-rose-600 hidden animate-pulse uppercase">Uploading...</span>
                        <input type="file" id="modal_upload_input" class="hidden" accept="image/*" multiple @change="handleModalUpload($event.target.files)">
                        <button type="button" onclick="document.getElementById('modal_upload_input').click()" class="bg-slate-900 text-white font-black py-2 px-4 rounded-lg shadow text-[10px] uppercase transition hover:bg-slate-800">
                             Upload New Image
                        </button>
                    </div>
                </div>

                <div class="p-6 flex-1 overflow-y-auto bg-slate-50" id="media_modal_grid">
                    <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 gap-4" id="media_api_grid">
                         <!-- Dynamically populated -->
                    </div>
                </div>
                
                <div class="px-6 py-4 border-t border-slate-200 bg-white flex justify-end gap-3">
                    <button type="button" @click="closeMediaModal()" class="px-6 py-2 text-xs font-black uppercase text-slate-600 hover:bg-slate-100 rounded-lg transition">Cancel</button>
                    <button type="button" x-show="selectMode === 'gallery'" @click="applyGallerySelection()" class="px-8 py-2 text-xs font-black uppercase bg-rose-600 text-white rounded-lg shadow-lg hover:bg-rose-700 transition">Insert Gallery</button>
                </div>
            </div>
        </div>
    </div>

    <!-- [SELF-CONTAINED] Master Script Manager -->
    <script>
        let alpineComponent;

        function productForm() {
            return {
                showAiModal: false,
                selectMode: 'featured',
                tempSelection: [],
                gallery: {!! json_encode(isset($product) ? $product->gallery->map(fn($m) => ['id' => $m->id, 'url' => asset('storage/' . $m->path)]) : []) !!},
                
                init() { 
                    alpineComponent = this; 
                    this.$nextTick(() => { this.initSortable(); });
                },

                initSortable() {
                    const el = this.$refs.gallerySortable;
                    if (el) { Sortable.create(el, { animation: 150, ghostClass: 'bg-rose-50' }); }
                },

                addArrField(cid, name) {
                    const container = document.getElementById(cid);
                    const div = document.createElement('div');
                    div.className = "flex gap-2";
                    div.innerHTML = `<input type="text" name="${name}" class="flex-1 px-3 py-1.5 text-sm bg-slate-50 border border-slate-200 rounded-md shadow-sm">
                                     <button type="button" onclick="this.parentElement.remove()" class="text-slate-400 hover:text-rose-600 font-bold">&times;</button>`;
                    container.appendChild(div);
                },

                populateArray(cid, name, values) {
                    const container = document.getElementById(cid);
                    container.innerHTML = '';
                    values.forEach(v => {
                        const div = document.createElement('div');
                        div.className = "flex gap-2";
                        div.innerHTML = `<input type="text" name="${name}" value="${v}" class="flex-1 px-3 py-1.5 text-sm bg-slate-50 border border-slate-200 rounded-md">
                                             <button type="button" onclick="this.parentElement.remove()" class="text-slate-400 font-bold">&times;</button>`;
                        container.appendChild(div);
                    });
                },

                // Media Manager Logic
                openMediaModal(mode) {
                    this.selectMode = mode;
                    this.tempSelection = [];
                    document.getElementById('media_modal').classList.remove('hidden');
                    this.loadMedia();
                },

                closeMediaModal() {
                    document.getElementById('media_modal').classList.add('hidden');
                },

                async loadMedia() {
                    const grid = document.getElementById('media_api_grid');
                    grid.innerHTML = '<div class="col-span-full py-10 text-center text-[10px] font-black uppercase text-slate-400">Syncing Media Library...</div>';
                    try {
                        const res = await fetch('{{ route("admin.media.api.index") }}');
                        const data = await res.json();
                        grid.innerHTML = '';
                        data.forEach(item => {
                            const url = '{{ asset("storage/") }}/' + item.path;
                            const card = document.createElement('div');
                            card.className = "cursor-pointer bg-white rounded-xl border border-slate-200 overflow-hidden hover:border-rose-500 transition group relative aspect-square shadow-sm";
                            card.innerHTML = `
                                <img src="${url}" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-rose-600/10 opacity-0 group-hover:opacity-100 transition flex items-center justify-center selection-overlay"></div>
                            `;
                            card.onclick = () => this.handleMediaClick(item.id, url, card);
                            grid.appendChild(card);
                        });
                    } catch(err) { grid.innerHTML = '<div class="col-span-full text-center text-rose-600 text-[10px] uppercase font-bold">Failed to sync library.</div>'; }
                },

                handleMediaClick(id, url, el) {
                    if (this.selectMode === 'featured') {
                        document.getElementById('featured_image_id').value = id;
                        this.updatePreview(url);
                        this.closeMediaModal();
                    } else {
                        const idx = this.tempSelection.findIndex(i => i.id === id);
                        if (idx === -1) {
                            this.tempSelection.push({id, url});
                            el.classList.add('ring-4', 'ring-rose-500', 'border-rose-500');
                        } else {
                            this.tempSelection.splice(idx, 1);
                            el.classList.remove('ring-4', 'ring-rose-500', 'border-rose-500');
                        }
                    }
                },

                applyGallerySelection() {
                    this.tempSelection.forEach(item => {
                        if (!this.gallery.find(g => g.id === item.id)) this.gallery.push(item);
                    });
                    this.closeMediaModal();
                },

                removeFromGallery(index) { this.gallery.splice(index, 1); },

                updatePreview(url) {
                    const img = document.getElementById('img_preview');
                    const placeholder = document.getElementById('img_placeholder');
                    const box = document.getElementById('img_preview_container');
                    
                    if (img) {
                        img.src = url;
                        img.classList.remove('hidden');
                    }
                    if (placeholder) placeholder.classList.add('hidden');
                },

                async handleModalUpload(files) {
                    const progress = document.getElementById('modal_upload_progress');
                    progress.classList.remove('hidden');
                    const token = '{{ csrf_token() }}';
                    for (const file of files) {
                        const formData = new FormData();
                        formData.append('file', file);
                        try {
                            const res = await fetch('{{ route("admin.media.store") }}', {
                                method: 'POST',
                                headers: { 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest' },
                                body: formData
                            });
                            const json = await res.json();
                            if(json.success) {
                                if (this.selectMode === 'featured') {
                                    document.getElementById('featured_image_id').value = json.media.id;
                                    this.updatePreview(json.path);
                                    this.closeMediaModal();
                                    break;
                                } else { this.tempSelection.push({ id: json.media.id, url: json.path }); }
                            }
                        } catch(err) { console.error('Upload Error:', err); }
                    }
                    if (this.selectMode === 'gallery') this.loadMedia();
                    progress.classList.add('hidden');
                }
            }
        }

        // Vanilla AI Scraper Engine
        document.addEventListener('DOMContentLoaded', function () {
            const generateBtn = document.getElementById('generate-ai-btn');
            const urlInput = document.getElementById('ai_url');
            if (generateBtn) {
                generateBtn.addEventListener('click', async function () {
                    console.log('Button Clicked! Initializing Scraper...');
                    const url = urlInput.value;
                    const apiEndpoint = '{{ route("admin.products.ai-generate") }}';
                    if (!url) return alert('Enter a Product URL');

                    generateBtn.disabled = true;
                    generateBtn.innerText = 'Scraping...';

                    try {
                        const res = await fetch(apiEndpoint, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify({ url })
                        });
                        const json = await res.json();
                        if (json.success) {
                            const d = json.data;
                            document.getElementById('product_name').value = d.title;
                            document.getElementById('amazon_url').value = json.amazon_url;
                            document.getElementById('asin').value = json.asin || '';
                            document.getElementById('short_description').value = d.short_description;
                            document.getElementById('verdict').value = d.verdict;
                            document.getElementById('image_prompt').value = d.image_prompt || '';

                            const trix = document.querySelector('trix-editor');
                            if (trix) trix.editor.loadHTML(d.full_description);

                            if (alpineComponent) {
                                alpineComponent.populateArray('features-container', 'key_features[]', d.features);
                                alpineComponent.populateArray('pros-container', 'pros[]', d.pros);
                                alpineComponent.populateArray('cons-container', 'cons[]', d.cons);
                                alpineComponent.showAiModal = false;
                            }
                            urlInput.value = '';
                        } else { alert('AI Error: ' + json.message); }
                    } catch (err) { alert('System offline.'); } 
                    finally { generateBtn.disabled = false; generateBtn.innerText = 'Start Magic Scraper'; }
                });
            }
        });
    </script>
@endsection