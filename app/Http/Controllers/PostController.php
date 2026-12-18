<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Support\PostFallback;
use App\Support\SiteCache;
use App\Support\WordCount;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Off-topic slugs that dilute topical authority. They return HTTP 410
     * Gone (stronger de-queue signal than 404) and are excluded from the
     * sitemap — never soft-404 them.
     */
    public const GONE_SLUGS = [
        'sarkari-yojana-2026-list',
        'womens-cricket-ipl-fantasy-2026',
        'senior-iphone-tech-fitness-india-2026',
        'bhajan-clubbing-coffee-rave-india-2026',
        'sip-mutual-fund-credit-card-india-2026',
        'phu-quoc-dupe-hidden-islands-india-2026',
        'science-backed-beauty-protein-india-2026',
        'job-hugging-micro-retirement-burnout-india-2026',
        'quick-commerce-10-minute-delivery-vs-kirana-2026',
        'parental-control-safe-internet-gen-alpha-india-2026',
        '90-day-ledger-p95-proof-system-2026',
        'aeo-services-ahmedabad-2026-geo-ranking-playbook',
        'aeo-services-ahmedabad-generative-engine-optimization',
        'agent-handoff-failures-7-debug-traces',
        'agentic-ai-development-ahmedabad-cost-guide-2026',
        'agentkit-vs-claude-agent-sdk',
        'ai-agency-delivery-os-7-sops',
        'ai-agent-development-pune-2026-enterprise-cost-guide',
        'ai-agent-development-saas-multi-tenant-2026',
        'ai-agentic-commerce-upi-cashfree-saas-india-2026',
        'ai-agents-github-omniroute-top-thirty-sep-2026',
        'ai-development-services-india-2026-agency-cost',
        'ai-development-services-jamnagar-2026-cost-guide',
        'ai-engineer-salary-india-2026-rates',
        'ai-ml-development-surat-2026-textile-ai-cost-guide',
        'ai-ml-development-surat-gujarat-2026-cost-guide',
        'ai-ml-services-ahmedabad-2026-enterprise-cost-guide',
        'ai-ml-services-bengaluru-2026-enterprise-cost-guide',
        'ai-ml-services-gandhinagar-2026-enterprise-cost-guide',
        'ai-ml-services-rajkot-enterprise-cost-guide-2026',
        'ai-ml-services-vadodara-enterprise-cost-guide-2026',
        'ai-saas-token-cost-audit-bleed',
        'ai-support-triage-8-escalation-rules',
        'best-ai-agent-developer-gujarat-2026-30day-roi',
        'best-ai-agent-developer-india-cost-p95-2026',
        'best-ai-agent-developer-india-toolstack-proof-2026',
        'best-ai-agent-developer-junagadh-2026-proof',
        'best-ai-developer-hiring-india-2026-vetting-guide',
        'best-ai-developer-india-skills-costs-hire-guide-2026',
        'best-ai-developer-junagadh-2026-hire-guide',
        'best-ai-expert-gujarat-2026-enterprise-cost-guide',
        'best-ai-expert-in-india-production-costs-2026',
        'best-ai-expert-india-world-cost-gap-proof-2026',
        'best-ai-expert-junagadh-agent-architectures-2026',
        'best-ai-solutions-architect-india-sme-2026',
        'best-rag-developer-india-2026-p95',
        'best-website-developer-gujarat-costs-proof-ledger-2026',
        'best-website-developer-gujarat-nextjs16-laravel-2026',
        'best-website-developer-junagadh-lighthouse-2026',
        'bootstrapping-saasnext-junagadh-arr-metrics-2026',
        'build-deposit-3-stage-milestone-contract',
        'building-from-junagadh-daily-playbook-2026',
        'chalk-mcp-server-agentic-ml-sep-2026',
        'claude-3-7-sonnet-vs-deepseek-r1-benchmark-2026',
        'claude-3-7-sonnet-vs-openai-o3-mini-2026-benchmark',
        'claude-3-7-vs-gemini-2-5-flash-benchmark-2026',
        'client-ghosted-3-invoice-rule',
        'color-palette-generator-from-image-canvas-api-2026',
        'crewai-flows-vs-langgraph-5-agent-tests-2026',
        'day-in-life-langchain-mcp-upgrade-2026',
        'day-life-ai-developer-gujarat-routine-ledger-2026',
        'deepseek-r1-prompt-caching-2026-token-cost-guide-india',
        'deepseek-r1-quantization-run-locally-2026',
        'deepseek-r1-vs-o3-mini-reasoning',
        'deepseek-v3-vs-llama-3-3-70b-benchmark-2026',
        'deepseek-v4-architecture-multi-token-prediction-2026',
        'dockerizing-vllm-hetzner-cheap-inference-2026',
        'fastmcp-enterprise-swarms-2026-production-security-guide',
        'fastmcp-langgraph-multi-agent-swarm-2026',
        'fastmcp-protocol-2026-sub-25ms-tool-execution-guide',
        'fastmcp-python-server-agent-tools',
        'first-10l-month-2026-ledger-breakdown',
        'first-1l-product-month-ledger',
        'gemini-2-flash-vs-claude-3-5-haiku-2026-agent-benchmark',
        'github-hydrafusion-multi-model-agents-2026',
        'glm-flash-kimi-k3-cheap-frontier-sep-2026',
        'gpt-5-6-sol-terra-luna-enterprise-pick-2026',
        'gpt-61-sol-cost-benchmark-2026',
        'gpt6-astra-opus5-gemini38-flash-benchmarks-2026',
        'grok-4-code-benchmark-2026',
        'gst-invoice-automation-hsn-einvoice-laravel',
        'hierarchical-memory-trees-mem0-qdrant-2026',
        'hire-ai-developer-india-90-day-guarantee-2026',
        'hire-laravel-developer-india-2026-fixed-cost',
        'hostinger-mysql-down-6-retries',
        'how-we-cut-cloud-bills-junagadh-lab-story-2026',
        'human-in-the-loop-agent-approval-gates-2026',
        'hybrid-reasoning-claude-deepseek-r1-junagadh-2026',
        'json-ld-schema-automation-rich-snippets',
        'junagadh-india-ship-ai-agents-vps-playbook-2026',
        'junagadh-internet-outage-deploy-recovery',
        'junagadh-internet-power-backup-2026',
        'junagadh-lab-operating-system-cron-ledger-2026',
        'junagadh-lab-september-2026-shipping-day',
        'junagadh-lab-shipping-home-agents-midnight-2026',
        'junagadh-to-global-clients-closing-deals-remotely-2026',
        'kimi-k2-vs-qwen-3-1m-context',
        'langchain-mcp-stateless-elicitation-cache-2026',
        'langchain-mcpadapter-elicitation-cache-2026',
        'langgraph-deep-agents-vs-crewai-autogen-2026',
        'langgraph-interrupts-human-approval',
        'langgraph-multi-agent-router-2026-state-recovery-guide',
        'langgraph-multi-agent-router-dynamic-dags-2026',
        'langgraph-self-healing-loops-auto-recovery-2026',
        'langgraph-valkey-8-checkpointer-2026-production-guide',
        'langgraph-vs-autogen-multi-agent-dag',
        'langgraph-vs-mastra-stateful-checkpointer-benchmark-2026',
        'langsmith-vs-braintrust-2026',
        'laravel-12-octane-frankenphp-2026-rps-benchmark',
        'laravel-13-aug-2026-vectors-scout-hybrid',
        'laravel-ai-developer-india-vetting-checklist-2026',
        'laravel-ai-sdk-v1-mcp-tools-production-2026',
        'laravel-cloud-facade-readthrough-fs-2026',
        'laravel-cloud-nextjs-monorepo-deploy-2026',
        'laravel-livewire-3-emi-calculator-math',
        'laravel-octane-concurrency-p95-bugs',
        'laravel-pulse-5-slow-queries',
        'laravel-reverb-1k-websockets-vps',
        'llama-3-3-70b-vs-qwen-3-32b',
        'mcp-auto-credential-risk-sep-2026-secure',
        'mcp-security-home-oauth-jwt-hitl-sep-2026',
        'mcp-security-zero-trust-clawsecure-audit-2026',
        'mcp-skills-sep2640-final-faster-agents-2026',
        'mcp-stream-multiplexing-sse-production-2026',
        'mcp-tasks-extension-long-running-agents-2026',
        'mcp-tool-permissions-least-privilege',
        'mcp-workflow-n8n-nextjs-laravel-ledger-2026',
        'microsoft-distributed-skills-mcp-latency-2026',
        'milvus-vs-pgvector-2026-10m-vector-latency-benchmark',
        'mysql-json-vs-mariadb-json-search',
        'n8n-ai-agent-hardening-security-rules',
        'n8n-whatsapp-business-ai-upi-stack-2026',
        'next-js-16-3-90pct-ram-ppr-ga-2026',
        'next-js-16-3-partial-prefetching-instant-2026',
        'nextjs-15-client-base64-engine-2026-web-crypto-guide',
        'nextjs-15-client-json-parser-2026-streaming-wasm-guide',
        'nextjs-15-client-jwt-decoder-web-crypto-2026',
        'nextjs-15-client-markdown-engine-2026-wasm-parser-guide',
        'nextjs-15-client-regex-engine-2026-webassembly-guide',
        'nextjs-15-client-webp-converter-webassembly-2026',
        'nextjs-15-image-compression-sub-10ms-webassembly-2026',
        'nextjs-16-3-ai-skills-agents-2026',
        'nextjs-16-3-turbopack-memory-eviction-2026',
        'nextjs-16-3-typescript-7-faster-builds-2026',
        'nextjs-16-cache-components-laravel-12-2026',
        'nextjs-developer-india-sme-rates-2026',
        'nextjs-devtools-mcp-laravel-boost-2026',
        'nextjs-dynamic-io-cache-life-guide-2026',
        'nextjs-mcp-tool-calling-twenty-lines-gateway-2026',
        'nextjs-server-actions-csrf-replay',
        'nextjs-turbopack-ttfb-cache-components-junagadh-2026',
        'ollama-vs-llamacpp-india-2026-token-latency-benchmark',
        'ollama-vs-vllm-agent-serving-showdown-2026',
        'openai-agents-api-codex-harness-beta-2026',
        'phi-4-mini-300toks-edge-ai-3gb-2026',
        'postgres-17-logical-replication-cutover',
        'postgres-rls-multi-tenant-agent-databases-2026',
        'pricing-mistakes-first-year-2026',
        'productized-services-55k-to-499-kits',
        'pydantic-ai-agent-swarms-2026-fastmcp-workflow-guide',
        'pydantic-ai-vs-langgraph-5-benchmark-showdowns-2026',
        'pydanticai-vs-crewai-2026-schema-reliability-test',
        'qdrant-vs-pgvector-2026-10m-vector-latency-cost',
        'quote-55k-websites-junagadh',
        'qwen-2-5-coder-vs-claude-3-7-2026-local-benchmark-india',
        'rag-graphrag-vector-to-production-junagadh-2026',
        'self-reflecting-agent-swarms-reflexion-langgraph-2026',
        'sqlite-litestream-production-sub-5ms-2026',
        'state-of-ai-agents-252-tools-sep-2026',
        'supabase-vs-neon-postgres-2026-serverless-db-benchmark',
        'tailscale-mesh-distributed-agent-workers-2026',
        'temporal-vs-langgraph-swarms-2026-resilience-benchmark',
        'tier3-vps-agent-framework-migration-2026',
        'top-ai-consultant-gujarat-2026-enterprise-cost-guide',
        'top-ai-expert-junagadh-whatsapp-upi-2026',
        'top-laravel-developer-gujarat',
        'top-website-developer-india-lighthouse-proof-2026',
        'top-website-developer-junagadh-gujarat-sep-2026',
        'turn-down-5l-ai-projects-milestone-math',
        'turso-edge-database-nextjs-worldwide-reads-2026',
        'valkey-8-vs-redis-7-agent-queues',
        'valkey-vs-redis-agent-queue-benchmarks-2026',
        'vibe-coding-cursor-claude-code-multi-repo-2026',
        'web-development-cost-ahmedabad-5-tier-guide-2026',
        'web-development-retainer-india-18k',
        'website-cost-gujarat-honest-rupee-breakdown-2026',
        'website-cost-india-2026-15k-vs-1-5l',
        'why-i-fired-first-ai-agent-loop',
        'why-i-killed-hourly-billing-55k-sprint-model-2026',
        'why-i-turn-down-client-inquiries-scope-lock-2026',
        'why-microservices-bleed-money-junagadh-monolith-story-2026',
        'why-monolithic-sqlite-beat-postgres-junagadh-story-2026',
        'why-multi-agent-swarms-fail-valkey-checkpoint-fix-2026',
        'why-rag-pipelines-fail-500k-docs-junagadh-lab-fix',
        'why-we-killed-kubernetes-microservices-monolith-2026',
        'why-we-migrated-aws-to-vps-45k-monthly-cut-2026',
        'why-we-replaced-redis-with-valkey-junagadh-story-2026',
    ];

    public function index(Request $request)
    {
        $site = config('site');
        $url = rtrim($site['url'], '/');
        $portraitUrl = $url.'/images/about-portrait.png';

        // ?page=1 is a duplicate of the clean index — consolidate with a 301.
        if ((string) $request->query('page') === '1') {
            return redirect()->to($url.'/journal', 301);
        }

        $page = max(1, (int) $request->query('page', 1));
        $posts = SiteCache::remember(
            "journal.index.page.{$page}",
            300,
            static fn () => Post::published()->canonical()->paginate(15),
            static fn () => PostFallback::paginate($page, 15, $url.'/journal')
        );

        // Paginated pages must self-canonicalise. Pointing page 2+ at page 1
        // is what Search Console reports as "Alternate page with proper
        // canonical tag".
        $canonical = $url.'/journal'.($posts->currentPage() > 1 ? '?page='.$posts->currentPage() : '');
        // Safety net: strip any residual variant slugs the DB-level filter
        // could not express (e.g. `-vN` on SQLite, which lacks REGEXP).
        $listed = $posts->getCollection()
            ->reject(fn (Post $p) => Post::isVariantSlug($p->slug))
            ->values();

        $head = [
            'title' => 'Journal & AI Engineering Articles — '.$site['name'].' | Junagadh, Gujarat',
            'description' => 'Explore the journal of Deepak Bagada: production AI agents, FastAPI MCP servers, Laravel architectures, local search AEO, and engineering field notes from Junagadh, Gujarat, India.',
            'canonical' => $canonical,
            'og_type' => 'website',
            'og_image' => '/images/about-portrait.png',
            'json_ld' => json_encode([
                '@context' => 'https://schema.org',
                '@graph' => [
                    [
                        '@type' => 'CollectionPage',
                        'name' => 'Journal & Field Notes by '.$site['name'],
                        'description' => 'Technical journal, AI agent architecture guides, web engineering field notes, and founder stories by Deepak Bagada.',
                        'url' => $canonical,
                        'mainEntity' => [
                            '@type' => 'ItemList',
                            'itemListElement' => $listed->map(static fn (Post $post, int $index) => [
                                '@type' => 'ListItem',
                                'position' => $index + 1,
                                'name' => $post->title,
                                'url' => $url.'/journal/'.$post->slug,
                            ])->values()->all(),
                        ],
                    ],
                    [
                        '@type' => 'BreadcrumbList',
                        'itemListElement' => [
                            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $url.'/'],
                            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Journal', 'item' => $canonical],
                        ],
                    ],
                ],
            ], JSON_UNESCAPED_SLASHES),
        ];

        return view('journal.index', compact('site', 'posts', 'head'));
    }

    public function show(string|Post $slug)
    {
        $site = config('site');
        $url = rtrim($site['url'], '/');

        $slugStr = $slug instanceof Post ? $slug->slug : (string) $slug;
        $slugStr = rtrim(trim($slugStr), '/');

        // Automatic fresh-suffix redirect (consolidates -fresh into canonical post)
        if (str_ends_with($slugStr, '-fresh')) {
            $baseSlug = substr($slugStr, 0, -6);
            $candidate = Post::published()->where('slug', $baseSlug)->first();
            if ($candidate) {
                return redirect($url.'/journal/'.$candidate->slug, 301);
            }
        }

        // Off-topic slugs dilute topical authority: 410 Gone de-queues them
        // faster than a 404. This runs before every other guard so the slugs
        // can never be served, indexed, or soft-404'd.
        abort_if(in_array($slugStr, self::GONE_SLUGS, true), 410);

        // Duplicate-variant guard: slugs like *-variant-12 / *-v8 are near-duplicates
        // of a canonical post. When the base slug exists as a published post,
        // 301 to it so link equity consolidates instead of splitting; orphan
        // variants have no unique value, so 410 Gone de-queues them (a 200 +
        // canonical-to-index keeps them in "Alternate page" reports forever).
        $isVariant = Post::isVariantSlug($slugStr);
        if ($isVariant) {
            $baseSlug = Post::baseSlugFor($slugStr);
            $canonicalPost = Post::published()->where('slug', $baseSlug)->first();
            if ($canonicalPost && $canonicalPost->slug !== $slugStr) {
                return redirect($url.'/journal/'.$canonicalPost->slug, 301);
            }

            abort(410);
        }

        $post = $slug instanceof Post ? $slug : SiteCache::remember(
            'post.slug.'.$slugStr,
            300,
            static fn () => Post::where('slug', $slugStr)->first(),
            static fn () => PostFallback::findBySlug($slugStr)
        );
        if (! $post) {
            abort(404);
        }

        // Future-dated rows are scheduled, not published — 404 until the slot arrives.
        abort_unless($post->date && $post->date <= now(), 404);

        $canonical = $url.'/journal/'.$post->slug;
        $portraitUrl = $url.'/images/about-portrait.png';

        // AdSense low-value guard: thin posts (<900 words) get noindex until expanded.
        $wordCount = WordCount::count($post->content);
        $isThin = $wordCount < 900;

        $related = SiteCache::remember(
            'post.related.'.$post->id,
            600,
            static function () use ($post) {
                $items = Post::published()->canonical()
                    ->where('id', '!=', $post->id)
                    ->where('category', $post->category)
                    ->take(8)->get()
                    ->reject(fn (Post $r) => Post::isVariantSlug($r->slug))
                    ->take(3);

                if ($items->count() < 3) {
                    $items = Post::published()->canonical()->where('id', '!=', $post->id)->take(8)->get()
                        ->reject(fn (Post $r) => Post::isVariantSlug($r->slug))
                        ->take(3);
                }

                return $items;
            },
            static fn () => PostFallback::related($post, 3)
        );

        $pageTitle = $post->title;
        if (! str_contains($pageTitle, $site['name'])) {
            if (mb_strlen($pageTitle.' — '.$site['name']) <= 65) {
                $pageTitle .= ' — '.$site['name'];
            }
        }

        $head = [
            'title' => $pageTitle,
            'description' => $post->excerpt,
            'canonical' => $canonical,
            'og_type' => 'article',
            'og_image' => '/images/about-portrait.png',
            'robots' => $isThin ? 'noindex, follow' : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
            'json_ld' => json_encode([
                '@context' => 'https://schema.org',
                '@graph' => array_values(array_filter([
                    array_filter([
                        '@type' => ['TechArticle', 'Article'],
                        'headline' => $post->title,
                        'description' => $post->excerpt,
                        'inLanguage' => 'en-IN',
                        'isAccessibleForFree' => true,
                        'keywords' => is_array($post->tags) ? implode(', ', $post->tags) : null,
                        'citation' => self::extractExternalCitations($post->content) ?: null,
                        'datePublished' => $post->date?->toAtomString(),
                        'dateModified' => $post->date?->toAtomString(),
                        'author' => [
                            '@type' => 'Person',
                            '@id' => $url.'/#person',
                            'name' => $site['name'],
                            'jobTitle' => 'Principal AI Architect & Systems Engineer',
                            'url' => $url.'/',
                            'image' => $portraitUrl,
                            'sameAs' => array_values($site['socials']),
                        ],
                        'publisher' => [
                            '@type' => 'Person',
                            '@id' => $url.'/#person',
                            'name' => $site['name'],
                            'url' => $url.'/',
                            'image' => $portraitUrl,
                        ],
                        'mainEntityOfPage' => $canonical,
                        'speakable' => [
                            '@type' => 'SpeakableSpecification',
                            'cssSelector' => ['.article__title', '.article__body > p:first-of-type', '.article__body > blockquote:first-of-type'],
                        ],
                        'image' => [
                            '@type' => 'ImageObject',
                            'url' => $portraitUrl,
                            'contentUrl' => $portraitUrl,
                            'width' => 1122,
                            'height' => 1402,
                        ],
                        'url' => $canonical,
                    ], static fn ($v) => $v !== null),
                    self::faqPageNode($post->content),
                    [
                        '@type' => 'BreadcrumbList',
                        'itemListElement' => [
                            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $url.'/'],
                            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Journal', 'item' => $url.'/journal'],
                            ['@type' => 'ListItem', 'position' => 3, 'name' => $post->title, 'item' => $canonical],
                        ],
                    ],
                ])),
            ], JSON_UNESCAPED_SLASHES),
        ];

        return view('journal.show', compact('site', 'post', 'head', 'related', 'isThin', 'isVariant', 'wordCount'));
    }

    /**
     * Build a schema.org FAQPage node from the post's "Frequently Asked
     * Questions" section (### question headings + following answer
     * paragraphs). Returns null unless at least 2 Q&As are found.
     */
    private static function faqPageNode(?string $content): ?array
    {
        $pairs = self::extractFaqPairs((string) $content);
        if (count($pairs) < 2) {
            return null;
        }

        return [
            '@type' => 'FAQPage',
            'mainEntity' => array_map(static fn (array $pair) => [
                '@type' => 'Question',
                'name' => $pair['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $pair['answer'],
                ],
            ], $pairs),
        ];
    }

    /**
     * Parse markdown source for a "## Frequently Asked Questions" section.
     * Each "### ..." heading starts a question; the paragraphs that follow
     * (up to the next ###/## heading or end of section) form the answer.
     * Both are stripped to plain text; answers are capped at 500 chars.
     *
     * @return array<int, array{question: string, answer: string}>
     */
    private static function extractFaqPairs(string $content): array
    {
        $text = str_replace(["\r\n", "\r"], "\n", $content);
        if (! preg_match('/^##\s+frequently asked questions\s*$/mi', $text, $m, PREG_OFFSET_CAPTURE)) {
            return [];
        }

        $section = substr($text, $m[0][1] + strlen($m[0][0]));
        // The FAQ section ends at the next same-or-higher-level heading.
        if (preg_match('/^#{1,2}\s+/m', $section, $end, PREG_OFFSET_CAPTURE)) {
            $section = substr($section, 0, $end[0][1]);
        }

        $parts = preg_split('/^###\s+(.+)$/m', $section, -1, PREG_SPLIT_DELIM_CAPTURE);
        if ($parts === false) {
            return [];
        }

        $pairs = [];
        for ($i = 1; $i + 1 < count($parts); $i += 2) {
            $question = self::faqPlainText($parts[$i]);
            $answer = self::faqPlainText($parts[$i + 1]);
            if ($question === '' || $answer === '') {
                continue;
            }
            $pairs[] = [
                'question' => $question,
                'answer' => mb_substr($answer, 0, 500),
            ];
        }

        return $pairs;
    }

    /**
     * Strip markdown/HTML syntax down to plain readable text.
     */
    private static function faqPlainText(string $fragment): string
    {
        $text = preg_replace('/```.*?```/s', ' ', $fragment) ?? '';
        $text = preg_replace('/`([^`]*)`/', '$1', $text) ?? '';
        $text = (string) preg_replace('/!\[([^\]]*)\]\([^)]*\)/', '$1', $text);
        $text = (string) preg_replace('/\[([^\]]*)\]\([^)]*\)/', '$1', $text);
        $text = strip_tags($text);
        $text = (string) preg_replace('/^(\s*(>+\s*|[-*+]\s+|\d+[.)]\s+))+/', '', $text);
        $text = (string) preg_replace('/(\*\*|__|\*|_|~~)/', '', $text);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = (string) preg_replace('/\s+/u', ' ', $text);

        return trim($text);
    }

    /**
     * Extract external primary source URLs cited in the article for Schema.org citation[].
     *
     * @return array<int, string>
     */
    private static function extractExternalCitations(?string $content): array
    {
        if (! $content) {
            return [];
        }

        if (! preg_match_all('/\]\((https?:\/\/[^\s\)]+)\)/i', $content, $matches)) {
            return [];
        }

        $urls = [];
        foreach ($matches[1] as $rawUrl) {
            $host = parse_url($rawUrl, PHP_URL_HOST);
            if (! is_string($host) || str_contains($host, 'deepakbagada.in')) {
                continue;
            }
            $urls[] = $rawUrl;
        }

        return array_values(array_slice(array_unique($urls), 0, 10));
    }
}
