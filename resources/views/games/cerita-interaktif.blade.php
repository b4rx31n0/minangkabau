<x-game-layout :title="$game['title']" :game="$game" :best-score="$bestScore">
    <div id="cerita-app" class="mx-auto max-w-5xl">
        <div class="grid gap-4 lg:grid-cols-[280px_1fr]">
            {{-- Story list --}}
            <aside class="game-panel-soft p-4">
                <p class="text-[11px] font-extrabold uppercase tracking-[0.16em]" style="color:var(--c-ink-sub)">Pilih kaba</p>
                <div id="cerita-list" class="mt-3 space-y-2"></div>

                <div class="mt-4 border-t-2 pt-4" style="border-color:var(--c-divider)">
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.16em]" style="color:var(--c-ink-sub)">Akhir ditemukan</p>
                    <div id="cerita-endings" class="mt-2 space-y-2"></div>
                </div>
            </aside>

            {{-- Story panel --}}
            <section class="game-panel-soft overflow-hidden">
                <div class="border-b-2 px-4 py-3 md:px-5" style="border-color:var(--c-divider); background:linear-gradient(180deg, color-mix(in srgb, var(--game-accent) 10%, var(--c-surface)), var(--c-surface));">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="text-[10px] font-extrabold uppercase tracking-[0.18em]" style="color:var(--c-ink-sub)">Kaba Interaktif</p>
                            <h2 id="cerita-title" class="mt-1 text-xl font-black md:text-2xl" style="color:var(--c-ink)">Pilih cerita</h2>
                            <p id="cerita-summary" class="mt-1 text-sm font-semibold" style="color:var(--c-ink-sub)"></p>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" id="cerita-restart" class="keycap-btn inline-flex items-center gap-1.5 px-3 py-2 text-xs font-bold">
                                <span class="icon text-[16px]">restart_alt</span>Ulang dari awal
                            </button>
                        </div>
                    </div>
                </div>

                <div class="p-4 md:p-6">
                    <div id="cerita-node-badge" class="mb-3 inline-flex items-center gap-1.5 rounded-full border-2 border-[var(--c-divider)] px-3 py-1 text-[10px] font-extrabold uppercase tracking-wide" style="background:var(--c-surface);color:var(--c-ink-sub)">
                        <span class="icon text-[14px]">auto_stories</span><span id="cerita-node-label">Awal cerita</span>
                    </div>

                    <div class="rounded-[14px] border-2 border-[var(--c-divider)] p-4 md:p-5" style="background:var(--c-surface)">
                        <p id="cerita-text" class="text-sm leading-7 font-semibold md:text-base" style="color:var(--c-ink); white-space: pre-line;"></p>
                    </div>

                    <div id="cerita-ending-panel" class="mt-4 hidden rounded-[14px] border-2 p-4" style="border-color:#7acb9a;background:#ecfbf2">
                        <p class="text-[10px] font-extrabold uppercase tracking-[0.16em]" style="color:#2e6b4a">Nilai budaya yang dipelajari</p>
                        <p id="cerita-nilai" class="mt-2 text-sm font-semibold leading-relaxed" style="color:#2e6b4a"></p>
                    </div>

                    <div id="cerita-choices" class="mt-5 space-y-2"></div>
                </div>
            </section>
        </div>
    </div>

    <script>
        window.GAME_CERITA = {
            stories: @json($stories),
            progress: @json($progress),
            routes: {
                progress: @json(route('game.cerita-interaktif.progress')),
                reset: @json(route('game.cerita-interaktif.reset')),
            }
        };
    </script>
</x-game-layout>