@extends('admin.layouts.app')
@section('title', 'AI Content Engine Settings')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-900">AI Engine Configuration</h2>
        <p class="text-slate-500 text-sm mt-1">Securely manage your AI providers. All keys are encrypted using AES-256 at the database level.</p>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-lg p-4 font-bold text-sm flex items-center gap-3 shadow-sm">
            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <form action="{{ route('admin.settings.ai.update') }}" method="POST" class="space-y-6">
                @csrf
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
                    <h3 class="text-lg font-bold text-slate-800 mb-6 border-b border-slate-100 pb-2 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                        API Security Keys
                    </h3>

                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Google Gemini API Key</label>
                            <div class="relative">
                                <input type="password" name="gemini_api_key" value="{{ $settings['gemini_api_key'] }}" placeholder="Enter Gemini Key..."
                                       class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-rose-500 outline-none transition font-mono">
                                <span class="absolute right-4 top-3.5 text-[10px] font-black uppercase text-slate-400 tracking-widest">Encrypted</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">OpenAI API Key (Optional)</label>
                            <div class="relative">
                                <input type="password" name="openai_api_key" value="{{ $settings['openai_api_key'] }}" placeholder="Enter OpenAI Key..."
                                       class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-rose-500 outline-none transition font-mono">
                                <span class="absolute right-4 top-3.5 text-[10px] font-black uppercase text-slate-400 tracking-widest">Encrypted</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Anthropic Claude API Key (Optional)</label>
                            <div class="relative">
                                <input type="password" name="claude_api_key" value="{{ $settings['claude_api_key'] }}" placeholder="Enter Claude Key..."
                                       class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-rose-500 outline-none transition font-mono">
                                <span class="absolute right-4 top-3.5 text-[10px] font-black uppercase text-slate-400 tracking-widest">Encrypted</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
                    <h3 class="text-lg font-bold text-slate-800 mb-6 border-b border-slate-100 pb-2 flex items-center gap-2">
                         <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.341A8.001 8.001 0 004.586 4.586l10.828 10.828zm-9.43-9.43L20.828 16.74a8.002 8.002 0 00-10.828-10.828z"></path></svg>
                        Global Engine Settings
                    </h3>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Active AI Model</label>
                        <select name="active_ai_model" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-rose-500 outline-none transition font-bold">
                            <option value="gemini-1.5-flash" {{ $settings['active_ai_model'] === 'gemini-1.5-flash' ? 'selected' : '' }}>Google Gemini 1.5 Flash (Fastest)</option>
                            <option value="gemini-1.5-pro" {{ $settings['active_ai_model'] === 'gemini-1.5-pro' ? 'selected' : '' }}>Google Gemini 1.5 Pro (Brainiest)</option>
                            <option value="gpt-4o" {{ $settings['active_ai_model'] === 'gpt-4o' ? 'selected' : '' }}>OpenAI GPT-4o (Coming Soon)</option>
                            <option value="claude-3-5-sonnet-20240620" {{ $settings['active_ai_model'] === 'claude-3-5-sonnet-20240620' ? 'selected' : '' }}>Claude 3.5 Sonnet (Coming Soon)</option>
                        </select>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-2 px-1">Currently supporting Gemini API as the primary engine.</p>
                    </div>
                </div>

                <div class="flex justify-start pt-4">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 px-10 rounded-2xl shadow-xl shadow-indigo-100 transition-all transform hover:-translate-y-1 active:scale-95 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                        Save Secure Settings
                    </button>
                </div>
            </form>
        </div>

        <div class="space-y-6">
            <div class="bg-slate-900 rounded-2xl p-8 border border-slate-800 text-white shadow-2xl">
                <h4 class="text-sm font-black uppercase tracking-widest text-indigo-400 mb-4">Security Notice</h4>
                <p class="text-slate-400 text-xs font-medium leading-relaxed">
                    ClicBits HQ never stores plain-text API keys in the database. Each key is encrypted using your app's unique secret key. If you ever lose access to your APP_KEY, these settings will become invalid.
                </p>
                <div class="mt-6 pt-6 border-t border-slate-800 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-green-500/20 flex items-center justify-center text-green-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4"></path></svg>
                    </div>
                    <span class="text-[10px] font-black uppercase tracking-tighter">Connection Encryption: Active</span>
                </div>
            </div>
        </div>
    </div>
@endsection
