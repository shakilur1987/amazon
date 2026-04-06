<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use App\Traits\HasSlug;
use App\Models\Setting;

class Product extends Model
{
    use HasFactory, HasSlug;

    protected function getSlugSource(): string
    {
        return $this->name;
    }

    protected function getSlugSourceColumn(): string
    {
        return 'name';
    }

    protected $fillable = [
        'name', 'status', 'slug', 'description', 'specifications',
        'featured_image_url', 'featured_image_id', 'is_fba', 'is_featured',
        'brand', 'asin', 'short_description', 'full_description',
        'key_features', 'pros', 'cons', 'rating', 'price', 'verdict', 'image_prompt', 'amazon_url',
        'performance_score', 'value_score', 'design_score'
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
            'performance_score' => 'decimal:1',
            'value_score' => 'decimal:1',
            'design_score' => 'decimal:1',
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

    /**
     * Get the Amazon URL with the Associate ID if applicable.
     */
    public function getAmazonLinkAttribute(): string
    {
        $url = $this->amazon_url ?? ($this->affiliateLinks->first()?->url ?? '#');
        $tag = Setting::get('amazon_associate_id');

        if ($tag && (str_contains($url, 'amazon.com') || str_contains($url, 'amzn.to'))) {
            if (!str_contains($url, 'tag=')) {
                $separator = str_contains($url, '?') ? '&' : '?';
                return $url . $separator . 'tag=' . $tag;
            }
        }

        return $url;
    }
}
