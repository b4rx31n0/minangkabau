<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Budaya Minangkabau — {{ $appName ?? 'ProtoDev' }}</title>
    <meta name="theme-color" content="#2A2940">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" href="/icons/icon-192.png" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans+Flex:opsz,wght@6..144,400..800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        :root {
            --lp-accent-a: #D8A86B;
            --lp-accent-b: #B07A4A;
        }
        html, body { margin:0; padding:0; overflow-x: clip; overflow-y: auto; min-height: 100%; }
        body { background: #1a1928; font-family: "Google Sans Flex", system-ui, sans-serif; color: #fff; }
        .hero-bg {
            background:
                radial-gradient(ellipse at top, color-mix(in srgb, var(--lp-accent-a) 12%, transparent), transparent 45%),
                radial-gradient(ellipse at bottom right, rgba(255,183,77,0.12), transparent 35%),
                linear-gradient(180deg, #1a1928 0%, #2a2940 45%, #3a2f2a 100%);
        }
        .floaty { animation: floaty 6s ease-in-out infinite; }
        .floaty-slow { animation: floaty 8s ease-in-out infinite; }
        @keyframes floaty { 0%,100%{ transform: translateY(0px);} 50%{ transform: translateY(-14px);} }
        .fade-up { animation: fadeUp .9s ease both; }
        .fade-up-2 { animation: fadeUp .9s .15s ease both; }
        .fade-up-3 { animation: fadeUp .9s .3s ease both; }
        .fade-up-4 { animation: fadeUp .9s .45s ease both; }
        @keyframes fadeUp { from { opacity:0; transform: translateY(24px);} to { opacity:1; transform: translateY(0);} }
        .cloud { animation: cloud 18s linear infinite; }
        .cloud2 { animation: cloud 24s linear infinite reverse; }
        @keyframes cloud { from { transform: translateX(-20px);} 50% { transform: translateX(20px);} to { transform: translateX(-20px);} }
        .shine { background: linear-gradient(90deg, var(--lp-accent-a), var(--lp-accent-b), #FFB74D, var(--lp-accent-a)); background-size: 300% 100%; -webkit-background-clip: text; background-clip: text; color: transparent; animation: shine 6s linear infinite; }
        @keyframes shine { 0%{background-position:0% 50%} 100%{background-position:100% 50%} }
        .ornament { position:absolute; border-radius:999px; filter: blur(2px); opacity:.5; animation: floaty 9s ease-in-out infinite; pointer-events:none; }
        .star { position:absolute; width:4px; height:4px; background:#fff8d6; border-radius:999px; box-shadow:0 0 10px #fff8d6; animation: twinkle 2.8s ease-in-out infinite; pointer-events:none; }
        @keyframes twinkle { 0%,100%{opacity:.2; transform:scale(1)} 50%{opacity:1; transform:scale(1.8)} }
        .scroll-ind { animation: bouncey 1.8s infinite; }
        @keyframes bouncey { 0%,100%{transform:translateY(0)} 50%{transform:translateY(8px)} }
        .card-glow:hover { box-shadow: 0 0 0 2px color-mix(in srgb, var(--lp-accent-a) 30%, transparent), 0 10px 30px rgba(0,0,0,.25); transform: translateY(-4px); }
        .accent-btn { background: linear-gradient(135deg, var(--lp-accent-a), var(--lp-accent-b)); color: #232235; }
        .accent-text { color: var(--lp-accent-a); }
    </style>
</head>
<body class="hero-bg min-h-screen">
    <div class="relative overflow-x-clip">
        <div class="ornament" style="width:220px;height:220px;left:-40px;top:120px;background:color-mix(in srgb, var(--lp-accent-a) 18%, transparent)"></div>
        <div class="ornament" style="width:180px;height:180px;right:6%;top:80px;background:rgba(255,183,77,.12);animation-delay:1s"></div>
        <div class="ornament" style="width:260px;height:260px;right:-60px;bottom:120px;background:rgba(255,117,172,.10);animation-delay:2s"></div>
        <div class="star" style="top:12%;left:15%"></div>
        <div class="star" style="top:20%;left:72%;animation-delay:.7s"></div>
        <div class="star" style="top:35%;left:84%;animation-delay:1.2s"></div>
        <div class="star" style="top:18%;left:45%;animation-delay:1.8s"></div>
        <div class="star" style="top:42%;left:10%;animation-delay:.4s"></div>

        <nav class="relative z-10 mx-auto flex max-w-7xl items-center justify-between px-5 py-5 md:px-8">
            <div class="flex items-center gap-3">
                <div class="accent-btn grid h-11 w-11 place-items-center rounded-[14px] border-2 border-[#555473] shadow-[0_3px_0_0_#555473]">
                    <span class="text-lg font-black">P</span>
                </div>
                <div>
                    <p class="text-sm font-extrabold tracking-wide">{{ $appName ?? 'ProtoDev' }}</p>
                    <p class="text-[11px] text-white/60">Minangkabau Learning Web</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('game.hub') }}" class="rounded-full border border-white/15 bg-white/5 px-4 py-2.5 text-sm font-bold text-white/85 backdrop-blur transition hover:bg-white/15">
                    Game
                </a>
                <a href="{{ route('desktop') }}" class="rounded-full border border-white/20 bg-white/10 px-5 py-2.5 text-sm font-bold backdrop-blur transition hover:bg-white/20">
                    Masuk Desktop →
                </a>
            </div>
        </nav>

        <section class="relative z-10 mx-auto grid max-w-7xl gap-10 px-5 pb-10 pt-6 md:px-8 lg:grid-cols-2 lg:items-center lg:pt-10">
            <div>
                <p class="fade-up inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-[11px] font-extrabold uppercase tracking-[0.2em] text-white/80 backdrop-blur">
                    <span class="h-2 w-2 rounded-full" style="background:var(--lp-accent-a)"></span> Web Pembelajaran Budaya Minangkabau
                </p>
                <h1 class="fade-up-2 mt-6 text-4xl font-black leading-tight md:text-6xl">
                    Jelajahi Budaya
                    <span class="shine block">Minangkabau</span>
                    dengan cara interaktif.
                </h1>
                <p class="fade-up-3 mt-5 max-w-xl text-base leading-relaxed text-white/75 md:text-lg">
                    Belajar sejarah, adat, falsafah, seni, kuliner, arsitektur, tokoh, dan kearifan lokal Minangkabau melalui desktop interaktif, materi lengkap, peta budaya, dan asisten AI.
                </p>
                <div class="fade-up-4 mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('desktop') }}" class="accent-btn inline-flex items-center gap-2 rounded-[14px] border-2 border-[#555473] px-6 py-3 text-sm font-extrabold shadow-[0_4px_0_0_#555473] transition hover:-translate-y-1">
                        Mulai Belajar
                        <span>→</span>
                    </a>
                    <a href="#materi" class="inline-flex items-center gap-2 rounded-[14px] border border-white/20 bg-white/10 px-6 py-3 text-sm font-bold backdrop-blur transition hover:bg-white/20">
                        Lihat Materi
                    </a>
                </div>

                <div class="mt-10 grid max-w-lg grid-cols-3 gap-4">
                    <div class="rounded-[16px] border border-white/10 bg-white/5 p-4 backdrop-blur">
                        <p class="text-2xl font-black" style="color:var(--lp-accent-a)">{{ count($materi['kategori'] ?? []) }}</p>
                        <p class="mt-1 text-xs font-semibold text-white/65">Kategori Materi</p>
                    </div>
                    <div class="rounded-[16px] border border-white/10 bg-white/5 p-4 backdrop-blur">
                        <p class="text-2xl font-black text-[#FFB74D]">AI</p>
                        <p class="mt-1 text-xs font-semibold text-white/65">Asisten Budaya</p>
                    </div>
                    <div class="rounded-[16px] border border-white/10 bg-white/5 p-4 backdrop-blur">
                        <p class="text-2xl font-black text-[#FF9ECB]">Live</p>
                        <p class="mt-1 text-xs font-semibold text-white/65">Desktop Interaktif</p>
                    </div>
                </div>
            </div>

            <div class="relative mx-auto w-full max-w-[680px]">
                <div class="absolute -left-8 top-10 h-24 w-24 rounded-full blur-xl" style="background:color-mix(in srgb, var(--lp-accent-a) 20%, transparent)"></div>
                <div class="absolute -right-4 bottom-10 h-28 w-28 rounded-full bg-[#FFB74D]/10 blur-xl"></div>

                <div class="floaty relative rounded-[28px] border border-white/10 bg-white/5 p-4 shadow-[0_20px_60px_rgba(0,0,0,0.35)] backdrop-blur-md">
                    <div class="overflow-hidden rounded-[20px] border border-white/10 bg-gradient-to-b from-[#6ec6ff]/10 via-[#2a2940]/10 to-[#4a3b2f]/20 p-3">
                        <div class="mb-3 flex justify-between px-2 text-[11px] font-semibold text-white/60">
                            <span>Ranah Minang</span>
                            <span>Rumah Gadang</span>
                        </div>

                        <div class="relative">
                            <div class="cloud absolute left-4 top-3 z-10 h-8 w-20 rounded-full bg-white/20 blur-[2px]"></div>
                            <div class="cloud2 absolute right-10 top-8 z-10 h-6 w-16 rounded-full bg-white/15 blur-[2px]"></div>
                            <img src="{{ asset('images/rumah-gadang-landing.avif') }}" alt="Rumah Gadang Minangkabau" class="relative z-[1] mx-auto w-full max-h-[420px] rounded-[16px] object-contain drop-shadow-[0_12px_30px_rgba(0,0,0,0.35)]">
                        </div>

                        <div class="mt-4 grid grid-cols-3 gap-3 text-center">
                            <div class="rounded-[14px] bg-black/15 px-3 py-3">
                                <p class="text-xs font-bold text-white/90">Adat</p>
                                <p class="mt-1 text-[11px] text-white/65">Matrilineal & ABS-SBK</p>
                            </div>
                            <div class="rounded-[14px] bg-black/15 px-3 py-3">
                                <p class="text-xs font-bold text-[#FFB74D]">Budaya</p>
                                <p class="mt-1 text-[11px] text-white/65">Seni, bahasa, kuliner</p>
                            </div>
                            <div class="rounded-[14px] bg-black/15 px-3 py-3">
                                <p class="text-xs font-bold text-[#FF9ECB]">AI</p>
                                <p class="mt-1 text-[11px] text-white/65">Tanya jawab interaktif</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="scroll-ind relative z-10 pb-8 text-center text-white/50">
            <p class="text-xs font-semibold">Scroll untuk lihat materi</p>
            <p class="mt-1 text-lg">⌄</p>
        </div>
    </div>

    <section id="materi" class="relative z-10 mx-auto max-w-7xl px-5 py-14 md:px-8">
        <div class="mb-8 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-[0.2em] text-white/60">Materi Lengkap</p>
                <h2 class="mt-2 text-3xl font-black md:text-4xl">Belajar Budaya Minangkabau</h2>
                <p class="mt-3 max-w-2xl text-sm leading-relaxed text-white/70">Semua materi tersedia di desktop interaktif: bisa dibuka lewat launcher, dicari, dipelajari, dan ditanyakan ke AI.</p>
            </div>
            <a href="{{ route('desktop') }}" class="inline-flex items-center gap-2 rounded-[12px] border border-white/15 bg-white/10 px-4 py-2 text-sm font-bold hover:bg-white/15">Buka Desktop →</a>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach(($materi['kategori'] ?? []) as $kat)
                <div class="card-glow rounded-[20px] border border-white/10 bg-white/5 p-5 backdrop-blur transition duration-300">
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <span class="grid h-10 w-10 place-items-center rounded-[12px] border border-white/10 bg-white/10 text-sm font-black text-white/85">{{ $loop->iteration }}</span>
                        <span class="rounded-full bg-white/10 px-2 py-1 text-[10px] font-bold text-white/60">{{ count($kat['subkategori'] ?? []) }} submateri</span>
                    </div>
                    <h3 class="text-base font-extrabold">{{ $kat['nama'] }}</h3>
                    <p class="mt-2 text-xs leading-relaxed text-white/65">
                        {{ collect($kat['subkategori'] ?? [])->pluck('nama')->take(3)->implode(', ') }}{{ count($kat['subkategori'] ?? []) > 3 ? ', ...' : '' }}
                    </p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="relative z-10 mx-auto max-w-7xl px-5 pb-16 md:px-8">
        <div class="rounded-[28px] border border-white/10 p-8 backdrop-blur md:p-10" style="background:linear-gradient(90deg, color-mix(in srgb, var(--lp-accent-a) 12%, transparent), rgba(255,255,255,0.05), rgba(255,183,77,0.10));">
            <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.2em] text-[#FFB74D]">Siap Belajar?</p>
                    <h2 class="mt-2 text-2xl font-black md:text-3xl">Masuk ke Desktop Pembelajaran</h2>
                    <p class="mt-3 max-w-2xl text-sm leading-relaxed text-white/70">Buka materi, jelajah motif, peta budaya, kuis, YouTube, dan tanya AI tentang Minangkabau dalam satu tempat.</p>
                </div>
                <a href="{{ route('desktop') }}" class="accent-btn inline-flex items-center justify-center gap-2 rounded-[14px] border-2 border-[#555473] px-6 py-3 text-sm font-extrabold shadow-[0_4px_0_0_#555473]">
                    Masuk Desktop
                </a>
            </div>
        </div>
    </section>

    <footer class="border-t border-white/10 px-5 py-6 text-center text-xs text-white/45">
        {{ $appName ?? 'ProtoDev' }} — Web Pembelajaran Budaya Minangkabau
    </footer>

    <script>
        // Follow desktop accent/palette
        try {
            const raw = localStorage.getItem('protodev-palette');
            if (raw) {
                const p = JSON.parse(raw);
                if (p && p.a) document.documentElement.style.setProperty('--lp-accent-a', p.a);
                if (p && p.b) document.documentElement.style.setProperty('--lp-accent-b', p.b);
            }
        } catch (e) {}
    </script>
</body>
</html>
