<x-game-layout :title="$game['title']" :game="$game" :best-score="$bestScore">
    <div id="peta-app" class="mx-auto max-w-6xl">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-[11px] font-extrabold uppercase tracking-[0.16em]" style="color:var(--c-ink-sub)">Mode</span>
                <button type="button" id="peta-mode-mudah" class="keycap-btn px-3 py-2 text-xs font-bold">Mudah <span class="opacity-70">(petunjuk)</span></button>
                <button type="button" id="peta-mode-sulit" class="keycap-btn px-3 py-2 text-xs font-bold">Sulit <span class="opacity-70">(90 detik)</span></button>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="chip inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-bold">
                    <span class="icon text-[14px]">pin_drop</span>
                    Terpasang: <span id="peta-placed" class="tabular-nums">0/0</span>
                </span>
                <span class="chip inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-bold">
                    <span class="icon text-[14px]">timer</span>
                    Sisa: <span id="peta-timer" class="tabular-nums">--</span>
                </span>
                <button type="button" id="peta-reset" class="keycap-btn inline-flex items-center gap-1.5 px-3 py-2 text-xs font-bold">
                    <span class="icon text-[16px]">refresh</span>Mulai ulang
                </button>
            </div>
        </div>

        <div class="grid gap-4 lg:grid-cols-[1fr_340px]">
            <div class="game-panel-soft overflow-hidden p-2 md:p-3">
                <div class="mb-2 flex items-center justify-between gap-2 px-1">
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.16em]" style="color:var(--c-ink-sub)">Peta Sumatera Barat</p>
                    <p id="peta-feedback" class="text-xs font-bold" style="color:var(--c-ink-sub)">Seret nama tempat ke lokasinya.</p>
                </div>
                <div id="peta-map" class="rounded-[12px] border-2 border-[#555473]" style="height: 520px; min-height: 52vh; background:#dfe8dc;"></div>
            </div>

            <div class="game-panel-soft p-4">
                <p class="text-[11px] font-extrabold uppercase tracking-[0.16em]" style="color:var(--c-ink-sub)">Nama tempat</p>
                <p class="mt-1 text-xs font-semibold" style="color:var(--c-ink-sub)">Seret chip ke peta, atau klik chip lalu klik target di peta.</p>
                <div id="peta-chips" class="mt-3 flex flex-wrap gap-2"></div>

                <div class="mt-4 border-t-2 pt-4" style="border-color:var(--c-divider)">
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.16em]" style="color:var(--c-ink-sub)">Info lokasi</p>
                    <div id="peta-info" class="mt-2 rounded-[10px] border-2 border-[var(--c-divider)] p-3 text-sm font-semibold" style="background:var(--c-surface);color:var(--c-ink-sub)">
                        Pilih atau pasang lokasi untuk melihat faktanya.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.GAME_PASANG_PETA = @json($locations);
    </script>
</x-game-layout>