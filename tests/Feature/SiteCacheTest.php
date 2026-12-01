<?php

namespace Tests\Feature;

use App\Support\SiteCache;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache;
use PDOException;
use Tests\TestCase;

class SiteCacheTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        SiteCache::$forceInTests = true;
        Cache::flush();
    }

    protected function tearDown(): void
    {
        SiteCache::$forceInTests = false;
        Cache::flush();
        parent::tearDown();
    }

    public function test_remember_caches_value_and_avoids_repeat_queries(): void
    {
        $calls = 0;

        $first = SiteCache::remember('test.key', 60, function () use (&$calls) {
            $calls++;

            return ['ok' => true];
        });

        $second = SiteCache::remember('test.key', 60, function () use (&$calls) {
            $calls++;

            return ['ok' => false];
        });

        $this->assertSame(['ok' => true], $first);
        $this->assertSame(['ok' => true], $second);
        $this->assertSame(1, $calls);
    }

    public function test_remember_returns_stale_value_on_query_exception(): void
    {
        SiteCache::remember('test.stale', 60, fn () => ['cached' => 'value']);
        Cache::forget('test.stale');

        $result = SiteCache::remember('test.stale', 60, function () {
            throw new QueryException(
                'mysql',
                'select 1',
                [],
                new PDOException('User has exceeded max_connections_per_hour', 1226)
            );
        }, ['cached' => 'fallback']);

        $this->assertSame(['cached' => 'value'], $result);
    }

    public function test_remember_returns_fallback_when_no_stale_value_exists(): void
    {
        $result = SiteCache::remember('test.missing', 60, function () {
            throw new QueryException(
                'mysql',
                'select 1',
                [],
                new PDOException('User has exceeded max_connections_per_hour', 1226)
            );
        }, ['fallback' => true]);

        $this->assertSame(['fallback' => true], $result);
    }
}
