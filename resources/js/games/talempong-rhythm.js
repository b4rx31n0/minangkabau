// Game: Talempong Rhythm (Fase 7)
// Not jatuh ke 4 jalur, pukul dengan A/S/D/F atau tap. Timing pakai AudioContext + rAF.

document.addEventListener('DOMContentLoaded', () => {
  const root = document.getElementById('rhythm-app');
  if (!root) return;

  const levels = Array.isArray(window.GAME_TALEMPONG_LEVELS) ? window.GAME_TALEMPONG_LEVELS : [];
  const stage = document.getElementById('rhythm-stage');
  const notesLayer = document.getElementById('rhythm-notes');
  const levelSelect = document.getElementById('rhythm-level');
  const bpmEl = document.getElementById('rhythm-bpm');
  const comboEl = document.getElementById('rhythm-combo');
  const statusEl = document.getElementById('rhythm-status');
  const judgeEl = document.getElementById('rhythm-judge');
  const perfectEl = document.getElementById('rhythm-perfect');
  const goodEl = document.getElementById('rhythm-good');
  const missEl = document.getElementById('rhythm-miss');
  const startBtn = document.getElementById('rhythm-start');
  const stopBtn = document.getElementById('rhythm-stop');
  const muteBtn = document.getElementById('rhythm-mute');
  const muteIcon = document.getElementById('rhythm-mute-icon');
  const muteLabel = document.getElementById('rhythm-mute-label');
  const volumeEl = document.getElementById('rhythm-volume');
  const laneButtons = Array.from(document.querySelectorAll('.rhythm-lane-btn'));

  const LANE_KEYS = ['a', 's', 'd', 'f'];
  const HIT_LINE_OFFSET = 92; // px from bottom
  const TRAVEL_TIME = 2.0; // seconds from top to hit line
  const PERFECT_WINDOW = 0.08;
  const GOOD_WINDOW = 0.16;

  let audioCtx = null;
  let masterGain = null;
  let muted = false;
  let volume = 0.7;

  let currentLevel = null;
  let notes = []; // {time,lane,hit,missed,el}
  let running = false;
  let rafId = null;
  let startAt = 0; // AudioContext time when song starts
  let score = 0;
  let combo = 0;
  let maxCombo = 0;
  let counts = { perfect: 0, good: 0, miss: 0 };
  let finished = false;

  function ensureAudio() {
    if (audioCtx) return audioCtx;
    try {
      const Ctx = window.AudioContext || window.webkitAudioContext;
      if (!Ctx) return null;
      audioCtx = new Ctx();
      masterGain = audioCtx.createGain();
      masterGain.gain.value = muted ? 0 : volume;
      masterGain.connect(audioCtx.destination);
      return audioCtx;
    } catch (e) {
      return null;
    }
  }

  async function resumeAudio() {
    const ctx = ensureAudio();
    if (!ctx) return null;
    try {
      if (ctx.state === 'suspended') await ctx.resume();
    } catch (e) { /* ignore */ }
    return ctx;
  }

  function setVolume(v) {
    volume = Math.max(0, Math.min(1, v));
    if (masterGain) masterGain.gain.value = muted ? 0 : volume;
  }

  function toggleMute() {
    muted = !muted;
    if (masterGain) masterGain.gain.value = muted ? 0 : volume;
    muteBtn.setAttribute('aria-pressed', String(muted));
    muteIcon.textContent = muted ? 'volume_off' : 'volume_up';
    muteLabel.textContent = muted ? 'Mute' : 'Suara';
  }

  function laneFreq(lane) {
    // Nada pentatonik-ish sederhana (nuansa talempong/gamelan-like)
    return [392.00, 440.00, 523.25, 587.33][lane] || 440;
  }

  function playTone(lane, when = null, strength = 1) {
    const ctx = ensureAudio();
    if (!ctx || !masterGain) return;
    try {
      const t = when ?? ctx.currentTime;
      const osc1 = ctx.createOscillator();
      const osc2 = ctx.createOscillator();
      const gain = ctx.createGain();

      osc1.type = 'sine';
      osc2.type = 'triangle';
      osc1.frequency.setValueAtTime(laneFreq(lane), t);
      osc2.frequency.setValueAtTime(laneFreq(lane) * 2.01, t);

      const peak = 0.18 * strength * (muted ? 0 : 1);
      gain.gain.setValueAtTime(0.0001, t);
      gain.gain.exponentialRampToValueAtTime(Math.max(0.0002, peak), t + 0.01);
      gain.gain.exponentialRampToValueAtTime(0.0001, t + 0.45);

      osc1.connect(gain);
      osc2.connect(gain);
      gain.connect(masterGain);

      osc1.start(t);
      osc2.start(t);
      osc1.stop(t + 0.5);
      osc2.stop(t + 0.5);
    } catch (e) {
      // Audio gagal: game tetap jalan.
    }
  }

  function setStatus(text, tone) {
    statusEl.textContent = text;
    if (tone === 'ok') statusEl.style.color = '#2e8b57';
    else if (tone === 'bad') statusEl.style.color = '#b84a63';
    else statusEl.style.color = 'var(--c-ink-sub)';
  }

  function showJudge(text, color) {
    judgeEl.textContent = text;
    judgeEl.style.color = color;
    judgeEl.style.opacity = '1';
    judgeEl.style.transform = 'translateX(-50%) scale(1.05)';
    clearTimeout(showJudge._t);
    showJudge._t = setTimeout(() => {
      judgeEl.style.opacity = '0';
      judgeEl.style.transform = 'translateX(-50%) scale(1)';
    }, 260);
  }

  function updateHUD() {
    comboEl.textContent = String(combo);
    perfectEl.textContent = String(counts.perfect);
    goodEl.textContent = String(counts.good);
    missEl.textContent = String(counts.miss);
    window.GameScore?.setScore(score);
  }

  function clearNotes() {
    notesLayer.innerHTML = '';
    notes = [];
  }

  function buildNotes(level) {
    clearNotes();
    const pattern = Array.isArray(level.pola) ? level.pola : [];
    notes = pattern.map((n, idx) => {
      const lane = Math.max(0, Math.min(3, parseInt(n.lane, 10) || 0));
      const time = Math.max(0, Number(n.time) || 0);
      const el = document.createElement('div');
      el.className = 'rhythm-note';
      el.style.left = `calc(${lane * 25}% + 8px)`;
      el.style.width = 'calc(25% - 16px)';
      el.dataset.index = String(idx);
      el.innerHTML = '<span></span>';
      notesLayer.appendChild(el);
      return { time, lane, hit: false, missed: false, el };
    });
  }

  function resetRound() {
    stopRound(false);
    score = 0; combo = 0; maxCombo = 0;
    counts = { perfect: 0, good: 0, miss: 0 };
    finished = false;
    updateHUD();
    buildNotes(currentLevel);
    setStatus('Siap. Tekan Mulai untuk main.', 'info');
    window.GameScore?.setTimer('--:--');
  }

  function stopRound(showMsg = true) {
    running = false;
    if (rafId) cancelAnimationFrame(rafId);
    rafId = null;
    if (showMsg) setStatus('Dihentikan.', 'info');
  }

  async function startRound() {
    if (!currentLevel) return;
    resetRoundStateOnly();
    const ctx = await resumeAudio();
    // Jika audio gagal, tetap lanjut tanpa suara.
    if (!ctx) setStatus('Audio tidak tersedia, tapi game tetap bisa dimainkan.', 'info');

    const now = ctx ? ctx.currentTime : performance.now() / 1000;
    startAt = now + 0.25;
    running = true;
    finished = false;
    setStatus('Main! Tangkap irama talempong.', 'ok');
    rafId = requestAnimationFrame(tick);
  }

  function resetRoundStateOnly() {
    stopRound(false);
    score = 0; combo = 0; maxCombo = 0;
    counts = { perfect: 0, good: 0, miss: 0 };
    finished = false;
    buildNotes(currentLevel);
    updateHUD();
  }

  function getNow() {
    if (audioCtx) return audioCtx.currentTime;
    return performance.now() / 1000;
  }

  function tick() {
    if (!running) return;
    const now = getNow();
    const stageH = stage.clientHeight;
    const hitY = stageH - HIT_LINE_OFFSET;

    let allDone = true;

    for (let i = 0; i < notes.length; i++) {
      const n = notes[i];
      if (n.hit || n.missed) continue;
      allDone = false;
      const dt = (startAt + n.time) - now; // time until hit
      const y = hitY - (dt * (hitY / TRAVEL_TIME));

      if (y < -60) {
        n.el.style.display = 'none';
        continue;
      }
      if (y > stageH + 40) {
        // already passed far below (should be missed earlier)
        n.missed = true;
        n.el.classList.add('is-miss');
        registerMiss();
        continue;
      }

      n.el.style.display = '';
      n.el.style.transform = `translateY(${y}px)`;

      // auto miss if passed window
      if (dt < -GOOD_WINDOW) {
        n.missed = true;
        n.el.classList.add('is-miss');
        registerMiss();
      }
    }

    // check end
    if (notes.length > 0 && notes.every(n => n.hit || n.missed)) {
      finishRound();
      return;
    }

    rafId = requestAnimationFrame(tick);
  }

  function registerMiss() {
    combo = 0;
    counts.miss += 1;
    updateHUD();
    showJudge('MISS', '#ff9aa8');
  }

  function judgeHit(lane) {
    if (!running || finished) return;
    const now = getNow();
    // find closest unhit note in lane
    let bestIdx = -1;
    let bestDelta = Infinity;
    for (let i = 0; i < notes.length; i++) {
      const n = notes[i];
      if (n.lane !== lane || n.hit || n.missed) continue;
      const delta = Math.abs((startAt + n.time) - now);
      if (delta < bestDelta) {
        bestDelta = delta;
        bestIdx = i;
      }
    }

    flashLane(lane);

    if (bestIdx === -1 || bestDelta > GOOD_WINDOW) {
      // no nearby note: small penalty feel
      combo = 0;
      updateHUD();
      showJudge('MISS', '#ff9aa8');
      playTone(lane, null, 0.25);
      return;
    }

    const note = notes[bestIdx];
    note.hit = true;
    note.el.classList.add('is-hit');

    if (bestDelta <= PERFECT_WINDOW) {
      counts.perfect += 1;
      combo += 1;
      maxCombo = Math.max(maxCombo, combo);
      score += 100 + Math.min(combo, 20) * 2;
      showJudge('PERFECT', '#7FE9A8');
      playTone(lane, null, 1);
    } else {
      counts.good += 1;
      combo += 1;
      maxCombo = Math.max(maxCombo, combo);
      score += 60 + Math.min(combo, 20);
      showJudge('GOOD', '#FFD36E');
      playTone(lane, null, 0.7);
    }
    updateHUD();
  }

  function flashLane(lane) {
    const btn = laneButtons.find(b => Number(b.dataset.lane) === lane);
    if (!btn) return;
    btn.classList.add('is-hit');
    setTimeout(() => btn.classList.remove('is-hit'), 120);
  }

  async function finishRound() {
    running = false;
    finished = true;
    if (rafId) cancelAnimationFrame(rafId);
    rafId = null;
    setStatus('Selesai! Lihat hasilnya.', 'ok');

    const total = notes.length || 1;
    const acc = Math.round(((counts.perfect + counts.good * 0.6) / total) * 100);
    let best = 0;
    if (window.GameScore) {
      const res = await window.GameScore.submit({
        game: 'talempong-rhythm',
        score,
        meta: {
          level: currentLevel?.kunci,
          bpm: currentLevel?.bpm,
          perfect: counts.perfect,
          good: counts.good,
          miss: counts.miss,
          maxCombo,
          accuracy: acc,
        },
      });
      best = res.best ?? window.GameScore.best('talempong-rhythm');
    }

    window.GameScore?.showResult({
      title: acc >= 80 ? 'Irama Mantap!' : (acc >= 55 ? 'Bagus!' : 'Coba lagi!'),
      subtitle: `Level ${currentLevel?.judul || ''} selesai. Akurasi ${acc}%.`,
      score,
      best,
      icon: acc >= 80 ? 'emoji_events' : 'music_note',
      extraHtml: `
        <div class="mt-3 grid grid-cols-4 gap-2 text-center">
          <div class="rounded-[10px] border-2 border-[var(--c-divider)] p-2" style="background:var(--c-surface-hover)"><p class="text-[10px] font-extrabold" style="color:#2e8b57">Perfect</p><p class="text-base font-black" style="color:var(--c-ink)">${counts.perfect}</p></div>
          <div class="rounded-[10px] border-2 border-[var(--c-divider)] p-2" style="background:var(--c-surface-hover)"><p class="text-[10px] font-extrabold" style="color:#b8894f">Good</p><p class="text-base font-black" style="color:var(--c-ink)">${counts.good}</p></div>
          <div class="rounded-[10px] border-2 border-[var(--c-divider)] p-2" style="background:var(--c-surface-hover)"><p class="text-[10px] font-extrabold" style="color:#b84a63">Miss</p><p class="text-base font-black" style="color:var(--c-ink)">${counts.miss}</p></div>
          <div class="rounded-[10px] border-2 border-[var(--c-divider)] p-2" style="background:var(--c-surface-hover)"><p class="text-[10px] font-extrabold" style="color:var(--c-ink-sub)">Combo</p><p class="text-base font-black" style="color:var(--c-ink)">${maxCombo}</p></div>
        </div>`,
      onReplay: () => startRound(),
    });
  }

  function bindInputs() {
    window.addEventListener('keydown', (e) => {
      if (e.ctrlKey || e.metaKey || e.altKey) return;
      const tag = (e.target.tagName || '').toLowerCase();
      if (tag === 'input' || tag === 'textarea' || e.target.isContentEditable) return;
      const k = e.key.toLowerCase();
      const lane = LANE_KEYS.indexOf(k);
      if (lane === -1) return;
      e.preventDefault();
      judgeHit(lane);
    });

    laneButtons.forEach((btn) => {
      const lane = Number(btn.dataset.lane);
      const hit = (e) => { e.preventDefault(); judgeHit(lane); };
      btn.addEventListener('pointerdown', hit);
      btn.addEventListener('click', (e) => e.preventDefault());
    });
  }

  function renderLevelOptions() {
    levelSelect.innerHTML = '';
    levels.forEach((lvl, idx) => {
      const opt = document.createElement('option');
      opt.value = String(idx);
      opt.textContent = `${lvl.tingkat} — ${lvl.judul} (${lvl.bpm} BPM)`;
      levelSelect.appendChild(opt);
    });
  }

  function setLevel(index) {
    currentLevel = levels[index] || levels[0] || null;
    if (!currentLevel) return;
    levelSelect.value = String(index);
    bpmEl.textContent = `BPM ${currentLevel.bpm}`;
    resetRound();
  }

  // Styles
  const style = document.createElement('style');
  style.textContent = `
    .rhythm-note {
      position: absolute; top: 0; height: 22px; transform: translateY(-100px);
      will-change: transform; display: none;
    }
    .rhythm-note span {
      display:block; width:100%; height:100%; border-radius: 10px;
      border: 2px solid #555473;
      background: linear-gradient(135deg, #D8A86B, #FFCB8A);
      box-shadow: 0 3px 0 0 #3a2d22, 0 0 10px rgba(216,168,107,.35);
    }
    .rhythm-note.is-hit span { background: linear-gradient(135deg, #7FE9A8, #aef2c8); }
    .rhythm-note.is-miss span { background: linear-gradient(135deg, #d96b8a, #f0a3b8); opacity:.55; }
    .rhythm-lane-btn {
      border: 2px solid #555473; border-radius: 12px;
      background: linear-gradient(180deg, #f8f3ea, #e7dcc8);
      box-shadow: 0 4px 0 0 #555473;
      color: #232235; font-weight: 900; display:flex; flex-direction:column; align-items:center; justify-content:center;
      gap:2px; user-select:none; touch-action: manipulation;
      transition: transform 80ms ease, box-shadow 80ms ease, filter 80ms ease;
    }
    .rhythm-lane-btn span { font-size: 16px; line-height: 1; }
    .rhythm-lane-btn small { font-size: 9px; opacity: .7; font-weight: 800; }
    .rhythm-lane-btn:active, .rhythm-lane-btn.is-hit {
      transform: translateY(3px); box-shadow: 0 1px 0 0 #555473;
      filter: brightness(1.02); background: linear-gradient(180deg, #ffe2a8, #efc87a);
    }
    #rhythm-judge { transition: opacity 120ms ease, transform 120ms ease; }
  `;
  document.head.appendChild(style);

  if (levels.length === 0) {
    setStatus('Data level talempong belum tersedia. Jalankan seeder.', 'bad');
    return;
  }

  renderLevelOptions();
  bindInputs();
  muteBtn.addEventListener('click', toggleMute);
  volumeEl.addEventListener('input', (e) => setVolume(Number(e.target.value) / 100));
  startBtn.addEventListener('click', startRound);
  stopBtn.addEventListener('click', () => stopRound(true));
  levelSelect.addEventListener('change', () => setLevel(parseInt(levelSelect.value, 10) || 0));

  setVolume(0.7);
  setLevel(0);
});