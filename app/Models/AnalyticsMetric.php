<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnalyticsMetric extends Model
{
    protected $fillable = ['key', 'value'];

    public static function incrementMetric(string $key): int
    {
        $metric = static::firstOrCreate(['key' => $key], ['value' => 0]);
        $metric->increment('value');
        return $metric->value;
    }

    public static function getValue(string $key, int $default = 0): int
    {
        $metric = static::where('key', $key)->first();
        return $metric ? (int) $metric->value : $default;
    }
}
