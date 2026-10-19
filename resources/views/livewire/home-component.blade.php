<div>
    <style>
        /* ============ Filter (ikut tema dari layout: --bg, --surface, --ink, --line, --muted) ============ */
        .feed-filters {
            --fd-surface: var(--surface, #fff);
            --fd-field: var(--bg, #f5f6fa);
            --fd-border: var(--line, #dadeea);
            --fd-text: var(--ink, #0e1330);
            --fd-muted: var(--muted, #5d6480);
            --fd-accent: var(--fb, #1877f2);
            --fd-hover: color-mix(in srgb, var(--fd-text) 7%, transparent);
            --fd-ring: color-mix(in srgb, var(--fd-accent) 28%, transparent);

            display: flex;
            align-items: center;
            gap: .75rem 1rem;
            margin-bottom: 1.5rem;
        }

        /* ---- dropdown OPD ---- */
        .opd-dd {
            position: relative;
            flex: none;
            width: 360px;
            color: var(--fd-text);
        }

        .opd-dd summary {
            list-style: none;
            display: flex;
            align-items: center;
            gap: .85rem;
            padding: .65rem .8rem .65rem .65rem;
            background: var(--fd-surface);
            border: 1px solid var(--fd-border);
            border-radius: 18px;
            box-shadow: var(--shadow, 0 4px 14px rgba(0, 0, 0, .1));
            cursor: pointer;
            user-select: none;
            transition: border-color .15s, box-shadow .15s;
        }

        .opd-dd summary::-webkit-details-marker {
            display: none;
        }

        .opd-dd summary:hover {
            border-color: var(--fd-text);
        }

        .opd-dd summary:focus-visible {
            outline: 2px solid var(--fd-accent);
            outline-offset: 2px;
        }

        .opd-dd[open] summary {
            border-color: var(--fd-accent);
            box-shadow: 0 0 0 4px var(--fd-ring);
        }

        .opd-ico {
            flex: none;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: conic-gradient(var(--yt, #ff2d3f) 0 25%, var(--ig, #d6249f) 0 50%, var(--tt, #00bfb3) 0 75%, var(--fb, #1877f2) 0);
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
            color: var(--fd-muted);
            font-size: .75rem;
            font-weight: 500;
        }

        .opd-text .val {
            display: block;
            overflow: hidden;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: -.01em;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .opd-chev {
            flex: none;
            width: 18px;
            height: 18px;
            stroke: var(--fd-muted);
            transition: transform .2s;
        }

        .opd-dd[open] .opd-chev {
            transform: rotate(180deg);
        }

        .opd-backdrop,
        .opd-sheet-head {
            display: none;
        }

        .opd-panel {
            position: absolute;
            z-index: 40;
            top: calc(100% + 8px);
            left: 0;
            right: 0;
            padding: .6rem;
            background: var(--fd-surface);
            border: 1px solid var(--fd-border);
            border-radius: 20px;
            box-shadow: 0 24px 60px -12px rgba(0, 0, 0, .45);
            transform-origin: top center;
            animation: fd-pop .16s ease-out;
        }

        @keyframes fd-pop {
            from {
                opacity: 0;
                transform: translateY(-6px) scale(.98);
            }
        }

        @keyframes fd-sheet {
            from {
                transform: translateY(100%);
            }
        }

        @keyframes fd-fade {
            from {
                opacity: 0;
            }
        }

        .opd-search {
            width: 100%;
            margin-bottom: .5rem;
            padding: .6rem .9rem;
            border: 1px solid var(--fd-border);
            border-radius: 12px;
            background: var(--fd-field);
            color: var(--fd-text);
            font: inherit;
            font-size: .92rem;
        }

        .opd-search::placeholder {
            color: var(--fd-muted);
        }

        .opd-search:focus-visible {
            outline: 2px solid var(--fd-accent);
            outline-offset: 1px;
        }

        .opd-list {
            max-height: min(320px, 50vh);
            overflow-y: auto;
            display: grid;
            gap: 2px;
            overscroll-behavior: contain;
            scrollbar-width: thin;
        }

        .opd-option {
            display: flex;
            align-items: center;
            gap: .7rem;
            padding: .6rem .7rem;
            border-radius: 12px;
            font-size: .93rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color .12s;
        }

        .opd-option:hover {
            background: var(--fd-hover);
        }

        .opd-option:has(input:checked) {
            background: color-mix(in srgb, var(--fd-accent) 15%, transparent);
            font-weight: 600;
        }

        .opd-option:has(input:focus-visible) {
            outline: 2px solid var(--fd-accent);
            outline-offset: -2px;
        }

        .opd-option .nm {
            flex: 1;
            min-width: 0;
        }

        .opd-option .n {
            flex: none;
            padding: .08rem .5rem;
            border-radius: 99px;
            background: color-mix(in srgb, var(--fd-text) 9%, transparent);
            color: var(--fd-muted);
            font-size: .75rem;
            font-weight: 600;
        }

        .opd-option .tick {
            flex: none;
            width: 18px;
            height: 18px;
            display: grid;
            place-items: center;
            border: 1.5px solid color-mix(in srgb, var(--fd-text) 28%, transparent);
            border-radius: 50%;
        }

        .opd-option:has(input:checked) .tick {
            background: var(--fd-accent);
            border-color: var(--fd-accent);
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
            padding: 1rem;
            color: var(--fd-muted);
            font-size: .9rem;
            text-align: center;
        }

        [x-cloak] {
            display: none !important;
        }

        /* ---- chip platform ---- */
        .plat-chips {
            display: flex;
            flex: 1 1 auto;
            flex-wrap: wrap;
            gap: .5rem;
            min-width: 0;
        }

        .plat-chip {
            --c: var(--fd-text);
            --on: var(--fd-field);
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            flex: none;
            padding: .5rem .95rem;
            border: 1px solid var(--fd-border);
            border-radius: 14px;
            background: var(--fd-surface);
            color: var(--fd-text);
            font-size: .9rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform .15s, background-color .15s, color .15s, border-color .15s;
        }

        .plat-chip[data-p="youtube"] {
            --c: var(--yt, #ff2d3f);
            --on: #fff;
        }

        .plat-chip[data-p="instagram"] {
            --c: var(--ig, #d6249f);
            --on: #fff;
        }

        .plat-chip[data-p="tiktok"] {
            --c: var(--tt, #00bfb3);
            --on: #04201e;
        }

        .plat-chip[data-p="facebook"] {
            --c: var(--fb, #1877f2);
            --on: #fff;
        }

        .plat-chip .dot {
            background: var(--c);
        }

        .plat-chip:hover {
            border-color: var(--c);
        }

        .plat-chip:active {
            transform: scale(.96);
        }

        .plat-chip:focus-visible {
            outline: 2px solid var(--fd-accent);
            outline-offset: 2px;
        }

        .plat-chip.active {
            background: var(--c);
            border-color: var(--c);
            color: var(--on);
        }

        .plat-chip.active .dot {
            background: currentColor;
        }

        .feed-empty {
            column-span: all;
            grid-column: 1 / -1;
            padding: 2.5rem 1.25rem;
            border: 1.5px dashed var(--line, #dadeea);
            border-radius: 16px;
            color: var(--muted, #5d6480);
            font-size: .95rem;
            text-align: center;
        }

        /* ---- tombol reset filter ---- */
        .filter-reset {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            flex: none;
            padding: .5rem .9rem;
            border: 1px dashed var(--fd-border);
            border-radius: 14px;
            background: transparent;
            color: var(--fd-muted);
            font-size: .88rem;
            font-weight: 600;
            cursor: pointer;
            transition: color .15s, border-color .15s, background-color .15s, transform .15s;
        }

        .filter-reset svg {
            width: 15px;
            height: 15px;
            flex: none;
        }

        .filter-reset .cnt {
            min-width: 18px;
            padding: 0 .35rem;
            border-radius: 99px;
            background: var(--fd-accent);
            color: #fff;
            font-size: .7rem;
            line-height: 18px;
            text-align: center;
        }

        .filter-reset:hover {
            border-style: solid;
            border-color: var(--fd-text);
            background: var(--fd-hover);
            color: var(--fd-text);
        }

        .filter-reset:active {
            transform: scale(.96);
        }

        .filter-reset:focus-visible {
            outline: 2px solid var(--fd-accent);
            outline-offset: 2px;
        }

        .feed-empty .filter-reset {
            margin-top: 1rem;
            border-style: solid;
            color: var(--ink, #0e1330);
        }

        /* ============ Embed (tidak bergantung pada Bootstrap .ratio) ============ */
        .embed-box {
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 9;
            border-radius: 12px;
            background: var(--bg, #eef0f6);
            overflow: hidden;
        }

        .embed-box.is-vertical {
            max-width: 325px;
            aspect-ratio: 9 / 16;
            margin-inline: auto;
        }

        .embed-box iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
            border-radius: 0;
        }

        /* ============ Shimmer placeholder ============ */
        .sk,
        .embed-box::before,
        .embed-shim::before {
            --sk-base: color-mix(in srgb, var(--ink, #0e1330) 7%, transparent);
            --sk-hi: color-mix(in srgb, var(--ink, #0e1330) 15%, transparent);
            background: linear-gradient(100deg, var(--sk-base) 30%, var(--sk-hi) 50%, var(--sk-base) 70%);
            background-size: 250% 100%;
            animation: sk-shimmer 1.4s linear infinite;
        }

        @keyframes sk-shimmer {
            from {
                background-position: 150% 0;
            }

            to {
                background-position: -100% 0;
            }
        }

        .sk {
            display: block;
            border-radius: 8px;
        }

        .embed-box::before,
        .embed-shim::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 12px;
        }

        .embed-shim {
            position: relative;
        }

        /* iframe transparan sebelum termuat, jadi shimmer terlihat; setelah termuat kontennya menutupi */
        .embed-box iframe,
        .embed-shim iframe {
            position: relative;
            z-index: 1;
            background: transparent;
        }

        .embed-box iframe {
            position: absolute;
        }

        .embed-box.sk-tall {
            aspect-ratio: 4 / 5;
        }

        /* skeleton feed saat filter berganti */
        .feed-wrap>.feed-skel {
            display: none;
        }

        .feed-wrap.is-loading>.feed:not(.feed-skel) {
            display: none;
        }

        .feed-wrap.is-loading>.feed-skel {
            display: block;
        }

        @media (prefers-reduced-motion: reduce) {

            .sk,
            .embed-box::before,
            .embed-shim::before {
                animation: none;
            }
        }

        /* ============ Mobile ============ */
        @media (max-width: 767.98px) {
            .feed-wrap.is-loading>.feed-skel {
                display: grid;
            }

            /* YouTube (bukan Shorts) ikut memanjang ke bawah mengisi kartu,
               supaya tingginya sama dengan kartu di sebelahnya (TikTok, dll) */
            .post[data-platform="youtube"] .post-body {
                display: flex;
                flex-direction: column;
            }

            .post[data-platform="youtube"] .embed-box:not(.is-vertical) {
                flex: 1 1 auto;
                /* tinggi minimal tetap 16:9 */
            }

            .feed-filters {
                flex-direction: column;
                align-items: stretch;
                gap: .75rem;
            }

            .opd-dd {
                width: 100%;
            }

            /* chip: satu baris, geser horizontal */
            .plat-chips {
                flex: none;
                flex-wrap: nowrap;
                margin-inline: -.75rem;
                padding: 2px .75rem 2px .75rem;
                overflow-x: auto;
                scrollbar-width: none;
                -webkit-mask-image: linear-gradient(to right, #000 calc(100% - 28px), transparent);
                mask-image: linear-gradient(to right, #000 calc(100% - 28px), transparent);
            }

            .plat-chips::-webkit-scrollbar {
                display: none;
            }

            .plat-chip {
                min-height: 44px;
            }

            .filter-reset {
                align-self: flex-start;
                min-height: 44px;
            }

            /* dropdown jadi bottom sheet */
            .opd-dd::before {
                content: none !important;
            }

            .opd-dd[open] .opd-backdrop {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 55;
                background: rgba(8, 10, 28, .55);
                animation: fd-fade .2s ease-out;
            }

            .opd-dd .opd-panel {
                position: fixed;
                z-index: 60;
                inset: auto 0 0 0;
                padding: .5rem .75rem calc(.75rem + env(safe-area-inset-bottom, 0px));
                border-bottom: 0;
                border-radius: 24px 24px 0 0;
                animation: fd-sheet .24s cubic-bezier(.2, .8, .2, 1);
            }

            .opd-dd .opd-panel::before {
                content: "";
                display: block;
                width: 40px;
                height: 4px;
                margin: .3rem auto .5rem;
                border-radius: 99px;
                background: var(--fd-border);
            }

            .opd-sheet-head {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 0 .25rem .6rem;
                font-weight: 700;
                font-size: 1.05rem;
            }

            .opd-sheet-close {
                width: 36px;
                height: 36px;
                display: grid;
                place-items: center;
                border: 0;
                border-radius: 50%;
                background: var(--fd-hover);
                color: var(--fd-text);
                font-size: 1.1rem;
                line-height: 1;
            }

            .opd-dd .opd-list {
                max-height: 52vh;
                max-height: 52dvh;
            }

            .opd-dd .opd-option {
                padding: .85rem .8rem;
            }

            .opd-dd .opd-search {
                font-size: 16px;
                /* cegah auto-zoom iOS */
            }

            body:has(.opd-dd[open]) {
                overflow: hidden;
            }
        }
    </style>

    {{-- ===== Filter: OPD + Platform ===== --}}
    <div class="feed-filters">
        @php
            $opdNames = $opds->pluck('name')->map(fn($n) => mb_strtolower($n))->values();
        @endphp

        <details class="opd-dd" x-data="{
            q: '',
            names: @js($opdNames),
            get empty() {
                const s = this.q.trim().toLowerCase();
                return s !== '' && !this.names.some(n => n.includes(s)) && !'semua opd'.includes(s);
            }
        }"
            x-on:toggle="if ($el.open) { if (window.matchMedia('(min-width: 768px)').matches) $nextTick(() => $refs.s.focus()) } else { q = '' }"
            @click.outside="$el.removeAttribute('open')" @keydown.escape="$el.removeAttribute('open')">
            <summary>
                <span class="opd-ico">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
                    </svg>
                </span>
                <span class="opd-text">
                    <small>Filter OPD</small>
                    <span class="val">{{ $opdName }}</span>
                </span>
                <svg class="opd-chev" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <polyline points="6 9 12 15 18 9" />
                </svg>
            </summary>

            <div class="opd-backdrop" @click="$root.removeAttribute('open')"></div>

            <div class="opd-panel">
                <div class="opd-sheet-head">
                    <span>Pilih OPD</span>
                    <button type="button" class="opd-sheet-close" aria-label="Tutup"
                        @click="$root.removeAttribute('open')">&times;</button>
                </div>

                <input type="search" class="opd-search" placeholder="Cari OPD..." x-ref="s" x-model="q"
                    autocomplete="off">

                <div class="opd-list" @change="$root.removeAttribute('open')">
                    <label class="opd-option" data-n="semua opd"
                        x-show="$el.dataset.n.includes(q.trim().toLowerCase())">
                        <input type="radio" name="opd" value="" class="visually-hidden"
                            wire:model.live="opd">
                        <span class="nm">Semua OPD</span>
                        <span class="tick"></span>
                    </label>

                    @foreach ($opds as $o)
                        <label class="opd-option" wire:key="opd-{{ $o->id }}"
                            data-n="{{ mb_strtolower($o->name) }}"
                            x-show="$el.dataset.n.includes(q.trim().toLowerCase())">
                            <input type="radio" name="opd" value="{{ $o->id }}" class="visually-hidden"
                                wire:model.live="opd">
                            <span class="nm">{{ $o->name }}</span>
                            <span class="n">{{ $opdCounts[$o->id] ?? 0 }}</span>
                            <span class="tick"></span>
                        </label>
                    @endforeach

                    <div class="opd-none" x-show="empty" x-cloak>OPD tidak ditemukan.</div>
                </div>
            </div>
        </details>

        <div class="plat-chips">
            <button type="button" class="plat-chip {{ $platform === '' ? 'active' : '' }}"
                wire:click="$set('platform', '')">Semua</button>

            @foreach ($platforms as $p)
                <button type="button" wire:key="plat-{{ $p->id }}" data-p="{{ strtolower($p->name) }}"
                    class="plat-chip {{ (string) $platform === (string) $p->id ? 'active' : '' }}"
                    wire:click="$set('platform', '{{ $p->id }}')">
                    <span class="dot"></span>{{ $p->name }}
                </button>
            @endforeach
        </div>

        @if ($opd !== '' || $platform !== '')
            <button type="button" class="filter-reset" wire:click="resetFilters" wire:loading.attr="disabled"
                wire:target="resetFilters">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <polyline points="1 4 1 10 7 10" />
                    <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10" />
                </svg>
                Reset filter
                <span class="cnt">{{ ($opd !== '' ? 1 : 0) + ($platform !== '' ? 1 : 0) }}</span>
            </button>
        @endif
    </div>

    {{-- ===== Feed ===== --}}
    <div class="feed-wrap" wire:loading.class="is-loading" wire:target="opd,platform,resetFilters">
        <section class="feed" id="feed">
            @forelse ($posts as $post)
                @php $e = $post->embed; @endphp

                @continue(!$e)

                <article class="post" data-platform="{{ $e['platform'] }}" wire:key="post-{{ $post->id }}">
                    <div class="post-head">
                        <span class="name">
                            <span class="dot {{ $e['platform'] }}"></span>{{ $post->platform->name }}
                        </span>
                        <span class="post-opd">{{ $post->user?->opd?->name ?? '-' }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center gap-2 px-3 py-2">
                        <time class="post-date text-nowrap" datetime="{{ $post->created_at->toDateString() }}">
                            {{ $post->created_at->translatedFormat('d M Y') }}
                        </time>

                        <a href="{{ $e['href'] }}" target="_blank" rel="noopener noreferrer"
                            class="post-open small fw-semibold text-decoration-none text-reset opacity-75 text-nowrap"
                            aria-label="Kunjungi postingan di {{ $post->platform->name }}">
                            Kunjungi postingan ↗
                        </a>
                    </div>
                    <div class="post-body">
                        @switch($e['platform'])
                            @case('youtube')
                                <div class="embed-box {{ !empty($e['short']) ? 'is-vertical' : '' }}" wire:ignore
                                    x-data="{ on: false }" x-data="{ on: false }"
                                    x-intersect.margin.400px.once="on = true">
                                    <template x-if="on">
                                        <iframe src="{{ $e['src'] }}" title="Video YouTube"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share; fullscreen"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                    </template>
                                </div>
                            @break

                            @case('instagram')
                                <div class="embed-shim" wire:ignore style="min-height:600px" x-data="{
                                    on: false,
                                    h: 600,
                                    onMsg(e) {
                                        if (e.source !== this.$refs.f?.contentWindow) return;
                                        try {
                                            const d = typeof e.data === 'string' ? JSON.parse(e.data) : e.data;
                                            if (d && d.type === 'MEASURE' && d.details && d.details.height) {
                                                this.h = Math.ceil(d.details.height);
                                            }
                                        } catch (_) {}
                                    }
                                }"
                                    x-intersect.margin.400px.once="on = true" @message.window="onMsg($event)">
                                    <template x-if="on">
                                        <iframe x-ref="f" src="{{ $e['src'] }}" title="Postingan Instagram"
                                            :height="h" scrolling="no" style="border:0;width:100%"
                                            allow="encrypted-media; picture-in-picture; clipboard-write; fullscreen; local-network-access"
                                            referrerpolicy="strict-origin-when-cross-origin"></iframe>
                                    </template>
                                </div>
                            @break

                            @case('tiktok')
                                <div class="embed-box is-vertical" x-data="{ on: false }"
                                    x-intersect.margin.400px.once="on = true">
                                    <template x-if="on">
                                        <iframe src="{{ $e['src'] }}" title="TikTok"
                                            allow="fullscreen; autoplay; accelerometer; gyroscope; encrypted-media; picture-in-picture; clipboard-write"
                                            referrerpolicy="strict-origin-when-cross-origin"></iframe>
                                    </template>
                                </div>
                            @break

                            @case('facebook')
                                @php
                                    $fbVideo = $e['type'] === 'video';
                                    $fbHref = urlencode($e['href']);
                                @endphp

                                @if (!empty($e['unresolved']))
                                    <a href="{{ $e['href'] }}" target="_blank" rel="noopener noreferrer"
                                        class="feed-empty" style="display:block;text-decoration:none">
                                        Lihat postingan di Facebook ↗
                                    </a>
                                @else
                                    <div class="embed-shim" style="min-height:{{ $fbVideo ? 220 : 560 }}px"
                                        x-data="{ on: false, w: 320 }"
                                        x-intersect.margin.400px.once="w = Math.min(500, Math.max(180, Math.floor($el.clientWidth || 320))); on = true">
                                        <template x-if="on">
                                            <iframe title="Facebook" scrolling="no" allowfullscreen="true"
                                                style="border:0;overflow:hidden"
                                                :src="'https://www.facebook.com/plugins/{{ $fbVideo ? 'video' : 'post' }}.php?href={{ $fbHref }}&amp;show_text=true&amp;width=' +
                                                w"
                                                :height="{{ $fbVideo ? 'Math.round(w * 9 / 16)' : '560' }}"
                                                allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share; fullscreen"
                                                referrerpolicy="strict-origin-when-cross-origin"></iframe>
                                        </template>
                                    </div>
                                @endif
                            @break
                        @endswitch
                    </div>
                </article>
                @empty
                    <div class="feed-empty">
                        Belum ada postingan untuk filter ini.
                        @if ($opd !== '' || $platform !== '')
                            <div>
                                <button type="button" class="filter-reset" wire:click="resetFilters">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <polyline points="1 4 1 10 7 10" />
                                        <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10" />
                                    </svg>
                                    Reset filter
                                </button>
                            </div>
                        @endif
                    </div>
                @endforelse
            </section>

            {{-- skeleton: tampil selagi filter OPD / platform diproses --}}
            <section class="feed feed-skel" aria-hidden="true">
                @foreach (['', 'is-vertical', '', 'sk-tall', '', 'is-vertical'] as $variant)
                    <article class="post">
                        <div class="post-head">
                            <span class="sk" style="width:90px;height:14px"></span>
                            <span class="sk" style="width:120px;height:12px;margin-left:auto"></span>
                        </div>
                        <div class="post-body">
                            <div class="embed-box {{ $variant }}"></div>
                        </div>
                    </article>
                @endforeach
            </section>
        </div>

        {{-- ===== Load more ===== --}}
        @if ($hasMore)
            <div class="text-center my-4 pb-4">
                <button type="button" class="btn btn-outline-primary rounded-pill px-4" wire:click="loadMore"
                    wire:loading.attr="disabled" wire:target="loadMore">
                    <span wire:loading.remove wire:target="loadMore">Muat lebih banyak</span>
                    <span wire:loading wire:target="loadMore">Memuat...</span>
                </button>
            </div>
        @endif

    </div>
