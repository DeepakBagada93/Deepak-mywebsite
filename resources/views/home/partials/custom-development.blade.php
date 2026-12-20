@php
    $managedPlans = [
        [
            'kicker' => 'Build + Monthly Ops',
            'name' => 'Starter Website',
            'desc' => 'We design, build, and host your custom business website on SaaSNext.',
            'price' => '₹4,999',
            'featured' => false,
            'cta' => 'Start Starter plan',
            'url' => $urls['signup'].'?plan=managed-starter',
            'features' => [
                'Custom responsive site (up to 5 pages)',
                'Hosted on SaaSNext Edge infrastructure',
                'Custom domain, SSL & daily backups',
                '2 content or UI updates / month',
                '24/7 uptime monitoring + email alerts',
            ],
        ],
        [
            'kicker' => 'Build + Monthly Ops',
            'name' => 'Growth Business & AI',
            'desc' => 'Custom website or web app with an embedded AI agent, managed monthly.',
            'price' => '₹11,999',
            'featured' => true,
            'cta' => 'Choose Growth',
            'url' => $urls['signup'].'?plan=managed-growth',
            'features' => [
                'Custom multi-page site or web app',
                'Embedded AI lead / support agent',
                'Managed SQL database & Object Storage',
                'Up to 8 feature or content updates / month',
                'SEO setup, analytics & rollback protection',
                'Priority WhatsApp & email support',
            ],
        ],
        [
            'kicker' => 'Dedicated Ops',
            'name' => 'Custom Web App / SaaS',
            'desc' => 'Full-stack custom product, AI workflows, and dedicated monthly engineering.',
            'price' => '₹24,999',
            'featured' => false,
            'cta' => 'Book discovery call',
            'url' => 'mailto:hello@saasnext.in?subject=Custom%20Web%20App%20%26%20Monthly%20Plan',
            'features' => [
                'Full-stack web app, portal, or micro-SaaS',
                'Dedicated staging & production pipelines',
                'Custom AI agent workflows & integrations',
                'Ongoing monthly feature sprints & patches',
                'Verified backup drills + SLA monitoring',
            ],
        ],
    ];
@endphp

<section class="sn-section" id="custom-development" aria-labelledby="sn-managed-title">
    <div class="sn-container">
        <header class="sn-section__head sn-section__head--center" data-sn-reveal>
            <span class="sn-eyebrow sn-eyebrow--center">Custom Website Development</span>
            <h2 class="sn-h2" id="sn-managed-title">Want us to build &amp; manage it monthly?</h2>
            <p class="sn-lede">
                We create your custom website, web app, or AI-enabled product and manage hosting, updates, backups, and uptime every month on SaaSNext infrastructure.
            </p>
        </header>

        <div class="sn-managed-grid">
            @foreach ($managedPlans as $plan)
                <article class="sn-managed-card {{ $plan['featured'] ? 'sn-managed-card--featured' : '' }}" data-sn-reveal style="--sn-delay:{{ $loop->index * 70 }}ms">
                    @if ($plan['featured'])
                        <span class="sn-price-card__badge">Most popular</span>
                    @endif
                    <span class="sn-managed-card__kicker">{{ $plan['kicker'] }}</span>
                    <h3>{{ $plan['name'] }}</h3>
                    <p class="sn-managed-card__desc">{{ $plan['desc'] }}</p>
                    <div class="sn-price">
                        <span class="sn-price__amount">{{ $plan['price'] }}</span>
                        <span class="sn-price__period">/ month</span>
                    </div>
                    <ul class="sn-checks">
                        @foreach ($plan['features'] as $feature)
                            <li>
                                @include('home.partials.icon', ['name' => 'check'])
                                <span>{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <a class="sn-btn {{ $plan['featured'] ? 'sn-btn--primary' : 'sn-btn--outline' }} sn-btn--block" href="{{ $plan['url'] }}" @if (!str_starts_with($plan['url'], 'mailto:')) target="_blank" rel="noopener" @endif>
                        {{ $plan['cta'] }}
                    </a>
                </article>
            @endforeach
        </div>
    </div>
</section>
