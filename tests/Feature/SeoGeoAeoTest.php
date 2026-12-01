<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoGeoAeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_homepage_emits_website_searchaction_and_speakable_schema(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('"@type":"WebSite"', false);
        $response->assertSee('"@type":"SearchAction"', false);
        $response->assertSee('"@type":"SpeakableSpecification"', false);
        $response->assertSee('"@type":"FAQPage"', false);
        $response->assertSee('application/rss+xml', false);
        $response->assertSee('/images/og-cover.jpg', false);
        $response->assertSee('/images/hero-architect.webp', false);
        $response->assertSee('What does Deepak Bagada build and publish?');
        $response->assertDontSee('Tony Stark zero-risk guarantee');
    }

    public function test_rss_feed_returns_valid_xml_with_canonical_posts(): void
    {
        $response = $this->get('/feed.xml');

        $response->assertStatus(200);
        $this->assertStringContainsString(
            'application/rss+xml',
            (string) $response->headers->get('Content-Type')
        );
        $response->assertSee('<rss version="2.0"', false);
        $response->assertSee('/journal/', false);
    }
}
