<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Beranda — Kumpulan Konten</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Instrument+Sans:wght@400;500;600&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg: #eef0f6;
            --surface: #ffffff;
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

        /* ---------- Latar: kisi titik halus ---------- */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            z-index: -1;
            background-image: radial-gradient(var(--line) 1px, transparent 1px);
            background-size: 22px 22px;
            mask-image: linear-gradient(to bottom, #000 0%, transparent 55%);
            -webkit-mask-image: linear-gradient(to bottom, #000 0%, transparent 55%);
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
            font-family: var(--display);
            font-weight: 800;
            font-size: 1.25rem;
            letter-spacing: -.03em;
            color: var(--ink);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: .65rem;
        }

        .brand-mark {
            width: 20px;
            height: 20px;
            border-radius: 6px;
            background: conic-gradient(var(--yt) 0 25%, var(--ig) 0 50%, var(--tt) 0 75%, var(--fb) 0);
            transform: rotate(12deg);
        }

        .nav-links a {
            color: var(--muted);
            text-decoration: none;
            font-size: .9rem;
            font-weight: 500;
            margin-left: 1.25rem;
        }

        .nav-links a:hover {
            color: var(--ink);
        }

        /* ---------- Hero ---------- */
        .hero {
            padding: clamp(2.5rem, 8vw, 6rem) 0 1rem;
        }

        .hero h1 {
            font-family: var(--display);
            font-size: clamp(2.6rem, 8vw, 6rem);
            font-weight: 800;
            line-height: .95;
            letter-spacing: -.05em;
            max-width: 12ch;
            margin: 0 0 1.5rem;
        }

        .hero p {
            color: var(--muted);
            font-size: 1.15rem;
            max-width: 44ch;
            margin: 0;
        }

        /* Satu momen animasi: baris pelangi platform memanjang saat halaman dibuka */
        .hero-rule {
            display: flex;
            height: 8px;
            gap: 6px;
            margin-bottom: 2rem;
            max-width: 260px;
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

            to {
                transform: scaleX(1);
            }
        }

        /* ---------- Bar filter ---------- */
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
            overflow-x: auto;
            scrollbar-width: none;
            padding: 2px;
        }

        .filters::-webkit-scrollbar {
            display: none;
        }

        .chip {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            flex: none;
            border: 1px solid var(--line);
            background: var(--surface);
            color: var(--ink);
            border-radius: 14px;
            padding: .55rem .95rem;
            font-size: .92rem;
            font-weight: 600;
            cursor: pointer;
            user-select: none;
            transition: transform .15s, background-color .15s, color .15s, border-color .15s;
        }

        .chip:hover {
            border-color: var(--ink);
        }

        .chip:active {
            transform: scale(.96);
        }

        .chip .count {
            font-size: .75rem;
            font-weight: 600;
            padding: .08rem .45rem;
            border-radius: 99px;
            background: color-mix(in srgb, var(--ink) 9%, transparent);
            color: var(--muted);
        }

        .dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: var(--muted);
            flex: none;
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

        /* chip aktif: warna mengikuti platform */
        body:has(#f-all:checked) label[for="f-all"],
        body:has(#f-youtube:checked) label[for="f-youtube"],
        body:has(#f-instagram:checked) label[for="f-instagram"],
        body:has(#f-tiktok:checked) label[for="f-tiktok"],
        body:has(#f-facebook:checked) label[for="f-facebook"] {
            background: var(--ink);
            border-color: var(--ink);
            color: var(--bg);
        }

        body:has(#f-youtube:checked) label[for="f-youtube"] {
            background: var(--yt);
            border-color: var(--yt);
            color: #fff;
        }

        body:has(#f-instagram:checked) label[for="f-instagram"] {
            background: var(--ig);
            border-color: var(--ig);
            color: #fff;
        }

        body:has(#f-tiktok:checked) label[for="f-tiktok"] {
            background: var(--tt);
            border-color: var(--tt);
            color: #04201e;
        }

        body:has(#f-facebook:checked) label[for="f-facebook"] {
            background: var(--fb);
            border-color: var(--fb);
            color: #fff;
        }

        body:has(#f-all:checked) label[for="f-all"] .count,
        body:has(#f-youtube:checked) label[for="f-youtube"] .count,
        body:has(#f-instagram:checked) label[for="f-instagram"] .count,
        body:has(#f-tiktok:checked) label[for="f-tiktok"] .count,
        body:has(#f-facebook:checked) label[for="f-facebook"] .count {
            background: rgba(255, 255, 255, .22);
            color: inherit;
        }

        body:has(#f-youtube:checked) label[for="f-youtube"] .dot,
        body:has(#f-instagram:checked) label[for="f-instagram"] .dot,
        body:has(#f-tiktok:checked) label[for="f-tiktok"] .dot,
        body:has(#f-facebook:checked) label[for="f-facebook"] .dot {
            background: currentColor;
        }

        /* fokus keyboard */
        body:has(#f-all:focus-visible) label[for="f-all"],
        body:has(#f-youtube:focus-visible) label[for="f-youtube"],
        body:has(#f-instagram:focus-visible) label[for="f-instagram"],
        body:has(#f-tiktok:focus-visible) label[for="f-tiktok"],
        body:has(#f-facebook:focus-visible) label[for="f-facebook"] {
            outline: 2px solid var(--fb);
            outline-offset: 2px;
        }

        /* sembunyikan postingan platform lain */
        body:has(#f-youtube:checked) .post:not([data-platform="youtube"]),
        body:has(#f-instagram:checked) .post:not([data-platform="instagram"]),
        body:has(#f-tiktok:checked) .post:not([data-platform="tiktok"]),
        body:has(#f-facebook:checked) .post:not([data-platform="facebook"]) {
            display: none;
        }

        /* pesan kosong per platform */
        .empty-note {
            display: none;
        }

        body:has(#f-youtube:checked) .empty-note[data-for="youtube"],
        body:has(#f-instagram:checked) .empty-note[data-for="instagram"],
        body:has(#f-tiktok:checked) .empty-note[data-for="tiktok"],
        body:has(#f-facebook:checked) .empty-note[data-for="facebook"] {
            display: block;
        }

        /* ---------- Feed (masonry via CSS columns) ---------- */
        .feed {
            column-gap: 1.5rem;
            column-count: 1;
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

        .post {
            --accent: var(--muted);
            break-inside: avoid;
            margin: 0 0 1.5rem;
            background: var(--surface);
            border: 1px solid var(--line);
            border-top: 4px solid var(--accent);
            border-radius: 22px 22px 16px 16px;
            overflow: hidden;
            box-shadow: var(--shadow);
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
            align-items: center;
            padding: .9rem 1.1rem .7rem;
            font-size: .9rem;
        }

        .post-head .name {
            display: inline-flex;
            align-items: center;
            gap: .55rem;
            font-family: var(--display);
            font-weight: 700;
            letter-spacing: -.01em;
        }

        .post-head .dot {
            background: var(--accent);
            box-shadow: 0 0 0 4px color-mix(in srgb, var(--accent) 22%, transparent);
        }

        .post-body {
            padding: 0 .85rem .85rem;
        }

        .post-body iframe {
            width: 100%;
            border: 0;
            border-radius: 12px;
            display: block;
            background: var(--bg);
        }

        .post-body .ratio {
            border-radius: 12px;
            overflow: hidden;
            background: var(--bg);
        }

        .post-body blockquote {
            margin: 0 !important;
        }

        .post-body .instagram-media,
        .post-body .tiktok-embed {
            min-width: 0 !important;
            max-width: 100% !important;
            width: 100% !important;
        }

        .empty-slot,
        .empty-note {
            border: 1.5px dashed var(--line);
            border-radius: 16px;
            padding: 2.5rem 1.25rem;
            text-align: center;
            color: var(--muted);
            font-size: .95rem;
            margin-bottom: 5rem;
        }

        /* ---------- Mobile ---------- */
        .post-body {
            overflow: hidden;
        }

        /* embed Facebook tidak boleh melebar melewati kartu */
        .post-body .fb-post,
        .post-body .fb-video,
        .post-body .fb-post span,
        .post-body .fb-video span,
        .post-body .fb-post iframe,
        .post-body .fb-video iframe {
            max-width: 100% !important;
        }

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
                padding-bottom: 3rem;
            }

            .post {
                margin-bottom: 1.1rem;
                border-radius: 20px 20px 14px 14px;
            }

            /* tab platform: bisa digeser, ujung kanan memudar sebagai petunjuk */
            .filters {
                margin-right: -12px;
                padding-right: 28px;
                -webkit-mask-image: linear-gradient(to right, #000 calc(100% - 32px), transparent);
                mask-image: linear-gradient(to right, #000 calc(100% - 32px), transparent);
            }

            .chip {
                min-height: 44px;
            }

            /* dropdown OPD menjadi bottom sheet */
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
                top: auto;
                left: 0;
                right: 0;
                bottom: 0;
                border-radius: 24px 24px 0 0;
                border-bottom: 0;
                padding: .5rem .75rem calc(.75rem + env(safe-area-inset-bottom, 0px));
                animation: opd-sheet .24s cubic-bezier(.2, .8, .2, 1);
            }

            .opd-dd .opd-panel::before {
                content: "";
                display: block;
                width: 40px;
                height: 4px;
                border-radius: 99px;
                background: var(--line);
                margin: .35rem auto .8rem;
            }

            .opd-dd .opd-list {
                max-height: 55vh;
            }

            .opd-dd .opd-option {
                padding: .85rem .8rem;
            }

            /* 16px mencegah iOS memperbesar layar saat mengetik */
            .opd-dd .opd-search {
                font-size: 16px;
            }

            body:has(.opd-dd[open]) {
                overflow: hidden;
            }
        }

        /* ---------- Footer ---------- */
        .site-foot {
            border-top: 1px solid var(--line);
            padding: 2rem 0 3rem;
            color: var(--muted);
            font-size: .9rem;
        }

        .site-foot a {
            color: var(--ink);
            text-decoration: none;
            margin-right: 1.25rem;
            font-weight: 500;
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
    </style>
    @livewireStyles
</head>

<body>

    <nav class="site-nav sticky-top">
        <div class="container py-3 d-flex align-items-center justify-content-between">
            <a class="brand" href="#"><span class="brand-mark"></span>Infus</a>
            <div class="nav-links d-none d-sm-block">
                <a href="{{ route('dashboard') }}">Dahsboard</a>
                <a href="{{ route('login') }}">Masuk</a>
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
    @livewireScriptConfig
    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/id_ID/sdk.js#xfbml=1&version=v26.0">
    </script>
    <script async src="https://www.instagram.com/embed.js"></script>
    <script async src="https://www.tiktok.com/embed.js"></script>
    <script>
        (function() {
            // Tutup panel setelah memilih OPD, lalu reset pencarian
            document.addEventListener('change', function(e) {
                if (e.target.name !== 'opd') return;
                var dd = e.target.closest('.opd-dd');
                if (dd) dd.open = false;
            });

            // Klik di luar menutup panel
            document.addEventListener('click', function(e) {
                document.querySelectorAll('.opd-dd[open]').forEach(function(dd) {
                    if (!dd.contains(e.target) || e.target === dd) dd.open = false;
                });
            });

            // Esc menutup panel dan mengembalikan fokus ke tombol
            document.addEventListener('keydown', function(e) {
                if (e.key !== 'Escape') return;
                var dd = document.querySelector('.opd-dd[open]');
                if (dd) {
                    dd.open = false;
                    dd.querySelector('summary').focus();
                }
            });

            // Saat dibuka: fokus ke kolom cari; saat ditutup: reset daftar
            document.addEventListener('toggle', function(e) {
                var dd = e.target;
                if (!dd.classList || !dd.classList.contains('opd-dd')) return;
                var s = dd.querySelector('.opd-search');
                if (dd.open && s && window.matchMedia('(hover: hover)').matches) {
                    setTimeout(function() {
                        s.focus();
                    }, 0);
                }
                if (!dd.open && s) {
                    s.value = '';
                    s.dispatchEvent(new Event('input', {
                        bubbles: true
                    }));
                }
            }, true);

            // Cari OPD
            document.addEventListener('input', function(e) {
                if (!e.target.classList || !e.target.classList.contains('opd-search')) return;
                var q = e.target.value.trim().toLowerCase();
                var panel = e.target.closest('.opd-panel');
                var shown = 0;
                panel.querySelectorAll('.opd-option').forEach(function(o) {
                    var hit = o.textContent.toLowerCase().indexOf(q) !== -1;
                    o.style.display = hit ? '' : 'none';
                    if (hit) shown++;
                });
                panel.querySelector('.opd-none').style.display = shown ? 'none' : 'block';
            });
        })();
    </script>
</body>

</html>
