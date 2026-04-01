<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Setting;

class AffiliateLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'store_name',
        'url',
        'cta_text',
        'is_active'
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the URL with the Amazon Associate ID if applicable.
     */
    public function getLinkAttribute(): string
    {
        $url = $this->url;
        $tag = Setting::get('amazon_associate_id');

        if ($tag && (str_contains($url, 'amazon.com') || str_contains($url, 'amzn.to'))) {
            // Simple append logic, could be more robust with query parsing
            if (!str_contains($url, 'tag=')) {
                $separator = str_contains($url, '?') ? '&' : '?';
                return $url . $separator . 'tag=' . $tag;
            }
        }

        return $url;
    }
}
