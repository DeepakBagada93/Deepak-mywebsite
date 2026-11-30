<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResearchAeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_research_index_renders_benchmarks(): void
    {
        $response = $this->get('/research');

        $response->assertStatus(200);
        $response->assertSee('AI Engineering Benchmarks');
        $response->assertSee('LLM Tool-Calling Latency');
    }

    public function test_research_show_emits_dataset_techarticle_and_faq_schema(): void
    {
        $response = $this->get('/research/llm-tool-calling-latency-india-2026');

        $response->assertStatus(200);
        $response->assertSee('"@type":"Dataset"', false);
        $response->assertSee('"@type":"TechArticle"', false);
        $response->assertSee('"@type":"FAQPage"', false);
        $response->assertSee('"citation":', false);
    }

    public function test_research_json_dataset_endpoint_returns_cc_by_data(): void
    {
        $response = $this->get('/research/pgvector-vs-qdrant-10m-vectors-benchmark-2026.json');

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'license' => 'CC-BY-4.0',
        ]);
    }

    public function test_sitemap_includes_research_pages_without_public_prefix(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $response->assertSee('/research</loc>', false);
        $response->assertSee('/research/india-ai-development-cost-index-2026</loc>', false);
        $response->assertDontSee('/public/research', false);
    }
}
