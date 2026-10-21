<div>
    @php
        $accounts = $this->accounts;
        $bySlug = $this->bySlug;
        $providers = $this->providers;
    @endphp
    <style>
        .prov-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: .75rem;
            margin: 1.5rem 0;
        }

        @media (min-width: 768px) {
            .prov-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        .prov {
            display: flex;
            flex-direction: column;
            gap: .85rem;
            background: var(--surface);
            border: 1px solid var(--line);
            border-top: 4px solid var(--c, var(--ink));
            border-radius: 20px;
            padding: 1.1rem 1.15rem;
            box-shadow: var(--shadow);
        }

        .prov-top {
            display: flex;
            align-items: center;
            gap: .85rem;
        }

        .prov-ico {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            flex: none;
            display: grid;
            place-items: center;
            background: color-mix(in srgb, var(--c) 14%, transparent);
            color: var(--c);
        }

        .prov-top h2 {
            font-family: var(--display);
            font-size: 1.15rem;
            font-weight: 800;
            letter-spacing: -.02em;
            margin: 0;
        }

        .prov-top p {
            margin: .1rem 0 0;
            color: var(--muted);
            font-size: .88rem;
        }

        .prov-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            margin-top: auto;
            flex-wrap: wrap;
        }

        .prov-foot .detect {
            margin: 0;
        }

        .prov .btn-main,
        .prov .btn-ghost {
            text-decoration: none;
        }

        .prov .btn-ghost:disabled {
            opacity: .55;
            cursor: not-allowed;
        }

        .item-main small {
            display: block;
            color: var(--muted);
            font-size: .85rem;
        }
    </style>

    <div class="page-head">
        <div>
            <h1>Social Account</h1>
            <p>Hubungkan akun supaya postingan barunya tampil otomatis di Infus.</p>
        </div>
    </div>

    <div class="stats stats-3">
        <div class="stat total">
            <span>Akun terhubung</span>
            <strong>{{ $accounts->count() }}</strong>
        </div>
        <div class="stat">
            <span>Platform aktif</span>
            <strong>{{ $bySlug->count() }}/{{ count($providers) }}</strong>
        </div>
        <div class="stat p-facebook">
            <span>Sinkron terakhir</span>
            <strong style="font-size:1.1rem;margin-top:.5rem">
                {{ optional($accounts->max('last_synced_at'))->diffForHumans() ?? 'Belum ada' }}
            </strong>
        </div>
    </div>

    {{-- Kartu hubungkan per platform --}}
    <div class="prov-grid">
        @foreach ($providers as $slug => $p)
            @php $mine = $bySlug->get($slug, collect()); @endphp
            <article class="prov p-{{ $slug }}" wire:key="prov-{{ $slug }}">
                <div class="prov-top">
                    <span class="prov-ico">
                        <svg class="i" viewBox="0 0 24 24">{!! $p['icon'] !!}</svg>
                    </span>
                    <div>
                        <h2>{{ $p['label'] }}</h2>
                        <p>{{ $p['desc'] }}</p>
                    </div>
                </div>

                <p class="hint" style="margin:0">{{ $p['need'] }}</p>

                <div class="prov-foot">
                    @if ($mine->isNotEmpty())
                        <span class="detect ok">
                            <svg class="i" viewBox="0 0 24 24" style="width:16px;height:16px">
                                <path d="M20 6 9 17l-5-5" />
                            </svg>
                            {{ $mine->count() }} akun terhubung
                        </span>
                    @else
                        <span class="hint" style="margin:0">Belum terhubung</span>
                        <button class="btn-ghost" type="button" disabled>Segera hadir</button>
                    @endif
                </div>
            </article>
        @endforeach
    </div>

    {{-- Daftar akun terhubung --}}
    <div class="panel">
        @if ($accounts->isEmpty())
            <div class="empty">
                <strong>Belum ada akun terhubung</strong>
                Pilih salah satu platform di atas untuk mulai menghubungkan.
            </div>
        @else
            <ul class="items">
                @foreach ($accounts as $a)
                    @php $slug = \Illuminate\Support\Str::slug($a->platform?->name ?? ''); @endphp
                    <li class="item" wire:key="acc-{{ $a->id }}">
                        <span class="pill p-{{ $slug }}">
                            <span class="dot"></span>{{ $a->platform?->name ?? 'Platform' }}
                        </span>

                        <div class="item-main">
                            <strong>{{ $a->page_name ?? $a->page_id }}</strong>
                            <small>ID: {{ $a->page_id }}</small>
                        </div>

                        <span class="item-date">
                            {{ $a->last_synced_at?->diffForHumans() ?? 'Belum sinkron' }}
                        </span>

                        <button class="btn-del" type="button" aria-label="Putuskan {{ $a->page_name }}"
                            wire:click="disconnect({{ $a->id }})"
                            wire:confirm="Putuskan akun ini? Token dan postingan yang tersinkron dari akun ini akan ikut dihapus.">
                            <svg class="i" viewBox="0 0 24 24">
                                <path
                                    d="M3 6h18M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2M19 6l-1 14a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1L5 6M10 11v6M14 11v6" />
                            </svg>
                        </button>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    @if ($notice)
        <div class="toast" role="status" wire:key="toast-{{ md5($notice) }}">{{ $notice }}</div>
    @endif
</div>
