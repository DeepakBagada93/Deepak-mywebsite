@extends('layouts.app')

@section('content')
@php
    $collection = $posts instanceof \Illuminate\Pagination\LengthAwarePaginator
        ? $posts->getCollection()
        : collect($posts);
    $featuredPost = ($posts instanceof \Illuminate\Pagination\LengthAwarePaginator && $posts->currentPage() === 1)
        ? $collection->first()
        : null;
    $remainingPosts = $featuredPost ? $collection->slice(1) : $collection;
    $journalCategories = $collection->pluck('category')->filter()->unique()->values();
    $journalFaqs = [
        'What topics does Deepak Bagada’s Engineering Journal cover?' => 'The journal publishes production teardowns on autonomous AI agents, Model Context Protocol (MCP) servers, hybrid RAG pipelines, Laravel & Python architecture, and technical SEO/GEO/AEO strategies tested in live systems.',
        'Are the AI benchmarks and code architectures tested in production?' => 'Yes. Every benchmark, latency figure, and workflow pattern is derived from real client deployments and empirical evaluations run by Deepak Bagada in Junagadh, Gujarat, India.',
        'Can I license or deploy these AI architectures directly?' => 'Yes. Ready-to-deploy toolkits, MCP server kits, and n8n hardening packs are available with a full commercial license in the Digital Products store, or you can book a custom architecture build.',
    ];
@endphp

<section class="ep-journal-page">
    <div class="container">
        {{-- Editorial Header --}}
        <header class="ep-section-head" style="padding-bottom:28px;border-bottom:1px solid var(--ep-border);margin-bottom:32px;">
            <div>
                <div class="ep-eyebrow ep-eyebrow--accent">
                    <span class="ep-eyebrow__dot" aria-hidden="true"></span>
                    <span>Engineering Journal · AI, MCP &amp; Web Architecture</span>
                </div>
                <h1 class="ep-section-title" style="font-size:clamp(2.25rem,4.6vw,3.5rem);margin-top:14px;">
                    Field Notes on <em style="color:var(--ep-accent);font-style:italic;">Production AI &amp; Scale.</em>
                </h1>
                <p class="ep-section-sub" style="max-width:68ch;">
                    Deep-dive architectural teardowns, autonomous multi-agent workflows, Model Context Protocol (MCP) implementations, and technical SEO/GEO/AEO research by <strong>{{ $site['name'] }}</strong>.
                </p>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <a href="{{ route('products.index') }}" class="btn-ep-accent btn-ep-sm">Explore AI Toolkits →</a>
                <a href="{{ route('research.index') }}" class="btn-ep-secondary btn-ep-sm">2026 Benchmarks</a>
            </div>
        </header>

        {{-- Featured Latest Dispatch --}}
        @if ($featuredPost)
        <article class="ep-journal-featured">
            <div>
                <span class="ep-spotlight__badge">Latest Dispatch · {{ strtoupper(($featuredPost->category ?? '') ?: 'AI Engineering') }}</span>
                <h2 class="ep-journal-featured__title">
                    <a href="{{ route('journal.show', $featuredPost->slug) }}">{{ $featuredPost->title }}</a>
                </h2>
                <p class="ep-journal-featured__excerpt">{{ $featuredPost->excerpt }}</p>
                <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
                    <a href="{{ route('journal.show', $featuredPost->slug) }}" class="btn-ep-accent btn-ep-sm">
                        <span>Read Full Breakdown →</span>
                    </a>
                    <span class="mono" style="font-size:0.7rem;color:#94a3b8;">
                        {{ $featuredPost->date?->format('d M Y') ?? '' }}
                        @if (!empty($featuredPost->read_time)) · {{ $featuredPost->read_time }} @endif
                    </span>
                </div>
            </div>
            <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.12);border-radius:12px;padding:22px;">
                <p class="mono" style="font-size:0.66rem;color:#60a5fa;margin-bottom:8px;">// DEPLOY THE CODE</p>
                <h3 style="font-family:var(--serif);font-size:1.25rem;color:#ffffff;margin:0 0 8px;">Want the production-ready kits?</h3>
                <p style="font-size:0.86rem;color:#cbd5e1;line-height:1.55;margin:0 0 16px;">
                    Skip boilerplate with 30+ pre-built AI agent skills, MCP server scaffolds, and n8n automation packs.
                </p>
                <a href="{{ route('products.index') }}" class="btn-ep-secondary btn-ep-sm" style="width:100%;background:rgba(255,255,255,0.08);border-color:rgba(255,255,255,0.2);color:#ffffff;">
                    Browse Digital Toolkits →
                </a>
            </div>
        </article>
        @endif

        {{-- Interactive Category Filter & Search --}}
        @if ($collection->isNotEmpty())
        <div class="ep-filter-bar">
            <div class="ep-filter-pills" id="journal-filter-pills">
                <button type="button" class="ep-filter-pill is-active" data-jcat="all">All Dispatches</button>
                @foreach ($journalCategories as $cat)
                    <button type="button" class="ep-filter-pill" data-jcat="{{ strtolower($cat) }}">{{ $cat }}</button>
                @endforeach
            </div>
            <div class="ep-filter-controls">
                <input type="search" id="journal-search-input" class="ep-filter-input" placeholder="Search articles, MCP, RAG, SEO..." aria-label="Search journal articles">
            </div>
        </div>
        @endif

        {{-- Article Grid --}}
        @if ($collection->isEmpty())
            <p class="mono" style="padding:32px 0;color:var(--ep-muted);">No journal entries published yet.</p>
        @else
            <div class="ep-journal-grid" id="journal-grid">
                @foreach ($remainingPosts as $post)
                    <a class="ep-journal-card"
                       href="{{ route('journal.show', $post->slug) }}"
                       data-journal-card
                       data-jcat="{{ strtolower(($post->category ?? '') ?: 'ai dev') }}"
                       data-jtitle="{{ strtolower($post->title . ' ' . $post->excerpt . ' ' . ($post->category ?? '')) }}">
                        <div>
                            <div class="ep-journal-card__meta">
                                <span class="ep-journal-card__cat">{{ ($post->category ?? '') ?: 'AI Engineering' }}</span>
                                <time datetime="{{ $post->date?->toAtomString() }}">{{ $post->date?->format('d M Y') ?? '' }}</time>
                                @if (!empty($post->read_time))
                                    <span>· {{ $post->read_time }}</span>
                                @endif
                            </div>
                            <h2 class="ep-journal-card__title">{{ $post->title }}</h2>
                            <p class="ep-journal-card__excerpt">{{ $post->excerpt }}</p>
                        </div>
                        <span class="ep-journal-card__link">Read article →</span>
                    </a>
                @endforeach
            </div>
            <p id="journal-empty-state" style="display:none;text-align:center;padding:40px 20px;color:var(--ep-muted);">
                No articles match your filter on this page.
            </p>
        @endif

        {{-- Pagination --}}
        @if ($posts instanceof \Illuminate\Pagination\LengthAwarePaginator && $posts->hasPages())
            <nav class="mono" style="margin-top:36px;display:flex;gap:16px;align-items:center;justify-content:center;" aria-label="Journal pages">
                @if ($posts->onFirstPage())
                    <span class="btn-ep-secondary btn-ep-sm" style="opacity:.4;pointer-events:none;">← Prev</span>
                @else
                    <a href="{{ $posts->previousPageUrl() }}" class="btn-ep-secondary btn-ep-sm">← Prev</a>
                @endif
                <span style="font-size:0.76rem;color:var(--ep-muted);">Page {{ $posts->currentPage() }} of {{ $posts->lastPage() }}</span>
                @if ($posts->hasMorePages())
                    <a href="{{ $posts->nextPageUrl() }}" class="btn-ep-secondary btn-ep-sm">Next →</a>
                @else
                    <span class="btn-ep-secondary btn-ep-sm" style="opacity:.4;pointer-events:none;">Next →</span>
                @endif
            </nav>
        @endif

        {{-- AEO / GEO Topical Authority Pillars --}}
        <section aria-label="Core Engineering Pillars" style="margin-top:56px;padding-top:40px;border-top:1px solid var(--ep-border);">
            <span class="ep-eyebrow">Topical Authority · Built for Engineers &amp; Founders</span>
            <h2 class="ep-section-title" style="font-size:clamp(1.65rem,3vw,2.25rem);margin-top:12px;">
                What We Research &amp; Ship
            </h2>
            <div class="ep-aeo-pillars" style="margin-top:24px;">
                <div class="ep-aeo-pillar">
                    <span class="mono" style="font-size:0.66rem;color:var(--ep-accent);font-weight:600;">01 // MULTI-AGENT SYSTEMS</span>
                    <h3>Autonomous AI Agents &amp; MCP</h3>
                    <p>Production patterns for LangGraph state machines, FastMCP tool servers, deterministic guardrails, and sub-second agent routing.</p>
                </div>
                <div class="ep-aeo-pillar">
                    <span class="mono" style="font-size:0.66rem;color:var(--ep-accent);font-weight:600;">02 // SEARCH &amp; CITATIONS</span>
                    <h3>Technical SEO, GEO &amp; AEO</h3>
                    <p>Structured schema graphs, llms.txt grounding, entity-first architecture, and answer-engine optimization that earns #1 AI citations.</p>
                </div>
                <div class="ep-aeo-pillar">
                    <span class="mono" style="font-size:0.66rem;color:var(--ep-accent);font-weight:600;">03 // FULL-STACK SYSTEMS</span>
                    <h3>Laravel, Python &amp; n8n Scale</h3>
                    <p>High-throughput web backends, Valkey caching, Razorpay/Cashfree commerce, and self-healing workflow automation.</p>
                </div>
            </div>
        </section>

        {{-- Journal FAQ (AEO & Rich Snippet Optimization) --}}
        <section class="store__faq" style="margin-top:48px;">
            <div class="store__faq-head">
                <p class="mono section__label">Journal FAQ</p>
                <h2 class="store__faq-title">About these engineering dispatches.</h2>
            </div>
            <div class="store__faq-list">
                @foreach ($journalFaqs as $question => $answer)
                    <details class="store__faq-item">
                        <summary>{{ $question }}</summary>
                        <p>{{ $answer }}</p>
                    </details>
                @endforeach
            </div>
        </section>

        <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($journalFaqs)->map(static fn (string $answer, string $question) => [
                '@type' => 'Question',
                'name' => $question,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer],
            ])->values()->all(),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
        </script>

        {{-- Newsletter --}}
        <div style="margin-top: 48px;">
            @include('partials.newsletter', [
                'theme' => 'light',
                'source' => 'journal_index',
                'label' => '// THE WEEKLY DISPATCH',
                'title' => 'Get New Field Notes In Your Inbox',
                'description' => 'Subscribe to receive deep architectural breakdowns, autonomous agent workflows, and production web engineering dispatches.',
            ])
        </div>
    </div>
</section>

<script>
(function () {
    const grid = document.getElementById('journal-grid');
    if (!grid) return;
    const cards = Array.from(grid.querySelectorAll('[data-journal-card]'));
    const pills = Array.from(document.querySelectorAll('[data-jcat]'));
    const searchInput = document.getElementById('journal-search-input');
    const emptyState = document.getElementById('journal-empty-state');
    let activeCat = 'all';

    function filterJournal() {
        const q = (searchInput?.value || '').trim().toLowerCase();
        let visible = 0;
        cards.forEach((card) => {
            const cat = card.getAttribute('data-jcat') || '';
            const text = card.getAttribute('data-jtitle') || '';
            const catMatch = activeCat === 'all' || cat === activeCat;
            const queryMatch = !q || text.includes(q);
            const show = catMatch && queryMatch;
            card.style.display = show ? '' : 'none';
            if (show) visible++;
        });
        if (emptyState) emptyState.style.display = visible === 0 ? 'block' : 'none';
    }

    pills.forEach((pill) => {
        if (pill.tagName !== 'BUTTON') return;
        pill.addEventListener('click', () => {
            activeCat = pill.getAttribute('data-jcat') || 'all';
            pills.forEach((p) => { if (p.tagName === 'BUTTON') p.classList.toggle('is-active', p === pill); });
            filterJournal();
        });
    });
    if (searchInput) searchInput.addEventListener('input', filterJournal);
})();
</script>
@endsection
