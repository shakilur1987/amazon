@extends('admin.layouts.app')
@section('title', 'Add Team Member')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <a href="{{ route('admin.team.index') }}" class="text-xs font-black uppercase tracking-widest text-slate-400 hover:text-slate-600 flex items-center gap-1 mb-2 transition">
                    &larr; Back to Team List
                </a>
                <h2 class="text-2xl font-bold text-slate-900">Add New Member</h2>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-xl text-sm font-bold">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.team.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-6 md:p-8 border-b border-slate-100">
                    <h3 class="text-lg font-bold text-slate-800 mb-4">Account Details</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-slate-700 mb-1">Full Name</label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-rose-500 outline-none transition @error('name') border-rose-500 @enderror">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Email Address</label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-rose-500 outline-none transition @error('email') border-rose-500 @enderror">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Role</label>
                            <select name="role" required
                                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-rose-500 outline-none transition @error('role') border-rose-500 @enderror">
                                <option value="editor" {{ old('role') === 'editor' ? 'selected' : '' }}>Editor</option>
                                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="p-6 md:p-8 bg-slate-50/50">
                    <h3 class="text-lg font-bold text-slate-800 mb-1">Security Setup</h3>
                    <p class="text-slate-500 text-xs mb-4 font-medium italic">Set an initial password for the new member.</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Initial Password</label>
                            <input type="password" name="password" required
                                   class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-rose-500 outline-none transition @error('password') border-rose-500 @enderror">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Confirm Password</label>
                            <input type="password" name="password_confirmation" required
                                   class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-rose-500 outline-none transition">
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 bg-slate-100 border-t border-slate-200 flex justify-end">
                    <button type="submit" class="bg-slate-900 hover:bg-black text-white font-bold py-2.5 px-8 rounded-lg shadow-sm transition flex items-center gap-2 text-sm uppercase tracking-widest">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Create Account
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
