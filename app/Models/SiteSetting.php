<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = [
        'setting_group',
        'setting_key',
        'setting_label',
        'setting_value',
        'value_type',
    ];

    public static function getAllCached(): array
    {
        return Cache::remember('site_settings_all', 3600, function () {
            return static::query()->pluck('setting_value', 'setting_key')->toArray();
        });
    }

    public static function getValue(string $key, ?string $default = null): ?string
    {
        $all = static::getAllCached();

        return $all[$key] ?? $default;
    }

    public static function setValue(string $key, ?string $value, string $group = 'identity', ?string $label = null, string $type = 'text'): void
    {
        static::updateOrCreate(
            ['setting_key' => $key],
            [
                'setting_group' => $group,
                'setting_label' => $label ?? ucwords(str_replace('_', ' ', $key)),
                'setting_value' => $value,
                'value_type' => $type,
            ]
        );

        Cache::forget('site_settings_all');
    }

    public static function clearCache(): void
    {
        Cache::forget('site_settings_all');
    }
}
