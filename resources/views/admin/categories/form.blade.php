@extends('admin.layouts.app')
@section('title', (isset($category) ? 'Edit' : 'Create') . ' Category')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.categories.index') }}" class="text-sm font-bold text-slate-500 hover:text-slate-800 flex items-center gap-1 mb-2">
            &larr; Back to Categories
        </a>
        <h2 class="text-2xl font-bold text-slate-900">{{ isset($category) ? 'Edit Category: ' . $category->name : 'Add New Category' }}</h2>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden max-w-3xl">
        <form action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST" class="p-6 sm:p-8 space-y-6">
            @csrf
            @if(isset($category)) @method('PUT') @endif
            
            @if ($errors->any())
                <div class="bg-rose-50 text-rose-800 p-4 rounded-lg text-sm font-bold border border-rose-200">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Category Name *</label>
                    <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required placeholder="e.g. Smart Office"
                           class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none transition">
                </div>
                
                <!-- Slug -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">URL Slug</label>
                    <input type="text" name="slug" value="{{ old('slug', $category->slug ?? '') }}" placeholder="smart-office (auto-generated if empty)"
                           class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none transition">
                </div>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Status *</label>
                <select name="status" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-rose-500 outline-none transition font-medium">
                    <option value="active" {{ old('status', $category->status ?? 'active') === 'active' ? 'selected' : '' }}>Active (Visible on frontend)</option>
                    <option value="inactive" {{ old('status', $category->status ?? '') === 'inactive' ? 'selected' : '' }}>Inactive (Hidden)</option>
                </select>
            </div>

            <!-- Description -->
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Description</label>
                <textarea name="description" rows="3" placeholder="Briefly describe what this category entails for SEO purposes."
                          class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-rose-500 focus:border-rose-500 outline-none transition resize-none">{{ old('description', $category->description ?? '') }}</textarea>
            </div>

            <div class="pt-4 border-t border-slate-200">
                <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-bold py-2.5 px-6 rounded-lg shadow-sm transition">
                    {{ isset($category) ? 'Update Category' : 'Create Category' }}
                </button>
            </div>
        </form>
    </div>
@endsection
