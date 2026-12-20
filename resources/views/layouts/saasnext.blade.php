@php
    $site = config('site');
    $url = rtrim($site['url'], '/');
    $title = $head['title'] ?? 'SaaSNext — MCP-Native Infrastructure for AI-Built Software';
    $desc = $head['description'] ?? 'Connect Claude, Codex or Antigravity to one MCP endpoint. SaaSNext plans, builds, deploys, and monitors websites, apps, and AI agents on the edge.';
    $canon = $head['canonical'] ?? $url.'/';
    $ogTitle = $head['og_title'] ?? $title;
    $rawOg = $head['og_image'] ?? '/images/saasnext-og.jpg';
    $ogImg = str_starts_with($rawOg, 'http') ? $rawOg : $url.'/'.ltrim($rawOg, '/');
    $ogExt = strtolower(pathinfo(parse_url($ogImg, PHP_URL_PATH) ?: '', PATHINFO_EXTENSION));
    $ogImgType = $ogExt === 'png' ? 'image/png' : ($ogExt === 'webp' ? 'image/webp' : 'image/jpeg');
    $ogImgWidth = $head['og_image_width'] ?? 1200;
    $ogImgHeight = $head['og_image_height'] ?? 630;
    $ogImgAlt = $head['og_image_alt'] ?? 'SaaSNext — Build. Deploy. Monitor. Maintain.';
    $robots = $head['robots'] ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
    $homeCssFile = public_path('css/saasnext-home.css');
    $homeJsFile = public_path('js/saasnext-home.js');
    $homeCssVersion = file_exists($homeCssFile) ? substr(md5_file($homeCssFile), 0, 10) : '1';
    $homeJsVersion = file_exists($homeJsFile) ? substr(md5_file($homeJsFile), 0, 10) : '1';
@endphp
<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $desc }}">
    <meta name="robots" content="{{ $robots }}">
    <meta name="author" content="Deepak Bagada">
    <meta name="publisher" content="SaaSNext">
    <meta name="theme-color" content="#09090b">
    <meta name="color-scheme" content="dark">
    <meta name="geo.region" content="IN-GJ">
    <meta name="geo.placename" content="Junagadh, Gujarat, India">
    <meta name="geo.position" content="21.5222;70.4579">
    <meta name="ICBM" content="21.5222, 70.4579">

    {{-- Canonical & Discovery --}}
    <link rel="canonical" href="{{ $canon }}">
    <link rel="alternate" type="application/rss+xml" title="Deepak Bagada — Engineering Journal RSS" href="{{ $url }}/feed.xml">
    <link rel="alternate" type="text/markdown" href="/llms.txt" title="llms.txt (AI Grounding Context)">
    <link rel="alternate" type="text/markdown" href="/llms-full.txt" title="llms-full.txt (Comprehensive AI Knowledge Graph)">
    <link rel="icon" type="image/svg+xml" href="/images/favicon.svg">
    <link rel="icon" type="image/png" sizes="32x32" href="/images/favicon.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/images/apple-touch-icon.png">

    {{-- Open Graph / Facebook --}}
    <meta property="og:site_name" content="SaaSNext">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $ogTitle }}">
    <meta property="og:description" content="{{ $desc }}">
    <meta property="og:url" content="{{ $canon }}">
    <meta property="og:image" content="{{ $ogImg }}">
    <meta property="og:image:secure_url" content="{{ $ogImg }}">
    <meta property="og:image:alt" content="{{ $ogImgAlt }}">
    <meta property="og:image:width" content="{{ $ogImgWidth }}">
    <meta property="og:image:height" content="{{ $ogImgHeight }}">
    <meta property="og:image:type" content="{{ $ogImgType }}">
    <meta property="og:locale" content="en_IN">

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

    @include('partials.analytics')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="image" href="/images/saasnext-logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@300..800&family=Geist+Mono:wght@400..600&display=swap" rel="stylesheet">
    <style>html,body{background:#09090b;color:#fafafa;margin:0}</style>
    <link rel="stylesheet" href="{{ asset('css/saasnext-home.css') }}?v={{ $homeCssVersion }}">
    @stack('head')
</head>
<body>
    @include('home.partials.header')

    <main id="main">
        @yield('content')
    </main>

    @include('home.partials.footer')

    <script defer src="{{ asset('js/saasnext-home.js') }}?v={{ $homeJsVersion }}"></script>
</body>
</html>
