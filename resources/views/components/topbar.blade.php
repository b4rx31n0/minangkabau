@props(['profile' => null])

<header class="sticky top-0 z-50 px-3 pt-3 md:absolute md:inset-x-0 md:px-5" x-data="{ mobileMenuOpen: false }" @keydown.escape.window="mobileMenuOpen = false">
    <div class="keycap mx-auto max-w-[1600px] px-2 md:px-4">
        <div class="flex min-h-[52px] items-center justify-between gap-2">
            {{-- Left: brand + workspaces --}}
            <div class="flex min-w-0 items-center gap-2 md:gap-3">
                <button @click="switchWorkspace(1)" class="flex items-center gap-2 rounded-lg px-1 py-1 transition hover:opacity-90" title="Home">
                    <span class="accent-gradient grid h-8 w-8 place-items-center rounded-[9px] border-2 border-[#555473] shadow-[0_2px_0_0_#555473]">
                        <span class="icon icon-fill text-[18px] text-[#232235]">diversity_2</span>
                    </span>
                    <span class="hidden text-sm font-extrabold tracking-wide md:block" style="color:var(--c-ink)">
                        {{ $appName ?? ($profile?->name ?? 'ProtoDev') }}
                    </span>
                </button>

                <div class="hidden h-7 w-[2px] rounded-full bg-[var(--c-divider)] sm:block"></div>

                <div class="min-w-0 flex-1 overflow-x-auto">
                    <x-workspace-switcher />
                </div>
            </div>

            {{-- Center: active workspace label --}}
            <div class="hidden min-w-0 items-center gap-2 lg:flex">
                <span class="icon text-[18px]" style="color:var(--c-accent-b)">space_dashboard</span>
                <span class="truncate text-sm font-bold" style="color:var(--c-ink-sub)" x-text="workspaceName(activeWorkspace)"></span>
            </div>

            {{-- Right: desktop actions --}}
            <div class="hidden items-center gap-2 md:flex">
                <div class="chip hidden items-center gap-2 px-2 py-1.5 lg:flex" title="Spektrum musik">
                    <canvas id="desktop-spectrum" class="h-8 w-28" width="220" height="56"></canvas>
                </div>

                <button @click="toggleMusic()" class="keycap-btn flex items-center gap-2 px-3 py-1.5" :title="musicEnabled ? 'Matikan musik' : 'Nyalakan musik'">
                    <span class="icon text-[18px]" x-text="musicEnabled ? 'music_note' : 'music_off'"></span>
                    <span class="hidden text-xs font-bold xl:inline" x-text="musicEnabled ? 'Musik' : 'Musik Mati'"></span>
                </button>

                <button @click="toggleSound()" class="keycap-btn flex items-center gap-2 px-3 py-1.5" :title="soundEnabled ? 'Matikan efek suara' : 'Nyalakan efek suara'">
                    <span class="icon text-[18px]" x-text="soundEnabled ? 'volume_up' : 'volume_off'"></span>
                    <span class="hidden text-xs font-bold xl:inline" x-text="soundEnabled ? 'SFX' : 'SFX Mati'"></span>
                </button>

                <div class="chip hidden items-center gap-2 px-3 py-1.5 sm:flex">
                    <span class="icon text-[16px]">schedule</span>
                    <span class="text-xs font-extrabold tabular-nums tracking-wide" x-text="clock"></span>
                    <span class="hidden text-[11px] font-semibold opacity-80 xl:inline" x-text="date"></span>
                </div>

                <a href="{{ route('game.hub') }}" class="keycap-btn flex items-center gap-2 px-3 py-1.5" title="Game Budaya Minang">
                    <span class="icon text-[18px]">stadia_controller</span>
                    <span class="hidden text-xs font-bold xl:inline">Game</span>
                </a>

                <button @click="openWindow('wallpaper'); switchWorkspace(1);" class="keycap-btn flex items-center gap-2 px-3 py-1.5" title="Wallpaper & Palet">
                    <span class="icon text-[18px]">wallpaper</span>
                    <span class="hidden text-xs font-bold xl:inline">Wallpaper</span>
                </button>

                <button @click="cycleTheme()" class="keycap-btn flex items-center gap-2 px-3 py-1.5" :title="'Tema: ' + themeLabel()">
                    <span class="icon text-[18px]" x-text="themeMode === 'light' ? 'light_mode' : (themeMode === 'dark' ? 'dark_mode' : 'nightlight')"></span>
                    <span class="hidden text-xs font-bold xl:inline" x-text="themeLabel()"></span>
                </button>

                <button @click="notifOpen = !notifOpen; launcherOpen = false" class="keycap-btn relative grid h-9 w-9 place-items-center" title="Notifikasi">
                    <span class="icon text-[20px]">notifications</span>
                    @if(session('contact_success') || $errors->any())
                        <span class="absolute -right-1 -top-1 h-3 w-3 rounded-full border-2 border-[#555473]" style="background:#FF75AC"></span>
                    @endif
                </button>

                <button @click="launcherOpen = !launcherOpen; notifOpen = false" class="keycap-btn flex items-center gap-2 px-3 py-1.5" title="Launcher (Ctrl+K)">
                    <span class="icon text-[18px]">search</span>
                    <span class="hidden text-xs font-bold sm:inline">Launcher</span>
                    <kbd class="no-mobile ml-1 hidden rounded border border-[var(--c-divider)] px-1.5 py-0.5 text-[10px] font-bold text-[var(--c-ink-sub)] lg:inline">Ctrl K</kbd>
                </button>
            </div>

            {{-- Mobile right: clock + hamburger --}}
            <div class="flex items-center gap-2 md:hidden">
                <div class="chip flex items-center gap-1.5 px-2.5 py-1.5">
                    <span class="icon text-[15px]">schedule</span>
                    <span class="text-[11px] font-extrabold tabular-nums" x-text="clock"></span>
                </div>
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="keycap-btn grid h-9 w-9 place-items-center" :aria-expanded="mobileMenuOpen.toString()" aria-label="Buka menu">
                    <span class="icon text-[22px] transition-transform duration-300" :style="mobileMenuOpen ? 'transform: rotate(90deg)' : ''" x-text="mobileMenuOpen ? 'close' : 'menu'"></span>
                </button>
            </div>
        </div>

        {{-- Mobile dropdown menu --}}
        <div x-show="mobileMenuOpen"
             x-transition:enter="transition ease-out duration-250"
             x-transition:enter-start="opacity-0 -translate-y-2 scale-[0.98]"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 -translate-y-2 scale-[0.98]"
             @click.outside="mobileMenuOpen = false"
             class="border-t-2 border-[var(--c-divider)] py-3 md:hidden">
            <div class="grid gap-2">
                <a href="{{ route('game.hub') }}" @click="mobileMenuOpen=false" class="keycap-btn flex w-full items-center gap-3 px-3 py-2.5 text-left">
                    <span class="icon text-[18px]">stadia_controller</span>
                    <span class="text-sm font-bold">Game Budaya</span>
                </a>
                <button @click="toggleMusic(); mobileMenuOpen=false" class="keycap-btn flex w-full items-center gap-3 px-3 py-2.5 text-left">
                    <span class="icon text-[18px]" x-text="musicEnabled ? 'music_note' : 'music_off'"></span>
                    <span class="text-sm font-bold" x-text="musicEnabled ? 'Musik: Aktif' : 'Musik: Mati'"></span>
                </button>
                <button @click="toggleSound(); mobileMenuOpen=false" class="keycap-btn flex w-full items-center gap-3 px-3 py-2.5 text-left">
                    <span class="icon text-[18px]" x-text="soundEnabled ? 'volume_up' : 'volume_off'"></span>
                    <span class="text-sm font-bold" x-text="soundEnabled ? 'Efek Suara: Aktif' : 'Efek Suara: Mati'"></span>
                </button>
                <button @click="openWindow('wallpaper'); switchWorkspace(1); mobileMenuOpen=false" class="keycap-btn flex w-full items-center gap-3 px-3 py-2.5 text-left">
                    <span class="icon text-[18px]">wallpaper</span>
                    <span class="text-sm font-bold">Wallpaper & Palet</span>
                </button>
                <button @click="cycleTheme(); mobileMenuOpen=false" class="keycap-btn flex w-full items-center gap-3 px-3 py-2.5 text-left">
                    <span class="icon text-[18px]" x-text="themeMode === 'light' ? 'light_mode' : (themeMode === 'dark' ? 'dark_mode' : 'nightlight')"></span>
                    <span class="text-sm font-bold">Tema: <span x-text="themeLabel()"></span></span>
                </button>
                <button @click="notifOpen = !notifOpen; launcherOpen = false; mobileMenuOpen=false" class="keycap-btn flex w-full items-center gap-3 px-3 py-2.5 text-left">
                    <span class="icon text-[18px]">notifications</span>
                    <span class="text-sm font-bold">Notifikasi</span>
                </button>
                <button @click="launcherOpen = !launcherOpen; notifOpen = false; mobileMenuOpen=false" class="keycap-btn flex w-full items-center gap-3 px-3 py-2.5 text-left">
                    <span class="icon text-[18px]">search</span>
                    <span class="text-sm font-bold">Launcher / Cari Materi</span>
                </button>
            </div>
        </div>
    </div>
</header>
