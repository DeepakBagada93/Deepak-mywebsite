@extends('layouts.app')

@section('content')
<section class="section store" id="store" style="padding:clamp(40px,5vw,68px) 0 80px;background:#ffffff;">
    <div class="container">
        {{-- Editorial Storefront Header --}}
        <div class="ep-section-head" style="margin-bottom:36px;padding-bottom:28px;border-bottom:1px solid var(--ep-border);">
            <div>
                <div class="ep-eyebrow ep-eyebrow--accent">
                    <span class="ep-eyebrow__dot" aria-hidden="true"></span>
                    <span>Production AI Toolkits · Commercial License</span>
                </div>
                <h1 class="ep-section-title" style="font-size:clamp(2.25rem,4.6vw,3.6rem);margin-top:14px;">
                    Deploy Proven AI Systems. <em style="color:var(--ep-accent);font-style:italic;">Skip Months of Build.</em>
                </h1>
                <p class="ep-section-sub" style="max-width:68ch;">
                    Production-hardened agent skills, MCP server kits, n8n workflows, and SEO/GEO growth engines. Instant download, lifetime repo updates, commercial license, and a 14-day money-back guarantee.
                </p>
            </div>
            <div style="display:flex;flex-direction:column;align-items:flex-end;gap:10px;">
                @include('products.partials.currency-switch')
                <a href="{{ route('products.track') }}" class="mono" style="font-size:0.74rem;color:var(--ep-accent);font-weight:600;text-decoration:underline;text-underline-offset:4px;">
                    Already purchased? Track your order →
                </a>
            </div>
        </div>

        {{-- Featured Bundle Spotlight --}}
        @php
            $spotlight = $featured->firstWhere('is_bundle', true) ?? $featured->first();
            $spInr = $spotlight ? \App\Support\Money::priceFor($spotlight, 'INR') : 0;
            $spUsd = $spotlight ? \App\Support\Money::priceFor($spotlight, 'USD') : 0;
            $spCompareInr = $spotlight ? \App\Support\Money::compareFor($spotlight, 'INR') : 0;
            $spCompareUsd = $spotlight ? \App\Support\Money::compareFor($spotlight, 'USD') : 0;
        @endphp
        @if ($spotlight)
        <div class="ep-spotlight">
            <div>
                <span class="ep-spotlight__badge">★ Flagship Bundle · {{ strtoupper($spotlight['category']) }}</span>
                <h2 class="ep-spotlight__title">{{ $spotlight['title'] }}</h2>
                <p class="ep-spotlight__desc">{{ $spotlight['tagline'] }}</p>

                <ul class="ep-spotlight__list">
                    @foreach (array_slice($spotlight['deliverables'], 0, 4) as $item)
                        <li>
                            <span style="color:#34d399;font-weight:700;" aria-hidden="true">✓</span>
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="ep-spotlight__box">
                <p class="mono" style="font-size:0.68rem;color:#94a3b8;margin-bottom:8px;">INSTANT ACCESS · COMMERCIAL LICENSE</p>
                <div class="ep-spotlight__price-row">
                    <span class="ep-spotlight__price-now">
                        <span data-cur="USD">{{ \App\Support\Money::format($spUsd, 'USD') }}</span>
                        <span data-cur="INR">{{ \App\Support\Money::format($spInr, 'INR') }}</span>
                    </span>
                    @if ($spCompareInr > 0 && $spCompareUsd > 0)
                        <span class="ep-spotlight__price-was">
                            <span data-cur="USD">{{ \App\Support\Money::format($spCompareUsd, 'USD') }}</span>
                            <span data-cur="INR">{{ \App\Support\Money::format($spCompareInr, 'INR') }}</span>
                        </span>
                        <span class="ep-spotlight__save">
                            <span data-cur="USD">Save {{ \App\Support\Money::format($spCompareUsd - $spUsd, 'USD') }}</span>
                            <span data-cur="INR">Save {{ \App\Support\Money::format($spCompareInr - $spInr, 'INR') }}</span>
                        </span>
                    @endif
                </div>

                <div style="display:flex;flex-direction:column;gap:10px;">
                    <a class="btn-ep-accent" href="{{ route('products.checkout.single', $spotlight['slug']) }}" style="width:100%;">
                        <span>Get Instant Access →</span>
                    </a>
                    <a class="btn-ep-secondary" href="{{ route('products.show', $spotlight['slug']) }}" style="width:100%;background:rgba(255,255,255,0.06);border-color:rgba(255,255,255,0.2);color:#ffffff;">
                        <span>Inspect Full Deliverables</span>
                    </a>
                </div>
                <p class="mono" style="font-size:0.66rem;color:#94a3b8;margin-top:12px;text-align:center;">
                    UPI · Cards · Netbanking · 14-Day Guarantee
                </p>
            </div>
        </div>
        @endif

        {{-- Interactive Category Filter, Search & Sort Bar --}}
        <div class="ep-filter-bar" id="store-filter-bar">
            <div class="ep-filter-pills">
                <a href="{{ route('products.index') }}" class="ep-filter-pill {{ ! $activeCategory ? 'is-active' : '' }}">
                    All ({{ $categories->sum->count() }})
                </a>
                @foreach ($categories as $catName => $catProducts)
                    @php $catSlug = $catProducts->first()['category_slug']; @endphp
                    <a href="{{ route('products.index') }}?category={{ $catSlug }}"
                       class="ep-filter-pill {{ $activeCategory === $catSlug ? 'is-active' : '' }}">
                        {{ $catProducts->first()['icon'] }} {{ $catName }} ({{ $catProducts->count() }})
                    </a>
                @endforeach
            </div>

            <div class="ep-filter-controls">
                <input type="search" id="store-search-input" class="ep-filter-input" placeholder="Search toolkits, MCP, n8n..." aria-label="Filter toolkits by keyword">
                <select id="store-sort-select" class="ep-filter-select" aria-label="Sort toolkits">
                    <option value="featured">Sort: Featured</option>
                    <option value="price-asc">Price: Low to High</option>
                    <option value="price-desc">Price: High to Low</option>
                </select>
            </div>
        </div>

        {{-- Product Grid --}}
        <div class="ep-product-grid" id="store-product-grid">
            @foreach ($filtered as $product)
                @include('products.partials.card', ['product' => $product])
            @endforeach
        </div>
        <p id="store-empty-state" style="display:none;text-align:center;padding:48px 20px;color:var(--ep-muted);font-size:1rem;">
            No toolkits match your filter. <button type="button" id="store-reset-filter" style="color:var(--ep-accent);text-decoration:underline;font-weight:600;">Reset search</button>
        </p>

        {{-- Bundle Comparison --}}
        @if ($spotlight && $spotlight['is_bundle'])
        @php $single = $paid->where('is_bundle', false)->sortBy('price_inr')->first(); @endphp
        <div class="store__compare" style="margin-top:56px;">
            <div class="store__compare-head">
                <p class="mono section__label">Compare Options</p>
                <h2 class="store__compare-title">Single Toolkit vs. Full Bundle vs. Custom Build</h2>
            </div>
            <div class="store__compare-scroll">
                <table class="store__compare-table">
                    <thead>
                        <tr>
                            <th scope="col">Option</th>
                            <th scope="col">Best for</th>
                            <th scope="col">Price</th>
                            <th scope="col">Time to deploy</th>
                            <th scope="col">Ownership</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">One toolkit</th>
                            <td>One specific bottleneck</td>
                            <td>{{ $single ? \App\Support\Money::format(\App\Support\Money::priceFor($single, 'INR'), 'INR') : 'From '.\App\Support\Money::format(\App\Support\Money::priceFor($spotlight, 'INR'), 'INR') }}</td>
                            <td>Same day</td>
                            <td>Commercial license</td>
                        </tr>
                        <tr class="is-highlight">
                            <th scope="row">The bundle</th>
                            <td>The full production stack</td>
                            <td>{{ \App\Support\Money::format(\App\Support\Money::priceFor($spotlight, 'INR'), 'INR') }} <s>{{ \App\Support\Money::format(\App\Support\Money::compareFor($spotlight, 'INR'), 'INR') }}</s></td>
                            <td>Same day</td>
                            <td>Commercial license + 12 months updates</td>
                        </tr>
                        <tr>
                            <th scope="row">Custom build</th>
                            <td>Your exact stack and workflow</td>
                            <td>Scoped per project</td>
                            <td>2–6 weeks</td>
                            <td>Your codebase</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="store__compare-foot">
                <a class="btn-ep-primary" href="{{ route('products.checkout.single', $spotlight['slug']) }}">Get the bundle →</a>
                <a class="mono" href="{{ route('legal.contact') }}">Or scope a custom build →</a>
            </div>
        </div>
        @endif

        {{-- Guarantee strip --}}
        <div class="store__trust">
            <div class="store__trust-item"><span>🔒</span><div><strong>Secure payments</strong><small>Razorpay · International cards, UPI &amp; netbanking</small></div></div>
            <div class="store__trust-item"><span>⚡</span><div><strong>Instant email delivery</strong><small>Download link emailed right after payment — no account</small></div></div>
            <div class="store__trust-item"><span>♻️</span><div><strong>Lifetime updates</strong><small>Free major-version upgrades</small></div></div>
            <div class="store__trust-item"><span>🛠️</span><div><strong>Commercial license</strong><small>Unlimited client &amp; personal use</small></div></div>
        </div>

        {{-- Store FAQ --}}
        <div class="store__faq">
            <div class="store__faq-head">
                <p class="mono section__label">Store FAQ</p>
                <h2 class="store__faq-title">Delivery, license, refunds and support.</h2>
            </div>
            <div class="store__faq-list">
                @foreach ($storeFaqs as $question => $answer)
                    <details class="store__faq-item">
                        <summary>{{ $question }}</summary>
                        <p>{{ $answer }}</p>
                    </details>
                @endforeach
            </div>
        </div>

        {{-- FAQ schema --}}
        <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($storeFaqs)->map(static fn (string $answer, string $question) => [
                '@type' => 'Question',
                'name' => $question,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer],
            ])->values()->all(),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
        </script>

        {{-- Custom build CTA --}}
        <div class="store__cta">
            <div>
                <h3 class="store__cta-title">Need a custom build instead?</h3>
                <p class="store__cta-desc">These toolkits are extracted from real client architectures. Need a custom system tailored to your stack? Let's talk.</p>
            </div>
            <a class="btn-ep-primary" href="{{ route('legal.contact') }}">Book Architecture Call →</a>
        </div>
    </div>
</section>

@php
    $analyticsItems = collect($filtered)->map(static fn (array $p) => [
        'item_id' => $p['slug'],
        'item_name' => $p['title'],
        'price' => \App\Support\Money::priceFor($p, $storeCurrency),
        'currency' => $storeCurrency,
        'quantity' => 1,
    ])->values();
@endphp
<script>
(function () {
    var items = @json($analyticsItems);
    if (!items.length) return;
    if (typeof window.gtag === 'function') {
        window.gtag('event', 'view_item_list', {
            item_list_id: 'store',
            item_list_name: 'AI Toolkits & Digital Products',
            items: items
        });
    }
    if (typeof window.fbq === 'function') {
        window.fbq('track', 'ViewContent', {
            content_ids: items.map(function (i) { return i.item_id; }),
            content_type: 'product',
            currency: items[0].currency,
            value: items.reduce(function (sum, i) { return sum + i.price; }, 0)
        });
    }
})();
</script>

@include('products.partials.checkout-modal')
@endsection
