@props([
    'id',
    'title' => 'Window',
    'icon' => 'web_asset',
    'workspace' => 1,
    'width' => 560,
    'height' => 420,
    'x' => 40,
    'y' => 40,
])

<div
    x-show="isWindowVisible('{{ $id }}')"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 translate-y-3 scale-[0.97]"
    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100 scale-100"
    x-transition:leave-end="opacity-0 translate-y-2 scale-[0.97]"
    @mousedown="focusWindow('{{ $id }}')"
    class="desktop-window keycap absolute flex flex-col overflow-hidden"
    :class="(windows['{{ $id }}']?.maximized ? '!rounded-[10px] is-maximized' : '')"
    :style="windowStyle('{{ $id }}')"
    style="width: {{ $width }}px; height: {{ $height }}px; left: {{ $x }}px; top: {{ $y }}px;"
    data-window-id="{{ $id }}"
>
    {{-- Title bar --}}
    <div
        class="window-titlebar window-drag-handle flex h-11 shrink-0 items-center justify-between gap-2 px-3 select-none cursor-grab active:cursor-grabbing"
        @pointerdown="startDrag($event, '{{ $id }}')"
        @dblclick="toggleMaximize('{{ $id }}')"
    >
        <div class="flex min-w-0 items-center gap-2">
            <span class="accent-gradient grid h-6 w-6 place-items-center rounded-[7px] border-2 border-[#555473]">
                <span class="icon text-[14px] text-[#232235]">{{ $icon }}</span>
            </span>
            <span class="truncate text-[13px] font-extrabold tracking-wide" style="color:var(--c-ink)">{{ $title }}</span>
            <span class="chip ml-1 hidden px-2 py-0.5 text-[10px] font-bold sm:inline-flex">ws {{ $workspace }}</span>
        </div>
        <div class="flex items-center gap-1.5">
            <button @click.stop="minimizeWindow('{{ $id }}')" class="keycap-btn grid h-7 w-7 place-items-center !rounded-[8px]" title="Minimize">
                <span class="icon text-[16px]">remove</span>
            </button>
            <button @click.stop="toggleMaximize('{{ $id }}')" class="keycap-btn grid h-7 w-7 place-items-center !rounded-[8px]" :title="windows['{{ $id }}']?.maximized ? 'Restore' : 'Maximize'">
                <span class="icon text-[16px]" x-text="windows['{{ $id }}']?.maximized ? 'close_fullscreen' : 'open_in_full'"></span>
            </button>
            <button @click.stop="closeWindow('{{ $id }}')" class="keycap-btn grid h-7 w-7 place-items-center !rounded-[8px] hover:!bg-[#ffd9e6]" title="Close">
                <span class="icon text-[16px]">close</span>
            </button>
        </div>
    </div>

    {{-- Content --}}
    <div class="min-h-0 flex-1 overflow-auto p-4 md:p-5" style="background: var(--c-surface);">
        {{ $slot }}
    </div>
</div>
