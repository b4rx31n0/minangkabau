<div
    x-show="launcherOpen"
    x-transition:enter="transition ease-out duration-180"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-120"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-[120] flex items-end justify-center px-4 py-6 sm:items-center"
    style="background: rgba(20,19,32,0.42); backdrop-filter: blur(8px);"
    @click.self="launcherOpen = false; drawerOpen = false"
>
    <div
        x-show="launcherOpen"
        x-transition:enter="transition ease-out duration-260"
        x-transition:enter-start="opacity-0 translate-y-10 scale-[0.96]"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        class="relative w-full max-w-[400px]"
        x-data="{ drawerOpen:false, touchStartY:null, touchEndY:null }"
        x-effect="if(!launcherOpen){ drawerOpen=false; launcherQuery=''; }"
        @touchstart.passive="touchStartY = $event.touches[0].clientY"
        @touchmove.passive="touchEndY = $event.touches[0].clientY"
        @touchend="if(touchStartY!==null && touchEndY!==null){ const dy = touchStartY - touchEndY; if(dy > 40) drawerOpen = true; if(dy < -40 && drawerOpen) drawerOpen = false; } touchStartY=null; touchEndY=null;"
    >
        <div class="overflow-hidden rounded-[46px] border-[5px] border-[#3d3d52] bg-[#1b1a2a] shadow-[0_0_0_3px_#9796b8,0_24px_60px_rgba(0,0,0,0.45)]">
            <div class="relative h-[720px] overflow-hidden sm:h-[760px]">
                {{-- Wallpaper --}}
                <div class="absolute inset-0 bg-cover bg-center" :style="`background-image:url('${currentWallpaper}')`"></div>
                <div class="absolute inset-0 bg-gradient-to-b from-black/25 via-black/10 to-black/45"></div>

                {{-- Status / notch --}}
                <div class="relative z-20 flex items-center justify-between px-7 pt-4 text-white">
                    <span class="text-[12px] font-bold tabular-nums" x-text="clock"></span>
                    <div class="h-[28px] w-[118px] rounded-full border border-white/10 bg-[#0f0e18]/90"></div>
                    <div class="flex items-center gap-1.5 text-white/85">
                        <span class="icon text-[14px]">signal_cellular_alt</span>
                        <span class="icon text-[14px]">wifi</span>
                        <span class="icon text-[14px]">battery_5_bar</span>
                    </div>
                </div>

                {{-- Home screen --}}
                <div class="relative z-10 flex h-[calc(100%-52px)] flex-col px-5 pb-4 pt-3" x-show="!drawerOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
                    <div class="mb-4 px-1">
                        <p class="text-[52px] font-black leading-none tracking-tight text-white drop-shadow-[0_3px_10px_rgba(0,0,0,0.35)]" x-text="clock"></p>
                        <p class="mt-2 text-sm font-semibold text-white/80" x-text="date"></p>
                    </div>

                    <button @click="openWindow('google', {maximized:true}); launcherOpen=false" class="mb-4 flex w-full items-center gap-3 rounded-[20px] border border-white/20 bg-white/90 px-4 py-3 text-left shadow-[0_4px_14px_rgba(0,0,0,0.18)] backdrop-blur">
                        <span class="grid h-8 w-8 place-items-center rounded-full bg-white text-[18px] font-black" style="color:#4285F4">G</span>
                        <span class="flex-1 text-sm font-semibold text-[#555]">Cari di Google...</span>
                        <span class="icon text-[20px] text-[#4285F4]">mic</span>
                    </button>

                    <div class="grid grid-cols-4 gap-x-2 gap-y-4">
                        <div class="col-span-2 row-span-2 flex flex-col justify-between rounded-[24px] border border-white/20 bg-[linear-gradient(180deg,rgba(88,140,190,0.55),rgba(42,41,64,0.82))] p-4 text-left text-white shadow-[0_6px_18px_rgba(0,0,0,0.2)] backdrop-blur">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="text-[11px] font-semibold text-white/75" x-text="weather.city"></p>
                                    <p class="mt-1 text-4xl font-black leading-none" x-text="weather.temp !== null ? (weather.temp + '°') : '--°'"></p>
                                </div>
                                <span class="icon text-[38px] text-[#FFD36E]" x-text="weatherIcon(weather.code)"></span>
                            </div>
                            <div>
                                <p class="text-sm font-extrabold" x-text="weather.label"></p>
                                <p class="mt-1 text-[11px] font-semibold text-white/70">Ranah Minang • Sumatera Barat</p>
                            </div>
                        </div>

                        <template x-for="item in [
                            {label:'Materi', icon:'school', color:'var(--c-accent-a)', action:() => { openMateri(null); }},
                            {label:'Motif', icon:'texture', color:'var(--c-accent-b)', action:() => { switchWorkspace(3); openWindow('motifs', {maximized:true}); }},
                            {label:'Peta', icon:'map', color:'#7FE8D8', action:() => { switchWorkspace(4); openWindow('map', {maximized:true}); }},
                            {label:'Budaya', icon:'menu_book', color:'#FFB74D', action:() => { switchWorkspace(3); openWindow('budaya', {maximized:true}); }},
                            {label:'Game', icon:'stadia_controller', color:'#D8A86B', action:() => { window.location.href = '{{ route('game.hub') }}'; }},
                        ]" :key="item.label">
                            <button @click="item.action(); launcherOpen=false" class="flex flex-col items-center gap-1.5 rounded-[14px] p-1 transition hover:bg-white/10">
                                <span class="grid h-[58px] w-[58px] place-items-center rounded-[18px] border border-white/15 bg-white/18 shadow-[0_4px_10px_rgba(0,0,0,0.18)] backdrop-blur">
                                    <span class="icon text-[28px]" :style="`color:${item.color}`" x-text="item.icon"></span>
                                </span>
                                <span class="text-[10px] font-bold text-white drop-shadow" x-text="item.label"></span>
                            </button>
                        </template>
                    </div>

                    <div class="mt-auto">
                        {{-- swipe up hint / drawer handle --}}
                        <button @click="drawerOpen=true" class="mx-auto mb-3 flex flex-col items-center gap-1 text-white/70">
                            <span class="icon text-[18px]">keyboard_arrow_up</span>
                            <span class="h-1 w-10 rounded-full bg-white/50"></span>
                        </button>

                        {{-- Dock --}}
                        <div class="rounded-[28px] border border-white/15 bg-white/15 px-3 py-3 backdrop-blur-md">
                            <div class="flex items-center justify-around">
                                <button @click="openWindow('google', {maximized:true}); launcherOpen=false" class="grid h-14 w-14 place-items-center rounded-[18px] bg-white shadow-[0_4px_10px_rgba(0,0,0,0.2)]" title="Google">
                                    <span class="text-2xl font-black" style="color:#4285F4">G</span>
                                </button>
                                <button @click="switchWorkspace(4); openWindow('map', {maximized:true}); launcherOpen=false" class="grid h-14 w-14 place-items-center rounded-[18px] bg-[#e8f6ef] shadow-[0_4px_10px_rgba(0,0,0,0.2)]" title="Peta">
                                    <span class="icon text-[28px] text-[#2f8f6b]">map</span>
                                </button>
                                <button @click="switchWorkspace(1); openWindow('chat', {maximized:true}); launcherOpen=false" class="grid h-14 w-14 place-items-center rounded-[18px] shadow-[0_4px_10px_rgba(0,0,0,0.2)]" style="background:linear-gradient(135deg,var(--c-accent-a),var(--c-accent-b))" title="Chat AI">
                                    <span class="icon icon-fill text-[28px] text-[#232235]">smart_toy</span>
                                </button>
                                <button @click="openWindow('youtube', {maximized:true}); launcherOpen=false" class="grid h-14 w-14 place-items-center rounded-[18px] bg-[#FF0000] shadow-[0_4px_10px_rgba(0,0,0,0.2)]" title="YouTube">
                                    <span class="icon icon-fill text-[28px] text-white">play_arrow</span>
                                </button>
                                <button @click="openWindow('settings-app', {maximized:true}); launcherOpen=false" class="grid h-14 w-14 place-items-center rounded-[18px] bg-[#5f6782] shadow-[0_4px_10px_rgba(0,0,0,0.2)]" title="Pengaturan">
                                    <span class="icon text-[28px] text-white">settings</span>
                                </button>
                            </div>
                        </div>
                        <div class="mx-auto mt-3 h-1.5 w-32 rounded-full bg-white/40"></div>
                    </div>
                </div>

                {{-- App Drawer (Pixel-like, swipe up) --}}
                <div class="absolute inset-x-0 bottom-0 top-[52px] z-30 flex flex-col rounded-t-[28px] border-t border-white/15 bg-[#1e1d2f]/92 backdrop-blur-xl"
                     x-show="drawerOpen"
                     x-transition:enter="transition ease-out duration-250"
                     x-transition:enter-start="translate-y-full opacity-80"
                     x-transition:enter-end="translate-y-0 opacity-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="translate-y-0 opacity-100"
                     x-transition:leave-end="translate-y-full opacity-80">
                    <button @click="drawerOpen=false" class="mx-auto mt-2 flex flex-col items-center gap-1 px-6 py-2 text-white/60">
                        <span class="h-1 w-10 rounded-full bg-white/40"></span>
                        <span class="text-[10px] font-semibold">Geser ke bawah / klik untuk tutup</span>
                    </button>

                    <div class="px-4 pb-2">
                        <div class="flex items-center gap-2 rounded-[16px] border border-white/10 bg-white/10 px-3 py-2.5">
                            <span class="icon text-[18px] text-white/60">search</span>
                            <input x-model="launcherQuery" type="text" placeholder="Cari aplikasi / materi..." class="min-w-0 flex-1 bg-transparent text-sm font-semibold text-white outline-none placeholder:text-white/35">
                        </div>
                    </div>

                    <div class="min-h-0 flex-1 overflow-y-auto px-4 pb-5">
                        {{-- Apps --}}
                        <p class="mb-2 mt-2 px-1 text-[11px] font-extrabold uppercase tracking-[0.16em] text-white/55">Aplikasi</p>
                        <div class="grid grid-cols-4 gap-x-2 gap-y-4">
                            <template x-for="item in [
                                {label:'Chat AI', icon:'smart_toy', color:'var(--c-accent-a)', action:() => { switchWorkspace(1); openWindow('chat', {maximized:true}); }},
                                {label:'Google', icon:'travel_explore', color:'#8AB4F8', action:() => { openWindow('google', {maximized:true}); }},
                                {label:'YouTube', icon:'smart_display', color:'#FF4D4D', action:() => { openWindow('youtube', {maximized:true}); }},
                                {label:'Peta', icon:'map', color:'#7FE8D8', action:() => { switchWorkspace(4); openWindow('map', {maximized:true}); }},
                                {label:'Motif', icon:'texture', color:'var(--c-accent-b)', action:() => { switchWorkspace(3); openWindow('motifs', {maximized:true}); }},
                                {label:'Budaya', icon:'menu_book', color:'#FFB74D', action:() => { switchWorkspace(3); openWindow('budaya', {maximized:true}); }},
                                {label:'Kuis', icon:'quiz', color:'#FF9ECB', action:() => { switchWorkspace(3); openWindow('kuis', {maximized:true}); }},
                                {label:'Miniworld', icon:'stadia_controller', color:'#7ED9A6', action:() => { switchWorkspace(3); openWindow('miniworld', {maximized:true}); }},
                                {label:'Game', icon:'sports_esports', color:'#D8A86B', action:() => { window.location.href = '{{ route('game.hub') }}'; }},
                                {label:'Wallpaper', icon:'wallpaper', color:'#fff', action:() => { openWindow('wallpaper', {maximized:true}); }},
                                {label:'Terminal', icon:'terminal', color:'#A5E6A5', action:() => { openWindow('terminal', {maximized:true}); }},
                                {label:'Proyek', icon:'folder_open', color:'#FFD36E', action:() => { switchWorkspace(5); openWindow('projects', {maximized:true}); }},
                                {label:'Kontak', icon:'mail', color:'#8EE3EF', action:() => { switchWorkspace(5); openWindow('contact', {maximized:true}); }},
                                {label:'Pengaturan', icon:'settings', color:'#D7D7E8', action:() => { openWindow('settings-app', {maximized:true}); }},
                            ].filter(i => !launcherQuery || i.label.toLowerCase().includes(launcherQuery.toLowerCase()))" :key="item.label">
                                <button @click="item.action(); launcherOpen=false; drawerOpen=false; launcherQuery=''" class="flex flex-col items-center gap-1.5 rounded-[14px] p-1 transition hover:bg-white/10">
                                    <span class="grid h-[54px] w-[54px] place-items-center rounded-[16px] border border-white/10 bg-white/10">
                                        <span class="icon text-[26px]" :style="`color:${item.color}`" x-text="item.icon"></span>
                                    </span>
                                    <span class="text-[10px] font-bold text-white/90" x-text="item.label"></span>
                                </button>
                            </template>
                        </div>

                        {{-- Custom shortcuts --}}
                        <template x-if="(customShortcuts||[]).length > 0">
                            <div>
                                <p class="mb-2 mt-5 px-1 text-[11px] font-extrabold uppercase tracking-[0.16em] text-white/55">Shortcut</p>
                                <div class="grid grid-cols-4 gap-x-2 gap-y-4">
                                    <template x-for="sc in customShortcuts" :key="sc.id">
                                        <button @click="window.open(sc.url,'_blank'); launcherOpen=false; drawerOpen=false" class="flex flex-col items-center gap-1.5 rounded-[14px] p-1 transition hover:bg-white/10">
                                            <span class="grid h-[54px] w-[54px] place-items-center rounded-[16px] border border-white/10 bg-white/10">
                                                <span class="icon text-[26px]" style="color:var(--c-accent-a)" x-text="sc.icon || 'link'"></span>
                                            </span>
                                            <span class="text-[10px] font-bold text-white/90 truncate w-full text-center" x-text="sc.name"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </template>

                        {{-- Materi menus --}}
                        <p class="mb-2 mt-5 px-1 text-[11px] font-extrabold uppercase tracking-[0.16em] text-white/55">Materi Minangkabau</p>
                        <div class="space-y-1.5">
                            <template x-for="(k, idx) in (materi.kategori || []).filter(k => !launcherQuery || (k.nama + ' ' + JSON.stringify(k.subkategori||[])).toLowerCase().includes(launcherQuery.toLowerCase()))" :key="k.id">
                                <button @click="openMateri(k.id); launcherOpen=false; drawerOpen=false; launcherQuery=''" class="flex w-full items-center gap-3 rounded-[14px] border border-white/8 bg-white/6 px-3 py-2.5 text-left transition hover:bg-white/10">
                                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-[10px] text-[11px] font-extrabold text-[#232235]" style="background:linear-gradient(135deg,var(--c-accent-a),var(--c-accent-b))" x-text="idx+1"></span>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-bold text-white/92" x-text="k.nama"></p>
                                        <p class="truncate text-[10px] font-semibold text-white/45" x-text="(k.subkategori||[]).length + ' submateri • buka menu materi'"></p>
                                    </div>
                                    <span class="icon text-[18px] text-white/35">chevron_right</span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <p class="mt-3 text-center text-[11px] font-semibold text-white/75">Ctrl+K buka/tutup • geser atas untuk laci aplikasi</p>
    </div>
</div>
