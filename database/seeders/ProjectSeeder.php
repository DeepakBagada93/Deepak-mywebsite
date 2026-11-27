<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Curro',
                'slug' => 'curro',
                'summary' => 'India\'s #1 Generative Engine Optimization (GEO/AEO) & AI citation engine — track live brand citations across ChatGPT Search, Perplexity, and Google AI Overviews, expose citation thieves, and ship Answer Blocks in <1s.',
                'description' => 'Curro is an India-first Generative Engine Optimization (GEO) and Answer Engine Optimization (AEO) platform built to answer one question: when buyers ask ChatGPT, Perplexity, Google AI Overviews, Gemini, or Copilot for recommendations, are they citing you or your competitor? Traditional SEO rankings miss zero-click AI answers, so Curro runs unprompted buyer-intent queries—spanning Discovery, Comparison, Tier-1/2/3 Indian cities, and Romanised Hinglish—grounded in live web retrieval to score brand Share of Voice (SOV) in under 1 second. When third-party Reddit threads, Quora answers, or aggregator listicles steal your citation slot, the Citation Thieves Detector pinpoints the exact URLs and the One-Click AEO Fix-It Studio generates 120–180 word Answer Blocks, valid FAQPage JSON-LD schemas, and llms.txt entries to reclaim the recommendation. Built for Indian D2C brands, B2B SaaS teams, and growth agencies with automated Monday 9 AM IST drift reports and transparent INR pricing (Solo Founder ₹999/mo, Growth ₹2,999/mo, Agency ₹8,999/mo with GST invoices).',
                'image' => '/images/projects/project-1.png',
                'tags' => 'AI, GEO / AEO, SaaS',
                'link' => 'https://curro.in/',
                'featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'SaaS Next',
                'slug' => 'saasnext',
                'summary' => 'Product, marketing, and content engine on Laravel — the stack that tripled organic traffic in six months and powers this portfolio.',
                'description' => 'SaaS Next is my main product and marketing site: product pages, pricing, launch campaigns, and a content engine, all on one Laravel codebase with no page builders and no plugin sprawl. The constraint I set was markingspeed as a feature — every page ships server-rendered HTML, content-hashed assets cached for a year, images sized and lazy-loaded, and Article plus FAQPage JSON-LD on everything publishable. The content engine is the interesting half: topic research, outline generation with search-intent checks, draft review against a 20-point audit (word count, internal links, FAQ completeness, E-E-A-T signals), and scheduled publishing with XML sitemap refreshes. Running that loop consistently tripled organic traffic in six months, and the same engine now drives the journal on this portfolio. Hosting is a single 4-core VPS with PgBouncer-pooled Postgres and Valkey caching, holding P95 response under 50ms at a few hundred requests per minute for roughly ₹5,000 a month all-in. What I would do differently: I added the measurement ledger in month three instead of day one, so the first quarter of growth is reconstructed from analytics rather than logged. Everything since is row-level provable, which is also why I can quote the numbers above without hedging. Stack: Laravel 13, Blade, Postgres, Valkey, single VPS. Typical client rebuilds on this stack take 2-4 weeks; content engines compound for 6-12 months before traffic triples.',
                'image' => '/images/projects/project-2.png',
                'tags' => 'Web, Laravel, SaaS',
                'link' => 'https://saasnext.in/',
                'featured' => true,
                'sort_order' => 2,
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
                'sort_order' => 3,
            ],
        ];

        Project::query()->delete();

        foreach ($projects as $project) {
            Project::create($project);
        }

        $this->command?->info('Seeded '.count($projects).' projects.');
    }
}
