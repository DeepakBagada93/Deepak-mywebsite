<a class="sn-skip" href="#main">Skip to content</a>

<header class="sn-header" id="sn-header">
    <div class="sn-container sn-header__inner">
        <a href="#top" class="sn-logo" aria-label="SaaSNext — back to top">
            <img src="/images/saasnext-logo.png" alt="SaaSNext" width="264" height="68">
        </a>

        <nav class="sn-nav" aria-label="Primary">
            <a href="#features" data-sn-nav="features">Features</a>
            <a href="#plugins" data-sn-nav="plugins">Plugins</a>
            <a href="#how-it-works" data-sn-nav="how-it-works">How it works</a>
            <a href="#pricing" data-sn-nav="pricing">Pricing</a>
            <a href="{{ $urls['docs'] }}" target="_blank" rel="noopener">Docs</a>
        </nav>

        <div class="sn-header__actions">
            <a class="sn-header__signin" href="{{ $urls['signin'] }}" target="_blank" rel="noopener">Sign in</a>
            <a class="sn-btn sn-btn--primary sn-btn--sm sn-header__cta" href="{{ $urls['signup'] }}" target="_blank" rel="noopener">
                Start free
                <span aria-hidden="true">→</span>
            </a>
            <button type="button" class="sn-burger" id="sn-burger" aria-label="Open navigation menu" aria-expanded="false" aria-controls="sn-mobile-menu">
                <span class="sn-burger__bar"></span>
                <span class="sn-burger__bar"></span>
                <span class="sn-burger__bar"></span>
            </button>
        </div>
    </div>
</header>

<div class="sn-mobile" id="sn-mobile-menu" aria-hidden="true">
    <nav class="sn-mobile__nav" aria-label="Mobile">
        <a class="sn-mobile__link" href="#features"><span class="sn-mobile__num">01</span>Features</a>
        <a class="sn-mobile__link" href="#plugins"><span class="sn-mobile__num">02</span>Plugins</a>
        <a class="sn-mobile__link" href="#how-it-works"><span class="sn-mobile__num">03</span>How it works</a>
        <a class="sn-mobile__link" href="#pricing"><span class="sn-mobile__num">04</span>Pricing</a>
        <a class="sn-mobile__link" href="{{ $urls['docs'] }}" target="_blank" rel="noopener"><span class="sn-mobile__num">05</span>Docs <span aria-hidden="true">↗</span></a>
    </nav>
    <div class="sn-mobile__actions">
        <a class="sn-btn sn-btn--outline sn-btn--block" href="{{ $urls['signin'] }}" target="_blank" rel="noopener">Sign in</a>
        <a class="sn-btn sn-btn--primary sn-btn--block" href="{{ $urls['signup'] }}" target="_blank" rel="noopener">Start free <span aria-hidden="true">→</span></a>
    </div>
    <p class="sn-mobile__foot">Build. Deploy. Monitor. Maintain.</p>
</div>
