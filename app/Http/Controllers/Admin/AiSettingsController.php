<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class AiSettingsController extends Controller
{
    public function index()
    {
        $settings = [
            'gemini_api_key' => Setting::get('gemini_api_key', ''),
            'openai_api_key' => Setting::get('openai_api_key', ''),
            'claude_api_key' => Setting::get('claude_api_key', ''),
            'active_ai_model' => Setting::get('active_ai_model', 'gemini-1.5-flash'),
        ];

        return view('admin.settings.ai', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'gemini_api_key' => 'nullable|string',
            'openai_api_key' => 'nullable|string',
            'claude_api_key' => 'nullable|string',
            'active_ai_model' => 'required|string',
        ]);

        Setting::set('gemini_api_key', $request->gemini_api_key);
        Setting::set('openai_api_key', $request->openai_api_key);
        Setting::set('claude_api_key', $request->claude_api_key);
        Setting::set('active_ai_model', $request->active_ai_model);

        return back()->with('success', 'AI Settings updated successfully and encrypted at rest.');
    }
}
