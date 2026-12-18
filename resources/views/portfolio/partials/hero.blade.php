<section class="ep-hero" id="top">
    <div class="container">
        <div class="ep-hero__grid">
            {{-- Left Column: Personal Brand Positioning & Dual-Funnel CTAs --}}
            <div>
                <div class="ep-eyebrow">
                    <span class="ep-eyebrow__dot" aria-hidden="true"></span>
                    <span>Principal AI Systems Architect · India &amp; Global</span>
                </div>

                <h1 class="ep-hero__title">
                    Production AI Systems &amp; Toolkits, <em>Built to Ship.</em>
                </h1>

                <p class="ep-hero__lede">
                    I’m <strong>{{ $site['name'] }}</strong> — an AI Systems Architect and Full-Stack Engineer from Junagadh, Gujarat.
                    I help founders and engineering teams skip months of R&amp;D with <strong>battle-tested AI toolkits</strong> and
                    <strong>custom autonomous multi-agent systems</strong>.
                </p>

                <div class="ep-hero__actions">
                    <a class="btn-ep-accent" href="{{ route('products.index') }}">
                        <span>Explore AI Toolkits</span>
                        <span aria-hidden="true">→</span>
                    </a>
                    <a class="btn-ep-secondary" href="#contact" data-scroll>
                        <span>Book Architecture Call</span>
                    </a>
                    <a href="{{ route('research.index') }}" class="mono" style="font-size:0.74rem;color:var(--ep-muted);text-decoration:underline;text-underline-offset:4px;margin-left:4px;">
                        2026 Benchmarks
                    </a>
                </div>

                <div class="ep-hero__metrics">
                    <div>
                        <div class="ep-hero__metric-val">40+</div>
                        <div class="ep-hero__metric-lbl">Production Builds</div>
                    </div>
                    <div>
                        <div class="ep-hero__metric-val">30+</div>
                        <div class="ep-hero__metric-lbl">AI Toolkits Shipped</div>
                    </div>
                    <div>
                        <div class="ep-hero__metric-val">&lt; 850ms</div>
                        <div class="ep-hero__metric-lbl">P95 Agent Latency</div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Founder Portrait & Credibility Card --}}
            <aside aria-label="Deepak Bagada — AI Systems Architect">
                <div class="ep-portrait-card">
                    <div class="ep-portrait-card__media">
                        <picture>
                            <source srcset="/images/hero-architect-480.webp 480w, /images/hero-architect-720.webp 720w, /images/hero-architect.webp 896w"
                                    sizes="(max-width: 767px) 92vw, 420px"
                                    type="image/webp">
                            <img src="/images/hero-architect.jpg"
                                 alt="Deepak Bagada — Principal AI Systems Architect & Web Engineer"
                                 width="896"
                                 height="1200"
                                 fetchpriority="high"
                                 decoding="async"
                                 loading="eager">
                        </picture>
                        <div class="ep-portrait-card__overlay">
                            <div class="ep-portrait-card__name">{{ $site['name'] }}</div>
                            <div class="ep-portrait-card__role">AI Agents · MCP Servers · Full-Stack Web</div>
                        </div>
                    </div>

                    <div class="ep-portrait-card__facts">
                        <div class="ep-portrait-card__fact">
                            <span>Core Stack</span>
                            <strong>LangGraph · FastMCP · Laravel</strong>
                        </div>
                        <div class="ep-portrait-card__fact">
                            <span>Availability</span>
                            <strong style="color:var(--ep-emerald);">Accepting Q1–Q2 Builds</strong>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

{{-- Dual-Funnel Path: Self-Serve Toolkits vs Custom Engineering --}}
<section class="ep-funnel-band" aria-label="Ways to Work Together">
    <div class="container">
        <div class="ep-section-head" style="margin-bottom:0;">
            <div>
                <span class="ep-eyebrow ep-eyebrow--accent">Two Ways to Deploy</span>
                <h2 class="ep-section-title" style="font-size:clamp(1.75rem,3vw,2.35rem);">
                    Start with a proven toolkit, or partner for a custom build.
                </h2>
            </div>
        </div>

        <div class="ep-funnel-grid">
            <div class="ep-funnel-card">
                <div>
                    <span class="ep-funnel-card__kicker">Self-Serve Digital Products · ₹699 – ₹9,999</span>
                    <h3 class="ep-funnel-card__title">Production AI Toolkits &amp; Kits</h3>
                    <p class="ep-funnel-card__desc">
                        Skip 6 months of boilerplate. Download production-hardened agent skills, MCP server kits, n8n workflows, and SEO/GEO engines with full commercial rights.
                    </p>
                    <ul class="ep-funnel-card__list">
                        <li><span style="color:var(--ep-emerald);font-weight:700;">✓</span> Instant GitHub &amp; ZIP download after checkout</li>
                        <li><span style="color:var(--ep-emerald);font-weight:700;">✓</span> 100% Commercial License · Zero Subscriptions</li>
                        <li><span style="color:var(--ep-emerald);font-weight:700;">✓</span> 14-Day Money-Back Guarantee · UPI &amp; Cards</li>
                    </ul>
                </div>
                <div>
                    <a href="{{ route('products.index') }}" class="btn-ep-primary">
                        <span>Browse All Toolkits →</span>
                    </a>
                </div>
            </div>

            <div class="ep-funnel-card ep-funnel-card--dark">
                <div>
                    <span class="ep-funnel-card__kicker">Custom AI Systems &amp; Consulting</span>
                    <h3 class="ep-funnel-card__title" style="color:#ffffff;">Done-For-You AI Architecture</h3>
                    <p class="ep-funnel-card__desc">
                        Need an autonomous multi-agent pipeline, enterprise RAG system, or high-converting web platform tailored to your stack? I architect and ship end-to-end.
                    </p>
                    <ul class="ep-funnel-card__list" style="color:#e2e8f0;">
                        <li><span style="color:#60a5fa;font-weight:700;">✓</span> Deterministic guardrails &amp; sub-second latency</li>
                        <li><span style="color:#60a5fa;font-weight:700;">✓</span> Full-stack Laravel, Python, FastMCP &amp; Next.js</li>
                        <li><span style="color:#60a5fa;font-weight:700;">✓</span> Technical SEO, GEO &amp; AEO built into the core</li>
                    </ul>
                </div>
                <div>
                    <a href="#contact" data-scroll class="btn-ep-accent">
                        <span>Book Architecture Call →</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
