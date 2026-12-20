@php
    $plugins = [
        [
            'cmd' => 'deploy_website',
            'icon' => 'globe',
            'title' => 'Websites & Full-Stack Apps',
            'desc' => 'Ship marketing sites, Next.js apps, and client portals straight from your agent with instant preview URLs and zero-downtime rollbacks.',
            'tags' => ['Edge Compute', 'Preview URLs', 'Custom Domains'],
        ],
        [
            'cmd' => 'deploy_agent',
            'icon' => 'bot',
            'title' => 'AI Agents & Micro AI Apps',
            'desc' => 'Run autonomous agents, webhook runners, and micro AI tools in isolated containers with encrypted model keys and spend caps.',
            'tags' => ['Agent Runtime', 'Encrypted Secrets', 'Webhook Routes'],
        ],
        [
            'cmd' => 'provision_database',
            'icon' => 'database',
            'title' => 'Managed SQL & Postgres',
            'desc' => 'Provision serverless SQL or Postgres databases on approval, run Drizzle migrations safely, and take pre-migration snapshots automatically.',
            'tags' => ['Managed SQL', 'Safe Migrations', 'Health Checks'],
        ],
        [
            'cmd' => 'attach_storage',
            'icon' => 'bucket',
            'title' => 'Object Storage & Media',
            'desc' => 'Attach per-project storage buckets for user uploads, build artifacts, and generated assets with signed URLs and usage metering.',
            'tags' => ['Object Storage', 'Signed URLs', 'Lifecycle Rules'],
        ],
        [
            'cmd' => 'attach_queues',
            'icon' => 'queue',
            'title' => 'Edge State & Background Queues',
            'desc' => 'Add low-latency key-value state, rate limiting, and reliable background job queues for long-running AI and webhook workflows.',
            'tags' => ['Edge KV', 'Job Queues', 'Stateful Actors'],
        ],
        [
            'cmd' => 'configure_ops',
            'icon' => 'settings',
            'title' => 'Domains, TLS & Verified Backups',
            'desc' => 'Verify domain ownership, issue TLS automatically, schedule checksum-verified backups, and monitor uptime from one MCP control plane.',
            'tags' => ['Auto TLS', 'Restore Drills', 'Uptime Alerts'],
        ],
    ];

    $skills = [
        ['title' => 'Frontend Skill', 'plan' => 'Developer+', 'desc' => 'Core Web Vitals (LCP/INP/CLS) & WCAG 2.2 AA accessibility.'],
        ['title' => 'SEO Skill', 'plan' => 'Developer+', 'desc' => 'Meta tags, canonicals, OpenGraph, robots.txt & sitemap.xml.'],
        ['title' => 'Backend Skill', 'plan' => 'Builder+', 'desc' => 'OWASP API Top 10, Zod validation, BOLA & edge security headers.'],
        ['title' => 'AEO / GEO Skill', 'plan' => 'Builder+', 'desc' => 'llms.txt v2.1, FAQPage JSON-LD & answer-first AI citations.'],
    ];
@endphp

<section class="sn-section sn-section--surface" id="plugins" aria-labelledby="sn-plugins-title">
    <div class="sn-container">
        <header class="sn-section__head sn-section__head--split" data-sn-reveal>
            <div>
                <span class="sn-eyebrow">Infrastructure Plugins</span>
                <h2 class="sn-h2" id="sn-plugins-title">One MCP endpoint.<br>Every building block.</h2>
                <p class="sn-lede">
                    Your agent composes websites, web apps, AI agents, and micro AI apps using SaaSNext infrastructure plugins — all provisioned, metered, and managed inside your workspace.
                </p>
            </div>
            <div class="sn-endpoint-card" aria-label="SaaSNext MCP endpoint and plugin count">
                <span class="sn-endpoint-card__dot" aria-hidden="true"></span>
                <code>mcp.saasnext.in/mcp</code>
                <span class="sn-chip">6 core plugins</span>
            </div>
        </header>

        <div class="sn-plugin-grid">
            @foreach ($plugins as $plugin)
                <article class="sn-plugin-card" data-sn-reveal style="--sn-delay:{{ ($loop->index % 3) * 70 }}ms">
                    <div class="sn-plugin-card__head">
                        <code class="sn-plugin-cmd">{{ $plugin['cmd'] }}</code>
                        <span class="sn-icon-box sn-icon-box--sm">
                            @include('home.partials.icon', ['name' => $plugin['icon']])
                        </span>
                    </div>
                    <h3>{{ $plugin['title'] }}</h3>
                    <p>{{ $plugin['desc'] }}</p>
                    <div class="sn-plugin-tags" aria-label="Included capabilities">
                        @foreach ($plugin['tags'] as $tag)
                            <span>{{ $tag }}</span>
                        @endforeach
                    </div>
                </article>
            @endforeach
        </div>

        <div class="sn-skills-panel" data-sn-reveal>
            <div class="sn-skills-panel__head">
                <div>
                    <span class="sn-eyebrow">Enhancement Skills <span class="sn-dot-sep" aria-hidden="true">·</span> Plan-Unlocked</span>
                    <h3>Not just hosting — upgrade your site quality directly via MCP</h3>
                </div>
                <code class="sn-inline-code">audit_website · get_enhancement_skill · generate_growth_assets</code>
            </div>

            <div class="sn-skill-grid">
                @foreach ($skills as $skill)
                    <article class="sn-skill-card">
                        <div class="sn-skill-card__top">
                            <h4>{{ $skill['title'] }}</h4>
                            <span class="sn-plan-badge {{ str_contains($skill['plan'], 'Builder') ? 'sn-plan-badge--builder' : '' }}">{{ $skill['plan'] }}</span>
                        </div>
                        <p>{{ $skill['desc'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
