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
    $cssFile = public_path('css/app.css');
    $jsFile = public_path('js/main.js');
    $cssVersion = file_exists($cssFile) ? substr(md5_file($cssFile), 0, 10) : '1';
    $jsVersion = file_exists($jsFile) ? substr(md5_file($jsFile), 0, 10) : '1';
@endphp
<!DOCTYPE html>
<html lang="en" prefix="og: https://ogp.me/ns#" data-store-currency="{{ $storeCurrency ?? \App\Support\Money::default() }}">
<head>
    <!-- Google AdSense Account Verification -->
    <meta name="google-adsense-account" content="ca-pub-4764950179214862">
    <script>
      (function() {
        var loaded = false;
        function loadAdSense() {
          if (loaded) return;
          loaded = true;
          var s = document.createElement('script');
          s.async = true;
          s.crossOrigin = 'anonymous';
          s.src = 'https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4764950179214862';
          document.head.appendChild(s);
        }
        ['scroll', 'touchstart', 'mousemove', 'keydown'].forEach(function(evt) {
          window.addEventListener(evt, loadAdSense, { once: true, passive: true });
        });
        if ('requestIdleCallback' in window) {
          requestIdleCallback(function() { setTimeout(loadAdSense, 3000); });
        } else {
          setTimeout(loadAdSense, 3500);
        }
      })();
    </script>

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=GTM-TFHNFF3W"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'GTM-TFHNFF3W');
    </script>

    <!-- Google tag (gtag.js) - Non-blocking In-Memory Stub & Deferred Script -->
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-HJB2ZSDHW9');
    </script>
    <script defer src="https://www.googletagmanager.com/gtag/js?id=G-HJB2ZSDHW9"></script>

    <!-- Meta Pixel Code - Non-blocking In-Memory Stub -->
    <script>
      !function(f,b,e,v,n,t,s)
      {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
      n.callMethod.apply(n,arguments):n.queue.push(arguments)};
      if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
      n.queue=[];t=b.createElement(e);t.async=!0;t.defer=!0;
      t.src=v;s=b.getElementsByTagName(e)[0];
      s.parentNode.insertBefore(t,s)}(window, document,'script',
      'https://connect.facebook.net/en_US/fbevents.js');
      fbq('init', '1812868493215953');
      fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=1812868493215953&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Meta Pixel Code -->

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

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Fraunces:ital,opsz,wght@0,9..144,300..700;1,9..144,300..700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500;600&display=swap">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Fraunces:ital,opsz,wght@0,9..144,300..700;1,9..144,300..700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Fraunces:ital,opsz,wght@0,9..144,300..700;1,9..144,300..700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500;600&display=swap">
    </noscript>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ $cssVersion }}">
</head>
<body>

    @if (request()->is('/'))
        @include('partials.preloader')
    @endif

    @include('partials.masthead')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    @if (request()->routeIs('products.index', 'products.show'))
        @include('products.partials.currency-switch', ['floating' => true])
    @endif

    @include('products.partials.cart')

    {{-- Floating Architecture Consultation FAB --}}
    <a href="{{ request()->is('/') ? '#contact' : route('legal.contact') }}" class="arc-reactor-fab" @if (request()->is('/')) data-scroll @endif aria-label="Start an AI or Web Project">
        <div class="concentric-arc-reactor" style="width:42px;height:42px;">
            <svg class="ring-outer" viewBox="0 0 100 100">
                <circle cx="50" cy="50" r="44" fill="none" stroke="var(--stark-cyan)" stroke-width="4" stroke-dasharray="14 8"/>
            </svg>
            <svg class="ring-inner" viewBox="0 0 100 100">
                <polygon points="50,18 78,68 22,68" fill="none" stroke="var(--marvel-red)" stroke-width="3"/>
            </svg>
            <div class="reactor-core"></div>
        </div>
        <span class="arc-reactor-fab__tooltip">⚡ START A PROJECT</span>
    </a>

    <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <script defer src="{{ asset('js/main.js') }}?v={{ $jsVersion }}"></script>
</body>
</html>
