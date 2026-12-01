<?php

namespace App\Support;

use Closure;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache;

class SiteCache
{
    public static bool $forceInTests = false;

    /**
     * Cache a read-only database query with a stale-while-error fallback.
     *
     * Payloads are stored as base64-encoded serialized strings so Eloquent models
     * and collections round-trip cleanly even when cache.serializable_classes is false.
     */
    public static function remember(string $key, int $ttlSeconds, callable $resolver, mixed $fallback = null): mixed
    {
        if (app()->runningUnitTests() && ! static::$forceInTests) {
            return $resolver();
        }

        $storageKey = 'site_cache:v3:'.$key;
        $staleKey = $storageKey.':stale';

        $cached = static::decode(Cache::get($storageKey));
        if ($cached['hit']) {
            return $cached['value'];
        }

        try {
            $value = $resolver();
            $encoded = base64_encode(serialize($value));
            Cache::put($storageKey, $encoded, $ttlSeconds);
            Cache::put($staleKey, $encoded, 86400);

            return $value;
        } catch (QueryException $e) {
            report($e);

            $stale = static::decode(Cache::get($staleKey));
            if ($stale['hit']) {
                Cache::put($storageKey, base64_encode(serialize($stale['value'])), 60);

                return $stale['value'];
            }

            $resolvedFallback = $fallback instanceof Closure ? $fallback() : $fallback;
            if ($resolvedFallback !== null) {
                Cache::put($storageKey, base64_encode(serialize($resolvedFallback)), 60);
            }

            return $resolvedFallback;
        }
    }

    /**
     * @return array{hit: bool, value: mixed}
     */
    private static function decode(mixed $payload): array
    {
        if (! is_string($payload) || $payload === '') {
            return ['hit' => false, 'value' => null];
        }

        $raw = base64_decode($payload, true);
        if ($raw === false) {
            return ['hit' => false, 'value' => null];
        }

        $value = @unserialize($raw);
        if ($value === false && $raw !== 'b:0;') {
            return ['hit' => false, 'value' => null];
        }

        return ['hit' => true, 'value' => $value];
    }
}
