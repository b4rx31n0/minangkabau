@props(['game'])

<div class="mx-auto max-w-2xl py-6 text-center md:py-10">
    <div class="mx-auto mb-4 grid h-20 w-20 place-items-center rounded-[22px] border-2 border-[#555473] shadow-[0_4px_0_0_#555473]"
         style="background: linear-gradient(135deg, var(--game-accent), color-mix(in srgb, var(--game-accent) 55%, #555473));">
        <span class="icon icon-fill text-[40px] text-[#232235]">{{ $game['icon'] ?? 'stadia_controller' }}</span>
    </div>

    <span class="chip inline-flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-extrabold uppercase tracking-wide">
        <span class="icon text-[14px]">schedule</span>Segera Hadir
    </span>

    <h2 class="mt-4 text-2xl font-black" style="color:var(--c-ink)">{{ $game['title'] }}</h2>
    <p class="mx-auto mt-3 max-w-md text-sm font-semibold leading-relaxed" style="color:var(--c-ink-sub)">
        {{ $game['description'] }}
    </p>

    <div class="game-panel-soft mx-auto mt-6 max-w-md p-4 text-left">
        <p class="text-[11px] font-extrabold uppercase tracking-[0.16em]" style="color:var(--c-ink-sub)">Yang akan kamu mainkan</p>
        <ul class="mt-3 space-y-2 text-sm font-semibold" style="color:var(--c-ink)">
            <li class="flex items-start gap-2"><span class="icon text-[18px]" style="color:var(--game-accent)">check_circle</span><span>Gameplay edukasi budaya Minangkabau yang seru.</span></li>
            <li class="flex items-start gap-2"><span class="icon text-[18px]" style="color:var(--game-accent)">check_circle</span><span>Skor tercatat dan bisa kamu kalahkan lagi.</span></li>
            <li class="flex items-start gap-2"><span class="icon text-[18px]" style="color:var(--game-accent)">check_circle</span><span>Tampilan konsisten dengan dunia ProtoDev.</span></li>
        </ul>
    </div>

    <div class="mt-6 flex flex-wrap items-center justify-center gap-2">
        <button type="button" data-soon-notify class="keycap-btn accent-gradient inline-flex items-center gap-2 px-5 py-2.5 text-sm font-extrabold !text-[#232235]">
            <span class="icon text-[18px]">notifications_active</span>Kabari saya
        </button>
        <a href="{{ route('game.hub') }}" class="keycap-btn inline-flex items-center gap-2 px-5 py-2.5 text-sm font-bold">
            <span class="icon text-[18px]">grid_view</span>Lihat game lain
        </a>
    </div>
</div>
