import Alpine from 'alpinejs';

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    Alpine.store('toast', {
        items: [],
        show(message, type = 'info') {
            const id = Date.now() + Math.random();
            this.items.push({ id, message, type });
            setTimeout(() => this.dismiss(id), 3200);
        },
        dismiss(id) {
            this.items = this.items.filter(t => t.id !== id);
        }
    });

    Alpine.data('desktop', (config = {}) => ({
        workspaces: config.workspaces || [],
        activeWorkspace: config.initialWorkspace || 1,
        themeMode: localStorage.getItem('protodev-theme') || 'light',
        launcherOpen: false,
        launcherQuery: '',
        notifOpen: config.notifOpen || false,
        clock: '',
        date: '',
        zTop: 20,
        windows: {},
        drag: null,

        // Wallpaper & palette
        wallpapers: config.wallpapers || [],
        currentWallpaper: localStorage.getItem('protodev-wallpaper') || (config.wallpapers?.[0]?.url || '/images/wallpaper-default.png'),
        customWallpaper: localStorage.getItem('protodev-wallpaper-custom') || '',
        wallpaperFit: localStorage.getItem('protodev-wallpaper-fit') || 'cover',
        wallpaperPosition: localStorage.getItem('protodev-wallpaper-position') || 'center center',
        palette: JSON.parse(localStorage.getItem('protodev-palette') || 'null'),
        paletteSource: localStorage.getItem('protodev-palette-source') || '',
        uiTransparent: localStorage.getItem('protodev-ui-transparent') === '1',
        wallpaperFileName: localStorage.getItem('protodev-wallpaper-filename') || '',
        isExtracting: false,

        // Infinity desktop (niri-style horizontal canvas)
        infiniteDesktop: localStorage.getItem('protodev-infinite-desktop') !== '0',
        desktopZoom: parseFloat(localStorage.getItem('protodev-desktop-zoom') || '1') || 1,
        infiniteDesktopBeforeMax: null,
        pan: null,
        isDesktop: window.innerWidth >= 1024,

        // Materi
        materi: config.materi || { kategori: [] },
        selectedMateri: (config.materi?.kategori?.[0]?.id) || null,
        materiQuery: '',

        // PWA / shortcuts
        installPrompt: null,
        canInstall: false,
        customShortcuts: JSON.parse(localStorage.getItem('protodev-shortcuts') || '[]'),
        newShortcut: { name: '', url: '', icon: 'link' },

        // Chat AI
        chatMessages: [
            { role: 'ai', text: 'Halo! Saya Asisten Budaya Minang AI (ProtoDev). Tanyakan apa saja tentang budaya Minangkabau: sejarah, adat, kuliner, seni, tokoh, dan lainnya.' }
        ],
        chatInput: '',
        chatLoading: false,

        // Weather widget
        weather: { temp: null, code: null, label: 'Memuat cuaca...', city: 'Padang', loading: true },

        // Sound & music
        soundEnabled: localStorage.getItem('protodev-sound') !== '0',
        musicEnabled: localStorage.getItem('protodev-music') !== '0',
        _bgm: null,
        _sfxClick: null,
        _sfxHover: null,
        _audioCtx: null,
        _analyser: null,
        _spectrumRAF: null,

        // Avatar gender
        aiGender: localStorage.getItem('protodev-ai-gender') || 'cewe',
        // Avatar user (default pilihan / upload sendiri)
        userAvatarChoice: localStorage.getItem('protodev-user-avatar-choice') || '',
        userAvatarCustom: localStorage.getItem('protodev-user-avatar-custom') || '',
        userAvatarOptions: [
            { key: 'cewe', label: 'Cewek', src: '/images/cewe.png' },
            { key: 'cowo', label: 'Cowok', src: '/images/cowo.png' },
            { key: 'mascot-user', label: 'Maskot', src: '/images/mascot-user.svg' },
            { key: 'mascot-ai', label: 'Maskot 2', src: '/images/mascot-ai.svg' },
        ],

        // Map
        mapQuery: '',
        mapEmbedUrl: 'https://www.openstreetmap.org/export/embed.html?bbox=99.0%2C-1.5%2C101.5%2C0.6&layer=mapnik&marker=-0.94924%2C100.35427',
        mapLabel: 'Sumatera Barat (Padang & sekitarnya)',

        init() {
            this.applyTheme();
            this.applyWallpaper(this.currentWallpaper, false);
            if (this.palette) this.applyPaletteVars(this.palette);
            this.applyUiTransparency();
            this.tick();
            setInterval(() => this.tick(), 1000);
            try { this.initSound(); } catch (e) { console.warn('sound init failed', e); }

            const wins = config.windows || [];
            wins.forEach((w, i) => {
                this.windows[w.id] = {
                    id: w.id,
                    title: w.title,
                    workspace: w.workspace,
                    open: w.open ?? true,
                    minimized: false,
                    maximized: false,
                    x: w.x ?? (40 + i * 28),
                    y: w.y ?? (40 + i * 24),
                    w: w.w ?? 520,
                    h: w.h ?? 420,
                    z: 10 + i,
                };
            });
            this.zTop = 20 + wins.length;
            this.$nextTick(() => this.centerInitialWindows());

            this.$watch('launcherOpen', (v) => {
                if (v) this.$nextTick(() => this.$refs.launcherInput?.focus());
                else this.launcherQuery = '';
            });

            window.addEventListener('keydown', (e) => this.onKey(e));
            window.addEventListener('resize', () => { this.isDesktop = window.innerWidth >= 1024; });

            // PWA install
            window.addEventListener('beforeinstallprompt', (e) => {
                e.preventDefault();
                this.installPrompt = e;
                this.canInstall = true;
            });
            window.addEventListener('appinstalled', () => {
                this.installPrompt = null;
                this.canInstall = false;
                Alpine.store('toast').show('Aplikasi berhasil diinstal', 'success');
            });
            if ('serviceWorker' in navigator) {
                navigator.serviceWorker.register('/sw.js').catch(() => {});
            }
            this.loadWeather();

            setTimeout(() => {
                if (!sessionStorage.getItem('protodev-welcomed')) {
                    Alpine.store('toast').show('Selamat datang di ProtoDev Desktop ✦', 'info');
                    sessionStorage.setItem('protodev-welcomed', '1');
                }
            }, 600);
        },

        tick() {
            const now = new Date();
            this.clock = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            this.date = now.toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric', month: 'short' });
        },

        applyTheme() {
            const root = document.documentElement;
            root.classList.remove('theme-dark', 'theme-darker');
            if (this.themeMode === 'dark') root.classList.add('theme-dark');
            if (this.themeMode === 'darker') root.classList.add('theme-darker');
            localStorage.setItem('protodev-theme', this.themeMode);
            if (typeof this.applyUiTransparency === 'function') this.applyUiTransparency();
        },

        toggleInfiniteDesktop() {
            this.infiniteDesktop = !this.infiniteDesktop;
            localStorage.setItem('protodev-infinite-desktop', this.infiniteDesktop ? '1' : '0');
            Alpine.store('toast').show(this.infiniteDesktop ? 'Infinity Desktop aktif (geser horizontal)' : 'Infinity Desktop nonaktif', 'info');
        },

        setZoom(value) {
            const v = Math.min(1.6, Math.max(0.55, Math.round(value * 100) / 100));
            this.desktopZoom = v;
            localStorage.setItem('protodev-desktop-zoom', String(v));
        },
        zoomIn() { this.setZoom(this.desktopZoom + 0.1); },
        zoomOut() { this.setZoom(this.desktopZoom - 0.1); },
        resetZoom() { this.setZoom(1); },
        onCanvasWheel(e) {
            if (!this.infiniteDesktop) return;
            if (!e.ctrlKey) return;
            e.preventDefault();
            const delta = e.deltaY > 0 ? -0.08 : 0.08;
            this.setZoom(this.desktopZoom + delta);
        },

        startPan(e) {
            if (!this.infiniteDesktop) return;
            if (window.innerWidth < 1024) return;
            if (e.target.closest('.desktop-window, button, a, input, textarea, select')) return;
            const el = this.$refs.canvas;
            if (!el) return;
            this.pan = { startX: e.clientX, startY: e.clientY, scrollLeft: el.scrollLeft, scrollTop: el.scrollTop };
            const move = (ev) => {
                if (!this.pan) return;
                el.scrollLeft = this.pan.scrollLeft - (ev.clientX - this.pan.startX);
                el.scrollTop = this.pan.scrollTop - (ev.clientY - this.pan.startY);
            };
            const up = () => { this.pan = null; window.removeEventListener('pointermove', move); window.removeEventListener('pointerup', up); };
            window.addEventListener('pointermove', move);
            window.addEventListener('pointerup', up);
        },

        cycleTheme() {
            const modes = ['light', 'dark', 'darker'];
            const idx = modes.indexOf(this.themeMode);
            this.themeMode = modes[(idx + 1) % modes.length];
            this.applyTheme();
            const labels = { light: 'Light', dark: 'Dark', darker: 'Darker' };
            Alpine.store('toast').show('Tema: ' + labels[this.themeMode], 'info');
        },

        themeLabel() {
            return { light: 'Light', dark: 'Dark', darker: 'Darker' }[this.themeMode] || 'Light';
        },

        switchWorkspace(n) {
            if (n < 1 || n > this.workspaces.length) return;
            this.activeWorkspace = n;
            const wsWindows = Object.values(this.windows).filter(w => w.workspace === n);
            const anyVisible = wsWindows.some(w => w.open && !w.minimized);
            if (!anyVisible && wsWindows.length > 0) this.openWindow(wsWindows[0].id);
        },

        workspaceName(n) {
            return this.workspaces.find(w => w.id === n)?.name || `Workspace ${n}`;
        },

        openWindow(id, opts = {}) {
            const w = this.windows[id];
            if (!w) return;
            w.open = true;
            w.minimized = false;
            w.maximized = !!opts.maximized;
            this.activeWorkspace = w.workspace;
            this.focusWindow(id);
        },
        closeWindow(id) {
            const w = this.windows[id]; if (!w) return;
            if (w.maximized) {
                w.maximized = false;
                if (this.infiniteDesktopBeforeMax === true) { this.infiniteDesktop = true; localStorage.setItem('protodev-infinite-desktop', '1'); }
                this.infiniteDesktopBeforeMax = null;
            }
            w.open = false; w.minimized = false;
        },
        minimizeWindow(id) {
            const w = this.windows[id]; if (!w) return;
            if (w.maximized) {
                w.maximized = false;
                if (this.infiniteDesktopBeforeMax === true) { this.infiniteDesktop = true; localStorage.setItem('protodev-infinite-desktop', '1'); }
                this.infiniteDesktopBeforeMax = null;
            }
            w.minimized = true;
        },
        focusWindow(id) { const w = this.windows[id]; if (!w) return; this.zTop += 1; w.z = this.zTop; },
        isWindowVisible(id) { const w = this.windows[id]; return w && w.open && !w.minimized && w.workspace === this.activeWorkspace; },
        windowStyle(id) {
            const w = this.windows[id]; if (!w) return '';
            if (w.maximized) {
                return `left:8px;top:8px;width:calc(100% - 16px);height:calc(100% - 16px);z-index:${w.z};`;
            }
            return `left:${w.x}px;top:${w.y}px;width:${w.w}px;height:${w.h}px;z-index:${w.z};`;
        },
        toggleMaximize(id) {
            const w = this.windows[id]; if (!w) return;
            const willMax = !w.maximized;
            if (willMax) {
                this.infiniteDesktopBeforeMax = this.infiniteDesktop;
                this.infiniteDesktop = false;
                localStorage.setItem('protodev-infinite-desktop', '0');
                w.maximized = true;
            } else {
                w.maximized = false;
                if (this.infiniteDesktopBeforeMax === true) {
                    this.infiniteDesktop = true;
                    localStorage.setItem('protodev-infinite-desktop', '1');
                }
                this.infiniteDesktopBeforeMax = null;
            }
            this.focusWindow(id);
        },

        startDrag(e, id) {
            if (window.innerWidth < 1024) return;
            if (e.target.closest('button')) return;
            const w = this.windows[id];
            if (!w || w.maximized) return;
            this.focusWindow(id);
            this.drag = { id, startX: e.clientX, startY: e.clientY, origX: w.x, origY: w.y };
            const move = (ev) => this.onDrag(ev);
            const up = () => { this.drag = null; window.removeEventListener('pointermove', move); window.removeEventListener('pointerup', up); };
            window.addEventListener('pointermove', move);
            window.addEventListener('pointerup', up);
        },
        centerInitialWindows() {
            if (window.innerWidth < 1024) return;
            const canvas = this.$refs.canvas?.getBoundingClientRect();
            if (!canvas) return;
            const welcome = this.windows['welcome'];
            if (welcome) {
                welcome.x = Math.max(16, Math.round((canvas.width - welcome.w) / 2));
                welcome.y = Math.max(16, Math.round((canvas.height - welcome.h) / 2));
            }
        },

        onDrag(e) {
            if (!this.drag) return;
            const w = this.windows[this.drag.id];
            const canvas = this.$refs.canvas?.getBoundingClientRect();
            const maxX = canvas ? Math.max(0, canvas.width - 280) : 1200;
            const maxY = canvas ? Math.max(0, canvas.height - 120) : 800;
            w.x = Math.min(maxX, Math.max(0, this.drag.origX + (e.clientX - this.drag.startX)));
            w.y = Math.min(maxY, Math.max(0, this.drag.origY + (e.clientY - this.drag.startY)));
        },

        // Wallpaper
        applyWallpaper(url, notify = true) {
            this.currentWallpaper = url;
            localStorage.setItem('protodev-wallpaper', url);
            const bg = this.$refs.wallpaper;
            if (bg) {
                bg.style.backgroundImage = `url('${url}')`;
                bg.style.backgroundSize = this.wallpaperFit;
                bg.style.backgroundPosition = this.wallpaperPosition;
                bg.style.backgroundRepeat = 'no-repeat';
            }
            if (notify) Alpine.store('toast').show('Wallpaper diganti', 'success');
        },
        setWallpaperFit(fit) {
            this.wallpaperFit = fit;
            localStorage.setItem('protodev-wallpaper-fit', fit);
            this.applyWallpaper(this.currentWallpaper, false);
        },
        setWallpaperPosition(pos) {
            this.wallpaperPosition = pos;
            localStorage.setItem('protodev-wallpaper-position', pos);
            this.applyWallpaper(this.currentWallpaper, false);
        },
        setCustomWallpaper() {
            const url = (this.customWallpaper || '').trim();
            if (!url) return;
            localStorage.setItem('protodev-wallpaper-custom', url);
            this.applyWallpaper(url);
        },

        // Palette extraction from wallpaper
        async extractPalette() {
            this.isExtracting = true;
            try {
                const colors = await this.getDominantColors(this.currentWallpaper, 6);
                if (!colors.length) throw new Error('no colors');
                const palette = this.buildPalette(colors);
                this.palette = palette;
                this.paletteSource = this.currentWallpaper;
                localStorage.setItem('protodev-palette', JSON.stringify(palette));
                localStorage.setItem('protodev-palette-source', this.paletteSource);
                this.applyPaletteVars(palette);
                Alpine.store('toast').show('Palet warna dibuat dari wallpaper', 'success');
            } catch (err) {
                Alpine.store('toast').show('Gagal ambil warna (coba wallpaper lokal/URL yang izinkan CORS).', 'info');
            } finally {
                this.isExtracting = false;
            }
        },

        getDominantColors(src, count = 5) {
            return new Promise((resolve, reject) => {
                const img = new Image();
                img.crossOrigin = 'anonymous';
                img.onload = () => {
                    try {
                        const canvas = document.createElement('canvas');
                        const ctx = canvas.getContext('2d', { willReadFrequently: true });
                        const size = 48;
                        canvas.width = size; canvas.height = size;
                        ctx.drawImage(img, 0, 0, size, size);
                        const data = ctx.getImageData(0, 0, size, size).data;
                        const buckets = new Map();
                        for (let i = 0; i < data.length; i += 4) {
                            const a = data[i + 3];
                            if (a < 128) continue;
                            const r = data[i], g = data[i + 1], b = data[i + 2];
                            const max = Math.max(r, g, b), min = Math.min(r, g, b);
                            const l = (max + min) / 2 / 255;
                            const sat = max === min ? 0 : (max - min) / (1 - Math.abs(2 * l - 1)) / 255;
                            if (l < 0.08 || l > 0.95) continue;
                            // quantize
                            const rq = Math.round(r / 32) * 32;
                            const gq = Math.round(g / 32) * 32;
                            const bq = Math.round(b / 32) * 32;
                            const key = `${rq},${gq},${bq}`;
                            const prev = buckets.get(key) || { r: 0, g: 0, b: 0, n: 0, sat: 0 };
                            prev.r += r; prev.g += g; prev.b += b; prev.n += 1; prev.sat += sat;
                            buckets.set(key, prev);
                        }
                        const sorted = Array.from(buckets.values())
                            .map(v => ({ r: Math.round(v.r / v.n), g: Math.round(v.g / v.n), b: Math.round(v.b / v.n), n: v.n, sat: v.sat / v.n, l: (Math.max(v.r/v.n,v.g/v.n,v.b/v.n)+Math.min(v.r/v.n,v.g/v.n,v.b/v.n))/2/255 }))
                            .sort((a, b) => (b.sat * 0.6 + (b.n / (size*size)) * 0.4) - (a.sat * 0.6 + (a.n / (size*size)) * 0.4));
                        // pick distinct colors
                        const picked = [];
                        for (const c of sorted) {
                            if (picked.length >= count) break;
                            const hex = this.rgbToHex(c.r, c.g, c.b);
                            const tooClose = picked.some(p => this.colorDist(p, c) < 60);
                            if (!tooClose) picked.push({ ...c, hex });
                        }
                        // fallback if too few
                        if (picked.length < 3) {
                            for (const c of sorted) {
                                if (picked.length >= count) break;
                                const hex = this.rgbToHex(c.r, c.g, c.b);
                                if (!picked.find(p => p.hex === hex)) picked.push({ ...c, hex });
                            }
                        }
                        resolve(picked);
                    } catch (e) { reject(e); }
                };
                img.onerror = () => reject(new Error('load'));
                img.src = src;
            });
        },

        colorDist(a, b) { return Math.sqrt((a.r-b.r)**2 + (a.g-b.g)**2 + (a.b-b.b)**2); },
        rgbToHex(r,g,b){ return '#' + [r,g,b].map(v => Math.max(0,Math.min(255,v)).toString(16).padStart(2,'0')).join(''); },
        mix(hex, hex2, t) {
            const a = this.hexToRgb(hex), b = this.hexToRgb(hex2);
            return this.rgbToHex(Math.round(a.r+(b.r-a.r)*t), Math.round(a.g+(b.g-a.g)*t), Math.round(a.b+(b.b-a.b)*t));
        },
        hexToRgb(hex) {
            const h = hex.replace('#','');
            const full = h.length === 3 ? h.split('').map(x=>x+x).join('') : h;
            const n = parseInt(full, 16);
            return { r:(n>>16)&255, g:(n>>8)&255, b:n&255 };
        },
        lighten(hex, t){ return this.mix(hex, '#ffffff', t); },
        darken(hex, t){ return this.mix(hex, '#000000', t); },

        buildPalette(colors) {
            const byLum = [...colors].sort((a,b)=> (a.l - b.l));
            const darkest = byLum[0]?.hex || '#2a2a3a';
            const lightest = byLum[byLum.length-1]?.hex || '#f3fbf9';
            const accentA = colors[0]?.hex || '#D8A86B';
            const accentB = colors[1]?.hex || colors[0]?.hex || '#B07A4A';
            const border = this.darken(this.mix(darkest, accentA, 0.25), 0.1);
            const deep = this.darken(this.mix(darkest, '#1a1a2a', 0.4), 0.15);
            return {
                border,
                accentA,
                accentB,
                deep,
                hoverTint: this.lighten(accentB, 0.82),
                divider: this.lighten(border, 0.78),
                chipFill: this.lighten(accentA, 0.82),
                surface: '#FFFFFF',
                surfaceHover: '#F7F8FA',
                ink: border,
                wallpaperName: this.wallpapers.find(w => w.url === this.currentWallpaper)?.name || 'Wallpaper',
            };
        },

        applyPaletteVars(p) {
            const r = document.documentElement;
            const map = {
                '--c-border': p.border,
                '--c-accent-a': p.accentA,
                '--c-accent-b': p.accentB,
                '--c-deep': p.deep,
                '--c-hover-tint': p.hoverTint,
                '--c-divider': p.divider,
                '--c-chip-fill': p.chipFill,
                '--c-shadow': p.border,
                '--color-border': p.border,
                '--color-accent-a': p.accentA,
                '--color-accent-b': p.accentB,
                '--color-deep': p.deep,
            };
            Object.entries(map).forEach(([k,v]) => r.style.setProperty(k, v));
            this.applyUiTransparency();
        },

        resetPalette() {
            this.palette = null;
            this.paletteSource = '';
            localStorage.removeItem('protodev-palette');
            localStorage.removeItem('protodev-palette-source');
            const r = document.documentElement;
            ['--c-border','--c-accent-a','--c-accent-b','--c-deep','--c-hover-tint','--c-divider','--c-chip-fill','--c-ink','--c-shadow','--color-border','--color-accent-a','--color-accent-b','--color-deep'].forEach(k => r.style.removeProperty(k));
            this.applyUiTransparency();
            Alpine.store('toast').show('Palet dikembalikan ke default', 'info');
        },

        toggleUiTransparency() {
            this.uiTransparent = !this.uiTransparent;
            localStorage.setItem('protodev-ui-transparent', this.uiTransparent ? '1' : '0');
            this.applyUiTransparency();
            Alpine.store('toast').show(this.uiTransparent ? 'Mode transparan UI aktif' : 'Mode transparan UI nonaktif', 'info');
        },

        applyUiTransparency() {
            const r = document.documentElement;
            if (this.uiTransparent) {
                r.setAttribute('data-ui-transparent', '1');
                const isDark = r.classList.contains('theme-dark') || r.classList.contains('theme-darker');
                // Tint mengikuti palet wallpaper (jika ada), fallback ke warna netral.
                const base = (this.palette?.hoverTint) || (this.palette?.chipFill) || (isDark ? '#2d2c42' : '#ffffff');
                const base2 = (this.palette?.accentA) || (isDark ? '#3a3954' : '#f7f8fa');
                const rgb = this.hexToRgb(this.mix(base, '#ffffff', isDark ? 0.08 : 0.35));
                const rgb2 = this.hexToRgb(this.mix(base2, '#ffffff', isDark ? 0.15 : 0.55));
                const a1 = isDark ? 0.50 : 0.62;
                const a2 = isDark ? 0.40 : 0.50;
                r.style.setProperty('--c-surface', `rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, ${a1})`);
                r.style.setProperty('--c-surface-hover', `rgba(${rgb2.r}, ${rgb2.g}, ${rgb2.b}, ${a2})`);
                r.style.setProperty('--c-hover-tint', this.palette?.hoverTint ? this.mix(this.palette.hoverTint, '#ffffff', isDark ? 0.05 : 0.2) : (isDark ? '#343352' : '#D9FFF6'));
            } else {
                r.removeAttribute('data-ui-transparent');
                // kembalikan ke default / palet
                if (this.palette) {
                    // palet saat ini tidak set surface/ink-sub, jadi bersihkan override transparan
                    r.style.removeProperty('--c-surface');
                    r.style.removeProperty('--c-surface-hover');
                    r.style.setProperty('--c-hover-tint', this.palette.hoverTint);
                } else {
                    r.style.removeProperty('--c-surface');
                    r.style.removeProperty('--c-surface-hover');
                    r.style.removeProperty('--c-hover-tint');
                }
            }
        },

        async handleWallpaperUpload(event) {
            const file = event?.target?.files?.[0];
            if (!file) return;
            if (!file.type.startsWith('image/')) {
                window.alert('File wallpaper harus berupa gambar.');
                event.target.value = '';
                return;
            }
            const maxBytes = 5 * 1024 * 1024; // 5MB
            if (file.size > maxBytes) {
                window.alert('Ukuran wallpaper maksimal 5MB.');
                event.target.value = '';
                return;
            }
            const reader = new FileReader();
            reader.onload = () => {
                const result = String(reader.result || '');
                if (!result.startsWith('data:image/')) {
                    window.alert('Gagal membaca gambar.');
                    event.target.value = '';
                    return;
                }
                const img = new Image();
                img.onload = () => {
                    try {
                        const maxSide = 1920;
                        const scale = Math.min(1, maxSide / Math.max(img.width || 1, img.height || 1));
                        const w = Math.max(1, Math.round((img.width || 1) * scale));
                        const h = Math.max(1, Math.round((img.height || 1) * scale));
                        const canvas = document.createElement('canvas');
                        canvas.width = w; canvas.height = h;
                        const ctx = canvas.getContext('2d');
                        if (!ctx) throw new Error('no ctx');
                        ctx.drawImage(img, 0, 0, w, h);
                        let dataUrl = canvas.toDataURL('image/jpeg', 0.88);
                        if (!dataUrl.startsWith('data:image/')) dataUrl = canvas.toDataURL();
                        localStorage.setItem('protodev-wallpaper-custom-file', dataUrl);
                        localStorage.setItem('protodev-wallpaper-filename', file.name || 'wallpaper-upload');
                        this.wallpaperFileName = file.name || 'wallpaper-upload';
                        this.customWallpaper = '';
                        localStorage.removeItem('protodev-wallpaper-custom');
                        this.applyWallpaper(dataUrl);
                    } catch (e) {
                        window.alert('Gagal menyimpan wallpaper. Coba gambar yang lebih kecil.');
                    }
                };
                img.onerror = () => window.alert('Gagal memproses gambar wallpaper.');
                img.src = result;
            };
            reader.onerror = () => window.alert('Gagal membaca file wallpaper.');
            reader.readAsDataURL(file);
            event.target.value = '';
        },

        clearCustomWallpaperFile() {
            localStorage.removeItem('protodev-wallpaper-custom-file');
            localStorage.removeItem('protodev-wallpaper-filename');
            this.wallpaperFileName = '';
            const fallback = this.wallpapers?.[0]?.url || '/images/wallpaper-default.png';
            this.applyWallpaper(fallback);
        },

        async searchMapLocation(query) {
            const q = (query || this.mapQuery || '').trim();
            if (!q) return;
            this.mapLabel = 'Mencari lokasi...';
            const tries = [
                q + ', Sumatera Barat, Indonesia',
                q + ', West Sumatra, Indonesia',
                q
            ];
            try {
                let found = null;
                for (const term of tries) {
                    const url = 'https://nominatim.openstreetmap.org/search?format=json&limit=1&q=' + encodeURIComponent(term);
                    const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                    if (!res.ok) continue;
                    const data = await res.json();
                    if (Array.isArray(data) && data.length > 0) { found = data[0]; break; }
                }
                if (found) {
                    const lat = parseFloat(found.lat);
                    const lon = parseFloat(found.lon);
                    const delta = 0.08;
                    const bbox = [lon-delta, lat-delta, lon+delta, lat+delta].join('%2C');
                    this.mapEmbedUrl = `https://www.openstreetmap.org/export/embed.html?bbox=${bbox}&layer=mapnik&marker=${lat}%2C${lon}`;
                    this.mapLabel = found.display_name?.split(',').slice(0,3).join(',') || q;
                    this.mapQuery = q;
                } else {
                    this.mapLabel = 'Lokasi tidak ditemukan. Coba nama yang lebih spesifik (contoh: Jam Gadang Bukittinggi).';
                }
            } catch (e) {
                this.mapLabel = 'Gagal mencari lokasi. Coba lagi.';
            }
        },
        goToDestination(name, place) {
            this.switchWorkspace(4);
            this.openWindow('map');
            this.mapQuery = `${name}, ${place}`;
            const known = {
                'Istano Basa Pagaruyung': [-0.4710, 100.6225],
                'Jam Gadang': [-0.3052, 100.3695],
                'Ngarai Sianok': [-0.3083, 100.3675],
                'Pantai Air Manis': [-0.9917, 100.3647],
                'Desa Adat Nagari Sijunjung': [-0.7000, 100.9770],
                'Museum Adityawarman': [-0.9556, 100.3557],
                'Danau Maninjau': [-0.3167, 100.2333],
            };
            if (known[name]) {
                const [lat, lon] = known[name];
                const delta = 0.06;
                const bbox = [lon-delta, lat-delta, lon+delta, lat+delta].join('%2C');
                this.mapEmbedUrl = `https://www.openstreetmap.org/export/embed.html?bbox=${bbox}&layer=mapnik&marker=${lat}%2C${lon}`;
                this.mapLabel = `${name}, ${place}`;
                return;
            }
            this.searchMapLocation(this.mapQuery);
        },

        async loadWeather() {
            try {
                const url = 'https://api.open-meteo.com/v1/forecast?latitude=-0.9492&longitude=100.3543&current=temperature_2m,weather_code&timezone=Asia%2FJakarta';
                const res = await fetch(url);
                const data = await res.json();
                const temp = Math.round(data?.current?.temperature_2m ?? 0);
                const code = data?.current?.weather_code;
                this.weather = { temp, code, label: this.weatherLabel(code), city: 'Padang', loading: false };
            } catch (e) {
                this.weather = { temp: null, code: null, label: 'Cuaca tidak tersedia', city: 'Padang', loading: false };
            }
        },
        weatherLabel(code) {
            const map = {
                0: 'Cerah', 1: 'Cerah berawan', 2: 'Berawan sebagian', 3: 'Berawan',
                45: 'Berkabut', 48: 'Kabut', 51: 'Gerimis ringan', 53: 'Gerimis', 55: 'Gerimis lebat',
                61: 'Hujan ringan', 63: 'Hujan', 65: 'Hujan lebat', 80: 'Hujan lokal', 81: 'Hujan lokal', 82: 'Hujan deras',
                95: 'Badai petir', 96: 'Badai petir', 99: 'Badai petir'
            };
            return map[code] || 'Cuaca';
        },
        weatherIcon(code) {
            if (code === 0) return 'wb_sunny';
            if (code <= 2) return 'partly_cloudy_day';
            if (code === 3) return 'cloud';
            if (code >= 45 && code <= 48) return 'foggy';
            if (code >= 51 && code <= 67) return 'rainy';
            if (code >= 80 && code <= 82) return 'rainy';
            if (code >= 95) return 'thunderstorm';
            return 'partly_cloudy_day';
        },

        initSound() {
            this._sfxClick = new Audio('/sounds/click.wav');
            this._sfxHover = new Audio('/sounds/hover.wav');
            this._sfxClick.preload = 'auto';
            this._sfxHover.preload = 'auto';
            this._sfxClick.volume = 0.45;
            this._sfxHover.volume = 0.25;
            this._bgm = new Audio('/sounds/bgm.ogg');
            this._bgm.loop = true;
            this._bgm.preload = 'auto';
            this._bgm.volume = 0.28;

            const unlock = () => {
                this.ensureAudioContext();
                if (this.musicEnabled) this.startMusic();
                document.removeEventListener('pointerdown', unlock);
                document.removeEventListener('keydown', unlock);
            };
            document.addEventListener('pointerdown', unlock);
            document.addEventListener('keydown', unlock);

            document.addEventListener('click', (e) => {
                if (!this.soundEnabled) return;
                const el = e.target.closest('button, a, [role="button"], .keycap-btn, input[type="submit"]');
                if (el) this.playClick();
            });
            document.addEventListener('pointerover', (e) => {
                if (!this.soundEnabled) return;
                const el = e.target.closest('button, a, [role="button"], .keycap-btn');
                if (!el) return;
                if (el === this._lastHoverEl) return;
                this._lastHoverEl = el;
                this.playHover();
            });

            this.$nextTick(() => this.setupSpectrum());
            window.addEventListener('resize', () => this.setupSpectrum());
        },

        ensureAudioContext() {
            if (this._audioCtx) {
                if (this._audioCtx.state === 'suspended') this._audioCtx.resume().catch(() => {});
                return;
            }
            const Ctx = window.AudioContext || window.webkitAudioContext;
            if (!Ctx) return;
            this._audioCtx = new Ctx();
            this._analyser = this._audioCtx.createAnalyser();
            this._analyser.fftSize = 128;
            this._analyser.smoothingTimeConstant = 0.82;
            const source = this._audioCtx.createMediaElementSource(this._bgm);
            source.connect(this._analyser);
            this._analyser.connect(this._audioCtx.destination);
        },

        playClick() {
            if (!this._sfxClick) return;
            const a = this._sfxClick.cloneNode();
            a.volume = 0.45;
            a.play().catch(() => {});
        },
        playHover() {
            if (!this._sfxHover) return;
            const a = this._sfxHover.cloneNode();
            a.volume = 0.2;
            a.play().catch(() => {});
        },
        toggleMusic() {
            this.musicEnabled = !this.musicEnabled;
            localStorage.setItem('protodev-music', this.musicEnabled ? '1' : '0');
            if (this.musicEnabled) { this.ensureAudioContext(); this.startMusic(); }
            else { this.stopMusic(); }
        },
        toggleSound() {
            this.soundEnabled = !this.soundEnabled;
            localStorage.setItem('protodev-sound', this.soundEnabled ? '1' : '0');
        },
        startMusic() {
            if (!this._bgm) return;
            this.ensureAudioContext();
            this._bgm.play().catch(() => {});
        },
        stopMusic() { if (this._bgm) this._bgm.pause(); },

        setupSpectrum() {
            const canvas = document.getElementById('desktop-spectrum');
            if (!canvas) return;
            const dpr = window.devicePixelRatio || 1;
            const rect = canvas.getBoundingClientRect();
            const w = Math.max(80, rect.width || 220);
            const h = Math.max(24, rect.height || 56);
            canvas.width = Math.floor(w * dpr);
            canvas.height = Math.floor(h * dpr);
            const ctx = canvas.getContext('2d');
            if (!ctx) return;
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            if (this._spectrumRAF) cancelAnimationFrame(this._spectrumRAF);
            const draw = () => {
                this._spectrumRAF = requestAnimationFrame(draw);
                const width = canvas.clientWidth || rect.width || 220;
                const height = canvas.clientHeight || rect.height || 56;
                ctx.clearRect(0, 0, width, height);
                const bars = 28;
                const gap = 3;
                const barW = (width - gap * (bars - 1)) / bars;
                let data = null;
                if (this._analyser && this.musicEnabled && this._bgm && !this._bgm.paused) {
                    data = new Uint8Array(this._analyser.frequencyBinCount);
                    this._analyser.getByteFrequencyData(data);
                }
                for (let i = 0; i < bars; i++) {
                    const v = data ? (data[i + 2] || 0) / 255 : (0.08 + 0.04 * Math.sin(Date.now() / 500 + i));
                    const barH = Math.max(3, v * (height - 4));
                    const x = i * (barW + gap);
                    const y = height - barH;
                    const g = ctx.createLinearGradient(0, y, 0, height);
                    g.addColorStop(0, 'rgba(216,168,107,0.95)');
                    g.addColorStop(1, 'rgba(255,117,172,0.55)');
                    ctx.fillStyle = g;
                    ctx.fillRect(x, y, barW, barH);
                }
            };
            draw();
        },

        toggleAiGender() {
            this.aiGender = this.aiGender === 'cewe' ? 'cowo' : 'cewe';
            localStorage.setItem('protodev-ai-gender', this.aiGender);
        },
        aiAvatar() {
            return this.aiGender === 'cowo' ? '/images/cowo.png' : '/images/cewe.png';
        },
        userAvatar() {
            if (this.userAvatarChoice === 'custom' && this.userAvatarCustom) {
                return this.userAvatarCustom;
            }
            const picked = this.userAvatarOptions.find((o) => o.key === this.userAvatarChoice);
            if (picked) return picked.src;
            // default: kebalikan avatar AI
            return this.aiGender === 'cowo' ? '/images/cewe.png' : '/images/cowo.png';
        },
        userAvatarLabel() {
            if (this.userAvatarChoice === 'custom' && this.userAvatarCustom) return 'Upload sendiri';
            const picked = this.userAvatarOptions.find((o) => o.key === this.userAvatarChoice);
            return picked ? picked.label : 'Default (otomatis)';
        },
        setUserAvatarChoice(key) {
            this.userAvatarChoice = key || '';
            localStorage.setItem('protodev-user-avatar-choice', this.userAvatarChoice);
        },
        clearCustomUserAvatar() {
            this.userAvatarCustom = '';
            localStorage.removeItem('protodev-user-avatar-custom');
            if (this.userAvatarChoice === 'custom') this.setUserAvatarChoice('');
        },
        handleUserAvatarUpload(event) {
            const file = event?.target?.files?.[0];
            if (!file) return;
            if (!file.type.startsWith('image/')) {
                window.alert('File avatar harus berupa gambar.');
                event.target.value = '';
                return;
            }
            const maxBytes = 2 * 1024 * 1024; // 2MB
            if (file.size > maxBytes) {
                window.alert('Ukuran gambar maksimal 2MB. Pilih gambar yang lebih kecil.');
                event.target.value = '';
                return;
            }
            const reader = new FileReader();
            reader.onload = () => {
                const result = String(reader.result || '');
                if (!result.startsWith('data:image/')) {
                    window.alert('Gagal membaca gambar.');
                    event.target.value = '';
                    return;
                }
                const img = new Image();
                img.onload = () => {
                    try {
                        const maxSide = 256;
                        const scale = Math.min(1, maxSide / Math.max(img.width || 1, img.height || 1));
                        const w = Math.max(1, Math.round((img.width || 1) * scale));
                        const h = Math.max(1, Math.round((img.height || 1) * scale));
                        const canvas = document.createElement('canvas');
                        canvas.width = w;
                        canvas.height = h;
                        const ctx = canvas.getContext('2d');
                        if (!ctx) throw new Error('no ctx');
                        ctx.drawImage(img, 0, 0, w, h);
                        // Simpan sebagai JPEG terkompresi agar aman untuk localStorage
                        let dataUrl = canvas.toDataURL('image/jpeg', 0.86);
                        // fallback jika browser mengembalikan PNG/ukuran masih besar
                        if (!dataUrl.startsWith('data:image/')) {
                            dataUrl = canvas.toDataURL();
                        }
                        localStorage.setItem('protodev-user-avatar-custom', dataUrl);
                        this.userAvatarCustom = dataUrl;
                        this.setUserAvatarChoice('custom');
                    } catch (e) {
                        window.alert('Gagal menyimpan avatar. Coba gambar lain yang lebih kecil.');
                    }
                };
                img.onerror = () => window.alert('Gagal memproses gambar.');
                img.src = result;
            };
            reader.onerror = () => window.alert('Gagal membaca file gambar.');
            reader.readAsDataURL(file);
            event.target.value = '';
        },
        aiGenderLabel() {
            return this.aiGender === 'cowo' ? 'Cowok' : 'Cewek';
        },

        formatChat(text) {
            const esc = (s) => String(s || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
            let out = esc(text);
            out = out.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
            out = out.replace(/(^|\n)\*\s+/g, '$1• ');
            out = out.replace(/(^|\n)-\s+/g, '$1• ');
            out = out.replace(/\*(.+?)\*/g, '$1');
            return out;
        },

        async sendChat() {
            const text = (this.chatInput || '').trim();
            if (!text || this.chatLoading) return;
            this.chatMessages.push({ role: 'user', text });
            this.chatInput = '';
            this.chatLoading = true;
            this.$nextTick(() => { const el = this.$refs.chatLog; if (el) el.scrollTop = el.scrollHeight; });

            const history = this.chatMessages.slice(-16).map(m => ({ role: m.role, text: m.text }));

            try {
                const token = document.querySelector('meta[name="csrf-token"]')?.content;
                const res = await fetch('/chat', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
                    body: JSON.stringify({ message: text, history })
                });
                const data = await res.json();
                this.chatMessages.push({ role: 'ai', text: data.reply || 'Maaf, tidak ada jawaban.' });
            } catch (e) {
                this.chatMessages.push({ role: 'ai', text: 'Maaf, koneksi chat sedang bermasalah. Coba lagi ya.' });
            } finally {
                this.chatLoading = false;
                this.$nextTick(() => { const el = this.$refs.chatLog; if (el) el.scrollTop = el.scrollHeight; });
            }
        },

        openMateri(id) {
            if (id) this.selectedMateri = id;
            const winId = (id && this.windows[`materi-${id}`]) ? `materi-${id}` : 'materi';
            const w = this.windows[winId];
            if (w) {
                this.switchWorkspace(w.workspace);
                w.open = true;
                w.minimized = false;
                w.maximized = true;
                this.infiniteDesktopBeforeMax = this.infiniteDesktop;
                this.infiniteDesktop = false;
                localStorage.setItem('protodev-infinite-desktop', '0');
                this.focusWindow(winId);
            } else {
                this.switchWorkspace(2);
                this.openWindow('materi');
            }
        },

        async installApp() {
            if (!this.installPrompt) {
                Alpine.store('toast').show('Install belum tersedia. Gunakan menu browser: Install App / Add to Home Screen.', 'info');
                return;
            }
            this.installPrompt.prompt();
            try { await this.installPrompt.userChoice; } catch (e) {}
            this.installPrompt = null;
            this.canInstall = false;
        },

        addShortcut() {
            const name = (this.newShortcut.name || '').trim();
            let url = (this.newShortcut.url || '').trim();
            const icon = (this.newShortcut.icon || 'link').trim() || 'link';
            if (!name || !url) {
                Alpine.store('toast').show('Nama dan URL shortcut wajib diisi', 'info');
                return;
            }
            if (!/^https?:\/\//i.test(url)) url = 'https://' + url;
            this.customShortcuts.push({ id: 'sc-' + Date.now(), name, url, icon });
            localStorage.setItem('protodev-shortcuts', JSON.stringify(this.customShortcuts));
            this.newShortcut = { name: '', url: '', icon: 'link' };
            Alpine.store('toast').show('Shortcut ditambahkan', 'success');
        },

        removeShortcut(id) {
            this.customShortcuts = this.customShortcuts.filter(s => s.id !== id);
            localStorage.setItem('protodev-shortcuts', JSON.stringify(this.customShortcuts));
        },

        openShortcut(sc) {
            if (!sc?.url) return;
            // open inside google viewer window
            this.switchWorkspace(1);
            this.openWindow('google');
            // set viewer via event-like approach by storing temp and letting google window read? simpler: open in new tab if external
            window.open(sc.url, '_blank');
        },

        // Launcher
        get launcherItems() {
            const q = this.launcherQuery.toLowerCase().trim();
            const items = [];
            this.workspaces.forEach(ws => {
                items.push({ type: 'workspace', id: ws.id, label: `Buka ${ws.name}`, sub: `Workspace ${ws.id}`, icon: ws.icon, action: () => this.switchWorkspace(ws.id) });
            });
            Object.values(this.windows).forEach(w => {
                items.push({ type: 'window', id: w.id, label: w.title, sub: this.workspaceName(w.workspace), icon: 'web_asset', action: () => this.openWindow(w.id) });
            });
            (this.materi?.kategori || []).forEach(k => {
                items.push({ type: 'materi', id: k.id, label: k.nama, sub: 'Materi Minangkabau', icon: 'menu_book', action: () => this.openMateri(k.id) });
            });
            (this.customShortcuts || []).forEach(sc => {
                items.push({ type: 'shortcut', id: sc.id, label: sc.name, sub: 'Shortcut', icon: sc.icon || 'link', action: () => this.openShortcut(sc) });
            });
            items.push({ type: 'action', id: 'theme', label: 'Ganti tema (Light/Dark/Darker)', sub: 'Aksi', icon: 'palette', action: () => this.cycleTheme() });
            items.push({ type: 'action', id: 'wallpaper', label: 'Ganti wallpaper', sub: 'Aksi', icon: 'wallpaper', action: () => this.openWindow('wallpaper') });
            items.push({ type: 'action', id: 'palette', label: 'Buat palet dari wallpaper', sub: 'Aksi', icon: 'colorize', action: () => { this.openWindow('wallpaper'); this.extractPalette(); } });
            items.push({ type: 'action', id: 'map', label: 'Buka Peta Budaya', sub: 'Workspace', icon: 'map', action: () => { this.switchWorkspace(4); this.openWindow('map'); } });
            items.push({ type: 'action', id: 'game', label: 'Buka Game Budaya', sub: 'Halaman Game', icon: 'stadia_controller', action: () => { window.location.href = '/game'; } });
            items.push({ type: 'action', id: 'chat', label: 'Buka Chat AI Budaya', sub: 'Aksi', icon: 'smart_toy', action: () => { this.switchWorkspace(1); this.openWindow('chat'); } });
            if (!q) return items;
            return items.filter(i => (i.label + ' ' + i.sub).toLowerCase().includes(q));
        },
        runLauncher(item) { item.action(); this.launcherOpen = false; },

        onKey(e) {
            const tag = (e.target.tagName || '').toLowerCase();
            const typing = tag === 'input' || tag === 'textarea' || tag === 'select' || e.target.isContentEditable;
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault(); this.launcherOpen = !this.launcherOpen; this.notifOpen = false; return;
            }
            if (e.key === 'Escape') {
                if (this.launcherOpen) { this.launcherOpen = false; return; }
                if (this.notifOpen) { this.notifOpen = false; return; }
                const visible = Object.values(this.windows).filter(w => this.isWindowVisible(w.id)).sort((a, b) => b.z - a.z);
                if (visible.length > 0) this.closeWindow(visible[0].id);
                return;
            }
            if (typing) return;
            if (e.altKey && /^[1-9]$/.test(e.key)) { e.preventDefault(); this.switchWorkspace(parseInt(e.key, 10)); }
        }
    }));
});

Alpine.start();
