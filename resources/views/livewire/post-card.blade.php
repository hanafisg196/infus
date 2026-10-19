@if (!$e)
    <article class="post" wire:key="post-{{ $post->id }}">
        <div class="post-head">
            <span class="name">{{ $post->platform->name }}</span>
            <span class="post-opd">{{ $post->user?->opd?->name ?? '-' }}</span>
        </div>
        <div class="d-flex justify-content-between align-items-center gap-2 px-3 py-2">
            <time class="post-date text-nowrap" datetime="{{ $post->created_at->toDateString() }}">
                {{ $post->created_at->translatedFormat('d M Y') }}
            </time>
            <a href="{{ $post->url }}" target="_blank" rel="noopener noreferrer"
                class="post-open small fw-semibold text-decoration-none text-reset opacity-75 text-nowrap"
                aria-label="Kunjungi postingan di {{ $post->platform->name }}">
                Kunjungi postingan ↗
            </a>
        </div>

        <h3 class="post-title" title="{{ $post->judul }}">{{ $post->judul ?? '-' }}</h3>
        <div class="post-body">
            <div class="embed-holder">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="3" width="18" height="18" rx="3" />
                    <circle cx="8.5" cy="8.5" r="1.5" />
                    <path d="M21 15l-5-5L5 21" />
                </svg>
                <strong>Postingan tidak dapat ditampilkan</strong>
                <span>Tautan tidak dikenali atau tidak bisa disematkan.</span>
                <div class="embed-holder__actions">
                    <button type="button" class="holder-btn" wire:click="retry({{ $post->id }})"
                        wire:loading.attr="disabled">Coba lagi</button>
                    <a href="{{ $post->url }}" target="_blank" rel="noopener noreferrer">Buka tautan ↗</a>
                </div>
            </div>
        </div>
    </article>
@else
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
        <h3 class="post-title" title="{{ $post->judul }}">{{ $post->judul ?? '-' }}</h3>
        <div class="post-body">
            @switch($e['platform'])
                {{-- ---------- YouTube ---------- --}}
                @case('youtube')
                    <div class="embed-box {{ !empty($e['short']) ? 'is-vertical' : '' }}" wire:ignore x-data="{ on: false, ok: false }"
                        :class="ok ? 'is-loaded' : ''" x-intersect.margin.200px.once="on = true">
                        <template x-if="on">
                            <iframe src="{{ $e['src'] }}" title="Video YouTube" @load="ok = true"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share; fullscreen"
                                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                        </template>
                    </div>
                @break

                {{-- ---------- Instagram ---------- --}}
                @case('instagram')
                    <div wire:ignore :class="!ok && !failed ? 'embed-shim' : ''"
                        :style="failed ? '' : 'min-height:' + (ok ? h : 600) + 'px'" x-data="{
                            on: false,
                            ok: false,
                            failed: false,
                            h: 600,
                            n: 0,
                            timer: null,
                            start() {
                                this.on = true;
                                this.timer = setTimeout(() => { if (!this.ok) this.failed = true }, 15000);
                            },
                            loaded() {
                                this.ok = true;
                                this.failed = false;
                                clearTimeout(this.timer);
                            },
                            retry() {
                                clearTimeout(this.timer);
                                this.failed = false;
                                this.ok = false;
                                this.h = 600;
                                this.n = 0;
                                this.on = false;
                                this.$nextTick(() => this.start());
                            },
                            onMsg(e) {
                                if (!this.$refs.f || e.source !== this.$refs.f.contentWindow) return;
                                this.loaded();
                                try {
                                    const d = typeof e.data === 'string' ? JSON.parse(e.data) : e.data;
                                    const nh = d?.type === 'MEASURE' ? Math.ceil(d.details?.height || 0) : 0;
                                    if (nh && Math.abs(nh - this.h) > 4 && this.n++ < 5) this.h = nh;
                                } catch (_) {}
                            }
                        }"
                        x-intersect.margin.200px.once="start()" @message.window="onMsg($event)">

                        <template x-if="on">
                            <iframe x-ref="f" x-show="!failed" src="{{ $e['src'] }}" title="Postingan Instagram"
                                :height="h" scrolling="no" style="border:0;width:100%" @load="loaded()"
                                allow="encrypted-media; picture-in-picture; clipboard-write; fullscreen"
                                referrerpolicy="strict-origin-when-cross-origin"></iframe>
                        </template>

                        <div x-show="failed" x-cloak class="embed-holder">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="5" />
                                <circle cx="12" cy="12" r="4" />
                                <circle cx="17.5" cy="6.5" r="1" />
                            </svg>
                            <strong>Postingan tidak dapat ditampilkan</strong>
                            <span>Akun private, embed dinonaktifkan, atau koneksi bermasalah.</span>
                            <div class="embed-holder__actions">
                                <button type="button" class="holder-btn" @click="retry()">Coba lagi</button>
                                <a href="{{ $e['href'] }}" target="_blank" rel="noopener noreferrer">Buka di
                                    Instagram ↗</a>
                            </div>
                        </div>
                    </div>
                @break

                {{-- ---------- TikTok ---------- --}}
                @case('tiktok')
                    <div class="embed-box is-vertical" wire:ignore x-data="{ on: false, ok: false }" :class="ok ? 'is-loaded' : ''"
                        x-intersect.margin.200px.once="on = true">
                        <template x-if="on">
                            <iframe src="{{ $e['src'] }}" title="TikTok" @load="ok = true"
                                allow="fullscreen; autoplay; accelerometer; gyroscope; encrypted-media; picture-in-picture; clipboard-write"
                                referrerpolicy="strict-origin-when-cross-origin"></iframe>
                        </template>
                    </div>
                @break

                {{-- ---------- Facebook ---------- --}}
                @case('facebook')
                    @php
                        $fbVideo = $e['type'] === 'video';
                        $fbHref = urlencode($e['href']);
                    @endphp

                    @if (!empty($e['unresolved']))
                        <div class="embed-holder">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="3" />
                                <circle cx="8.5" cy="8.5" r="1.5" />
                                <path d="M21 15l-5-5L5 21" />
                            </svg>
                            <strong>Postingan tidak dapat ditampilkan</strong>
                            <span>Tautan belum bisa diproses atau tidak bisa disematkan.</span>
                            <div class="embed-holder__actions">
                                <button type="button" class="holder-btn" wire:click="retry({{ $post->id }})"
                                    wire:loading.attr="disabled">Coba lagi</button>
                                <a href="{{ $e['href'] }}" target="_blank" rel="noopener noreferrer">Buka di
                                    Facebook ↗</a>
                            </div>
                        </div>
                    @else
                        <div class="embed-shim" wire:ignore style="min-height:{{ $fbVideo ? 220 : 560 }}px"
                            x-data="{ on: false, w: 320, ok: false }" :class="ok ? 'is-loaded' : ''"
                            x-intersect.margin.200px.once="w = Math.min(500, Math.max(180, Math.floor($el.clientWidth || 320))); on = true">
                            <template x-if="on">
                                <iframe title="Facebook" scrolling="no" allowfullscreen="true" @load="ok = true"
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
@endif
