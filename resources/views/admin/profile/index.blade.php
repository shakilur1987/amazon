@extends('admin.layouts.app')
@section('title', 'My Profile')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-slate-900">Account Settings</h2>
            <p class="text-slate-500 text-sm">Update your personal information and security settings.</p>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl font-bold text-sm flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-6 md:p-8 border-b border-slate-100">
                    <h3 class="text-lg font-bold text-slate-800 mb-4">Personal Information</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-rose-500 outline-none transition @error('name') border-rose-500 @enderror">
                            @error('name') <p class="text-rose-600 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Email Address</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-rose-500 outline-none transition @error('email') border-rose-500 @enderror">
                            @error('email') <p class="text-rose-600 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="p-6 md:p-8 bg-slate-50/50">
                    <h3 class="text-lg font-bold text-slate-800 mb-1">Security</h3>
                    <p class="text-slate-500 text-xs mb-4 font-medium italic">Leave blank if you do not want to change your password.</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">New Password</label>
                            <input type="password" name="password" autocomplete="new-password"
                                   class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-rose-500 outline-none transition @error('password') border-rose-500 @enderror">
                            @error('password') <p class="text-rose-600 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Confirm New Password</label>
                            <input type="password" name="password_confirmation"
                                   class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-lg focus:bg-white focus:ring-2 focus:ring-rose-500 outline-none transition">
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 bg-slate-100 border-t border-slate-200 flex justify-end">
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-bold py-2.5 px-8 rounded-lg shadow-sm transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Update Profile
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
