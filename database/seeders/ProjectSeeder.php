<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Curro',
                'slug' => 'curro',
                'summary' => 'Remote MCP for Content, Social Distribution & Google/Meta Ads — your brand brain inside Claude, ChatGPT, Cursor, and Gemini, with deterministic Taste DNA, Verified Knowledge, and India compliance guardrails.',
                'description' => 'Curro is a Remote Streamable HTTP MCP server that puts your brand brain inside every AI chat—connecting Claude, ChatGPT, Cursor, Windsurf, and Gemini CLI to one callable source of truth. Instead of repeating positioning in blank chats, Curro exposes 15 live MCP tools across four layers: versioned Brand Taste DNA (tone axes, banned phrases, CTA patterns, en-IN/Hinglish register, human-gated proposals), Autonomous Verified Knowledge (zero-click ingestion from Notion, sitemaps, Google Drive, and PDFs with source-linked facts vs. labelled AI inference), ~500-token Memory Capsules per project, and deterministic Guardrails & India Shield (ASCI, SEBI, FSSAI, IRDAI, DPDP). Beyond drafting, Curro handles organic social distribution (LinkedIn, X, Instagram, Facebook, YouTube Shorts via schedule_social_distribution, get_social_distribution_report, and cancel_scheduled_distribution) and paid performance via Google Ads (RSA, PMax) and Meta Ads (Feed/Reels, 1-click post boost) with paused-by-default spend guardrails and ASCI/DPDP pre-flight. Includes 5 free trial checks and transparent INR/USD pricing (Solo ₹999/mo, Growth ₹2,999/mo, Agency ₹8,999/mo with Section 31 GST invoices).',
                'image' => '/images/projects/project-1.png',
                'tags' => 'AI, MCP, SaaS',
                'link' => 'https://curro.in/',
                'featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'SaaSNext',
                'slug' => 'saasnext',
                'summary' => 'Build. Deploy. Monitor. Maintain. SaaSNext is the MCP-native infrastructure and operations layer for AI-built software — one endpoint for Claude, Codex, and Antigravity to ship websites, apps, and AI agents to the edge.',
                'description' => 'SaaSNext is the infrastructure and operations layer for AI-built software. Connect Claude, Codex, or Antigravity to one MCP endpoint (mcp.saasnext.in/mcp) and ship websites, full-stack apps, and AI agents to the edge — with builds, data, backups, domains, and monitoring handled. The agent you already use brings your own model keys at zero markup and composes 27 MCP tools across six infrastructure plugins: deploy_website, deploy_agent, provision_database, attach_storage, attach_queues, and configure_ops. Every build runs in an isolated ephemeral container and customer code never executes in the control plane; destructive, paid, or production-impacting actions stop at an explicit human approval gate; and every operation writes an immutable usage-ledger row with provider cost and SaaSNext charges reported separately. Plan-unlocked enhancement skills audit and upgrade Frontend (Core Web Vitals + WCAG 2.2 AA), SEO, Backend security, and AEO/GEO (llms.txt + FAQPage JSON-LD) directly through MCP. Pricing starts free for life (₹0, one live project and unlimited MCP operations), then Developer ₹499, Builder ₹1,999, and Agency ₹5,999 per month — code, data, and domains stay exportable. SaaSNext powers live platforms including Curro and TriqFlow and offers done-for-you custom website, web app, and managed AI development from ₹4,999 to ₹24,999 per month.',
                'image' => '/images/projects/project-2.png',
                'tags' => 'MCP, Infrastructure, SaaS',
                'link' => 'https://saasnext.in/',
                'featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'TriqFlow',
                'slug' => 'triqflow',
                'summary' => 'Discover. Build. Automate. — Global AI intelligence and automation engineering platform connecting practical AI knowledge with vetted workflows for developers, technical founders, and automation teams.',
                'description' => 'TriqFlow is a global AI intelligence and automation engineering platform — Discover. Build. Automate. — connecting practical AI knowledge with implementation. Its editorial desk publishes primary-source AI News dispatches, AI Agent architecture guides, MCP and developer-tool tutorials, benchmarks and research, and a weekly Operator\'s Briefing newsletter, with every piece reviewed before publishing. The platform\'s other half is a curated workflow marketplace: free and paid n8n workflows, Make scenarios, MCP servers, Cursor rules and SKILL.md packs, and CrewAI multi-agent packs — including production-ready builds like an n8n webhook idempotency and DLQ starter kit, Stripe failed-payment recovery workflow, read-only GitHub triage MCP server, and a strict Laravel rules pack for Cursor. A human opens every workflow, runs its setup guide, and checks the edge cases before it gets a listing; paid packs ship with a licence key, ten downloads, and a reproducible clean-install guide with no subscription. Built with and operated on SaaSNext infrastructure.',
                'image' => null,
                'tags' => 'AI, Automation, Marketplace',
                'link' => 'https://triqflow.com/',
                'featured' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'DailyAIWorld',
                'slug' => 'dailyaiworld',
                'summary' => 'A daily directory of AI tools and workflows — discover, compare, and learn one useful tool at a time, without the hype.',
                'description' => 'DailyAIWorld is a curated directory of AI tools and practical workflows, built for people who want the useful side of AI without doomscrolling launch announcements. The core loop is deliberately simple: one tool per day, each with what it does, who it suits, honest pricing, and a workflow showing it inside a real stack — plus comparisons and longer guides for the tools that survive a month of actual use. Curation is the product: I test tools against scripted tasks before listing, re-test quarterly, and delist what rots, so the directory stays a short list of working answers instead of a phone book. Technically it is a Laravel application with a structured tool database (categories, pricing models, platform tags), daily-pick scheduling, sitemap-driven SEO, and newsletter distribution for subscribers who prefer one email over ten tabs. The editorial standard I hold is that every listing must save a reader at least thirty minutes of evaluation or it does not ship. Growth comes from compounding usefulness — comparison pages that rank, a daily habit for subscribers, and zero paid acquisition so far. Stack: Laravel 13, structured MySQL dataset, scheduled picks, newsletter pipeline. A directory like this ships in 3-5 weeks; the curation habit is the ongoing cost and the moat. The next iteration adds user-submitted workflows with moderation and API access to the structured dataset for researchers and builders.',
                'image' => '/images/projects/project-3.png',
                'tags' => 'AI, Directory, Content',
                'link' => 'https://dailyaiworld.com/',
                'featured' => false,
                'sort_order' => 4,
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(
                ['slug' => $project['slug']],
                $project
            );
        }

        Cache::forget('site_cache:v3:projects.all');
        Cache::forget('site_cache:v3:projects.all:stale');

        $this->command?->info('Seeded '.count($projects).' projects.');
    }
}
