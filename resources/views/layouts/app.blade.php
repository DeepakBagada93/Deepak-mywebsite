@php
    $site = config('site');
    $url = rtrim($site['url'], '/');
    $title = $head['title'] ?? $site['name'] . ' — ' . $site['tagline'];
    $desc = $head['description'] ?? $site['description'];
    $canon = $head['canonical'] ?? $url . '/';
    $ogType = $head['og_type'] ?? 'website';
    $ogTitle = $head['og_title'] ?? $title;
    $rawOg = $head['og_image'] ?? '/images/og-cover.jpg';
    $ogImg = str_starts_with($rawOg, 'http') ? $rawOg : $url . '/' . ltrim($rawOg, '/');
    $ogImgType = str_ends_with(strtolower($ogImg), '.webp')
        ? 'image/webp'
        : (str_ends_with(strtolower($ogImg), '.png') ? 'image/png' : 'image/jpeg');
    $ogImgAlt = $head['og_image_alt'] ?? 'Deepak Bagada — AI Systems Architect, Agent Developer & Web Engineer in India';
    $robots = $head['robots'] ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
    $cssFile = public_path('css/app.min.css');
    $epCssFile = public_path('css/premium-editorial.min.css');
    $jsFile = public_path('js/main.min.js');
    $cssVersion = file_exists($cssFile) ? substr(md5_file($cssFile), 0, 10) : '1';
    $epCssVersion = file_exists($epCssFile) ? substr(md5_file($epCssFile), 0, 10) : '1';
    $jsVersion = file_exists($jsFile) ? substr(md5_file($jsFile), 0, 10) : '1';
@endphp
<!DOCTYPE html>
<html lang="en" prefix="og: https://ogp.me/ns#" data-store-currency="{{ $storeCurrency ?? \App\Support\Money::default() }}">
<head>
    @include('partials.analytics')

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $desc }}">
    <meta name="robots" content="{{ $robots }}">
    <meta name="author" content="{{ $site['name'] }}">
    <meta name="publisher" content="{{ $site['name'] }}">
    <meta name="theme-color" content="#ffffff">
    <meta name="geo.region" content="IN-GJ">
    <meta name="geo.placename" content="Junagadh, Gujarat, India">
    <meta name="geo.position" content="21.5222;70.4579">
    <meta name="ICBM" content="21.5222, 70.4579">

    {{-- Canonical & Discovery --}}
    <link rel="canonical" href="{{ $canon }}">
    <link rel="alternate" type="application/rss+xml" title="{{ $site['name'] }} — Engineering Journal RSS" href="{{ $url }}/feed.xml">
    <link rel="alternate" type="text/markdown" href="/llms.txt" title="llms.txt (AI Grounding Context)">
    <link rel="alternate" type="text/markdown" href="/llms-full.txt" title="llms-full.txt (Comprehensive AI Knowledge Graph)">
    <link rel="author" href="{{ $url }}/#person">
    <link rel="icon" type="image/svg+xml" href="/images/favicon.svg">
    <link rel="icon" type="image/png" sizes="32x32" href="/images/favicon.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/images/apple-touch-icon.png">

    {{-- Open Graph / Facebook (Multi-Modal Image Rich for AI Snippets) --}}
    <meta property="og:site_name" content="{{ $site['name'] }} — AI Expert & Developer">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:title" content="{{ $ogTitle }}">
    <meta property="og:description" content="{{ $desc }}">
    <meta property="og:url" content="{{ $canon }}">
    <meta property="og:image" content="{{ $ogImg }}">
    <meta property="og:image:secure_url" content="{{ $ogImg }}">
    <meta property="og:image:alt" content="{{ $ogImgAlt }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:type" content="{{ $ogImgType }}">
    <meta property="og:locale" content="en_US">

    {{-- Twitter / X Cards --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@deeepakbagada">
    <meta name="twitter:creator" content="@deeepakbagada">
    <meta name="twitter:title" content="{{ $ogTitle }}">
    <meta name="twitter:description" content="{{ $desc }}">
    <meta name="twitter:image" content="{{ $ogImg }}">
    <meta name="twitter:image:alt" content="{{ $ogImgAlt }}">

    @if (!empty($head['json_ld']))
    <script type="application/ld+json">{!! $head['json_ld'] !!}</script>
    @endif

    @if (request()->is('/'))
    <link rel="preload" as="image" type="image/webp" imagesrcset="/images/hero-architect-480.webp 480w, /images/hero-architect-720.webp 720w, /images/hero-architect.webp 896w" imagesizes="(max-width: 767px) 92vw, 420px" fetchpriority="high">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Fraunces:ital,opsz,wght@0,9..144,300..700;1,9..144,300..700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Fraunces:ital,opsz,wght@0,9..144,300..700;1,9..144,300..700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500;600&display=swap">
    </noscript>

    <link rel="stylesheet" href="{{ asset('css/app.min.css') }}?v={{ $cssVersion }}">
    <link rel="stylesheet" href="{{ asset('css/premium-editorial.min.css') }}?v={{ $epCssVersion }}">
</head>
<body>

    @include('partials.masthead')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    @if (request()->routeIs('products.index', 'products.show'))
        @include('products.partials.currency-switch', ['floating' => true])
    @endif

    @include('products.partials.cart')

    @unless (request()->routeIs('products.*'))
    {{-- Subtle Quick Consultation Trigger (desktop only, hidden on store/checkout) --}}
    <a href="{{ request()->is('/') ? '#contact' : route('legal.contact') }}" class="ep-eyebrow ep-eyebrow--accent ep-floating-consult" @if (request()->is('/')) data-scroll @endif aria-label="Book an AI Architecture Call" style="position:fixed;right:20px;bottom:20px;z-index:80;background:#ffffff;box-shadow:var(--ep-shadow-md);padding:10px 16px;font-weight:600;">
        <span class="ep-eyebrow__dot"></span>
        <span>Book Architecture Call</span>
    </a>
    @endunless

    <script defer src="{{ asset('js/vendor/gsap.min.js') }}"></script>
    <script defer src="{{ asset('js/vendor/ScrollTrigger.min.js') }}"></script>
    <script defer src="{{ asset('js/vendor/Flip.min.js') }}"></script>
    <script defer src="{{ asset('js/vendor/ScrollToPlugin.min.js') }}"></script>
    <script defer src="{{ asset('js/main.min.js') }}?v={{ $jsVersion }}"></script>
</body>
</html>
