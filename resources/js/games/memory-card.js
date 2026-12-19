// Game: Memory Card Budaya (Fase 3)
// Pasangkan kartu gambar dengan nama. 3 level, hitung langkah & waktu.

document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('memory-app');
    if (!root) return;

    const allCards = Array.isArray(window.GAME_MEMORY_CARDS) ? window.GAME_MEMORY_CARDS : [];
    const board = document.getElementById('memory-board');
    const movesEl = document.getElementById('memory-moves');
    const matchedEl = document.getElementById('memory-matched');
    const factWrap = document.getElementById('memory-fact');
    const factTitle = document.getElementById('memory-fact-title');
    const factText = document.getElementById('memory-fact-text');
    const restartBtn = document.getElementById('memory-restart');
    const levelBtns = Array.from(document.querySelectorAll('.memory-level-btn'));

    let level = 'mudah';
    let pairCount = 6;
    let deck = [];
    let first = null;
    let second = null;
    let lock = false;
    let moves = 0;
    let matchedPairs = 0;
    let startedAt = null;
    let timerId = null;
    let finished = false;

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function isImagePath(val) {
        return typeof val === 'string' && (/^(\/|https?:\/\/)/.test(val) || /\.(svg|png|jpg|jpeg|webp|gif)$/i.test(val));
    }

    function shuffle(arr) {
        const a = arr.slice();
        for (let i = a.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [a[i], a[j]] = [a[j], a[i]];
        }
        return a;
    }

    function formatTime(ms) {
        const s = Math.max(0, Math.floor(ms / 1000));
        const m = Math.floor(s / 60);
        const r = s % 60;
        return String(m).padStart(2, '0') + ':' + String(r).padStart(2, '0');
    }

    function startTimer() {
        if (timerId) clearInterval(timerId);
        startedAt = Date.now();
        const tick = () => {
            if (window.GameScore) window.GameScore.setTimer(formatTime(Date.now() - startedAt));
        };
        tick();
        timerId = setInterval(tick, 1000);
    }

    function stopTimer() {
        if (timerId) clearInterval(timerId);
        timerId = null;
    }

    function ensureTimerStarted() {
        if (!startedAt) startTimer();
    }

    function setLevel(newLevel, newPairs) {
        level = newLevel;
        pairCount = newPairs;
        levelBtns.forEach((btn) => {
            const active = btn.dataset.level === level;
            btn.style.background = active ? 'linear-gradient(135deg, var(--game-accent), color-mix(in srgb, var(--game-accent) 55%, #555473))' : '';
            btn.style.color = active ? '#232235' : '';
        });
        resetGame();
    }

    function buildDeck() {
        const chosen = shuffle(allCards).slice(0, pairCount);
        const cards = [];
        chosen.forEach((item) => {
            cards.push({
                pairKey: item.kunci,
                type: 'gambar',
                nama: item.nama,
                gambar: item.gambar,
                fakta: item.fakta,
            });
            cards.push({
                pairKey: item.kunci,
                type: 'nama',
                nama: item.nama,
                gambar: item.gambar,
                fakta: item.fakta,
            });
        });
        return shuffle(cards);
    }

    function updateStats() {
        movesEl.textContent = String(moves);
        matchedEl.textContent = `${matchedPairs}/${pairCount}`;
        if (window.GameScore) window.GameScore.setScore(matchedPairs);
    }

    function renderBoard() {
        board.innerHTML = '';
        const cols = pairCount <= 6 ? 4 : (pairCount <= 8 ? 4 : 5);
        board.style.gridTemplateColumns = `repeat(${cols}, minmax(0, 1fr))`;

        deck.forEach((card, idx) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'memory-card';
            btn.dataset.index = String(idx);
            btn.setAttribute('aria-label', 'Kartu memori');
            btn.innerHTML = `
                <div class="memory-card-inner">
                    <div class="memory-face memory-front">
                        <span class="icon text-[28px]" style="color:var(--game-accent)">stadia_controller</span>
                        <span class="mt-1 text-[9px] font-extrabold uppercase tracking-[0.14em]" style="color:var(--c-ink-sub)">Budaya</span>
                    </div>
                    <div class="memory-face memory-back ${card.type === 'nama' ? 'is-name' : 'is-image'}">
                        ${card.type === 'gambar'
                            ? (isImagePath(card.gambar)
                                ? `<img src="${escapeHtml(card.gambar)}" alt="${escapeHtml(card.nama)}" class="memory-img">`
                                : `<span class="memory-emoji" aria-hidden="true">${escapeHtml(card.gambar)}</span>`)
                            : `<span class="memory-name">${escapeHtml(card.nama)}</span>`}
                        <span class="memory-type-label">${card.type === 'gambar' ? 'Gambar' : 'Nama'}</span>
                    </div>
                </div>
            `;
            btn.addEventListener('click', () => onCardClick(idx));
            board.appendChild(btn);
        });
    }

    function cardEl(index) {
        return board.querySelector(`[data-index="${index}"]`);
    }

    function reveal(index) {
        const el = cardEl(index);
        if (el) el.classList.add('is-flipped');
    }

    function hide(index) {
        const el = cardEl(index);
        if (el) el.classList.remove('is-flipped');
    }

    function markMatched(index) {
        const el = cardEl(index);
        if (el) {
            el.classList.add('is-matched');
            el.disabled = true;
        }
    }

    function onCardClick(index) {
        if (lock || finished) return;
        const card = deck[index];
        const el = cardEl(index);
        if (!card || !el || el.classList.contains('is-flipped') || el.classList.contains('is-matched')) return;

        ensureTimerStarted();
        reveal(index);

        if (first === null) {
            first = index;
            return;
        }

        second = index;
        moves += 1;
        updateStats();
        lock = true;

        const a = deck[first];
        const b = deck[second];
        const isMatch = a.pairKey === b.pairKey && a.type !== b.type;

        if (isMatch) {
            setTimeout(() => {
                markMatched(first);
                markMatched(second);
                matchedPairs += 1;
                showFact(a);
                updateStats();
                resetPick();
                lock = false;
                if (matchedPairs === pairCount) finish();
            }, 320);
        } else {
            setTimeout(() => {
                hide(first);
                hide(second);
                resetPick();
                lock = false;
            }, 780);
        }
    }

    function resetPick() {
        first = null;
        second = null;
    }

    function showFact(card) {
        factTitle.textContent = card.nama;
        factText.textContent = card.fakta || '';
        factWrap.classList.remove('hidden');
        factWrap.classList.remove('memory-fact-pop');
        void factWrap.offsetWidth;
        factWrap.classList.add('memory-fact-pop');
    }

    function hideFact() {
        factWrap.classList.add('hidden');
        factTitle.textContent = '';
        factText.textContent = '';
    }

    async function finish() {
        finished = true;
        stopTimer();
        const elapsedMs = startedAt ? (Date.now() - startedAt) : 0;
        const seconds = Math.max(1, Math.round(elapsedMs / 1000));
        // Skor: makin sedikit langkah & cepat makin tinggi. Minimum 10.
        const score = Math.max(10, (pairCount * 100) - (moves * 6) - Math.floor(seconds / 2));

        let best = 0;
        if (window.GameScore) {
            const res = await window.GameScore.submit({
                game: 'memory-card',
                score,
                meta: { level, pairs: pairCount, moves, seconds, matched: matchedPairs },
            });
            best = res.best ?? window.GameScore.best('memory-card');
        }

        const subtitle = `Level ${labelLevel(level)} selesai: ${pairCount} pasang, ${moves} langkah, ${formatTime(elapsedMs)}.`;
        if (window.GameScore) {
            window.GameScore.showResult({
                title: 'Semua cocok! 🎉',
                subtitle,
                score,
                best,
                icon: 'emoji_events',
                extraHtml: `
                    <div class="mt-3 grid grid-cols-3 gap-2 text-center">
                        <div class="rounded-[10px] border-2 border-[var(--c-divider)] p-2" style="background:var(--c-surface-hover)">
                            <p class="text-[10px] font-extrabold uppercase tracking-wide" style="color:var(--c-ink-sub)">Langkah</p>
                            <p class="text-base font-black" style="color:var(--c-ink)">${moves}</p>
                        </div>
                        <div class="rounded-[10px] border-2 border-[var(--c-divider)] p-2" style="background:var(--c-surface-hover)">
                            <p class="text-[10px] font-extrabold uppercase tracking-wide" style="color:var(--c-ink-sub)">Waktu</p>
                            <p class="text-base font-black" style="color:var(--c-ink)">${formatTime(elapsedMs)}</p>
                        </div>
                        <div class="rounded-[10px] border-2 border-[var(--c-divider)] p-2" style="background:var(--c-surface-hover)">
                            <p class="text-[10px] font-extrabold uppercase tracking-wide" style="color:var(--c-ink-sub)">Level</p>
                            <p class="text-base font-black" style="color:var(--c-ink)">${labelLevel(level)}</p>
                        </div>
                    </div>`,
                onReplay: () => resetGame(),
            });
        }
    }

    function labelLevel(l) {
        return ({ mudah: 'Mudah', sedang: 'Sedang', sulit: 'Sulit' })[l] || l;
    }

    function resetGame() {
        stopTimer();
        startedAt = null;
        first = null;
        second = null;
        lock = false;
        moves = 0;
        matchedPairs = 0;
        finished = false;
        deck = buildDeck();
        hideFact();
        renderBoard();
        updateStats();
        if (window.GameScore) {
            window.GameScore.setScore(0);
            window.GameScore.setTimer('00:00');
        }
    }

    // styles
    const style = document.createElement('style');
    style.textContent = `
        .memory-card { perspective: 900px; min-height: 118px; }
        @media (min-width: 768px) { .memory-card { min-height: 132px; } }
        .memory-card-inner {
            position: relative; width: 100%; height: 100%; min-height: 118px;
            transform-style: preserve-3d; transition: transform 260ms ease;
        }
        @media (min-width: 768px) { .memory-card-inner { min-height: 132px; } }
        .memory-card.is-flipped .memory-card-inner,
        .memory-card.is-matched .memory-card-inner { transform: rotateY(180deg); }
        .memory-face {
            position: absolute; inset: 0; backface-visibility: hidden; -webkit-backface-visibility: hidden;
            border: 2px solid #555473; border-radius: 14px; box-shadow: 0 3px 0 0 #555473;
            display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 10px;
        }
        .memory-front {
            background: linear-gradient(180deg, var(--c-surface), var(--c-surface-hover));
        }
        .memory-back { transform: rotateY(180deg); background: var(--c-surface); }
        .memory-back.is-image { background: color-mix(in srgb, var(--game-accent) 10%, var(--c-surface)); }
        .memory-back.is-name { background: color-mix(in srgb, #7FE8D8 10%, var(--c-surface)); }
        .memory-emoji { font-size: 40px; line-height: 1; }
        @media (min-width: 768px) { .memory-emoji { font-size: 46px; } }
        .memory-img { width: 64px; height: 64px; object-fit: contain; }
        .memory-name { font-size: 13px; font-weight: 800; text-align: center; line-height: 1.3; color: var(--c-ink); }
        @media (min-width: 768px) { .memory-name { font-size: 14px; } }
        .memory-type-label {
            margin-top: 8px; font-size: 9px; font-weight: 800; text-transform: uppercase; letter-spacing: .12em;
            color: var(--c-ink-sub); padding: 2px 8px; border-radius: 999px; border: 1px solid var(--c-divider);
            background: var(--c-surface);
        }
        .memory-card.is-matched .memory-face {
            border-color: #3f8f5a; box-shadow: 0 3px 0 0 #3f8f5a;
            background: #ecfbf2;
        }
        .memory-card:focus-visible { outline: 3px solid var(--game-accent); outline-offset: 2px; border-radius: 14px; }
        @keyframes memory-fact-pop { from { opacity:0; transform: translateY(6px);} to { opacity:1; transform: translateY(0);} }
        .memory-fact-pop { animation: memory-fact-pop .22s ease; }
    `;
    document.head.appendChild(style);

    // level handlers
    levelBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const p = parseInt(btn.dataset.pairs || '6', 10);
            setLevel(btn.dataset.level || 'mudah', p);
        });
    });
    restartBtn.addEventListener('click', () => resetGame());

    // init
    if (allCards.length < 6) {
        board.innerHTML = '<div class="col-span-full rounded-[12px] border-2 border-[var(--c-divider)] p-4 text-sm font-semibold" style="color:var(--c-ink-sub)">Data kartu belum cukup. Jalankan seeder game memory card.</div>';
        return;
    }

    // default level
    setLevel('mudah', 6);
});