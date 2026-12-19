<div
    x-show="notifOpen"
    x-transition:enter="transition ease-out duration-180"
    x-transition:enter-start="opacity-0 -translate-y-2 scale-[0.98]"
    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
    x-transition:leave="transition ease-in duration-120"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0 -translate-y-2"
    @click.outside="notifOpen = false"
    class="fixed right-3 top-[72px] z-[110] w-[min(360px,calc(100vw-1.5rem))] md:right-5"
>
    <div class="keycap overflow-hidden">
        <div class="flex items-center justify-between gap-2 border-b-2 border-[var(--c-divider)] px-4 py-3">
            <div class="flex items-center gap-2">
                <span class="icon icon-fill text-[20px]" style="color:#FF75AC">notifications</span>
                <span class="text-sm font-extrabold">Notification Center</span>
            </div>
            <button @click="notifOpen = false" class="keycap-btn grid h-7 w-7 place-items-center !rounded-[8px]">
                <span class="icon text-[16px]">close</span>
            </button>
        </div>

        <div class="max-h-[360px] space-y-2 overflow-auto p-3">
            @if(session('contact_success'))
                <div class="rounded-[10px] border-2 border-[#7acb9a] bg-[#ecfbf2] p-3 text-[#2e6b4a]">
                    <p class="text-xs font-extrabold uppercase tracking-wide">Sukses</p>
                    <p class="mt-1 text-sm font-semibold">{{ session('contact_success') }}</p>
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-[10px] border-2 border-[#f0a3b8] bg-[#fff1f4] p-3 text-[#8a3450]">
                    <p class="text-xs font-extrabold uppercase tracking-wide">Periksa input</p>
                    <ul class="mt-1 list-disc pl-4 text-sm font-semibold">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="rounded-[10px] border-2 border-[var(--c-divider)] p-3" style="background:var(--c-surface-hover)">
                <div class="flex items-start gap-2">
                    <span class="icon text-[18px]" style="color:var(--c-accent-b)">info</span>
                    <div>
                        <p class="text-sm font-bold">Tip shortcut</p>
                        <p class="mt-0.5 text-xs font-semibold" style="color:var(--c-ink-sub)">Gunakan <span class="font-extrabold">Ctrl+K</span> untuk launcher, <span class="font-extrabold">Alt+1..4</span> pindah workspace, <span class="font-extrabold">Esc</span> tutup window/modal.</p>
                    </div>
                </div>
            </div>

            <div class="rounded-[10px] border-2 border-[var(--c-divider)] p-3" style="background:var(--c-surface-hover)">
                <div class="flex items-start gap-2">
                    <span class="icon text-[18px]" style="color:#04bdb3">wallpaper</span>
                    <div>
                        <p class="text-sm font-bold">Wallpaper & Palet</p>
                        <p class="mt-0.5 text-xs font-semibold" style="color:var(--c-ink-sub)">Ganti wallpaper lalu klik <span class="font-extrabold">Buat Palet</span> agar warna UI mengikuti wallpaper.</p>
                    </div>
                </div>
            </div>

            <div class="rounded-[10px] border-2 border-[var(--c-divider)] p-3" style="background:var(--c-surface-hover)">
                <div class="flex items-start gap-2">
                    <span class="icon text-[18px]" style="color:#FFB74D">map</span>
                    <div>
                        <p class="text-sm font-bold">Peta Budaya</p>
                        <p class="mt-0.5 text-xs font-semibold" style="color:var(--c-ink-sub)">Buka workspace <span class="font-extrabold">Peta Budaya</span> untuk menjelajahi lokasi budaya Minangkabau.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
