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
        $response->assertSee('SaaSNext');
        $response->assertSee('Build. Deploy. Monitor. Maintain.');
        $response->assertSee('mcp.saasnext.in/mcp');
        $response->assertSee('TriqFlow');
        $response->assertSee('https://triqflow.com/', false);
        $response->assertDontSee('markingspeed');
        $response->assertDontSee('Tony Stark zero-risk guarantee');
    }

    public function test_saasnext_preview_emits_product_schema_and_metadata(): void
    {
        $response = $this->get('/saasnext');

        $response->assertStatus(200);
        $response->assertSee('"@type":"WebSite"', false);
        $response->assertSee('"@type":"Organization"', false);
        $response->assertSee('"@type":"SoftwareApplication"', false);
        $response->assertSee('"@type":"WebPage"', false);
        $response->assertSee('"@type":"SpeakableSpecification"', false);
        $response->assertSee('"@type":"FAQPage"', false);
        $response->assertSee('"@type":"Question"', false);
        $response->assertSee('application/rss+xml', false);
        $response->assertSee('/images/saasnext-og.jpg', false);
        $response->assertSee('/images/saasnext-logo.png', false);
        $response->assertSee('Build. Deploy.', false);
        $response->assertSee('Monitor.', false);
        $response->assertSee('MCP-Native Infrastructure for AI-Built Software');
        $response->assertSee('claude mcp add --transport http saasnext https://mcp.saasnext.in/mcp');
        $response->assertSee('What is SaaSNext?');
        $response->assertSee('₹1,999');
        $response->assertSee('Curro');
        $response->assertSee('TriqFlow');
        $response->assertDontSee('/images/hero-architect.webp');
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
