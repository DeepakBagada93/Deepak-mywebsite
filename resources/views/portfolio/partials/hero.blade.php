<section class="hero marvel-halftone" id="top">
    <div class="container">
        <div class="hero__comic-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:24px;">
            <div class="comic-issue-box">
                <span>SYSTEMS ARCHITECTURE</span> · <span>VOL. 2026</span> · <span>JUNAGADH, INDIA</span>
            </div>
            <a href="{{ route('research.index') }}" class="comic-authority-badge" style="text-decoration:none;">
                <span>VERIFIED</span>
                <strong>CC-BY-4.0</strong>
                <span>BENCHMARKS #2026</span>
            </a>
        </div>

        <p class="hero__kicker mono reveal" data-reveal style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
            <span class="marvel-logo-badge" style="font-size:1.1rem;padding:2px 8px;">{{ $site['name'] }}</span>
            <span style="font-weight:600;color:var(--ink);">Principal AI Systems Architect · AI Agent &amp; Web Engineer</span>
        </p>
        <h1 class="hero__title font-comic" style="font-size:clamp(3.3rem,8vw,6.8rem);line-height:0.94;letter-spacing:0.02em;margin-top:16px;">
            <span class="split-lines"><span>AUTONOMOUS AI AGENTS,</span></span>
            <span class="split-lines"><span>BUILT TO <span class="text-marvel-red">SCALE &amp; SHIP.</span></span></span>
        </h1>
        <p class="hero__roles reveal font-hud" data-reveal style="font-size:0.78rem;font-weight:600;color:#475569;margin-top:14px;">
            Multi-Agent Systems · Production RAG &amp; MCP Servers · Enterprise Automation · Technical SEO, GEO &amp; AEO
        </p>

        <div class="hero__rule" aria-hidden="true" style="margin:32px 0 40px;border-top:2px solid var(--comic-ink);"></div>

        <div class="hero__grid">
            <div class="hero__copy">
                <p class="hero__lede reveal" data-reveal style="font-size:1.15rem;line-height:1.8;color:#1e293b;">
                    I architect <strong>autonomous multi-agent systems</strong>, <strong>production RAG pipelines</strong>, and
                    <strong>custom MCP integrations</strong> that run 24/7 with deterministic guardrails.
                    From <strong>Junagadh, Gujarat</strong>, I partner with founders and engineering teams across
                    <strong>India and globally</strong> to ship observable AI infrastructure and high-ranking web platforms.
                </p>

                <div class="comic-narrator-box" style="margin-bottom:28px;">
                    <span>ENGINEERING MANDATE · ZERO DEMO BLOAT</span>
                    <strong>100% PRODUCTION CODE · P95 LATENCY &lt; 850MS</strong>
                </div>

                <div class="hero__cta reveal" data-reveal style="display:flex;gap:16px;flex-wrap:wrap;align-items:center;">
                    <a class="btn--marvel" href="#contact" data-scroll>
                        <span>Book Architecture Call</span>
                    </a>
                    <a class="btn--stark" href="{{ route('products.index') }}">
                        <span>Explore AI Toolkits</span>
                    </a>
                    <a class="mono" href="{{ route('research.index') }}" style="font-size:0.8rem;font-weight:600;color:var(--ink);text-decoration:underline;text-underline-offset:4px;">
                        Read 2026 Benchmarks →
                    </a>
                </div>

                {{-- Verified Proof Strip --}}
                <div class="hero__trust-strip font-hud" style="margin-top:32px;display:flex;gap:18px;flex-wrap:wrap;font-size:0.75rem;color:#475569;font-weight:600;">
                    <span>✔ 40+ Production Builds</span>
                    <span>✔ 10,000+ Tool Calls Benchmarked</span>
                    <span>✔ 10M Vector Eval Published</span>
                </div>
            </div>

            {{-- Right Column: Editorial Architecture Visual + Live Telemetry --}}
            <aside class="hero__comic-aside" aria-label="AI Systems Architecture Telemetry">
                <div class="comic-card comic-card--dark hud-target-card" style="padding:16px;position:relative;">
                    <span class="hud-target-card__scanline"></span>

                    <div style="position:relative;border-radius:4px;overflow:hidden;border:1px solid rgba(255,255,255,0.14);">
                        <picture>
                            <source srcset="/images/hero-architect.webp" type="image/webp">
                            <img src="/images/hero-architect.jpg"
                                 alt="Deepak Bagada — AI Systems Architecture & Multi-Agent Network Topology"
                                 width="896"
                                 height="1200"
                                 fetchpriority="high"
                                 decoding="async"
                                 style="width:100%;height:auto;display:block;aspect-ratio:3/4;object-fit:cover;"
                                 loading="eager">
                        </picture>
                        <div style="position:absolute;bottom:0;left:0;right:0;background:linear-gradient(to top, rgba(11,15,23,0.96) 0%, rgba(11,15,23,0.75) 60%, transparent 100%);padding:18px 16px 14px 16px;">
                            <div class="font-comic" style="font-size:1.55rem;color:#ffffff;line-height:1.05;margin-bottom:5px;">
                                DEEPAK BAGADA <span class="text-marvel-red">//</span> PRINCIPAL ARCHITECT
                            </div>
                            <div class="font-hud" style="font-size:0.68rem;color:var(--stark-cyan);display:flex;align-items:center;gap:6px;font-weight:600;">
                                <span class="arc-reactor-dot"></span>
                                <span>STATUS: ACCEPTING ENTERPRISE AI &amp; WEB BUILDS</span>
                            </div>
                        </div>
                    </div>

                    {{-- Live Telemetry Terminal Widget --}}
                    <div class="jarvis-terminal" style="margin-top:14px;">
                        <div class="jarvis-terminal__head">
                            <div style="display:flex;align-items:center;gap:6px;">
                                <span class="arc-reactor-dot" style="width:7px;height:7px;"></span>
                                <span>SYSTEM TELEMETRY // LIVE</span>
                            </div>
                            <div class="jarvis-terminal__dots">
                                <span style="background:#ef4444;"></span>
                                <span style="background:#eab308;"></span>
                                <span style="background:#10b981;"></span>
                            </div>
                        </div>
                        <div class="jarvis-terminal__line">
                            <span class="jarvis-terminal__prompt">&gt;</span>
                            <span class="jarvis-terminal__dynamic-text" id="jarvis-ticker-text">Initializing production telemetry...</span>
                            <span class="jarvis-terminal__cursor"></span>
                        </div>
                    </div>

                    <div class="hero__status-list font-hud" style="margin-top:14px;font-size:0.78rem;display:grid;gap:8px;">
                        <div class="hero__status-row" style="display:flex;justify-content:space-between;border-bottom:1px solid rgba(255,255,255,0.08);padding-bottom:6px;">
                            <span style="color:#94a3b8;">HEADQUARTERS</span>
                            <span style="color:#ffffff;font-weight:600;">Junagadh, Gujarat · India</span>
                        </div>
                        <div class="hero__status-row" style="display:flex;justify-content:space-between;border-bottom:1px solid rgba(255,255,255,0.08);padding-bottom:6px;">
                            <span style="color:#94a3b8;">CORE STACK</span>
                            <span style="color:var(--stark-cyan);font-weight:600;">LangGraph · FastMCP · Valkey 8</span>
                        </div>
                        <div class="hero__status-row" style="display:flex;justify-content:space-between;">
                            <span style="color:#94a3b8;">DELIVERY CADENCE</span>
                            <span style="color:var(--marvel-gold);font-weight:700;">14-Day Production Turnaround</span>
                        </div>
                    </div>
                </div>
            </aside>
        </div>

        @include('portfolio.partials.capabilities')
    </div>

    <div class="hero__scroll mono" data-scroll-hint>
        <span>Scroll</span>
        <span class="hero__scroll-line" aria-hidden="true"></span>
    </div>
</section>
