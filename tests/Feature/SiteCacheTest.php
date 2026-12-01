<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Support\SiteCache;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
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

    public function test_remember_round_trips_objects_when_serializable_classes_is_false(): void
    {
        config(['cache.serializable_classes' => false]);

        $project = new Project(['title' => 'Curro', 'slug' => 'curro']);
        $items = collect([$project]);

        SiteCache::remember('test.objects', 60, fn () => $items);
        $cached = SiteCache::remember('test.objects', 60, fn () => collect());

        $this->assertInstanceOf(Collection::class, $cached);
        $this->assertCount(1, $cached);
        $this->assertInstanceOf(Project::class, $cached->first());
        $this->assertSame('Curro', $cached->first()->title);
    }

    public function test_remember_returns_stale_value_on_query_exception(): void
    {
        SiteCache::remember('test.stale', 60, fn () => ['cached' => 'value']);
        Cache::forget('site_cache:v2:test.stale');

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
