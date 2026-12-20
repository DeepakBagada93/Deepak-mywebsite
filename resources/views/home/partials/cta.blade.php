<section class="sn-section sn-section--cta" id="get-started" aria-labelledby="sn-cta-title">
    <div class="sn-container">
        <div class="sn-cta" data-sn-reveal>
            <div class="sn-cta__content">
                <span class="sn-eyebrow sn-eyebrow--center">Get started</span>
                <h2 class="sn-cta__title" id="sn-cta-title">Point your agent at SaaSNext.</h2>
                <p class="sn-cta__lede">
                    Create a workspace, copy the endpoint, and let your coding agent handle the rest. First deploy usually takes one coffee.
                </p>

                <div class="sn-command sn-command--lg">
                    <span class="sn-command__prompt" aria-hidden="true">$</span>
                    <code class="sn-command__code">claude mcp add --transport http saasnext https://mcp.saasnext.in/mcp</code>
                    <button type="button" class="sn-copy-btn" data-copy="claude mcp add --transport http saasnext https://mcp.saasnext.in/mcp" aria-label="Copy MCP install command">
                        @include('home.partials.icon', ['name' => 'copy'])
                        <span data-copy-label role="status">Copy</span>
                    </button>
                </div>

                <div class="sn-cta__actions">
                    <a class="sn-btn sn-btn--primary sn-btn--lg" href="{{ $urls['signup'] }}" target="_blank" rel="noopener">
                        Create free workspace
                        <span aria-hidden="true">→</span>
                    </a>
                    <a class="sn-btn sn-btn--outline sn-btn--lg" href="{{ $urls['docs'] }}" target="_blank" rel="noopener">Read the docs</a>
                </div>

                <p class="sn-cta__note">Claude, Codex, and Antigravity all connect with the same MCP link.</p>
            </div>
        </div>
    </div>
</section>
