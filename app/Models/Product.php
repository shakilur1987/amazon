<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Product extends Model
{
    use HasFactory;

    public static function generateUniqueSlug(string $name, int $ignoreId = 0): string
    {
        $slug = \Illuminate\Support\Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;

        while (static::where('slug', $slug)->where('id', '!=', $ignoreId)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
    protected $fillable = [
        'name', 'status', 'slug', 'description', 'specifications',
        'featured_image_url', 'featured_image_id', 'is_fba',
        'brand', 'asin', 'short_description', 'full_description',
        'key_features', 'pros', 'cons', 'rating', 'verdict', 'image_prompt', 'amazon_url'
    ];

    protected function casts(): array
    {
        return [
            'specifications' => 'array',
            'key_features' => 'array',
            'pros' => 'array',
            'cons' => 'array',
            'is_fba' => 'boolean',
            'rating' => 'decimal:2',
        ];
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class)->withPivot('sort_order')->orderByPivot('sort_order');
    }

    public function affiliateLinks(): HasMany
    {
        return $this->hasMany(AffiliateLink::class);
    }

    public function seoMeta(): MorphOne
    {
        return $this->morphOne(SEOMeta::class, 'seoable');
    }

    public function featuredImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'featured_image_id');
    }

    public function gallery(): BelongsToMany
    {
        return $this->belongsToMany(Media::class, 'product_media')->withPivot('sort_order')->orderByPivot('sort_order')->withTimestamps();
    }
}
