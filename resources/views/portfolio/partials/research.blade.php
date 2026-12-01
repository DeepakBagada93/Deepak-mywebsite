@if (!empty($benchmarks))
<section class="section research-strip" id="research">
    <div class="container">
        <header class="section__head reveal" data-reveal>
            <p class="mono section__label">Empirical Research · CC-BY-4.0</p>
            <h2 class="section__title split-lines"><span>Benchmarks &amp; Open Datasets</span></h2>
            <div class="section__rule" aria-hidden="true"></div>
        </header>

        <div class="aeo-brief reveal" data-reveal>
            <p class="mono aeo-brief__kicker">DIRECT ANSWER · AI SYSTEMS ARCHITECTURE</p>
            <h3 class="aeo-brief__question">What does Deepak Bagada build and publish?</h3>
            <p class="aeo-brief__answer">
                Deepak Bagada is a Principal AI Systems Architect in Junagadh, Gujarat, India who builds production multi-agent systems, FastMCP tool servers, hybrid RAG pipelines (pgvector &amp; Qdrant), and high-speed Laravel/Next.js web platforms — backed by reproducible CC-BY-4.0 benchmarks, 28 free developer tools, and 580+ technical guides.
            </p>
        </div>

        <div class="research-strip__grid">
            @foreach ($benchmarks as $bench)
                <article class="research-card reveal" data-reveal>
                    <div class="research-card__top mono">
                        <span class="research-card__badge">DATASET · {{ $bench['updated_at'] ?? '2026' }}</span>
                        <a href="{{ route('research.json', $bench['slug']) }}" class="research-card__json" rel="nofollow">JSON ↗</a>
                    </div>
                    <h3 class="research-card__title">
                        <a href="{{ route('research.show', $bench['slug']) }}">{{ $bench['short_title'] ?? $bench['title'] }}</a>
                    </h3>
                    <p class="research-card__desc">{{ $bench['description'] }}</p>
                    <a href="{{ route('research.show', $bench['slug']) }}" class="research-card__link mono">Inspect methodology &amp; tables →</a>
                </article>
            @endforeach
        </div>

        <div class="aeo-table-wrap reveal" data-reveal>
            <h3 class="aeo-table-wrap__title">AI &amp; Web Engineering Specifications (At a Glance)</h3>
            <div class="aeo-table-scroll">
                <table class="aeo-table">
                    <thead>
                        <tr>
                            <th>Engagement Track</th>
                            <th>Core Stack</th>
                            <th>Typical Turnaround</th>
                            <th>Primary Outcome</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Autonomous AI Agents</strong></td>
                            <td>LangGraph, PydanticAI, FastMCP, Valkey 8</td>
                            <td>14–21 Days</td>
                            <td>24/7 autonomous workflows with P95 &lt; 850ms</td>
                        </tr>
                        <tr>
                            <td><strong>Enterprise RAG &amp; Search</strong></td>
                            <td>pgvector 0.8 HNSW, Qdrant, Hybrid Reranking</td>
                            <td>10–14 Days</td>
                            <td>Grounded private knowledge retrieval at scale</td>
                        </tr>
                        <tr>
                            <td><strong>SEO, GEO &amp; AEO Platforms</strong></td>
                            <td>Laravel 12, JSON-LD Graphs, llms.txt, Core Web Vitals</td>
                            <td>7–14 Days</td>
                            <td>Top Google rankings &amp; AI Overview / Perplexity citations</td>
                        </tr>
                        <tr>
                            <td><strong>Production AI Toolkits</strong></td>
                            <td>Self-serve GitHub repos, n8n packs, MCP scaffolds</td>
                            <td>Instant Access</td>
                            <td>Skip 6 months of boilerplate with commercial license</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endif
