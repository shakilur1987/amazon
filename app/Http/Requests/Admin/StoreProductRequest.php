<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'is_fba' => $this->boolean('is_fba'),
        ]);
        
        // Remove empty array items from JSON fields before validation
        if ($this->has('pros')) {
            $this->merge(['pros' => array_filter($this->pros ?? [], fn($val) => !empty(trim($val)))]);
        }
        if ($this->has('cons')) {
            $this->merge(['cons' => array_filter($this->cons ?? [], fn($val) => !empty(trim($val)))]);
        }
        if ($this->has('key_features')) {
            $this->merge(['key_features' => array_filter($this->key_features ?? [], fn($val) => !empty(trim($val)))]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'status' => 'required|in:draft,published',
            'slug' => 'nullable|string|max:255|unique:products,slug',
            'brand' => 'nullable|string|max:255',
            'asin' => 'nullable|string|max:20',
            'affiliate_url' => 'nullable|url',
            'rating' => 'nullable|numeric|between:0,5',
            'is_fba' => 'sometimes|boolean',
            'short_description' => 'nullable|string|max:1000',
            'full_description' => 'nullable|string',
            'featured_image_url' => 'nullable|string|regex:/\.(webp|jpg|jpeg|png)$|^https:\/\/images\.unsplash\.com\//', 
            'featured_image_id' => 'nullable|exists:media,id',
            'gallery_ids' => 'nullable|array',
            'gallery_ids.*' => 'exists:media,id',
            
            // JSON Arrays
            'key_features' => 'nullable|array',
            'key_features.*' => 'nullable|string',
            'pros' => 'nullable|array',
            'pros.*' => 'nullable|string',
            'cons' => 'nullable|array',
            'cons.*' => 'nullable|string',
        ];
    }
}
