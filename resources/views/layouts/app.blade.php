<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="transition-colors duration-300 dark:bg-slate-900">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EventKita</title>

    {{-- Splash screen --}}
    <style>
        :root {
            --bg: linear-gradient(to bottom right, #eff6ff, #eef2ff, #ede9fe);
            --s: 1;
        }

        html.dark {
            --bg: linear-gradient(to bottom right, #0f172a, #0f172a, #1e293b);
        }

        #splash,
        #splash * {
            box-sizing: border-box;
        }

        #splash {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: grid;
            place-items: center;
            background: var(--bg);
            color: #1e293b;
            font: 16px/1.5 system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            padding: env(safe-area-inset-top) env(safe-area-inset-right) env(safe-area-inset-bottom) env(safe-area-inset-left);
            transition: opacity .3s ease, visibility .3s;
        }

        html.dark #splash {
            color: #f1f5f9;
        }

        #splash.done {
            opacity: 0;
            visibility: hidden;
        }

        .splash-seen #splash {
            display: none;
        }

        #splash svg {
            width: min(78vmin, 720px);
            height: auto;
            aspect-ratio: 1;
            overflow: visible;
            animation: splash-fadein calc(var(--s) * .15s) ease-out both;
        }

        @keyframes splash-fadein {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        #splash .draw {
            stroke-dasharray: 1;
            stroke-dashoffset: 0;
            fill: none;
            stroke-linecap: round;
        }

        #splash .spoke {
            animation: splash-draw calc(var(--s) * .45s) cubic-bezier(.2, .7, .2, 1) calc(var(--s) * var(--i) * .02s) both;
        }

        #splash .ring {
            animation: splash-draw calc(var(--s) * .5s) cubic-bezier(.2, .7, .2, 1) calc(var(--s) * (.12s + var(--k) * .09s + var(--i) * .012s)) both;
        }

        @keyframes splash-draw {
            from { stroke-dashoffset: 1; }
            to { stroke-dashoffset: 0; }
        }

        #splash .node {
            transform-box: fill-box;
            transform-origin: center;
            animation: splash-pop calc(var(--s) * .3s) cubic-bezier(.3, 1.6, .5, 1) calc(var(--s) * var(--d)) both;
        }

        @keyframes splash-pop {
            from { transform: scale(0); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        #splash .bang {
            transform-box: fill-box;
            transform-origin: center;
            animation: splash-bangin calc(var(--s) * .45s) cubic-bezier(.3, 1.5, .5, 1) calc(var(--s) * .15s) both,
                       splash-beat calc(var(--s) * .45s) ease-in-out calc(var(--s) * .65s) 2;
        }

        @keyframes splash-bangin {
            from { transform: scale(.35); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        @keyframes splash-beat {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.07); }
        }

        #splash .halo {
            animation: splash-halo calc(var(--s) * .45s) ease-in-out calc(var(--s) * .65s) 2,
                       splash-haloin calc(var(--s) * .5s) ease-out calc(var(--s) * .15s) both;
            transform-box: fill-box;
            transform-origin: center;
        }

        @keyframes splash-halo {
            0%, 100% { opacity: .55; }
            50% { opacity: 1; }
        }

        @keyframes splash-haloin {
            from { opacity: 0; }
            to { opacity: .55; }
        }

        #splash .shard {
            transform-box: fill-box;
            transform-origin: center;
            animation: splash-shard calc(var(--s) * .9s) cubic-bezier(.2, .8, .3, 1) calc(var(--s) * var(--d)) both;
        }

        @keyframes splash-shard {
            0% { transform: translate(var(--tx), var(--ty)) scale(.2); opacity: 0; }
            35% { transform: translate(0, 0) scale(1); opacity: 1; }
            100% { transform: translate(var(--ox), var(--oy)) rotate(var(--r)) scale(.9); opacity: .8; }
        }

        @media (prefers-reduced-motion: reduce) {
            #splash svg,
            #splash .spoke,
            #splash .ring,
            #splash .node,
            #splash .bang,
            #splash .halo,
            #splash .shard {
                animation: none !important;
            }
        }
    </style>

    <link rel="icon" href="/favicon/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/favicon/apple-touch-icon.png">
    <link rel="manifest" href="/favicon/site.webmanifest">

    <!-- Terapkan tema sedini mungkin agar tidak terjadi flash -->
    <script>
        (function () {
            if (sessionStorage.getItem('eventkita:splash') === 'done') {
                document.documentElement.classList.add('splash-seen');
            }

            if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            /* ====== Pengaturan ====== */
            const DURATION = 2000;
            const FADE = 300;

            const splash = document.getElementById('splash');

            if (! splash || document.documentElement.classList.contains('splash-seen')) {
                return;
            }

            sessionStorage.setItem('eventkita:splash', 'done');

            const svg = document.getElementById('art');
            document.documentElement.style.setProperty('--s', DURATION / 2000);

            /* Angka acak yang konsisten (supaya tampilan selalu sama) */
            let seed = 7;
            const rnd = () => (seed = (seed * 16807) % 2147483647) / 2147483647;

            const C = 512, SPOKES = 12;
            const pt = (a, r) => [C + Math.cos(a) * r, C + Math.sin(a) * r];
            const f = n => n.toFixed(1);
            const deg = d => d * Math.PI / 180;
            const angles = Array.from({length: SPOKES}, (_, i) => -Math.PI / 2 + i * 2 * Math.PI / SPOKES);
            const rings = [105, 165, 235, 315, 385, 440];

            /* Dua area jaring yang "rusak": kanan-atas dan kiri-bawah */
            const damaged = [deg(-42), deg(138)];
            const inDamage = (a, span = 28) => damaged.some(c => {
                let d = Math.abs(((a - c) * 180 / Math.PI + 540) % 360 - 180);
                return d < span;
            });

            let defs = `
                <defs>
                    <linearGradient id="web" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0" stop-color="#2f6bff"/><stop offset="1" stop-color="#35d3ff"/>
                    </linearGradient>
                    <linearGradient id="bang" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#ff8a3d"/><stop offset="1" stop-color="#ff3b4e"/>
                    </linearGradient>
                    <radialGradient id="halo">
                        <stop offset="0" stop-color="#ff4a3a" stop-opacity=".55"/>
                        <stop offset="1" stop-color="#ff4a3a" stop-opacity="0"/>
                    </radialGradient>
                    <filter id="glow" x="-50%" y="-50%" width="200%" height="200%">
                        <feGaussianBlur stdDeviation="7" result="b"/>
                        <feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge>
                    </filter>
                </defs>`;

            /* Garis jari-jari */
            let spokes = '';
            angles.forEach((a, i) => {
                let R = 440 + (rnd() - .5) * 20;
                if (inDamage(a, 30) && rnd() > .45) R *= .62;
                const [x1, y1] = pt(a, 70), [x2, y2] = pt(a, R);
                spokes += `<path class="draw spoke" pathLength="1" style="--i:${i}" d="M${f(x1)} ${f(y1)}L${f(x2)} ${f(y2)}"/>`;
            });

            /* Lingkaran jaring (melengkung ke dalam) + titik simpul */
            let ringsSvg = '', nodes = '';
            rings.forEach((r, k) => {
                for (let i = 0; i < SPOKES; i++) {
                    const a1 = angles[i], a2 = a1 + 2 * Math.PI / SPOKES, am = (a1 + a2) / 2;
                    if (k >= 2 && inDamage(am) && rnd() > .35) continue;
                    const [x1, y1] = pt(a1, r), [x2, y2] = pt(a2, r), [cx, cy] = pt(am, r * .88);
                    ringsSvg += `<path class="draw ring" pathLength="1" style="--k:${k};--i:${i}" d="M${f(x1)} ${f(y1)}Q${f(cx)} ${f(cy)} ${f(x2)} ${f(y2)}"/>`;
                }
                angles.forEach((a, i) => {
                    if (inDamage(a, 24) && k >= 2) return;
                    const show = (k === 5 && i % 2 === 0) || (k === 4 && i % 3 === 1) || (k === 2 && i % 4 === 0) || (k === 3 && rnd() > .8);
                    if (! show) return;
                    const [x, y] = pt(a, r);
                    const big = k >= 4;
                    nodes += `<circle class="node" style="--d:${(.55 + k * .05 + rnd() * .2).toFixed(2)}s" cx="${f(x)}" cy="${f(y)}" r="${big ? 11 : 8}" fill="#4fe0ff"/>`;
                });
            });

            /* Serpihan merah */
            let shards = '';
            damaged.forEach(c => {
                for (let n = 0; n < 40; n++) {
                    const a = c + (rnd() - .5) * deg(64);
                    const r = 190 + Math.pow(rnd(), .8) * 250;
                    const [x, y] = pt(a, r);
                    const size = 7 + rnd() * 15;
                    const col = ['#ff4d3d', '#ff7a33', '#e8303c', '#ff5a3d'][Math.floor(rnd() * 4)];
                    const tx = -Math.cos(a) * 70, ty = -Math.sin(a) * 70;
                    const ox = Math.cos(a) * (10 + rnd() * 26), oy = Math.sin(a) * (10 + rnd() * 26);
                    const sliver = rnd() > .82;
                    const w = sliver ? size * 1.8 : size, h = sliver ? size * .35 : size * (.7 + rnd() * .5);
                    shards += `<rect class="shard" style="--d:${(.7 + rnd() * .3).toFixed(2)}s;--tx:${f(tx)}px;--ty:${f(ty)}px;--ox:${f(ox)}px;--oy:${f(oy)}px;--r:${f((rnd() - .5) * 80)}deg"
                        x="${f(x - w / 2)}" y="${f(y - h / 2)}" width="${f(w)}" height="${f(h)}" fill="${col}" ${sliver ? `transform="rotate(${f(rnd() * 180)} ${f(x)} ${f(y)})"` : ''}/>`;
                }
            });

            /* Tanda seru */
            const bang = `
                <circle class="halo" cx="512" cy="512" r="190" fill="url(#halo)"/>
                <g class="bang" filter="url(#glow)">
                    <path d="M476 402Q476 368 512 368Q548 368 548 402L535 558Q533 584 512 584Q491 584 489 558Z" fill="url(#bang)"/>
                    <circle cx="512" cy="629" r="31" fill="url(#bang)"/>
                </g>`;

            svg.innerHTML = defs +
                `<g stroke="url(#web)" stroke-width="7" filter="url(#glow)">${spokes}${ringsSvg}</g>` +
                `<g filter="url(#glow)">${nodes}</g>` + shards + bang;

            /* ====== Selesai: pudar lalu lepas dari halaman ====== */
            const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
            const total = reduce ? 700 : DURATION;
            let finished = false;
            const finish = () => {
                if (finished) return;
                finished = true;
                splash.classList.add('done');
                setTimeout(() => {
                    splash.remove();
                    window.dispatchEvent(new Event('splash:done'));
                }, FADE);
            };
            setTimeout(finish, total - FADE);
            splash.addEventListener('click', finish);
        });
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative bg-gradient-to-br from-blue-50 via-indigo-50 to-violet-100 dark:from-slate-900 dark:via-slate-900 dark:to-slate-800 font-sans text-slate-800 dark:text-slate-100 antialiased min-h-screen flex flex-col transition-colors duration-300">

    <div id="splash" role="img" aria-label="Memuat">
        <svg id="art" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"></svg>
    </div>

    <!-- Pola background dekoratif -->
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 bg-grid-pattern"></div>

    <!-- Navbar -->
    <nav class="sticky top-0 z-50 w-full bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl border-b border-slate-200/70 dark:border-slate-700/60 shadow-[0_6px_24px_-16px_rgba(79,70,229,0.45)] transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center gap-2.5">
                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 via-violet-500 to-purple-600 text-white flex items-center justify-center rounded-xl font-extrabold text-lg shadow-lg shadow-indigo-500/30">
                        EK
                    </div>
                    <a href="/" class="text-xl font-extrabold tracking-tight bg-gradient-to-r from-indigo-600 to-purple-600 dark:from-indigo-400 dark:to-purple-400 bg-clip-text text-transparent">EventKita</a>
                </div>

                <!-- Menu -->
                <div class="flex items-center gap-2 sm:gap-4 text-sm font-medium text-slate-600 dark:text-slate-300">
                    <a href="/" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors hidden sm:block">Home</a>
                    <a href="/#upcoming" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors hidden sm:block">Events</a>

                    @auth
                        <a href="{{ route('user.dashboard') }}" class="text-indigo-600 dark:text-indigo-400 font-semibold hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-slate-500 dark:text-slate-400 hover:text-red-500 dark:hover:text-red-400 transition-colors">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-slate-700 dark:text-slate-200 font-semibold hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Log in</a>
                        <a href="{{ route('register') }}" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-5 py-2.5 rounded-xl font-semibold shadow-lg shadow-indigo-500/30 hover:shadow-xl hover:shadow-indigo-500/40 hover:-translate-y-0.5 transition-all duration-200">
                            Register
                        </a>
                    @endauth

                    <!-- Toggle Dark Mode -->
                    <button id="theme-toggle" type="button" aria-label="Toggle dark mode"
                        class="inline-flex items-center justify-center w-10 h-10 rounded-xl border border-slate-200 bg-white text-slate-600 hover:text-indigo-600 hover:border-indigo-300 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700 dark:hover:text-amber-300 dark:hover:border-amber-400/50 shadow-sm transition-all duration-200">
                        <!-- Ikon Bulan (tampil di light mode) -->
                        <svg class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                        </svg>
                        <!-- Ikon Matahari (tampil di dark mode) -->
                        <svg class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="relative z-10 flex-grow w-full">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="relative z-10 bg-slate-900 dark:bg-slate-950 mt-auto w-full border-t border-slate-800 transition-colors duration-300">
        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 bg-gradient-to-br from-indigo-500 to-purple-600 text-white flex items-center justify-center rounded-lg font-bold text-sm shadow-lg shadow-indigo-500/30">
                    EK
                </div>
                <span class="text-white font-bold tracking-tight">EventKita</span>
            </div>
            <p class="text-slate-400 text-sm">&copy; 2026 EventKita. All rights reserved.</p>
            <div class="flex gap-6 text-slate-400 text-sm">
                <a href="#" class="hover:text-indigo-400 transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-indigo-400 transition-colors">Terms of Service</a>
            </div>
        </div>
    </footer>
</body>
</html>
