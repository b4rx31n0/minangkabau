<x-game-layout :title="$game['title']" :game="$game" :best-score="$bestScore">
    <div id="rhythm-app" class="mx-auto max-w-5xl">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-[11px] font-extrabold uppercase tracking-[0.16em]" style="color:var(--c-ink-sub)">Level</span>
                <select id="rhythm-level" class="rounded-[10px] border-2 border-[#555473] px-3 py-2 text-sm font-bold shadow-[0_2px_0_0_var(--c-shadow)]" style="background:var(--c-surface);color:var(--c-ink)"></select>
                <span id="rhythm-bpm" class="chip px-2.5 py-1 text-[10px] font-bold">BPM --</span>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="chip inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-bold">
                    <span class="icon text-[14px]">bolt</span>Combo: <span id="rhythm-combo" class="tabular-nums">0</span>
                </span>
                <button type="button" id="rhythm-mute" class="keycap-btn inline-flex items-center gap-1.5 px-3 py-2 text-xs font-bold" aria-pressed="false">
                    <span class="icon text-[16px]" id="rhythm-mute-icon">volume_up</span><span id="rhythm-mute-label">Suara</span>
                </button>
                <label class="inline-flex items-center gap-2 rounded-[10px] border-2 border-[var(--c-divider)] px-3 py-2 text-[11px] font-bold" style="background:var(--c-surface-hover);color:var(--c-ink-sub)">
                    <span>Vol</span>
                    <input id="rhythm-volume" type="range" min="0" max="100" value="70" class="w-20 accent-[#D8A86B]">
                </label>
            </div>
        </div>

        <div class="grid gap-4 lg:grid-cols-[1fr_260px]">
            <div class="game-panel-soft p-3 md:p-4">
                <div class="mb-3 flex items-center justify-between gap-2">
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.16em]" style="color:var(--c-ink-sub)">Layar Talempong</p>
                    <p id="rhythm-status" class="text-xs font-bold" style="color:var(--c-ink-sub)">Tekan Mulai, lalu pukul not tepat waktu.</p>
                </div>

                <div id="rhythm-stage" class="relative mx-auto overflow-hidden rounded-[14px] border-2 border-[#555473]" style="height: 520px; max-width: 520px; background: linear-gradient(180deg, #2a2940 0%, #3a3446 100%); touch-action: none;">
                    {{-- lane separators --}}
                    <div class="pointer-events-none absolute inset-0 grid grid-cols-4">
                        <div class="border-r border-white/10"></div>
                        <div class="border-r border-white/10"></div>
                        <div class="border-r border-white/10"></div>
                        <div></div>
                    </div>
                    {{-- hit line --}}
                    <div class="pointer-events-none absolute inset-x-0" style="bottom: 92px; height: 3px; background: linear-gradient(90deg, transparent, #D8A86B, #FFB74D, #D8A86B, transparent); box-shadow: 0 0 10px rgba(216,168,107,.6);"></div>
                    <div class="pointer-events-none absolute inset-x-0 flex justify-between px-3" style="bottom: 98px;">
                        <span class="text-[9px] font-bold text-white/40">PERFECT</span>
                        <span class="text-[9px] font-bold text-white/40">HIT</span>
                    </div>

                    {{-- notes layer --}}
                    <div id="rhythm-notes" class="absolute inset-0"></div>

                    {{-- lane tap targets --}}
                    <div class="absolute inset-x-0 bottom-0 grid grid-cols-4 gap-2 p-2" style="height: 92px;">
                        <button type="button" class="rhythm-lane-btn" data-lane="0"><span>A</span><small>Do</small></button>
                        <button type="button" class="rhythm-lane-btn" data-lane="1"><span>S</span><small>Re</small></button>
                        <button type="button" class="rhythm-lane-btn" data-lane="2"><span>D</span><small>Mi</small></button>
                        <button type="button" class="rhythm-lane-btn" data-lane="3"><span>F</span><small>Sol</small></button>
                    </div>

                    {{-- feedback flash --}}
                    <div id="rhythm-judge" class="pointer-events-none absolute left-1/2 top-14 -translate-x-1/2 rounded-full px-4 py-1.5 text-xs font-black tracking-wide opacity-0" style="background:rgba(0,0,0,.35); color:#fff;"></div>
                </div>

                <div class="mt-4 flex flex-wrap items-center justify-center gap-2">
                    <button type="button" id="rhythm-start" class="keycap-btn accent-gradient inline-flex items-center gap-2 px-6 py-3 text-sm font-extrabold !text-[#232235]">
                        <span class="icon text-[18px]">play_arrow</span>Mulai
                    </button>
                    <button type="button" id="rhythm-stop" class="keycap-btn inline-flex items-center gap-2 px-5 py-3 text-sm font-bold">
                        <span class="icon text-[18px]">stop</span>Stop
                    </button>
                </div>
            </div>

            <div class="space-y-3">
                <div class="game-panel-soft p-4">
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.16em]" style="color:var(--c-ink-sub)">Skor</p>
                    <div class="mt-3 grid grid-cols-3 gap-2 text-center">
                        <div class="rounded-[10px] border-2 border-[var(--c-divider)] p-2" style="background:var(--c-surface)">
                            <p class="text-[10px] font-extrabold" style="color:#2e8b57">Perfect</p>
                            <p id="rhythm-perfect" class="text-lg font-black" style="color:var(--c-ink)">0</p>
                        </div>
                        <div class="rounded-[10px] border-2 border-[var(--c-divider)] p-2" style="background:var(--c-surface)">
                            <p class="text-[10px] font-extrabold" style="color:#b8894f">Good</p>
                            <p id="rhythm-good" class="text-lg font-black" style="color:var(--c-ink)">0</p>
                        </div>
                        <div class="rounded-[10px] border-2 border-[var(--c-divider)] p-2" style="background:var(--c-surface)">
                            <p class="text-[10px] font-extrabold" style="color:#b84a63">Miss</p>
                            <p id="rhythm-miss" class="text-lg font-black" style="color:var(--c-ink)">0</p>
                        </div>
                    </div>
                </div>
                <div class="game-panel-soft p-4">
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.16em]" style="color:var(--c-ink-sub)">Cara main</p>
                    <ul class="mt-2 space-y-1.5 text-sm font-semibold" style="color:var(--c-ink)">
                        <li>• Tekan <b>A S D F</b> atau ketuk jalur saat not sampai garis.</li>
                        <li>• <span style="color:#2e8b57"><b>Perfect</b></span> tepat, <span style="color:#b8894f"><b>Good</b></span> hampir, <span style="color:#b84a63"><b>Miss</b></span> meleset.</li>
                        <li>• Nada dibuat sintetis (Web Audio). Kalau audio gagal, game tetap bisa dimainkan.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.GAME_TALEMPONG_LEVELS = @json($levels);
    </script>
</x-game-layout>