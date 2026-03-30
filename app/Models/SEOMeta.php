<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SEOMeta extends Model
{
    use HasFactory;

    protected $table = 'seo_metas';

    protected $fillable = [
        'title',
        'description',
        'keywords',
        'og_image'
    ];

    public function seoable(): MorphTo
    {
        return $this->morphTo();
    }
}
