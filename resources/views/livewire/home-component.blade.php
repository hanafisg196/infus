<div>
    <style>
        /* =====================================================
           FILTER: variabel ikut tema layout (--bg, --surface, --ink, --line, --muted)
           ===================================================== */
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

        [x-cloak] {
            display: none !important;
        }

        .btn-biru {
            background-color: #1e88e5;
            border-color: #1e88e5;
            color: #fff;
        }

        .btn-biru:hover,
        .btn-biru:focus {
            background-color: #1565c0;
            border-color: #1565c0;
            color: #fff;
        }

        .btn-biru:disabled {
            background-color: #1e88e5;
            border-color: #1e88e5;
            opacity: .65;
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
            box-shadow: 0 16px 40px -12px rgba(0, 0, 0, .45);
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
            color: var(--fd-muted, #5d6480);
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

        /* =====================================================
           FEED
           ===================================================== */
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

        .feed-empty .filter-reset {
            margin-top: 1rem;
            border-style: solid;
            color: var(--ink, #0e1330);
        }

        /* Performa: kartu di luar layar tidak dihitung layout & paint-nya.
           Kalau layout kolom terasa bergeser, hapus blok ini saja. */
        .feed .post {
            content-visibility: auto;
            contain-intrinsic-size: auto 640px;
        }

        /* Judul: TANPA padding-bawah (penyebab baris ke-3 bocor di bawah line-clamp),
           tinggi dikunci 2 baris, selalu di atas embed */
        .feed .post .post-title {
            position: relative;
            z-index: 2;
            margin: 0 !important;
            padding: .15rem 1rem 0 !important;
            font-size: .98rem;
            font-weight: 700;
            line-height: 1.35;
            letter-spacing: -.01em;
            color: var(--ink, #0e1330);
            overflow-wrap: anywhere;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            line-clamp: 2;
            overflow: hidden;
            max-height: calc(1.35em * 2 + .15rem);
        }

        /* Embed dikurung di dalam body, jarak ke judul lewat margin */
        .feed .post .post-body {
            position: relative;
            z-index: 1;
            isolation: isolate;
            overflow: hidden;
            margin-top: .75rem;
        }

        /* ---- embed ---- */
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

        .embed-box.sk-tall {
            aspect-ratio: 4 / 5;
        }

        .embed-shim {
            position: relative;
        }

        .embed-box iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
            border-radius: 0;
        }

        .embed-box iframe,
        .embed-shim iframe {
            position: relative;
            z-index: 1;
            background: transparent;
        }

        .embed-box iframe {
            position: absolute;
        }

        /* Placeholder: animasi opacity saja (jalan di GPU compositor, jauh lebih ringan
           daripada menggeser background-position), berhenti setelah embed termuat */
        .sk,
        .embed-box::before,
        .embed-shim::before {
            background: color-mix(in srgb, var(--ink, #0e1330) 9%, transparent);
            animation: sk-pulse 1.4s ease-in-out infinite;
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

        .embed-box.is-loaded::before,
        .embed-shim.is-loaded::before {
            display: none;
            animation: none;
        }

        @keyframes sk-pulse {
            50% {
                opacity: .45;
            }
        }

        /* holder saat postingan tidak bisa tampil */
        .embed-holder {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: .35rem;
            min-height: 220px;
            padding: 1.75rem 1.25rem;
            border: 1.5px dashed var(--line, #dadeea);
            border-radius: 12px;
            background: color-mix(in srgb, var(--ink, #0e1330) 4%, transparent);
            color: var(--muted, #5d6480);
            font-size: .88rem;
            text-align: center;
        }

        .embed-holder svg {
            width: 34px;
            height: 34px;
            margin-bottom: .25rem;
            opacity: .6;
        }

        .embed-holder strong {
            color: var(--ink, #0e1330);
            font-size: .95rem;
        }

        .embed-holder a {
            margin-top: .5rem;
            font-weight: 600;
            text-decoration: none;
        }

        .embed-holder__actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: .5rem 1rem;
            margin-top: .6rem;
        }

        .embed-holder__actions a {
            margin-top: 0;
        }

        .holder-btn {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .45rem 1rem;
            border: 0;
            border-radius: 999px;
            background: #1e88e5;
            color: #fff;
            font-size: .85rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color .15s, transform .15s;
        }

        .holder-btn svg {
            width: 15px;
            height: 15px;
        }

        .holder-btn:hover {
            background: #1565c0;
        }

        .holder-btn:active {
            transform: scale(.96);
        }

        .holder-btn:focus-visible {
            outline: 3px solid color-mix(in srgb, #1e88e5 45%, transparent);
            outline-offset: 2px;
        }

        /* skeleton saat filter berganti */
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
            .embed-shim::before,
            .opd-panel {
                animation: none !important;
            }
        }

        /* =====================================================
           MOBILE
           ===================================================== */
        @media (max-width: 767.98px) {

            /* satu kolom */
            .feed {
                column-count: 1 !important;
                columns: 1 !important;
                grid-template-columns: minmax(0, 1fr) !important;
            }

            .feed .post {
                contain-intrinsic-size: auto 560px;
            }

            .feed-wrap.is-loading>.feed-skel {
                display: grid;
            }

            /* kartu */
            .post {
                min-width: 0;
                width: 100%;
                margin: 0 0 .9rem;
                overflow: hidden;
                break-inside: avoid;
            }

            .post-head {
                flex-wrap: nowrap;
                align-items: center;
                gap: .5rem;
                padding: .7rem 1rem .1rem;
            }

            .post-head .name {
                flex: none;
            }

            .post-head .post-opd {
                flex: 1 1 0;
                min-width: 0;
                text-align: right;
                font-size: .78rem;
                overflow: hidden;
                white-space: nowrap;
                text-overflow: ellipsis;
            }

            .post>.d-flex {
                min-width: 0;
                padding: .25rem 1rem .4rem !important;
            }

            .post-date {
                flex: none;
                font-size: .78rem;
            }

            .post-open {
                flex: none;
                display: inline-flex;
                align-items: center;
                min-height: 40px;
                margin-left: auto;
                padding: 0 0 0 .75rem;
                font-size: .8rem !important;
            }

            .feed .post .post-title {
                font-size: .94rem;
            }

            .feed .post .post-body {
                margin-top: .6rem;
            }

            .post-body>div {
                max-width: 100%;
            }

            .embed-box.is-vertical {
                max-width: min(325px, 100%);
            }

            .embed-box iframe,
            .embed-shim iframe {
                max-width: 100%;
                touch-action: pan-y;
            }

            .embed-holder {
                min-height: 160px;
                padding: 1.25rem 1rem;
            }

            .post[data-platform="youtube"] .post-body {
                display: flex;
                flex-direction: column;
            }

            .post[data-platform="youtube"] .embed-box:not(.is-vertical) {
                flex: none;
            }

            /* filter */
            .feed-filters {
                display: grid;
                grid-template-columns: minmax(0, 1fr) auto;
                align-items: center;
                gap: .6rem;
                margin-bottom: 1rem;
            }

            .opd-dd {
                grid-column: 1 / -1;
                width: 100%;
            }

            .opd-dd summary {
                gap: .7rem;
                padding: .5rem .7rem .5rem .5rem;
                border-radius: 16px;
                min-height: 56px;
                -webkit-tap-highlight-color: transparent;
            }

            .opd-ico {
                width: 36px;
                height: 36px;
                border-radius: 10px;
            }

            .opd-ico svg {
                width: 18px;
                height: 18px;
            }

            .opd-text .val {
                font-size: .95rem;
            }

            /* chip: satu baris, geser horizontal */
            .plat-chips {
                grid-column: 1;
                flex-wrap: nowrap;
                gap: .4rem;
                padding: 2px 0;
                overflow-x: auto;
                overscroll-behavior-x: contain;
                scroll-snap-type: x proximity;
                scrollbar-width: none;
                -webkit-overflow-scrolling: touch;
            }

            .plat-chips::-webkit-scrollbar {
                display: none;
            }

            .plat-chips:last-child {
                grid-column: 1 / -1;
            }

            .plat-chip {
                min-height: 40px;
                padding: .4rem .85rem;
                border-radius: 12px;
                font-size: .86rem;
                scroll-snap-align: start;
                -webkit-tap-highlight-color: transparent;
            }

            /* reset: ikon bulat + badge */
            .filter-reset {
                grid-column: 2;
                position: relative;
                width: 40px;
                height: 40px;
                padding: 0;
                justify-content: center;
                border-radius: 12px;
                font-size: 0;
            }

            .filter-reset svg {
                width: 18px;
                height: 18px;
            }

            .filter-reset .cnt {
                position: absolute;
                top: -6px;
                right: -6px;
                min-width: 18px;
                font-size: .68rem;
                line-height: 18px;
            }

            .feed-empty .filter-reset {
                width: auto;
                height: auto;
                padding: .55rem 1rem;
                font-size: .88rem;
                gap: .45rem;
            }

            /* bottom sheet OPD */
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
                display: flex;
                flex-direction: column;
                max-height: 85vh;
                max-height: 85dvh;
                padding: .5rem .75rem calc(.75rem + env(safe-area-inset-bottom, 0px));
                border-bottom: 0;
                border-radius: 24px 24px 0 0;
                overscroll-behavior: contain;
                animation: fd-sheet .24s cubic-bezier(.2, .8, .2, 1);
            }

            .opd-dd .opd-panel::before {
                content: "";
                flex: none;
                display: block;
                width: 40px;
                height: 4px;
                margin: .3rem auto .6rem;
                border-radius: 99px;
                background: var(--fd-border);
            }

            .opd-sheet-head {
                flex: none;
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
                font-size: 1.2rem;
                line-height: 1;
            }

            .opd-dd .opd-search {
                flex: none;
                font-size: 16px;
                /* cegah auto-zoom iOS */
                padding: .7rem .9rem;
                margin-bottom: .6rem;
            }

            .opd-dd .opd-list {
                flex: 1 1 auto;
                min-height: 0;
                max-height: none;
                overflow-y: auto;
                padding-bottom: .25rem;
            }

            .opd-dd .opd-option {
                min-height: 48px;
                padding: .7rem .8rem;
                -webkit-tap-highlight-color: transparent;
            }

            body:has(.opd-dd[open]) {
                overflow: hidden;
            }

            /* load more */
            .load-more-wrap .btn {
                width: 100%;
                min-height: 48px;
            }
        }
    </style>

    {{-- ===== Filter ===== --}}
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
                @include('livewire.post-card', ['post' => $post, 'e' => $embeds[$post->id]])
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
        <div class="load-more-wrap text-center my-4 pb-4">
            <button type="button" class="btn rounded-pill px-4 text-white"
                style="background-color: #1e88e5; border-color: #1e88e5;" wire:click="loadMore"
                wire:loading.attr="disabled" wire:target="loadMore">
                <span wire:loading.remove wire:target="loadMore">Muat lebih banyak</span>
                <span wire:loading wire:target="loadMore">Memuat...</span>
            </button>
        </div>
    @endif
</div>
