<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beranda — Kumpulan Konten</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg: #f5f6f8;
            --surface: #ffffff;
            --ink: #15171c;
            --muted: #6b7280;
            --line: #e4e6eb;
            --yt: #ff2d3f;
            --ig: #d6249f;
            --tt: #00bfb3;
            --fb: #1877f2;
            color-scheme: light dark;
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #101216;
                --surface: #171a20;
                --ink: #eceef2;
                --muted: #9097a3;
                --line: #262a32;
            }
        }

        body {
            font-family: "Instrument Sans", system-ui, -apple-system, "Segoe UI", sans-serif;
            background: var(--bg);
            color: var(--ink);
            -webkit-font-smoothing: antialiased;
        }

        /* ---------- Navbar ---------- */
        .site-nav {
            background: color-mix(in srgb, var(--bg) 82%, transparent);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--line);
        }

        .brand {
            font-weight: 700;
            letter-spacing: -.02em;
            color: var(--ink);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: .6rem;
        }

        .brand-mark {
            width: 14px;
            height: 14px;
            border-radius: 4px;
            background: conic-gradient(var(--yt) 0 25%, var(--ig) 0 50%, var(--tt) 0 75%, var(--fb) 0);
        }

        /* ---------- Hero ---------- */
        .hero {
            padding: clamp(3rem, 9vw, 7rem) 0 2.5rem;
        }

        .hero h1 {
            font-size: clamp(2.4rem, 6.5vw, 4.75rem);
            font-weight: 600;
            line-height: 1.02;
            letter-spacing: -.04em;
            max-width: 14ch;
            margin: 0 0 1.25rem;
        }

        .hero p {
            color: var(--muted);
            font-size: 1.125rem;
            max-width: 46ch;
            margin: 0;
        }

        /* ---------- Filter (murni CSS, tanpa JavaScript) ---------- */
        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: .5rem;
            padding: 1.5rem 0 2rem;
        }

        .chip {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            border: 1px solid var(--line);
            background: var(--surface);
            color: var(--ink);
            border-radius: 999px;
            padding: .45rem 1rem;
            font-size: .9rem;
            font-weight: 500;
            cursor: pointer;
            user-select: none;
            transition: background-color .15s, color .15s, border-color .15s;
        }

        .chip:hover {
            border-color: var(--ink);
        }

        .dot {
            width: 8px;
            height: 8px;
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

        /* chip aktif */
        body:has(#f-all:checked) label[for="f-all"],
        body:has(#f-youtube:checked) label[for="f-youtube"],
        body:has(#f-instagram:checked) label[for="f-instagram"],
        body:has(#f-tiktok:checked) label[for="f-tiktok"],
        body:has(#f-facebook:checked) label[for="f-facebook"] {
            background: var(--ink);
            border-color: var(--ink);
            color: var(--bg);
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

        /* ---------- Feed (masonry via CSS columns) ---------- */
        .feed {
            column-gap: 1.25rem;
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
            break-inside: avoid;
            margin: 0 0 1.25rem;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 18px;
            overflow: hidden;
        }

        .post-head {
            display: flex;
            align-items: center;
            padding: .8rem 1rem;
            font-size: .85rem;
        }

        .post-head .name {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            font-weight: 600;
        }

        .post-body {
            padding: 0 1rem 1rem;
        }

        .post-body iframe {
            width: 100%;
            border: 0;
            border-radius: 10px;
            display: block;
            background: var(--bg);
        }

        .post-body .ratio {
            border-radius: 10px;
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

        .empty-slot {
            border: 1.5px dashed var(--line);
            border-radius: 10px;
            padding: 2.25rem 1.25rem;
            text-align: center;
            color: var(--muted);
            font-size: .9rem;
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
        }

        .site-foot a:hover {
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                transition: none !important;
            }
        }
    </style>
</head>

<body>

    <nav class="site-nav sticky-top">
        <div class="container py-3">
            <a class="brand" href="#"><span class="brand-mark"></span>Infus</a>
        </div>
    </nav>

    <header class="hero">
        <div class="container">
            <h1>Semua unggahan kami, satu halaman.</h1>
            <p>Video dan postingan terbaru dari YouTube, Instagram, TikTok, dan Facebook.</p>
        </div>
    </header>

    <main class="container">
        <input type="radio" name="f" id="f-all" class="visually-hidden" checked>
        <input type="radio" name="f" id="f-youtube" class="visually-hidden">
        <input type="radio" name="f" id="f-instagram" class="visually-hidden">
        <input type="radio" name="f" id="f-tiktok" class="visually-hidden">
        <input type="radio" name="f" id="f-facebook" class="visually-hidden">
        <div class="filters" role="group" aria-label="Filter platform">
            <label class="chip" for="f-all">Semua</label>
            <label class="chip" for="f-youtube"><span class="dot youtube"></span>YouTube</label>
            <label class="chip" for="f-instagram"><span class="dot instagram"></span>Instagram</label>
            <label class="chip" for="f-tiktok"><span class="dot tiktok"></span>TikTok</label>
            <label class="chip" for="f-facebook"><span class="dot facebook"></span>Facebook</label>
        </div>
        <section class="feed">
            <article class="post" data-platform="youtube">
                <div class="post-head"><span class="name"><span class="dot youtube"></span>YouTube</span></div>
                <div class="post-body">
                    <div class="ratio ratio-16x9">
                        <iframe src="https://www.youtube-nocookie.com/embed/aqz-KE-bpKQ" title="Video YouTube"
                            loading="lazy" allow="accelerometer; encrypted-media; picture-in-picture; fullscreen"
                            allowfullscreen></iframe>
                    </div>
                </div>
            </article>
            <article class="post" data-platform="youtube">
                <div class="post-head"><span class="name"><span class="dot youtube"></span>YouTube</span></div>
                <div class="post-body">
                    <!-- GANTI kotak ini dengan embed YouTube (lihat contoh di atas file) -->
                    <div class="empty-slot">Tempel embed YouTube di sini.</div>
                </div>
            </article>
            <article class="post" data-platform="youtube">
                <div class="post-head"><span class="name"><span class="dot youtube"></span>YouTube</span></div>
                <div class="post-body">
                    <!-- GANTI kotak ini dengan embed YouTube (lihat contoh di atas file) -->
                    <div class="empty-slot">Tempel embed YouTube di sini.</div>
                </div>
            </article>
            <article class="post" data-platform="instagram">
                <div class="post-head"><span class="name"><span class="dot instagram"></span>Instagram</span></div>
                <div class="post-body">
                    <!-- GANTI kotak ini dengan embed Instagram (lihat contoh di atas file) -->
                    <div class="empty-slot">Tempel embed Instagram di sini.</div>
                </div>
            </article>
            <article class="post" data-platform="instagram">
                <div class="post-head"><span class="name"><span class="dot instagram"></span>Instagram</span></div>
                <div class="post-body">
                    <!-- GANTI kotak ini dengan embed Instagram (lihat contoh di atas file) -->
                    <div class="empty-slot">Tempel embed Instagram di sini.</div>
                </div>
            </article>
            <article class="post" data-platform="instagram">
                <div class="post-head"><span class="name"><span class="dot instagram"></span>Instagram</span></div>
                <div class="post-body">
                    <!-- GANTI kotak ini dengan embed Instagram (lihat contoh di atas file) -->
                    <div class="empty-slot">Tempel embed Instagram di sini.</div>
                </div>
            </article>
            <article class="post" data-platform="tiktok">
                <div class="post-head"><span class="name"><span class="dot tiktok"></span>TikTok</span></div>
                <div class="post-body">
                    <!-- GANTI kotak ini dengan embed TikTok (lihat contoh di atas file) -->
                    <div class="empty-slot">Tempel embed TikTok di sini.</div>
                </div>
            </article>
            <article class="post" data-platform="tiktok">
                <div class="post-head"><span class="name"><span class="dot tiktok"></span>TikTok</span></div>
                <div class="post-body">
                    <!-- GANTI kotak ini dengan embed TikTok (lihat contoh di atas file) -->
                    <div class="empty-slot">Tempel embed TikTok di sini.</div>
                </div>
            </article>
            <article class="post" data-platform="tiktok">
                <div class="post-head"><span class="name"><span class="dot tiktok"></span>TikTok</span></div>
                <div class="post-body">
                    <!-- GANTI kotak ini dengan embed TikTok (lihat contoh di atas file) -->
                    <div class="empty-slot">Tempel embed TikTok di sini.</div>
                </div>
            </article>
            @foreach ($facebookPosts as $fb)
                <article class="post" data-platform="facebook">
                    <div class="post-head"><span class="name"><span class="dot facebook"></span>Facebook</span>
                    </div>
                    <div class="post-body">
                        @if ($fb['type'] === 'video')
                            <div class="fb-video" data-href="{{ $fb['href'] }}" data-width="500"
                                data-show-text="false"></div>
                        @else
                            <div class="fb-post" data-href="{{ $fb['href'] }}" data-width="500"
                                data-show-text="true"></div>
                        @endif
                    </div>
                </article>
            @endforeach
            <article class="post" data-platform="facebook">
                <div class="post-head"><span class="name"><span class="dot facebook"></span>Facebook</span></div>
                <div class="post-body">
                    <!-- GANTI kotak ini dengan embed Facebook (lihat contoh di atas file) -->
                    <div class="empty-slot">Tempel embed Facebook di sini.</div>
                </div>
            </article>
        </section>
    </main>

    <footer class="site-foot">
        <div class="container d-flex flex-wrap justify-content-between gap-3">
            <div>
                <a href="#">YouTube</a><a href="#">Instagram</a><a href="#">TikTok</a><a
                    href="#">Facebook</a>
            </div>
            <div>&copy; 2026 Nama Brand</div>
        </div>
    </footer>
    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/id_ID/sdk.js#xfbml=1&version=v26.0">
    </script>
    <!-- Script resmi dari Instagram & TikTok (wajib agar embed mereka tampil). Hapus salah satu jika platformnya tidak dipakai. -->
    <script async src="https://www.instagram.com/embed.js"></script>
    <script async src="https://www.tiktok.com/embed.js"></script>
</body>

</html>
