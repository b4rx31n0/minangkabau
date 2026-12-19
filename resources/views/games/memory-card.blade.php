<x-game-layout :title="$game['title']" :game="$game" :best-score="$bestScore">
    <div id="memory-app" class="mx-auto max-w-5xl">
        {{-- Controls --}}
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-[11px] font-extrabold uppercase tracking-[0.16em]" style="color:var(--c-ink-sub)">Level</span>
                <div class="flex flex-wrap gap-2" id="memory-levels">
                    <button type="button" data-level="mudah" data-pairs="6" class="keycap-btn memory-level-btn px-3 py-2 text-xs font-bold">Mudah <span class="opacity-70">(6 pasang)</span></button>
                    <button type="button" data-level="sedang" data-pairs="8" class="keycap-btn memory-level-btn px-3 py-2 text-xs font-bold">Sedang <span class="opacity-70">(8 pasang)</span></button>
                    <button type="button" data-level="sulit" data-pairs="10" class="keycap-btn memory-level-btn px-3 py-2 text-xs font-bold">Sulit <span class="opacity-70">(10 pasang)</span></button>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="chip inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-bold">
                    <span class="icon text-[14px]">touch_app</span>
                    Langkah: <span id="memory-moves" class="tabular-nums">0</span>
                </span>
                <span class="chip inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-bold">
                    <span class="icon text-[14px]">check_circle</span>
                    Cocok: <span id="memory-matched" class="tabular-nums">0/0</span>
                </span>
                <button type="button" id="memory-restart" class="keycap-btn inline-flex items-center gap-1.5 px-3 py-2 text-xs font-bold">
                    <span class="icon text-[16px]">refresh</span>Acak ulang
                </button>
            </div>
        </div>

        {{-- Fact banner --}}
        <div id="memory-fact" class="mb-4 hidden rounded-[12px] border-2 p-3 md:p-4" style="border-color: color-mix(in srgb, var(--game-accent) 50%, #555473); background: color-mix(in srgb, var(--game-accent) 10%, var(--c-surface));">
            <div class="flex items-start gap-3">
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-[10px] border-2 border-[#555473] shadow-[0_2px_0_0_#555473]" style="background: linear-gradient(135deg, var(--game-accent), color-mix(in srgb, var(--game-accent) 55%, #555473));">
                    <span class="icon text-[18px] text-[#232235]">lightbulb</span>
                </span>
                <div class="min-w-0">
                    <p class="text-[10px] font-extrabold uppercase tracking-[0.16em]" style="color:var(--c-ink-sub)">Fakta budaya</p>
                    <p id="memory-fact-title" class="text-sm font-extrabold" style="color:var(--c-ink)"></p>
                    <p id="memory-fact-text" class="mt-1 text-sm font-semibold leading-relaxed" style="color:var(--c-ink-sub)"></p>
                </div>
            </div>
        </div>

        {{-- Board --}}
        <div id="memory-board" class="grid gap-3 sm:gap-4" style="grid-template-columns: repeat(4, minmax(0, 1fr));">
            {{-- cards via JS --}}
        </div>

        <p class="mt-4 text-center text-[11px] font-semibold" style="color:var(--c-ink-sub)">
            Pasangkan kartu gambar dengan namanya. Ingat posisinya dan selesaikan dengan langkah sesedikit mungkin.
        </p>
    </div>

    <script>
        window.GAME_MEMORY_CARDS = @json($cards);
    </script>
</x-game-layout>