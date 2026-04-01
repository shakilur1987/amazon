<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'type', 'encrypted_value'];

    /**
     * Get a setting value by key.
     */
    public static function get(string $key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        
        if (!$setting) {
            return $default;
        }

        // Handle encrypted values (legacy/sensitive)
        if (!empty($setting->encrypted_value)) {
            try {
                return Crypt::decryptString($setting->encrypted_value);
            } catch (\Exception $e) {
                return $default;
            }
        }

        return $setting->value ?? $default;
    }

    /**
     * Set a setting value by key.
     */
    public static function set(string $key, ?string $value, string $type = 'text', bool $encrypt = false): void
    {
        $data = [
            'type' => $type,
        ];

        if ($encrypt) {
            $data['encrypted_value'] = $value ? Crypt::encryptString($value) : null;
            $data['value'] = null;
        } else {
            $data['value'] = $value;
            $data['encrypted_value'] = null;
        }

        static::updateOrCreate(
            ['key' => $key],
            $data
        );
    }

    /**
     * Get all settings as a key-value array.
     */
    public static function getAll(): array
    {
        return static::all()->pluck('value', 'key')->toArray();
    }
}
