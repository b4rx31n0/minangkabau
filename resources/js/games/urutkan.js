// Game: Urutkan (Fase 5)
// Mode: timeline sejarah & langkah adat/kuliner.
// Fitur: drag-drop (pointer) + tombol naik/turun (aksesibel), cek jawaban, penjelasan.

document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('urutkan-app');
    if (!root) return;

    const sets = Array.isArray(window.GAME_URUTKAN_SETS) ? window.GAME_URUTKAN_SETS : [];
    const setSelect = document.getElementById('urutkan-set');
    const modeBadge = document.getElementById('urutkan-mode-badge');
    const titleEl = document.getElementById('urutkan-title');
    const descEl = document.getElementById('urutkan-desc');
    const listEl = document.getElementById('urutkan-list');
    const checkBtn = document.getElementById('urutkan-check');
    const shuffleBtn = document.getElementById('urutkan-shuffle');
    const nextSetBtn = document.getElementById('urutkan-next-set');
    const statusEl = document.getElementById('urutkan-status');
    const correctEl = document.getElementById('urutkan-correct');

    let currentSetIndex = 0;
    let currentItems = []; // current order
    let checked = false;
    let dragState = null;

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function shuffle(arr) {
        const a = arr.slice();
        for (let i = a.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [a[i], a[j]] = [a[j], a[i]];
        }
        // avoid accidentally already-sorted
        const same = a.every((it, i) => it.urutan === i + 1);
        if (same && a.length > 1) [a[0], a[1]] = [a[1], a[0]];
        return a;
    }

    function modeLabel(mode) {
        return mode === 'timeline' ? 'Timeline' : 'Langkah';
    }

    function setScoreDisplay(val) {
        if (window.GameScore) window.GameScore.setScore(val);
    }

    function renderSetOptions() {
        setSelect.innerHTML = '';
        sets.forEach((s, idx) => {
            const opt = document.createElement('option');
            opt.value = String(idx);
            opt.textContent = `${modeLabel(s.mode)}: ${s.judul}`;
            setSelect.appendChild(opt);
        });
    }

    function loadSet(index) {
        currentSetIndex = index;
        const set = sets[index];
        if (!set) return;
        setSelect.value = String(index);
        modeBadge.textContent = modeLabel(set.mode);
        modeBadge.style.background = set.mode === 'timeline'
            ? 'color-mix(in srgb, #8FAED9 18%, var(--c-surface))'
            : 'color-mix(in srgb, #C9A27C 18%, var(--c-surface))';
        titleEl.textContent = set.judul;
        descEl.textContent = set.deskripsi || '';
        checked = false;
        statusEl.textContent = '';
        currentItems = shuffle(set.items || []);
        correctEl.textContent = `0/${currentItems.length}`;
        setScoreDisplay(0);
        if (window.GameScore) window.GameScore.setTimer('--:--');
        renderList();
    }

    function renderList() {
        listEl.innerHTML = '';
        currentItems.forEach((item, idx) => {
            const card = document.createElement('div');
            card.className = 'urutkan-card game-panel-soft p-3 md:p-4';
            card.dataset.id = String(item.id);
            card.dataset.index = String(idx);

            const showYear = (sets[currentSetIndex]?.mode === 'timeline' && item.tahun);
            card.innerHTML = `
                <div class="flex items-start gap-3">
                    <button type="button" class="urutkan-handle keycap-btn grid h-10 w-10 shrink-0 place-items-center !rounded-[10px] cursor-grab active:cursor-grabbing" title="Geser untuk memindah" aria-label="Geser urutan">
                        <span class="icon text-[20px]">drag_indicator</span>
                    </button>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="urutkan-pos inline-flex h-7 min-w-7 items-center justify-center rounded-[8px] border-2 border-[#555473] px-1.5 text-[11px] font-black" style="background:var(--c-surface);color:var(--c-ink)">${idx + 1}</span>
                            ${showYear ? `<span class="chip px-2 py-0.5 text-[10px] font-bold">${escapeHtml(String(item.tahun))}</span>` : ''}
                            <p class="text-sm font-extrabold md:text-base" style="color:var(--c-ink)">${escapeHtml(item.teks)}</p>
                        </div>
                        <div class="urutkan-explain mt-2 hidden rounded-[10px] border border-[var(--c-divider)] px-3 py-2 text-sm font-semibold" style="background:var(--c-surface);color:var(--c-ink-sub)"></div>
                    </div>
                    <div class="flex shrink-0 flex-col gap-1">
                        <button type="button" class="urutkan-up keycap-btn grid h-8 w-8 place-items-center !rounded-[8px]" title="Naik" aria-label="Pindah ke atas">
                            <span class="icon text-[16px]">keyboard_arrow_up</span>
                        </button>
                        <button type="button" class="urutkan-down keycap-btn grid h-8 w-8 place-items-center !rounded-[8px]" title="Turun" aria-label="Pindah ke bawah">
                            <span class="icon text-[16px]">keyboard_arrow_down</span>
                        </button>
                    </div>
                </div>
            `;

            card.querySelector('.urutkan-up').addEventListener('click', () => moveItem(idx, idx - 1));
            card.querySelector('.urutkan-down').addEventListener('click', () => moveItem(idx, idx + 1));

            const handle = card.querySelector('.urutkan-handle');
            handle.addEventListener('pointerdown', (e) => startDrag(e, idx));
            // Prevent touch scroll when dragging handle
            handle.addEventListener('touchstart', (e) => e.preventDefault(), { passive: false });

            listEl.appendChild(card);
        });
        refreshCardNumbers();
    }

    function refreshCardNumbers() {
        listEl.querySelectorAll('.urutkan-card').forEach((card, i) => {
            const pos = card.querySelector('.urutkan-pos');
            if (pos) pos.textContent = String(i + 1);
            card.dataset.index = String(i);
        });
    }

    function moveItem(from, to) {
        if (to < 0 || to >= currentItems.length || from === to) return;
        const item = currentItems.splice(from, 1)[0];
        currentItems.splice(to, 0, item);
        checked = false;
        statusEl.textContent = '';
        renderList();
        // focus the moved item's up/down for keyboard continuity
        const cards = listEl.querySelectorAll('.urutkan-card');
        const target = cards[to];
        if (target) {
            const btn = target.querySelector(from < to ? '.urutkan-down' : '.urutkan-up');
            if (btn) btn.focus({ preventScroll: true });
        }
    }

    function startDrag(e, index) {
        if (e.button !== 0) return;
        e.preventDefault();
        const card = listEl.querySelectorAll('.urutkan-card')[index];
        if (!card) return;
        dragState = { index, pointerId: e.pointerId, card };
        card.classList.add('is-dragging');
        card.setPointerCapture?.(e.pointerId);

        const onMove = (ev) => onDragMove(ev);
        const onUp = (ev) => {
            endDrag(ev);
            window.removeEventListener('pointermove', onMove);
            window.removeEventListener('pointerup', onUp);
            window.removeEventListener('pointercancel', onUp);
        };
        window.addEventListener('pointermove', onMove);
        window.addEventListener('pointerup', onUp);
        window.addEventListener('pointercancel', onUp);
    }

    function onDragMove(e) {
        if (!dragState) return;
        const cards = Array.from(listEl.querySelectorAll('.urutkan-card'));
        const over = cards.find((c) => {
            if (c === dragState.card) return false;
            const r = c.getBoundingClientRect();
            return e.clientY >= r.top && e.clientY <= r.bottom;
        });
        if (!over) return;
        const from = dragState.index;
        const to = parseInt(over.dataset.index, 10);
        if (Number.isNaN(to) || to === from) return;

        const item = currentItems.splice(from, 1)[0];
        currentItems.splice(to, 0, item);
        dragState.index = to;
        checked = false;
        statusEl.textContent = '';
        renderList();
        // restore dragging class on the moved card
        const newCards = listEl.querySelectorAll('.urutkan-card');
        const moved = newCards[to];
        if (moved) moved.classList.add('is-dragging');
        dragState.card = moved;
    }

    function endDrag() {
        if (!dragState) return;
        const cards = listEl.querySelectorAll('.urutkan-card');
        cards.forEach((c) => c.classList.remove('is-dragging'));
        dragState = null;
        refreshCardNumbers();
    }

    async function checkAnswer() {
        const set = sets[currentSetIndex];
        if (!set) return;
        checked = true;
        let correct = 0;
        const cards = listEl.querySelectorAll('.urutkan-card');

        currentItems.forEach((item, idx) => {
            const shouldBe = idx + 1;
            const isCorrect = item.urutan === shouldBe;
            if (isCorrect) correct++;
            const card = cards[idx];
            if (!card) return;
            card.style.borderColor = isCorrect ? '#3f8f5a' : '#d96b8a';
            card.style.background = isCorrect ? '#ecfbf2' : '#fff1f4';
            card.style.boxShadow = 'none';
            const explain = card.querySelector('.urutkan-explain');
            if (explain) {
                const prefix = isCorrect ? '<span style="color:#2e6b4a;font-weight:800">Posisi benar.</span> ' : `<span style="color:#8a3450;font-weight:800">Seharusnya urutan ${item.urutan}.</span> `;
                explain.innerHTML = prefix + escapeHtml(item.penjelasan || '');
                explain.classList.remove('hidden');
            }
        });

        correctEl.textContent = `${correct}/${currentItems.length}`;
        const score = correct * 20;
        setScoreDisplay(score);

        if (correct === currentItems.length) {
            statusEl.textContent = 'Semua urutan sudah benar!';
            statusEl.style.color = '#2e8b57';
        } else {
            statusEl.textContent = `Masih ada ${currentItems.length - correct} posisi yang belum tepat. Coba perbaiki lalu periksa lagi.`;
            statusEl.style.color = '#8a3450';
        }

        if (window.GameScore) {
            const res = await window.GameScore.submit({
                game: 'urutkan',
                score,
                meta: { set: set.kunci, mode: set.mode, correct, total: currentItems.length },
            });
            if (correct === currentItems.length) {
                window.GameScore.showResult({
                    title: 'Urutan tepat!',
                    subtitle: `"${set.judul}" selesai dengan benar.`,
                    score,
                    best: res.best ?? window.GameScore.best('urutkan'),
                    icon: 'emoji_events',
                    extraHtml: `<p class="mt-3 text-sm font-semibold" style="color:var(--c-ink-sub)">Kamu menempatkan ${correct}/${currentItems.length} item di posisi yang benar.</p>`,
                    onReplay: () => loadSet(currentSetIndex),
                });
            }
        }
    }

    setSelect.addEventListener('change', () => loadSet(parseInt(setSelect.value, 10) || 0));
    shuffleBtn.addEventListener('click', () => loadSet(currentSetIndex));
    nextSetBtn.addEventListener('click', () => loadSet((currentSetIndex + 1) % sets.length));
    checkBtn.addEventListener('click', checkAnswer);

    // styles
    const style = document.createElement('style');
    style.textContent = `
        .urutkan-card { transition: transform 120ms ease, border-color 120ms ease, background-color 120ms ease; }
        .urutkan-card.is-dragging { opacity: .72; transform: scale(0.995); outline: 2px dashed color-mix(in srgb, var(--game-accent) 70%, #555473); outline-offset: 2px; }
        .urutkan-handle { touch-action: none; }
    `;
    document.head.appendChild(style);

    if (sets.length === 0) {
        listEl.innerHTML = '<div class="rounded-[12px] border-2 border-[var(--c-divider)] p-4 text-sm font-semibold" style="color:var(--c-ink-sub)">Data set urutan belum tersedia. Jalankan seeder game urutkan.</div>';
        return;
    }

    renderSetOptions();
    loadSet(0);
});