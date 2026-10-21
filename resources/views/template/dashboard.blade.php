<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex">
    <title>Infus - Dashboard Postingan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" href="/assets/img/logo.png" type="image/x-icon">
    <link
        href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Instrument+Sans:wght@400;500;600&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg: #eef0f6;
            --surface: #ffffff;
            --ink: #0e1330;
            --muted: #5d6480;
            --line: #dadeea;
            --ok: #0b8f6a;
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
                --ok: #3dd6a8;
                --bad: #ff6b7a;
                --shadow: 0 1px 2px rgba(0, 0, 0, .4), 0 16px 40px -16px rgba(0, 0, 0, .7);
            }
        }

        body {
            font-family: "Instrument Sans", system-ui, -apple-system, "Segoe UI", sans-serif;
            background: var(--bg);
            color: var(--ink);
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
        }

        .p-youtube {
            --c: var(--yt);
        }

        .p-instagram {
            --c: var(--ig);
        }

        .p-tiktok {
            --c: var(--tt);
        }

        .p-facebook {
            --c: var(--fb);
        }

        .dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: var(--c, var(--muted));
            flex: none;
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

        /* ================= Brand ================= */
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
        }

        .brand-mark {
            width: 20px;
            height: 20px;
            border-radius: 6px;
            background: conic-gradient(var(--yt) 0 25%, var(--ig) 0 50%, var(--tt) 0 75%, var(--fb) 0);
            transform: rotate(12deg);
        }

        /* ================= Shell ================= */
        .side {
            display: none;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 30;
            padding-top: var(--safe-t);
            background: color-mix(in srgb, var(--bg) 80%, transparent);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--line);
        }

        .topbar-in {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: .8rem 12px;
        }

        .dash-main {
            padding: 1.25rem 12px calc(104px + var(--safe-b));
        }

        .wrap {
            max-width: 1080px;
            margin: 0 auto;
        }

        .tabbar {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 40;
            display: grid;
            grid-template-columns: 1fr 76px 1fr;
            align-items: center;
            padding: 0 .5rem var(--safe-b);
            height: calc(64px + var(--safe-b));
            background: color-mix(in srgb, var(--surface) 90%, transparent);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-top: 1px solid var(--line);
        }

        .tab {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: .15rem;
            padding: .4rem;
            color: var(--muted);
            text-decoration: none;
            font-size: .72rem;
            font-weight: 600;
        }

        .tab.on {
            color: var(--ink);
        }

        .fab {
            width: 56px;
            height: 56px;
            margin: -26px auto 0;
            border-radius: 18px;
            border: 3px solid transparent;
            background:
                linear-gradient(var(--ink), var(--ink)) padding-box,
                conic-gradient(var(--yt), var(--ig), var(--tt), var(--fb), var(--yt)) border-box;
            color: var(--bg);
            display: grid;
            place-items: center;
            cursor: pointer;
            box-shadow: 0 10px 24px -8px rgba(14, 19, 48, .5);
            transition: transform .15s;
        }

        .fab:active {
            transform: scale(.94);
        }

        .fab svg.i {
            width: 24px;
            height: 24px;
            stroke-width: 2.4;
        }

        .tab:focus-visible,
        .fab:focus-visible,
        .nav-i:focus-visible {
            outline: 2px solid var(--fb);
            outline-offset: 2px;
        }

        @media (min-width: 992px) {
            .side {
                display: flex;
                flex-direction: column;
                position: fixed;
                inset: 0 auto 0 0;
                width: 248px;
                padding: 1.5rem 1rem;
                background: var(--surface);
                border-right: 1px solid var(--line);
                z-index: 20;
            }

            .topbar,
            .tabbar {
                display: none;
            }

            .dash-main {
                margin-left: 248px;
                padding: 2.5rem 2.5rem 4rem;
            }
        }

        .side .brand {
            padding: 0 .5rem 1.75rem;
        }

        .nav-i {
            display: flex;
            align-items: center;
            gap: .7rem;
            padding: .7rem .8rem;
            border-radius: 12px;
            color: var(--muted);
            text-decoration: none;
            font-weight: 600;
            font-size: .95rem;
            margin-bottom: .2rem;
            transition: background-color .15s, color .15s;
        }

        .nav-i:hover {
            color: var(--ink);
            background: color-mix(in srgb, var(--ink) 5%, transparent);
        }

        .nav-i.on {
            color: var(--ink);
            background: color-mix(in srgb, var(--fb) 12%, transparent);
        }

        .nav-i.on svg.i {
            color: var(--fb);
        }

        .side-foot {
            margin-top: auto;
            display: flex;
            align-items: center;
            gap: .7rem;
            padding: .8rem .6rem 0;
            border-top: 1px solid var(--line);
            font-size: .9rem;
            font-weight: 600;
        }

        .avatar {
            width: 34px;
            height: 34px;
            border-radius: 11px;
            display: grid;
            place-items: center;
            background: conic-gradient(var(--yt) 0 25%, var(--ig) 0 50%, var(--tt) 0 75%, var(--fb) 0);
            color: #fff;
            font-family: var(--display);
            font-weight: 800;
        }

        /* ================= Page head ================= */
        .page-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem;
        }

        .page-head h1 {
            font-family: var(--display);
            font-size: clamp(2rem, 6vw, 3rem);
            font-weight: 800;
            letter-spacing: -.045em;
            line-height: 1;
            margin: 0 0 .5rem;
        }

        .page-head p {
            margin: 0;
            color: var(--muted);
        }

        .btn-main {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .55rem;
            min-height: 46px;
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
            transform: scale(.97);
        }

        .btn-main:disabled {
            opacity: .6;
            cursor: progress;
        }

        .btn-main:focus-visible,
        .btn-ghost:focus-visible {
            outline: 2px solid var(--fb);
            outline-offset: 2px;
        }

        .btn-ghost {
            min-height: 46px;
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: .75rem 1.2rem;
            background: var(--surface);
            color: var(--ink);
            font: inherit;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-ghost:hover {
            border-color: var(--ink);
        }

        @media (max-width: 991.98px) {
            .btn-add {
                display: none;
            }
        }

        /* ================= Stat (juga berfungsi sebagai filter) ================= */
        .stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: .75rem;
            margin: 1.5rem 0;
        }

        .stat.total {
            grid-column: 1 / -1;
        }

        @media (min-width: 768px) {
            .stats {
                grid-template-columns: repeat(5, 1fr);
            }

            .stat.total {
                grid-column: auto;
            }
        }

        .stat {
            --c: var(--ink);
            text-align: left;
            font: inherit;
            color: inherit;
            cursor: pointer;
            background: var(--surface);
            border: 1px solid var(--line);
            border-left: 4px solid var(--c);
            border-radius: 16px;
            padding: .85rem 1rem;
            box-shadow: var(--shadow);
            transition: background-color .15s, border-color .15s;
        }

        .stat:hover {
            border-color: var(--c);
        }

        .stat.on {
            background: color-mix(in srgb, var(--c) 12%, var(--surface));
            border-color: var(--c);
        }

        .stat:focus-visible {
            outline: 2px solid var(--fb);
            outline-offset: 2px;
        }

        .stat span {
            display: flex;
            align-items: center;
            gap: .5rem;
            color: var(--muted);
            font-size: .85rem;
            font-weight: 500;
        }

        .stat strong {
            display: block;
            font-family: var(--display);
            font-size: 1.9rem;
            font-weight: 800;
            letter-spacing: -.04em;
            line-height: 1.1;
            margin-top: .15rem;
        }

        /* ================= Panel daftar ================= */
        .panel {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 20px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: .6rem;
            padding: .9rem;
            border-bottom: 1px solid var(--line);
        }

        .search {
            position: relative;
            flex: 1 1 220px;
        }

        .search svg.i {
            position: absolute;
            left: .9rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            width: 18px;
            height: 18px;
        }

        .search .input {
            padding-left: 2.6rem;
        }

        .toolbar select.input {
            flex: 1 1 200px;
            width: auto;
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
            /* mencegah zoom otomatis di iOS */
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

        .items {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .item {
            display: grid;
            grid-template-columns: 132px 1fr 110px 44px;
            align-items: center;
            gap: 1rem;
            padding: .9rem 1rem;
            border-bottom: 1px solid var(--line);
        }

        .item:last-child {
            border-bottom: 0;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            justify-self: start;
            padding: .3rem .75rem;
            border-radius: 99px;
            font-size: .82rem;
            font-weight: 600;
            background: color-mix(in srgb, var(--c) 14%, transparent);
        }

        .item-main {
            min-width: 0;
            line-height: 1.35;
        }

        .item-main strong {
            display: block;
            font-weight: 600;
        }

        .item-main a {
            display: block;
            color: var(--muted);
            font-size: .85rem;
            text-decoration: none;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .item-main a:hover {
            color: var(--fb);
            text-decoration: underline;
        }

        .item-date {
            color: var(--muted);
            font-size: .85rem;
        }

        .btn-del {
            width: 44px;
            height: 44px;
            border: 0;
            border-radius: 12px;
            background: transparent;
            color: var(--muted);
            display: grid;
            place-items: center;
            cursor: pointer;
            transition: background-color .15s, color .15s;
        }

        .btn-del:hover {
            background: color-mix(in srgb, var(--bad) 12%, transparent);
            color: var(--bad);
        }

        .btn-del:focus-visible {
            outline: 2px solid var(--fb);
            outline-offset: 2px;
        }

        @media (max-width: 767.98px) {
            .item {
                grid-template-columns: 1fr auto;
                grid-template-areas: "pill del" "main main" "date date";
                gap: .5rem .75rem;
                padding: 1rem;
            }

            .item .pill {
                grid-area: pill;
            }

            .item .btn-del {
                grid-area: del;
                margin: -.4rem -.4rem 0 0;
            }

            .item .item-main {
                grid-area: main;
            }

            .item .item-date {
                grid-area: date;
                font-size: .8rem;
            }
        }

        .empty {
            padding: 3rem 1.25rem;
            text-align: center;
            color: var(--muted);
        }

        .empty strong {
            display: block;
            font-family: var(--display);
            font-size: 1.2rem;
            color: var(--ink);
            margin-bottom: .35rem;
        }

        .pager {
            padding: .9rem;
            border-top: 1px solid var(--line);
        }

        .pager:empty,
        .pager nav:empty {
            display: none;
        }

        .pager .pagination {
            margin: 0;
            flex-wrap: wrap;
        }

        /* ================= Toast ================= */
        .toast {
            position: fixed;
            left: 50%;
            bottom: calc(88px + var(--safe-b));
            z-index: 120;
            background: var(--ink);
            color: var(--bg);
            padding: .8rem 1.2rem;
            border-radius: 14px;
            font-weight: 500;
            box-shadow: var(--shadow);
            pointer-events: none;
            animation: toast 4s ease forwards;
        }

        @media (min-width: 992px) {
            .toast {
                bottom: 2rem;
            }
        }

        @keyframes toast {
            0% {
                opacity: 0;
                transform: translate(-50%, 12px);
            }

            8% {
                opacity: 1;
                transform: translate(-50%, 0);
            }

            85% {
                opacity: 1;
                transform: translate(-50%, 0);
            }

            100% {
                opacity: 0;
                transform: translate(-50%, 0);
                visibility: hidden;
            }
        }

        [x-cloak] {
            display: none !important;
        }

        .pane {
            display: grid;
            gap: 1.15rem;
        }

        .sheet-wrap {
            position: fixed;
            inset: 0;
            z-index: 100;
        }

        .sheet-back {
            position: absolute;
            inset: 0;
            background: rgba(8, 10, 28, .5);
            animation: fade .2s ease-out;
        }

        .sheet {
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            width: min(480px, 100%);
            display: flex;
            flex-direction: column;
            background: var(--surface);
            border-left: 1px solid var(--line);
            animation: in-x .26s cubic-bezier(.2, .8, .2, 1);
        }

        .sheet-grab {
            display: none;
        }

        .sheet-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.25rem 1.25rem .75rem;
        }

        .sheet-head h2 {
            font-family: var(--display);
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -.03em;
            margin: 0;
        }

        .x {
            width: 44px;
            height: 44px;
            border: 0;
            border-radius: 12px;
            background: transparent;
            color: var(--muted);
            display: grid;
            place-items: center;
            cursor: pointer;
        }

        .x:hover {
            background: color-mix(in srgb, var(--ink) 7%, transparent);
            color: var(--ink);
        }

        .x:focus-visible {
            outline: 2px solid var(--fb);
            outline-offset: 2px;
        }

        .sheet>.seg {
            margin: 0 1.25rem .5rem;
        }

        .sheet-form {
            display: flex;
            flex-direction: column;
            flex: 1;
            min-height: 0;
        }

        .sheet-body {
            flex: 1;
            overflow-y: auto;
            overscroll-behavior: contain;
            padding: .75rem 1.25rem 1rem;
            display: grid;
            gap: 1.15rem;
            align-content: start;
        }

        .sheet-foot {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: .6rem;
            padding: .9rem 1.25rem calc(.9rem + var(--safe-b));
            border-top: 1px solid var(--line);
            background: var(--surface);
        }

        @keyframes fade {
            from {
                opacity: 0;
            }
        }

        @keyframes in-x {
            from {
                transform: translateX(100%);
            }
        }

        @keyframes in-y {
            from {
                transform: translateY(100%);
            }
        }

        @media (max-width: 767.98px) {
            .sheet {
                top: auto;
                left: 0;
                right: 0;
                width: auto;
                max-height: 92vh;
                max-height: 92dvh;
                border-left: 0;
                border-radius: 24px 24px 0 0;
                animation-name: in-y;
            }

            .sheet-grab {
                display: block;
                width: 40px;
                height: 4px;
                border-radius: 99px;
                background: var(--line);
                margin: .6rem auto 0;
            }

            .sheet-head {
                padding-top: .6rem;
            }
        }

        /* ================= Form ================= */
        fieldset.field {
            border: 0;
            padding: 0;
            margin: 0;
            min-width: 0;
        }

        .field>label,
        .field>legend {
            display: block;
            float: none;
            width: auto;
            font-size: .9rem;
            font-weight: 600;
            margin-bottom: .45rem;
        }

        .hint {
            color: var(--muted);
            font-size: .82rem;
            margin: .4rem 0 0;
        }

        .err {
            color: var(--bad);
            font-size: .85rem;
            margin: .4rem 0 0;
        }

        .plat-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: .5rem;
        }

        @media (min-width: 420px) {
            .plat-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        .plat {
            position: relative;
            display: block;
            cursor: pointer;
        }

        .plat input {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
        }

        .plat .tile {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .45rem;
            min-height: 46px;
            padding: .5rem .4rem;
            border: 1.5px solid var(--line);
            border-radius: 14px;
            background: var(--bg);
            font-size: .85rem;
            font-weight: 600;
            transition: border-color .15s, background-color .15s;
        }

        .plat:hover .tile {
            border-color: var(--c);
        }

        .plat:has(input:checked) .tile {
            border-color: var(--c);
            background: color-mix(in srgb, var(--c) 14%, var(--surface));
        }

        .plat:has(input:focus-visible) .tile {
            outline: 2px solid var(--fb);
            outline-offset: 2px;
        }

        .seg {
            display: grid;
            grid-auto-flow: column;
            grid-auto-columns: 1fr;
            gap: 4px;
            padding: 4px;
            border-radius: 14px;
            background: color-mix(in srgb, var(--ink) 7%, transparent);
        }

        .seg>button,
        .seg>label {
            position: relative;
            display: grid;
            place-items: center;
            min-height: 40px;
            margin: 0;
            border: 0;
            border-radius: 10px;
            background: transparent;
            color: var(--muted);
            font: inherit;
            font-size: .9rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color .15s, color .15s;
        }

        .seg>.on,
        .seg>label:has(input:checked) {
            background: var(--surface);
            color: var(--ink);
            box-shadow: 0 1px 3px rgba(14, 19, 48, .18);
        }

        .seg>label input {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
        }

        .seg>label:has(input:focus-visible),
        .seg>button:focus-visible {
            outline: 2px solid var(--fb);
            outline-offset: 1px;
        }

        .detect {
            display: flex;
            align-items: center;
            gap: .5rem;
            margin: .5rem 0 0;
            font-size: .85rem;
            font-weight: 500;
        }

        .detect.ok {
            color: var(--ok);
        }

        .detect.bad {
            color: var(--bad);
        }

        .drop {
            position: relative;
            display: grid;
            justify-items: center;
            gap: .35rem;
            padding: 2rem 1rem;
            text-align: center;
            border: 1.5px dashed var(--line);
            border-radius: 18px;
            background: var(--bg);
            color: var(--muted);
            transition: border-color .15s, background-color .15s;
        }

        .drop:hover,
        .drop:has(input:focus-visible) {
            border-color: var(--fb);
            background: color-mix(in srgb, var(--fb) 7%, var(--bg));
        }

        .drop svg.i {
            width: 28px;
            height: 28px;
            color: var(--fb);
        }

        .drop strong {
            color: var(--ink);
            word-break: break-all;
        }

        .drop input {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .format {
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: .9rem 1rem;
            font-size: .88rem;
            color: var(--muted);
            line-height: 1.5;
        }

        .format code {
            color: var(--ink);
            font-size: .85em;
        }

        .format a {
            color: var(--fb);
            font-weight: 600;
        }

        @media (prefers-reduced-motion: reduce) {

            .sheet,
            .sheet-back {
                animation: none !important;
            }

            .stat,
            .btn-main,
            .fab,
            .nav-i {
                transition: none !important;
            }
        }

        .stats.stats-3 {
            grid-template-columns: repeat(3, 1fr);
        }

        .stats.stats-3 .stat.total {
            grid-column: auto;
        }

        @media (max-width: 575.98px) {
            .stats.stats-3 {
                grid-template-columns: 1fr 1fr;
            }

            .stats.stats-3 .stat.total {
                grid-column: 1 / -1;
            }
        }
    </style>
    @livewireStyles
</head>

<body>

    {{-- Sidebar (desktop) --}}
    <aside class="side">
        <a class="brand" href="{{ url('/dashboard/home') }}">
            <img src="{{ asset('/assets/img/logo.png') }}" alt="Logo Infus Informasi"
                style="height: 50px; width: auto;">Dashboard</a>
        <nav aria-label="Navigasi utama">
            <a class="nav-i {{ request()->is('dashboard/home*') ? 'on' : '' }}" href="{{ url('/dashboard/home') }}">
                @if (auth()->user()?->hasRole('admin'))
                    <svg class="i" viewBox="0 0 24 24">
                        <path
                            d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                    Pengguna
                @else
                    <svg class="i" viewBox="0 0 24 24">
                        <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                    </svg>
                    Postingan
                @endif
            </a>

            @if (auth()->user()?->hasRole('poster'))
                <a class="nav-i {{ request()->is('dashboard/social-account*') ? 'on' : '' }}"
                    href="{{ url('/dashboard/social-account') }}">
                    <svg class="i" viewBox="0 0 24 24">
                        <path
                            d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
                    </svg>
                    Social Account
                </a>
            @endif
            <a class="nav-i" href="{{ url('/') }}" target="_blank" rel="noopener">
                <svg class="i" viewBox="0 0 24 24">
                    <path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5" />
                </svg>
                Lihat situs
            </a>
        </nav>
        <div class="side-foot" style="display:flex;align-items:center;gap:10px;">
            <span class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
            <span>{{ auth()->user()->name ?? 'Admin' }}</span>

            <form method="POST" action="{{ route('logout') }}" style="margin-left:auto;">
                @csrf
                <button type="submit" title="Keluar" aria-label="Keluar"
                    style="display:grid;place-items:center;width:32px;height:32px;border:0;border-radius:8px;background:transparent;color:inherit;cursor:pointer;"
                    onmouseover="this.style.background='rgba(0,0,0,.06)'"
                    onmouseout="this.style.background='transparent'">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9" />
                    </svg>
                </button>
            </form>
        </div>
    </aside>

    {{-- Top bar (HP) --}}
    <header class="topbar">
        <div class="topbar-in">
            <a class="brand" href="{{ url('/dashboard') }}">
                <img src="{{ asset('/assets/img/logo.png') }}" alt="Logo Infus Informasi"
                    style="height: 50px; width: auto;">
                </span>Infus</a>
        </div>
    </header>

    <main class="dash-main">
        <div class="wrap">
            @yield('content')
        </div>
    </main>

    {{-- Tab bar (HP) --}}
    <nav class="tabbar" aria-label="Navigasi utama">
        <a class="nav-i on" href="{{ url('/dashboard/home') }}">
            @if (auth()->user()?->hasRole('admin'))
                <svg class="i" viewBox="0 0 24 24">
                    <path
                        d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
                Pengguna
            @else
                <svg class="i" viewBox="0 0 24 24">
                    <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                </svg>
                Postingan
            @endif
        </a>
        <button class="fab" type="button" onclick="Livewire.dispatch('buka-form')" aria-label="Tambah postingan">
            <svg class="i" viewBox="0 0 24 24">
                <path d="M12 5v14M5 12h14" />
            </svg>
        </button>
        <a class="tab" href="{{ url('/') }}" target="_blank" rel="noopener">
            <svg class="i" viewBox="0 0 24 24">
                <path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5" />
            </svg>
            Lihat situs
        </a>
    </nav>

    @livewireScripts
</body>

</html>
