<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'type'];

    protected static function cacheKey(): string
    {
        return 'settings.cache.all';
    }

    public static function allCached(): array
    {
        return Cache::rememberForever(static::cacheKey(), function () {
            return static::pluck('value', 'key')->toArray();
        });
    }

    public static function clearCache(): void
    {
        Cache::forget(static::cacheKey());
    }

    public static function get($key, $default = null)
    {
        $all = static::allCached();
        return array_key_exists($key, $all) ? $all[$key] : $default;
    }

    public static function set($key, $value, $type = null)
    {
        $record = static::firstOrNew(['key' => $key]);
        $record->value = $value;
        $record->type = $type;
        $record->save();
        // refresh cache
        static::clearCache();
        return $record;
    }
}
