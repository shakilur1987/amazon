<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $fillable = [
        'filename',
        'path',
        'url',
        'alt_text',
        'size_bytes',
        'mime_type',
    ];

    public function products()
    {
        return $this->hasMany(Product::class, 'featured_image_id');
    }

    public function galleryProducts()
    {
        return $this->belongsToMany(Product::class, 'product_media')->withPivot('sort_order')->withTimestamps();
    }
}
