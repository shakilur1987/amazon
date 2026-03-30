@extends('admin.layouts.app')

@section('title', 'Asset & Media Library')

@section('content')
<div x-data="mediaManager()" class="max-w-7xl mx-auto pb-24" @keydown.escape="closeSidebar()">
    
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Media Library</h2>
            <p class="text-slate-500 font-medium mt-1 tracking-tight italic">Secure server-side asset management with WebP optimization.</p>
        </div>
        <div class="flex items-center gap-3">
            <input type="file" id="media_upload_input" class="hidden" accept="image/*" multiple @change="handleFiles($event.target.files)">
            <button @click="document.getElementById('media_upload_input').click()" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-xl shadow-lg shadow-indigo-100 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
                <svg class="w-5 h-5 font-bold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                Upload New Assets
            </button>
        </div>
    </div>

    <!-- Dropzone Area -->
    <div 
        @dragover.prevent="isDragging = true" 
        @dragleave.prevent="isDragging = false" 
        @drop.prevent="isDragging = false; handleFiles($event.dataTransfer.files)"
        class="relative mb-10"
    >
        <div 
            :class="isDragging ? 'border-indigo-600 bg-indigo-50' : 'border-slate-200 bg-white hover:border-slate-300'"
            class="border-4 border-dashed rounded-3xl p-10 lg:p-14 transition-all duration-300 text-center flex flex-col items-center justify-center cursor-pointer shadow-sm"
            @click="document.getElementById('media_upload_input').click()"
        >
            <div class="w-16 h-16 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-600 mb-4 transition-transform group-hover:scale-110">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
            </div>
            <h3 class="text-xl font-black text-slate-800 uppercase tracking-tight">Drop files to Hard-Upload</h3>
            <p class="text-slate-400 font-bold mt-1 uppercase text-[10px] tracking-widest">Automatic WebP @ 80% Quality</p>
        </div>
    </div>

    <!-- Upload Progress -->
    <template x-if="uploads.length > 0">
        <div class="mb-10 bg-slate-900 rounded-3xl p-6 shadow-2xl border border-slate-800">
            <h3 class="text-sm font-black text-white uppercase tracking-widest mb-4 flex items-center justify-between">
                <span>Hard-Reset Processing Queue</span>
                <span x-text="`${activeUploads} uploads active`" class="bg-indigo-600 px-3 py-1 rounded-full text-[10px]"></span>
            </h3>
            <div class="space-y-3 max-h-60 overflow-y-auto pr-2 custom-scrollbar">
                <template x-for="u in uploads" :key="u.id">
                    <div class="p-4 bg-slate-800/50 rounded-2xl border border-slate-700/50 flex flex-col gap-2">
                        <div class="flex justify-between items-center">
                            <span class="text-xs font-bold text-slate-200 truncate pr-4" x-text="u.name"></span>
                            <span class="text-[10px] font-black uppercase text-indigo-400 tracking-tighter" x-text="u.status === 'done' ? 'Optimized' : (u.status === 'error' ? 'Failed' : u.progress + '%')"></span>
                        </div>
                        <div class="w-full bg-slate-700 rounded-full h-1.5 overflow-hidden">
                            <div class="h-full transition-all duration-300" 
                                 :class="u.status === 'error' ? 'bg-rose-500' : (u.status === 'done' ? 'bg-emerald-500' : 'bg-indigo-500')"
                                 :style="`width: ${u.progress}%`"
                            ></div>
                        </div>
                        <template x-if="u.error">
                            <p class="text-[10px] text-rose-400 font-bold uppercase mt-1" x-text="u.error"></p>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </template>

    <!-- Media Grid -->
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
        @foreach($media as $item)
        <div class="group bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:border-indigo-200 transition-all duration-300 transform hover:-translate-y-1">
            <div class="relative aspect-square bg-slate-100 flex items-center justify-center overflow-hidden">
                <img src="{{ asset('storage/' . $item->path) }}" alt="{{ $item->alt_text }}" 
                     loading="lazy"
                     class="w-full h-full object-cover transition-all duration-500 group-hover:scale-110">
                
                <!-- Quick Actions Overlay -->
                <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center gap-2 p-4">
                    <button @click="openSidebar({{ json_encode($item) }})" class="p-3 bg-white text-slate-900 rounded-xl shadow-lg hover:bg-slate-900 hover:text-white transition transform hover:scale-110" title="Edit Properties">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    </button>
                    <button onclick="copyToClipboard('{{ asset("storage/" . $item->path) }}')" class="p-3 bg-white text-slate-900 rounded-xl shadow-lg hover:bg-emerald-600 hover:text-white transition transform hover:scale-110" title="Copy Link">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                    </button>
                    @can('delete-content')
                    <form action="{{ route('admin.media.destroy', $item) }}" method="POST" onsubmit="return confirm('Hard-delete this asset from disk?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="p-3 bg-white text-rose-600 rounded-xl shadow-lg hover:bg-rose-600 hover:text-white transition transform hover:scale-110" title="Delete">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </form>
                    @endcan
                </div>
            </div>
            <div class="p-4 bg-white border-t border-slate-50">
                <p class="text-sm font-bold text-slate-800 truncate" title="{{ $item->filename }}">{{ $item->filename }}</p>
                <div class="flex items-center justify-between mt-1 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                    <span>WebP Optimized</span>
                    <span>{{ number_format($item->size_bytes / 1024, 1) }} KB</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-12">
        {{ $media->links() }}
    </div>

    <!-- Sidebar Slide-over -->
    <div x-show="isSidebarOpen" class="fixed inset-0 z-50 overflow-hidden" x-cloak>
        <div class="absolute inset-0 overflow-hidden">
            <div x-show="isSidebarOpen" @click="closeSidebar()" x-transition:enter="ease-in-out duration-500" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in-out duration-500" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>

            <div class="fixed inset-y-0 right-0 max-w-full flex pl-10">
                <div x-show="isSidebarOpen" x-transition:enter="transform transition ease-in-out duration-500 sm:duration-700" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transform transition ease-in-out duration-500 sm:duration-700" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="w-screen max-w-md">
                    <div class="h-full flex flex-col bg-white shadow-2xl overflow-y-scroll">
                        <header class="px-4 py-6 bg-slate-50 sm:px-6 border-b border-slate-200">
                            <div class="flex items-start justify-between">
                                <h2 class="text-lg font-black text-slate-900 uppercase tracking-tight">Update Asset Props</h2>
                                <button @click="closeSidebar()" class="text-slate-400 hover:text-slate-500">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                        </header>
                        <div class="px-4 py-8 sm:px-6 space-y-8">
                            <div class="aspect-video bg-slate-100 rounded-2xl overflow-hidden shadow-inner flex items-center justify-center">
                                <img :src="activeMedia ? '/storage/' + activeMedia.path : ''" class="max-w-full max-h-full object-contain">
                            </div>

                            <form :action="activeMedia ? '/admin/media/' + activeMedia.id : ''" method="POST" class="space-y-6">
                                @csrf @method('PUT')
                                <div>
                                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1">Optimized Filename</label>
                                    <input type="text" name="filename" x-model="sidebarData.filename" class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-600 outline-none transition font-bold" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-1">SEO Alt Text</label>
                                    <textarea name="alt_text" x-model="sidebarData.alt_text" rows="3" class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-600 outline-none transition font-medium"></textarea>
                                </div>
                                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-xl shadow-lg transition">Apply Hard-Update</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function mediaManager() {
        return {
            isDragging: false,
            isSidebarOpen: false,
            activeMedia: null,
            sidebarData: { filename: '', alt_text: '' },
            uploads: [],
            get activeUploads() {
                return this.uploads.filter(u => u.status === 'uploading').length;
            },
            openSidebar(media) {
                this.activeMedia = media;
                this.sidebarData.filename = media.filename.replace(/\.[^/.]+$/, "");
                this.sidebarData.alt_text = media.alt_text || '';
                this.isSidebarOpen = true;
            },
            closeSidebar() { this.isSidebarOpen = false; },
            handleFiles(files) {
                Array.from(files).forEach(file => {
                    const id = Math.random().toString(36).substr(2, 9);
                    this.uploads.unshift({ id, name: file.name, progress: 0, status: 'uploading', error: '' });
                    this.uploadFile(file, id);
                });
                document.getElementById('media_upload_input').value = '';
            },
            uploadFile(file, id) {
                // Hard-Reset Explicit CSRF Retrieval
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                
                const formData = new FormData();
                formData.append('file', file);
                formData.append('_token', token);

                const xhr = new XMLHttpRequest();
                xhr.open('POST', '{{ route("admin.media.store") }}', true);
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                xhr.setRequestHeader('X-CSRF-TOKEN', token);

                xhr.upload.addEventListener('progress', (e) => {
                    if (e.lengthComputable) {
                        const percent = Math.round((e.loaded / e.total) * 100);
                        const idx = this.uploads.findIndex(u => u.id === id);
                        if (idx !== -1) this.uploads[idx].progress = percent;
                    }
                });

                xhr.onload = () => {
                    const idx = this.uploads.findIndex(u => u.id === id);
                    if (xhr.status === 200) {
                        const res = JSON.parse(xhr.responseText);
                        if (res.success) {
                            this.uploads[idx].status = 'done';
                            this.uploads[idx].progress = 100;
                            // Forced Refresh Strategy
                            if (this.activeUploads === 0) {
                                setTimeout(() => window.location.reload(), 1500);
                            }
                        } else {
                            this.uploads[idx].status = 'error';
                            this.uploads[idx].error = 'Upload Failed';
                        }
                    } else {
                        console.error('Hard Reset Error Block:', xhr.status, xhr.responseText);
                        this.uploads[idx].status = 'error';
                        this.uploads[idx].error = `Error ${xhr.status}`;
                    }
                };

                xhr.onerror = (err) => {
                    console.error('Network Fatal:', err);
                    const idx = this.uploads.findIndex(u => u.id === id);
                    this.uploads[idx].status = 'error';
                    this.uploads[idx].error = 'Network Error';
                };

                xhr.send(formData);
            }
        }
    }

    function copyToClipboard(url) {
        const fullUrl = window.location.origin + '/storage/' + url;
        navigator.clipboard.writeText(fullUrl).then(() => alert('Asset URL copied to clipboard!'));
    }
</script>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #4f46e5; border-radius: 10px; }
    [x-cloak] { display: none !important; }
</style>
@endsection
