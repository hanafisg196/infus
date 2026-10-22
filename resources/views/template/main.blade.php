<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Beranda — Kumpulan Konten</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" href="/assets/img/logo.png" type="image/x-icon">
    <link rel="manifest" href="/manifest.webmanifest">
    <meta name="theme-color" content="#0e1330">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="Infus">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <link rel="apple-touch-icon" href="/assets/img/icon-192.png">
    <link
        href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Instrument+Sans:wght@400;500;600&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
    <style>
        :root {
            --bg: #eef0f6;
            --surface: #fff;
            --ink: #0e1330;
            --muted: #5d6480;
            --line: #dadeea;
            --shadow: 0 1px 2px rgba(14, 19, 48, .06), 0 12px 32px -12px rgba(14, 19, 48, .18);
            --yt: #ff2d3f;
            --ig: #d6249f;
            --tt: #00bfb3;
            --fb: #1877f2;
            --display: "Bricolage Grotesque", system-ui, sans-serif;
            color-scheme: light dark;
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #0a0d1f;
                --surface: #121730;
                --ink: #eef0fb;
                --muted: #98a0c0;
                --line: #232a4a;
                --shadow: 0 1px 2px rgba(0, 0, 0, .4), 0 16px 40px -16px rgba(0, 0, 0, .7);
            }
        }

        html {
            scroll-padding-top: 5rem;
        }

        body {
            font-family: "Instrument Sans", system-ui, -apple-system, "Segoe UI", sans-serif;
            background: var(--bg);
            color: var(--ink);
            -webkit-font-smoothing: antialiased;
            padding-top: env(safe-area-inset-top, 0px);
            padding-bottom: env(safe-area-inset-bottom, 0px);
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            z-index: -1;
            background-image: radial-gradient(var(--line) 1px, transparent 1px);
            background-size: 22px 22px;
            -webkit-mask-image: linear-gradient(to bottom, #000 0%, transparent 55%);
            mask-image: linear-gradient(to bottom, #000 0%, transparent 55%);
        }

        /* ---------- Navbar ---------- */
        .site-nav {
            background: color-mix(in srgb, var(--bg) 78%, transparent);
            backdrop-filter: blur(14px) saturate(1.4);
            -webkit-backdrop-filter: blur(14px) saturate(1.4);
            border-bottom: 1px solid var(--line);
            top: env(safe-area-inset-top, 0px);
            z-index: 30;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: .65rem;
            font-family: var(--display);
            font-weight: 800;
            font-size: 1.25rem;
            letter-spacing: -.03em;
            color: var(--ink);
            text-decoration: none;
        }

        .brand-mark {
            width: 20px;
            height: 20px;
            border-radius: 6px;
            background: conic-gradient(var(--yt) 0 25%, var(--ig) 0 50%, var(--tt) 0 75%, var(--fb) 0);
            transform: rotate(12deg);
            flex-shrink: 0;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
        }

        .brand-tagline {
            font-family: inherit;
            font-size: .62rem;
            font-weight: 500;
            letter-spacing: .02em;
            color: var(--ink);
            opacity: .6;
        }

        .nav-links {
            display: flex;
            align-items: center;
            flex: none;
        }

        .nav-links a {
            margin-left: 1.25rem;
            color: var(--muted);
            font-size: .9rem;
            font-weight: 500;
            text-decoration: none;
        }

        .nav-links a:hover {
            color: var(--ink);
        }

        /* ---------- Hero ---------- */
        .hero {
            padding: clamp(2.5rem, 8vw, 6rem) 0 1rem;
        }

        .hero h1 {
            max-width: 12ch;
            margin: 0 0 1.5rem;
            font-family: var(--display);
            font-size: clamp(2.6rem, 8vw, 6rem);
            font-weight: 800;
            line-height: .95;
            letter-spacing: -.05em;
        }

        .hero p {
            max-width: 44ch;
            margin: 0;
            color: var(--muted);
            font-size: 1.15rem;
        }

        .hero-rule {
            display: flex;
            gap: 6px;
            max-width: 260px;
            height: 8px;
            margin-bottom: 2rem;
        }

        .hero-rule span {
            flex: 1;
            border-radius: 99px;
            transform-origin: left;
            animation: grow .9s cubic-bezier(.2, .8, .2, 1) both;
        }

        .hero-rule span:nth-child(1) {
            background: var(--yt);
        }

        .hero-rule span:nth-child(2) {
            background: var(--ig);
            animation-delay: .08s;
        }

        .hero-rule span:nth-child(3) {
            background: var(--tt);
            animation-delay: .16s;
        }

        .hero-rule span:nth-child(4) {
            background: var(--fb);
            animation-delay: .24s;
        }

        @keyframes grow {
            from {
                transform: scaleX(0);
            }
        }

        /* ---------- Filter platform ---------- */
        .filter-bar {
            position: sticky;
            top: calc(env(safe-area-inset-top, 0px) + 61px);
            z-index: 20;
            padding: 1rem 0;
            background: color-mix(in srgb, var(--bg) 80%, transparent);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .filters {
            display: flex;
            gap: .5rem;
            padding: 2px;
            overflow-x: auto;
            scrollbar-width: none;
        }

        .filters::-webkit-scrollbar {
            display: none;
        }

        .chip {
            --c: var(--ink);
            --on: var(--bg);
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            flex: none;
            padding: .55rem .95rem;
            border: 1px solid var(--line);
            border-radius: 14px;
            background: var(--surface);
            color: var(--ink);
            font-size: .92rem;
            font-weight: 600;
            cursor: pointer;
            user-select: none;
            transition: transform .15s, background-color .15s, color .15s, border-color .15s;
        }

        .chip[for="f-youtube"] {
            --c: var(--yt);
            --on: #fff;
        }

        .chip[for="f-instagram"] {
            --c: var(--ig);
            --on: #fff;
        }

        .chip[for="f-tiktok"] {
            --c: var(--tt);
            --on: #04201e;
        }

        .chip[for="f-facebook"] {
            --c: var(--fb);
            --on: #fff;
        }

        .chip:hover {
            border-color: var(--ink);
        }

        .chip:active {
            transform: scale(.96);
        }

        .chip .count {
            padding: .08rem .45rem;
            border-radius: 99px;
            background: color-mix(in srgb, var(--ink) 9%, transparent);
            color: var(--muted);
            font-size: .75rem;
            font-weight: 600;
        }

        .dot {
            flex: none;
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: var(--muted);
        }

        .dot.youtube {
            background: var(--yt);
        }

        .dot.instagram {
            background: var(--ig);
        }

        .dot.tiktok {
            background: var(--tt);
        }

        .dot.facebook {
            background: var(--fb);
        }

        body:has(#f-all:checked) .chip[for="f-all"],
        body:has(#f-youtube:checked) .chip[for="f-youtube"],
        body:has(#f-instagram:checked) .chip[for="f-instagram"],
        body:has(#f-tiktok:checked) .chip[for="f-tiktok"],
        body:has(#f-facebook:checked) .chip[for="f-facebook"] {
            background: var(--c);
            border-color: var(--c);
            color: var(--on);
        }

        body:has(#f-all:checked) .chip[for="f-all"] .count,
        body:has(#f-youtube:checked) .chip[for="f-youtube"] .count,
        body:has(#f-instagram:checked) .chip[for="f-instagram"] .count,
        body:has(#f-tiktok:checked) .chip[for="f-tiktok"] .count,
        body:has(#f-facebook:checked) .chip[for="f-facebook"] .count {
            background: rgba(255, 255, 255, .22);
            color: inherit;
        }

        body:has(#f-youtube:checked) .chip[for="f-youtube"] .dot,
        body:has(#f-instagram:checked) .chip[for="f-instagram"] .dot,
        body:has(#f-tiktok:checked) .chip[for="f-tiktok"] .dot,
        body:has(#f-facebook:checked) .chip[for="f-facebook"] .dot {
            background: currentColor;
        }

        body:has(#f-all:focus-visible) .chip[for="f-all"],
        body:has(#f-youtube:focus-visible) .chip[for="f-youtube"],
        body:has(#f-instagram:focus-visible) .chip[for="f-instagram"],
        body:has(#f-tiktok:focus-visible) .chip[for="f-tiktok"],
        body:has(#f-facebook:focus-visible) .chip[for="f-facebook"] {
            outline: 2px solid var(--fb);
            outline-offset: 2px;
        }

        body:has(#f-youtube:checked) .post:not([data-platform="youtube"]),
        body:has(#f-instagram:checked) .post:not([data-platform="instagram"]),
        body:has(#f-tiktok:checked) .post:not([data-platform="tiktok"]),
        body:has(#f-facebook:checked) .post:not([data-platform="facebook"]) {
            display: none;
        }

        .empty-note {
            display: none;
            margin-bottom: 5rem;
            padding: 2.5rem 1.25rem;
            border: 1.5px dashed var(--line);
            border-radius: 16px;
            color: var(--muted);
            font-size: .95rem;
            text-align: center;
        }

        body:has(#f-youtube:checked) .empty-note[data-for="youtube"],
        body:has(#f-instagram:checked) .empty-note[data-for="instagram"],
        body:has(#f-tiktok:checked) .empty-note[data-for="tiktok"],
        body:has(#f-facebook:checked) .empty-note[data-for="facebook"] {
            display: block;
        }

        /* ---------- Feed (desktop: masonry kolom) ---------- */
        .feed {
            column-count: 1;
            column-gap: 1.5rem;
            padding-bottom: 5rem;
        }

        @media (min-width: 768px) {
            .feed {
                column-count: 2;
            }
        }

        @media (min-width: 1200px) {
            .feed {
                column-count: 3;
            }
        }

        /* ---------- Kartu ---------- */
        .post {
            --accent: var(--muted);
            break-inside: avoid;
            margin: 0 0 1.5rem;
            background: var(--surface);
            border: 1px solid var(--line);
            border-top: 4px solid var(--accent);
            border-radius: 22px 22px 16px 16px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .post[data-platform="youtube"] {
            --accent: var(--yt);
        }

        .post[data-platform="instagram"] {
            --accent: var(--ig);
        }

        .post[data-platform="tiktok"] {
            --accent: var(--tt);
        }

        .post[data-platform="facebook"] {
            --accent: var(--fb);
        }

        .post-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .15rem .5rem;
            min-width: 0;
            padding: .9rem 1.1rem .7rem;
            font-size: .9rem;
        }

        .post-head .name {
            display: inline-flex;
            align-items: center;
            flex: none;
            gap: .55rem;
            font-family: var(--display);
            font-weight: 700;
            letter-spacing: -.01em;
        }

        .post-head .dot {
            background: var(--accent);
            box-shadow: 0 0 0 4px color-mix(in srgb, var(--accent) 22%, transparent);
        }

        .post-opd {
            min-width: 0;
            max-width: 60%;
            margin-left: auto;
            color: var(--muted);
            font-size: .8rem;
            line-height: 1.3;
            text-align: right;
        }

        .post-date {
            flex-basis: 100%;
            color: var(--muted);
            font-size: .72rem;
            font-weight: 500;
            line-height: 1.2;
        }

        .post-body {
            padding: 0 .85rem .85rem;
            overflow: hidden;
        }

        .post-body iframe {
            display: block;
            width: 100%;
            border: 0;
            border-radius: 12px;
            background: var(--bg);
        }

        .post-body .ratio {
            border-radius: 12px;
            background: var(--bg);
            overflow: hidden;
        }

        .post-body blockquote {
            margin: 0 !important;
        }

        .post-body .instagram-media,
        .post-body .tiktok-embed {
            width: 100% !important;
            min-width: 0 !important;
            max-width: 100% !important;
        }

        .post-body :is(.fb-post, .fb-video),
        .post-body :is(.fb-post, .fb-video) :is(span, iframe) {
            max-width: 100% !important;
        }

        /* ---------- Mobile ---------- */
        @keyframes opd-sheet {
            from {
                transform: translateY(100%);
            }
        }

        @keyframes opd-fade {
            from {
                opacity: 0;
            }
        }

        @media (max-width: 767.98px) {

            .feed {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                column-count: auto;
                gap: .6rem;
                align-items: stretch;
                padding-bottom: 3rem;
            }

            .post {
                display: flex;
                flex-direction: column;
                min-width: 0;
                margin: 0;
                border-top-width: 3px;
                border-radius: 16px 16px 12px 12px;
            }

            .post:is([data-platform="instagram"],
            [data-platform="facebook"]) {
                grid-column: 1 / -1;
            }

            .post-body {
                flex: 1;
                padding: 0 .4rem .4rem;
            }

            .post:is([data-platform="instagram"],
            [data-platform="facebook"]) .post-body {
                padding: 0 .75rem .75rem;
            }

            .post-body iframe,
            .post-body .ratio {
                border-radius: 10px;
            }

            /* Header bertumpuk: platform > OPD > tanggal */
            .post-head {
                gap: .2rem;
                padding: .6rem .6rem .5rem;
                font-size: .8rem;
            }

            .post-head .post-opd {
                order: 2;
                flex-basis: 100%;
                max-width: 100%;
                margin-left: 0;
                color: var(--ink);
                font-size: .72rem;
                font-weight: 600;
                line-height: 1.3;
                text-align: left;
            }

            .post-head .post-date {
                order: 3;
                font-size: .68rem;
            }

            /* Kartu lebar penuh: OPD di kanan, tanggal di bawah */
            .post:is([data-platform="instagram"],
            [data-platform="facebook"]) .post-head {
                padding: .7rem .75rem .5rem;
            }

            .post:is([data-platform="instagram"],
            [data-platform="facebook"]) .post-head .post-opd {
                order: 1;
                flex-basis: auto;
                max-width: 62%;
                margin-left: auto;
                text-align: right;
            }

            .filters {
                margin-right: -12px;
                padding-right: 28px;
                -webkit-mask-image: linear-gradient(to right, #000 calc(100% - 32px), transparent);
                mask-image: linear-gradient(to right, #000 calc(100% - 32px), transparent);
            }

            .chip {
                min-height: 44px;
            }

            /* dropdown OPD jadi bottom sheet */
            .opd-dd {
                max-width: none;
            }

            .opd-dd[open]::before {
                content: "";
                position: fixed;
                inset: 0;
                z-index: 55;
                background: rgba(8, 10, 28, .5);
                animation: opd-fade .2s ease-out;
            }

            .opd-dd .opd-panel {
                position: fixed;
                z-index: 60;
                inset: auto 0 0 0;
                padding: .5rem .75rem calc(.75rem + env(safe-area-inset-bottom, 0px));
                border-bottom: 0;
                border-radius: 24px 24px 0 0;
                animation: opd-sheet .24s cubic-bezier(.2, .8, .2, 1);
            }

            .opd-dd .opd-panel::before {
                content: "";
                display: block;
                width: 40px;
                height: 4px;
                margin: .35rem auto .8rem;
                border-radius: 99px;
                background: var(--line);
            }

            .opd-dd .opd-list {
                max-height: 55vh;
            }

            .opd-dd .opd-option {
                padding: .85rem .8rem;
            }

            .opd-dd .opd-search {
                font-size: 16px;
            }

            body:has(.opd-dd[open]) {
                overflow: hidden;
            }
        }

        /* ---------- Footer ---------- */
        .site-foot {
            padding: 2rem 0 3rem;
            border-top: 1px solid var(--line);
            color: var(--muted);
            font-size: .9rem;
        }

        .site-foot a {
            margin-right: 1.25rem;
            color: var(--ink);
            font-weight: 500;
            text-decoration: none;
        }

        .site-foot a:hover {
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                transition: none !important;
                animation: none !important;
            }
        }

        @media (max-width: 575.98px) {
            .nav-links a {
                margin-left: .85rem;
                font-size: .85rem;
            }
        }
    </style>
    @livewireStyles
</head>

<body>

    <nav class="site-nav sticky-top">
        <div class="container py-3 d-flex align-items-center justify-content-between">
            <a class="brand" href="{{ route('home') }}">
                <img src="{{ asset('/assets/img/logo.png') }}" alt="Logo Infus Informasi"
                    style="height: 50px; width: auto;">
                <span class="brand-text">
                    Infus
                    <small class="brand-tagline">Informasi untuk Semua</small>
                </span>
            </a>
            <div class="nav-links d-none d-sm-block">
                @if (Auth::user())
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                @else
                    <a href="{{ route('login') }}">Masuk</a>
                @endif
            </div>
        </div>
    </nav>

    <header class="hero">
        <div class="container">
            <div class="hero-rule" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
            <h1>Semua unggahan kami, satu halaman.</h1>
            <p>Video dan postingan terbaru dari YouTube, Instagram, TikTok, dan Facebook.</p>
        </div>
    </header>

    <main class="container">
        @yield('content')
    </main>

    <footer class="site-foot" id="kontak">
        <div class="container d-flex flex-wrap justify-content-between gap-3">
            <div>
                <a href="#">YouTube</a><a href="#">Instagram</a><a href="#">TikTok</a><a
                    href="#">Facebook</a>
            </div>
            <div>&copy; 2026 Kominfo Tanah Datar </div>
        </div>
    </footer>
    @livewireScripts
    <div id="fb-root"></div>
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous">
    </script>
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/id_ID/sdk.js#xfbml=1&version=v26.0">
    </script>
    <script async src="https://www.instagram.com/embed.js"></script>
    <script async src="https://www.tiktok.com/embed.js"></script>
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(console.error);
            });
        }
    </script>
    <script>
        (function () {
            function report() {
                var t = performance.getEntriesByType('navigation')[0] || {};
                var res = performance.getEntriesByType('resource').map(function (r) {
                    return { n: r.name.replace(location.origin, ''), d: Math.round(r.duration), init: Math.round(r.responseStart - r.startTime) };
                });
                var el = document.getElementById('__perf') || document.createElement('div');
                el.id = '__perf';
                el.style.display = 'none';
                el.textContent = JSON.stringify({
                    ttfb: Math.round((t.responseStart || 0) - (t.requestStart || 0)),
                    response: Math.round((t.responseEnd || 0) - (t.responseStart || 0)),
                    dcl: Math.round(t.domContentLoadedEventEnd || 0),
                    load: Math.round(t.loadEventEnd || 0),
                    res: res
                });
                document.body.appendChild(el);
            }
            if (document.readyState === 'complete') { setTimeout(report, 50); }
            else { window.addEventListener('load', function () { setTimeout(report, 50); }); }
        })();
    </script>
</body>

</html>
