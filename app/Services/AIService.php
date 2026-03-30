<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AIService
{
    /**
     * Generate product review content from raw HTML/Text using AI with fallback logic.
     */
    public function generateReviewFromHtml(string $htmlContent, string $fallbackName = '')
    {
        $apiKey = Setting::get('gemini_api_key');
        
        if (!$apiKey) {
            throw new \Exception('AI API Key not configured in Settings.');
        }

        // 1. Hybrid Model Discovery
        $model = $this->discoverBestModel($apiKey);

        // 2. Refined Cleanup: Remove script and style blocks entirely
        $cleanHtml = preg_replace('/<(script|style)\b[^>]*>.*?<\/\1>/is', '', $htmlContent);
        $cleanText = strip_tags($cleanHtml);
        $cleanText = substr($cleanText, 0, 15000); // Limit context window

        $prompt = "Act as an expert Amazon Affiliate reviewer. I will provide you with data from a product page.
        
        **SOURCE DATA:**
        {$cleanText}

        **HINT / FALLBACK NAME:** 
        {$fallbackName}

        **SMART INSTRUCTIONS:**
        1. If the SOURCE DATA above looks like code, JavaScript, an error message, or a 'Bot Detection' page (e.g., 'Please enable JavaScript'), IGNORE IT COMPLETELY.
        2. In that case, use the HINT / FALLBACK NAME and your own internal general knowledge to generate a high-quality, professional product review for the USA market.
        3. Format the response as a valid JSON object.
        4. Catchy Title: Use a 'Power Word' (e.g., Best, Ultimate, Secret).
        5. Tone: Conversational, expert American tone.
        6. HTML: Wrap the 'full_description' paragraphs in <p> tags.

        **JSON STRUCTURE REQUIRED:**
        {
          \"title\": \"SEO Optimized Title\",
          \"short_description\": \"Catchy 2-sentence introduction\",
          \"full_description\": \"Detailed review body (HTML format)\",
          \"features\": [\"bullet 1\", \"bullet 2\", \"bullet 3\", \"bullet 4\", \"bullet 5\"],
          \"pros\": [\"pro 1\", \"pro 2\", \"pro 3\"],
          \"cons\": [\"con 1\", \"con 2\", \"con 3\"],
          \"verdict\": \"Final expert recommendation\",
          \"image_prompt\": \"A descriptive, professional prompt to generate a unique AI image for this product (e.g., 'Realistic photo of an ergonomic desk chair in a modern home office setting, cinematic lighting').\"
        }";

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}", [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ],
            'generationConfig' => [
                'responseMimeType' => 'application/json',
            ]
        ]);

        if ($response->failed()) {
            throw new \Exception('AI Generation Failed: ' . ($response->json('error.message') ?? $response->body()));
        }

        $result = $response->json('candidates.0.content.parts.0.text');
        
        if (!$result) {
            throw new \Exception('Empty response from AI engine.');
        }

        $data = json_decode($result, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $cleaned = preg_replace('/^```json\s*|\s*```$/', '', $result);
            $data = json_decode($cleaned, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \Exception('Failed to parse AI JSON response.');
            }
        }

        return $this->sanitizeData($data);
    }

    /**
     * Sanitize AI data: Clean up markdown and extra whitespace.
     */
    private function sanitizeData(array $data): array
    {
        $data['full_description'] = $this->cleanMarkdown($data['full_description'] ?? '');
        $data['verdict'] = $this->cleanMarkdown($data['verdict'] ?? '');
        
        return $data;
    }

    /**
     * Remove markdown formatting and convert to clean text/html.
     */
    private function cleanMarkdown(string $text): string
    {
        $text = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $text);
        $text = preg_replace('/\*(.*?)\*/', '<em>$1</em>', $text);
        $text = preg_replace('/^#+\s+/m', '', $text);
        
        if (!Str::contains($text, '<p>')) {
            $paragraphs = explode("\n\n", trim($text));
            $text = '<p>' . implode('</p><p>', $paragraphs) . '</p>';
        }

        return $text;
    }

    /**
     * Discover the best available model from Gemini API.
     */
    private function discoverBestModel(string $apiKey): string
    {
        try {
            $response = Http::get("https://generativelanguage.googleapis.com/v1beta/models?key={$apiKey}");
            if ($response->successful()) {
                $models = $response->json('models');
                $names = collect($models)->pluck('name')->map(fn($n) => Str::replaceFirst('models/', '', $n));
                
                if ($names->contains('gemini-1.5-flash')) return 'gemini-1.5-flash';
                if ($names->contains('gemini-pro')) return 'gemini-pro';
                
                return $names->first() ?? 'gemini-1.5-flash';
            }
        } catch (\Exception $e) {}

        return Setting::get('active_ai_model', 'gemini-1.5-flash');
    }
}
