<section class="sn-section" id="faq" aria-labelledby="sn-faq-title">
    <div class="sn-container">
        <div class="sn-faq-grid">
            <div class="sn-faq-intro" data-sn-reveal>
                <span class="sn-eyebrow">FAQ</span>
                <h2 class="sn-h2" id="sn-faq-title">Questions, answered.</h2>

                <div class="sn-answer">
                    <span class="sn-answer__label">Direct answer</span>
                    <h3>What is SaaSNext?</h3>
                    <p class="sn-answer__text">
                        SaaSNext is the infrastructure and operations layer for AI-built software. Connect Claude, Codex, or Antigravity to one MCP endpoint, then ship websites, apps, and AI agents to the edge — with builds, data, backups, approvals, and monitoring handled.
                    </p>
                </div>

                <a class="sn-text-link" href="#get-started">
                    Start free in a few minutes
                    <span aria-hidden="true">→</span>
                </a>
            </div>

            <div class="sn-faq-list" data-sn-reveal style="--sn-delay:80ms">
                @foreach ($faqs as $faq)
                    @continue($loop->first)
                    <details class="sn-faq__item">
                        <summary class="sn-faq__q">{{ $faq['question'] }}</summary>
                        <div class="sn-faq__answer">
                            <p>{{ $faq['answer'] }}</p>
                        </div>
                    </details>
                @endforeach
            </div>
        </div>
    </div>
</section>
