<div>
    <style>
        .btn-danger {
            background: #b42318;
        }

        .btn-danger:hover {
            background: #912018;
        }

        .item-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 4px;
            flex: none;
            margin-left: auto;
            justify-self: end;
            margin-right: 12px;
            /* jarak dari tepi kanan panel */
        }

        .item {
            grid-template-columns: auto 1fr auto auto;
            padding-right: 12px;
        }

        .combo {
            position: relative;
            --c-accent: #2563eb;
            --c-line: #e5e7eb;
            --c-bg: #fff;
            --c-soft: #f3f4f6;
            --c-text: #111827;
            --c-mute: #6b7280;
        }

        @media (prefers-color-scheme: dark) {
            .combo {
                --c-line: #2f3542;
                --c-bg: #1b1f27;
                --c-soft: #262b36;
                --c-text: #f3f4f6;
                --c-mute: #9ca3af;
            }
        }

        .combo-box {
            position: relative;
        }

        .combo-input {
            width: 100%;
            padding-inline: 40px 38px;
            transition: box-shadow .15s, border-color .15s;
        }

        .combo-box.is-open .combo-input {
            border-color: var(--c-accent);
            box-shadow: 0 0 0 4px color-mix(in srgb, var(--c-accent) 18%, transparent);
        }

        .combo-ico {
            position: absolute;
            left: 13px;
            top: 50%;
            translate: 0 -50%;
            width: 18px;
            height: 18px;
            color: var(--c-mute);
            pointer-events: none;
            transition: color .15s;
        }

        .combo-box.is-open .combo-ico,
        .combo-box.is-set .combo-ico {
            color: var(--c-accent);
        }

        .combo-btn {
            position: absolute;
            right: 8px;
            top: 50%;
            translate: 0 -50%;
            display: grid;
            place-items: center;
            width: 24px;
            height: 24px;
            border: 0;
            border-radius: 50%;
            background: var(--c-soft);
            color: var(--c-mute);
            cursor: pointer;
        }

        .combo-btn:hover {
            color: var(--c-text);
        }

        .combo-btn .i {
            width: 14px;
            height: 14px;
        }

        .combo-panel {
            position: absolute;
            inset-inline: 0;
            top: calc(100% + 6px);
            z-index: 30;
            background: var(--c-bg);
            border: 1px solid var(--c-line);
            border-radius: 14px;
            box-shadow: 0 16px 40px rgb(0 0 0 / .16);
            overflow: hidden;
            transform-origin: top;
        }

        .t-enter,
        .t-leave {
            transition: opacity .14s ease, transform .14s ease;
        }

        .t-from {
            opacity: 0;
            transform: translateY(-6px) scale(.98);
        }

        .t-to {
            opacity: 1;
            transform: none;
        }

        .combo-list {
            list-style: none;
            margin: 0;
            padding: 6px;
            max-height: 240px;
            overflow-y: auto;
            overscroll-behavior: contain;
        }

        .combo-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            border-radius: 9px;
            cursor: pointer;
            color: var(--c-text);
            font-size: 14px;
        }

        .combo-item.is-active {
            background: var(--c-soft);
        }

        .combo-item.is-selected {
            color: var(--c-accent);
            font-weight: 600;
        }

        .combo-avatar {
            flex: none;
            display: grid;
            place-items: center;
            width: 28px;
            height: 28px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            color: var(--c-accent);
            background: color-mix(in srgb, var(--c-accent) 12%, transparent);
        }

        .combo-name {
            flex: 1;
            min-width: 0;
            line-height: 1.3;
        }

        .hl {
            background: color-mix(in srgb, #facc15 45%, transparent);
            border-radius: 3px;
            padding-inline: 1px;
        }

        .combo-check {
            flex: none;
            width: 18px;
            height: 18px;
            color: var(--c-accent);
        }

        .combo-empty {
            display: grid;
            justify-items: center;
            gap: 2px;
            padding: 22px 12px;
            text-align: center;
            color: var(--c-mute);
            font-size: 13px;
        }

        .combo-empty .i {
            width: 28px;
            height: 28px;
            margin-bottom: 6px;
            opacity: .7;
        }

        .combo-empty strong {
            color: var(--c-text);
            font-size: 14px;
        }

        .combo-foot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 12px;
            border-top: 1px solid var(--c-line);
            background: var(--c-soft);
            color: var(--c-mute);
            font-size: 12px;
        }

        .combo-foot .keys {
            display: none;
            gap:
        }

        .pw-box {
            position: relative;
        }

        .pw-box .input {
            width: 100%;
            padding-right: 44px;
        }

        .pw-btn {
            position: absolute;
            right: 8px;
            top: 50%;
            translate: 0 -50%;
            display: grid;
            place-items: center;
            width: 30px;
            height: 30px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: #6b7280;
            cursor: pointer;
        }

        .pw-btn:hover {
            background: #f3f4f6;
            color: #111827;
        }

        .pw-btn .i {
            width: 18px;
            height: 18px;
        }

        .pw-gen {
            margin-top: 6px;
            padding: 0;
            border: 0;
            background: none;
            color: #2563eb;
            font-size: 13px;
            cursor: pointer;
        }

        .pw-gen:hover {
            text-decoration: underline;
        }

        .flash {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 14px;
            margin-bottom: 14px;
            border-radius: 12px;
            font-size: 14px;
            border: 1px solid;
        }

        .flash span {
            flex: 1;
        }

        .flash .x {
            background: none;
            border: 0;
            cursor: pointer;
            color: inherit;
            opacity: .6;
        }

        .flash .x:hover {
            opacity: 1;
        }

        .flash-ok {
            background: #ecfdf3;
            border-color: #a6f4c5;
            color: #067647;
        }

        .flash-err {
            background: #fef3f2;
            border-color: #fecdca;
            color: #b42318;
        }

        /* ---- label + tombol tempel ---- */
        .url-label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .5rem;
        }

        .url-paste {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .3rem .7rem;
            border: 1px solid var(--line, #dadeea);
            border-radius: 999px;
            background: transparent;
            color: var(--muted, #5d6480);
            font-size: .8rem;
            font-weight: 600;
            cursor: pointer;
            transition: color .15s, border-color .15s, transform .15s;
        }

        .url-paste .i {
            width: 14px;
            height: 14px;
        }

        .url-paste:hover {
            color: var(--ink, #0e1330);
            border-color: var(--ink, #0e1330);
        }

        .url-paste:active {
            transform: scale(.95);
        }

        /* ---- tutorial ---- */
        .tut {
            margin-top: .75rem;
            border: 1px dashed var(--line, #dadeea);
            border-radius: 14px;
            overflow: hidden;
        }

        .tut-toggle {
            display: flex;
            align-items: center;
            gap: .55rem;
            width: 100%;
            padding: .7rem .85rem;
            border: 0;
            background: transparent;
            color: var(--ink, #0e1330);
            font-size: .88rem;
            font-weight: 600;
            text-align: left;
            cursor: pointer;
        }

        .tut-toggle .i {
            width: 18px;
            height: 18px;
            flex: none;
        }

        .tut-toggle span {
            flex: 1;
        }

        .tut-toggle .chev {
            transition: transform .2s;
        }

        .tut-toggle .chev.up {
            transform: rotate(180deg);
        }

        .tut-body {
            padding: 0 .85rem .85rem;
        }

        .tut-tabs {
            display: flex;
            gap: .4rem;
            margin-bottom: .75rem;
            overflow-x: auto;
            scrollbar-width: none;
        }

        .tut-tabs::-webkit-scrollbar {
            display: none;
        }

        .tut-tab {
            --c: var(--ink, #0e1330);
            flex: none;
            padding: .4rem .8rem;
            border: 1px solid var(--line, #dadeea);
            border-radius: 10px;
            background: transparent;
            color: var(--ink, #0e1330);
            font-size: .82rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color .15s, color .15s, border-color .15s;
        }

        .tut-tab[data-p="youtube"] {
            --c: var(--yt, #ff2d3f);
        }

        .tut-tab[data-p="instagram"] {
            --c: var(--ig, #d6249f);
        }

        .tut-tab[data-p="tiktok"] {
            --c: var(--tt, #00bfb3);
        }

        .tut-tab[data-p="facebook"] {
            --c: var(--fb, #1877f2);
        }

        .tut-tab.on {
            background: var(--c);
            border-color: var(--c);
            color: #fff;
        }

        .tut-steps {
            --c: var(--ink, #0e1330);
            display: grid;
            gap: .6rem;
            margin: 0 0 .75rem;
            padding: 0;
            list-style: none;
        }

        .tut-steps[data-p="youtube"] {
            --c: var(--yt, #ff2d3f);
        }

        .tut-steps[data-p="instagram"] {
            --c: var(--ig, #d6249f);
        }

        .tut-steps[data-p="tiktok"] {
            --c: var(--tt, #00bfb3);
        }

        .tut-steps[data-p="facebook"] {
            --c: var(--fb, #1877f2);
        }

        .tut-step {
            display: flex;
            align-items: flex-start;
            gap: .7rem;
            padding: .6rem .7rem;
            border-radius: 12px;
            background: color-mix(in srgb, var(--c) 9%, transparent);
            opacity: 0;
            animation: tut-in .3s ease-out forwards;
        }

        .tut-num {
            flex: none;
            width: 26px;
            height: 26px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: var(--c);
            color: #fff;
            font-size: .8rem;
            font-weight: 700;
        }

        .tut-step strong {
            display: block;
            font-size: .88rem;
            line-height: 1.3;
        }

        .tut-step small {
            display: block;
            color: var(--muted, #5d6480);
            font-size: .78rem;
        }

        .tut-note {
            margin: 0 0 .7rem;
            color: var(--muted, #5d6480);
            font-size: .78rem;
        }

        .tut-note b {
            color: var(--ink, #0e1330);
        }

        .tut-go {
            width: 100%;
            padding: .6rem 1rem;
            border: 0;
            border-radius: 12px;
            background: #1e88e5;
            color: #fff;
            font-size: .86rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color .15s, transform .15s;
        }

        .tut-go:hover {
            background: #1565c0;
        }

        .tut-go:active {
            transform: scale(.97);
        }

        @keyframes tut-in {
            from {
                opacity: 0;
                transform: translateY(6px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .tut-step {
                animation: none;
                opacity: 1;
            }
        }

        /* ---- tutorial: ramah mobile ---- */
        .tut-tabs {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: .35rem;
            overflow: visible;
        }

        .tut-tab {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .3rem;
            min-height: 44px;
            padding: 0 .25rem;
            border-radius: 12px;
            font-size: .78rem;
            -webkit-tap-highlight-color: transparent;
        }

        .tut-tab::before {
            content: "";
            flex: none;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--c);
        }

        .tut-tab.on::before {
            background: #fff;
        }

        .tut-note {
            padding: .7rem .85rem;
            border-radius: 12px;
            background: color-mix(in srgb, #1e88e5 10%, transparent);
            color: var(--ink, #0e1330);
            font-size: .85rem;
            line-height: 1.45;
        }

        #in-url,
        #ed-url {
            font-size: 16px;
            /* cegah auto-zoom iOS */
        }

        @media (max-width: 767.98px) {
            .url-paste {
                min-height: 36px;
                padding: 0 .9rem;
                font-size: .85rem;
            }

            .tut {
                border-radius: 16px;
            }

            .tut-toggle {
                min-height: 52px;
                padding: .8rem 1rem;
                font-size: .95rem;
            }

            .tut-body {
                padding: 0 1rem 1rem;
            }

            .tut-step {
                align-items: center;
                gap: .8rem;
                padding: .8rem .85rem;
                border-radius: 14px;
            }

            .tut-num {
                width: 32px;
                height: 32px;
                font-size: .95rem;
            }

            .tut-step strong {
                font-size: .95rem;
            }

            .tut-step small {
                font-size: .82rem;
                line-height: 1.35;
            }

            .tut-go {
                min-height: 48px;
                border-radius: 14px;
                font-size: .95rem;
            }
        }

        /* layar sempit: tab jadi 2 kolom */
        @media (max-width: 359.98px) {
            .tut-tabs {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
    </style>
    @if (auth()->user()?->hasRole('admin'))
        <div x-data="{
            open: false,
            editOpen: false,
            deleteOpen: false,
            form: { name: '', email: '', role: 'user' },
            closeAll() {
                this.open = false;
                this.editOpen = false;
                this.deleteOpen = false;
                $wire.resetForm();
            },
        }"
            x-effect="document.body.style.overflow = (open || editOpen || deleteOpen) ? 'hidden' : ''"
            x-on:buka-form.window="open = true" x-on:user-saved.window="open = false"
            x-on:user-updated.window="editOpen = false" x-on:user-deleted.window="deleteOpen = false"
            x-on:keydown.escape.window="if (open || editOpen || deleteOpen) closeAll()">
            <header class="page-head mb-3">
                <div>
                    <h1>Pengguna</h1>
                    <p>Kelola akun yang bisa masuk ke dashboard.</p>
                </div>
                <button type="button" class="btn-main btn-add" x-on:click="open = true">
                    <svg class="i" viewBox="0 0 24 24">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    Tambah pengguna
                </button>
            </header>
            @if (session()->has('success'))
                <div wire:key="flash-success-{{ uniqid() }}" x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)"
                    x-show="show" x-transition.opacity.duration.300ms class="flash flash-ok" role="status">
                    <svg class="i" viewBox="0 0 24 24">
                        <path d="M5 12l5 5 9-10" />
                    </svg>
                    <span>{{ session('success') }}</span>
                    <button type="button" class="x" x-on:click="show = false" aria-label="Tutup">
                        <svg class="i" viewBox="0 0 24 24">
                            <path d="M6 6l12 12M18 6L6 18" />
                        </svg>
                    </button>
                </div>
            @endif

            @if (session()->has('error'))
                <div wire:key="flash-error-{{ uniqid() }}" x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)"
                    x-show="show" x-transition.opacity.duration.300ms class="flash flash-err" role="alert">
                    <svg class="i" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 8v5M12 16h.01" />
                    </svg>
                    <span>{{ session('error') }}</span>
                    <button type="button" class="x" x-on:click="show = false" aria-label="Tutup">
                        <svg class="i" viewBox="0 0 24 24">
                            <path d="M6 6l12 12M18 6L6 18" />
                        </svg>
                    </button>
                </div>
            @endif
            <section class="panel">
                <div class="toolbar">
                    <div class="search">
                        <svg class="i" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7" />
                            <path d="M21 21l-4.3-4.3" />
                        </svg>
                        <input type="search" class="input" placeholder="Cari nama atau email"
                            aria-label="Cari pengguna" wire:model.live.debounce.300ms="searchUser">
                    </div>
                </div>
                <ul class="items">
                    @forelse ($users as $user)
                        <li class="item {{ $user->role === 'admin' ? 'p-facebook' : 'p-tiktok' }}"
                            wire:key="user-{{ $user->id }}">
                            <span class="pill"><i class="dot"></i><span>{{ ucfirst($user->role) }}</span></span>
                            <div class="item-main">
                                <strong>{{ $user->name }}</strong>
                                <a href="mailto:{{ $user->email }}">{{ $user->email }}</a>
                            </div>
                            <time class="item-date">{{ $user->created_at->format('d M Y') }}</time>
                            <div class="item-actions">
                                <button wire:click="detailUser('{{ encrypt($user->id) }}')" type="button"
                                    class="btn-del" aria-label="Edit {{ $user->name }}" x-on:click="editOpen = true">
                                    <svg class="i" viewBox="0 0 24 24">
                                        <path d="M12 20h9M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4 12.5-12.5z" />
                                    </svg>
                                </button>

                                <button type="button" class="btn-del" aria-label="Hapus {{ $user->name }}"
                                    wire:click="confirmDelete('{{ encrypt($user->id) }}')"
                                    x-on:click="deleteOpen = true">
                                    <svg class="i" viewBox="0 0 24 24">
                                        <path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14M10 11v5M14 11v5" />
                                    </svg>
                                </button>
                            </div>
                        </li>
                    @empty
                        <li class="empty">
                            <strong>Pengguna tidak ditemukan</strong>
                            Coba kata kunci atau filter lain.
                        </li>
                    @endforelse
                </ul>
                <div class="pager">
                    {{ $users->links() }}
                </div>
            </section>

            <div class="sheet-wrap" x-show="open" x-cloak>
                <div class="sheet-back" x-on:click="open = false"></div>
                <section class="sheet" role="dialog" aria-modal="true" aria-labelledby="sheet-title">
                    <div class="sheet-grab" aria-hidden="true"></div>

                    <header class="sheet-head">
                        <h2 id="sheet-title">Tambah pengguna</h2>
                        <button type="button" class="x" x-on:click="open = false" aria-label="Tutup">
                            <svg class="i" viewBox="0 0 24 24">
                                <path d="M6 6l12 12M18 6L6 18" />
                            </svg>
                        </button>
                    </header>

                    <form class="sheet-form" wire:submit.prevent="addUser">
                        <div class="sheet-body">
                            <div class="field">
                                <label for="in-name">Nama lengkap</label>
                                <input id="in-name" class="input" autocomplete="off" placeholder="Dinas Contoh"
                                    x-model="form.name" wire:model="nama">
                                @error('nama')
                                    <p id="err-nama" class="hint err">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="in-email">Email</label>
                                <input id="in-email" type="email" inputmode="email" class="input"
                                    autocomplete="off" placeholder="dinascontoh@gmail.com" x-model="form.email"
                                    wire:model="email">
                                @error('email')
                                    <p id="err-email" class="hint err">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="field combo" x-data="{
                                opds: @js($opds->map(fn($o) => ['id' => $o->id, 'name' => $o->name])->values()),
                                q: '',
                                show: false,
                                active: 0,
                                selected: null,
                                get filtered() {
                                    const q = this.q.toLowerCase().trim();
                                    if (this.selected || !q) return this.opds;
                                    return this.opds.filter(o => o.name.toLowerCase().includes(q));
                                },
                                parts(name) {
                                    const q = this.q.trim();
                                    const i = (this.selected || !q) ? -1 : name.toLowerCase().indexOf(q.toLowerCase());
                                    if (i < 0) return [{ t: name, m: false }];
                                    return [
                                        { t: name.slice(0, i), m: false },
                                        { t: name.slice(i, i + q.length), m: true },
                                        { t: name.slice(i + q.length), m: false },
                                    ].filter(p => p.t);
                                },
                                pick(o) {
                                    this.selected = o.id;
                                    this.q = o.name;
                                    this.$wire.opd = o.id;
                                    this.show = false;
                                },
                                typing() {
                                    this.selected = null;
                                    this.$wire.opd = null;
                                    this.active = 0;
                                    this.show = true;
                                },
                                clear() {
                                    this.selected = null;
                                    this.q = '';
                                    this.$wire.opd = null;
                                    this.active = 0;
                                    this.show = true;
                                    this.$refs.input.focus();
                                },
                                move(d) {
                                    if (!this.show) { this.show = true; return; }
                                    const n = this.filtered.length;
                                    if (!n) return;
                                    this.active = (this.active + d + n) % n;
                                    this.$nextTick(() => this.$refs.list.querySelector('[data-active=true]')?.scrollIntoView({ block: 'nearest' }));
                                },
                                choose() {
                                    const o = this.filtered[this.active];
                                    if (o) this.pick(o);
                                },
                            }" x-on:click.outside="show = false"
                                x-on:user-saved.window="selected = null; q = ''">

                                <label for="in-opd">OPD</label>

                                <div class="combo-box" :class="{ 'is-open': show, 'is-set': selected }">
                                    <svg class="i combo-ico" viewBox="0 0 24 24">
                                        <circle cx="11" cy="11" r="7" />
                                        <path d="M21 21l-4.3-4.3" />
                                    </svg>

                                    <input id="in-opd" x-ref="input" type="text" class="input combo-input"
                                        autocomplete="off" placeholder="Cari nama OPD…" role="combobox"
                                        aria-controls="opd-list" aria-expanded="false" x-bind:aria-expanded="show"
                                        x-model="q" x-on:input="typing()" x-on:focus="show = true"
                                        x-on:keydown.arrow-down.prevent="move(1)"
                                        x-on:keydown.arrow-up.prevent="move(-1)" x-on:keydown.enter.prevent="choose()"
                                        x-on:keydown.escape.stop="show = false">

                                    <button type="button" class="combo-btn" tabindex="-1" x-show="q" x-cloak
                                        x-on:click="clear()" aria-label="Hapus pilihan">
                                        <svg class="i" viewBox="0 0 24 24">
                                            <path d="M6 6l12 12M18 6L6 18" />
                                        </svg>
                                    </button>
                                </div>

                                <div class="combo-panel" x-show="show" x-cloak x-transition:enter="t-enter"
                                    x-transition:enter-start="t-from" x-transition:enter-end="t-to"
                                    x-transition:leave="t-leave" x-transition:leave-start="t-to"
                                    x-transition:leave-end="t-from">

                                    <ul id="opd-list" class="combo-list" role="listbox" x-ref="list">
                                        <template x-for="(o, i) in filtered" :key="o.id">
                                            <li role="option" class="combo-item"
                                                :class="{ 'is-active': i === active, 'is-selected': o.id === selected }"
                                                :data-active="i === active" :aria-selected="o.id === selected"
                                                x-on:mouseenter="active = i" x-on:click="pick(o)">
                                                <span class="combo-avatar"
                                                    x-text="o.name.replace(/^Dinas\s+/i, '').charAt(0).toUpperCase()"></span>
                                                <span class="combo-name">
                                                    <template x-for="p in parts(o.name)">
                                                        <span :class="{ 'hl': p.m }" x-text="p.t"></span>
                                                    </template>
                                                </span>
                                                <svg class="i combo-check" viewBox="0 0 24 24"
                                                    x-show="o.id === selected">
                                                    <path d="M5 12l5 5 9-10" />
                                                </svg>
                                            </li>
                                        </template>

                                        <li class="combo-empty" x-show="filtered.length === 0">
                                            <svg class="i" viewBox="0 0 24 24">
                                                <circle cx="11" cy="11" r="7" />
                                                <path d="M21 21l-4.3-4.3M8 11h6" />
                                            </svg>
                                            <strong>OPD tidak ditemukan</strong>
                                            <span>Coba kata kunci lain.</span>
                                        </li>
                                    </ul>

                                    <div class="combo-foot" x-show="filtered.length">
                                        <span><b x-text="filtered.length"></b> dari <span x-text="opds.length"></span>
                                            OPD</span>
                                        <span class="keys"><kbd>↑</kbd><kbd>↓</kbd> pilih <kbd>Enter</kbd> OK</span>
                                    </div>
                                </div>
                            </div>
                            @error('opd')
                                <p class="hint err">{{ $message }}</p>
                            @enderror
                            <fieldset class="field">
                                <legend>Peran</legend>
                                <div class="seg">
                                    <label>
                                        <input type="radio" value="2" wire:model="role">
                                        Poster
                                    </label>
                                    <label>
                                        <input type="radio" value="1" wire:model="role">
                                        Admin
                                    </label>
                                </div>
                                <p class="hint">Admin bisa mengelola pengguna lain.</p>
                                @error('role')
                                    <p class="hint err">{{ $message }}</p>
                                @enderror
                            </fieldset>
                            <div class="field" x-data="{
                                show: false,
                                generate() {
                                    const c = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';
                                    const r = crypto.getRandomValues(new Uint32Array(12));
                                    $wire.password = Array.from(r, n => c[n % c.length]).join('');
                                    this.show = true;
                                },
                            }" x-on:user-saved.window="show = false">
                                <label for="in-password">Password</label>

                                <div class="pw-box">
                                    <input id="in-password" class="input @error('password') is-invalid @enderror"
                                        x-bind:type="show ? 'text' : 'password'" autocomplete="new-password"
                                        placeholder="Minimal 8 karakter" wire:model="password">

                                    <button type="button" class="pw-btn" x-on:click="show = !show"
                                        x-bind:aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'">
                                        <svg class="i" viewBox="0 0 24 24" x-show="!show">
                                            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                        <svg class="i" viewBox="0 0 24 24" x-show="show" x-cloak>
                                            <path
                                                d="M3 3l18 18M10.6 6.1A9.6 9.6 0 0112 5c6 0 10 7 10 7a17 17 0 01-3.2 3.9M6.6 6.6A17 17 0 002 12s4 7 10 7a9.7 9.7 0 004.4-1M9.9 9.9a3 3 0 004.2 4.2" />
                                        </svg>
                                    </button>
                                </div>

                                <button type="button" class="pw-gen" x-on:click="generate()">Buat password
                                    acak</button>

                                @error('password')
                                    <p class="hint err">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>


                        <footer class="sheet-foot">
                            <button type="button" class="btn-ghost" x-on:click="open = false">Batal</button>
                            <button type="submit" class="btn-main" wire:loading.attr="disabled"
                                wire:target="addUser">
                                <span wire:loading.remove wire:target="addUser">Simpan pengguna</span>
                                <span wire:loading wire:target="addUser">Menyimpan…</span>
                            </button>
                        </footer>
                    </form>
                </section>
            </div>
            <div class="sheet-wrap" x-show="editOpen" x-cloak>
                <div class="sheet-back" x-on:click="editOpen = false"></div>
                <section class="sheet" role="dialog" aria-modal="true" aria-labelledby="sheet-edit-title">
                    <div class="sheet-grab" aria-hidden="true"></div>

                    <header class="sheet-head">
                        <h2 id="sheet-edit-title">Edit pengguna</h2>
                        <button type="button" class="x" x-on:click="editOpen = false" aria-label="Tutup">
                            <svg class="i" viewBox="0 0 24 24">
                                <path d="M6 6l12 12M18 6L6 18" />
                            </svg>
                        </button>
                    </header>

                    <form class="sheet-form" wire:submit.prevent="updateUser">
                        <div class="sheet-body">
                            <div class="field">
                                <label for="ed-name">Nama lengkap</label>
                                <input id="ed-name" class="input" autocomplete="off" placeholder="Dinas Contoh"
                                    wire:model="nama">
                                @error('nama')
                                    <p class="hint err">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="ed-email">Email</label>
                                <input id="ed-email" type="email" inputmode="email" class="input"
                                    autocomplete="off" placeholder="dinascontoh@gmail.com" wire:model="email">
                                @error('email')
                                    <p class="hint err">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="field combo" x-data="{
                                opds: @js($opds->map(fn($o) => ['id' => $o->id, 'name' => $o->name])->values()),
                                q: '',
                                show: false,
                                active: 0,
                                selected: null,
                                init() {
                                    this.sync(this.$wire.opd);
                                    this.$watch('$wire.opd', v => this.sync(v));
                                },
                                sync(v) {
                                    if (v === this.selected) return;
                                    const o = this.opds.find(x => x.id == v);
                                    this.selected = o ? o.id : null;
                                    this.q = o ? o.name : '';
                                },
                                get filtered() {
                                    const q = this.q.toLowerCase().trim();
                                    if (this.selected || !q) return this.opds;
                                    return this.opds.filter(o => o.name.toLowerCase().includes(q));
                                },
                                parts(name) {
                                    const q = this.q.trim();
                                    const i = (this.selected || !q) ? -1 : name.toLowerCase().indexOf(q.toLowerCase());
                                    if (i < 0) return [{ t: name, m: false }];
                                    return [
                                        { t: name.slice(0, i), m: false },
                                        { t: name.slice(i, i + q.length), m: true },
                                        { t: name.slice(i + q.length), m: false },
                                    ].filter(p => p.t);
                                },
                                pick(o) {
                                    this.selected = o.id;
                                    this.q = o.name;
                                    this.$wire.opd = o.id;
                                    this.show = false;
                                },
                                typing() {
                                    this.selected = null;
                                    this.$wire.opd = null;
                                    this.active = 0;
                                    this.show = true;
                                },
                                clear() {
                                    this.selected = null;
                                    this.q = '';
                                    this.$wire.opd = null;
                                    this.active = 0;
                                    this.show = true;
                                    this.$refs.input.focus();
                                },
                                move(d) {
                                    if (!this.show) { this.show = true; return; }
                                    const n = this.filtered.length;
                                    if (!n) return;
                                    this.active = (this.active + d + n) % n;
                                    this.$nextTick(() => this.$refs.list.querySelector('[data-active=true]')?.scrollIntoView({ block: 'nearest' }));
                                },
                                choose() {
                                    const o = this.filtered[this.active];
                                    if (o) this.pick(o);
                                },
                            }" x-on:click.outside="show = false">

                                <label for="ed-opd">OPD</label>

                                <div class="combo-box" :class="{ 'is-open': show, 'is-set': selected }">
                                    <svg class="i combo-ico" viewBox="0 0 24 24">
                                        <circle cx="11" cy="11" r="7" />
                                        <path d="M21 21l-4.3-4.3" />
                                    </svg>

                                    <input id="ed-opd" x-ref="input" type="text" class="input combo-input"
                                        autocomplete="off" placeholder="Cari nama OPD…" role="combobox"
                                        aria-controls="ed-opd-list" aria-expanded="false"
                                        x-bind:aria-expanded="show" x-model="q" x-on:input="typing()"
                                        x-on:focus="show = true" x-on:keydown.arrow-down.prevent="move(1)"
                                        x-on:keydown.arrow-up.prevent="move(-1)" x-on:keydown.enter.prevent="choose()"
                                        x-on:keydown.escape.stop="show = false">

                                    <button type="button" class="combo-btn" tabindex="-1" x-show="q" x-cloak
                                        x-on:click="clear()" aria-label="Hapus pilihan">
                                        <svg class="i" viewBox="0 0 24 24">
                                            <path d="M6 6l12 12M18 6L6 18" />
                                        </svg>
                                    </button>
                                </div>

                                <div class="combo-panel" x-show="show" x-cloak x-transition:enter="t-enter"
                                    x-transition:enter-start="t-from" x-transition:enter-end="t-to"
                                    x-transition:leave="t-leave" x-transition:leave-start="t-to"
                                    x-transition:leave-end="t-from">

                                    <ul id="ed-opd-list" class="combo-list" role="listbox" x-ref="list">
                                        <template x-for="(o, i) in filtered" :key="o.id">
                                            <li role="option" class="combo-item"
                                                :class="{ 'is-active': i === active, 'is-selected': o.id === selected }"
                                                :data-active="i === active" :aria-selected="o.id === selected"
                                                x-on:mouseenter="active = i" x-on:click="pick(o)">
                                                <span class="combo-avatar"
                                                    x-text="o.name.replace(/^Dinas\s+/i, '').charAt(0).toUpperCase()"></span>
                                                <span class="combo-name">
                                                    <template x-for="p in parts(o.name)">
                                                        <span :class="{ 'hl': p.m }" x-text="p.t"></span>
                                                    </template>
                                                </span>
                                                <svg class="i combo-check" viewBox="0 0 24 24"
                                                    x-show="o.id === selected">
                                                    <path d="M5 12l5 5 9-10" />
                                                </svg>
                                            </li>
                                        </template>

                                        <li class="combo-empty" x-show="filtered.length === 0">
                                            <svg class="i" viewBox="0 0 24 24">
                                                <circle cx="11" cy="11" r="7" />
                                                <path d="M21 21l-4.3-4.3M8 11h6" />
                                            </svg>
                                            <strong>OPD tidak ditemukan</strong>
                                            <span>Coba kata kunci lain.</span>
                                        </li>
                                    </ul>

                                    <div class="combo-foot" x-show="filtered.length">
                                        <span><b x-text="filtered.length"></b> dari <span x-text="opds.length"></span>
                                            OPD</span>
                                        <span class="keys"><kbd>↑</kbd><kbd>↓</kbd> pilih <kbd>Enter</kbd> OK</span>
                                    </div>
                                </div>
                            </div>
                            @error('opd')
                                <p class="hint err">{{ $message }}</p>
                            @enderror

                            <fieldset class="field">
                                <legend>Peran</legend>
                                <div class="seg">
                                    <label>
                                        <input type="radio" value="2" wire:model="role">
                                        Poster
                                    </label>
                                    <label>
                                        <input type="radio" value="1" wire:model="role">
                                        Admin
                                    </label>
                                </div>
                                <p class="hint">Admin bisa mengelola pengguna lain.</p>
                                @error('role')
                                    <p class="hint err">{{ $message }}</p>
                                @enderror
                            </fieldset>

                            <div class="field" x-data="{
                                show: false,
                                generate() {
                                    const c = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';
                                    const r = crypto.getRandomValues(new Uint32Array(12));
                                    $wire.password = Array.from(r, n => c[n % c.length]).join('');
                                    this.show = true;
                                },
                            }" x-on:user-updated.window="show = false">
                                <label for="ed-password">Password baru</label>

                                <div class="pw-box">
                                    <input id="ed-password" class="input @error('password') is-invalid @enderror"
                                        x-bind:type="show ? 'text' : 'password'" autocomplete="new-password"
                                        placeholder="Kosongkan jika tidak diganti" wire:model="password">

                                    <button type="button" class="pw-btn" x-on:click="show = !show"
                                        x-bind:aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'">
                                        <svg class="i" viewBox="0 0 24 24" x-show="!show">
                                            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                        <svg class="i" viewBox="0 0 24 24" x-show="show" x-cloak>
                                            <path
                                                d="M3 3l18 18M10.6 6.1A9.6 9.6 0 0112 5c6 0 10 7 10 7a17 17 0 01-3.2 3.9M6.6 6.6A17 17 0 002 12s4 7 10 7a9.7 9.7 0 004.4-1M9.9 9.9a3 3 0 004.2 4.2" />
                                        </svg>
                                    </button>
                                </div>

                                <button type="button" class="pw-gen" x-on:click="generate()">Buat password
                                    acak</button>

                                @error('password')
                                    <p class="hint err">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <footer class="sheet-foot">
                            <button type="button" class="btn-ghost" x-on:click="editOpen = false">Batal</button>
                            <button type="submit" class="btn-main" wire:loading.attr="disabled"
                                wire:target="updateUser">
                                <span wire:loading.remove wire:target="updateUser">Simpan perubahan</span>
                                <span wire:loading wire:target="updateUser">Menyimpan…</span>
                            </button>
                        </footer>
                    </form>
                </section>
            </div>
            <div class="sheet-wrap" x-show="deleteOpen" x-cloak>
                <div class="sheet-back" x-on:click="deleteOpen = false"></div>
                <section class="sheet" role="alertdialog" aria-modal="true" aria-labelledby="sheet-delete-title">
                    <div class="sheet-grab" aria-hidden="true"></div>

                    <header class="sheet-head">
                        <h2 id="sheet-delete-title">Hapus pengguna</h2>
                        <button type="button" class="x" x-on:click="deleteOpen = false" aria-label="Tutup">
                            <svg class="i" viewBox="0 0 24 24">
                                <path d="M6 6l12 12M18 6L6 18" />
                            </svg>
                        </button>
                    </header>

                    <div class="sheet-form">
                        <div class="sheet-body">
                            <p>Yakin ingin menghapus <strong>{{ $deleteName }}</strong>? Tindakan ini tidak bisa
                                dibatalkan.</p>
                        </div>

                        <footer class="sheet-foot">
                            <button type="button" class="btn-ghost" x-on:click="deleteOpen = false">Batal</button>
                            <button type="button" class="btn-main btn-danger" wire:click="deleteUser"
                                wire:loading.attr="disabled" wire:target="deleteUser">
                                <span wire:loading.remove wire:target="deleteUser">Hapus</span>
                                <span wire:loading wire:target="deleteUser">Menghapus…</span>
                            </button>
                        </footer>
                    </div>
                </section>
            </div>
        </div>
    @else
        {{-- ===================== HALAMAN POSTINGAN (NON-ADMIN) ===================== --}}
        <div x-data="{
            open: false,
            editOpen: false,
            deleteOpen: false,
            tab: 'single',
            closeAll() {
                this.open = false;
                this.editOpen = false;
                this.deleteOpen = false;
                $wire.resetForm();
            },
        }"
            x-effect="document.body.style.overflow = (open || editOpen || deleteOpen) ? 'hidden' : ''"
            x-on:buka-form.window="$wire.resetForm(); open = true; tab = 'single'"
            x-on:post-updated.window="editOpen = false" x-on:post-deleted.window="deleteOpen = false"
            x-on:keydown.escape.window="if (open || editOpen || deleteOpen) closeAll()">

            <header class="page-head">
                <div>
                    <h1>Postingan</h1>
                    <p>Tambah dan kelola unggahan yang tampil di beranda.</p>
                </div>
                <button type="button" class="btn-main btn-add" x-on:click="$dispatch('buka-form')">
                    <svg class="i" viewBox="0 0 24 24">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    Tambah postingan
                </button>
            </header>

            <section class="stats" aria-label="Ringkasan dan filter platform">
                <button type="button" class="stat total on" aria-pressed="true">
                    <span>Semua platform</span>
                    <strong> {{ $postCount }}</strong>
                </button>
                @foreach ($platforms as $pf)
                    <button type="button" class="stat p-youtube" aria-pressed="false">
                        <span><i class="dot"></i>{{ ucfirst($pf->name ?? '-') }}</span>
                        <strong>
                            {{ $pf->posts_count }}
                        </strong>
                    </button>
                @endforeach
            </section>

            <section class="panel">
                <div class="toolbar">
                    <div class="search">
                        <svg class="i" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7" />
                            <path d="M21 21l-4.3-4.3" />
                        </svg>
                        <input type="search" class="input" placeholder="Cari postingan"
                            aria-label="Cari postingan" wire:model.live.debounce.300ms="searchPost">
                    </div>
                </div>
                <ul class="items">
                    @forelse ($posts as $post)
                        @php
                            $cls =
                                [
                                    'youtube' => 'p-youtube',
                                    'instagram' => 'p-instagram',
                                    'tiktok' => 'p-tiktok',
                                    'facebook' => 'p-facebook',
                                ][strtolower($post->platform->name)] ?? 'p-default';
                        @endphp

                        <li class="item {{ $cls }}" wire:key="post-{{ $post->id }}">
                            <span class="pill"><i class="dot"></i>{{ $post->platform->name }}</span>
                            <div class="item-main">
                                <strong>{{ $post->user->opd->name ?? $post->user->name }}</strong>
                                <a href="{{ $post->url }}" target="_blank" rel="noopener noreferrer"
                                    title="{{ $post->url }}">{{ preg_replace('#^https?://(www\.)?#', '', $post->url) }}</a>
                            </div>
                            <time class="item-date" datetime="{{ $post->created_at->toDateString() }}">
                                {{ $post->created_at->translatedFormat('d M Y') }}
                            </time>
                            <div class="item-actions">
                                <button type="button" class="btn-del"
                                    aria-label="Edit postingan {{ $post->judul }}"
                                    wire:click="detailPost('{{ encrypt($post->id) }}')" x-on:click="editOpen = true">
                                    <svg class="i" viewBox="0 0 24 24">
                                        <path d="M12 20h9M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4 12.5-12.5z" />
                                    </svg>
                                </button>

                                <button type="button" class="btn-del"
                                    aria-label="Hapus postingan {{ $post->judul }}"
                                    wire:click="confirmDeletePost('{{ encrypt($post->id) }}')"
                                    x-on:click="deleteOpen = true">
                                    <svg class="i" viewBox="0 0 24 24">
                                        <path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14M10 11v5M14 11v5" />
                                    </svg>
                                </button>
                            </div>
                        </li>
                    @empty
                        <li class="empty">
                            <strong>Postingan tidak ditemukan</strong>
                            Coba kata kunci lain.
                        </li>
                    @endforelse
                </ul>

                <div class="pager">
                    {{ $posts->links() }}
                </div>
            </section>

            <div class="toast" role="status" hidden>Postingan ditambahkan.</div>

            <div class="sheet-wrap" x-show="open" x-cloak>
                <div class="sheet-back" x-on:click="open = false"></div>
                <section class="sheet" role="dialog" aria-modal="true" aria-labelledby="sheet-title">
                    <div class="sheet-grab" aria-hidden="true"></div>

                    <header class="sheet-head">
                        <h2 id="sheet-title">Tambah postingan</h2>
                        <button type="button" class="x" x-on:click="open = false" aria-label="Tutup">
                            <svg class="i" viewBox="0 0 24 24">
                                <path d="M6 6l12 12M18 6L6 18" />
                            </svg>
                        </button>
                    </header>
                    <form class="sheet-form" wire:submit.prevent="addPost">
                        <div class="sheet-body">
                            <fieldset class="field">
                                <legend>Platform</legend>
                                <div class="plat-grid">
                                    @foreach ($platforms as $platform)
                                        <label class="plat p-{{ Str::slug($platform->name) }}"
                                            wire:key="plat-{{ $platform->id }}">
                                            <input type="radio" value="{{ $platform->id }}"
                                                wire:model="platformId">
                                            <span class="tile"><i class="dot"></i>{{ $platform->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('platformId')
                                    <p class="hint err">{{ $message }}</p>
                                @enderror
                            </fieldset>

                            <div class="field">
                                <label for="in-judul">Judul</label>
                                <input id="in-judul" class="input" autocomplete="off"
                                    placeholder="Judul postingan" wire:model="judul">
                                @error('judul')
                                    <p class="hint err">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="field">
                                <div class="url-label">
                                    <label for="in-url">Link postingan</label>
                                    <button type="button" class="url-paste"
                                        x-on:click="navigator.clipboard.readText().then(t => $wire.set('url', t.trim())).catch(() => document.getElementById('in-url').focus())">
                                        <svg class="i" viewBox="0 0 24 24">
                                            <rect x="8" y="2" width="8" height="4" rx="1" />
                                            <path
                                                d="M16 4h2a2 2 0 012 2v14a2 2 0 01-2 2H6a2 2 0 01-2-2V6a2 2 0 012-2h2" />
                                        </svg>
                                        Tempel
                                    </button>
                                </div>

                                <input id="in-url" type="url" inputmode="url" class="input"
                                    autocomplete="off"
                                    placeholder="contoh : https://www.instagram.com/reel/DeqkUdMspSa/?utm_source=ig_web_copy_link&obrf=MzRlODBiNWFlZA==&srtk=MzRlODBiNWFlZA=="
                                    wire:model="url">
                                @error('url')
                                    <p class="hint err">{{ $message }}</p>
                                @enderror

                                {{-- Tutorial ambil link --}}
                                <div class="tut" wire:ignore x-data="{
                                    show: false,
                                    p: 'youtube',
                                    map: @js($platforms->mapWithKeys(fn($x) => [$x->id => Str::slug($x->name)])),
                                    tabs: [
                                        { k: 'youtube', n: 'YouTube' },
                                        { k: 'instagram', n: 'Instagram' },
                                        { k: 'tiktok', n: 'TikTok' },
                                        { k: 'facebook', n: 'Facebook' },
                                    ],
                                    steps: {
                                        youtube: [
                                            { t: 'Buka videonya', d: 'Di aplikasi YouTube atau browser.' },
                                            { t: 'Ketuk Bagikan', d: 'Tombol panah di bawah judul video.' },
                                            { t: 'Pilih Salin link', d: 'Link otomatis tersalin ke clipboard.' },
                                        ],
                                        instagram: [
                                            { t: 'Buka postingan / reel', d: 'Pastikan akunnya tidak private.' },
                                            { t: 'Ketuk ikon pesawat kertas', d: 'Ikon Bagikan di bawah postingan.' },
                                            { t: 'Pilih Salin link', d: 'Link otomatis tersalin ke clipboard.' },
                                        ],
                                        tiktok: [
                                            { t: 'Buka videonya', d: 'Di aplikasi TikTok.' },
                                            { t: 'Ketuk Bagikan', d: 'Ikon panah di sisi kanan video.' },
                                            { t: 'Pilih Salin tautan', d: 'Link otomatis tersalin ke clipboard.' },
                                        ],
                                        facebook: [
                                            { t: 'Buka postingannya', d: 'Pastikan postingan bersifat publik.' },
                                            { t: 'Ketuk Bagikan', d: 'Tombol di bawah postingan.' },
                                            { t: 'Pilih Salin link', d: 'Link otomatis tersalin ke clipboard.' },
                                        ],
                                    }
                                }"
                                    x-effect="if (map[$wire.platformId]) p = map[$wire.platformId]">

                                    <button type="button" class="tut-toggle" :aria-expanded="show"
                                        x-on:click="show = !show; if (show) setTimeout(() => $el.closest('.tut').scrollIntoView({ behavior: 'smooth', block: 'nearest' }), 250)">
                                        <svg class="i" viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="10" />
                                            <path d="M9.1 9a3 3 0 015.8 1c0 2-3 3-3 3M12 17h.01" />
                                        </svg>
                                        <span>Bingung cara ambil link?</span>
                                        <svg class="i chev" :class="show ? 'up' : ''" viewBox="0 0 24 24">
                                            <path d="M6 9l6 6 6-6" />
                                        </svg>
                                    </button>

                                    <div class="tut-body" x-show="show" x-collapse x-cloak>
                                        <div class="tut-tabs" role="tablist">
                                            <template x-for="t in tabs" :key="t.k">
                                                <button type="button" role="tab" class="tut-tab"
                                                    :data-p="t.k" :class="p === t.k ? 'on' : ''"
                                                    :aria-selected="p === t.k" x-on:click="p = t.k"
                                                    x-text="t.n"></button>
                                            </template>
                                        </div>

                                        <ol class="tut-steps" :data-p="p">
                                            <template x-for="(s, i) in steps[p]" :key="p + i">
                                                <li class="tut-step" :style="'animation-delay:' + (i * 90) + 'ms'">
                                                    <span class="tut-num" x-text="i + 1"></span>
                                                    <div>
                                                        <strong x-text="s.t"></strong>
                                                        <small x-text="s.d"></small>
                                                    </div>
                                                </li>
                                            </template>
                                        </ol>

                                        <p class="tut-note">💡 Semua platform sama: <b>Bagikan</b> → <b>Salin link</b>,
                                            lalu balik ke sini dan ketuk tombol di bawah.</p>

                                        <button type="button" class="tut-go"
                                            x-on:click="navigator.clipboard.readText().then(t => { $wire.set('url', t.trim()); show = false }).catch(() => { show = false; document.getElementById('in-url').focus() })">
                                            Tempel link dari clipboard
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <footer class="sheet-foot">
                            <button type="button" class="btn-ghost" x-on:click="open = false">Batal</button>
                            <button type="submit" class="btn-main" wire:loading.attr="disabled"
                                wire:target="addPost">
                                <span wire:loading.remove wire:target="addPost">Simpan postingan</span>
                                <span wire:loading wire:target="addPost">Menyimpan…</span>
                            </button>
                        </footer>
                    </form>
                </section>
            </div>
            {{-- Sheet Edit --}}
            <div class="sheet-wrap" x-show="editOpen" x-cloak>
                <div class="sheet-back" x-on:click="editOpen = false"></div>
                <section class="sheet" role="dialog" aria-modal="true" aria-labelledby="sheet-edit-title">
                    <div class="sheet-grab" aria-hidden="true"></div>

                    <header class="sheet-head">
                        <h2 id="sheet-edit-title">Edit postingan</h2>
                        <button type="button" class="x" x-on:click="editOpen = false" aria-label="Tutup">
                            <svg class="i" viewBox="0 0 24 24">
                                <path d="M6 6l12 12M18 6L6 18" />
                            </svg>
                        </button>
                    </header>
                    <form class="sheet-form" wire:submit.prevent="updatePost">
                        <div class="sheet-body">
                            <fieldset class="field">
                                <legend>Platform</legend>
                                <div class="plat-grid">
                                    @foreach ($platforms as $platform)
                                        <label class="plat p-{{ Str::slug($platform->name) }}"
                                            wire:key="edit-plat-{{ $platform->id }}">
                                            <input type="radio" value="{{ $platform->id }}"
                                                wire:model="platformId">
                                            <span class="tile"><i class="dot"></i>{{ $platform->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('platformId')
                                    <p class="hint err">{{ $message }}</p>
                                @enderror
                            </fieldset>

                            <div class="field">
                                <label for="ed-judul">Judul</label>
                                <input id="ed-judul" class="input" autocomplete="off"
                                    placeholder="Judul postingan" wire:model="judul">
                                @error('judul')
                                    <p class="hint err">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="field">
                                <label for="ed-url">Link postingan</label>
                                <input id="ed-url" type="url" inputmode="url" class="input"
                                    autocomplete="off" placeholder="https://www.youtube.com/watch?v=…"
                                    wire:model="url">
                                @error('url')
                                    <p class="hint err">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <footer class="sheet-foot">
                            <button type="button" class="btn-ghost"
                                x-on:click="editOpen = false; $wire.resetForm()">Batal</button>
                            <button type="submit" class="btn-main" wire:loading.attr="disabled"
                                wire:target="updatePost">
                                <span wire:loading.remove wire:target="updatePost">Simpan perubahan</span>
                                <span wire:loading wire:target="updatePost">Menyimpan…</span>
                            </button>
                        </footer>
                    </form>
                </section>
            </div>

            {{-- Sheet Hapus --}}
            <div class="sheet-wrap" x-show="deleteOpen" x-cloak>
                <div class="sheet-back" x-on:click="closeAll()"></div>
                <section class="sheet" role="alertdialog" aria-modal="true" aria-labelledby="sheet-delete-title">
                    <div class="sheet-grab" aria-hidden="true"></div>

                    <header class="sheet-head">
                        <h2 id="sheet-delete-title">Hapus postingan</h2>
                        <button type="button" class="x" x-on:click="closeAll()" aria-label="Tutup">
                            <svg class="i" viewBox="0 0 24 24">
                                <path d="M6 6l12 12M18 6L6 18" />
                            </svg>
                        </button>
                    </header>

                    <div class="sheet-form">
                        <div class="sheet-body">
                            <p>Yakin ingin menghapus postingan <strong>{{ $deleteName }}</strong>?
                                Tindakan ini tidak bisa dibatalkan.</p>
                        </div>

                        <footer class="sheet-foot">
                            <button type="button" class="btn-ghost" x-on:click="closeAll()">Batal</button>
                            <button type="button" class="btn-main btn-danger" wire:click="deletePost"
                                wire:loading.attr="disabled" wire:target="deletePost">
                                <span wire:loading.remove wire:target="deletePost">Hapus</span>
                                <span wire:loading wire:target="deletePost">Menghapus…</span>
                            </button>
                        </footer>
                    </div>
                </section>
            </div>
        </div>
    @endif

</div>
