@extends('layouts.app')

@section('content')
<section class="ep-services-page">
    <div class="container">
        {{-- Editorial Hero --}}
        <header class="ep-services-hero">
            <div class="ep-eyebrow ep-eyebrow--accent">
                <span class="ep-eyebrow__dot" aria-hidden="true"></span>
                <span>Principal Engineering Services · {{ $site['location'] }} &amp; Global</span>
            </div>
            <h1 class="ep-services-hero__title">
                Production Websites, AI Systems &amp; <em>AEO / SEO / GEO Engines.</em>
            </h1>
            <p class="ep-services-hero__lede">
                I partner with founders, agencies, and engineering teams to build fast full-stack web platforms, autonomous multi-agent workflows, and search-to-citation content systems engineered to rank on Google and get cited across Perplexity, ChatGPT Search, Claude, and Gemini.
            </p>
            <div class="ep-services-hero__actions">
                <a class="btn-ep-accent" href="{{ route('legal.contact') }}">
                    <span>Book Architecture Call →</span>
                </a>
                <a class="btn-ep-secondary" href="{{ route('products.index') }}">
                    <span>Explore Self-Serve Toolkits</span>
                </a>
            </div>
        </header>

        {{-- AEO · SEO · GEO Tri-Engine Content System --}}
        <section class="ep-tri-engine" aria-label="AEO, SEO, and GEO Content System">
            <div class="ep-section-head" data-reveal style="margin-bottom:24px;">
                <div>
                    <span class="ep-eyebrow ep-eyebrow--accent">The Visibility Architecture</span>
                    <h2 class="ep-section-title" style="font-size:clamp(1.65rem,3vw,2.35rem);">
                        One Unified Content System: <em>SEO + AEO + GEO.</em>
                    </h2>
                    <p class="ep-section-sub">
                        Traditional SEO alone misses zero-click AI answers. Every platform and content engine we ship is wired for all three discovery layers simultaneously.
                    </p>
                </div>
            </div>

            <div class="ep-tri-grid">
                <article class="ep-tri-card" data-reveal>
                    <div class="ep-tri-card__top">
                        <span class="mono ep-tri-card__code">01 · SEO</span>
                        <span class="ep-tri-card__pill">Google &amp; Bing</span>
                    </div>
                    <h3 class="ep-tri-card__title">Search Engine Optimization</h3>
                    <p class="ep-tri-card__desc">
                        Technical crawl architecture, sub-850ms TTFB, programmatic internal linking, and commercial-intent topic clusters built to capture high-CTR organic rankings.
                    </p>
                    <ul class="ep-tri-card__list">
                        <li>✓ Clean canonicals, sitemaps &amp; Indexing API</li>
                        <li>✓ Core Web Vitals &amp; zero-bloat HTML</li>
                        <li>✓ High-intent comparison &amp; money pages</li>
                    </ul>
                </article>

                <article class="ep-tri-card ep-tri-card--accent" data-reveal>
                    <div class="ep-tri-card__top">
                        <span class="mono ep-tri-card__code">02 · AEO</span>
                        <span class="ep-tri-card__pill">AI Overviews &amp; Snippets</span>
                    </div>
                    <h3 class="ep-tri-card__title">Answer Engine Optimization</h3>
                    <p class="ep-tri-card__desc">
                        Conversational question-matched subheadings, 40–60 word direct-answer definitions, and strict Schema.org JSON-LD graphs built for instant extraction.
                    </p>
                    <ul class="ep-tri-card__list">
                        <li>✓ Service, FAQPage &amp; HowTo JSON-LD</li>
                        <li>✓ Entity-first summary &amp; spec tables</li>
                        <li>✓ Zero-fluff, verifiable claim density</li>
                    </ul>
                </article>

                <article class="ep-tri-card" data-reveal>
                    <div class="ep-tri-card__top">
                        <span class="mono ep-tri-card__code">03 · GEO</span>
                        <span class="ep-tri-card__pill">Perplexity · ChatGPT · Claude</span>
                    </div>
                    <h3 class="ep-tri-card__title">Generative Engine Optimization</h3>
                    <p class="ep-tri-card__desc">
                        Machine-readable <code>llms.txt</code> &amp; <code>llms-full.txt</code> grounding, empirical benchmarks, and primary-source co-citation graphs that LLMs trust and cite.
                    </p>
                    <ul class="ep-tri-card__list">
                        <li>✓ Native <code>/llms.txt</code> &amp; <code>/llms-full.txt</code></li>
                        <li>✓ Empirical latency &amp; cost benchmarks</li>
                        <li>✓ Authoritative Person &amp; Brand knowledge graph</li>
                    </ul>
                </article>
            </div>
        </section>

        {{-- Core Services Grid --}}
        <section class="ep-services-list-wrap" aria-label="Core Services">
            <div class="ep-section-head" data-reveal style="margin-bottom:24px;">
                <div>
                    <span class="ep-eyebrow">Core Engineering Disciplines</span>
                    <h2 class="ep-section-title" style="font-size:clamp(1.65rem,3vw,2.35rem);">
                        Pick the system you need built.
                    </h2>
                </div>
                <a href="{{ route('legal.contact') }}" class="btn-ep-secondary btn-ep-sm">
                    <span>Request Custom Scope →</span>
                </a>
            </div>

            <div class="ep-services-grid">
                @foreach ($services as $index => $service)
                    <a class="ep-service-card" data-reveal href="{{ route('services.show', $service->slug) }}">
                        <div class="ep-service-card__top">
                            <span class="mono ep-service-card__num">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="mono ep-service-card__kicker">{{ strtoupper($service->kicker) }}</span>
                        </div>
                        <h3 class="ep-service-card__title">{{ $service->title }}</h3>
                        <p class="ep-service-card__desc">{{ $service->tagline }}</p>
                        <div class="ep-service-card__foot">
                            <span class="mono">Explore architecture &amp; deliverables</span>
                            <span aria-hidden="true">→</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- 4-Step Delivery Pipeline --}}
        <section class="ep-pipeline" data-reveal aria-label="How We Ship">
            <div class="ep-pipeline__head">
                <span class="mono ep-pipeline__kicker">Execution Protocol</span>
                <h2 class="ep-pipeline__title">From audit to live production in 2–6 weeks.</h2>
            </div>
            <div class="ep-pipeline__grid">
                <div class="ep-pipeline__step">
                    <span class="mono ep-pipeline__num">01</span>
                    <h3>Audit &amp; Entity Map</h3>
                    <p>Map your codebase, crawl health, target buyer queries, and AI citation gaps.</p>
                </div>
                <div class="ep-pipeline__step">
                    <span class="mono ep-pipeline__num">02</span>
                    <h3>System Architecture</h3>
                    <p>Design the Laravel/Python stack, agent workflows, and JSON-LD schema graph.</p>
                </div>
                <div class="ep-pipeline__step">
                    <span class="mono ep-pipeline__num">03</span>
                    <h3>Build &amp; Grounding</h3>
                    <p>Ship clean, tested production code with <code>llms.txt</code> and AEO content blocks.</p>
                </div>
                <div class="ep-pipeline__step">
                    <span class="mono ep-pipeline__num">04</span>
                    <h3>Index &amp; Scale</h3>
                    <p>Push via Google Indexing API, monitor GSC/AI citations, and hand over full ownership.</p>
                </div>
            </div>
        </section>

        {{-- AEO FAQ Section --}}
        @php
            $serviceFaqs = [
                'What is the difference between SEO, AEO, and GEO?' => 'SEO ranks your pages in traditional search results like Google and Bing. AEO (Answer Engine Optimization) structures content with concise definitions and Schema.org JSON-LD so featured snippets and Google AI Overviews extract your answers. GEO (Generative Engine Optimization) grounds your site with llms.txt, empirical benchmarks, and entity graphs so ChatGPT Search, Perplexity, Claude, and Gemini cite your brand directly.',
                'How long does a custom AI, web, or AEO/GEO build take?' => 'Focused AEO/GEO content systems and high-converting storefronts ship in 2–3 weeks. Full-stack Laravel web applications and custom multi-agent AI pipelines typically ship in 3–6 weeks with full source code ownership.',
                'Do you work only in Junagadh/Gujarat or remotely?' => 'I am based in Junagadh, Gujarat, and work with founders, SMEs, and agencies across India (Bengaluru, Mumbai, Delhi NCR, Ahmedabad, Pune) and globally.',
                'Should I buy a toolkit from the store or book a custom build?' => 'If you have an internal developer and want to skip months of boilerplate, start with a commercial toolkit from /products. If you want a tailored system engineered and deployed directly into your stack, book an architecture call.',
            ];
        @endphp
        <section class="ep-services-faq" data-reveal>
            <div class="store__faq" style="margin-top:0;padding-top:0;border-top:none;">
                <div class="store__faq-head">
                    <p class="mono section__label">Direct Answers</p>
                    <h2 class="store__faq-title">Scope, timelines &amp; AEO/GEO clarity.</h2>
                </div>
                <div class="store__faq-list">
                    @foreach ($serviceFaqs as $q => $a)
                        <details class="store__faq-item" {{ $loop->first ? 'open' : '' }}>
                            <summary>{{ $q }}</summary>
                            <p>{{ $a }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>

        <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($serviceFaqs)->map(static fn (string $a, string $q) => [
                '@type' => 'Question',
                'name' => $q,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a],
            ])->values()->all(),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
        </script>

        {{-- Bottom Obsidian CTA --}}
        <div class="store__cta" data-reveal style="margin-top:56px;">
            <div>
                <h2 class="store__cta-title">Ready to build your AI, Web, or AEO/GEO system?</h2>
                <p class="store__cta-desc">Share your stack and target outcomes. Get a concrete architecture plan and timeline within 24 hours.</p>
            </div>
            <div style="display:flex;gap:12px;flex-wrap:wrap;">
                <a class="btn-ep-accent" href="{{ route('legal.contact') }}">Start a Project →</a>
                <a class="btn-ep-secondary" href="{{ route('products.index') }}" style="background:rgba(255,255,255,0.08);border-color:rgba(255,255,255,0.22);color:#ffffff;">Browse Toolkits</a>
            </div>
        </div>
    </div>
</section>
@endsection
