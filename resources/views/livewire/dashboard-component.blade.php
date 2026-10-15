@php $isAdmin = auth()->user()?->hasRole('admin'); @endphp {{-- sesuaikan cek role-mu --}}

@if ($isAdmin)
    <div x-data="{
        open: false,
        form: { name: '', email: '', role: 'user' },
    }" x-effect="document.body.style.overflow = open ? 'hidden' : ''"
        x-on:buka-form.window="open = true" x-on:keydown.escape.window="open = false">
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

        <section class="panel">
            {{ $this->searchUser }}
            <div class="toolbar">
                <div class="search">
                    <svg class="i" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7" />
                        <path d="M21 21l-4.3-4.3" />
                    </svg>
                    <input wire:model.live="searchUser" type="text" class="input" placeholder="Cari nama atau email"
                        aria-label="Cari pengguna">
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
                        <button type="button" class="btn-del" aria-label="Hapus {{ $user->name }}">
                            <svg class="i" viewBox="0 0 24 24">
                                <path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14M10 11v5M14 11v5" />
                            </svg>
                        </button>
                    </li>
                @empty
                    <li class="empty">
                        <strong>Pengguna tidak ditemukan</strong>
                        Coba kata kunci atau filter lain.
                    </li>
                @endforelse
            </ul>
            <div class="pager mt-3">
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

                <form class="sheet-form">
                    <div class="sheet-body">
                        <div class="field">
                            <label for="in-name">Nama lengkap</label>
                            <input id="in-name" class="input" autocomplete="off" placeholder="Mis. Rina Marlina"
                                x-model="form.name">
                        </div>

                        <div class="field">
                            <label for="in-email">Email</label>
                            <input id="in-email" type="email" inputmode="email" class="input" autocomplete="off"
                                placeholder="nama@tanahdatar.go.id" x-model="form.email">
                        </div>

                        <fieldset class="field">
                            <legend>Peran</legend>
                            <div class="seg">
                                <label>
                                    <input type="radio" name="role" value="user" x-model="form.role">
                                    User
                                </label>
                                <label>
                                    <input type="radio" name="role" value="admin" x-model="form.role">
                                    Admin
                                </label>
                            </div>
                            <p class="hint">Admin bisa mengelola pengguna lain.</p>
                        </fieldset>
                    </div>

                    <footer class="sheet-foot">
                        <button type="button" class="btn-ghost" x-on:click="open = false">Batal</button>
                        <button type="submit" class="btn-main">Simpan pengguna</button>
                    </footer>
                </form>
            </section>
        </div>
    </div>
@else
    {{-- ===================== HALAMAN POSTINGAN (NON-ADMIN) ===================== --}}
    <div x-data="{ open: false, tab: 'single' }" x-effect="document.body.style.overflow = open ? 'hidden' : ''"
        x-on:buka-form.window="open = true; tab = 'single'" x-on:keydown.escape.window="open = false">

        <header class="page-head">
            <div>
                <h1>Postingan</h1>
                <p>Tambah dan kelola unggahan yang tampil di beranda.</p>
            </div>
            <button type="button" class="btn-main btn-add" x-on:click="open = true; tab = 'single'">
                <svg class="i" viewBox="0 0 24 24">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                Tambah postingan
            </button>
        </header>

        <section class="stats" aria-label="Ringkasan dan filter platform">
            <button type="button" class="stat total on" aria-pressed="true">
                <span>Semua platform</span>
                <strong>27</strong>
            </button>
            <button type="button" class="stat p-youtube" aria-pressed="false">
                <span><i class="dot"></i>YouTube</span>
                <strong>7</strong>
            </button>
            <button type="button" class="stat p-instagram" aria-pressed="false">
                <span><i class="dot"></i>Instagram</span>
                <strong>7</strong>
            </button>
            <button type="button" class="stat p-tiktok" aria-pressed="false">
                <span><i class="dot"></i>TikTok</span>
                <strong>7</strong>
            </button>
            <button type="button" class="stat p-facebook" aria-pressed="false">
                <span><i class="dot"></i>Facebook</span>
                <strong>6</strong>
            </button>
        </section>

        <section class="panel">
            <div class="toolbar">
                <div class="search">
                    <svg class="i" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7" />
                        <path d="M21 21l-4.3-4.3" />
                    </svg>
                    <input type="search" class="input" placeholder="Cari postingan" aria-label="Cari postingan">
                </div>
            </div>
            <ul class="items">
                <li class="item p-youtube">
                    <span class="pill"><i class="dot"></i>YouTube</span>
                    <div class="item-main">
                        <strong>Dinas Komunikasi dan Informatika</strong>
                        <a href="#" target="_blank" rel="noopener noreferrer"
                            title="https://www.youtube.com/watch?v=dQw4w9WgXcQ">youtube.com/watch?v=dQw4w9WgXcQ</a>
                    </div>
                    <time class="item-date" datetime="2026-10-14">14 Okt 2026</time>
                    <button type="button" class="btn-del"
                        aria-label="Hapus postingan Dinas Komunikasi dan Informatika">
                        <svg class="i" viewBox="0 0 24 24">
                            <path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14M10 11v5M14 11v5" />
                        </svg>
                    </button>
                </li>

                <li class="item p-instagram">
                    <span class="pill"><i class="dot"></i>Instagram</span>
                    <div class="item-main">
                        <strong>Dinas Pendidikan</strong>
                        <a href="#" target="_blank" rel="noopener noreferrer"
                            title="https://www.instagram.com/p/Cx1abc23DEF/">instagram.com/p/Cx1abc23DEF/</a>
                    </div>
                    <time class="item-date" datetime="2026-10-13">13 Okt 2026</time>
                    <button type="button" class="btn-del" aria-label="Hapus postingan Dinas Pendidikan">
                        <svg class="i" viewBox="0 0 24 24">
                            <path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14M10 11v5M14 11v5" />
                        </svg>
                    </button>
                </li>

                <li class="item p-tiktok">
                    <span class="pill"><i class="dot"></i>TikTok</span>
                    <div class="item-main">
                        <strong>Dinas Kesehatan</strong>
                        <a href="#" target="_blank" rel="noopener noreferrer"
                            title="https://www.tiktok.com/@tanahdatar/video/7301234567890123456">tiktok.com/@tanahdatar/video/7301234567890123456</a>
                    </div>
                    <time class="item-date" datetime="2026-10-12">12 Okt 2026</time>
                    <button type="button" class="btn-del" aria-label="Hapus postingan Dinas Kesehatan">
                        <svg class="i" viewBox="0 0 24 24">
                            <path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14M10 11v5M14 11v5" />
                        </svg>
                    </button>
                </li>

                <li class="item p-facebook">
                    <span class="pill"><i class="dot"></i>Facebook</span>
                    <div class="item-main">
                        <strong>Dinas Pariwisata</strong>
                        <a href="#" target="_blank" rel="noopener noreferrer"
                            title="https://www.facebook.com/tanahdatar/posts/123456789012345">facebook.com/tanahdatar/posts/123456789012345</a>
                    </div>
                    <time class="item-date" datetime="2026-10-11">11 Okt 2026</time>
                    <button type="button" class="btn-del" aria-label="Hapus postingan Dinas Pariwisata">
                        <svg class="i" viewBox="0 0 24 24">
                            <path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14M10 11v5M14 11v5" />
                        </svg>
                    </button>
                </li>

                <li class="item p-youtube">
                    <span class="pill"><i class="dot"></i>YouTube</span>
                    <div class="item-main">
                        <strong>Dinas Lingkungan Hidup</strong>
                        <a href="#" target="_blank" rel="noopener noreferrer"
                            title="https://www.youtube.com/watch?v=abc123XYZ09">youtube.com/watch?v=abc123XYZ09</a>
                    </div>
                    <time class="item-date" datetime="2026-10-10">10 Okt 2026</time>
                    <button type="button" class="btn-del" aria-label="Hapus postingan Dinas Lingkungan Hidup">
                        <svg class="i" viewBox="0 0 24 24">
                            <path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14M10 11v5M14 11v5" />
                        </svg>
                    </button>
                </li>

                <li class="item p-instagram">
                    <span class="pill"><i class="dot"></i>Instagram</span>
                    <div class="item-main">
                        <strong>Dinas Kependudukan dan Pencatatan Sipil</strong>
                        <a href="#" target="_blank" rel="noopener noreferrer"
                            title="https://www.instagram.com/p/Dy9xyz45GHI/">instagram.com/p/Dy9xyz45GHI/</a>
                    </div>
                    <time class="item-date" datetime="2026-10-09">09 Okt 2026</time>
                    <button type="button" class="btn-del"
                        aria-label="Hapus postingan Dinas Kependudukan dan Pencatatan Sipil">
                        <svg class="i" viewBox="0 0 24 24">
                            <path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14M10 11v5M14 11v5" />
                        </svg>
                    </button>
                </li>

                <li class="item p-tiktok">
                    <span class="pill"><i class="dot"></i>TikTok</span>
                    <div class="item-main">
                        <strong>Dinas Komunikasi dan Informatika</strong>
                        <a href="#" target="_blank" rel="noopener noreferrer"
                            title="https://www.tiktok.com/@tanahdatar/video/7309876543210987654">tiktok.com/@tanahdatar/video/7309876543210987654</a>
                    </div>
                    <time class="item-date" datetime="2026-10-08">08 Okt 2026</time>
                    <button type="button" class="btn-del"
                        aria-label="Hapus postingan Dinas Komunikasi dan Informatika">
                        <svg class="i" viewBox="0 0 24 24">
                            <path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14M10 11v5M14 11v5" />
                        </svg>
                    </button>
                </li>

                <li class="item p-facebook">
                    <span class="pill"><i class="dot"></i>Facebook</span>
                    <div class="item-main">
                        <strong>Dinas Pendidikan</strong>
                        <a href="#" target="_blank" rel="noopener noreferrer"
                            title="https://www.facebook.com/tanahdatar/videos/987654321098765">facebook.com/tanahdatar/videos/987654321098765</a>
                    </div>
                    <time class="item-date" datetime="2026-10-07">07 Okt 2026</time>
                    <button type="button" class="btn-del" aria-label="Hapus postingan Dinas Pendidikan">
                        <svg class="i" viewBox="0 0 24 24">
                            <path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14M10 11v5M14 11v5" />
                        </svg>
                    </button>
                </li>
            </ul>

            <div class="pager">
                <nav aria-label="Halaman">
                    <ul class="pagination">
                        <li class="page-item disabled"><span class="page-link">&lsaquo;</span></li>
                        <li class="page-item active"><span class="page-link">1</span></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#">4</a></li>
                        <li class="page-item"><a class="page-link" href="#">&rsaquo;</a></li>
                    </ul>
                </nav>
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

                <form class="sheet-form" x-on:submit.prevent="open = false">
                    <div class="sheet-body">
                        <fieldset class="field">
                            <legend>Platform</legend>
                            <div class="plat-grid">
                                <label class="plat p-youtube">
                                    <input type="radio" name="platform" value="youtube" checked>
                                    <span class="tile"><i class="dot"></i>YouTube</span>
                                </label>
                                <label class="plat p-instagram">
                                    <input type="radio" name="platform" value="instagram">
                                    <span class="tile"><i class="dot"></i>Instagram</span>
                                </label>
                                <label class="plat p-tiktok">
                                    <input type="radio" name="platform" value="tiktok">
                                    <span class="tile"><i class="dot"></i>TikTok</span>
                                </label>
                                <label class="plat p-facebook">
                                    <input type="radio" name="platform" value="facebook">
                                    <span class="tile"><i class="dot"></i>Facebook</span>
                                </label>
                            </div>
                        </fieldset>

                        <div class="field">
                            <label for="in-opd">OPD</label>
                            <input id="in-opd" class="input" autocomplete="off"
                                placeholder="Mis. Dinas Komunikasi dan Informatika">
                        </div>

                        <div class="field">
                            <label for="in-url">Link postingan</label>
                            <input id="in-url" type="url" inputmode="url" class="input" autocomplete="off"
                                placeholder="https://www.youtube.com/watch?v=…"
                                value="https://www.youtube.com/watch?v=dQw4w9WgXcQ">
                            <p class="detect ok">
                                <svg class="i" viewBox="0 0 24 24" style="width:16px;height:16px">
                                    <path d="M5 12l5 5 9-10" />
                                </svg>
                                Link valid, akan tampil sebagai video YouTube.
                            </p>
                        </div>
                    </div>

                    <footer class="sheet-foot">
                        <button type="button" class="btn-ghost" x-on:click="open = false">Batal</button>
                        <button type="submit" class="btn-main">Simpan postingan</button>
                    </footer>
                </form>
            </section>
        </div>
    </div>
@endif
