@extends('layouts.app')

@section('content')
<article class="ep-service-detail">
    <div class="container">
        <nav class="store-detail__crumb mono" aria-label="Breadcrumb">
            <a href="/">Home</a> <span>/</span>
            <a href="{{ route('services.index') }}">Services</a> <span>/</span>
            <span>{{ $service->title }}</span>
        </nav>

        <div class="ep-service-detail__layout">
            {{-- Main Column --}}
            <div class="ep-service-detail__main">
                <header class="ep-service-detail__head">
                    <div class="ep-eyebrow ep-eyebrow--accent">
                        <span class="ep-eyebrow__dot" aria-hidden="true"></span>
                        <span>{{ strtoupper($service->kicker) }} · {{ $site['location'] }}</span>
                    </div>
                    <h1 class="ep-service-detail__title">{{ $service->title }}</h1>
                    <p class="ep-service-detail__tagline">{{ $service->tagline }}</p>
                </header>

                <div class="ep-service-detail__intro">
                    @foreach (preg_split("/\r?\n\r?\n/", trim($service->intro)) as $para)
                        <p>{{ $para }}</p>
                    @endforeach
                </div>

                <section class="ep-service-detail__block" data-reveal>
                    <h2 class="store-detail__h2">What’s included in this build</h2>
                    <div class="ep-offerings-grid">
                        @foreach ($service->offerings as $name => $desc)
                            <div class="ep-offering-card">
                                <div class="ep-offering-card__head">
                                    <span class="ep-offering-card__check" aria-hidden="true">✓</span>
                                    <h3>{{ $name }}</h3>
                                </div>
                                <p>{{ $desc }}</p>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="ep-service-detail__block" data-reveal>
                    <h2 class="store-detail__h2">Questions, answered</h2>
                    <div class="store__faq-list">
                        @foreach ($service->faq as $question => $answer)
                            <details class="store__faq-item" {{ $loop->first ? 'open' : '' }}>
                                <summary>{{ $question }}</summary>
                                <p>{{ $answer }}</p>
                            </details>
                        @endforeach
                    </div>
                </section>

                <section class="ep-service-detail__block" data-reveal>
                    <h2 class="store-detail__h2">Engineering Architecture &amp; Field Notes</h2>
                    <ul class="ep-field-notes">
                        @if ($service->slug === 'ai-development')
                            <li><a href="/journal/langchain-mcpadapter-elicitation-cache-2026">LangChain MCPAdapter: Elicitation and Cache Guide 2026</a> — Unified tool calling gateway for Next.js 15 and Laravel 13 with sub-40ms P95 latency.</li>
                            <li><a href="/journal/mcp-auth-cimd-oauth-guide-2026">MCP Auth Guide 2026: CIMD vs DCR for Agent Architectures</a> — Client ID Metadata Documents replacing DCR for enterprise agent security.</li>
                            <li><a href="/journal/pydantic-ai-vs-langgraph-5-benchmark-showdowns-2026">PydanticAI vs LangGraph: 5 Real Production Showdowns 2026</a> — 10,000-run empirical benchmark comparing schema validation and cyclic state graphs.</li>
                            <li><a href="/journal/slm-vs-llm-small-language-models-gujarat-sme-cost-2026">SLM vs LLM: Small Language Models Cost Guide for Indian SMEs</a> — Deploying private, low-latency 7B models on 4-core VPS nodes without cloud API bleed.</li>
                            <li><a href="/journal/ai-tools-india-2026">AI Tools in India 2026: Complete Cost &amp; Model Tiering Blueprint</a> — Practical pricing guide for models, agents, and vernacular workflows across India.</li>
                        @elseif ($service->slug === 'web-development')
                            <li><a href="/journal/laravel-pulse-5-slow-queries">Laravel Pulse 2026: 5 Slow Queries Killing P95 Latency</a> — Five MySQL query anti-patterns, composite indexing fixes, and before-after benchmarks.</li>
                            <li><a href="/journal/laravel-ai-sdk-v1-mcp-tools-production-2026">Laravel AI SDK v1: FastMCP Tools and Vector Search 2026</a> — Provider-agnostic LLM agents and pgvector HNSW similarity search on PHP 8.3.</li>
                            <li><a href="/journal/mysql-json-vs-mariadb-json-search">MySQL JSON vs MariaDB JSON Search: 3x Faster 2026</a> — Virtual generated columns and B-tree optimization for high-throughput JSON queries.</li>
                            <li><a href="/journal/laravel-livewire-3-emi-calculator-math">Laravel Livewire 3 EMI Calculator: Sub-5ms Math in 2026</a> — High-performance reactive amortization calculation engines.</li>
                        @elseif ($service->slug === 'automation-expert')
                            <li><a href="/journal/langchain-mcpadapter-elicitation-cache-2026">LangChain MCPAdapter: Elicitation and Cache Guide 2026</a> — FastMCP tool execution pipelines integrated with n8n workflow orchestrations.</li>
                            <li><a href="/journal/slm-vs-llm-small-language-models-gujarat-sme-cost-2026">SLM vs LLM: Small Language Models Cost Guide for Indian SMEs</a> — Hybrid routing architectures saving 70% on autonomous background queue workflows.</li>
                            <li><a href="/journal/agent-handoff-failures-7-debug-traces">Agent Handoff Failures: 7 Production Debug Traces</a> — Eliminating state loss and API loop desync in multi-agent handoffs.</li>
                        @else
                            <li><a href="/journal/ai-tools-india-2026">AI Tools in India 2026: Complete Cost &amp; Model Tiering Blueprint</a> — Practical pricing and deployment benchmarks for enterprise growth.</li>
                            <li><a href="/journal/best-ai-expert-in-india-production-costs-2026">Best AI Expert in India: Production Costs &amp; Architecture Ledger</a> — Production proof and case studies for enterprise software scaling.</li>
                        @endif
                    </ul>
                </section>
            </div>

            {{-- Sticky Conversion Sidebar --}}
            <aside class="ep-service-detail__aside">
                <div class="ep-service-box">
                    <span class="mono ep-service-box__kicker">Custom Engagement</span>
                    <h2 class="ep-service-box__title">Scope this build with {{ $site['name'] }}</h2>
                    <p class="ep-service-box__desc">Direct senior engineering — zero agency hand-offs, full source code ownership, and production SLA.</p>

                    <ul class="ep-service-box__specs mono">
                        <li><span>Delivery</span><strong>2–6 Weeks</strong></li>
                        <li><span>Coverage</span><strong>{{ is_array($service->area_served) ? implode(', ', array_slice($service->area_served, 0, 2)) : ($service->area_served ?: 'India & Global') }}</strong></li>
                        <li><span>Ownership</span><strong>100% Your Repo</strong></li>
                    </ul>

                    <a href="{{ route('legal.contact') }}" class="btn-ep-accent" style="width:100%;margin-bottom:10px;">
                        <span>Start a Project →</span>
                    </a>
                    <a href="{{ route('products.index') }}" class="btn-ep-secondary" style="width:100%;">
                        <span>Or Browse Toolkits</span>
                    </a>
                </div>

                @if (!empty($services) && count($services) > 1)
                <div class="ep-service-related">
                    <p class="mono ep-service-related__label">Other Services</p>
                    <ul class="ep-service-related__list">
                        @foreach ($services as $rel)
                            @if ($rel->slug !== $service->slug)
                                <li>
                                    <a href="{{ route('services.show', $rel->slug) }}">
                                        <strong>{{ $rel->title }}</strong>
                                        <span>→</span>
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
                @endif
            </aside>
        </div>
    </div>
</article>
@endsection
