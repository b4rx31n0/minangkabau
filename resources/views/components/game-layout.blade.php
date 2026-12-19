@props([
    'title' => 'Game',
    'game' => null,
    'bestScore' => 0,
    'backHref' => null,
    'relatedHref' => null,
    'relatedLabel' => 'Lihat materi terkait',
])

@php
    $slug = $game['slug'] ?? '';
    $gameTitle = $game['title'] ?? $title;
    $accent = $game['accent'] ?? '#D8A86B';
    $backHref = $backHref ?: route('game.hub');
    $relatedHref = $relatedHref ?: route('desktop');
@endphp
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $gameTitle }} — Game Budaya Minang</title>
    <meta name="theme-color" content="#2A2940">
    <link rel="icon" href="/icons/icon-192.png" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:opsz,wght@6..144,400..800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,300..700,0..1,0" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/games/' . $slug . '.js'])
    <style>
        html, body { min-height: 100%; overflow-x: hidden; overflow-y: auto; }
        body { background: #1a1928; }
        .game-page-bg {
            background:
                radial-gradient(ellipse at top, color-mix(in srgb, var(--game-accent, #D8A86B) 14%, transparent), transparent 42%),
                radial-gradient(ellipse at bottom right, rgba(216,168,107,0.10), transparent 35%),
                linear-gradient(180deg, #1a1928 0%, #2a2940 48%, #2e2838 100%);
        }
        .game-shell { color: var(--c-ink); }
        .game-panel {
            background: var(--c-surface);
            border: 3px solid var(--c-border);
            border-radius: 16px;
            box-shadow: 0 0 0 2px var(--c-ring) inset, 0 5px 0 0 var(--c-shadow);
        }
        .game-panel-soft {
            background: var(--c-surface-hover);
            border: 2px solid var(--c-divider);
            border-radius: 12px;
        }
        .game-stat {
            background: var(--c-surface);
            border: 2px solid var(--c-border);
            border-radius: 12px;
            box-shadow: 0 2px 0 0 var(--c-shadow);
        }
        .game-modal-backdrop {
            background: rgba(20,19,32,0.52);
            backdrop-filter: blur(6px);
        }
        .game-badge-accent {
            background: color-mix(in srgb, var(--game-accent, #D8A86B) 18%, var(--c-surface));
            color: var(--c-ink);
            border: 2px solid color-mix(in srgb, var(--game-accent, #D8A86B) 45%, var(--c-border));
        }
        @keyframes game-fade-up { from { opacity:0; transform: translateY(10px);} to { opacity:1; transform: translateY(0);} }
        .game-fade-up { animation: game-fade-up .35s ease both; }
    </style>
</head>
<body class="game-page-bg min-h-screen" style="--game-accent: {{ $accent }};">
    <div class="game-shell mx-auto max-w-6xl px-4 py-5 md:px-6 md:py-8">
        {{-- Header --}}
        <header class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex min-w-0 items-start gap-3">
                <a href="{{ $backHref }}" class="keycap-btn mt-0.5 inline-flex h-10 w-10 shrink-0 items-center justify-center !rounded-[10px]" title="Kembali ke hub game" aria-label="Kembali ke hub game">
                    <span class="icon text-[20px]">arrow_back</span>
                </a>
                <div class="min-w-0">
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.18em]" style="color:var(--c-ink-sub)">Game Budaya Minang</p>
                    <div class="mt-1 flex flex-wrap items-center gap-2">
                        <span class="grid h-9 w-9 place-items-center rounded-[10px] border-2 border-[#555473] shadow-[0_2px_0_0_#555473]" style="background: linear-gradient(135deg, var(--game-accent), color-mix(in srgb, var(--game-accent) 55%, #555473));">
                            <span class="icon text-[20px] text-[#232235]">{{ $game['icon'] ?? 'stadia_controller' }}</span>
                        </span>
                        <h1 class="text-2xl font-black tracking-tight md:text-3xl" style="color:var(--c-ink)">{{ $gameTitle }}</h1>
                        @if(!empty($game['difficulty']))
                            <span class="chip px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wide">{{ $game['difficulty'] }}</span>
                        @endif
                    </div>
                    @if(!empty($game['description']))
                        <p class="mt-2 max-w-2xl text-sm font-semibold leading-relaxed" style="color:var(--c-ink-sub)">{{ $game['description'] }}</p>
                    @endif
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 sm:justify-end">
                <div class="game-stat px-3 py-2">
                    <p class="text-[10px] font-extrabold uppercase tracking-wide" style="color:var(--c-ink-sub)">Skor terbaik</p>
                    <p class="text-lg font-black tabular-nums" style="color:var(--c-ink)" id="best-score-display" data-best-score="{{ (int) $bestScore }}">{{ (int) $bestScore }}</p>
                </div>
                <div class="game-stat px-3 py-2" id="game-timer-wrap">
                    <p class="text-[10px] font-extrabold uppercase tracking-wide" style="color:var(--c-ink-sub)">Waktu</p>
                    <p class="text-lg font-black tabular-nums" style="color:var(--c-ink)" id="game-timer">--:--</p>
                </div>
                <div class="game-stat px-3 py-2" id="game-score-wrap">
                    <p class="text-[10px] font-extrabold uppercase tracking-wide" style="color:var(--c-ink-sub)">Skor</p>
                    <p class="text-lg font-black tabular-nums" style="color:var(--c-ink)" id="game-score">0</p>
                </div>
                {{ $stats ?? '' }}
            </div>
        </header>

        {{-- Main game area --}}
        <main class="game-panel game-fade-up p-4 md:p-6" id="game-root" data-game-slug="{{ $slug }}" data-game-title="{{ e($gameTitle) }}" data-best-score="{{ (int) $bestScore }}" data-related-href="{{ $relatedHref }}" data-related-label="{{ e($relatedLabel) }}">
            {{ $slot }}
        </main>

        <footer class="mt-4 flex flex-wrap items-center justify-between gap-2 px-1 text-[11px] font-semibold" style="color:rgba(228,228,236,0.62)">
            <p>ProtoDev Minangkabau — Belajar budaya lewat permainan.</p>
            <a href="{{ route('desktop') }}" class="inline-flex items-center gap-1 underline decoration-white/20 underline-offset-2 hover:text-white/90">
                <span class="icon text-[14px]">desktop_windows</span>Ke Desktop
            </a>
        </footer>
    </div>

    {{-- Result modal (dipakai oleh JS game) --}}
    <div id="game-result-modal" class="game-modal-backdrop fixed inset-0 z-[120] hidden items-center justify-center p-4" aria-hidden="true">
        <div class="keycap w-full max-w-[480px] p-5 md:p-6" role="dialog" aria-modal="true" aria-labelledby="game-result-title">
            <div class="text-center">
                <div class="mx-auto mb-3 grid h-14 w-14 place-items-center rounded-[16px] border-2 border-[#555473] shadow-[0_3px_0_0_#555473]" style="background: linear-gradient(135deg, var(--game-accent), color-mix(in srgb, var(--game-accent) 55%, #555473));">
                    <span class="icon icon-fill text-[28px] text-[#232235]" id="game-result-icon">emoji_events</span>
                </div>
                <p class="text-[11px] font-extrabold uppercase tracking-[0.18em]" style="color:var(--c-ink-sub)">Hasil permainan</p>
                <h2 id="game-result-title" class="mt-1 text-2xl font-black" style="color:var(--c-ink)">Selesai!</h2>
                <p id="game-result-subtitle" class="mt-2 text-sm font-semibold" style="color:var(--c-ink-sub)"></p>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-3">
                <div class="game-panel-soft p-3 text-center">
                    <p class="text-[10px] font-extrabold uppercase tracking-wide" style="color:var(--c-ink-sub)">Skor</p>
                    <p id="game-result-score" class="mt-1 text-2xl font-black tabular-nums" style="color:var(--c-ink)">0</p>
                </div>
                <div class="game-panel-soft p-3 text-center">
                    <p class="text-[10px] font-extrabold uppercase tracking-wide" style="color:var(--c-ink-sub)">Skor terbaik</p>
                    <p id="game-result-best" class="mt-1 text-2xl font-black tabular-nums" style="color:var(--c-ink)">0</p>
                </div>
            </div>

            <div id="game-result-extra" class="mt-3 text-sm font-semibold" style="color:var(--c-ink-sub)"></div>

            <div class="mt-5 flex flex-col gap-2 sm:flex-row sm:justify-center">
                <button id="game-result-replay" type="button" class="keycap-btn accent-gradient inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-extrabold !text-[#232235]">
                    <span class="icon text-[18px]">replay</span>Main lagi
                </button>
                <a href="{{ $backHref }}" class="keycap-btn inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-bold">
                    <span class="icon text-[18px]">grid_view</span>Ke hub
                </a>
                <a id="game-result-related" href="{{ $relatedHref }}" class="keycap-btn inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-bold">
                    <span class="icon text-[18px]">menu_book</span>{{ $relatedLabel }}
                </a>
            </div>
        </div>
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

        // Helper skor global untuk semua game.
        window.GameScore = (function () {
            const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content || '';
            const key = (game) => `protodev:game:best:${game}`;

            function getLocal(game) {
                try { return parseInt(localStorage.getItem(key(game)) || '0', 10) || 0; } catch (e) { return 0; }
            }
            function setLocal(game, score) {
                try {
                    const prev = getLocal(game);
                    if (score > prev) localStorage.setItem(key(game), String(score));
                } catch (e) { /* abaikan */ }
            }
            function best(game) {
                const dom = document.getElementById('game-root');
                const server = dom && dom.dataset.gameSlug === game ? parseInt(dom.dataset.bestScore || '0', 10) || 0 : 0;
                return Math.max(server, getLocal(game));
            }
            async function submit({ game, score, meta }) {
                const safeScore = Math.max(0, Math.floor(Number(score) || 0));
                setLocal(game, safeScore);
                try {
                    const res = await fetch(@json(route('game.score.store')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf(),
                        },
                        body: JSON.stringify({ game, score: safeScore, meta: meta || {} }),
                    });
                    const data = await res.json().catch(() => ({}));
                    if (res.ok && typeof data.best === 'number') {
                        setLocal(game, data.best);
                        syncBestDisplay(game, data.best);
                        return { ok: true, best: data.best, score: safeScore };
                    }
                    return { ok: false, best: best(game), score: safeScore };
                } catch (e) {
                    return { ok: false, best: best(game), score: safeScore, offline: true };
                }
            }
            function syncBestDisplay(game, bestScore) {
                const el = document.getElementById('best-score-display');
                const root = document.getElementById('game-root');
                if (el) el.textContent = String(bestScore);
                if (root && root.dataset.gameSlug === game) root.dataset.bestScore = String(bestScore);
            }
            function showResult({ title, subtitle, score, best: bestScore, icon, extraHtml, onReplay }) {
                const modal = document.getElementById('game-result-modal');
                if (!modal) return;
                document.getElementById('game-result-title').textContent = title || 'Selesai!';
                document.getElementById('game-result-subtitle').textContent = subtitle || '';
                document.getElementById('game-result-score').textContent = String(score ?? 0);
                document.getElementById('game-result-best').textContent = String(bestScore ?? 0);
                document.getElementById('game-result-icon').textContent = icon || 'emoji_events';
                const extra = document.getElementById('game-result-extra');
                extra.innerHTML = extraHtml || '';
                extra.style.display = extraHtml ? '' : 'none';
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                modal.setAttribute('aria-hidden', 'false');

                const replayBtn = document.getElementById('game-result-replay');
                const newBtn = replayBtn.cloneNode(true);
                replayBtn.parentNode.replaceChild(newBtn, replayBtn);
                newBtn.addEventListener('click', () => {
                    hideResult();
                    if (typeof onReplay === 'function') onReplay();
                });
            }
            function hideResult() {
                const modal = document.getElementById('game-result-modal');
                if (!modal) return;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                modal.setAttribute('aria-hidden', 'true');
            }
            function setScore(value) {
                const el = document.getElementById('game-score');
                if (el) el.textContent = String(value ?? 0);
            }
            function setTimer(text) {
                const el = document.getElementById('game-timer');
                if (el) el.textContent = text;
            }
            return { submit, best, getLocal, setLocal, showResult, hideResult, setScore, setTimer, syncBestDisplay };
        })();
    </script>
</body>
</html>
