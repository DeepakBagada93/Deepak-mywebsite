@if ($featuredProducts->isNotEmpty())
<section class="section home-products" id="products" style="padding:clamp(56px,6vw,88px) 0;background:#ffffff;">
    <div class="container">
        <div class="ep-section-head" data-reveal>
            <div>
                <span class="ep-eyebrow ep-eyebrow--accent">Production AI Toolkits · Commercial License</span>
                <h2 class="ep-section-title">
                    Deploy the system. <em style="color:var(--ep-accent);font-style:italic;">Skip 6 months of build.</em>
                </h2>
                <p class="ep-section-sub">
                    Battle-tested AI toolkits engineered for rapid deployment — autonomous agent swarms, MCP servers, context kernels, and self-healing n8n pipelines.
                </p>
            </div>
            <div style="display:flex;align-items:center;gap:12px;">
                @include('products.partials.currency-switch')
                <a class="btn-ep-secondary btn-ep-sm" href="{{ route('products.index') }}">
                    <span>View All Toolkits →</span>
                </a>
            </div>
        </div>

        <div class="ep-product-grid">
            @foreach ($featuredProducts as $product)
                @include('products.partials.card', ['product' => $product])
            @endforeach
        </div>

        <div data-reveal style="margin-top:36px;padding-top:24px;border-top:1px solid var(--ep-border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
            <div style="display:flex;gap:20px;flex-wrap:wrap;font-size:0.84rem;color:var(--ep-muted);font-weight:500;">
                <span>✓ Instant UPI, Cards &amp; International Checkout</span>
                <span>✓ 100% Commercial License</span>
                <span>✓ Lifetime Repo Updates</span>
            </div>
            <a class="btn-ep-primary" href="{{ route('products.index') }}">
                <span>Explore Full Storefront →</span>
            </a>
        </div>
    </div>
</section>
@endif
