<footer class="absolute inset-x-0 bottom-0 z-50 px-3 pb-3 md:px-5">
    <div class="mx-auto flex max-w-[1600px] flex-wrap items-end justify-center gap-3">
        <div class="keycap flex max-w-full items-center gap-2 overflow-x-auto px-3 py-2">
            <template x-for="ws in workspaces" :key="'dock-' + ws.id">
                <button
                    @click="switchWorkspace(ws.id)"
                    class="keycap-btn group relative grid h-11 w-11 place-items-center !rounded-[12px]"
                    :class="activeWorkspace === ws.id ? '!bg-[var(--c-hover-tint)]' : ''"
                    :title="ws.name"
                >
                    <span class="icon text-[22px]" :class="activeWorkspace === ws.id ? 'icon-fill' : ''" :style="activeWorkspace === ws.id ? 'color:#00bfae' : 'color:var(--c-ink)'" x-text="ws.icon"></span>
                    <span
                        class="absolute -bottom-0.5 h-1 w-4 rounded-full transition"
                        :style="activeWorkspace === ws.id ? 'background: linear-gradient(90deg,var(--c-accent-a),var(--c-accent-b));' : 'background: transparent;'"
                    ></span>
                </button>
            </template>

            <div class="mx-1 h-8 w-[2px] rounded-full bg-[var(--c-divider)]"></div>

            <button @click="launcherOpen = true" class="keycap-btn grid h-11 w-11 place-items-center !rounded-[12px]" title="Launcher (Ctrl+K)">
                <span class="icon text-[22px]" style="color:var(--c-ink)">apps</span>
            </button>

            <a href="{{ route('game.hub') }}" class="keycap-btn grid h-11 w-11 place-items-center !rounded-[12px]" title="Game Budaya Minang">
                <span class="icon text-[22px]" style="color:var(--c-ink)">stadia_controller</span>
            </a>

            <button @click="openWindow('wallpaper'); switchWorkspace(1);" class="keycap-btn grid h-11 w-11 place-items-center !rounded-[12px]" title="Wallpaper & Palet">
                <span class="icon text-[22px]" style="color:var(--c-ink)">wallpaper</span>
            </button>
        </div>

        {{-- Minimized windows tray --}}
        <div class="keycap no-mobile hidden items-center gap-2 px-3 py-2 md:flex" x-show="Object.values(windows).some(w => w.minimized)">
            <span class="px-1 text-[10px] font-extrabold uppercase tracking-wider" style="color:var(--c-ink-sub)">Minimized</span>
            <template x-for="w in Object.values(windows).filter(w => w.minimized)" :key="'min-' + w.id">
                <button @click="openWindow(w.id)" class="chip flex items-center gap-1.5 px-2.5 py-1.5 text-[11px] font-bold">
                    <span class="icon text-[14px]">web_asset</span>
                    <span x-text="w.title" class="max-w-[120px] truncate"></span>
                </button>
            </template>
        </div>
    </div>
</footer>
