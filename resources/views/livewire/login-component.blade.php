<div>
    <style>
        [x-cloak] {
            display: none !important;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .animate-spin {
            animation: spin .8s linear infinite;
        }

        .btn-main[disabled] {
            opacity: .7;
            cursor: not-allowed;
        }
    </style>
    <form class="card" wire:submit="doLogin">
        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" inputmode="email" class="input" autocomplete="username"
                placeholder="nama@email.com" wire:model="email" required autofocus>
            @error('email')
                <small class="text-red-500">{{ $message }}</small>
            @enderror
        </div>

        <div class="field">
            <label for="password">Password</label>
            <div class="pw" x-data="{ show: false }">
                <input id="password" name="password" class="input" autocomplete="current-password"
                    placeholder="••••••••" wire:model="password" required :type="show ? 'text' : 'password'">
                <button type="button" class="pw-toggle" @click="show = !show"
                    :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'">
                    <svg class="i show" viewBox="0 0 24 24" x-show="!show">
                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                    <svg class="i off" viewBox="0 0 24 24" x-show="show" x-cloak>
                        <path
                            d="M3 3l18 18M10.6 6.1A9.8 9.8 0 0 1 12 6c6.4 0 10 6 10 6a17 17 0 0 1-3.2 3.9M6.6 7.6A16.5 16.5 0 0 0 2 12s3.6 7 10 7a9.6 9.6 0 0 0 4-.9M9.9 9.9a3 3 0 0 0 4.2 4.2" />
                    </svg>
                </button>
            </div>
            @error('password')
                <small class="text-red-500">{{ $message }}</small>
            @enderror
        </div>

        {{-- <div class="row">
            <label class="check">
                <input type="checkbox" name="remember" wire:model="remember"> Ingat saya
            </label>
            <a href="#">Lupa password?</a>
        </div> --}}

        <button type="submit" class="btn-main" wire:loading.attr="disabled" wire:target="doLogin">
            <span wire:loading.remove wire:target="doLogin" style="display:inline-flex;align-items:center;gap:.5rem">
                Masuk
                <svg class="i" viewBox="0 0 24 24">
                    <path d="M5 12h14M13 6l6 6-6 6" />
                </svg>
            </span>

            <span wire:loading wire:target="doLogin" class="d-flex justify-content-center">
                <svg class="i animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 3a9 9 0 1 0 9 9" stroke-linecap="round" />
                </svg>
            </span>
        </button>
    </form>
</div>
