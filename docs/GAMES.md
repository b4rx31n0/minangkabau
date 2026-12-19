# Game Budaya Minangkabau

Dokumen ini menjelaskan struktur menu **Game** (`/game`) dan cara menambah game baru.

## Ringkasan

- Hub game: `/game` (route `game.hub`).
- 7 game edukasi budaya Minangkabau (konfigurasi terpusat di `config/games.php`).
- Tiap game punya route, view Blade, dan entry JS sendiri.
- Skor disimpan ke tabel `game_scores` lewat endpoint `POST /game/score` (rate limit), dengan fallback identitas session untuk pengunjung tanpa login. Skor terbaik juga dicerminkan ke `localStorage` untuk tampilan cepat.

## Struktur file

```text
config/games.php                         # daftar game (slug, judul, deskripsi, ikon, warna aksen, difficulty, status)
routes/web.php                           # route hub + score + auto-load routes/games/*.php
routes/games/{slug}.php                  # route per game (prefix /game/{slug}, nama route game.{slug})
app/Http/Controllers/GameController.php  # hub + render halaman game
app/Http/Controllers/GameScoreController.php
app/Services/GameScoreService.php        # simpan/ambil skor terbaik (user / session)
app/Models/GameScore.php
database/migrations/*_create_game_scores_table.php

resources/views/components/game-layout.blade.php  # layout halaman game (<x-game-layout>)
resources/views/components/game-soon.blade.php    # tampilan stub "Segera Hadir"
resources/views/games/hub.blade.php               # halaman hub /game
resources/views/games/{slug}.blade.php            # view per game

resources/js/games/{slug}.js             # JS per game (entry Vite)
docs/GAMES.md
```

## Konfigurasi game (`config/games.php`)

Setiap item berisi:

- `slug` — slug URL/nama route/file (kebab-case).
- `title` — judul tampil.
- `description` — deskripsi singkat.
- `icon` — nama icon Material Symbols.
- `accent` — warna aksen game (HEX). Gunakan sebagai highlight; warna dasar tetap dari token tema.
- `difficulty` — `Mudah` / `Mudah–Sedang` / `Sedang` / `Sulit`.
- `status` — `soon` atau `ready`.

Hub (`/game`) membaca daftar ini secara otomatis. Kartu `soon` menampilkan badge "Segera Hadir".

## Sistem skor

### Endpoint

- `POST /game/score` (nama route: `game.score.store`, throttle `30,1`)
  - body JSON: `{ "game": "<slug>", "score": 120, "meta": { ... } }`
  - `game` harus ada di `config/games.php`
  - `score` integer `0..1000000`
  - `meta` opsional (object), dibatasi ukuran payload
  - response: `{ "ok": true, "score": 120, "best": 150 }`

- `GET /game/score/best?game=<slug>` (nama route: `game.score.best`)

### Penyimpanan

- Jika user login: skor dikaitkan ke `user_id`.
- Jika tidak login: skor dikaitkan ke `session_id` Laravel.
- Frontend juga menyimpan best score di `localStorage` (`protodev:game:best:{slug}`) sebagai fallback/tampilan cepat.

### Helper JS (tersedia di `<x-game-layout>`)

```js
await window.GameScore.submit({ game: 'tebak-kato', score: 80, meta: { mode: 'harian' } });
const best = window.GameScore.best('tebak-kato');

window.GameScore.setScore(10);
window.GameScore.setTimer('00:30');
window.GameScore.showResult({
  title: 'Mantap!',
  subtitle: 'Kamu mengenal pepatah Minang dengan baik.',
  score: 80,
  best: 120,
  icon: 'emoji_events',
  extraHtml: '<p>Detail tambahan...</p>',
  onReplay: () => startGame(),
});
```

## Cara menambah game baru

1. **Tambah konfigurasi** di `config/games.php`:
   ```php
   [
     'slug' => 'nama-game',
     'title' => 'Nama Game',
     'description' => 'Deskripsi singkat.',
     'icon' => 'extension',
     'accent' => '#D8A86B',
     'difficulty' => 'Mudah',
     'status' => 'soon', // ubah ke 'ready' saat selesai
   ],
   ```
2. **Buat route** `routes/games/nama-game.php`:
   ```php
   <?php
   use App\Http\Controllers\GameController;
   use Illuminate\Support\Facades\Route;

   Route::get('/game/nama-game', [GameController::class, 'show'])
       ->name('game.nama-game')
       ->defaults('slug', 'nama-game');
   ```
   (File ini otomatis dimuat oleh `routes/web.php`.)
3. **Buat view** `resources/views/games/nama-game.blade.php`:
   ```blade
   <x-game-layout :title="$game['title']" :game="$game" :best-score="$bestScore">
       {{-- area game --}}
   </x-game-layout>
   ```
4. **Buat JS** `resources/js/games/nama-game.js` dan daftarkan di `vite.config.js` pada array `input`.
5. **(Opsional, jika butuh data DB)** buat migration/model/seeder dengan prefix tabel `game_<slug>...` (contoh: `game_tebak_kato`). Seeder harus idempotent (`updateOrCreate`).
6. Ubah `status` menjadi `ready` di `config/games.php` setelah game bisa dimainkan penuh.
7. Jalankan `npm run build` dan pastikan tidak ada error.

## Konvensi

- Gunakan token/variabel tema yang ada (`--c-*`, `.keycap`, `.chip`, `.icon`, dll.). Hindari hardcode warna baru kecuali `accent` game.
- Tampilan harus konsisten dengan gaya ProtoDev (keycap, border tegas, radius, Material Symbols).
- Jangan merusak fitur yang sudah ada (desktop, kuis, peta, materi, chat).
- Commit kecil per fase dengan prefix `feat:`, `fix:`, atau `style:`.

## Catatan aset & konten

- **Memory Card (game_memory_cards.gambar)**: saat ini memakai **emoji Unicode** sebagai ilustrasi sementara (bukan file gambar eksternal). Emoji dipakai agar bebas lisensi dan mudah diganti. Untuk produksi, ganti nilai gambar dengan path aset lokal (mis. /images/games/memory/rumah-gadang.svg) atau URL gambar berlisensi bebas, lalu catat sumber lisensinya di bagian ini.
- **Lengkapi Pepatah**: konten pepatah/arti perlu verifikasi manual oleh penutur/ahli budaya Minangkabau (lihat komentar di seeder).
- **Tebak Kato (game_tebak_kato)**: daftar kata 5 huruf, arti, dan contoh kalimat perlu verifikasi manual (ejaan/arti/konteks Minang). Lihat komentar di GameTebakKatoSeeder.
- **Urutkan (game_urutkan*)**: data timeline/step perlu verifikasi manual (tahun, urutan, dan variasi adat per nagari). Konten sejarah dirujuk dari esources/data/minangkabau.json.
- **Pasang Peta (game_pasang_peta)**: koordinat adalah perkiraan untuk game edukasi dan **wajib diverifikasi**. Beberapa titik reuse dari data peta desktop (esources/js/app.js / destinasi peta). Peta game memakai **Leaflet + OpenStreetMap tiles** (sumber peta sama dengan fitur peta website yang memakai OSM embed) karena iframe embed tidak mendukung interaksi drag-drop.
- **Talempong Rhythm (game_talempong_levels)**: audio **sintetis via Web Audio API** (tanpa file audio eksternal). Pola ritme adalah pola sederhana/original untuk gameplay, **bukan transkripsi** lagu talempong tradisional; perlu kurasi ahli musik Minang untuk versi produksi.
- **Cerita Interaktif (game_cerita*)**: teks adalah **ringkasan/adaptasi edukatif** (bukan kutipan kaba asli). Alur, nama, dan nilai budaya perlu verifikasi manual agar sesuai versi kaba yang dirujuk dan tetap menghormati nilai budaya Minangkabau. Progres/ending ditemukan disimpan di session.

## Status game

- lengkapi-pepatah: **ready**
- memory-card: **ready**
- 	ebak-kato: **ready** (harian + latihan)
- urutkan: **ready** (timeline + langkah, drag-drop + tombol naik/turun)
- pasang-peta: **ready** (drag/tap ke peta, mode Mudah/Sulit)
- 	alempong-rhythm: **ready** (4 lane, A/S/D/F + tap, 3 level)
- cerita-interaktif: **ready** (3 kaba: Malin Kundang, Cindua Mato, Sabai Nan Aluih)