<div class="flex items-center gap-1.5">
    <template x-for="ws in workspaces" :key="ws.id">
        <button
            @click="switchWorkspace(ws.id)"
            class="group relative grid h-9 w-9 place-items-center rounded-[10px] border-2 transition-all duration-150"
            :class="activeWorkspace === ws.id
                ? 'border-[#555473] shadow-[0_2px_0_0_#555473] -translate-y-[1px]'
                : 'border-transparent hover:border-[var(--c-divider)] hover:bg-[var(--c-hover-tint)]'"
            :style="activeWorkspace === ws.id ? 'background: linear-gradient(135deg, var(--c-accent-a), var(--c-accent-b)); color:#232235;' : 'color: var(--c-ink-sub);'"
            :title="ws.name + ' (Alt+' + ws.id + ')'"
        >
            <span class="icon text-[18px]" :class="activeWorkspace === ws.id ? 'icon-fill' : ''" x-text="ws.icon"></span>
            <span
                class="pointer-events-none absolute -bottom-2 h-1 w-1 rounded-full transition"
                :style="activeWorkspace === ws.id ? 'background:#555473' : 'background:transparent'"
            ></span>
        </button>
    </template>
</div>
