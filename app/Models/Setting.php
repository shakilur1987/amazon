<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class Setting extends Model
{
    protected $fillable = ['key', 'encrypted_value'];

    /**
     * Get a setting value by key.
     */
    public static function get(string $key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        
        if (!$setting || empty($setting->encrypted_value)) {
            return $default;
        }

        try {
            return Crypt::decryptString($setting->encrypted_value);
        } catch (\Exception $e) {
            return $default;
        }
    }

    /**
     * Set a setting value by key.
     */
    public static function set(string $key, ?string $value): void
    {
        $encryptedValue = $value ? Crypt::encryptString($value) : null;

        static::updateOrCreate(
            ['key' => $key],
            ['encrypted_value' => $encryptedValue]
        );
    }
}
