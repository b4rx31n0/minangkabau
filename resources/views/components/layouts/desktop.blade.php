<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? (($appName ?? 'ProtoDev') . ' Desktop') }}</title>
    <meta name="theme-color" content="#2A2940">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" href="/icons/icon-192.png" type="image/png">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:opsz,wght@6..144,400..800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,300..700,0..1,0" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full">
    <div id="app-splash" style="position:fixed;inset:0;z-index:9999;display:flex;align-items:center;justify-content:center;background:linear-gradient(180deg,#2A2940 0%,#3a3140 100%);transition:opacity .45s ease, visibility .45s ease;">
        <div style="text-align:center;color:#F3EBDD;font-family:'Google Sans Flex',system-ui,sans-serif;">
            <div style="width:84px;height:84px;margin:0 auto 18px;border-radius:24px;background:linear-gradient(135deg,#D8A86B,#B07A4A);border:3px solid #555473;box-shadow:0 4px 0 #555473;display:grid;place-items:center;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="42" height="42" fill="#232235"><path d="M12 2a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5ZM5.5 14a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5Zm13 0a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5ZM9.2 8.4 7.1 12a4.5 4.5 0 0 0 0 4.5l.7 1.2 1.7-1-.7-1.2a2.5 2.5 0 0 1 0-2.5l2.1-3.6-1.7-1Zm5.6 0-1.7 1 2.1 3.6a2.5 2.5 0 0 1 0 2.5l-.7 1.2 1.7 1 .7-1.2a4.5 4.5 0 0 0 0-4.5l-2.1-3.6ZM10 12.8h4v-2h-4v2Z"/></svg>
            </div>
            <div style="font-size:22px;font-weight:800;letter-spacing:.02em;">{{ $appName ?? 'ProtoDev' }}</div>
            <div style="margin-top:6px;font-size:12px;font-weight:600;opacity:.72;letter-spacing:.08em;text-transform:uppercase;">Budaya Minangkabau</div>
            <div style="margin-top:18px;display:flex;gap:8px;justify-content:center;">
                <span style="width:8px;height:8px;border-radius:999px;background:#D8A86B;animation:splash-b 1s infinite ease-in-out;"></span>
                <span style="width:8px;height:8px;border-radius:999px;background:#D8A86B;animation:splash-b 1s .15s infinite ease-in-out;"></span>
                <span style="width:8px;height:8px;border-radius:999px;background:#D8A86B;animation:splash-b 1s .3s infinite ease-in-out;"></span>
            </div>
        </div>
        <style>@keyframes splash-b{0%,80%,100%{transform:scale(.4);opacity:.4}40%{transform:scale(1);opacity:1}}</style>
    </div>
    <script>
        window.addEventListener('load', function(){ var s=document.getElementById('app-splash'); if(!s) return; setTimeout(function(){ s.style.opacity='0'; s.style.visibility='hidden'; setTimeout(function(){ s.remove(); }, 500); }, 450); });
    </script>
    <div
        x-data="desktop(@js($desktopConfig ?? []))"
        x-cloak
        class="desktop-root relative min-h-dvh w-full overflow-x-hidden md:h-dvh md:overflow-hidden"
    >
        {{-- Wallpaper --}}
        <div x-ref="wallpaper" class="absolute inset-0 bg-[#1a1a1a] bg-cover bg-center bg-no-repeat transition-[background-image] duration-500" style="background-image: url('{{ '/images/wallpaper-default.png' }}');"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-black/5 via-transparent to-black/20 pointer-events-none"></div>

        {{-- Top bar --}}
        <x-topbar :profile="$profile ?? null" />

        {{-- Desktop canvas --}}
        <main x-ref="canvas" class="desktop-canvas relative px-3 pb-28 pt-3 md:absolute md:inset-x-0 md:bottom-[84px] md:top-[68px] md:px-5 md:pb-0 md:pt-0"
              :class="(infiniteDesktop && isDesktop) ? 'md:overflow-auto cursor-grab active:cursor-grabbing' : 'md:overflow-hidden'">
            <div @pointerdown="startPan($event)" @wheel="onCanvasWheel($event)"
                 class="relative mx-auto h-full w-full origin-top-left transition-transform duration-100"
                 :class="(infiniteDesktop && isDesktop) ? 'min-w-[2600px] max-w-none' : 'max-w-[1600px]'"
                 :style="(infiniteDesktop && isDesktop) ? `transform: scale(${desktopZoom}); width: ${(2600 / Math.max(desktopZoom,0.55))}px; min-height: ${100 / Math.max(desktopZoom,0.55)}%;` : ''">
                {{ $slot }}
                <template x-if="infiniteDesktop && isDesktop">
                    <div class="pointer-events-none absolute inset-y-0 left-0 w-[2600px]">
                        <div class="absolute left-6 top-2 rounded-full border border-white/20 bg-black/20 px-3 py-1 text-[10px] font-bold text-white/80 backdrop-blur">Infinity Desktop • geser ke kanan/kiri • Ctrl+scroll untuk zoom</div>
                    </div>
                </template>
            </div>
        </main>

        {{-- Mobile content flow (windows render inline on mobile via CSS) --}}
        {{-- Dock --}}
        <x-dock />

        {{-- Launcher --}}
        <x-launcher />

        {{-- Notification center --}}
        <x-notification />

        {{-- Toasts --}}
        <div class="pointer-events-none fixed right-4 top-[76px] z-[200] flex w-[min(360px,calc(100vw-2rem))] flex-col gap-2">
            <template x-for="t in $store.toast.items" :key="t.id">
                <div class="keycap-sm pointer-events-auto flex items-start gap-3 p-3 anim-toast"
                     :style="t.type === 'success' ? 'border-color:#3f8f5a' : ''">
                    <span class="icon mt-0.5 text-[20px]" style="color:var(--c-accent-b)" x-text="t.type === 'success' ? 'check_circle' : 'info'"></span>
                    <p class="text-sm font-semibold leading-snug" x-text="t.message"></p>
                </div>
            </template>
        </div>
    </div>

    <style>[x-cloak]{display:none !important;}</style>
</body>
</html>
