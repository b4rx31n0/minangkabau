// Game: Lengkapi Pepatah (Fase 2)
// Mekanik: pilih kata yang hilang dari pepatah Minang, dapat skor + streak.

document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('pepatah-app');
    if (!root) return;

    const data = Array.isArray(window.GAME_LENGKAPI_PEPATAH) ? window.GAME_LENGKAPI_PEPATAH : [];
    const sentenceEl = document.getElementById('pepatah-sentence');
    const optionsEl = document.getElementById('pepatah-options');
    const feedbackEl = document.getElementById('pepatah-feedback');
    const feedbackIcon = document.getElementById('pepatah-feedback-icon');
    const feedbackTitle = document.getElementById('pepatah-feedback-title');
    const feedbackMeaning = document.getElementById('pepatah-feedback-meaning');
    const feedbackAnswer = document.getElementById('pepatah-feedback-answer');
    const nextBtn = document.getElementById('pepatah-next');
    const progressEl = document.getElementById('pepatah-progress');
    const progressBar = document.getElementById('pepatah-progress-bar');
    const streakEl = document.getElementById('pepatah-streak');
    const categoryEl = document.getElementById('pepatah-category');

    const total = data.length;
    let index = 0;
    let score = 0;
    let streak = 0;
    let bestStreak = 0;
    let answered = false;
    let correctCount = 0;
    let startedAt = Date.now();
    let timerId = null;

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function formatTime(ms) {
        const s = Math.max(0, Math.floor(ms / 1000));
        const m = Math.floor(s / 60);
        const r = s % 60;
        return String(m).padStart(2, '0') + ':' + String(r).padStart(2, '0');
    }

    function startTimer() {
        startedAt = Date.now();
        if (timerId) clearInterval(timerId);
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

    function renderSentence(kalimat, filledWord = null, state = null) {
        // state: 'correct' | 'wrong' | null
        const safe = escapeHtml(kalimat);
        let replacement;
        if (filledWord) {
            const color = state === 'correct' ? '#2e8b57' : (state === 'wrong' ? '#b84a63' : 'var(--c-accent-b)');
            const bg = state === 'correct' ? 'rgba(126,233,168,0.20)' : (state === 'wrong' ? 'rgba(255,117,172,0.14)' : 'color-mix(in srgb, var(--game-accent) 18%, transparent)');
            replacement = `<span style="display:inline-block;min-width:90px;padding:2px 12px;border-radius:10px;border:2px solid ${color};background:${bg};color:${color};font-weight:900;">${escapeHtml(filledWord)}</span>`;
        } else {
            replacement = `<span id="pepatah-blank" style="display:inline-block;min-width:110px;padding:2px 14px;border-radius:10px;border:2px dashed color-mix(in srgb, var(--game-accent) 70%, #555473);background:color-mix(in srgb, var(--game-accent) 10%, transparent);color:var(--c-ink-sub);font-weight:800;">......</span>`;
        }
        sentenceEl.innerHTML = safe.replace('____', replacement);
    }

    function renderQuestion() {
        answered = false;
        feedbackEl.classList.add('hidden');
        feedbackEl.style.borderColor = '';
        feedbackEl.style.background = '';
        nextBtn.querySelector('span').textContent = index === total - 1 ? 'Lihat Hasil' : 'Lanjut';

        const q = data[index];
        if (!q) return;

        progressEl.textContent = `${index + 1}/${total}`;
        const pct = ((index) / total) * 100;
        progressBar.style.width = `${Math.max(8, pct + (100 / total))}%`;
        categoryEl.textContent = q.kategori ? `Pepatah Minang · ${q.kategori}` : 'Pepatah Minang';
        streakEl.textContent = String(streak);

        renderSentence(q.kalimat, null, null);
        renderOptions(q.pilihan);
    }

    function renderOptions(pilihan) {
        optionsEl.innerHTML = '';
        pilihan.forEach((opt) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'pepatah-option keycap-btn px-4 py-3 text-left text-sm font-bold md:text-base';
            btn.dataset.value = opt;
            btn.style.minHeight = '52px';
            btn.textContent = opt;
            btn.addEventListener('click', () => onAnswer(opt));
            optionsEl.appendChild(btn);
        });
    }

    function onAnswer(choice) {
        if (answered) return;
        answered = true;

        const q = data[index];
        const isCorrect = choice === q.kata_hilang;

        if (isCorrect) {
            streak += 1;
            bestStreak = Math.max(bestStreak, streak);
            const gain = 10 + Math.min(streak, 5); // 10 dasar + bonus streak (maks +5)
            score += gain;
            correctCount += 1;
        } else {
            streak = 0;
        }

        streakEl.textContent = String(streak);
        if (window.GameScore) window.GameScore.setScore(score);

        renderSentence(q.kalimat, q.kata_hilang, isCorrect ? 'correct' : 'wrong');

        // Tandai opsi
        optionsEl.querySelectorAll('.pepatah-option').forEach((btn) => {
            const val = btn.dataset.value;
            btn.disabled = true;
            btn.classList.add('cursor-default');
            if (val === q.kata_hilang) {
                btn.style.background = '#d9f7e7';
                btn.style.borderColor = '#3f8f5a';
                btn.style.color = '#1f6a43';
            } else if (val === choice && !isCorrect) {
                btn.style.background = '#ffe3ea';
                btn.style.borderColor = '#d96b8a';
                btn.style.color = '#8a3450';
            } else {
                btn.style.opacity = '0.6';
            }
        });

        // Feedback
        feedbackEl.classList.remove('hidden');
        if (isCorrect) {
            feedbackEl.style.borderColor = '#7acb9a';
            feedbackEl.style.background = '#ecfbf2';
            feedbackIcon.textContent = 'check_circle';
            feedbackIcon.style.color = '#2e8b57';
            feedbackTitle.textContent = streak > 1 ? `Benar! Streak ${streak} 🔥` : 'Benar!';
            feedbackTitle.style.color = '#2e6b4a';
        } else {
            feedbackEl.style.borderColor = '#f0a3b8';
            feedbackEl.style.background = '#fff1f4';
            feedbackIcon.textContent = 'cancel';
            feedbackIcon.style.color = '#d96b8a';
            feedbackTitle.textContent = 'Belum tepat';
            feedbackTitle.style.color = '#8a3450';
        }
        feedbackMeaning.textContent = q.arti || '';
        feedbackMeaning.style.color = 'var(--c-ink)';
        feedbackAnswer.textContent = isCorrect ? '' : `Jawaban yang benar: ${q.kata_hilang}`;
        feedbackAnswer.style.color = '#8a3450';

        // animasi kecil
        const card = document.getElementById('pepatah-card');
        card.classList.remove('pepatah-pop');
        // force reflow
        void card.offsetWidth;
        card.classList.add('pepatah-pop');
    }

    async function finish() {
        stopTimer();
        const elapsed = Date.now() - startedAt;
        const maxScore = total * 15; // 10 + bonus 5 max per soal (kasar)
        const percent = total > 0 ? Math.round((correctCount / total) * 100) : 0;

        let best = 0;
        if (window.GameScore) {
            const res = await window.GameScore.submit({
                game: 'lengkapi-pepatah',
                score,
                meta: {
                    correct: correctCount,
                    total,
                    best_streak: bestStreak,
                    elapsed_ms: elapsed,
                },
            });
            best = res.best ?? window.GameScore.best('lengkapi-pepatah');
        }

        const title = percent >= 80 ? 'Luar biasa!' : (percent >= 60 ? 'Bagus sekali!' : 'Ayo coba lagi!');
        const subtitle = `Kamu benar ${correctCount} dari ${total} pepatah dalam ${formatTime(elapsed)}.`;

        if (window.GameScore) {
            window.GameScore.showResult({
                title,
                subtitle,
                score,
                best,
                icon: percent >= 80 ? 'emoji_events' : (percent >= 60 ? 'thumb_up' : 'menu_book'),
                extraHtml: `
                    <div class="mt-3 grid grid-cols-3 gap-2 text-center">
                        <div class="rounded-[10px] border-2 border-[var(--c-divider)] p-2" style="background:var(--c-surface-hover)">
                            <p class="text-[10px] font-extrabold uppercase tracking-wide" style="color:var(--c-ink-sub)">Benar</p>
                            <p class="text-base font-black" style="color:var(--c-ink)">${correctCount}/${total}</p>
                        </div>
                        <div class="rounded-[10px] border-2 border-[var(--c-divider)] p-2" style="background:var(--c-surface-hover)">
                            <p class="text-[10px] font-extrabold uppercase tracking-wide" style="color:var(--c-ink-sub)">Streak Max</p>
                            <p class="text-base font-black" style="color:var(--c-ink)">${bestStreak}</p>
                        </div>
                        <div class="rounded-[10px] border-2 border-[var(--c-divider)] p-2" style="background:var(--c-surface-hover)">
                            <p class="text-[10px] font-extrabold uppercase tracking-wide" style="color:var(--c-ink-sub)">Akurasi</p>
                            <p class="text-base font-black" style="color:var(--c-ink)">${percent}%</p>
                        </div>
                    </div>`,
                onReplay: () => window.location.reload(),
            });
        }
    }

    nextBtn.addEventListener('click', () => {
        if (!answered) return;
        if (index < total - 1) {
            index += 1;
            renderQuestion();
        } else {
            finish();
        }
    });

    // Init
    if (total === 0) {
        sentenceEl.textContent = 'Data pepatah belum tersedia. Jalankan seeder terlebih dahulu.';
        optionsEl.innerHTML = '';
        return;
    }

    // Inject small animation style
    const style = document.createElement('style');
    style.textContent = `
        @keyframes pepatah-pop { 0%{transform:scale(0.985);opacity:0.7} 60%{transform:scale(1.01)} 100%{transform:scale(1);opacity:1} }
        .pepatah-pop { animation: pepatah-pop .22s ease; }
        .pepatah-option { transition: transform 120ms ease, box-shadow 120ms ease, background-color 120ms ease, opacity 120ms ease; }
        .pepatah-option:active:not(:disabled) { transform: translateY(2px); }
    `;
    document.head.appendChild(style);

    if (window.GameScore) {
        window.GameScore.setScore(0);
        window.GameScore.setTimer('00:00');
    }
    startTimer();
    renderQuestion();
});