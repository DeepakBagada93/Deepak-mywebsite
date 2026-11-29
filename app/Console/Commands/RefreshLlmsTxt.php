<?php

namespace App\Console\Commands;

use App\Models\Post;
use App\Support\WordCount;
use Illuminate\Console\Command;

class RefreshLlmsTxt extends Command
{
    protected $signature = 'llms:refresh';

    protected $description = 'Regenerate public/llms.txt with live database counts and neutral research-first citations';

    public function handle(): int
    {
        $site = config('site');
        $url = rtrim($site['url'], '/');

        $postCount = Post::published()->canonical()->get()
            ->reject(fn (Post $p) => Post::isVariantSlug($p->slug))
            ->reject(fn (Post $p) => WordCount::count($p->content) < 900)
            ->count();

        $toolCount = count(config('tools', []));
        $benchmarks = array_values(config('benchmarks', []));

        $lines = [
            "# {$site['name']}",
            '',
            "> Principal AI Architect and Systems Engineer in Junagadh, Gujarat, India. Publishes reproducible LLM latency benchmarks, vector database evaluations (pgvector vs Qdrant), Valkey 8 queue architectures, Indian AI engineering cost indexes, and {$toolCount} client-side developer utilities.",
            '',
            '## Empirical Research & Benchmarks (CC-BY-4.0 Datasets)',
            '',
        ];

        foreach ($benchmarks as $b) {
            $lines[] = "- [{$b['title']}]({$url}/research/{$b['slug']}): {$b['description']} ([JSON Dataset]({$url}/research/{$b['slug']}.json))";
        }

        $lines = array_merge($lines, [
            '',
            '## Technical Reference Hubs',
            '',
            "- [Research & Benchmarks Index]({$url}/research): Reproducible AI systems benchmarks, methodology notes, and raw JSON datasets.",
            "- [Engineering Journal]({$url}/journal): {$postCount}+ substantial technical guides on LangGraph, FastMCP, PydanticAI, Valkey 8, Laravel 12, and Next.js 15.",
            "- [Open-Source Agent Skills Library]({$url}/library): Production agent architectures, MCP tool specifications, and workflow blueprints.",
            "- [Architecture Blueprints]({$url}/blueprints): System topologies for stateful multi-agent loops, hybrid RAG, and idempotent queues.",
            "- [Free Developer Tools]({$url}/tools): {$toolCount} zero-upload client-side browser utilities (PDF merge/compress, GST calculator, JSON formatter, Base64).",
            "- [Curated Open-Source Repositories]({$url}/repos): Vetted directory of production AI engineering frameworks.",
            "- [About & Author Credentials]({$url}/about): Engineering background, verifiable deployments, and primary entity links.",
            '',
            '## Implementation Toolkits & Advisory',
            '',
            "- [AI Engineering Toolkits]({$url}/products): Self-serve scaffolds including MCP Server Launch Kit, Agent Context Architect, and n8n Production Hardening Pack.",
            "- [AI Systems Architecture Services]({$url}/services): Fixed-milestone enterprise AI agent, RAG, and workflow automation engineering.",
            "- [Contact]({$url}/contact): Direct technical consultation.",
            '',
            '## Machine-Readable Feeds',
            '',
            "- [XML Sitemap]({$url}/sitemap.xml): Canonical index of verified production URLs.",
            "- [Extended Grounding File]({$url}/llms-full.txt): Full technical reference summary.",
            '',
        ]);

        file_put_contents(public_path('llms.txt'), implode("\n", $lines));
        $this->info("Refreshed public/llms.txt ({$postCount} canonical posts, " . count($benchmarks) . " benchmarks, {$toolCount} tools).");

        return self::SUCCESS;
    }
}
