<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex">
    <title>Masuk — Dashboard Infus</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" href="/assets/img/logo.png" type="image/x-icon">
    <link
        href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Instrument+Sans:wght@400;500;600&display=swap"
        rel="stylesheet">
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        :root {
            --bg: #eef0f6;
            --surface: #ffffff;
            --ink: #0e1330;
            --muted: #5d6480;
            --line: #dadeea;
            --bad: #d92d3f;
            --shadow: 0 1px 2px rgba(14, 19, 48, .06), 0 12px 32px -14px rgba(14, 19, 48, .2);
            --yt: #ff2d3f;
            --ig: #d6249f;
            --tt: #00bfb3;
            --fb: #1877f2;
            --display: "Bricolage Grotesque", system-ui, sans-serif;
            --safe-b: env(safe-area-inset-bottom, 0px);
            --safe-t: env(safe-area-inset-top, 0px);
            color-scheme: light dark;
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #0a0d1f;
                --surface: #121730;
                --ink: #eef0fb;
                --muted: #98a0c0;
                --line: #232a4a;
                --bad: #ff6b7a;
                --shadow: 0 1px 2px rgba(0, 0, 0, .4), 0 16px 40px -16px rgba(0, 0, 0, .7);
            }
        }

        html,
        body {
            height: 100%;
        }

        body {
            margin: 0;
            font-family: "Instrument Sans", system-ui, -apple-system, "Segoe UI", sans-serif;
            background: var(--bg);
            color: var(--ink);
            -webkit-font-smoothing: antialiased;
            display: grid;
            place-items: center;
            padding: calc(1.25rem + var(--safe-t)) 12px calc(1.25rem + var(--safe-b));
            min-height: 100vh;
            min-height: 100dvh;
        }

        svg.i {
            width: 20px;
            height: 20px;
            flex: none;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .login {
            width: min(420px, 100%);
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
            margin-bottom: 1.5rem;
        }

        .brand-mark {
            width: 20px;
            height: 20px;
            border-radius: 6px;
            background: conic-gradient(var(--yt) 0 25%, var(--ig) 0 50%, var(--tt) 0 75%, var(--fb) 0);
            transform: rotate(12deg);
        }

        .login h1 {
            font-family: var(--display);
            font-size: clamp(2rem, 7vw, 2.75rem);
            font-weight: 800;
            letter-spacing: -.045em;
            line-height: 1;
            margin: 0 0 .5rem;
        }

        .login>p {
            margin: 0 0 1.5rem;
            color: var(--muted);
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 20px;
            box-shadow: var(--shadow);
            padding: 1.25rem;
            display: grid;
            gap: 1.15rem;
        }

        .alert {
            display: flex;
            align-items: center;
            gap: .6rem;
            padding: .75rem .9rem;
            border-radius: 14px;
            font-size: .88rem;
            font-weight: 500;
            color: var(--bad);
            background: color-mix(in srgb, var(--bad) 10%, transparent);
            border: 1px solid color-mix(in srgb, var(--bad) 30%, transparent);
        }

        .field label {
            display: block;
            font-size: .9rem;
            font-weight: 600;
            margin-bottom: .45rem;
        }

        .input {
            width: 100%;
            border: 1px solid var(--line);
            background: var(--bg);
            color: var(--ink);
            border-radius: 14px;
            padding: .75rem 1rem;
            font: inherit;
            font-size: 16px;
            min-height: 46px;
            transition: border-color .15s, box-shadow .15s;
        }

        .input::placeholder {
            color: var(--muted);
            opacity: .8;
        }

        .input:focus-visible {
            outline: none;
            border-color: var(--fb);
            box-shadow: 0 0 0 4px color-mix(in srgb, var(--fb) 18%, transparent);
        }

        .pw {
            position: relative;
        }

        .pw .input {
            padding-right: 3.2rem;
        }

        .pw-toggle {
            position: absolute;
            top: 50%;
            right: .35rem;
            transform: translateY(-50%);
            width: 40px;
            height: 40px;
            border: 0;
            border-radius: 10px;
            background: transparent;
            color: var(--muted);
            display: grid;
            place-items: center;
            cursor: pointer;
        }

        .pw-toggle:hover {
            color: var(--ink);
            background: color-mix(in srgb, var(--ink) 7%, transparent);
        }

        .pw-toggle:focus-visible {
            outline: 2px solid var(--fb);
            outline-offset: 2px;
        }

        .pw-toggle .off {
            display: none;
        }

        .pw-toggle.on .off {
            display: block;
        }

        .pw-toggle.on .show {
            display: none;
        }

        .row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            font-size: .88rem;
        }

        .check {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            color: var(--muted);
            cursor: pointer;
        }

        .check input {
            width: 18px;
            height: 18px;
            accent-color: var(--fb);
            margin: 0;
        }

        .row a {
            color: var(--fb);
            font-weight: 600;
            text-decoration: none;
        }

        .row a:hover {
            text-decoration: underline;
        }

        .btn-main {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .55rem;
            width: 100%;
            min-height: 48px;
            border: 0;
            border-radius: 14px;
            padding: .75rem 1.2rem;
            background: var(--ink);
            color: var(--bg);
            font: inherit;
            font-weight: 600;
            cursor: pointer;
            transition: background-color .15s, color .15s, transform .15s;
        }

        .btn-main:hover {
            background: var(--fb);
            color: #fff;
        }

        .btn-main:active {
            transform: scale(.98);
        }

        .btn-main:focus-visible {
            outline: 2px solid var(--fb);
            outline-offset: 2px;
        }

        .foot {
            margin-top: 1.25rem;
            text-align: center;
            font-size: .85rem;
            color: var(--muted);
        }

        .foot a {
            color: var(--muted);
            font-weight: 600;
            text-decoration: none;
        }

        .foot a:hover {
            color: var(--fb);
            text-decoration: underline;
        }

        @media (prefers-reduced-motion: reduce) {

            .btn-main,
            .input {
                transition: none !important;
            }
        }
    </style>
</head>

<body>
    <main class="login">
        <a class="brand" href="{{ url('/') }}">
            <img src="{{ asset('/assets/img/logo.png') }}" alt="Logo Infus Informasi"
                style="height: 50px; width: auto;">Infus</a>
        <h1>Masuk</h1>
        <p>Login untuk mengelola postingan yang tampil di beranda.</p>
        <livewire:login-component />
        <div class="foot">
            <a href="{{ url('/') }}">&larr; Kembali ke situs</a>
        </div>
    </main>
</body>

</html>
