<x-game-layout :title="$game['title']" :game="$game" :best-score="$bestScore">
    <div id="urutkan-app" class="mx-auto max-w-4xl">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-[11px] font-extrabold uppercase tracking-[0.16em]" style="color:var(--c-ink-sub)">Pilih set</span>
                <select id="urutkan-set" class="rounded-[10px] border-2 border-[#555473] px-3 py-2 text-sm font-bold shadow-[0_2px_0_0_var(--c-shadow)]" style="background:var(--c-surface);color:var(--c-ink)">
                </select>
                <span id="urutkan-mode-badge" class="chip px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wide">Timeline</span>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="chip inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-bold">
                    <span class="icon text-[14px]">checklist</span>
                    Benar: <span id="urutkan-correct" class="tabular-nums">0/0</span>
                </span>
                <button type="button" id="urutkan-shuffle" class="keycap-btn inline-flex items-center gap-1.5 px-3 py-2 text-xs font-bold">
                    <span class="icon text-[16px]">shuffle</span>Acak
                </button>
            </div>
        </div>

        <div class="game-panel-soft mb-4 p-4">
            <p id="urutkan-title" class="text-base font-black" style="color:var(--c-ink)"></p>
            <p id="urutkan-desc" class="mt-1 text-sm font-semibold" style="color:var(--c-ink-sub)"></p>
            <p class="mt-2 text-[11px] font-semibold" style="color:var(--c-ink-sub)">
                Geser kartu (drag) atau gunakan tombol <span class="font-extrabold">naik/turun</span> untuk mengurutkan. Lalu tekan <span class="font-extrabold">Periksa Urutan</span>.
            </p>
        </div>

        <div id="urutkan-list" class="space-y-3">
            {{-- items via JS --}}
        </div>

        <div class="mt-5 flex flex-wrap items-center gap-2">
            <button type="button" id="urutkan-check" class="keycap-btn accent-gradient inline-flex items-center gap-2 px-5 py-2.5 text-sm font-extrabold !text-[#232235]">
                <span class="icon text-[18px]">fact_check</span>Periksa Urutan
            </button>
            <button type="button" id="urutkan-next-set" class="keycap-btn inline-flex items-center gap-2 px-4 py-2.5 text-sm font-bold">
                <span class="icon text-[18px]">skip_next</span>Set berikutnya
            </button>
            <span id="urutkan-status" class="text-sm font-semibold" style="color:var(--c-ink-sub)"></span>
        </div>
    </div>

    <script>
        window.GAME_URUTKAN_SETS = @json($sets);
    </script>
</x-game-layout>