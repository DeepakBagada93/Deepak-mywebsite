@php
    $projects = [
        [
            'name' => 'Curro',
            'domain' => 'curro.in',
            'url' => $urls['curro'],
            'initial' => 'C',
            'theme' => 'orange',
            'tagline' => 'GEO / AEO & AI Knowledge Platform',
            'desc' => 'India-first Generative Engine Optimization, autonomous RAG builder, and MCP brand-context platform — built and managed on SaaSNext infrastructure.',
            'tags' => ['Edge Compute', 'Managed SQL', 'MCP Server', 'Daily Backups'],
        ],
        [
            'name' => 'TriqFlow',
            'domain' => 'triqflow.com',
            'url' => $urls['triqflow'],
            'initial' => 'T',
            'theme' => 'cyan',
            'tagline' => 'AI Intelligence & Automation Platform',
            'desc' => 'Global AI engineering, MCP tutorials, verified automation blueprints, and workflow marketplace — deployed and operated on SaaSNext.',
            'tags' => ['Edge Compute', 'Object Storage', 'Agent Workflows', 'Uptime Ops'],
        ],
    ];
@endphp

<section class="sn-section sn-section--surface" id="production" aria-labelledby="sn-production-title">
    <div class="sn-container">
        <header class="sn-section__head" data-sn-reveal>
            <span class="sn-eyebrow">Live in production</span>
            <h2 class="sn-h2" id="sn-production-title">Built &amp; managed on SaaSNext infrastructure</h2>
            <p class="sn-lede">Real platforms running on our stack.</p>
        </header>

        <div class="sn-live-grid">
            @foreach ($projects as $project)
                <article class="sn-project-card sn-project-card--{{ $project['theme'] }}" data-sn-reveal style="--sn-delay:{{ $loop->index * 80 }}ms">
                    <div class="sn-project-card__top">
                        <div class="sn-project-card__identity">
                            <span class="sn-project-mark" aria-hidden="true">{{ $project['initial'] }}</span>
                            <div>
                                <h3>{{ $project['name'] }}</h3>
                                <a href="{{ $project['url'] }}" target="_blank" rel="noopener">{{ $project['domain'] }} <span aria-hidden="true">↗</span></a>
                            </div>
                        </div>
                        <span class="sn-live"><i aria-hidden="true"></i> Live</span>
                    </div>

                    <p class="sn-project-card__tagline">{{ $project['tagline'] }}</p>
                    <p class="sn-project-card__desc">{{ $project['desc'] }}</p>

                    <div class="sn-plugin-tags sn-project-card__tags" aria-label="Infrastructure used">
                        @foreach ($project['tags'] as $tag)
                            <span>{{ $tag }}</span>
                        @endforeach
                    </div>
                </article>
            @endforeach
        </div>

        <p class="sn-currency-note" data-sn-reveal>
            Priced in INR (₹) for Indian developers and agencies — pay via UPI, RuPay, or cards with GST-ready invoices. Provider costs are passed through transparently and itemised before they are billed.
        </p>
    </div>
</section>
