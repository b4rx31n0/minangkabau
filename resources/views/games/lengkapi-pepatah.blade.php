<x-game-layout :title="$game['title']" :game="$game" :best-score="$bestScore">
    <div id="pepatah-app" class="mx-auto max-w-3xl">
        {{-- Progress / status --}}
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="chip inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-bold">
                    <span class="icon text-[14px]">quiz</span>
                    Soal <span id="pepatah-progress" class="tabular-nums">1/10</span>
                </span>
                <span class="chip inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-bold" id="pepatah-streak-wrap">
                    <span class="icon text-[14px]" style="color:#FFB74D">local_fire_department</span>
                    Streak: <span id="pepatah-streak" class="tabular-nums">0</span>
                </span>
            </div>
            <p class="text-[11px] font-semibold" style="color:var(--c-ink-sub)">Pilih kata yang tepat untuk melengkapi pepatah.</p>
        </div>

        <div class="mb-5 h-3 rounded-full border-2 border-[#555473] p-[2px]" style="background:var(--c-surface-hover)">
            <div id="pepatah-progress-bar" class="h-full rounded-full transition-all duration-300" style="width:10%; background:linear-gradient(90deg,var(--game-accent), var(--c-accent-b));"></div>
        </div>

        {{-- Question card --}}
        <div class="game-panel-soft p-5 md:p-7" id="pepatah-card">
            <p class="mb-2 text-[11px] font-extrabold uppercase tracking-[0.18em]" style="color:var(--c-ink-sub)" id="pepatah-category">Pepatah Minang</p>

            <div class="rounded-[14px] border-2 border-[var(--c-divider)] px-4 py-6 text-center md:px-6" style="background:var(--c-surface)">
                <p id="pepatah-sentence" class="text-xl font-black leading-relaxed md:text-2xl" style="color:var(--c-ink)">
                    Memuat soal...
                </p>
            </div>

            {{-- Options --}}
            <div id="pepatah-options" class="mt-5 grid gap-3 sm:grid-cols-2">
                {{-- diisi JS --}}
            </div>

            {{-- Feedback --}}
            <div id="pepatah-feedback" class="mt-5 hidden rounded-[12px] border-2 p-4">
                <div class="flex items-start gap-3">
                    <span id="pepatah-feedback-icon" class="icon icon-fill mt-0.5 text-[22px]"></span>
                    <div class="min-w-0 flex-1">
                        <p id="pepatah-feedback-title" class="text-sm font-extrabold"></p>
                        <p id="pepatah-feedback-meaning" class="mt-1 text-sm font-semibold leading-relaxed"></p>
                        <p id="pepatah-feedback-answer" class="mt-2 text-xs font-bold"></p>
                    </div>
                </div>
                <div class="mt-4 flex justify-end">
                    <button id="pepatah-next" type="button" class="keycap-btn accent-gradient inline-flex items-center gap-2 px-5 py-2.5 text-sm font-extrabold !text-[#232235]">
                        <span>Lanjut</span>
                        <span class="icon text-[18px]">arrow_forward</span>
                    </button>
                </div>
            </div>
        </div>

        <p class="mt-4 text-center text-[11px] font-semibold" style="color:var(--c-ink-sub)">
            Tip: baca pepatah lengkapnya, lalu pahami artinya sebelum lanjut.
        </p>
    </div>

    <script>
        window.GAME_LENGKAPI_PEPATAH = @json($questions);
    </script>
</x-game-layout>