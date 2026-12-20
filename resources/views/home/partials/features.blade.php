@php
    $features = [
        [
            'num' => '01',
            'icon' => 'plug',
            'title' => 'One MCP endpoint per workspace',
            'desc' => 'Connect Claude, Codex, or Antigravity in seconds with one-click permissions, rate limits, and a full activity log for every action.',
        ],
        [
            'num' => '02',
            'icon' => 'cube',
            'title' => 'Isolated, ephemeral builds',
            'desc' => 'Customer code never runs in the control plane. Every build gets a fresh container with capped CPU, memory, and time — and no platform credentials.',
        ],
        [
            'num' => '03',
            'icon' => 'layers',
            'title' => 'Deploy to the edge, by fit',
            'desc' => 'Edge Compute, Containers, Managed SQL, Object Storage, Edge KV, Queues, and Stateful Actors — selected from what your project actually needs, not forced into one runtime.',
        ],
        [
            'num' => '04',
            'icon' => 'shield',
            'title' => 'Approval gates by default',
            'desc' => "Destructive, paid, or production-impacting actions stop for an explicit human yes. An agent can propose anything; it can't quietly ship it.",
        ],
        [
            'num' => '05',
            'icon' => 'backup',
            'title' => 'Backups that prove themselves',
            'desc' => 'A backup counts only when its checksum matches and a restore has been drilled. Pre-restore safety snapshots come standard.',
        ],
        [
            'num' => '06',
            'icon' => 'ledger',
            'title' => 'Usage you can read line by line',
            'desc' => 'Every operation writes an immutable ledger row. Provider cost and SaaSNext charges stay separate, estimated and finalized clearly labelled.',
        ],
    ];
@endphp

<section class="sn-section" id="features" aria-labelledby="sn-features-title">
    <div class="sn-container">
        <header class="sn-section__head" data-sn-reveal>
            <span class="sn-eyebrow">Platform</span>
            <h2 class="sn-h2" id="sn-features-title">Infrastructure that behaves like a senior engineer.</h2>
            <p class="sn-lede">
                SaaSNext sits between your coding agent and your production stack — planning, isolating, gating, and accounting for every operation it performs.
            </p>
        </header>

        <div class="sn-feature-grid">
            @foreach ($features as $feature)
                <article class="sn-feature-card" data-sn-reveal style="--sn-delay:{{ ($loop->index % 3) * 70 }}ms">
                    <div class="sn-feature-card__top">
                        <span class="sn-index">{{ $feature['num'] }}</span>
                        <span class="sn-icon-box">
                            @include('home.partials.icon', ['name' => $feature['icon']])
                        </span>
                    </div>
                    <h3>{{ $feature['title'] }}</h3>
                    <p>{{ $feature['desc'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
