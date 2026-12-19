// Game: Cerita Interaktif (Fase 8)
// Kaba interaktif: pilihan jalan cerita, beberapa akhir, nilai budaya, progres sesi.

document.addEventListener('DOMContentLoaded', () => {
  const root = document.getElementById('cerita-app');
  if (!root) return;

  const payload = window.GAME_CERITA || {};
  const stories = Array.isArray(payload.stories) ? payload.stories : [];
  let progress = payload.progress && typeof payload.progress === 'object' ? payload.progress : {};
  const routes = payload.routes || {};

  const listEl = document.getElementById('cerita-list');
  const endingsEl = document.getElementById('cerita-endings');
  const titleEl = document.getElementById('cerita-title');
  const summaryEl = document.getElementById('cerita-summary');
  const nodeLabelEl = document.getElementById('cerita-node-label');
  const textEl = document.getElementById('cerita-text');
  const choicesEl = document.getElementById('cerita-choices');
  const endingPanel = document.getElementById('cerita-ending-panel');
  const nilaiEl = document.getElementById('cerita-nilai');
  const restartBtn = document.getElementById('cerita-restart');

  let currentStory = null;
  let currentNode = null;

  function escapeHtml(str) {
    return String(str ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function csrf() {
    return document.querySelector('meta[name="csrf-token"]')?.content || '';
  }

  function getStoryProgress(kunci) {
    const p = progress[kunci];
    if (!p || typeof p !== 'object') return { node: 'start', endings: [] };
    return {
      node: p.node || 'start',
      endings: Array.isArray(p.endings) ? p.endings : [],
    };
  }

  function setStoryProgress(kunci, value) {
    progress[kunci] = value;
  }

  function findNode(story, kode) {
    return (story.nodes || []).find(n => n.kode === kode) || (story.nodes || []).find(n => n.kode === 'start') || null;
  }

  function endingCount(story) {
    return (story.nodes || []).filter(n => n.is_ending).length;
  }

  function discoveredCount(story) {
    return getStoryProgress(story.kunci).endings.length;
  }

  async function postJson(url, body) {
    try {
      const res = await fetch(url, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrf(),
        },
        body: JSON.stringify(body),
      });
      return await res.json().catch(() => ({}));
    } catch (e) {
      return { ok: false };
    }
  }

  async function saveProgress(nodeKode, endingKode = null) {
    if (!currentStory) return;
    const p = getStoryProgress(currentStory.kunci);
    p.node = nodeKode;
    if (endingKode && !p.endings.includes(endingKode)) p.endings.push(endingKode);
    setStoryProgress(currentStory.kunci, p);
    renderStoryList();
    renderEndingsPanel();

    await postJson(routes.progress, {
      cerita: currentStory.kunci,
      node: nodeKode,
      ending: endingKode,
    });
  }

  async function resetStory() {
    if (!currentStory) return;
    setStoryProgress(currentStory.kunci, { node: 'start', endings: [] });
    renderStoryList();
    renderEndingsPanel();
    await postJson(routes.reset, { cerita: currentStory.kunci });
    openNode('start');
  }

  function renderStoryList() {
    listEl.innerHTML = '';
    stories.forEach((story) => {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'keycap-btn w-full p-3 text-left !rounded-[12px]';
      const active = currentStory && currentStory.kunci === story.kunci;
      btn.style.background = active ? 'linear-gradient(135deg, color-mix(in srgb, var(--game-accent) 22%, var(--c-surface)), var(--c-surface))' : '';
      const found = discoveredCount(story);
      const total = endingCount(story);
      btn.innerHTML = `
        <div class="flex items-start justify-between gap-2">
          <div class="min-w-0">
            <p class="text-sm font-extrabold" style="color:var(--c-ink)">${escapeHtml(story.judul)}</p>
            <p class="mt-1 text-[11px] font-semibold leading-relaxed" style="color:var(--c-ink-sub)">${escapeHtml(story.ringkasan || '')}</p>
          </div>
          <span class="chip shrink-0 px-2 py-0.5 text-[10px] font-bold">${found}/${total}</span>
        </div>
      `;
      btn.addEventListener('click', () => selectStory(story.kunci));
      listEl.appendChild(btn);
    });
  }

  function renderEndingsPanel() {
    endingsEl.innerHTML = '';
    if (!currentStory) return;
    const p = getStoryProgress(currentStory.kunci);
    const endings = (currentStory.nodes || []).filter(n => n.is_ending);
    endings.forEach((end) => {
      const found = p.endings.includes(end.kode);
      const row = document.createElement('div');
      row.className = 'rounded-[10px] border-2 px-3 py-2 text-[11px] font-bold';
      row.style.borderColor = found ? '#7acb9a' : 'var(--c-divider)';
      row.style.background = found ? '#ecfbf2' : 'var(--c-surface)';
      row.style.color = found ? '#2e6b4a' : 'var(--c-ink-sub)';
      row.innerHTML = `<span class="icon text-[14px] align-[-2px]">${found ? 'check_circle' : 'lock'}</span> ${found ? escapeHtml(endingLabel(end.kode)) : 'Akhir terkunci'}`;
      endingsEl.appendChild(row);
    });
  }

  function endingLabel(kode) {
    const map = {
      ending_hormat: 'Akhir: Hormat pada Ibu',
      ending_durhaka: 'Akhir: Durhaka',
      ending_bijak: 'Akhir: Bijak & Musyawarah',
      ending_berani: 'Akhir: Berani & Setia',
      ending_cerdik: 'Akhir: Cerdik & Adil',
      ending_nekat: 'Akhir: Nekat',
    };
    return map[kode] || kode.replace(/^ending_/, 'Akhir: ').replace(/[-_]/g, ' ');
  }

  function selectStory(kunci) {
    currentStory = stories.find(s => s.kunci === kunci) || stories[0] || null;
    if (!currentStory) return;
    renderStoryList();
    renderEndingsPanel();
    const p = getStoryProgress(currentStory.kunci);
    openNode(p.node || 'start', false);
  }

  function openNode(kode, persist = true) {
    if (!currentStory) return;
    currentNode = findNode(currentStory, kode);
    if (!currentNode) return;

    titleEl.textContent = currentStory.judul;
    summaryEl.textContent = currentStory.ringkasan || '';
    nodeLabelEl.textContent = currentNode.is_ending ? 'Akhir cerita' : 'Perjalanan cerita';
    textEl.textContent = currentNode.teks || '';
    choicesEl.innerHTML = '';

    if (currentNode.is_ending) {
      endingPanel.classList.remove('hidden');
      nilaiEl.textContent = currentNode.nilai_budaya || 'Nilai budaya: ambil hikmah dari cerita ini.';
      addChoiceButton('Main cerita ini lagi', () => resetStory(), 'replay');
      addChoiceButton('Pilih cerita lain', () => {
        // scroll to list on mobile
        listEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }, 'list');
      if (persist) saveProgress(currentNode.kode, currentNode.kode);
      awardScore();
    } else {
      endingPanel.classList.add('hidden');
      (currentNode.pilihan || []).forEach((p, idx) => {
        addChoiceButton(p.teks, async () => {
          await saveProgress(p.tujuan, null);
          openNode(p.tujuan, false);
        }, idx === 0 ? 'arrow_forward' : 'chat_bubble');
      });
      if (persist) saveProgress(currentNode.kode, null);
    }
  }

  function addChoiceButton(label, onClick, icon) {
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'keycap-btn flex w-full items-center gap-3 px-4 py-3 text-left !rounded-[12px]';
    btn.innerHTML = `
      <span class="grid h-8 w-8 shrink-0 place-items-center rounded-[8px] border-2 border-[#555473] shadow-[0_2px_0_0_#555473]" style="background:var(--c-surface-hover)">
        <span class="icon text-[16px]" style="color:var(--c-ink)">${escapeHtml(icon || 'arrow_forward')}</span>
      </span>
      <span class="text-sm font-bold" style="color:var(--c-ink)">${escapeHtml(label)}</span>
    `;
    btn.addEventListener('click', onClick);
    choicesEl.appendChild(btn);
  }

  async function awardScore() {
    if (!currentStory || !window.GameScore) return;
    // Skor sederhana: 50 per ending yang ditemukan (per cerita) + bonus 20 saat tamat.
    const p = getStoryProgress(currentStory.kunci);
    const score = (p.endings.length * 50) + 20;
    const res = await window.GameScore.submit({
      game: 'cerita-interaktif',
      score,
      meta: { cerita: currentStory.kunci, endings_found: p.endings.length },
    });
    window.GameScore.setScore(score);
    window.GameScore.setTimer('--:--');
  }

  restartBtn.addEventListener('click', resetStory);

  // init
  if (stories.length === 0) {
    titleEl.textContent = 'Belum ada cerita';
    textEl.textContent = 'Data cerita belum tersedia. Jalankan seeder game cerita interaktif.';
    return;
  }

  // styles
  const style = document.createElement('style');
  style.textContent = `
    #cerita-text { min-height: 120px; }
  `;
  document.head.appendChild(style);

  renderStoryList();
  // pilih story pertama, atau yang punya progres
  const firstWithProgress = stories.find(s => (getStoryProgress(s.kunci).node || 'start') !== 'start');
  selectStory((firstWithProgress || stories[0]).kunci);
  window.GameScore?.setScore(0);
  window.GameScore?.setTimer('--:--');
});