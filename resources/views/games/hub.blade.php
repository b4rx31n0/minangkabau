<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Game Budaya Minang — ProtoDev</title>
    <meta name="theme-color" content="#2A2940">
    <link rel="icon" href="/icons/icon-192.png" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:opsz,wght@6..144,400..800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,300..700,0..1,0" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html, body { min-height: 100%; overflow-x: hidden; overflow-y: auto; }
        body { background: #1a1928; }
        .game-hub-bg {
            background:
                radial-gradient(ellipse at top, color-mix(in srgb, var(--c-accent-a) 14%, transparent), transparent 42%),
                radial-gradient(ellipse at bottom right, rgba(216,168,107,0.10), transparent 35%),
                linear-gradient(180deg, #1a1928 0%, #2a2940 48%, #2e2838 100%);
        }
        .game-card {
            background: var(--c-surface);
            border: 3px solid var(--c-border);
            border-radius: 16px;
            box-shadow: 0 0 0 2px var(--c-ring) inset, 0 5px 0 0 var(--c-shadow);
            transition: transform 160ms ease, box-shadow 160ms ease, background-color 160ms ease;
        }
        .game-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 0 2px var(--c-ring) inset, 0 8px 0 0 var(--c-shadow);
            background: var(--c-surface-hover);
        }
        .game-card:active {
            transform: translateY(2px);
            box-shadow: 0 0 0 2px var(--c-ring) inset, 0 2px 0 0 var(--c-shadow);
        }
        .game-card.is-soon { opacity: 0.92; }
        @keyframes hub-rise { from { opacity:0; transform: translateY(14px);} to { opacity:1; transform: translateY(0);} }
        .hub-rise { animation: hub-rise .45s cubic-bezier(.1,1,0,1) both; }
        .hub-delay-1 { animation-delay: .04s; }
        .hub-delay-2 { animation-delay: .09s; }
        .hub-delay-3 { animation-delay: .14s; }
        .hub-delay-4 { animation-delay: .19s; }
        .hub-delay-5 { animation-delay: .24s; }
        .hub-delay-6 { animation-delay: .29s; }
        .hub-delay-7 { animation-delay: .34s; }
    </style>
</head>
<body class="game-hub-bg min-h-screen text-[var(--c-ink)]">
    @php
        $readyCount = $games->where('status', 'ready')->count();
        $totalBest = collect($bestScores)->sum();
    @endphp

    <div class="mx-auto max-w-7xl px-4 py-5 md:px-6 md:py-8">
        {{-- Top nav --}}
        <nav class="mb-8 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('landing') }}" class="flex items-center gap-3">
                <div class="accent-gradient grid h-11 w-11 place-items-center rounded-[14px] border-2 border-[#555473] shadow-[0_3px_0_0_#555473]">
                    <span class="icon icon-fill text-[22px] text-[#232235]">diversity_2</span>
                </div>
                <div>
                    <p class="text-sm font-extrabold tracking-wide text-white/95">ProtoDev</p>
                    <p class="text-[11px] font-semibold text-white/55">Minangkabau Learning</p>
                </div>
            </a>
            <div class="flex items-center gap-2">
                <a href="{{ route('landing') }}" class="keycap-btn inline-flex items-center gap-2 px-4 py-2 text-sm font-bold !bg-[#2d2c42] !text-white/90 !border-[#555473]" style="box-shadow:0 3px 0 0 #3a395f;">
                    <span class="icon text-[18px]">home</span><span class="hidden sm:inline">Beranda</span>
                </a>
                <a href="{{ route('desktop') }}" class="keycap-btn accent-gradient inline-flex items-center gap-2 px-4 py-2 text-sm font-extrabold !text-[#232235]">
                    <span class="icon text-[18px]">desktop_windows</span>Masuk Desktop
                </a>
            </div>
        </nav>

        {{-- Hero --}}
        <section class="mb-8 grid gap-5 lg:grid-cols-[1fr_auto] lg:items-end">
            <div class="hub-rise">
                <p class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-[11px] font-extrabold uppercase tracking-[0.2em] text-white/80 backdrop-blur">
                    <span class="h-2 w-2 rounded-full" style="background:var(--c-accent-a)"></span> Bermain sambil belajar
                </p>
                <h1 class="mt-4 text-4xl font-black leading-tight text-white md:text-5xl">
                    Game Budaya
                    <span class="block" style="background:linear-gradient(90deg,var(--c-accent-a),#FFB74D,var(--c-accent-b));-webkit-background-clip:text;background-clip:text;color:transparent;">Minangkabau</span>
                </h1>
                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-white/72 md:text-base">
                    Tujuh mini game untuk mengenal pepatah, sejarah, bahasa, peta, musik talempong, dan kaba Minangkabau. Mainkan, kumpulkan skor, dan pelajari nilainya.
                </p>
            </div>

            <div class="hub-rise hub-delay-1 grid grid-cols-3 gap-3 sm:max-w-md">
                <div class="rounded-[14px] border border-white/10 bg-white/[0.06] p-4 backdrop-blur">
                    <p class="text-2xl font-black" style="color:var(--c-accent-a)">{{ $games->count() }}</p>
                    <p class="mt-1 text-[11px] font-semibold text-white/65">Game</p>
                </div>
                <div class="rounded-[14px] border border-white/10 bg-white/[0.06] p-4 backdrop-blur">
                    <p class="text-2xl font-black" style="color:#7FE8D8">{{ $readyCount }}</p>
                    <p class="mt-1 text-[11px] font-semibold text-white/65">Siap main</p>
                </div>
                <div class="rounded-[14px] border border-white/10 bg-white/[0.06] p-4 backdrop-blur">
                    <p class="text-2xl font-black" style="color:#FFB74D">{{ $totalBest }}</p>
                    <p class="mt-1 text-[11px] font-semibold text-white/65">Total skor terbaik</p>
                </div>
            </div>
        </section>

        {{-- Game grid --}}
        <section>
            <div class="mb-4 flex items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.18em] text-white/55">Pilih permainan</p>
                    <h2 class="mt-1 text-xl font-black text-white">Koleksi Mini Game</h2>
                </div>
                <span class="chip px-3 py-1.5 text-[11px] font-bold">{{ $readyCount }}/{{ $games->count() }} siap</span>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach($games as $i => $game)
                    @php
                        $isReady = ($game['status'] ?? 'soon') === 'ready';
                        $best = (int) ($bestScores[$game['slug']] ?? 0);
                        $accent = $game['accent'] ?? '#D8A86B';
                        $delayClass = 'hub-delay-' . min($i + 2, 7);
                    @endphp
                    <a href="{{ route('game.' . $game['slug']) }}" class="game-card hub-rise {{ $delayClass }} {{ $isReady ? '' : 'is-soon' }} group block p-4 md:p-5" style="--card-accent: {{ $accent }};">
                        <div class="flex items-start justify-between gap-3">
                            <div class="grid h-14 w-14 shrink-0 place-items-center rounded-[16px] border-2 border-[#555473] shadow-[0_3px_0_0_#555473] transition-transform duration-200 group-hover:-rotate-3 group-hover:scale-[1.03]"
                                 style="background: linear-gradient(135deg, {{ $accent }}, color-mix(in srgb, {{ $accent }} 55%, #555473));">
                                <span class="icon icon-fill text-[28px] text-[#232235]">{{ $game['icon'] }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                @if(!$isReady)
                                    <span class="inline-flex items-center gap-1 rounded-full border-2 border-[#555473]/25 bg-[#555473]/10 px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wide" style="color:var(--c-ink-sub)">
                                        <span class="icon text-[13px]">schedule</span>Segera Hadir
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full border-2 px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wide" style="border-color: color-mix(in srgb, {{ $accent }} 45%, #555473); color: #5a6a3a; background: color-mix(in srgb, {{ $accent }} 16%, white);">
                                        <span class="icon text-[13px]">play_circle</span>Siap main
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="mt-4">
                            <p class="text-[10px] font-extrabold uppercase tracking-[0.16em]" style="color:var(--c-ink-sub)">Game {{ $i + 1 }}</p>
                            <h3 class="mt-1 text-lg font-black tracking-tight" style="color:var(--c-ink)">{{ $game['title'] }}</h3>
                            <p class="mt-2 text-sm font-semibold leading-relaxed" style="color:var(--c-ink-sub)">{{ $game['description'] }}</p>
                        </div>

                        <div class="mt-4 flex flex-wrap items-center gap-2">
                            <span class="chip inline-flex items-center gap-1 px-2.5 py-1 text-[10px] font-bold">
                                <span class="icon text-[13px]">signal_cellular_alt</span>{{ $game['difficulty'] }}
                            </span>
                            <span class="chip inline-flex items-center gap-1 px-2.5 py-1 text-[10px] font-bold">
                                <span class="icon text-[13px]">emoji_events</span>Terbaik: {{ $best }}
                            </span>
                        </div>

                        <div class="mt-4 flex items-center justify-between gap-2 border-t-2 pt-3" style="border-color:var(--c-divider)">
                            <span class="text-xs font-extrabold" style="color:var(--c-ink-sub)">{{ $isReady ? 'Mainkan sekarang' : 'Lihat detail' }}</span>
                            <span class="grid h-8 w-8 place-items-center rounded-[8px] border-2 border-[#555473] bg-[var(--c-surface)] shadow-[0_2px_0_0_var(--c-shadow)] transition-transform group-hover:translate-x-0.5">
                                <span class="icon text-[18px]">arrow_forward</span>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- Mini score board --}}
        <section class="mt-8 hub-rise hub-delay-7">
            <div class="rounded-[16px] border-2 border-white/10 bg-white/[0.06] p-4 backdrop-blur md:p-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="grid h-10 w-10 place-items-center rounded-[10px] border border-white/15 bg-white/10">
                            <span class="icon icon-fill text-[20px]" style="color:#FFB74D">leaderboard</span>
                        </span>
                        <div>
                            <p class="text-sm font-extrabold text-white">Papan Skor Kamu</p>
                            <p class="text-[11px] font-semibold text-white/60">Skor terbaik tersimpan di perangkat/akun ini.</p>
                        </div>
                    </div>
                    <a href="{{ route('desktop') }}" class="text-xs font-bold text-white/70 underline decoration-white/20 underline-offset-2 hover:text-white">Kembali ke Desktop</a>
                </div>
                <div class="mt-4 grid gap-2 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($games->take(4) as $g)
                        <div class="flex items-center gap-3 rounded-[10px] border border-white/10 bg-black/10 px-3 py-2.5">
                            <span class="icon text-[18px]" style="color:{{ $g['accent'] ?? '#D8A86B' }}">{{ $g['icon'] }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-bold text-white/85">{{ $g['title'] }}</p>
                                <p class="text-[10px] font-semibold text-white/50">Terbaik: {{ (int) ($bestScores[$g['slug']] ?? 0) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <footer class="mt-8 pb-4 text-center text-[11px] font-semibold text-white/40">
            ProtoDev — Web Pembelajaran Budaya Minangkabau
        </footer>
    </div>

    <script>
        // Sinkronkan palet/tema dari desktop (localStorage) agar satu kesatuan.
        (function () {
            try {
                const theme = localStorage.getItem('protodev-theme') || 'light';
                const root = document.documentElement;
                root.classList.remove('theme-dark', 'theme-darker');
                if (theme === 'dark') root.classList.add('theme-dark');
                if (theme === 'darker') root.classList.add('theme-darker');

                const raw = localStorage.getItem('protodev-palette');
                if (raw) {
                    const p = JSON.parse(raw);
                    const map = {
                        '--c-border': p.border,
                        '--c-accent-a': p.accentA,
                        '--c-accent-b': p.accentB,
                        '--c-deep': p.deep,
                        '--c-hover-tint': p.hoverTint,
                        '--c-divider': p.divider,
                        '--c-chip-fill': p.chipFill,
                        '--c-shadow': p.border,
                        '--color-border': p.border,
                        '--color-accent-a': p.accentA,
                        '--color-accent-b': p.accentB,
                        '--color-deep': p.deep,
                    };
                    Object.entries(map).forEach(([k, v]) => { if (v) root.style.setProperty(k, v); });
                }
            } catch (e) { /* abaikan */ }
        })();
    </script>
</body>
</html>

