<x-game-layout :title="$game['title']" :game="$game" :best-score="$bestScore">
    <div id="tebak-app" class="mx-auto max-w-3xl">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-[11px] font-extrabold uppercase tracking-[0.16em]" style="color:var(--c-ink-sub)">Mode</span>
                <div class="flex gap-2">
                    <button type="button" id="mode-daily" class="keycap-btn px-3 py-2 text-xs font-bold">Harian</button>
                    <button type="button" id="mode-practice" class="keycap-btn px-3 py-2 text-xs font-bold">Latihan acak</button>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="chip inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-bold">
                    <span class="icon text-[14px]">today</span>
                    <span id="tebak-date">{{ $todayKey }}</span>
                </span>
                <span class="chip inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-bold">
                    <span class="icon text-[14px]">psychiatry</span>
                    Percobaan: <span id="tebak-attempt" class="tabular-nums">0/6</span>
                </span>
            </div>
        </div>

        <div class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_300px]">
            <div>
                {{-- Board --}}
                <div id="tebak-board" class="mx-auto grid w-full max-w-[340px] gap-2" style="grid-template-rows: repeat(6, minmax(0, 1fr));">
                    @for($r = 0; $r < 6; $r++)
                        <div class="grid grid-cols-5 gap-2" data-row="{{ $r }}">
                            @for($c = 0; $c < 5; $c++)
                                <div class="tebak-cell" data-row="{{ $r }}" data-col="{{ $c }}"></div>
                            @endfor
                        </div>
                    @endfor
                </div>

                <p id="tebak-message" class="mt-4 min-h-[24px] text-center text-sm font-bold" style="color:var(--c-ink-sub)"></p>

                {{-- Keyboard --}}
                <div id="tebak-keyboard" class="mx-auto mt-3 max-w-[520px] space-y-2">
                    <div class="flex justify-center gap-1.5" data-kb-row="0"></div>
                    <div class="flex justify-center gap-1.5" data-kb-row="1"></div>
                    <div class="flex justify-center gap-1.5" data-kb-row="2"></div>
                </div>
            </div>

            {{-- Side panel --}}
            <div class="space-y-3">
                <div class="game-panel-soft p-4">
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.16em]" style="color:var(--c-ink-sub)">Cara main</p>
                    <ul class="mt-3 space-y-2 text-sm font-semibold" style="color:var(--c-ink)">
                        <li class="flex gap-2"><span class="mt-0.5 inline-block h-4 w-4 shrink-0 rounded border-2" style="background:#3f8f5a;border-color:#2f7a4b"></span><span><b>Hijau</b>: huruf benar & posisi tepat.</span></li>
                        <li class="flex gap-2"><span class="mt-0.5 inline-block h-4 w-4 shrink-0 rounded border-2" style="background:#D8A86B;border-color:#b8894f"></span><span><b>Emas</b>: huruf ada, posisi beda.</span></li>
                        <li class="flex gap-2"><span class="mt-0.5 inline-block h-4 w-4 shrink-0 rounded border-2" style="background:#7b7a93;border-color:#5f5e78"></span><span><b>Abu</b>: huruf tidak ada.</span></li>
                    </ul>
                    <p class="mt-3 text-[11px] font-semibold" style="color:var(--c-ink-sub)">Pakai keyboard layar atau keyboard fisik. Tekan Enter untuk kirim, Backspace untuk hapus.</p>
                </div>

                <div id="tebak-result-card" class="hidden rounded-[12px] border-2 p-4" style="background:var(--c-surface-hover); border-color:var(--c-divider)">
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.16em]" style="color:var(--c-ink-sub)">Kata hari ini</p>
                    <p id="tebak-answer" class="mt-1 text-2xl font-black tracking-[0.18em] uppercase" style="color:var(--c-ink)"></p>
                    <p id="tebak-meaning" class="mt-2 text-sm font-semibold" style="color:var(--c-ink)"></p>
                    <p id="tebak-example" class="mt-2 text-sm italic" style="color:var(--c-ink-sub)"></p>
                    <button type="button" id="tebak-next-practice" class="keycap-btn mt-4 inline-flex items-center gap-2 px-4 py-2 text-xs font-bold">
                        <span class="icon text-[16px]">shuffle</span>Main kata acak
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.GAME_TEBAK_KATO = {
            daily: @json($dailyWord),
            words: @json($allWords),
            today: @json($todayKey),
        };
    </script>
</x-game-layout>