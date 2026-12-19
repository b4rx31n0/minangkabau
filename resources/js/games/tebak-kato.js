// Game: Tebak Kato (Fase 4) - Wordle 5 huruf Minangkabau
// Mode harian (berdasarkan tanggal) + latihan acak.

document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('tebak-app');
    if (!root) return;

    const payload = window.GAME_TEBAK_KATO || {};
    const words = Array.isArray(payload.words) ? payload.words : [];
    const daily = payload.daily || null;
    const todayKey = payload.today || '';

    const board = document.getElementById('tebak-board');
    const msgEl = document.getElementById('tebak-message');
    const attemptEl = document.getElementById('tebak-attempt');
    const answerEl = document.getElementById('tebak-answer');
    const meaningEl = document.getElementById('tebak-meaning');
    const exampleEl = document.getElementById('tebak-example');
    const resultCard = document.getElementById('tebak-result-card');
    const dailyBtn = document.getElementById('mode-daily');
    const practiceBtn = document.getElementById('mode-practice');
    const nextPracticeBtn = document.getElementById('tebak-next-practice');

    const ROWS = 6;
    const COLS = 5;
    const KB_ROWS = [
        ['Q','W','E','R','T','Y','U','I','O','P'],
        ['A','S','D','F','G','H','J','K','L'],
        ['ENTER','Z','X','C','V','B','N','M','⌫'],
    ];

    let mode = 'daily'; // 'daily' | 'practice'
    let target = null; // {kata, arti, contoh}
    let grid = Array.from({ length: ROWS }, () => Array(COLS).fill(''));
    let row = 0;
    let col = 0;
    let done = false;
    let keyStates = {}; // letter -> 'correct'|'present'|'absent'

    function normalizeWord(w) {
        return String(w || '').toLowerCase().replace(/[^a-z]/g, '').slice(0, COLS);
    }

    function setMessage(text, tone) {
        msgEl.textContent = text || '';
        if (tone === 'error') msgEl.style.color = '#b84a63';
        else if (tone === 'success') msgEl.style.color = '#2e8b57';
        else msgEl.style.color = 'var(--c-ink-sub)';
    }

    function setMode(newMode) {
        mode = newMode;
        const activeDaily = mode === 'daily';
        dailyBtn.style.background = activeDaily ? 'linear-gradient(135deg, var(--game-accent), color-mix(in srgb, var(--game-accent) 55%, #555473))' : '';
        dailyBtn.style.color = activeDaily ? '#232235' : '';
        practiceBtn.style.background = !activeDaily ? 'linear-gradient(135deg, var(--game-accent), color-mix(in srgb, var(--game-accent) 55%, #555473))' : '';
        practiceBtn.style.color = !activeDaily ? '#232235' : '';
        startRound();
    }

    function pickTarget() {
        if (mode === 'daily' && daily && normalizeWord(daily.kata).length === COLS) {
            return { ...daily, kata: normalizeWord(daily.kata) };
        }
        const pool = words.filter(w => normalizeWord(w.kata).length === COLS);
        if (pool.length === 0) return null;
        const pick = pool[Math.floor(Math.random() * pool.length)];
        return { ...pick, kata: normalizeWord(pick.kata) };
    }

    function resetBoard() {
        grid = Array.from({ length: ROWS }, () => Array(COLS).fill(''));
        row = 0;
        col = 0;
        done = false;
        keyStates = {};
        board.querySelectorAll('.tebak-cell').forEach((cell) => {
            cell.textContent = '';
            cell.className = 'tebak-cell';
            cell.removeAttribute('data-state');
        });
        renderKeyboard();
        updateAttempt();
        hideResult();
        setMessage(mode === 'daily' ? 'Tebak kato harian dalam 6 percobaan.' : 'Mode latihan: kata dipilih acak.', 'info');
    }

    function updateAttempt() {
        attemptEl.textContent = `${Math.min(row, ROWS)}/${ROWS}`;
    }

    function currentGuess() {
        return grid[row].join('');
    }

    function isValidWord(word) {
        // Terima kata yang ada di daftar; kalau daftar kosong, terima semua 5 huruf.
        if (words.length === 0) return word.length === COLS;
        return words.some(w => normalizeWord(w.kata) === word);
    }

    function evaluate(guess, answer) {
        // Wordle evaluation dengan dukungan huruf ganda.
        const res = Array(COLS).fill('absent');
        const ans = answer.split('');
        const used = Array(COLS).fill(false);

        // pass 1: correct
        for (let i = 0; i < COLS; i++) {
            if (guess[i] === ans[i]) {
                res[i] = 'correct';
                used[i] = true;
            }
        }
        // pass 2: present
        for (let i = 0; i < COLS; i++) {
            if (res[i] === 'correct') continue;
            const idx = ans.findIndex((ch, j) => !used[j] && ch === guess[i]);
            if (idx !== -1) {
                res[i] = 'present';
                used[idx] = true;
            }
        }
        return res;
    }

    function paintRow(rowIndex, result) {
        for (let i = 0; i < COLS; i++) {
            const cell = board.querySelector(`.tebak-cell[data-row="${rowIndex}"][data-col="${i}"]`);
            if (!cell) continue;
            const state = result[i];
            cell.classList.add('is-filled', `is-${state}`);
            cell.setAttribute('data-state', state);
            // marker aksesibel (bukan warna saja)
            const marker = state === 'correct' ? '✓' : (state === 'present' ? '•' : '');
            if (marker) {
                const m = document.createElement('span');
                m.className = 'tebak-marker';
                m.textContent = marker;
                cell.appendChild(m);
            }
        }
    }

    function mergeKeyState(letter, next) {
        const rank = { absent: 1, present: 2, correct: 3 };
        const prev = keyStates[letter];
        if (!prev || rank[next] > rank[prev]) keyStates[letter] = next;
    }

    function updateKeyboardFromGuess(guess, result) {
        for (let i = 0; i < COLS; i++) {
            mergeKeyState(guess[i].toUpperCase(), result[i]);
        }
        renderKeyboard();
    }

    function renderKeyboard() {
        KB_ROWS.forEach((keys, idx) => {
            const rowEl = document.querySelector(`[data-kb-row="${idx}"]`);
            if (!rowEl) return;
            rowEl.innerHTML = '';
            keys.forEach((k) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'tebak-key';
                btn.dataset.key = k;
                btn.textContent = k === '⌫' ? '' : k;
                if (k === '⌫') {
                    btn.innerHTML = '<span class="icon text-[18px]">backspace</span>';
                    btn.classList.add('is-wide');
                    btn.setAttribute('aria-label', 'Hapus');
                } else if (k === 'ENTER') {
                    btn.classList.add('is-wide');
                    btn.style.fontSize = '10px';
                }
                const state = keyStates[k];
                if (state) btn.classList.add(`is-${state}`);
                btn.addEventListener('click', () => handleKey(k));
                rowEl.appendChild(btn);
            });
        });
    }

    function revealCell(r, c, ch) {
        const cell = board.querySelector(`.tebak-cell[data-row="${r}"][data-col="${c}"]`);
        if (!cell) return;
        cell.textContent = ch;
        cell.classList.toggle('is-filled', !!ch);
    }

    function handleKey(key) {
        if (done) return;
        if (key === 'ENTER') return submitGuess();
        if (key === '⌫' || key === 'BACKSPACE') return backspace();
        if (/^[A-Z]$/.test(key)) return typeLetter(key.toLowerCase());
    }

    function typeLetter(ch) {
        if (col >= COLS || row >= ROWS) return;
        grid[row][col] = ch;
        revealCell(row, col, ch.toUpperCase());
        col += 1;
    }

    function backspace() {
        if (col <= 0) return;
        col -= 1;
        grid[row][col] = '';
        revealCell(row, col, '');
    }

    async function submitGuess() {
        if (col < COLS) {
            setMessage('Lengkapi 5 huruf dulu.', 'error');
            shakeRow(row);
            return;
        }
        const guess = currentGuess().toLowerCase();
        if (!isValidWord(guess)) {
            setMessage('Kata tidak ada di daftar game ini.', 'error');
            shakeRow(row);
            return;
        }

        const result = evaluate(guess, target.kata);
        paintRow(row, result);
        updateKeyboardFromGuess(guess, result);

        const win = guess === target.kata;
        row += 1;
        col = 0;
        updateAttempt();

        if (win) {
            done = true;
            const attempts = row;
            const score = (ROWS - attempts + 1) * 20; // 120..20
            setMessage(`Benar! Kamu menebak dalam ${attempts} percobaan.`, 'success');
            showResult(target);
            await finishGame(true, score, attempts);
            return;
        }

        if (row >= ROWS) {
            done = true;
            setMessage(`Kesempatan habis. Jawabannya: ${target.kata.toUpperCase()}.`, 'error');
            showResult(target);
            await finishGame(false, 0, ROWS);
            return;
        }

        setMessage('Coba lagi.', 'info');
    }

    function shakeRow(rowIndex) {
        const rowEl = board.querySelector(`[data-row="${rowIndex}"]`);
        if (!rowEl) return;
        rowEl.classList.remove('shake');
        void rowEl.offsetWidth;
        rowEl.classList.add('shake');
    }

    function showResult(word) {
        resultCard.classList.remove('hidden');
        answerEl.textContent = (word.kata || '').toUpperCase();
        meaningEl.textContent = word.arti || '';
        exampleEl.textContent = word.contoh ? `Contoh: "${word.contoh}"` : '';
    }
    function hideResult() {
        resultCard.classList.add('hidden');
        answerEl.textContent = '';
        meaningEl.textContent = '';
        exampleEl.textContent = '';
    }

    async function finishGame(win, score, attempts) {
        if (!window.GameScore) return;
        const res = await window.GameScore.submit({
            game: 'tebak-kato',
            score,
            meta: { mode, win, attempts, word: target.kata, date: todayKey },
        });
        const best = res.best ?? window.GameScore.best('tebak-kato');
        window.GameScore.showResult({
            title: win ? 'Kato basuo!' : 'Belum basuo',
            subtitle: win
                ? `Kamu menebak "${target.kata.toUpperCase()}" dalam ${attempts} percobaan.`
                : `Jawaban yang benar adalah "${target.kata.toUpperCase()}".`,
            score,
            best,
            icon: win ? 'emoji_events' : 'psychology',
            extraHtml: `
                <div class="mt-3 rounded-[10px] border-2 border-[var(--c-divider)] p-3 text-left" style="background:var(--c-surface-hover)">
                    <p class="text-[10px] font-extrabold uppercase tracking-wide" style="color:var(--c-ink-sub)">Arti</p>
                    <p class="mt-1 text-sm font-bold" style="color:var(--c-ink)">${escapeHtml(target.arti || '')}</p>
                    ${target.contoh ? `<p class="mt-2 text-sm italic" style="color:var(--c-ink-sub)">Contoh: "${escapeHtml(target.contoh)}"</p>` : ''}
                </div>`,
            onReplay: () => { mode === 'daily' ? startRound() : startRound(); },
        });
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function startRound() {
        target = pickTarget();
        if (!target) {
            setMessage('Data kata belum tersedia. Jalankan seeder tebak-kato.', 'error');
            board.style.opacity = '0.5';
            return;
        }
        board.style.opacity = '';
        resetBoard();
        // Show answer panel hidden until finished; but we can show "daily" label.
        if (window.GameScore) {
            window.GameScore.setScore(0);
            window.GameScore.setTimer('--:--');
        }
    }

    // Keyboard physical
    window.addEventListener('keydown', (e) => {
        if (e.ctrlKey || e.metaKey || e.altKey) return;
        const tag = (e.target.tagName || '').toLowerCase();
        if (tag === 'input' || tag === 'textarea' || e.target.isContentEditable) return;
        if (e.key === 'Enter') { e.preventDefault(); handleKey('ENTER'); }
        else if (e.key === 'Backspace') { e.preventDefault(); handleKey('BACKSPACE'); }
        else {
            const k = e.key.toUpperCase();
            if (/^[A-Z]$/.test(k)) handleKey(k);
        }
    });

    dailyBtn.addEventListener('click', () => setMode('daily'));
    practiceBtn.addEventListener('click', () => setMode('practice'));
    nextPracticeBtn.addEventListener('click', () => setMode('practice'));

    // Styles
    const style = document.createElement('style');
    style.textContent = `
        .tebak-cell {
            aspect-ratio: 1/1; display:flex; align-items:center; justify-content:center;
            border: 2px solid var(--c-border); border-radius: 10px;
            background: var(--c-surface); color: var(--c-ink);
            font-weight: 900; font-size: 1.35rem; text-transform: uppercase;
            box-shadow: 0 2px 0 0 var(--c-shadow); position: relative;
            transition: transform 120ms ease, background-color 120ms ease;
        }
        .tebak-cell.is-filled { border-color: color-mix(in srgb, var(--game-accent) 65%, #555473); }
        .tebak-cell.is-correct { background:#3f8f5a; border-color:#2f7a4b; color:#fff; }
        .tebak-cell.is-present { background:#D8A86B; border-color:#b8894f; color:#2a2418; }
        .tebak-cell.is-absent { background:#7b7a93; border-color:#5f5e78; color:#fff; }
        .tebak-marker {
            position:absolute; bottom:2px; right:4px; font-size:10px; line-height:1; font-weight:900; opacity:.95;
        }
        .tebak-key {
            min-width: 34px; height: 44px; padding: 0 8px;
            border: 2px solid #555473; border-radius: 10px;
            background: var(--c-surface); color: var(--c-ink);
            font-size: 12px; font-weight: 800; box-shadow: 0 2px 0 0 var(--c-shadow);
            display:inline-flex; align-items:center; justify-content:center;
            transition: transform 100ms ease, box-shadow 100ms ease, background-color 120ms ease;
            user-select: none;
        }
        .tebak-key:hover { background: var(--c-surface-hover); }
        .tebak-key:active { transform: translateY(2px); box-shadow: 0 0 0 0 var(--c-shadow); }
        .tebak-key.is-wide { min-width: 56px; padding: 0 10px; }
        .tebak-key.is-correct { background:#3f8f5a; border-color:#2f7a4b; color:#fff; }
        .tebak-key.is-present { background:#D8A86B; border-color:#b8894f; color:#2a2418; }
        .tebak-key.is-absent { background:#7b7a93; border-color:#5f5e78; color:#fff; }
        @keyframes tebak-shake { 0%,100%{transform:translateX(0)} 20%{transform:translateX(-5px)} 40%{transform:translateX(5px)} 60%{transform:translateX(-4px)} 80%{transform:translateX(4px)} }
        .shake { animation: tebak-shake .28s ease; }
        @media (max-width: 420px) {
            .tebak-key { min-width: 28px; height: 42px; padding: 0 5px; font-size: 11px; }
            .tebak-key.is-wide { min-width: 44px; font-size: 9px; }
        }
    `;
    document.head.appendChild(style);

    if (words.length === 0 && !daily) {
        setMessage('Data kata belum tersedia. Jalankan seeder tebak-kato.', 'error');
        return;
    }

    // init
    renderKeyboard();
    setMode('daily');
});