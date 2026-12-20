<section class="sn-section" id="how-it-works" aria-labelledby="sn-workflow-title">
    <div class="sn-container">
        <header class="sn-section__head" data-sn-reveal>
            <span class="sn-eyebrow">Workflow</span>
            <h2 class="sn-h2" id="sn-workflow-title">Four moves from repo to running software.</h2>
            <p class="sn-lede">
                The whole loop happens inside the agent you already use. The dashboard is where you watch, approve, and audit.
            </p>
        </header>

        <div class="sn-workflow" data-sn-tabs data-sn-reveal>
            <div class="sn-workflow__nav">
                <p class="sn-mono-label">Live walkthrough</p>
                <div class="sn-steps" role="tablist" aria-orientation="vertical" aria-label="How SaaSNext works">
                    <button type="button" class="sn-step is-active" id="sn-step-1" role="tab" aria-selected="true" aria-controls="sn-panel-1" tabindex="0" data-sn-tab="1">
                        <span class="sn-step__num">01</span>
                        <span class="sn-step__label">Connect</span>
                        <span class="sn-step__arrow" aria-hidden="true">→</span>
                    </button>
                    <button type="button" class="sn-step" id="sn-step-2" role="tab" aria-selected="false" aria-controls="sn-panel-2" tabindex="-1" data-sn-tab="2">
                        <span class="sn-step__num">02</span>
                        <span class="sn-step__label">Analyze</span>
                        <span class="sn-step__arrow" aria-hidden="true">→</span>
                    </button>
                    <button type="button" class="sn-step" id="sn-step-3" role="tab" aria-selected="false" aria-controls="sn-panel-3" tabindex="-1" data-sn-tab="3">
                        <span class="sn-step__num">03</span>
                        <span class="sn-step__label">Approve</span>
                        <span class="sn-step__arrow" aria-hidden="true">→</span>
                    </button>
                    <button type="button" class="sn-step" id="sn-step-4" role="tab" aria-selected="false" aria-controls="sn-panel-4" tabindex="-1" data-sn-tab="4">
                        <span class="sn-step__num">04</span>
                        <span class="sn-step__label">Ship &amp; operate</span>
                        <span class="sn-step__arrow" aria-hidden="true">→</span>
                    </button>
                </div>
            </div>

            <div class="sn-workflow__panels">
                <article class="sn-panel is-active" id="sn-panel-1" role="tabpanel" aria-labelledby="sn-step-1" data-sn-panel="1">
                    <div class="sn-panel__head">
                        <span class="sn-step-tag">01</span>
                        <h3>Point your agent at one endpoint</h3>
                    </div>
                    <p>
                        Paste your workspace MCP link into Claude, Codex, or Antigravity. Sign in once in your browser — no secret keys stored in your project.
                    </p>
                    <pre class="sn-codeblock"><code><span class="sn-c"># in your project</span>
<span class="sn-cp">$</span> <span class="sn-cc">claude mcp add saasnext</span> \
    --transport http \
    https://mcp.saasnext.in/ws_7f3a</code></pre>
                </article>

                <article class="sn-panel" id="sn-panel-2" role="tabpanel" aria-labelledby="sn-step-2" data-sn-panel="2" hidden>
                    <div class="sn-panel__head">
                        <span class="sn-step-tag">02</span>
                        <h3>The agent reads the repo, SaaSNext reads the needs</h3>
                    </div>
                    <p>
                        analyze_project returns the framework, runtime, environment variables, data and storage requirements, plus compatibility warnings. Secret values never appear in the output.
                    </p>
                    <div class="sn-spec-grid">
                        <div class="sn-spec">
                            <span>framework</span>
                            <strong>next.js 16 · app router</strong>
                        </div>
                        <div class="sn-spec">
                            <span>runtime</span>
                            <strong>edge compute · nodejs_compat</strong>
                        </div>
                        <div class="sn-spec">
                            <span>database</span>
                            <strong>managed sql · drizzle migrations</strong>
                        </div>
                        <div class="sn-spec">
                            <span>storage</span>
                            <strong>object storage · uploads bucket</strong>
                        </div>
                    </div>
                    <div class="sn-callout">
                        <span aria-hidden="true">⚠</span>
                        <span>1 warning · sharp needs a container image</span>
                    </div>
                </article>

                <article class="sn-panel" id="sn-panel-3" role="tabpanel" aria-labelledby="sn-step-3" data-sn-panel="3" hidden>
                    <div class="sn-panel__head">
                        <span class="sn-step-tag">03</span>
                        <h3>A plan with risks and a monthly estimate</h3>
                    </div>
                    <p>
                        You see the exact infrastructure being proposed — Edge Compute or Containers, Managed SQL or Postgres, Object Storage buckets — with what could go wrong and what it will cost. Nothing is created until you say yes.
                    </p>
                    <div class="sn-plan">
                        <div class="sn-plan__row">
                            <strong>Infrastructure plan</strong>
                            <span class="sn-chip sn-chip--warn">awaiting approval</span>
                        </div>
                        <div class="sn-plan__chips">
                            <span>edge</span>
                            <span>sql</span>
                            <span>storage</span>
                        </div>
                        <div class="sn-plan__grid">
                            <div class="sn-plan__meta">
                                <span>spend cap</span>
                                <strong>₹850 / month</strong>
                            </div>
                            <div class="sn-plan__meta">
                                <span>est. / month</span>
                                <strong class="sn-price-em">~₹350</strong>
                            </div>
                        </div>
                    </div>
                </article>

                <article class="sn-panel" id="sn-panel-4" role="tabpanel" aria-labelledby="sn-step-4" data-sn-panel="4" hidden>
                    <div class="sn-panel__head">
                        <span class="sn-step-tag">04</span>
                        <h3>Isolated build, edge deploy, live operations</h3>
                    </div>
                    <p>
                        The build runs in an ephemeral container, the artifact lands in Object Storage, and the deployment goes live with logs streaming back. Rollbacks, backups, and monitoring stay on the same endpoint.
                    </p>
                    <div class="sn-status-list">
                        <div class="sn-status-row">
                            <span class="sn-status-key">build</span>
                            <span class="sn-status-val">succeeded · 42s</span>
                            <span class="sn-status-ok">✓ done</span>
                        </div>
                        <div class="sn-status-row">
                            <span class="sn-status-key">deploy</span>
                            <span class="sn-status-val">live · portfolio.saasnext.in</span>
                            <span class="sn-status-ok">✓ live</span>
                        </div>
                        <div class="sn-status-row">
                            <span class="sn-status-key">tls</span>
                            <span class="sn-status-val">valid · expires in 89 days</span>
                            <span class="sn-status-ok">✓ valid</span>
                        </div>
                        <div class="sn-status-row">
                            <span class="sn-status-key">backup</span>
                            <span class="sn-status-val">scheduled · daily 03:00 UTC</span>
                            <span class="sn-status-ok">✓ ready</span>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>
