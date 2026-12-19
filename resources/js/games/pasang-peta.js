// Game: Pasang Peta (Fase 6)
// Seret nama lokasi ke peta (Leaflet + OSM). Mode Mudah/Sulit.

import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import markerIcon2x from 'leaflet/dist/images/marker-icon-2x.png';
import markerIcon from 'leaflet/dist/images/marker-icon.png';
import markerShadow from 'leaflet/dist/images/marker-shadow.png';

// Fix ikon default Leaflet saat dibundle Vite.
delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
  iconRetinaUrl: markerIcon2x,
  iconUrl: markerIcon,
  shadowUrl: markerShadow,
});

document.addEventListener('DOMContentLoaded', () => {
  const root = document.getElementById('peta-app');
  if (!root) return;

  const locations = Array.isArray(window.GAME_PASANG_PETA) ? window.GAME_PASANG_PETA : [];
  const mapEl = document.getElementById('peta-map');
  const chipsEl = document.getElementById('peta-chips');
  const feedbackEl = document.getElementById('peta-feedback');
  const infoEl = document.getElementById('peta-info');
  const placedEl = document.getElementById('peta-placed');
  const timerEl = document.getElementById('peta-timer');
  const resetBtn = document.getElementById('peta-reset');
  const modeMudahBtn = document.getElementById('peta-mode-mudah');
  const modeSulitBtn = document.getElementById('peta-mode-sulit');

  let mode = 'mudah'; // mudah | sulit
  let map;
  let targetMarkers = [];
  let placed = new Map(); // kunci -> { distanceKm, latlng }
  let selectedKunci = null;
  let dragging = null;
  let timerId = null;
  let timeLeft = 90;
  let gameOver = false;

  function escapeHtml(str) {
    return String(str ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function haversineKm(a, b) {
    const R = 6371;
    const toRad = (d) => d * Math.PI / 180;
    const dLat = toRad(b.lat - a.lat);
    const dLng = toRad(b.lng - a.lng);
    const lat1 = toRad(a.lat);
    const lat2 = toRad(b.lat);
    const s = Math.sin(dLat / 2) ** 2 + Math.cos(lat1) * Math.cos(lat2) * Math.sin(dLng / 2) ** 2;
    return 2 * R * Math.asin(Math.min(1, Math.sqrt(s)));
  }

  function toleranceKm(loc) {
    // Luhak adalah wilayah: toleransi lebih longgar.
    if (loc.tipe === 'luhak') return mode === 'mudah' ? 45 : 30;
    if (loc.tipe === 'danau') return mode === 'mudah' ? 30 : 20;
    return mode === 'mudah' ? 25 : 15; // kota/situs
  }

  function formatKm(km) {
    if (km < 1) return `${Math.round(km * 1000)} m`;
    return `${km.toFixed(1)} km`;
  }

  function setFeedback(text, tone) {
    feedbackEl.textContent = text;
    if (tone === 'ok') feedbackEl.style.color = '#2e8b57';
    else if (tone === 'bad') feedbackEl.style.color = '#b84a63';
    else feedbackEl.style.color = 'var(--c-ink-sub)';
  }

  function updatePlaced() {
    placedEl.textContent = `${placed.size}/${locations.length}`;
    if (window.GameScore) {
      const score = calcScore();
      window.GameScore.setScore(score);
    }
  }

  function calcScore() {
    let score = 0;
    placed.forEach((v, k) => {
      const loc = locations.find(l => l.kunci === k);
      if (!loc) return;
      const tol = toleranceKm(loc);
      if (v.distanceKm <= tol) {
        // makin dekat makin tinggi (maks 100)
        const acc = Math.max(0, 1 - (v.distanceKm / tol));
        score += Math.round(60 + acc * 40);
      } else {
        // salah tempat: kecil
        score += Math.max(0, Math.round(10 - v.distanceKm / 20));
      }
    });
    if (mode === 'sulit') score += Math.max(0, timeLeft) * 2;
    return score;
  }

  function setMode(newMode) {
    mode = newMode;
    modeMudahBtn.style.background = mode === 'mudah' ? 'linear-gradient(135deg, var(--game-accent), color-mix(in srgb, var(--game-accent) 55%, #555473))' : '';
    modeMudahBtn.style.color = mode === 'mudah' ? '#232235' : '';
    modeSulitBtn.style.background = mode === 'sulit' ? 'linear-gradient(135deg, var(--game-accent), color-mix(in srgb, var(--game-accent) 55%, #555473))' : '';
    modeSulitBtn.style.color = mode === 'sulit' ? '#232235' : '';
    resetGame();
  }

  function initMap() {
    map = L.map(mapEl, { zoomControl: true }).setView([-0.45, 100.45], 8);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 18,
      attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // batas kasar Sumatera Barat
    map.setMaxBounds([[-2.2, 98.5], [1.2, 101.8]]);

    map.on('click', (e) => {
      if (!selectedKunci || gameOver) return;
      placeLocation(selectedKunci, e.latlng);
    });
  }

  function clearMarkers() {
    targetMarkers.forEach(m => m.remove());
    targetMarkers = [];
  }

  function renderMarkers() {
    clearMarkers();
    locations.forEach((loc) => {
      const isPlaced = placed.has(loc.kunci);
      const marker = L.circleMarker([loc.lat, loc.lng], {
        radius: isPlaced ? 8 : 7,
        color: isPlaced ? '#3f8f5a' : '#555473',
        weight: 2,
        fillColor: isPlaced ? '#7FE9A8' : (mode === 'mudah' ? '#D8A86B' : '#f2f2f2'),
        fillOpacity: 0.95,
      }).addTo(map);

      if (mode === 'mudah' || isPlaced) {
        marker.bindTooltip(loc.nama, { permanent: mode === 'mudah', direction: 'top', offset: [0, -8], className: 'peta-tooltip' });
      }

      marker.on('click', () => {
        if (gameOver) return;
        if (selectedKunci && !placed.has(selectedKunci)) {
          placeLocation(selectedKunci, L.latLng(loc.lat, loc.lng));
        } else {
          showInfo(loc, placed.get(loc.kunci));
        }
      });

      targetMarkers.push(marker);
    });
  }

  function showInfo(loc, placedInfo) {
    const dist = placedInfo ? `<p class="mt-1 text-xs font-bold" style="color:${placedInfo.distanceKm <= toleranceKm(loc) ? '#2e8b57' : '#b84a63'}">Jarak tebakan: ${formatKm(placedInfo.distanceKm)} (toleransi ${toleranceKm(loc)} km)</p>` : '';
    infoEl.innerHTML = `
      <p class="text-[10px] font-extrabold uppercase tracking-[0.14em]" style="color:var(--c-ink-sub)">${escapeHtml(loc.tipe)}</p>
      <p class="mt-1 text-sm font-black" style="color:var(--c-ink)">${escapeHtml(loc.nama)}</p>
      <p class="mt-1 text-sm font-semibold" style="color:var(--c-ink-sub)">${escapeHtml(loc.fakta || '')}</p>
      ${dist}
    `;
  }

  function renderChips() {
    chipsEl.innerHTML = '';
    const shuffled = locations.slice().sort((a, b) => a.nama.localeCompare(b.nama, 'id'));
    shuffled.forEach((loc) => {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'peta-chip keycap-btn px-3 py-2 text-xs font-bold';
      btn.dataset.kunci = loc.kunci;
      btn.textContent = loc.nama;
      if (placed.has(loc.kunci)) {
        btn.disabled = true;
        btn.style.opacity = '0.55';
        btn.style.background = '#ecfbf2';
        btn.style.borderColor = '#7acb9a';
      } else if (selectedKunci === loc.kunci) {
        btn.style.background = 'linear-gradient(135deg, var(--game-accent), color-mix(in srgb, var(--game-accent) 55%, #555473))';
        btn.style.color = '#232235';
      }
      btn.addEventListener('click', () => {
        if (placed.has(loc.kunci) || gameOver) return;
        selectedKunci = loc.kunci === selectedKunci ? null : loc.kunci;
        renderChips();
        setFeedback(selectedKunci ? `Dipilih: ${loc.nama}. Klik lokasi di peta.` : 'Seret nama tempat ke lokasinya.', 'info');
      });
      // pointer drag
      btn.addEventListener('pointerdown', (e) => startChipDrag(e, loc));
      chipsEl.appendChild(btn);
    });
  }

  function startChipDrag(e, loc) {
    if (e.button !== 0 || placed.has(loc.kunci) || gameOver) return;
    // allow click without drag; start drag on movement
    const startX = e.clientX, startY = e.clientY;
    let moved = false;
    let ghost = null;

    const onMove = (ev) => {
      const dx = ev.clientX - startX;
      const dy = ev.clientY - startY;
      if (!moved && Math.hypot(dx, dy) < 8) return;
      moved = true;
      selectedKunci = loc.kunci;
      if (!ghost) {
        ghost = document.createElement('div');
        ghost.className = 'peta-ghost';
        ghost.textContent = loc.nama;
        document.body.appendChild(ghost);
      }
      ghost.style.left = ev.clientX + 'px';
      ghost.style.top = ev.clientY + 'px';
      ev.preventDefault();
    };
    const onUp = (ev) => {
      window.removeEventListener('pointermove', onMove);
      window.removeEventListener('pointerup', onUp);
      if (ghost) ghost.remove();
      if (moved) {
        const rect = mapEl.getBoundingClientRect();
        if (ev.clientX >= rect.left && ev.clientX <= rect.right && ev.clientY >= rect.top && ev.clientY <= rect.bottom) {
          const point = L.point(ev.clientX - rect.left, ev.clientY - rect.top);
          const latlng = map.containerPointToLatLng(point);
          placeLocation(loc.kunci, latlng);
        } else {
          setFeedback('Lepaskan chip di atas peta.', 'info');
          renderChips();
        }
      }
    };
    window.addEventListener('pointermove', onMove, { passive: false });
    window.addEventListener('pointerup', onUp);
  }

  function placeLocation(kunci, latlng) {
    if (gameOver) return;
    const loc = locations.find(l => l.kunci === kunci);
    if (!loc || placed.has(kunci)) return;
    const distanceKm = haversineKm({ lat: latlng.lat, lng: latlng.lng }, { lat: loc.lat, lng: loc.lng });
    placed.set(kunci, { distanceKm, latlng });

    const ok = distanceKm <= toleranceKm(loc);
    setFeedback(
      ok ? `Benar! ${loc.nama} terpasang (${formatKm(distanceKm)} dari titik sebenarnya).`
         : `Belum tepat. ${loc.nama} meleset ${formatKm(distanceKm)}.`,
      ok ? 'ok' : 'bad'
    );
    showInfo(loc, { distanceKm });
    selectedKunci = null;
    renderMarkers();
    renderChips();
    updatePlaced();

    if (placed.size === locations.length) finishGame();
  }

  function stopTimer() {
    if (timerId) clearInterval(timerId);
    timerId = null;
  }

  function startTimer() {
    stopTimer();
    if (mode !== 'sulit') {
      timerEl.textContent = '∞';
      window.GameScore?.setTimer('--:--');
      return;
    }
    timeLeft = 90;
    const tick = () => {
      timerEl.textContent = `${timeLeft} dtk`;
      window.GameScore?.setTimer(`00:${String(Math.max(0,timeLeft)).padStart(2,'0')}`);
      if (timeLeft <= 0) {
        stopTimer();
        finishGame(true);
      }
      timeLeft -= 1;
    };
    tick();
    timerId = setInterval(tick, 1000);
  }

  async function finishGame(timeout = false) {
    if (gameOver) return;
    gameOver = true;
    stopTimer();

    let correct = 0;
    let totalDist = 0;
    placed.forEach((v, k) => {
      const loc = locations.find(l => l.kunci === k);
      if (!loc) return;
      totalDist += v.distanceKm;
      if (v.distanceKm <= toleranceKm(loc)) correct++;
    });
    const avgDist = placed.size ? (totalDist / placed.size) : 0;
    const score = calcScore();

    let best = 0;
    if (window.GameScore) {
      const res = await window.GameScore.submit({
        game: 'pasang-peta',
        score,
        meta: { mode, correct, total: locations.length, placed: placed.size, avgDistanceKm: Math.round(avgDist * 10) / 10, timeout },
      });
      best = res.best ?? window.GameScore.best('pasang-peta');
    }

    const title = timeout ? 'Waktu habis!' : 'Peta selesai!';
    const subtitle = `Benar ${correct}/${locations.length} lokasi. Rata-rata jarak ${formatKm(avgDist)}.`;
    window.GameScore?.showResult({
      title,
      subtitle,
      score,
      best,
      icon: correct >= Math.ceil(locations.length * 0.7) ? 'emoji_events' : 'map',
      extraHtml: `<p class="mt-3 text-sm font-semibold" style="color:var(--c-ink-sub)">Mode: <b>${mode === 'mudah' ? 'Mudah' : 'Sulit'}</b>. ${timeout ? 'Permainan berhenti karena waktu habis.' : 'Semua lokasi sudah dipasang.'}</p>`,
      onReplay: () => resetGame(),
    });
  }

  function resetGame() {
    stopTimer();
    gameOver = false;
    placed = new Map();
    selectedKunci = null;
    timeLeft = 90;
    setFeedback('Seret nama tempat ke lokasinya.', 'info');
    infoEl.innerHTML = 'Pilih atau pasang lokasi untuk melihat faktanya.';
    renderMarkers();
    renderChips();
    updatePlaced();
    startTimer();
  }

  // Styles
  const style = document.createElement('style');
  style.textContent = `
    .peta-chip { touch-action: none; user-select: none; }
    .peta-ghost {
      position: fixed; z-index: 9999; pointer-events: none;
      transform: translate(-50%, -120%);
      padding: 8px 12px; border: 2px solid #555473; border-radius: 999px;
      background: linear-gradient(135deg, var(--game-accent), color-mix(in srgb, var(--game-accent) 55%, #555473));
      color: #232235; font-size: 12px; font-weight: 800;
      box-shadow: 0 4px 0 0 #555473;
      white-space: nowrap;
    }
    .peta-tooltip {
      border: 1px solid #555473; border-radius: 8px;
      font-family: "Google Sans Flex", system-ui, sans-serif;
      font-size: 10px; font-weight: 700; color: #555473;
      box-shadow: 0 2px 0 0 #555473;
      padding: 2px 6px;
    }
    .leaflet-container { font-family: "Google Sans Flex", system-ui, sans-serif; }
  `;
  document.head.appendChild(style);

  if (locations.length === 0) {
    chipsEl.innerHTML = '<p class="text-sm font-semibold" style="color:var(--c-ink-sub)">Data lokasi belum tersedia. Jalankan seeder game pasang peta.</p>';
    return;
  }

  initMap();
  modeMudahBtn.addEventListener('click', () => setMode('mudah'));
  modeSulitBtn.addEventListener('click', () => setMode('sulit'));
  resetBtn.addEventListener('click', resetGame);
  setMode('mudah');
});