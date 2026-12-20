@php
    $plans = [
        [
            'name' => 'Free',
            'desc' => 'Ship your first real project with unlimited MCP operations forever.',
            'price' => '₹0',
            'period' => '/ lifetime',
            'featured' => false,
            'cta' => 'Start free forever',
            'url' => $urls['signup'],
            'features' => [
                '1 live project on *.saasnext.in',
                'Unlimited MCP operations (lifetime)',
                'Basic Frontend / SEO / AEO audit preview',
                '100 MB Managed SQL · 1 GB Object Storage',
                'Instant edge deployments + 7-day history',
            ],
        ],
        [
            'name' => 'Developer',
            'desc' => 'For solo devs & indie hackers shipping multiple projects.',
            'price' => '₹499',
            'period' => '/ month',
            'featured' => false,
            'cta' => 'Choose Developer',
            'url' => $urls['signup'].'?plan=developer',
            'features' => [
                '5 live projects · Unlimited MCP ops',
                'Frontend Skill (CWV + WCAG 2.2 AA)',
                'SEO Skill (Meta, Sitemap, JSON-LD)',
                '1 custom domain + automatic TLS',
                '500 MB Managed SQL · 10 GB Storage',
                'Uptime checks + 14-day release history',
            ],
        ],
        [
            'name' => 'Builder',
            'desc' => 'Production sites, apps, and agents that need reliability.',
            'price' => '₹1,999',
            'period' => '/ month',
            'featured' => true,
            'cta' => 'Choose Builder',
            'url' => $urls['signup'].'?plan=builder',
            'features' => [
                '20 live projects · Unlimited MCP ops',
                'All 4 Skills: Frontend, SEO, Backend & AEO/GEO',
                'Backend Skill (OWASP API + Edge Security)',
                'AEO/GEO Skill (llms.txt + FAQPage citations)',
                'Unlimited custom domains + daily backups',
                '2 GB Managed SQL · 50 GB Storage',
            ],
        ],
        [
            'name' => 'Agency',
            'desc' => 'Client work and teams under one operational roof.',
            'price' => '₹5,999',
            'period' => '/ month',
            'featured' => false,
            'cta' => 'Choose Agency',
            'url' => $urls['signup'].'?plan=agency',
            'features' => [
                '100 projects across client workspaces',
                'All 4 Skills + Custom Brand Skill Overrides',
                'Unlimited MCP operations (lifetime)',
                '10 GB Managed SQL · 250 GB Storage',
                'Team roles & approval permissions',
                'Client-level billing + full audit trail',
            ],
        ],
    ];
@endphp

<section class="sn-section sn-section--surface" id="pricing" aria-labelledby="sn-pricing-title">
    <div class="sn-container">
        <header class="sn-section__head sn-section__head--center" data-sn-reveal>
            <span class="sn-eyebrow sn-eyebrow--center">Pricing</span>
            <h2 class="sn-h2" id="sn-pricing-title">Unlimited MCP forever.<br>Pay only as you scale.</h2>
            <p class="sn-lede">
                Bring your coding agent and model keys with zero markup. Start free for life with unlimited MCP operations, and upgrade only when you add more projects, domains, or team seats.
            </p>
        </header>

        <div class="sn-pricing-grid">
            @foreach ($plans as $plan)
                <article class="sn-price-card {{ $plan['featured'] ? 'sn-price-card--featured' : '' }}" data-sn-reveal style="--sn-delay:{{ $loop->index * 60 }}ms">
                    @if ($plan['featured'])
                        <span class="sn-price-card__badge">Recommended</span>
                    @endif
                    <h3>{{ $plan['name'] }}</h3>
                    <p class="sn-price-card__desc">{{ $plan['desc'] }}</p>
                    <div class="sn-price">
                        <span class="sn-price__amount">{{ $plan['price'] }}</span>
                        <span class="sn-price__period">{{ $plan['period'] }}</span>
                    </div>
                    <ul class="sn-checks">
                        @foreach ($plan['features'] as $feature)
                            <li>
                                @include('home.partials.icon', ['name' => 'check'])
                                <span>{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <a class="sn-btn {{ $plan['featured'] ? 'sn-btn--primary' : 'sn-btn--outline' }} sn-btn--block" href="{{ $plan['url'] }}" target="_blank" rel="noopener">
                        {{ $plan['cta'] }}
                    </a>
                </article>
            @endforeach
        </div>

        <p class="sn-pricing-note" data-sn-reveal>
            <strong>Buy or inquire right from chat:</strong> Connect <code>https://mcp.saasnext.in/mcp</code> in Claude, ChatGPT, or Antigravity to call <code>list_plans</code>, <code>contact_saasnext</code>, or <code>create_checkout_link</code>. Builder &amp; Agency plans also include <a href="{{ $urls['curro'] }}" target="_blank" rel="noopener">Curro Brand Brain</a> perks.
        </p>
    </div>
</section>
