<div>
    @php
        use Illuminate\Support\Str;

        $labels = ['youtube' => 'YouTube', 'instagram' => 'Instagram', 'tiktok' => 'TikTok', 'facebook' => 'Facebook'];
        $counts = collect($posts)->countBy('platform');

        // Daftar OPD unik dari data postingan: [slug => nama]
        $opds = collect($posts)
            ->pluck('opd')
            ->filter()
            ->unique()
            ->sort()
            ->mapWithKeys(fn($nama) => [Str::slug($nama) => $nama]);

        // Jumlah postingan per OPD
        $opdCounts = collect($posts)->countBy(fn($p) => filled($p['opd'] ?? null) ? Str::slug($p['opd']) : '');
    @endphp

    <style>
        /* ===== Filter OPD (murni CSS, satu aturan per OPD) ===== */
        @foreach ($opds as $slug => $nama)
            body:has(#opd-{{ $slug }}:checked) .post:not([data-opd="{{ $slug }}"]) {
                display: none;
            }

            body:has(#opd-{{ $slug }}:checked) .opd-dd .sel[data-for="{{ $slug }}"] {
                display: inline;
            }
        @endforeach

        body:has(#opd-all:checked) .opd-dd .sel[data-for="all"] {
            display: inline;
        }

        /* ===== Dropdown OPD ===== */
        .opd-dd {
            position: relative;
            max-width: 460px;
            margin-bottom: 1.25rem;
        }

        .opd-dd summary {
            list-style: none;
            display: flex;
            align-items: center;
            gap: .9rem;
            padding: .7rem .8rem .7rem .7rem;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 18px;
            box-shadow: var(--shadow);
            cursor: pointer;
            user-select: none;
            transition: border-color .15s, box-shadow .15s;
        }

        .opd-dd summary::-webkit-details-marker {
            display: none;
        }

        .opd-dd summary:hover {
            border-color: var(--ink);
        }

        .opd-dd summary:focus-visible {
            outline: 2px solid var(--fb);
            outline-offset: 2px;
        }

        .opd-dd[open] summary {
            border-color: var(--fb);
            box-shadow: 0 0 0 4px color-mix(in srgb, var(--fb) 18%, transparent);
        }

        .opd-ico {
            flex: none;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: conic-gradient(var(--yt) 0 25%, var(--ig) 0 50%, var(--tt) 0 75%, var(--fb) 0);
            transform: rotate(-6deg);
        }

        .opd-ico svg {
            width: 20px;
            height: 20px;
            stroke: #fff;
            transform: rotate(6deg);
        }

        .opd-text {
            flex: 1;
            min-width: 0;
            line-height: 1.25;
        }

        .opd-text small {
            display: block;
            color: var(--muted);
            font-size: .75rem;
            font-weight: 500;
        }

        .opd-text .sel {
            display: none;
            font-family: var(--display);
            font-weight: 700;
            font-size: 1.02rem;
            letter-spacing: -.01em;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
        }

        .opd-text .val {
            display: block;
            overflow: hidden;
        }

        .opd-chev {
            flex: none;
            width: 18px;
            height: 18px;
            stroke: var(--muted);
            transition: transform .2s;
        }

        .opd-dd[open] .opd-chev {
            transform: rotate(180deg);
        }

        /* Panel */
        .opd-panel {
            position: absolute;
            z-index: 40;
            top: calc(100% + 8px);
            left: 0;
            right: 0;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 20px;
            box-shadow: 0 24px 60px -12px rgba(14, 19, 48, .35);
            padding: .6rem;
            transform-origin: top center;
            animation: opd-pop .16s ease-out;
        }

        @keyframes opd-pop {
            from {
                opacity: 0;
                transform: translateY(-6px) scale(.98);
            }
        }

        .opd-search {
            width: 100%;
            border: 1px solid var(--line);
            background: var(--bg);
            color: var(--ink);
            border-radius: 12px;
            padding: .6rem .9rem;
            font: inherit;
            font-size: .92rem;
            margin-bottom: .5rem;
        }

        .opd-search:focus-visible {
            outline: 2px solid var(--fb);
            outline-offset: 1px;
        }

        .opd-list {
            max-height: min(320px, 50vh);
            overflow-y: auto;
            display: grid;
            gap: 2px;
            overscroll-behavior: contain;
        }

        .opd-option {
            display: flex;
            align-items: center;
            gap: .7rem;
            padding: .6rem .7rem;
            border-radius: 12px;
            cursor: pointer;
            font-size: .93rem;
            font-weight: 500;
            transition: background-color .12s;
        }

        .opd-option:hover {
            background: color-mix(in srgb, var(--ink) 6%, transparent);
        }

        .opd-option:has(input:checked) {
            background: color-mix(in srgb, var(--fb) 13%, transparent);
            font-weight: 600;
        }

        .opd-option:has(input:focus-visible) {
            outline: 2px solid var(--fb);
            outline-offset: -2px;
        }

        .opd-option .nm {
            flex: 1;
            min-width: 0;
        }

        .opd-option .n {
            flex: none;
            font-size: .75rem;
            font-weight: 600;
            color: var(--muted);
            background: color-mix(in srgb, var(--ink) 8%, transparent);
            padding: .08rem .5rem;
            border-radius: 99px;
        }

        .opd-option .tick {
            flex: none;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            border: 1.5px solid var(--line);
            display: grid;
            place-items: center;
        }

        .opd-option:has(input:checked) .tick {
            background: var(--fb);
            border-color: var(--fb);
        }

        .opd-option:has(input:checked) .tick::after {
            content: "";
            width: 5px;
            height: 9px;
            border: solid #fff;
            border-width: 0 2px 2px 0;
            transform: translateY(-1px) rotate(45deg);
        }

        .opd-none {
            display: none;
            padding: 1rem;
            text-align: center;
            color: var(--muted);
            font-size: .9rem;
        }
    </style>

    <div>
        {{-- Pilih OPD --}}
        <details class="opd-dd" wire:ignore>
            <summary aria-label="Pilih OPD">
                <span class="opd-ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-4h6v4M9 11h.01M15 11h.01M12 11h.01" />
                    </svg>
                </span>
                <span class="opd-text">
                    <small>Pilih OPD</small>
                    <span class="val">
                        <span class="sel" data-for="all">Semua OPD</span>
                        @foreach ($opds as $slug => $nama)
                            <span class="sel" data-for="{{ $slug }}">{{ $nama }}</span>
                        @endforeach
                    </span>
                </span>
                <svg class="opd-chev" viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 9l6 6 6-6" />
                </svg>
            </summary>

            <div class="opd-panel">
                @if ($opds->count() > 6)
                    <input type="search" class="opd-search" placeholder="Cari OPD…" aria-label="Cari OPD"
                        autocomplete="off">
                @endif

                <div class="opd-list" role="radiogroup" aria-label="Daftar OPD">
                    <label class="opd-option">
                        <input type="radio" name="opd" id="opd-all" class="visually-hidden" checked>
                        <span class="tick"></span>
                        <span class="nm">Semua OPD</span>
                        <span class="n">{{ collect($posts)->count() }}</span>
                    </label>
                    @foreach ($opds as $slug => $nama)
                        <label class="opd-option">
                            <input type="radio" name="opd" id="opd-{{ $slug }}" class="visually-hidden">
                            <span class="tick"></span>
                            <span class="nm">{{ $nama }}</span>
                            <span class="n">{{ $opdCounts[$slug] ?? 0 }}</span>
                        </label>
                    @endforeach
                    <div class="opd-none">OPD tidak ditemukan.</div>
                </div>
            </div>
        </details>

        <input type="radio" name="f" id="f-all" class="visually-hidden" checked>
        <input type="radio" name="f" id="f-youtube" class="visually-hidden">
        <input type="radio" name="f" id="f-instagram" class="visually-hidden">
        <input type="radio" name="f" id="f-tiktok" class="visually-hidden">
        <input type="radio" name="f" id="f-facebook" class="visually-hidden">

        <div class="filter-bar">
            <div class="filters" role="group" aria-label="Filter platform">
                <label class="chip" for="f-all">Semua <span
                        class="count">{{ collect($posts)->count() }}</span></label>
                @foreach ($labels as $key => $label)
                    <label class="chip" for="f-{{ $key }}">
                        <span class="dot {{ $key }}"></span>{{ $label }}
                        <span class="count">{{ $counts[$key] ?? 0 }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        @foreach ($labels as $key => $label)
            @if (($counts[$key] ?? 0) === 0)
                <div class="empty-note" data-for="{{ $key }}">
                    Belum ada unggahan dari {{ $label }}. Cek lagi nanti.
                </div>
            @endif
        @endforeach

        <section class="feed" id="feed" wire:ignore>
            @foreach ($posts as $post)
                <article class="post" data-platform="{{ $post['platform'] }}"
                    data-opd="{{ filled($post['opd'] ?? null) ? Str::slug($post['opd']) : '' }}">
                    <div class="post-head"><span class="name"><span
                                class="dot {{ $post['platform'] }}"></span>{{ $labels[$post['platform']] }}</span>
                        @if (filled($post['opd'] ?? null))
                            <span class="ms-auto text-truncate" style="max-width: 55%; color: var(--muted); font-size: .8rem;"
                                title="{{ $post['opd'] }}">{{ $post['opd'] }}</span>
                        @endif
                    </div>
                    <div class="post-body">
                        @if ($post['platform'] === 'youtube')
                            <div class="ratio ratio-16x9">
                                <iframe src="{{ $post['src'] }}" title="Video YouTube" loading="lazy"
                                    allow="accelerometer; encrypted-media; picture-in-picture; fullscreen"
                                    allowfullscreen></iframe>
                            </div>
                        @elseif ($post['platform'] === 'instagram')
                            <iframe src="{{ $post['src'] }}" title="Postingan Instagram" height="480" loading="lazy"
                                scrolling="no" allowtransparency="true"></iframe>
                        @elseif ($post['platform'] === 'tiktok')
                            <div class="ratio mx-auto" style="--bs-aspect-ratio: 177%; max-width: 325px;">
                                <iframe src="{{ $post['src'] }}" title="TikTok" allow="fullscreen" loading="lazy"
                                    style="border:0; border-radius: 12px;"></iframe>
                            </div>
                        @elseif ($post['platform'] === 'facebook')
                            @if ($post['type'] === 'video')
                                <div class="fb-video" data-href="{{ $post['href'] }}" data-width="500"
                                    data-show-text="false"></div>
                            @else
                                <div class="fb-post" data-href="{{ $post['href'] }}" data-width="500"
                                    data-show-text="true"></div>
                            @endif
                        @endif
                    </div>
                </article>
            @endforeach
        </section>
    </div>
</div>