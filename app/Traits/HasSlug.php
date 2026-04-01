<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait HasSlug
{
    /**
     * Boot the trait.
     */
    protected static function bootHasSlug(): void
    {
        static::creating(function ($model) {
            if (!$model->slug) {
                $model->slug = static::generateUniqueSlug($model->getSlugSource());
            }
        });

        static::updating(function ($model) {
            if ($model->isDirty($model->getSlugSourceColumn()) && !$model->isDirty('slug')) {
                $model->slug = static::generateUniqueSlug($model->getSlugSource());
            }
        });
    }

    /**
     * Generate a unique slug for the model.
     */
    public static function generateUniqueSlug(string $source, int $ignoreId = 0): string
    {
        $slug = Str::slug($source);
        $originalSlug = $slug;
        $counter = 1;

        while (static::where('slug', $slug)->where('id', '!=', $ignoreId)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Get the source string for the slug.
     */
    abstract protected function getSlugSource(): string;

    /**
     * Get the column name to watch for changes.
     */
    abstract protected function getSlugSourceColumn(): string;
}
