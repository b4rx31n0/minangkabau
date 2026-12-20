@php
    $desktopConfig = [
        'initialWorkspace' => (session('contact_success') || $errors->any()) ? 5 : 1,
        'notifOpen' => (bool) (session('contact_success') || $errors->any()),
        'workspaces' => [
            ['id' => 1, 'name' => 'Home', 'icon' => 'home'],
            ['id' => 2, 'name' => 'Tentang', 'icon' => 'diversity_2'],
            ['id' => 3, 'name' => 'Eksplor Budaya', 'icon' => 'museum'],
            ['id' => 4, 'name' => 'Peta Budaya', 'icon' => 'map'],
            ['id' => 5, 'name' => 'Proyek & Kontak', 'icon' => 'folder_open'],
        ],
        'wallpapers' => [
            ['name' => 'Wallpaper Utama', 'url' => '/images/wallpaper-default.png'],
            ['name' => 'Galungan', 'url' => '/images/wallpaper-galungan.jpg'],
            ['name' => 'Wayang Kulit', 'url' => '/images/wallpaper-wayang-kulit.jpg'],
            ['name' => 'Wayang Puppet', 'url' => '/images/wallpaper-wayang-puppet.jpg'],
            ['name' => 'Alam Minang', 'url' => '/images/wallpaper-alam.jpg'],
            ['name' => 'Budaya Nusantara', 'url' => '/images/wallpaper-budaya.jpg'],
        ],
        'materi' => $materi,
        'windows' => array_values(array_filter(array_merge([
            ['id' => 'welcome',   'title' => 'Welcome',            'workspace' => 1, 'open' => true,  'x' => 420, 'y' => 90,  'w' => 700, 'h' => 460],
            ['id' => 'quick',     'title' => 'Quick Info',         'workspace' => 1, 'open' => false, 'x' => 700, 'y' => 24,  'w' => 360, 'h' => 300],
            ['id' => 'terminal',  'title' => 'Terminal',           'workspace' => 1, 'open' => false, 'x' => 700, 'y' => 340, 'w' => 500, 'h' => 320],
            ['id' => 'chat',      'title' => 'Chat AI Budaya',     'workspace' => 1, 'open' => false, 'x' => 1080,'y' => 24,  'w' => 430, 'h' => 640],
            ['id' => 'wallpaper', 'title' => 'Wallpaper & Palet',  'workspace' => 1, 'open' => false, 'x' => 90,  'y' => 70,  'w' => 580, 'h' => 560],
            ['id' => 'google',    'title' => 'Google',             'workspace' => 1, 'open' => false, 'x' => 120, 'y' => 40,  'w' => 760, 'h' => 620],
            ['id' => 'youtube',   'title' => 'YouTube',            'workspace' => 1, 'open' => false, 'x' => 140, 'y' => 30,  'w' => 860, 'h' => 640],
            ['id' => 'settings-app', 'title' => 'Pengaturan',      'workspace' => 1, 'open' => false, 'x' => 160, 'y' => 80,  'w' => 540, 'h' => 500],
            ['id' => 'materi',    'title' => 'Materi Budaya Minang','workspace' => 2, 'open' => false, 'x' => 40,  'y' => 20,  'w' => 980, 'h' => 700],
        ], collect(($materi['kategori'] ?? []))->values()->map(function($k, $i){
            return ['id' => 'materi-'.$k['id'], 'title' => $k['nama'], 'workspace' => 2, 'open' => false, 'x' => 70 + ($i%5)*30, 'y' => 30 + ($i%6)*20, 'w' => 860, 'h' => 640];
        })->all(), [
            ['id' => 'about',     'title' => 'Tentang ProtoDev',   'workspace' => 2, 'open' => true,  'x' => 60,  'y' => 30,  'w' => 760, 'h' => 620],
            ['id' => 'misi',      'title' => 'Misi & Nilai',       'workspace' => 2, 'open' => true,  'x' => 840, 'y' => 50,  'w' => 420, 'h' => 470],
            ['id' => 'motifs',    'title' => 'Jelajah Motif',      'workspace' => 3, 'open' => true,  'x' => 30,  'y' => 20,  'w' => 760, 'h' => 640],
            ['id' => 'budaya',    'title' => 'Jelajah Budaya',     'workspace' => 3, 'open' => true,  'x' => 810, 'y' => 20,  'w' => 520, 'h' => 640],
            ['id' => 'kuis',      'title' => 'Kuis Budaya',        'workspace' => 3, 'open' => false, 'x' => 180, 'y' => 60,  'w' => 700, 'h' => 560],
            ['id' => 'miniworld', 'title' => 'Miniworld',          'workspace' => 3, 'open' => false, 'x' => 100, 'y' => 30,  'w' => 980, 'h' => 700],
            ['id' => 'map',       'title' => 'Peta Budaya Minang', 'workspace' => 4, 'open' => true,  'x' => 40,  'y' => 20,  'w' => 860, 'h' => 620],
            ['id' => 'lokasi',    'title' => 'Destinasi Budaya',   'workspace' => 4, 'open' => true,  'x' => 930, 'y' => 40,  'w' => 380, 'h' => 560],
            ['id' => 'projects',  'title' => 'Proyek Inovasi',     'workspace' => 5, 'open' => true,  'x' => 40,  'y' => 20,  'w' => 860, 'h' => 560],
            ['id' => 'contact',   'title' => 'Kontak',             'workspace' => 5, 'open' => true,  'x' => 930, 'y' => 20,  'w' => 430, 'h' => 560],
            ['id' => 'socials',   'title' => 'Sosial & Kredit',    'workspace' => 5, 'open' => false, 'x' => 940, 'y' => 60,  'w' => 360, 'h' => 320],
        ]))),
    ];
    $name = $profile?->name ?? 'ProtoDev';
    $role = $profile?->role ?? 'Tim Inovasi AI Budaya';
    $headline = $profile?->headline ?? 'Inovasi Kecerdasan Buatan untuk Meningkatkan Literasi Budaya Minangkabau.';
    $bio = $profile?->bio ?? '';
    $location = $profile?->location ?? 'Sumatera Barat, Indonesia';
    $avatar = $profile?->avatar_text ?? 'PD';
    $initial = strtoupper(mb_substr($name, 0, 1));
@endphp

<x-layouts.desktop :title="$name . ' — ProtoDev Desktop'" :profile="$profile" :desktopConfig="$desktopConfig">

    {{-- WORKSPACE 1: HOME --}}
    <x-window id="welcome" title="Welcome" icon="waving_hand" :workspace="1" :x="40" :y="30" :width="640">
        <div class="flex flex-col gap-5">
            <div class="flex items-start gap-4">
                <div class="accent-gradient grid h-16 w-16 shrink-0 place-items-center rounded-[16px] border-2 border-[#555473] shadow-[0_3px_0_0_#555473]">
                    <span class="text-2xl font-black text-[#232235]">{{ $avatar }}</span>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.18em]" style="color:var(--c-ink-sub)">ProtoDev / Budaya Minangkabau</p>
                    <h1 class="mt-1 text-2xl font-black tracking-tight md:text-3xl" style="color:var(--c-ink)">
                        {{ $name }}
                    </h1>
                    <p class="mt-2 text-sm font-semibold leading-relaxed" style="color:var(--c-ink-sub)">
                        {{ $headline }}
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <span class="chip inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold">
                    <span class="icon text-[15px]">psychology</span>AI & Budaya
                </span>
                <span class="chip inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold">
                    <span class="icon text-[15px]">location_on</span>{{ $location }}
                </span>
                <span class="chip inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold">
                    <span class="icon text-[15px]">menu_book</span>Literasi Budaya
                </span>
            </div>

            <div class="rounded-[12px] border-2 border-[var(--c-divider)] p-4" style="background:var(--c-surface-hover)">
                <p class="text-sm leading-relaxed" style="color:var(--c-ink)">
                    Kami membangun inovasi <span class="font-extrabold">Kecerdasan Buatan</span> untuk membantu generasi muda mengenal,
                    memahami, dan melestarikan <span class="font-extrabold">budaya Minangkabau</span> secara interaktif.
                </p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <button @click="switchWorkspace(2)" class="keycap-btn inline-flex items-center gap-2 px-4 py-2 text-sm font-bold">
                        <span class="icon text-[18px]">diversity_2</span>Tentang
                    </button>
                    <button @click="switchWorkspace(3)" class="keycap-btn inline-flex items-center gap-2 px-4 py-2 text-sm font-bold">
                        <span class="icon text-[18px]">museum</span>Eksplor Budaya
                    </button>
                    <button @click="switchWorkspace(5); openWindow('projects')" class="keycap-btn inline-flex items-center gap-2 px-4 py-2 text-sm font-bold">
                        <span class="icon text-[18px]">folder_open</span>Proyek
                    </button>
                    <button @click="switchWorkspace(4); openWindow('map')" class="keycap-btn inline-flex items-center gap-2 px-4 py-2 text-sm font-bold">
                        <span class="icon text-[18px]">map</span>Peta Budaya
                    </button>
                    <button @click="openWindow('wallpaper')" class="keycap-btn inline-flex items-center gap-2 px-4 py-2 text-sm font-bold">
                        <span class="icon text-[18px]">wallpaper</span>Wallpaper
                    </button>
                    <button @click="openWindow('chat')" class="keycap-btn inline-flex items-center gap-2 px-4 py-2 text-sm font-bold">
                        <span class="icon text-[18px]">smart_toy</span>Chat AI
                    </button>
                    <button @click="openMateri(null)" class="keycap-btn inline-flex items-center gap-2 px-4 py-2 text-sm font-bold">
                        <span class="icon text-[18px]">school</span>Materi
                    </button>
                    <a href="{{ route('game.hub') }}" class="keycap-btn inline-flex items-center gap-2 px-4 py-2 text-sm font-bold">
                        <span class="icon text-[18px]">stadia_controller</span>Game
                    </a>
                </div>
            </div>

            <p class="text-[11px] font-semibold" style="color:var(--c-ink-sub)">
                Tip: <kbd class="rounded border border-[var(--c-divider)] px-1.5 py-0.5 font-bold">Ctrl+K</kbd> launcher,
                <kbd class="rounded border border-[var(--c-divider)] px-1.5 py-0.5 font-bold">Alt+1..5</kbd> workspace,
                <kbd class="rounded border border-[var(--c-divider)] px-1.5 py-0.5 font-bold">Esc</kbd> tutup.
            </p>
        </div>
    </x-window>

    <x-window id="quick" title="Quick Info" icon="info" :workspace="1" :x="720" :y="40" :width="360">
        <div class="space-y-3">
            <div class="flex items-center justify-between gap-3 rounded-[10px] border-2 border-[var(--c-divider)] p-3" style="background:var(--c-surface-hover)">
                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-wide" style="color:var(--c-ink-sub)">Sekarang</p>
                    <p class="mt-1 text-2xl font-black tabular-nums" style="color:var(--c-ink)" x-text="clock"></p>
                    <p class="text-xs font-semibold" style="color:var(--c-ink-sub)" x-text="date"></p>
                </div>
                <span class="accent-gradient grid h-12 w-12 place-items-center rounded-[12px] border-2 border-[#555473] shadow-[0_2px_0_0_#555473]">
                    <span class="icon icon-fill text-[24px] text-[#232235]">schedule</span>
                </span>
            </div>

            <div class="rounded-[10px] border-2 border-[var(--c-divider)] p-3">
                <p class="text-[11px] font-extrabold uppercase tracking-wide" style="color:var(--c-ink-sub)">Fokus</p>
                <div class="mt-2 space-y-2 text-sm font-semibold">
                    <div class="flex items-center gap-2"><span class="icon text-[17px]" style="color:var(--c-accent-b)">psychology</span>AI untuk literasi budaya</div>
                    <div class="flex items-center gap-2"><span class="icon text-[17px]" style="color:var(--c-accent-a)">temple_buddhist</span>Pelestarian Minangkabau</div>
                    <div class="flex items-center gap-2"><span class="icon text-[17px]" style="color:#FFB74D">school</span>Edukasi interaktif</div>
                </div>
            </div>

            <button @click="cycleTheme()" class="keycap-btn flex w-full items-center justify-between gap-3 px-4 py-3 text-sm font-bold">
                <span class="flex items-center gap-2"><span class="icon text-[18px]">palette</span>Mode tema</span>
                <span class="chip px-2 py-0.5 text-[11px]" x-text="themeLabel()"></span>
            </button>
        </div>
    </x-window>

    <x-window id="terminal" title="Terminal — fastfetch" icon="terminal" :workspace="1" :x="720" :y="320" :width="470">
        <div class="rounded-[10px] border-2 border-[#3d3d52] bg-[#1f1e2e] p-4 font-mono text-[12px] leading-relaxed text-[#d9fff6] shadow-[inset_0_0_0_1px_rgba(255,255,255,0.06)]">
            <div class="flex gap-4">
                <pre class="hidden select-none text-[11px] leading-[1.15] sm:block" style="color:var(--c-accent-a)">
      /\
     /  \
    /\   \
   /  \   \
  /    \   \
 /  /\  \  /\
/__/_ \__\/  \
\   \ /  /\  /
 \   /  /  \/
  \ /  /\
   \  /  \
    \/____\
                </pre>
                <div class="min-w-0 flex-1">
                    <p><span style="color:var(--c-accent-a)" class="font-bold">protodev</span><span class="text-white/50">@</span><span style="color:var(--c-accent-b)" class="font-bold">minangkabau</span></p>
                    <p class="text-white/30">---------------------------</p>
                    <p><span style="color:var(--c-accent-a)" class="font-bold">OS</span><span class="text-white/50">: </span><span class="text-white/90">ProtoDev Desktop Web</span></p>
                    <p><span style="color:var(--c-accent-a)" class="font-bold">Project</span><span class="text-white/50">: </span><span class="text-white/90">Literasi Budaya Minangkabau</span></p>
                    <p><span style="color:var(--c-accent-a)" class="font-bold">Focus</span><span class="text-white/50">: </span><span class="text-white/90">Inovasi Kecerdasan Buatan</span></p>
                    <p><span style="color:var(--c-accent-a)" class="font-bold">Theme</span><span class="text-white/50">: </span><span class="text-white/90" x-text="themeLabel() + (palette ? ' + Custom Palette' : ' + Virtual Singer')"></span></p>
                    <p><span style="color:var(--c-accent-a)" class="font-bold">Wallpaper</span><span class="text-white/50">: </span><span class="text-white/90" x-text="(wallpapers.find(w=>w.url===currentWallpaper)?.name) || 'Custom'"></span></p>
                    <p><span style="color:var(--c-accent-a)" class="font-bold">Locale</span><span class="text-white/50">: </span><span class="text-white/90">id_ID / Minangkabau</span></p>
                    <div class="mt-2 flex gap-1.5">
                        <span class="inline-block h-3 w-3 rounded-sm" style="background:var(--c-accent-a)"></span>
                        <span class="inline-block h-3 w-3 rounded-sm" style="background:var(--c-accent-b)"></span>
                        <span class="inline-block h-3 w-3 rounded-sm" style="background:var(--c-border)"></span>
                        <span class="inline-block h-3 w-3 rounded-sm" style="background:#FFB74D"></span>
                        <span class="inline-block h-3 w-3 rounded-sm" style="background:#FF75AC"></span>
                        <span class="inline-block h-3 w-3 rounded-sm bg-white/80"></span>
                    </div>
                </div>
            </div>
            <p class="mt-3 flex items-center"><span style="color:var(--c-accent-a)">protodev</span><span class="text-white/50">@</span><span style="color:var(--c-accent-b)">minang</span><span class="text-white/50">:~$</span> <span class="ml-2 inline-block h-4 w-2 animate-pulse rounded-[1px]" style="background:var(--c-accent-b)"></span></p>
        </div>
    </x-window>

    <x-window id="wallpaper" title="Wallpaper & Palet Warna" icon="wallpaper" :workspace="1" :x="80" :y="70" :width="560">
        <div class="space-y-4">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-[0.18em]" style="color:var(--c-ink-sub)">Ganti Wallpaper</p>
                <p class="mt-1 text-sm font-semibold" style="color:var(--c-ink-sub)">Pilih wallpaper, lalu buat palet warna yang mengikuti warna wallpaper.</p>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                <template x-for="wp in wallpapers" :key="wp.url">
                    <button @click="applyWallpaper(wp.url)" class="group relative overflow-hidden rounded-[10px] border-2 text-left transition"
                        :style="currentWallpaper === wp.url ? 'border-color: var(--c-accent-a); box-shadow: 0 0 0 2px var(--c-accent-a);' : 'border-color: #555473;'">
                        <div class="aspect-[16/10] bg-cover bg-center" :style="`background-image:url('${wp.url}')`"></div>
                        <div class="flex items-center justify-between gap-2 px-2 py-1.5" style="background:var(--c-surface)">
                            <span class="truncate text-[11px] font-bold" x-text="wp.name"></span>
                            <span class="icon text-[14px]" x-show="currentWallpaper === wp.url" style="color:var(--c-accent-b)">check_circle</span>
                        </div>
                    </button>
                </template>
            </div>

            <div class="rounded-[10px] border-2 border-[var(--c-divider)] p-3" style="background:var(--c-surface-hover)">
                <label class="mb-1 block text-xs font-extrabold">URL wallpaper kustom</label>
                <div class="flex gap-2">
                    <input x-model="customWallpaper" type="url" placeholder="https://..." class="min-w-0 flex-1 rounded-[8px] border-2 border-[#555473] px-3 py-2 text-sm font-semibold outline-none" style="background:var(--c-surface);color:var(--c-ink)">
                    <button @click="setCustomWallpaper()" class="keycap-btn px-3 py-2 text-xs font-bold">Terapkan</button>
                </div>
                <div class="mt-3 border-t border-[var(--c-divider)] pt-3">
                    <label class="mb-1 block text-xs font-extrabold">Upload wallpaper dari file</label>
                    <div class="flex flex-wrap items-center gap-2">
                        <label class="keycap-btn cursor-pointer px-3 py-2 text-xs font-bold">
                            Pilih File Wallpaper
                            <input type="file" accept="image/png,image/jpeg,image/webp,image/gif" class="hidden" @change="handleWallpaperUpload($event)">
                        </label>
                        <button @click="clearCustomWallpaperFile()" class="keycap-btn px-3 py-2 text-xs font-bold" x-show="wallpaperFileName">Hapus File</button>
                        <span class="text-[11px] font-semibold" style="color:var(--c-ink-sub)" x-text="wallpaperFileName ? ('Aktif: ' + wallpaperFileName) : 'PNG/JPG/WEBP/GIF, maks. 5MB'"></span>
                    </div>
                </div>
            </div>

            <div class="rounded-[10px] border-2 border-[var(--c-divider)] p-3" style="background:var(--c-surface-hover)">
                <p class="mb-2 text-xs font-extrabold">Tampilan Wallpaper</p>
                <div class="flex flex-wrap gap-2">
                    <button @click="setWallpaperFit('cover')" class="keycap-btn px-3 py-2 text-xs font-bold" :style="wallpaperFit==='cover' ? 'background:linear-gradient(135deg,var(--c-accent-a),var(--c-accent-b));color:#232235' : ''">Cover</button>
                    <button @click="setWallpaperFit('contain')" class="keycap-btn px-3 py-2 text-xs font-bold" :style="wallpaperFit==='contain' ? 'background:linear-gradient(135deg,var(--c-accent-a),var(--c-accent-b));color:#232235' : ''">Contain (tidak kepotong)</button>
                    <button @click="setWallpaperPosition('center center')" class="keycap-btn px-3 py-2 text-xs font-bold">Tengah</button>
                    <button @click="setWallpaperPosition('center top')" class="keycap-btn px-3 py-2 text-xs font-bold">Atas</button>
                    <button @click="setWallpaperPosition('center bottom')" class="keycap-btn px-3 py-2 text-xs font-bold">Bawah</button>
                </div>
                <p class="mt-2 text-[11px] font-semibold" style="color:var(--c-ink-sub)">Kalau wallpaper kepotong, pilih <b>Contain</b> atau atur posisi.</p>
            </div>

            <div class="rounded-[10px] border-2 border-[var(--c-divider)] p-4" style="background:var(--c-surface-hover)">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-extrabold">Color Palette dari Wallpaper</p>
                        <p class="text-[11px] font-semibold" style="color:var(--c-ink-sub)">Ambil warna dominan wallpaper lalu terapkan ke tema UI.</p>
                    </div>
                    <div class="flex gap-2">
                        <button @click="resetPalette()" class="keycap-btn px-3 py-2 text-xs font-bold">Reset</button>
                        <button @click="extractPalette()" class="keycap-btn accent-gradient px-3 py-2 text-xs font-extrabold !text-[#232235]" :disabled="isExtracting">
                            <span x-text="isExtracting ? 'Memproses...' : 'Buat Palet'"></span>
                        </button>
                    </div>
                </div>

                <div class="mt-3 flex flex-wrap items-center justify-between gap-3 rounded-[8px] border border-[var(--c-divider)] p-3" style="background:var(--c-surface)">
                    <p class="text-xs font-extrabold">Mode Transparan UI</p>
                    <button @click="toggleUiTransparency()" class="keycap-btn px-3 py-2 text-xs font-bold">
                        Status: <span x-text="uiTransparent ? 'Aktif' : 'Nonaktif'"></span>
                    </button>
                </div>

                <div class="mt-3 flex flex-wrap gap-2" x-show="palette">
                    <template x-for="(val, key) in (palette || {})" :key="key">
                        <div class="flex items-center gap-2 rounded-[8px] border border-[var(--c-divider)] px-2 py-1.5" style="background:var(--c-surface)" x-show="['border','accentA','accentB','deep','hoverTint','chipFill'].includes(key)">
                            <span class="h-5 w-5 rounded border border-[#555473]/30" :style="`background:${val}`"></span>
                            <span class="text-[10px] font-bold" style="color:var(--c-ink-sub)"><span x-text="key"></span></span>
                        </div>
                    </template>
                </div>
                <p class="mt-2 text-[11px] font-semibold" style="color:var(--c-ink-sub)" x-show="!palette">Belum ada palet kustom. Klik <span class="font-bold">Buat Palet</span>.</p>
            </div>
        </div>
    </x-window>

    <x-window id="chat" title="Chat AI Budaya Minang" icon="smart_toy" :workspace="1" :x="1080" :y="24" :width="430" :height="640">
        <div class="flex h-full min-h-[320px] flex-col">
            <div class="mb-3 rounded-[10px] border-2 border-[var(--c-divider)] p-3" style="background:var(--c-surface-hover)" x-data="{ showAvatarOptions: false }">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex min-w-0 items-center gap-3">
                        <img :src="aiAvatar()" alt="Avatar AI" class="h-12 w-12 shrink-0 rounded-[12px] border-2 border-[#555473] bg-[#FBF1DF] shadow-[0_2px_0_0_#555473] object-cover">
                        <div class="min-w-0">
                            <p class="text-sm font-extrabold" style="color:var(--c-ink)">Asisten Budaya Minang</p>
                            <p class="text-[11px] font-semibold" style="color:var(--c-ink-sub)">Tanya tentang adat, pepatah, sejarah, kuliner Minangkabau.</p>
                        </div>
                    </div>
                    <div class="flex shrink-0 items-center gap-2">
                        <img :src="userAvatar()" alt="Avatar kamu" class="h-10 w-10 rounded-full border-2 border-[#555473] bg-[#F3EFE8] object-cover shadow-[0_2px_0_0_var(--c-shadow)]" title="Avatar kamu">
                        <button type="button" @click="showAvatarOptions = !showAvatarOptions" class="keycap-btn grid h-9 w-9 place-items-center !p-0" :title="showAvatarOptions ? 'Sembunyikan opsi avatar' : 'Atur avatar'">
                            <span class="icon text-[18px]" x-text="showAvatarOptions ? 'expand_less' : 'person'"></span>
                        </button>
                    </div>
                </div>

                <div x-show="showAvatarOptions" x-cloak class="mt-3 grid gap-2 sm:grid-cols-2">
                    <div class="rounded-[8px] border border-[var(--c-divider)] p-2" style="background:var(--c-surface)">
                        <p class="text-[10px] font-extrabold uppercase tracking-[0.12em]" style="color:var(--c-ink-sub)">Avatar AI</p>
                        <button @click="toggleAiGender()" class="keycap-btn mt-2 w-full px-2 py-1.5 text-[11px] font-bold">
                            Gender: <span x-text="aiGenderLabel()"></span>
                        </button>
                    </div>
                    <div class="rounded-[8px] border border-[var(--c-divider)] p-2" style="background:var(--c-surface)">
                        <p class="text-[10px] font-extrabold uppercase tracking-[0.12em]" style="color:var(--c-ink-sub)">Avatar Kamu</p>
                        <div class="mt-2 flex flex-wrap gap-1.5">
                            <button type="button" @click="setUserAvatarChoice('')" class="rounded-[8px] border px-2 py-1 text-[10px] font-bold transition"
                                :style="userAvatarChoice === '' ? 'background:var(--c-hover-tint);border-color:var(--c-accent-a);color:var(--c-ink)' : 'background:var(--c-surface-hover);border-color:var(--c-divider);color:var(--c-ink-sub)'">
                                Default
                            </button>
                            <template x-for="opt in userAvatarOptions" :key="'chat-avatar-' + opt.key">
                                <button type="button" @click="setUserAvatarChoice(opt.key)" class="rounded-[8px] border p-0.5 transition"
                                    :title="opt.label"
                                    :style="userAvatarChoice === opt.key ? 'background:var(--c-hover-tint);border-color:var(--c-accent-a)' : 'background:var(--c-surface-hover);border-color:var(--c-divider)'">
                                    <img :src="opt.src" :alt="opt.label" class="h-7 w-7 rounded-[6px] object-cover">
                                </button>
                            </template>
                            <button type="button" @click="if (userAvatarCustom) setUserAvatarChoice('custom')" class="rounded-[8px] border p-0.5 transition"
                                title="Avatar upload"
                                :style="userAvatarChoice === 'custom' ? 'background:var(--c-hover-tint);border-color:var(--c-accent-a)' : 'background:var(--c-surface-hover);border-color:var(--c-divider)'">
                                <template x-if="userAvatarCustom">
                                    <img :src="userAvatarCustom" alt="Upload" class="h-7 w-7 rounded-[6px] object-cover">
                                </template>
                                <template x-if="!userAvatarCustom">
                                    <span class="grid h-7 w-7 place-items-center rounded-[6px] text-[9px] font-black" style="color:var(--c-ink-sub)">UP</span>
                                </template>
                            </button>
                        </div>
                        <div class="mt-2 flex flex-wrap gap-1.5">
                            <label class="keycap-btn cursor-pointer px-2 py-1 text-[10px] font-bold">
                                Upload
                                <input type="file" accept="image/png,image/jpeg,image/webp,image/gif" class="hidden" @change="handleUserAvatarUpload($event)">
                            </label>
                            <button type="button" x-show="userAvatarCustom" @click="clearCustomUserAvatar()" class="keycap-btn px-2 py-1 text-[10px] font-bold">Hapus</button>
                        </div>
                    </div>
                </div>
            </div>

            <div x-ref="chatLog" class="min-h-0 flex-1 space-y-3 overflow-auto rounded-[10px] border-2 border-[var(--c-divider)] p-3" style="background:var(--c-surface-hover)">
                <template x-for="(msg, idx) in chatMessages" :key="idx">
                    <div class="flex items-end gap-2" :class="msg.role === 'user' ? 'justify-end' : 'justify-start'">
                        <img x-show="msg.role !== 'user'" :src="aiAvatar()" alt="" class="h-8 w-8 shrink-0 rounded-full border border-[#555473] bg-[#FBF1DF] object-cover">
                        <div class="max-w-[78%] rounded-[12px] border-2 px-3 py-2 text-sm font-semibold leading-relaxed shadow-[0_2px_0_0_var(--c-shadow)]"
                             :style="msg.role === 'user'
                                ? 'background: linear-gradient(135deg, var(--c-accent-a), var(--c-accent-b)); color:#232235; border-color:#555473;'
                                : 'background: var(--c-surface); color: var(--c-ink); border-color:#555473;'">
                            <p class="mb-1 text-[10px] font-extrabold uppercase tracking-wide opacity-70" x-text="msg.role === 'user' ? 'Kamu' : 'AI Minang'"></p>
                            <p x-html="formatChat(msg.text)" class="whitespace-pre-line"></p>
                        </div>
                        <img x-show="msg.role === 'user'" :src="userAvatar()" alt="" class="h-8 w-8 shrink-0 rounded-full border border-[#555473] bg-[#F3EFE8] object-cover">
                    </div>
                </template>
                <div x-show="chatLoading" class="flex items-end gap-2 justify-start">
                    <img :src="aiAvatar()" alt="" class="h-8 w-8 shrink-0 rounded-full border border-[#555473] bg-[#FBF1DF] object-cover">
                    <div class="rounded-[12px] border-2 border-[#555473] px-3 py-2 text-sm font-semibold shadow-[0_2px_0_0_var(--c-shadow)]" style="background:var(--c-surface);color:var(--c-ink-sub)">
                        AI sedang mengetik...
                    </div>
                </div>
            </div>

            <form @submit.prevent="sendChat()" class="mt-3 flex gap-2">
                <input x-model="chatInput" type="text" placeholder="Tanya budaya Minangkabau..." maxlength="1000"
                    class="min-w-0 flex-1 rounded-[10px] border-2 border-[#555473] px-3 py-2.5 text-sm font-semibold outline-none shadow-[0_2px_0_0_var(--c-shadow)] focus:ring-2 focus:ring-[var(--c-accent-a)]"
                    style="background:var(--c-surface); color:var(--c-ink)">
                <button type="submit" class="keycap-btn accent-gradient grid h-[44px] w-[44px] place-items-center !rounded-[10px] !text-[#232235]" :disabled="chatLoading">
                    <span class="icon text-[20px]">send</span>
                </button>
            </form>
        </div>
    </x-window>

    <x-window id="google" title="Google" icon="search" :workspace="1" :x="120" :y="40" :width="860" :height="680">
        <div x-data="{
            q: '',
            loading: false,
            results: [],
            searched: false,
            message: '',
            googleUrl: '',
            viewerUrl: '',
            viewerTitle: '',
            openResult(r) {
                this.viewerTitle = r.title || r.host || 'Halaman';
                this.viewerUrl = '/browse?url=' + encodeURIComponent(r.url);
            },
            closeViewer() { this.viewerUrl=''; this.viewerTitle=''; },
            async search() {
                const query = this.q.trim();
                if (!query) return;
                this.loading = true;
                this.searched = true;
                this.message = '';
                this.results = [];
                this.viewerUrl = '';
                this.googleUrl = 'https://www.google.com/search?q=' + encodeURIComponent(query);
                try {
                    const res = await fetch('/search?q=' + encodeURIComponent(query), { headers: { 'Accept': 'application/json' }});
                    const data = await res.json();
                    this.results = data.results || [];
                    this.googleUrl = data.google_url || this.googleUrl;
                    this.message = data.message || '';
                } catch (e) {
                    this.message = 'Gagal mengambil hasil. Coba lagi.';
                } finally {
                    this.loading = false;
                }
            }
        }" class="mx-auto flex h-full min-h-0 max-w-4xl flex-col gap-4">
            <div class="pt-2 text-center">
                <div class="mb-5 flex items-center justify-center gap-1 text-5xl font-black tracking-tight">
                    <span style="color:#4285F4">G</span><span style="color:#EA4335">o</span><span style="color:#FBBC05">o</span><span style="color:#4285F4">g</span><span style="color:#34A853">l</span><span style="color:#EA4335">e</span>
                </div>
                <form @submit.prevent="search()" class="mx-auto flex max-w-2xl items-center gap-2 rounded-full border-2 border-[#555473] bg-[var(--c-surface)] px-4 py-2 shadow-[0_3px_0_0_var(--c-shadow)]">
                    <span class="icon text-[20px]" style="color:var(--c-ink-sub)">search</span>
                    <input x-model="q" type="text" placeholder="Cari di web..." class="min-w-0 flex-1 bg-transparent py-2 text-sm font-semibold outline-none" style="color:var(--c-ink)">
                    <button type="button" @click="q=''" x-show="q" class="grid h-8 w-8 place-items-center rounded-full hover:bg-black/5">
                        <span class="icon text-[18px]" style="color:var(--c-ink-sub)">close</span>
                    </button>
                    <button type="submit" class="keycap-btn rounded-full !px-4 !py-2 text-xs font-bold">Cari</button>
                </form>
                <div class="mt-3 flex flex-wrap items-center justify-center gap-2">
                    <template x-for="s in ['Budaya Minangkabau', 'Rumah Gadang', 'Motif songket Minang', 'Pepatah Minangkabau']" :key="s">
                        <button @click="q=s; search()" class="chip px-3 py-1.5 text-[11px] font-bold" x-text="s"></button>
                    </template>
                </div>
            </div>

            <div x-show="loading" class="py-8 text-center">
                <div class="mx-auto mb-3 h-8 w-8 animate-spin rounded-full border-4 border-[#e5e7eb] border-t-[#4285F4]"></div>
                <p class="text-sm font-semibold" style="color:var(--c-ink-sub)">Mencari hasil...</p>
            </div>

            <div x-show="!loading && searched && !viewerUrl" class="space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="text-xs font-semibold" style="color:var(--c-ink-sub)">
                        Hasil untuk: <span class="font-extrabold" style="color:var(--c-ink)" x-text="q"></span>
                    </p>
                    <button @click="openResult({title: 'Google: ' + q, url: googleUrl, host:'google.com'})" class="inline-flex items-center gap-1 text-[11px] font-bold underline" style="color:#4285F4">
                        <span class="icon text-[14px]">open_in_new</span>Buka Google di sini
                    </button>
                </div>

                <template x-if="message && results.length === 0">
                    <div class="rounded-[12px] border-2 border-[var(--c-divider)] p-4 text-sm font-semibold" style="background:var(--c-surface-hover);color:var(--c-ink-sub)">
                        <p x-text="message"></p>
                    </div>
                </template>

                <template x-for="(r, i) in results" :key="i">
                    <button @click="openResult(r)" class="block w-full rounded-[12px] border-2 border-[var(--c-divider)] p-4 text-left transition hover:-translate-y-[1px]" style="background:var(--c-surface-hover)">
                        <div class="flex items-center gap-2">
                            <span class="grid h-6 w-6 place-items-center rounded-full bg-white text-[10px] font-bold border border-[var(--c-divider)]" style="color:var(--c-ink-sub)" x-text="(r.host||'?')[0].toUpperCase()"></span>
                            <p class="truncate text-[11px] font-semibold" style="color:var(--c-ink-sub)" x-text="r.host"></p>
                        </div>
                        <h3 class="mt-2 text-base font-extrabold leading-snug" style="color:#1a73e8" x-text="r.title"></h3>
                        <p class="mt-1 text-sm leading-relaxed" style="color:var(--c-ink-sub)" x-text="r.snippet || r.url"></p>
                    </button>
                </template>
            </div>

            <div x-show="viewerUrl" class="flex min-h-0 flex-1 flex-col gap-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <button @click="closeViewer()" class="keycap-btn inline-flex items-center gap-2 px-3 py-2 text-xs font-bold">
                        <span class="icon text-[16px]">arrow_back</span>Kembali ke hasil
                    </button>
                    <p class="min-w-0 flex-1 truncate text-xs font-semibold" style="color:var(--c-ink-sub)" x-text="viewerTitle"></p>
                </div>
                <div class="min-h-[420px] flex-1 overflow-hidden rounded-[12px] border-2 border-[#555473] bg-white shadow-[0_3px_0_0_var(--c-shadow)]">
                    <iframe :src="viewerUrl" class="h-full min-h-[420px] w-full bg-white" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </x-window>

    <x-window id="youtube" title="YouTube" icon="play_circle" :workspace="1" :x="120" :y="20" :width="980" :height="700">
        <div x-data="{
            q: '',
            loading: false,
            results: [],
            currentEmbed: '',
            currentTitle: '',
            message: '',
            play(item) {
                this.currentEmbed = item.embed;
                this.currentTitle = item.title;
            },
            async search() {
                const query = this.q.trim();
                if (!query) return;
                this.loading = true;
                this.message = '';
                this.results = [];
                try {
                    const res = await fetch('/youtube/search?q=' + encodeURIComponent(query), { headers: { 'Accept': 'application/json' }});
                    const data = await res.json();
                    this.results = data.results || [];
                    this.message = data.message || (this.results.length === 0 ? 'Video tidak ditemukan.' : '');
                    if (this.results.length > 0) this.play(this.results[0]);
                } catch (e) {
                    this.message = 'Gagal mengambil data YouTube. Coba lagi.';
                } finally {
                    this.loading = false;
                }
            },
            openExternal() {
                const query = this.q.trim();
                const url = query ? ('https://www.youtube.com/results?search_query=' + encodeURIComponent(query)) : 'https://www.youtube.com';
                window.open(url, '_blank');
            }
        }" class="space-y-4">
            <div class="flex items-center gap-3">
                <div class="flex items-center gap-2">
                    <span class="grid h-9 w-9 place-items-center rounded-[10px] bg-[#FF0000] text-white shadow-[0_2px_0_0_#b30000]">
                        <span class="icon icon-fill text-[20px]">play_arrow</span>
                    </span>
                    <span class="text-xl font-black tracking-tight" style="color:var(--c-ink)">YouTube</span>
                </div>
                <form @submit.prevent="search()" class="flex min-w-0 flex-1 items-center gap-2">
                    <input x-model="q" type="text" placeholder="Cari video..." class="min-w-0 flex-1 rounded-full border-2 border-[#555473] px-4 py-2.5 text-sm font-semibold outline-none shadow-[0_2px_0_0_var(--c-shadow)]" style="background:var(--c-surface);color:var(--c-ink)">
                    <button type="submit" class="keycap-btn rounded-full !px-4 !py-2.5 text-sm font-bold">Cari</button>
                    <button type="button" @click="openExternal()" class="keycap-btn rounded-full !px-3 !py-2.5 text-sm font-bold" title="Buka di YouTube">
                        <span class="icon text-[18px]">open_in_new</span>
                    </button>
                </form>
            </div>

            <div class="flex flex-wrap gap-2">
                <template x-for="s in ['Budaya Minangkabau', 'Rumah Gadang', 'Tari Piring', 'Randai Minang', 'Kuliner Padang', 'Sejarah Minangkabau']" :key="s">
                    <button @click="q=s; search()" class="chip px-3 py-1.5 text-[11px] font-bold" x-text="s"></button>
                </template>
            </div>

            <div class="grid gap-4 lg:grid-cols-[1.6fr_1fr]">
                <div class="space-y-3">
                    <div class="overflow-hidden rounded-[14px] border-2 border-[#555473] bg-black shadow-[0_3px_0_0_var(--c-shadow)]">
                        <template x-if="currentEmbed">
                            <iframe :src="currentEmbed" class="aspect-video w-full" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy"></iframe>
                        </template>
                        <template x-if="!currentEmbed">
                            <div class="grid aspect-video place-items-center text-center text-white/75">
                                <div>
                                    <div class="mx-auto mb-3 grid h-16 w-16 place-items-center rounded-[18px] bg-[#FF0000] text-white">
                                        <span class="icon icon-fill text-[34px]">play_arrow</span>
                                    </div>
                                    <p class="text-base font-bold">Cari video YouTube</p>
                                    <p class="mt-1 text-sm text-white/60">Pilih video dari hasil pencarian untuk diputar di sini.</p>
                                </div>
                            </div>
                        </template>
                    </div>
                    <div>
                        <p class="text-base font-extrabold" style="color:var(--c-ink)" x-text="currentTitle || 'Belum ada video dipilih'"></p>
                        <p class="text-xs font-semibold" style="color:var(--c-ink-sub)" x-text="loading ? 'Mengambil hasil video...' : (message || 'Hasil video diambil dari YouTube.')"></p>
                    </div>
                </div>

                <div class="min-h-0 space-y-2 overflow-auto lg:max-h-[560px]">
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.18em]" style="color:var(--c-ink-sub)">Hasil</p>
                    <div x-show="loading" class="text-sm font-semibold" style="color:var(--c-ink-sub)">Mencari video...</div>
                    <template x-for="(r, i) in results" :key="r.id || i">
                        <button @click="play(r)" class="flex w-full gap-3 rounded-[10px] border-2 p-2 text-left transition hover:-translate-y-[1px]"
                            :style="currentEmbed === r.embed ? 'background:var(--c-hover-tint);border-color:var(--c-accent-a)' : 'background:var(--c-surface-hover);border-color:var(--c-divider)'">
                            <img :src="r.thumb" alt="" class="h-16 w-28 shrink-0 rounded-[8px] object-cover bg-black">
                            <div class="min-w-0">
                                <p class="line-clamp-2 text-sm font-bold" style="color:var(--c-ink)" x-text="r.title"></p>
                                <p class="mt-1 truncate text-[11px] font-semibold" style="color:var(--c-ink-sub)">YouTube</p>
                            </div>
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </x-window>

    <x-window id="settings-app" title="Pengaturan" icon="settings" :workspace="1" :x="160" :y="80" :width="540" :height="500">
        <div class="space-y-4">
            <div class="rounded-[12px] border-2 border-[var(--c-divider)] p-4" style="background:var(--c-surface-hover)">
                <p class="text-sm font-extrabold" style="color:var(--c-ink)">Tampilan</p>
                <div class="mt-3 flex flex-wrap gap-2">
                    <button @click="cycleTheme()" class="keycap-btn px-4 py-2 text-sm font-bold">Mode: <span x-text="themeLabel()"></span></button>
                    <button @click="openWindow('wallpaper')" class="keycap-btn px-4 py-2 text-sm font-bold">Wallpaper & Palet</button>
                    <button @click="resetPalette()" class="keycap-btn px-4 py-2 text-sm font-bold">Reset Palet</button>
                </div>
            </div>

            <div class="rounded-[12px] border-2 border-[var(--c-divider)] p-4" style="background:var(--c-surface-hover)">
                <p class="text-sm font-extrabold" style="color:var(--c-ink)">Avatar Chat</p>
                <p class="mt-1 text-xs font-semibold" style="color:var(--c-ink-sub)">Atur avatar AI dan avatar user. Avatar user bisa pakai default atau upload sendiri (juga bisa diatur langsung dari jendela Chat AI).</p>
                <div class="mt-3 flex flex-wrap items-center gap-3">
                    <button @click="toggleAiGender()" class="keycap-btn px-4 py-2 text-sm font-bold">
                        Gender AI: <span x-text="aiGenderLabel()"></span>
                    </button>
                    <div class="flex items-center gap-2 text-xs font-semibold" style="color:var(--c-ink-sub)">
                        <span class="inline-flex items-center gap-1"><img :src="aiAvatar()" class="h-7 w-7 rounded-full border border-[#555473] object-cover" alt="Avatar AI">AI</span>
                        <span>&harr;</span>
                        <span class="inline-flex items-center gap-1"><img :src="userAvatar()" class="h-7 w-7 rounded-full border border-[#555473] object-cover" alt="Avatar kamu">Kamu</span>
                    </div>
                </div>
                <div class="mt-3 flex flex-wrap gap-2">
                    <button @click="setUserAvatarChoice('')" class="keycap-btn px-3 py-2 text-xs font-bold">Avatar User: Default</button>
                    <label class="keycap-btn cursor-pointer px-3 py-2 text-xs font-bold">
                        Upload Avatar User
                        <input type="file" accept="image/png,image/jpeg,image/webp,image/gif" class="hidden" @change="handleUserAvatarUpload()">
                    </label>
                    <button @click="clearCustomUserAvatar()" class="keycap-btn px-3 py-2 text-xs font-bold" x-show="userAvatarCustom">Hapus Upload</button>
                </div>
                <p class="mt-2 text-[11px] font-semibold" style="color:var(--c-ink-sub)">Pilihan default/upload lengkap ada di jendela <span class="font-bold">Chat AI</span>.</p>
            </div>
            <div class="rounded-[12px] border-2 border-[var(--c-divider)] p-4" style="background:var(--c-surface-hover)">
                <p class="text-sm font-extrabold" style="color:var(--c-ink)">Infinity Desktop</p>
                <p class="mt-1 text-xs font-semibold" style="color:var(--c-ink-sub)">Kanvas desktop melebar ke samping (gaya niri). Aktif di layar desktop (≥ 1024px).</p>
                <div class="mt-3 flex flex-wrap items-center gap-2">
                    <button @click="toggleInfiniteDesktop()" class="keycap-btn px-4 py-2 text-sm font-bold">
                        Status: <span x-text="infiniteDesktop ? 'Aktif' : 'Nonaktif'"></span>
                    </button>
                    <button @click="zoomOut()" class="keycap-btn px-3 py-2 text-sm font-bold" :disabled="!infiniteDesktop">Zoom -</button>
                    <button @click="resetZoom()" class="keycap-btn px-3 py-2 text-sm font-bold" :disabled="!infiniteDesktop">100%</button>
                    <button @click="zoomIn()" class="keycap-btn px-3 py-2 text-sm font-bold" :disabled="!infiniteDesktop">Zoom +</button>
                    <span class="text-xs font-bold" style="color:var(--c-ink-sub)" x-text="Math.round(desktopZoom * 100) + '%'"></span>
                </div>
            </div>
            <div class="rounded-[12px] border-2 border-[var(--c-divider)] p-4" style="background:var(--c-surface-hover)">
                <p class="text-sm font-extrabold" style="color:var(--c-ink)">Aplikasi</p>
                <div class="mt-3 grid grid-cols-2 gap-2">
                    <button @click="openWindow('google')" class="keycap-btn px-3 py-2 text-sm font-bold text-left">Google</button>
                    <button @click="openWindow('chat')" class="keycap-btn px-3 py-2 text-sm font-bold text-left">Chat AI</button>
                    <button @click="openWindow('map')" class="keycap-btn px-3 py-2 text-sm font-bold text-left">Peta Budaya</button>
                    <button @click="openWindow('motifs')" class="keycap-btn px-3 py-2 text-sm font-bold text-left">Jelajah Motif</button>
                </div>
            </div>
            <div class="rounded-[12px] border-2 border-[var(--c-divider)] p-4" style="background:var(--c-surface-hover)">
                <p class="text-sm font-extrabold" style="color:var(--c-ink)">Aplikasi Desktop</p>
                <p class="mt-1 text-xs font-semibold" style="color:var(--c-ink-sub)">Install web app (PWA) atau buat shortcut sendiri dengan logo.</p>
                <div class="mt-3 flex flex-wrap gap-2">
                    <button @click="installApp()" class="keycap-btn px-4 py-2 text-sm font-bold inline-flex items-center gap-2">
                        <span class="icon text-[18px]">download</span>Install Aplikasi
                    </button>
                </div>
                <div class="mt-4 grid gap-2 md:grid-cols-3">
                    <input x-model="newShortcut.name" type="text" placeholder="Nama shortcut" class="rounded-[8px] border-2 border-[#555473] px-3 py-2 text-sm font-semibold outline-none" style="background:var(--c-surface);color:var(--c-ink)">
                    <input x-model="newShortcut.url" type="url" placeholder="https://contoh.com" class="rounded-[8px] border-2 border-[#555473] px-3 py-2 text-sm font-semibold outline-none" style="background:var(--c-surface);color:var(--c-ink)">
                    <div class="flex gap-2">
                        <input x-model="newShortcut.icon" type="text" placeholder="Icon (mis: link)" class="min-w-0 flex-1 rounded-[8px] border-2 border-[#555473] px-3 py-2 text-sm font-semibold outline-none" style="background:var(--c-surface);color:var(--c-ink)">
                        <button @click="addShortcut()" class="keycap-btn px-3 py-2 text-sm font-bold">Buat</button>
                    </div>
                </div>
                <div class="mt-3 space-y-2" x-show="customShortcuts.length > 0">
                    <template x-for="sc in customShortcuts" :key="sc.id">
                        <div class="flex items-center gap-2 rounded-[10px] border-2 border-[var(--c-divider)] px-3 py-2" style="background:var(--c-surface)">
                            <span class="icon text-[18px]" style="color:var(--c-accent-a)" x-text="sc.icon || 'link'"></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-bold" style="color:var(--c-ink)" x-text="sc.name"></p>
                                <p class="truncate text-[10px]" style="color:var(--c-ink-sub)" x-text="sc.url"></p>
                            </div>
                            <button @click="removeShortcut(sc.id)" class="keycap-btn grid h-8 w-8 place-items-center !rounded-[8px]"><span class="icon text-[16px]">close</span></button>
                        </div>
                    </template>
                </div>
            </div>

            <div class="rounded-[12px] border-2 border-[var(--c-divider)] p-4" style="background:var(--c-surface-hover)">
                <p class="text-sm font-extrabold" style="color:var(--c-ink)">Tentang Sistem</p>
                <p class="mt-2 text-sm font-semibold" style="color:var(--c-ink-sub)">ProtoDev Desktop — web interaktif untuk literasi budaya Minangkabau dengan bantuan AI.</p>
            </div>
        </div>
    </x-window>

    @php
        $materiSummaries = [
            'sejarah' => 'Mempelajari akar sejarah Minangkabau dari kerajaan, peninggalan, tambo, perjuangan, hingga pergerakan kemerdekaan.',
            'adat-sistem-sosial' => 'Memahami struktur sosial Minangkabau yang unik: matrilineal, nagari, penghulu, dan musyawarah.',
            'falsafah-kearifan-lokal' => 'Nilai hidup Minang seperti Alam Takambang Jadi Guru, kato nan ampek, dan sopan santun.',
            'bahasa-sastra' => 'Kekayaan bahasa Minang, kaba, pantun, pasambahan, hingga karya sastra modern.',
            'seni-pertunjukan' => 'Ragam seni tari, musik, silek, dan tradisi pertunjukan yang hidup di nagari.',
            'arsitektur' => 'Rumah Gadang, rangkiang, surau, dan makna ukiran dalam arsitektur Minangkabau.',
            'pakaian-kerajinan' => 'Busana adat, songket, sulaman, dan kerajinan yang merepresentasikan identitas Minang.',
            'kuliner' => 'Rendang, gulai, camilan, dan minuman khas sebagai bagian penting budaya kuliner Minang.',
            'upacara-tradisi' => 'Rangkaian upacara adat dari pernikahan, pengangkatan penghulu, hingga tradisi nagari.',
            'agama-pendidikan' => 'Perpaduan Islam dan adat, peran surau, ulama, dan lembaga pendidikan Minangkabau.',
            'tokoh' => 'Tokoh Minang yang berpengaruh dalam perjuangan, keagamaan, sastra, dan bangsa.',
            'geografi-destinasi' => 'Kota, danau, lembah, dan situs budaya yang menjadi wajah Ranah Minang.',
            'perantauan-diaspora' => 'Tradisi merantau dan jejak diaspora Minangkabau di nusantara hingga mancanegara.',
            'permainan-tradisional' => 'Permainan rakyat yang menumbuhkan kebersamaan, ketangkasan, dan keceriaan.',
            'referensi' => 'Buku, lembaga, dan sumber belajar untuk memperdalam pengetahuan budaya Minangkabau.',
        ];
    @endphp
    <x-window id="materi" title="Materi Budaya Minang" icon="school" :workspace="2" :x="40" :y="20" :width="980" :height="700">
        <div x-data="{ q: '', summaries: @js($materiSummaries) }" class="flex h-full min-h-0 flex-col gap-4 lg:flex-row">
            <div class="flex min-h-0 w-full flex-col rounded-[12px] border-2 border-[var(--c-divider)] lg:w-[320px]" style="background:var(--c-surface-hover)">
                <div class="border-b-2 border-[var(--c-divider)] p-3">
                    <p class="text-sm font-extrabold" style="color:var(--c-ink)">Daftar Materi</p>
                    <p class="mt-1 text-[11px] font-semibold" style="color:var(--c-ink-sub)">Pilih kategori untuk dipelajari.</p>
                    <input x-model="q" type="text" placeholder="Cari materi..." class="mt-3 w-full rounded-[8px] border-2 border-[#555473] px-3 py-2 text-sm font-semibold outline-none" style="background:var(--c-surface);color:var(--c-ink)">
                </div>
                <div class="min-h-0 flex-1 space-y-1 overflow-auto p-2">
                    <template x-for="(k, idx) in (materi.kategori || []).filter(k => !q || (k.nama + ' ' + JSON.stringify(k.subkategori||[])).toLowerCase().includes(q.toLowerCase()))" :key="k.id">
                        <button @click="selectedMateri = k.id" class="flex w-full items-center gap-3 rounded-[10px] border-2 px-3 py-2.5 text-left transition"
                            :style="selectedMateri===k.id ? 'background:var(--c-hover-tint);border-color:var(--c-accent-a)' : 'background:transparent;border-color:transparent'">
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-[10px] text-[11px] font-black" style="background:linear-gradient(135deg,var(--c-accent-a),var(--c-accent-b));color:#232235" x-text="idx+1"></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-bold" style="color:var(--c-ink)" x-text="k.nama"></p>
                                <p class="truncate text-[10px] font-semibold" style="color:var(--c-ink-sub)" x-text="(k.subkategori||[]).length + ' submateri'"></p>
                            </div>
                        </button>
                    </template>
                </div>
            </div>

            <div class="min-h-0 flex-1 overflow-auto rounded-[12px] border-2 border-[var(--c-divider)] p-4 md:p-5" style="background:var(--c-surface)">
                <template x-for="k in (materi.kategori || []).filter(x => x.id === selectedMateri)" :key="k.id">
                    <div>
                        <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <p class="text-[11px] font-extrabold uppercase tracking-[0.18em]" style="color:var(--c-ink-sub)">Materi Pembelajaran</p>
                                <h2 class="mt-1 text-2xl font-black" style="color:var(--c-ink)" x-text="k.nama"></h2>
                                <p class="mt-2 max-w-2xl text-sm leading-relaxed" style="color:var(--c-ink-sub)" x-text="summaries[k.id] || 'Pelajari materi budaya Minangkabau pada kategori ini.'"></p>
                            </div>
                            <button @click="openWindow('chat'); launcherQuery='';" class="keycap-btn inline-flex items-center gap-2 px-3 py-2 text-xs font-bold">
                                <span class="icon text-[16px]">smart_toy</span>Tanya AI
                            </button>
                        </div>

                        <div class="grid gap-3 md:grid-cols-2">
                            <template x-for="(sub, sidx) in (k.subkategori || [])" :key="sub.nama + sidx">
                                <div class="rounded-[12px] border-2 border-[var(--c-divider)] p-4" style="background:var(--c-surface-hover)">
                                    <div class="mb-2 flex items-center gap-2">
                                        <span class="grid h-7 w-7 place-items-center rounded-[8px] text-[10px] font-black" style="background:var(--c-accent-a);color:#232235" x-text="sidx+1"></span>
                                        <h3 class="text-sm font-extrabold" style="color:var(--c-ink)" x-text="sub.nama"></h3>
                                    </div>
                                    <p class="mb-3 text-xs leading-relaxed" style="color:var(--c-ink-sub)" x-show="sub.penjelasan" x-text="sub.penjelasan"></p>
                                    <div class="flex flex-wrap gap-2">
                                        <template x-for="(it, i) in (sub.item || [])" :key="it + i">
                                            <button @click="chatInput = 'Jelaskan tentang ' + it + ' dalam budaya Minangkabau'; openWindow('chat'); $nextTick(()=> { const el=$refs.chatLog; if(el) el.scrollTop=el.scrollHeight; })"
                                                class="chip rounded-full px-3 py-1.5 text-[11px] font-bold transition hover:opacity-80" :title="'Tanya AI tentang ' + it" x-text="it"></button>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div class="mt-4 rounded-[10px] border-2 border-[var(--c-divider)] p-3 text-[11px] font-semibold" style="background:var(--c-hover-tint);color:var(--c-ink-sub)">
                            Tip: klik item materi untuk langsung menanyakan ke <b>Chat AI Budaya</b>.
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </x-window>

    {{-- WORKSPACE 2: ABOUT --}}
    @foreach(($materi['kategori'] ?? []) as $kat)
        @php
            $icons = [
                'sejarah' => 'history_edu',
                'adat-sistem-sosial' => 'diversity_3',
                'falsafah-kearifan-lokal' => 'psychology',
                'bahasa-sastra' => 'translate',
                'seni-pertunjukan' => 'theater_comedy',
                'arsitektur' => 'roofing',
                'pakaian-kerajinan' => 'styler',
                'kuliner' => 'restaurant',
                'upacara-tradisi' => 'celebration',
                'agama-pendidikan' => 'mosque',
                'tokoh' => 'groups',
                'geografi-destinasi' => 'explore',
                'perantauan-diaspora' => 'flight_takeoff',
                'permainan-tradisional' => 'sports_esports',
                'referensi' => 'menu_book',
            ];
            $icon = $icons[$kat['id']] ?? 'school';
            $summary = $materiSummaries[$kat['id']] ?? 'Pelajari materi budaya Minangkabau pada kategori ini.';
            $totalItems = collect($kat['subkategori'] ?? [])->sum(fn($s) => count($s['item'] ?? []));
        @endphp
        <x-window :id="'materi-'.$kat['id']" :title="$kat['nama']" :icon="$icon" :workspace="2" :x="70" :y="30" :width="900" :height="660">
            <div class="space-y-4">
                <div class="flex flex-wrap items-start justify-between gap-3 rounded-[14px] border-2 border-[var(--c-divider)] p-4" style="background:var(--c-surface-hover)">
                    <div class="flex items-start gap-3">
                        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-[14px] border-2 border-[#555473] shadow-[0_2px_0_0_#555473]" style="background:linear-gradient(135deg,var(--c-accent-a),var(--c-accent-b))">
                            <span class="icon text-[24px] text-[#232235]">{{ $icon }}</span>
                        </span>
                        <div>
                            <p class="text-[11px] font-extrabold uppercase tracking-[0.18em]" style="color:var(--c-ink-sub)">Materi Pembelajaran</p>
                            <h2 class="mt-1 text-2xl font-black" style="color:var(--c-ink)">{{ $kat['nama'] }}</h2>
                            <p class="mt-2 max-w-3xl text-sm leading-relaxed" style="color:var(--c-ink-sub)">{{ $summary }}</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="chip px-3 py-1.5 text-[11px] font-bold">{{ count($kat['subkategori'] ?? []) }} submateri</span>
                        <span class="chip px-3 py-1.5 text-[11px] font-bold">{{ $totalItems }} poin</span>
                    </div>
                </div>

                <div class="grid gap-3 md:grid-cols-2">
                    @foreach(($kat['subkategori'] ?? []) as $sidx => $sub)
                        <div class="rounded-[12px] border-2 border-[var(--c-divider)] p-4" style="background:var(--c-surface)">
                            <div class="mb-2 flex items-center gap-2">
                                <span class="grid h-7 w-7 place-items-center rounded-[8px] text-[10px] font-black" style="background:var(--c-accent-a);color:#232235">{{ $sidx + 1 }}</span>
                                <h3 class="text-sm font-extrabold" style="color:var(--c-ink)">{{ $sub['nama'] }}</h3>
                            </div>
                            @if(!empty($sub['penjelasan']))
                                <p class="mb-3 text-xs leading-relaxed" style="color:var(--c-ink-sub)">{{ $sub['penjelasan'] }}</p>
                            @endif
                            <div class="flex flex-wrap gap-2">
                                @foreach(($sub['item'] ?? []) as $item)
                                    <button @click="chatInput = @js('Jelaskan tentang ' . $item . ' dalam budaya Minangkabau'); openWindow('chat'); $nextTick(()=> { const el=$refs.chatLog; if(el) el.scrollTop=el.scrollHeight; })"
                                        class="chip rounded-full px-3 py-1.5 text-[11px] font-bold transition hover:opacity-80" title="Tanya AI tentang {{ $item }}">{{ $item }}</button>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 rounded-[10px] border-2 border-[var(--c-divider)] p-3" style="background:var(--c-hover-tint)">
                    <p class="text-[11px] font-semibold" style="color:var(--c-ink-sub)">Klik item untuk bertanya ke Chat AI, atau buka menu materi lain dari launcher.</p>
                    <div class="flex gap-2">
                        <button @click="openWindow('chat')" class="keycap-btn px-3 py-2 text-xs font-bold">Tanya AI</button>
                        <button @click="openMateri(null)" class="keycap-btn px-3 py-2 text-xs font-bold">Semua Materi</button>
                    </div>
                </div>
            </div>
        </x-window>
    @endforeach

    <x-window id="about" title="Tentang ProtoDev" icon="diversity_2" :workspace="2" :x="60" :y="30" :width="760" :height="620">
        @php
            $materiSummariesAbout = [
                'sejarah' => 'Mengenal kerajaan, tambo, Perang Padri, hingga peran Minangkabau dalam kemerdekaan Indonesia.',
                'adat-sistem-sosial' => 'Memahami matrilineal, nagari, penghulu, dan sistem musyawarah yang menjaga harmoni masyarakat.',
                'falsafah-kearifan-lokal' => 'Belajar nilai hidup Minang: Alam Takambang Jadi Guru, kato nan ampek, raso jo pareso.',
                'bahasa-sastra' => 'Mengenal bahasa Minang, kaba, pantun, pasambahan, serta sastrawan Minangkabau.',
                'seni-pertunjukan' => 'Menjelajahi tari, musik tradisi, randai, silek, dan pertunjukan khas nagari.',
                'arsitektur' => 'Memahami Rumah Gadang, rangkiang, ukiran, dan simbol filosofi pada bangunan adat.',
                'pakaian-kerajinan' => 'Mengenal pakaian adat, songket, sulaman, dan kerajinan khas Minangkabau.',
                'kuliner' => 'Mengenal rendang dan kekayaan kuliner Minang sebagai warisan rasa dan budaya.',
                'upacara-tradisi' => 'Memahami prosesi adat seperti pernikahan, batagak penghulu, dan tradisi nagari.',
                'agama-pendidikan' => 'Melihat hubungan Islam, surau, ulama, dan tradisi pendidikan di Minangkabau.',
                'tokoh' => 'Mengenal tokoh Minang yang berkontribusi besar bagi agama, sastra, dan negara.',
                'geografi-destinasi' => 'Menjelajahi kota, danau, lembah, dan situs budaya di Ranah Minang.',
                'perantauan-diaspora' => 'Memahami budaya merantau dan jaringan diaspora Minangkabau di berbagai wilayah.',
                'permainan-tradisional' => 'Mengenal permainan rakyat yang melatih kebersamaan, sportivitas, dan kreativitas.',
                'referensi' => 'Menyediakan rujukan buku dan lembaga untuk belajar budaya Minangkabau lebih dalam.',
            ];
        @endphp
        <div class="space-y-5">
            <div class="flex flex-col gap-5 md:flex-row">
                <div class="flex shrink-0 flex-col items-center gap-3">
                    <div class="accent-gradient grid h-28 w-28 place-items-center rounded-[24px] border-2 border-[#555473] shadow-[0_4px_0_0_#555473]">
                        <span class="text-4xl font-black text-[#232235]">{{ $initial }}</span>
                    </div>
                    <span class="chip px-3 py-1 text-[11px] font-bold">{{ $location }}</span>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.18em]" style="color:var(--c-ink-sub)">Web Pembelajaran Budaya</p>
                    <h2 class="mt-1 text-2xl font-black" style="color:var(--c-ink)">{{ $name }}</h2>
                    <p class="mt-1 text-sm font-bold" style="color:#00a89a">{{ $role }}</p>
                    <div class="mt-4 space-y-3 text-sm leading-relaxed" style="color:var(--c-ink)">
                        @foreach(preg_split("/\n\s*\n/", $bio) as $paragraph)
                            @if(trim($paragraph) !== '')
                                <p>{{ trim($paragraph) }}</p>
                            @endif
                        @endforeach
                        <p>Web ini dirancang sebagai media pembelajaran interaktif untuk mengenal budaya Minangkabau secara lengkap: sejarah, adat, falsafah, bahasa, seni, arsitektur, kuliner, tokoh, hingga destinasi budaya. Pengguna bisa belajar lewat materi, peta, kuis, dan bertanya langsung ke AI.</p>
                    </div>
                </div>
            </div>

            <div class="rounded-[12px] border-2 border-[var(--c-divider)] p-4" style="background:var(--c-surface-hover)">
                <div class="mb-3 flex items-center justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-extrabold uppercase tracking-[0.18em]" style="color:var(--c-ink-sub)">Ringkasan Materi</p>
                        <h3 class="mt-1 text-lg font-black" style="color:var(--c-ink)">Apa saja yang bisa dipelajari</h3>
                    </div>
                    <button @click="openMateri(null)" class="keycap-btn px-3 py-2 text-xs font-bold">Buka Materi</button>
                </div>
                <div class="grid gap-3 md:grid-cols-2">
                    @foreach(($materi['kategori'] ?? []) as $kat)
                        <button @click="openMateri('{{ $kat['id'] }}')" class="rounded-[10px] border-2 border-[var(--c-divider)] p-3 text-left transition hover:-translate-y-[1px]" style="background:var(--c-surface)">
                            <p class="text-sm font-extrabold" style="color:var(--c-ink)">{{ $kat['nama'] }}</p>
                            <p class="mt-1 text-xs leading-relaxed" style="color:var(--c-ink-sub)">{{ $materiSummariesAbout[$kat['id']] ?? collect($kat['subkategori'])->pluck('nama')->take(3)->implode(', ') }}</p>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </x-window>

    <x-window id="misi" title="Misi & Nilai" icon="target" :workspace="2" :x="780" :y="70" :width="390">
        <div class="space-y-3">
            @foreach([
                ['icon' => 'psychology', 'title' => 'AI yang Bermakna', 'desc' => 'Menggunakan kecerdasan buatan untuk menjawab kebutuhan literasi budaya.'],
                ['icon' => 'menu_book', 'title' => 'Literasi Budaya', 'desc' => 'Membuat pengetahuan adat, pepatah, dan sejarah Minang mudah dipahami.'],
                ['icon' => 'diversity_3', 'title' => 'Akses untuk Semua', 'desc' => 'Mendorong pelajar dan generasi muda mengenal budaya lewat media digital.'],
                ['icon' => 'eco', 'title' => 'Pelestarian', 'desc' => 'Menjaga nilai budaya Minangkabau agar tetap hidup di era modern.'],
            ] as $m)
                <div class="flex gap-3 rounded-[10px] border-2 border-[var(--c-divider)] p-3" style="background:var(--c-surface-hover)">
                    <span class="accent-gradient grid h-9 w-9 shrink-0 place-items-center rounded-[9px] border-2 border-[#555473] shadow-[0_2px_0_0_#555473]">
                        <span class="icon text-[18px] text-[#232235]">{{ $m['icon'] }}</span>
                    </span>
                    <div>
                        <p class="text-sm font-extrabold" style="color:var(--c-ink)">{{ $m['title'] }}</p>
                        <p class="mt-0.5 text-xs font-semibold leading-relaxed" style="color:var(--c-ink-sub)">{{ $m['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </x-window>

    {{-- WORKSPACE 3: PROJECTS --}}
    <x-window id="projects" title="Proyek Inovasi" icon="folder_open" :workspace="3" :x="60" :y="30" :width="920">
        <div class="mb-4 flex items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-[0.18em]" style="color:var(--c-ink-sub)">Inovasi & Karya</p>
                <h2 class="mt-1 text-xl font-black" style="color:var(--c-ink)">Proyek ProtoDev</h2>
            </div>
            <span class="chip px-3 py-1 text-[11px] font-bold">{{ $projects->count() }} item</span>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @forelse($projects as $project)
                <article class="group rounded-[12px] border-2 border-[#555473] p-4 shadow-[0_3px_0_0_var(--c-shadow)] transition hover:-translate-y-[1px]" style="background:var(--c-surface-hover)">
                    <div class="flex items-start justify-between gap-3">
                        <div class="grid h-10 w-10 place-items-center rounded-[10px] border-2 border-[#555473] shadow-[0_2px_0_0_#555473]" style="background: {{ $project->color }}20;">
                            <span class="icon text-[20px]" style="color:#555473">{{ $project->icon }}</span>
                        </div>
                        <span class="icon text-[18px]" style="color:var(--c-ink-sub)">auto_awesome</span>
                    </div>
                    <h3 class="mt-3 text-base font-extrabold" style="color:var(--c-ink)">{{ $project->title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed" style="color:var(--c-ink-sub)">{{ $project->description }}</p>
                    <div class="mt-3 flex flex-wrap gap-1.5">
                        @foreach($project->tagList() as $tag)
                            <span class="rounded-full border border-[var(--c-divider)] px-2 py-0.5 text-[10px] font-bold" style="background:var(--c-surface); color:var(--c-ink-sub)">{{ $tag }}</span>
                        @endforeach
                    </div>
                </article>
            @empty
                <div class="rounded-[12px] border-2 border-dashed border-[var(--c-divider)] p-6 text-sm font-semibold" style="color:var(--c-ink-sub)">
                    Belum ada proyek. Tambahkan lewat seeder/database.
                </div>
            @endforelse
        </div>
    </x-window>

    {{-- WORKSPACE 3: EKSPLOR BUDAYA --}}
    <x-window id="motifs" title="Jelajah Motif Minangkabau" icon="pattern" :workspace="3" :x="30" :y="20" :width="760" :height="640">
        <div x-data="{
            q: '',
            kategori: 'all',
            selected: null,
            motifs: @js($motifs->map(fn($m) => [
                'nama' => $m->nama,
                'slug' => $m->slug,
                'kategori' => $m->kategori,
                'kategori_label' => $m->kategori_label,
                'ringkasan' => $m->ringkasan,
                'deskripsi' => $m->deskripsi,
                'filosofi' => $m->filosofi,
                'warna_dominan' => $m->warna_dominan,
                'ilustrasi' => $m->ilustrasi,
                'letak_penggunaan' => $m->letak_penggunaan,
                'fakta_unik' => $m->fakta_unik,
            ])),
            get filtered() {
                return this.motifs.filter(m => {
                    const okK = this.kategori === 'all' || m.kategori === this.kategori;
                    const hay = (m.nama + ' ' + m.ringkasan + ' ' + m.filosofi + ' ' + (m.warna_dominan||'')).toLowerCase();
                    const okQ = !this.q.trim() || hay.includes(this.q.toLowerCase());
                    return okK && okQ;
                });
            }
        }" class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.18em]" style="color:var(--c-ink-sub)">Songket & Ukiran</p>
                    <h2 class="text-xl font-black" style="color:var(--c-ink)">Koleksi Motif Minang</h2>
                </div>
                <span class="chip px-3 py-1 text-[11px] font-bold" x-text="filtered.length + ' motif'"></span>
            </div>

            <div class="flex flex-wrap gap-2">
                <template x-for="k in [{v:'all',l:'Semua'},{v:'songket',l:'Songket'},{v:'ukiran',l:'Ukiran'}]" :key="k.v">
                    <button @click="kategori=k.v" class="keycap-btn px-3 py-1.5 text-xs font-bold" :style="kategori===k.v ? 'background:linear-gradient(135deg,var(--c-accent-a),var(--c-accent-b));color:#232235' : ''" x-text="k.l"></button>
                </template>
                <input x-model="q" type="text" placeholder="Cari motif..." class="min-w-[160px] flex-1 rounded-[10px] border-2 border-[#555473] px-3 py-1.5 text-xs font-semibold outline-none" style="background:var(--c-surface);color:var(--c-ink)">
            </div>

            <template x-if="selected">
                <div class="rounded-[12px] border-2 border-[#555473] p-4 shadow-[0_3px_0_0_var(--c-shadow)]" style="background:var(--c-surface-hover)">
                    <div class="mb-3 flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[10px] font-extrabold uppercase tracking-wide" style="color:var(--c-ink-sub)" x-text="selected.kategori_label"></p>
                            <h3 class="text-lg font-black" style="color:var(--c-ink)" x-text="selected.nama"></h3>
                        </div>
                        <button @click="selected=null" class="keycap-btn grid h-8 w-8 place-items-center !rounded-[8px]"><span class="icon text-[16px]">close</span></button>
                    </div>
                    <div class="grid gap-4 md:grid-cols-[180px_1fr]">
                        <div class="grid place-items-center rounded-[10px] border-2 border-[var(--c-divider)] p-3" style="background:var(--c-surface)">
                            <img :src="'/images/' + selected.ilustrasi" :alt="selected.nama" class="max-h-40 w-full object-contain">
                        </div>
                        <div class="space-y-2 text-sm">
                            <p class="font-semibold" style="color:var(--c-ink)" x-text="selected.ringkasan"></p>
                            <p style="color:var(--c-ink-sub)"><span class="font-extrabold" style="color:var(--c-ink)">Filosofi:</span> <span x-text="selected.filosofi"></span></p>
                            <p style="color:var(--c-ink-sub)"><span class="font-extrabold" style="color:var(--c-ink)">Makna visual:</span> <span x-text="selected.deskripsi"></span></p>
                            <p x-show="selected.warna_dominan" style="color:var(--c-ink-sub)"><span class="font-extrabold" style="color:var(--c-ink)">Warna:</span> <span x-text="selected.warna_dominan"></span></p>
                            <p x-show="selected.letak_penggunaan" style="color:var(--c-ink-sub)"><span class="font-extrabold" style="color:var(--c-ink)">Penggunaan:</span> <span x-text="selected.letak_penggunaan"></span></p>
                        </div>
                    </div>
                </div>
            </template>

            <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                <template x-for="m in filtered" :key="m.slug">
                    <button @click="selected=m" class="group rounded-[12px] border-2 border-[#555473] p-3 text-left shadow-[0_3px_0_0_var(--c-shadow)] transition hover:-translate-y-[1px]" style="background:var(--c-surface-hover)">
                        <div class="mb-2 grid h-28 place-items-center rounded-[10px] border-2 border-[var(--c-divider)] p-2" style="background:var(--c-surface)">
                            <img :src="'/images/' + m.ilustrasi" :alt="m.nama" class="max-h-24 w-full object-contain">
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-sm font-extrabold" style="color:var(--c-ink)" x-text="m.nama"></p>
                            <span class="rounded-full border border-[var(--c-divider)] px-2 py-0.5 text-[9px] font-bold" style="color:var(--c-ink-sub)" x-text="m.kategori==='songket'?'Songket':'Ukiran'"></span>
                        </div>
                        <p class="mt-1 line-clamp-2 text-[11px] font-semibold leading-relaxed" style="color:var(--c-ink-sub)" x-text="m.ringkasan"></p>
                    </button>
                </template>
            </div>
        </div>
    </x-window>

    <x-window id="budaya" title="Jelajah Budaya & Pepatah" icon="menu_book" :workspace="3" :x="810" :y="20" :width="520" :height="640">
        <div x-data="{ q:'', kat:'Semua', selected:null, entries: @js($culturalEntries->map(fn($e)=>['judul'=>$e->judul,'kategori'=>$e->kategori,'ringkasan'=>$e->ringkasan,'deskripsi'=>$e->deskripsi])) ,
            get filtered(){ return this.entries.filter(e => (this.kat==='Semua' || e.kategori===this.kat) && (!this.q.trim() || (e.judul+' '+e.ringkasan+' '+e.deskripsi).toLowerCase().includes(this.q.toLowerCase()))).slice(0,30); }
        }" class="space-y-4">
            <div class="rounded-[12px] border-2 border-[#555473] p-4 shadow-[0_3px_0_0_var(--c-shadow)]" style="background:linear-gradient(135deg, color-mix(in srgb, var(--c-accent-a) 18%, transparent), color-mix(in srgb, var(--c-accent-b) 18%, transparent)), var(--c-surface);">
                <p class="text-[11px] font-extrabold uppercase tracking-[0.18em]" style="color:var(--c-ink-sub)">Pepatah Hari Ini</p>
                @if($proverb)
                    <p class="mt-2 text-base font-black" style="color:var(--c-ink)">“{{ $proverb->teks }}”</p>
                    <p class="mt-2 text-sm font-semibold" style="color:var(--c-ink-sub)">{{ $proverb->arti }}</p>
                @else
                    <p class="mt-2 text-sm font-semibold" style="color:var(--c-ink-sub)">Pepatah belum tersedia.</p>
                @endif
            </div>

            <div class="flex flex-wrap gap-2">
                <select x-model="kat" class="rounded-[10px] border-2 border-[#555473] px-3 py-1.5 text-xs font-bold" style="background:var(--c-surface);color:var(--c-ink)">
                    <option>Semua</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
                <input x-model="q" type="text" placeholder="Cari budaya..." class="min-w-[140px] flex-1 rounded-[10px] border-2 border-[#555473] px-3 py-1.5 text-xs font-semibold outline-none" style="background:var(--c-surface);color:var(--c-ink)">
            </div>

            <template x-if="selected">
                <div class="rounded-[12px] border-2 border-[#555473] p-4" style="background:var(--c-surface-hover)">
                    <div class="mb-2 flex items-start justify-between gap-2">
                        <div>
                            <span class="chip px-2 py-0.5 text-[10px] font-bold" x-text="selected.kategori"></span>
                            <h3 class="mt-2 text-base font-black" style="color:var(--c-ink)" x-text="selected.judul"></h3>
                        </div>
                        <button @click="selected=null" class="keycap-btn grid h-8 w-8 place-items-center !rounded-[8px]"><span class="icon text-[16px]">close</span></button>
                    </div>
                    <p class="text-sm font-semibold" style="color:var(--c-ink)" x-text="selected.ringkasan"></p>
                    <p class="mt-2 text-sm leading-relaxed whitespace-pre-line" style="color:var(--c-ink-sub)" x-text="selected.deskripsi"></p>
                </div>
            </template>

            <div class="space-y-2">
                <template x-for="(e, idx) in filtered" :key="idx">
                    <button @click="selected=e" class="w-full rounded-[10px] border-2 border-[var(--c-divider)] p-3 text-left transition hover:-translate-y-[1px]" style="background:var(--c-surface-hover)">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-sm font-extrabold" style="color:var(--c-ink)" x-text="e.judul"></p>
                            <span class="text-[10px] font-bold" style="color:var(--c-ink-sub)" x-text="e.kategori"></span>
                        </div>
                        <p class="mt-1 line-clamp-2 text-[11px] font-semibold" style="color:var(--c-ink-sub)" x-text="e.ringkasan"></p>
                    </button>
                </template>
            </div>
        </div>
    </x-window>

    <x-window id="kuis" title="Kuis Budaya Minang" icon="quiz" :workspace="3" :x="180" :y="60" :width="700" :height="560">
        <div x-data="{
            questions: [],
            idx: 0,
            score: 0,
            answered: null,
            done: false,
            started: false,
            pool: @js($motifs->map(fn($m)=>['q'=>'Motif apa ini?','name'=>$m->nama,'img'=>'/images/'.$m->ilustrasi,'hint'=>$m->ringkasan,'type'=>'motif'])),
            start() {
                const shuffled = [...this.pool].sort(()=>Math.random()-0.5).slice(0, Math.min(5, this.pool.length));
                this.questions = shuffled.map(item => {
                    const names = [...this.pool].map(p=>p.name).filter(n=>n!==item.name).sort(()=>Math.random()-0.5).slice(0,3);
                    const options = [...names, item.name].sort(()=>Math.random()-0.5);
                    return { ...item, options };
                });
                this.idx=0; this.score=0; this.answered=null; this.done=false; this.started=true;
            },
            answer(opt) {
                if (this.answered) return;
                this.answered = opt;
                if (opt === this.questions[this.idx].name) this.score += 20;
            },
            next() {
                if (this.idx < this.questions.length - 1) { this.idx++; this.answered=null; }
                else { this.done = true; }
            }
        }" class="space-y-4">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.18em]" style="color:var(--c-ink-sub)">Tebak Motif</p>
                    <h2 class="text-xl font-black" style="color:var(--c-ink)">Kuis Budaya Minang</h2>
                </div>
                <span class="chip px-3 py-1 text-[11px] font-bold" x-text="started ? ('Skor: ' + score) : '5 soal'"></span>
            </div>

            <template x-if="!started">
                <div class="rounded-[12px] border-2 border-[var(--c-divider)] p-6 text-center" style="background:var(--c-surface-hover)">
                    <div class="accent-gradient mx-auto grid h-16 w-16 place-items-center rounded-[18px] border-2 border-[#555473] shadow-[0_3px_0_0_#555473]">
                        <span class="icon icon-fill text-[30px] text-[#232235]">quiz</span>
                    </div>
                    <p class="mt-4 text-sm font-semibold" style="color:var(--c-ink-sub)">Uji pengetahuanmu tentang motif Minangkabau.</p>
                    <button @click="start()" class="keycap-btn accent-gradient mt-4 inline-flex items-center gap-2 px-5 py-2.5 text-sm font-extrabold !text-[#232235]">
                        <span class="icon text-[18px]">play_arrow</span>Mulai Kuis
                    </button>
                </div>
            </template>

            <template x-if="started && !done">
                <div class="space-y-4">
                    <div class="h-3 rounded-full border-2 border-[#555473] p-[2px]" style="background:var(--c-surface-hover)">
                        <div class="h-full rounded-full" style="background:linear-gradient(90deg,var(--c-accent-a),var(--c-accent-b))" :style="`width:${((idx+1)/questions.length)*100}%`"></div>
                    </div>
                    <div class="grid gap-4 md:grid-cols-[220px_1fr]">
                        <div class="grid place-items-center rounded-[12px] border-2 border-[var(--c-divider)] p-4" style="background:var(--c-surface-hover)">
                            <img :src="questions[idx].img" :alt="'Motif'" class="max-h-44 w-full object-contain">
                        </div>
                        <div>
                            <p class="mb-3 text-base font-black" style="color:var(--c-ink)">Motif apakah ini?</p>
                            <div class="grid gap-2">
                                <template x-for="opt in questions[idx].options" :key="opt">
                                    <button @click="answer(opt)" class="keycap-btn px-4 py-2.5 text-left text-sm font-bold"
                                        :style="answered
                                            ? (opt === questions[idx].name ? 'background:#d9f7e7;border-color:#3f8f5a' : (opt === answered ? 'background:#ffe3ea;border-color:#d96b8a' : ''))
                                            : ''"
                                        x-text="opt"></button>
                                </template>
                            </div>
                            <div x-show="answered" class="mt-3 rounded-[10px] border-2 border-[var(--c-divider)] p-3 text-sm" style="background:var(--c-surface-hover)">
                                <p class="font-bold" :style="answered===questions[idx].name ? 'color:#2e8b57' : 'color:#b84a63'" x-text="answered===questions[idx].name ? 'Benar!' : 'Belum tepat.'"></p>
                                <p class="mt-1 font-semibold" style="color:var(--c-ink-sub)" x-text="questions[idx].hint"></p>
                                <button @click="next()" class="keycap-btn mt-3 px-4 py-2 text-xs font-bold">Lanjut</button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

            <template x-if="done">
                <div class="rounded-[12px] border-2 border-[var(--c-divider)] p-6 text-center" style="background:var(--c-surface-hover)">
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.18em]" style="color:var(--c-ink-sub)">Hasil</p>
                    <p class="mt-2 text-4xl font-black" style="color:var(--c-ink)" x-text="score + ' / 100'"></p>
                    <p class="mt-2 text-sm font-semibold" style="color:var(--c-ink-sub)" x-text="score >= 80 ? 'Luar biasa! Kamu mengenal motif Minang dengan baik.' : (score >= 60 ? 'Bagus! Terus jelajahi koleksi motif ya.' : 'Ayo pelajari lagi lewat Jelajah Motif.')"></p>
                    <button @click="start()" class="keycap-btn mt-4 inline-flex items-center gap-2 px-5 py-2.5 text-sm font-extrabold">
                        <span class="icon text-[18px]">replay</span>Main lagi
                    </button>
                </div>
            </template>
        </div>
    </x-window>

    {{-- MINIWORD: Game pixel budaya Minangkabau --}}
    <x-window id="miniworld" title="Miniworld" icon="stadia_controller" :workspace="3" :x="100" :y="30" :width="980" :height="700">
        <div class="flex h-full min-h-0 flex-col gap-3"
             x-data="{
                isFs: false,
                focusGame() {
                    try { this.$refs.gameframe?.focus(); this.$refs.gameframe?.contentWindow?.focus(); } catch(e) {}
                },
                toggleFs() {
                    const el = this.$refs.miniwrap;
                    if (!document.fullscreenElement) { el?.requestFullscreen?.(); }
                    else { document.exitFullscreen?.(); }
                }
             }"
             x-init="
                const preventScroll = (e) => {
                    if (!isWindowVisible('miniworld')) return;
                    if (document.activeElement === $refs.gameframe && ['ArrowUp','ArrowDown','ArrowLeft','ArrowRight',' '].includes(e.key)) {
                        e.preventDefault();
                    }
                };
                window.addEventListener('keydown', preventScroll, { passive: false });
                const onFs = () => { isFs = !!document.fullscreenElement; };
                document.addEventListener('fullscreenchange', onFs);
                $nextTick(() => setTimeout(() => focusGame(), 250));
             "
             @click="focusGame()">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.18em]" style="color:var(--c-ink-sub)">Game Budaya Minangkabau</p>
                    <p class="text-sm font-semibold" style="color:var(--c-ink-sub)">Jelajahi nagari Minang dalam game pixel: sejarah, adat, seni, kuis, dan mini game.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <button @click.stop="launcherOpen = true" class="keycap-btn inline-flex items-center gap-2 px-3 py-2 text-xs font-bold">
                        <span class="icon text-[16px]">apps</span>Kembali ke menu aplikasi
                    </button>
                    <button @click.stop="toggleFs()" class="keycap-btn inline-flex items-center gap-2 px-3 py-2 text-xs font-bold">
                        <span class="icon text-[16px]" x-text="isFs ? 'fullscreen_exit' : 'fullscreen'"></span>
                        <span x-text="isFs ? 'Keluar layar penuh' : 'Layar penuh'"></span>
                    </button>
                </div>
            </div>
            <div x-ref="miniwrap" class="relative min-h-0 flex-1 overflow-hidden rounded-[12px] border-2 border-[var(--c-divider)]" style="background:#2A1810; min-height:520px;">
                <iframe
                    x-ref="gameframe"
                    src="{{ asset('miniworld/index.html') }}?v=8"
                    title="Miniworld"
                    loading="lazy"
                    allowfullscreen
                    tabindex="0"
                    @load="focusGame()"
                    class="block h-full w-full"
                    style="width:100%; height:100%; min-height:520px; border:0; background:#2A1810;"
                ></iframe>
            </div>
            <p class="text-[11px] font-semibold" style="color:var(--c-ink-sub)">Tip: klik area game lalu pakai panah/WASD untuk bergerak, E/Spasi untuk interaksi.</p>
        </div>
    </x-window>

    {{-- WORKSPACE 4: MAP --}}
    <x-window id="map" title="Peta Budaya Minangkabau" icon="map" :workspace="4" :x="40" :y="20" :width="900" :height="680">
        <div class="space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.18em]" style="color:var(--c-ink-sub)">Peta Interaktif</p>
                    <h2 class="text-lg font-black" style="color:var(--c-ink)">Jelajahi Ranah Minang</h2>
                </div>
                <a :href="'https://www.openstreetmap.org/search?query=' + encodeURIComponent(mapQuery || 'Sumatera Barat')" target="_blank" rel="noopener" class="keycap-btn inline-flex items-center gap-2 px-3 py-2 text-xs font-bold">
                    <span class="icon text-[16px]">open_in_new</span>Buka peta penuh
                </a>
            </div>

            <form @submit.prevent="searchMapLocation(mapQuery)" class="flex gap-2">
                <input x-model="mapQuery" type="text" placeholder="Cari destinasi budaya (contoh: Jam Gadang, Pagaruyung, Ngarai Sianok)..."
                    class="min-w-0 flex-1 rounded-[10px] border-2 border-[#555473] px-3 py-2.5 text-sm font-semibold outline-none shadow-[0_2px_0_0_var(--c-shadow)] focus:ring-2 focus:ring-[var(--c-accent-a)]"
                    style="background:var(--c-surface);color:var(--c-ink)">
                <button type="submit" class="keycap-btn px-4 py-2.5 text-sm font-bold inline-flex items-center gap-2">
                    <span class="icon text-[18px]">search</span>Cari
                </button>
            </form>

            <div class="overflow-hidden rounded-[12px] border-2 border-[#555473] shadow-[0_3px_0_0_var(--c-shadow)]">
                <iframe
                    title="Peta Budaya Minangkabau"
                    :src="mapEmbedUrl"
                    class="h-[360px] w-full md:h-[440px]"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <p class="text-[11px] font-semibold" style="color:var(--c-ink-sub)" x-text="mapLabel"></p>
        </div>
    </x-window>

    <x-window id="lokasi" title="Destinasi Budaya" icon="location_on" :workspace="4" :x="940" :y="60" :width="360">
        <div class="space-y-2">
            @foreach([
                ['name' => 'Istano Basa Pagaruyung', 'place' => 'Batusangkar', 'icon' => 'castle', 'note' => 'Ikon rumah gadang & sejarah kerajaan.'],
                ['name' => 'Jam Gadang', 'place' => 'Bukittinggi', 'icon' => 'schedule', 'note' => 'Landmark budaya kota Bukittinggi.'],
                ['name' => 'Ngarai Sianok', 'place' => 'Bukittinggi', 'icon' => 'landscape', 'note' => 'Lembah alam yang terkenal di Ranah Minang.'],
                ['name' => 'Pantai Air Manis', 'place' => 'Padang', 'icon' => 'waves', 'note' => 'Lokasi legenda Malin Kundang.'],
                ['name' => 'Desa Adat Nagari Sijunjung', 'place' => 'Sijunjung', 'icon' => 'holiday_village', 'note' => 'Kawasan pelestarian adat Minangkabau.'],
                ['name' => 'Museum Adityawarman', 'place' => 'Padang', 'icon' => 'museum', 'note' => 'Museum budaya Minangkabau di Padang.'],
                ['name' => 'Danau Maninjau', 'place' => 'Agam', 'icon' => 'water', 'note' => 'Danau indah di kawasan Ranah Minang.'],
            ] as $loc)
                <button @click="goToDestination(@js($loc['name']), @js($loc['place']))" class="flex w-full gap-3 rounded-[10px] border-2 border-[var(--c-divider)] p-3 text-left transition hover:-translate-y-[1px]" style="background:var(--c-surface-hover)">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-[9px] border-2 border-[#555473] bg-[var(--c-surface)] shadow-[0_2px_0_0_#555473]">
                        <span class="icon text-[18px]" style="color:var(--c-ink)">{{ $loc['icon'] }}</span>
                    </span>
                    <div class="min-w-0">
                        <p class="text-sm font-extrabold" style="color:var(--c-ink)">{{ $loc['name'] }}</p>
                        <p class="text-[11px] font-bold" style="color:#00a89a">{{ $loc['place'] }}</p>
                        <p class="mt-0.5 text-[11px] font-semibold leading-relaxed" style="color:var(--c-ink-sub)">{{ $loc['note'] }}</p>
                    </div>
                </button>
            @endforeach
        </div>
    </x-window>

    {{-- WORKSPACE 5: CONTACT --}}
    <x-window id="contact" title="Kontak" icon="mail" :workspace="5" :x="70" :y="30" :width="620">
        <div class="mb-4">
            <p class="text-[11px] font-extrabold uppercase tracking-[0.18em]" style="color:var(--c-ink-sub)">Hubungi</p>
            <h2 class="mt-1 text-xl font-black" style="color:var(--c-ink)">Kirim pesan ke ProtoDev</h2>
            <p class="mt-1 text-sm font-semibold" style="color:var(--c-ink-sub)">Punya ide, masukan, atau ingin berkolaborasi? Tulis pesan di sini.</p>
        </div>

        <form method="POST" action="{{ route('contact.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="mb-1 block text-xs font-extrabold" style="color:var(--c-ink)">Nama</label>
                <input name="name" value="{{ old('name') }}" required maxlength="80"
                    class="w-full rounded-[10px] border-2 border-[#555473] px-3 py-2.5 text-sm font-semibold outline-none shadow-[0_2px_0_0_var(--c-shadow)] focus:ring-2 focus:ring-[var(--c-accent-a)]"
                    style="background:var(--c-surface); color:var(--c-ink)" placeholder="Nama kamu">
            </div>
            <div>
                <label class="mb-1 block text-xs font-extrabold" style="color:var(--c-ink)">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required maxlength="120"
                    class="w-full rounded-[10px] border-2 border-[#555473] px-3 py-2.5 text-sm font-semibold outline-none shadow-[0_2px_0_0_var(--c-shadow)] focus:ring-2 focus:ring-[var(--c-accent-a)]"
                    style="background:var(--c-surface); color:var(--c-ink)" placeholder="nama@email.com">
            </div>
            <div>
                <label class="mb-1 block text-xs font-extrabold" style="color:var(--c-ink)">Pesan</label>
                <textarea name="message" required maxlength="2000" rows="5"
                    class="w-full rounded-[10px] border-2 border-[#555473] px-3 py-2.5 text-sm font-semibold outline-none shadow-[0_2px_0_0_var(--c-shadow)] focus:ring-2 focus:ring-[var(--c-accent-a)]"
                    style="background:var(--c-surface); color:var(--c-ink)" placeholder="Tulis pesanmu...">{{ old('message') }}</textarea>
            </div>
            <div class="flex items-center justify-between gap-3 pt-1">
                <p class="text-[11px] font-semibold" style="color:var(--c-ink-sub)">Pesan disimpan ke database.</p>
                <button type="submit" class="keycap-btn accent-gradient inline-flex items-center gap-2 px-5 py-2.5 text-sm font-extrabold !text-[#232235]">
                    <span class="icon text-[18px]">send</span>Kirim
                </button>
            </div>
        </form>
    </x-window>

    <x-window id="socials" title="Sosial & Kredit" icon="link" :workspace="5" :x="730" :y="70" :width="360">
        <div class="space-y-2">
            @forelse($socialLinks as $link)
                <a href="{{ $link->url }}" target="_blank" rel="noopener"
                   class="keycap-btn flex items-center gap-3 px-3 py-3 !rounded-[12px]">
                    <span class="grid h-9 w-9 place-items-center rounded-[9px] border-2 border-[#555473] shadow-[0_2px_0_0_#555473]" style="background:linear-gradient(135deg,color-mix(in srgb, var(--c-accent-a) 18%, transparent),color-mix(in srgb, var(--c-accent-b) 25%, transparent))">
                        <span class="icon text-[18px]" style="color:var(--c-ink)">{{ $link->icon }}</span>
                    </span>
                    <div class="min-w-0">
                        <p class="text-sm font-extrabold" style="color:var(--c-ink)">{{ $link->label }}</p>
                        <p class="truncate text-[11px] font-semibold" style="color:var(--c-ink-sub)">{{ $link->url }}</p>
                    </div>
                </a>
            @empty
                <p class="text-sm font-semibold" style="color:var(--c-ink-sub)">Belum ada link sosial.</p>
            @endforelse
        </div>

        <div class="mt-4 rounded-[10px] border-2 border-[var(--c-divider)] p-3" style="background:var(--c-surface-hover)">
            <p class="text-[11px] font-extrabold uppercase tracking-wide" style="color:var(--c-ink-sub)">Tentang</p>
            <p class="mt-1 text-xs font-semibold leading-relaxed" style="color:var(--c-ink-sub)">
                Dikembangkan oleh <span class="font-bold">ProtoDev</span> — inovasi AI untuk literasi budaya Minangkabau.
            </p>
        </div>
    </x-window>

</x-layouts.desktop>
