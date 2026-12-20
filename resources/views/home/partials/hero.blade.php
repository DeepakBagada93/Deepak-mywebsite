<section class="sn-hero" id="top" aria-labelledby="sn-hero-title">
    <div class="sn-hero__glow" aria-hidden="true"></div>
    <div class="sn-container">
        <div class="sn-hero__grid">
            <div class="sn-hero__copy">
                <div class="sn-hero__badges" data-sn-reveal>
                    <span class="sn-pill sn-pill--accent">
                        <span class="sn-pulse" aria-hidden="true"></span>
                        MCP-native
                    </span>
                    <span class="sn-pill">Works with Claude, Codex &amp; Antigravity</span>
                </div>

                <h1 class="sn-hero__title" id="sn-hero-title" data-sn-reveal style="--sn-delay:60ms">
                    Build. Deploy.<br>
                    Monitor. <span class="sn-text-gradient">Maintain.</span>
                </h1>

                <p class="sn-hero__lede" data-sn-reveal style="--sn-delay:120ms">
                    SaaSNext is the infrastructure and operations layer for AI-built software. Connect the agent you already use — then ship websites, apps, and AI agents to the edge, with builds, data, backups, and monitoring handled.
                </p>

                <div class="sn-hero__actions" data-sn-reveal style="--sn-delay:180ms">
                    <a href="#get-started" class="sn-btn sn-btn--primary sn-btn--lg">
                        Connect MCP
                        <span aria-hidden="true">→</span>
                    </a>
                    <a href="#plugins" class="sn-btn sn-btn--outline sn-btn--lg">Explore infra plugins</a>
                </div>

                <div class="sn-command-wrap" data-sn-reveal style="--sn-delay:240ms">
                    <div class="sn-command">
                        <span class="sn-command__prompt" aria-hidden="true">$</span>
                        <code class="sn-command__code">claude mcp add --transport http saasnext https://mcp.saasnext.in/mcp</code>
                        <button type="button" class="sn-copy-btn" data-copy="claude mcp add --transport http saasnext https://mcp.saasnext.in/mcp" aria-label="Copy MCP install command">
                            @include('home.partials.icon', ['name' => 'copy'])
                            <span data-copy-label role="status">Copy</span>
                        </button>
                    </div>
                    <p class="sn-command__note">Claude · Codex · Antigravity</p>
                </div>

                <ul class="sn-hero__points" data-sn-reveal style="--sn-delay:300ms">
                    <li>
                        @include('home.partials.icon', ['name' => 'check'])
                        <span>BYO agent &amp; model keys (zero markup)</span>
                    </li>
                    <li>
                        @include('home.partials.icon', ['name' => 'check'])
                        <span>Edge Compute · Containers · Managed SQL · Storage</span>
                    </li>
                    <li>
                        @include('home.partials.icon', ['name' => 'check'])
                        <span>Your code, data, and domains stay exportable</span>
                    </li>
                </ul>
            </div>

            <div class="sn-hero__stage" data-sn-reveal style="--sn-delay:140ms">
                <div class="sn-terminal" aria-label="Example Claude session deploying a portfolio to SaaSNext">
                    <div class="sn-terminal__bar">
                        <span class="sn-terminal__dots" aria-hidden="true"><i></i><i></i><i></i></span>
                        <span class="sn-terminal__title">claude — portfolio — 80×24</span>
                        <span class="sn-chip">scoped token</span>
                    </div>
                    <div class="sn-terminal__body" aria-hidden="true">
                        <div class="sn-tline"><span class="sn-tp">$</span> <span class="sn-tcmd">claude</span></div>
                        <div class="sn-tline sn-tline--dim"><span class="sn-tp">›</span> deploy ~/portfolio to saasnext</div>
                        <div class="sn-tstep">
                            <span class="sn-tfn">analyze_project</span>
                            <span class="sn-tarrow">→</span>
                            <span class="sn-tval">next.js 16 · app router · drizzle</span>
                            <span class="sn-tok">✓</span>
                        </div>
                        <div class="sn-tstep">
                            <span class="sn-tfn">infra_plan</span>
                            <span class="sn-tarrow">→</span>
                            <span class="sn-tval">edge · sql · storage</span>
                            <span class="sn-tprice">~₹350/mo</span>
                        </div>
                        <div class="sn-tstep">
                            <span class="sn-tfn">create_build</span>
                            <span class="sn-tarrow">→</span>
                            <span class="sn-tval">isolated container · 42s</span>
                            <span class="sn-tok">✓</span>
                        </div>
                        <div class="sn-tstep">
                            <span class="sn-tfn">deploy_project</span>
                            <span class="sn-tarrow">→</span>
                            <span class="sn-tval">portfolio.saasnext.in</span>
                            <span class="sn-tlive">live</span>
                        </div>
                        <div class="sn-tline"><span class="sn-tp">$</span> <span class="sn-cursor" aria-hidden="true"></span></div>
                    </div>
                </div>

                <div class="sn-dashboard" aria-label="SaaSNext workspace overview">
                    <div class="sn-dashboard__top">
                        <div>
                            <span class="sn-live"><i aria-hidden="true"></i> Production</span>
                            <strong class="sn-dashboard__domain">portfolio.saasnext.in</strong>
                        </div>
                        <span class="sn-chip sn-chip--ok">v18</span>
                    </div>

                    <div class="sn-dashboard__metrics">
                        <div>
                            <span>p95</span>
                            <strong>38ms</strong>
                        </div>
                        <div>
                            <span>Req / 24h</span>
                            <strong>12.4k</strong>
                        </div>
                        <div>
                            <span>Errors</span>
                            <strong>0.0%</strong>
                        </div>
                    </div>

                    <div class="sn-dashboard__usage">
                        <div class="sn-usage-row">
                            <span>This month</span>
                            <span class="sn-chip">builder</span>
                        </div>
                        <div class="sn-usage-row">
                            <span>MCP operations</span>
                            <strong>412 <small>/ 1,000</small></strong>
                        </div>
                        <div class="sn-usage-row">
                            <span>Build minutes</span>
                            <strong>6.4</strong>
                        </div>
                        <div class="sn-usage-row">
                            <span>Backup storage</span>
                            <strong>1.2 GB</strong>
                        </div>
                        <div class="sn-usage-row sn-usage-row--total">
                            <span>Estimated total</span>
                            <strong>₹350</strong>
                        </div>
                    </div>

                    <div class="sn-dashboard__foot">
                        <span class="sn-tag sn-tag--ok">✓ approval gate passed</span>
                        <span class="sn-tag sn-tag--ok">✓ rollback ready</span>
                        <span class="sn-tag">India + global edge · 330+ PoPs</span>
                    </div>
                </div>
            </div>
        </div>

        <dl class="sn-stats" data-sn-reveal>
            <div>
                <dt>27</dt>
                <dd>MCP tools in the planned surface</dd>
            </div>
            <div>
                <dt>0</dt>
                <dd>lines of customer code run in the control plane</dd>
            </div>
            <div>
                <dt>100%</dt>
                <dd>of agent actions metered, scoped, and audited</dd>
            </div>
            <div>
                <dt>7</dt>
                <dd>SaaSNext infra plugins picked by project fit</dd>
            </div>
        </dl>
    </div>
</section>
