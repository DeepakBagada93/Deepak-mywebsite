<?php

namespace App\Support;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache;

class SiteCache
{
    public static bool $forceInTests = false;

    /**
     * Cache a read-only database query with a stale-while-error fallback.
     *
     * On shared hosting (e.g. Hostinger's 500 max_connections_per_hour limit),
     * caching public read queries in the file store avoids opening a MySQL
     * connection on every page view and keeps pages online if MySQL rejects
     * new connections.
     */
    public static function remember(string $key, int $ttlSeconds, callable $resolver, mixed $fallback = null): mixed
    {
        if (app()->runningUnitTests() && ! static::$forceInTests) {
            return $resolver();
        }

        $cached = Cache::get($key);
        if ($cached !== null) {
            return $cached;
        }

        $staleKey = $key.':stale';

        try {
            $value = $resolver();
            Cache::put($key, $value, $ttlSeconds);
            Cache::put($staleKey, $value, 86400);

            return $value;
        } catch (QueryException $e) {
            report($e);

            $stale = Cache::get($staleKey, $fallback);
            if ($stale !== null) {
                Cache::put($key, $stale, 60);
            }

            return $stale;
        }
    }
}
