# Panduan Serah Terima dan Perawatan Konten

Status: **Fase 9 selesai** · 14 Desember 2026
Proyek: Website Presentasi Laporan PKL — PT. Indo Apps Solusindo
Pemilik konten: I Gusti Ngurah Damar Datta Nararya (NIS 7493)

Dokumen ini menjelaskan cara menjalankan, mengubah konten, mengganti aset,
membangun ulang, dan menyerahkan proyek. Panduan ini melengkapi `PLAN.md` dan
`DESIGN_SYSTEM.md`; keduanya tidak diubah oleh implementasi.

---

## 1. Ringkasan proyek

Website presentasi satu halaman berisi 12 slide dengan navigasi URL, empat CTA
profil perusahaan, timeline enam bulan, overlay detail, lightbox gambar, dan
halaman detail mandiri sebagai fallback tanpa JavaScript.

| Bagian | Keterangan |
|---|---|
| Halaman utama | `/` dan `/?slide=1` sampai `/?slide=12` |
| Detail profil | `/?slide=4&detail=visi-misi`, `logo-filosofi`, `struktur-organisasi`, `produk` |
| Detail bulan | `/?slide=5&bulan=juli` sampai `bulan=desember` |
| Halaman mandiri | `/profil-perusahaan/{slug}` dan `/perjalanan-pkl/{bulan}` |
| Spesimen desain | `/sistem-visual` (referensi internal, bukan bagian presentasi) |
| Data konten | `config/presentation.php` |
| Aset gambar | `public/images/` |

Nilai URL yang tidak valid diarahkan kembali ke slide terkait (slide 4 atau 5).
Tidak ada database yang dibutuhkan untuk menjalankan situs.

---

## 2. Menjalankan proyek

### Kebutuhan

| Komponen | Versi yang diuji |
|---|---|
| PHP | 8.2.12 |
| Composer | 2.x |
| Node.js | 26.8.1 (Node 20+ disarankan) |
| npm | 11.x |
| Ekstensi PHP | `fileinfo`, `mbstring`, `openssl`, `xml`, `zip` |

### Langkah

```bash
composer install
copy .env.example .env        # Windows
# cp .env.example .env        # macOS/Linux
php artisan key:generate
npm ci
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`.

Untuk pengembangan dengan hot reload, jalankan dua terminal:

```bash
php artisan serve
npm run dev
```

`composer run dev` juga tersedia, tetapi menjalankan queue listener dan Pail
yang tidak diperlukan untuk situs ini. Dua terminal lebih sederhana.

### Menjalankan pengujian

```bash
php artisan test
```

Tes mencakup struktur 12 slide, jumlah CTA/misi/peran/produk/bulan, route,
URL state, overlay, lightbox, placeholder, registry aset, dan atribut
aksesibilitas. Jika jumlah konten memang diubah (misalnya jumlah misi), tes
yang menghitung jumlah tersebut perlu diperbarui.

---

## 3. Arsitektur dan peta file

Alur data:

```
URL (?slide / detail / bulan)
        │
        ▼
PresentationController  ── validasi nilai, tentukan slide aktif
        │
        ▼
config/presentation.php ── teks, daftar slide, bulan, registry aset
        │
        ▼
Blade views ── x-presentation.asset ── PresentationAssets
        │                                  │
        │                                  ├─ cek file di public/images
        │                                  └─ pilih WebP / PNG / placeholder
        ▼
HTML + CSS + JS (Vite build)
```

| File | Fungsi |
|---|---|
| `routes/web.php` | Tiga route utama: presentasi, detail profil, detail bulan |
| `app/Http/Controllers/PresentationController.php` | Validasi URL dan pemilihan slide |
| `app/Support/PresentationAssets.php` | Resolusi path, alt, rasio, dan turunan WebP |
| `config/presentation.php` | **Sumber utama teks, struktur, dan registry aset** |
| `resources/views/presentation/index.blade.php` | Shell presentasi, sidebar, toolbar |
| `resources/views/presentation/slides/01-…12-…blade.php` | Markup tiap slide |
| `resources/views/presentation/details/` | Isi overlay dan halaman detail |
| `resources/views/components/presentation/asset.blade.php` | Render gambar + lightbox + placeholder |
| `resources/css/app.css` | Design token, layout, komponen, reduced motion |
| `resources/js/modules/` | Navigasi, overlay, lightbox, sidebar, fullscreen |
| `public/images/` | Aset gambar final (PNG/JPG) + turunan WebP |
| `aset-sumber/` | Berkas sumber asli; tidak dipakai langsung oleh situs |
| `scripts/generate-webp.mjs` | Pembuat turunan WebP |
| `ASSET_REGISTER.md` | Daftar aset, path, alt, rasio, status |
| `PHASE8_TEST_REPORT.md` | Hasil pengujian dan batasan |

Jangan mengedit `public/build/` secara manual. Folder itu hasil `npm run build`.

---

## 4. Mengedit data konten

Semua teks presentasi berada di `config/presentation.php`. View hanya mengatur
tata letak. Setelah mengubah config di lingkungan dengan cache aktif, jalankan:

```bash
php artisan optimize:clear
```

### 4.1 Identitas dan judul slide

```php
'identity' => [
    'presenter' => 'I Gusti Ngurah Damar Datta Nararya',
    'nis' => '7493',
    'school' => 'SMK TI Bali Global Denpasar',
    'company' => 'PT. Indo Apps Solusindo',
    'period' => 'Juli–Desember',
    'title' => 'Website Presentasi Laporan PKL',
],
```

`identity` dipakai di cover, sidebar, footer, dan metadata halaman.

Judul, label sidebar, dan teks thumbnail diatur di `slides`:

```php
[
    'number' => 4,
    'id' => 'profil-perusahaan',
    'label' => 'Profil Perusahaan',   // judul panjang
    'short' => 'Profil',              // sidebar
    'overline' => 'Profil Perusahaan',
    'title' => 'Mengenal PT. Indo Apps Solusindo', // H1 slide
    'preview' => 'profile',           // jenis thumbnail
],
```

Jumlah slide tetap **12**. Menambah atau menghapus slide juga memerlukan view
baru, entri thumbnail, dan pembaruan tes; jangan hanya mengubah array `slides`.

### 4.2 Peta konten per slide

| Slide | Kunci config | File view |
|---|---|---|
| 01 Cover | `identity`, `slides[0]` | `slides/01-cover.blade.php` |
| 02 Latar Belakang | `background` | `slides/02-background.blade.php` |
| 03 Sejarah | `history` | `slides/03-company-history.blade.php` |
| 04 Profil | `profile` | `slides/04-company-profile.blade.php` |
| 05 Perjalanan PKL | `months` | `slides/05-pkl-journey.blade.php` |
| 06 Tools | `tools` | `slides/06-tools.blade.php` |
| 07 Instalasi | `installation` | `slides/07-laravel-installation.blade.php` |
| 08 UI/UX | `uiux` | `slides/08-uiux-design.blade.php` |
| 09 Implementasi | `implementation` | `slides/09-implementation.blade.php` |
| 10 Pembelajaran | `learning` | `slides/10-learning.blade.php` |
| 11 Kesimpulan | `conclusion` | `slides/11-conclusion.blade.php` |
| 12 Closing | `closing` | `slides/12-closing.blade.php` |

Contoh mengubah satu paragraf:

```php
'background' => [
    'lead' => 'Teks pembuka baru…',
    'blocks' => [
        [
            'label' => 'Judul blok',
            'text' => 'Isi blok baru…',
        ],
        // …
    ],
],
```

Jangan menambahkan fakta, angka, tanggal, atau kutipan yang tidak ada di
sumber. Placeholder harus tetap jujur sampai data tersedia.

### 4.3 Profil perusahaan

| Kunci | Isi |
|---|---|
| `profile.vision` | Visi perusahaan |
| `profile.missions` | 6 misi |
| `profile.logo_meanings` | 6 makna logo |
| `profile.roles` | 10 peran |
| `profile.products` | 3 produk |
| `profile.ctas` | 4 kartu CTA + ringkasan |
| `profile.logo_asset` / `structure_asset` | ID aset dan label placeholder |

Deskripsi peran dan produk kini dapat diisi dari config tanpa mengubah view.
Entri lama yang masih berupa string tetap menampilkan `TBD`:

```php
'roles' => [
    ['name' => 'Founder', 'description' => 'Menetapkan arah dan strategi perusahaan.'],
    'Direktur', // belum diisi → tampil "Deskripsi tugas: TBD"
],
'products' => [
    [
        'name' => 'BUMDES Desa Paksebali Klungkung',
        'type' => 'Apps Development Desa',
        'asset' => 'A04',
        'asset_label' => 'Foto produk BUMDES belum tersedia',
        'dimensions' => '16:10 · min. 1200 px lebar',
        'description' => 'Deskripsi produk…', // opsional
    ],
],
```

### 4.4 Tools dan instalasi

Nama dan catatan tool ada di `tools.slots`:

```php
['index' => 1, 'asset' => 'A07', 'name' => 'Visual Studio Code', 'note' => '…'],
```

Judul dan deskripsi tahap instalasi kini dapat ditambahkan per langkah:

```php
'installation' => [
    'steps' => [
        [
            'index' => 1,
            'asset' => 'A08',
            'title' => 'Menjalankan XAMPP',
            'description' => 'Apache dan MySQL dijalankan dari XAMPP Control Panel.',
        ],
        // …
    ],
],
```

Tanpa `title`/`description`, slide menampilkan
“Judul tahap belum tersedia” dan “Deskripsi tahap belum tersedia.”

### 4.5 Timeline bulan dan kegiatan

```php
'months' => [
    ['id' => 'juli', 'label' => 'Juli', 'order' => 1, 'capacity' => 5, 'activities' => [], 'status' => 'empty'],
    // …
],
```

- `id` dipakai di URL dan harus huruf kecil tanpa spasi.
- `capacity` menentukan jumlah slot (3–5).
- `status => 'empty'` membuat label “belum ada data” pada timeline.
- `activities` **sudah disiapkan sebagai tempat data, tetapi belum dirender**
  oleh tampilan saat ini. Tampilan bulan selalu menampilkan lima slot kosong.

Untuk menampilkan kegiatan nyata, developer perlu memperluas
`resources/views/presentation/details/month.blade.php` (dan status timeline)
agar membaca `activities`, lalu memakai `x-presentation.asset` dengan
`asset="A11"`, `:index`, dan `:month`. Skema yang disarankan:

```php
'activities' => [
    [
        'title' => 'Judul kegiatan',
        'date' => '2026-07-01',
        'description' => 'Deskripsi kegiatan…',
        'asset' => 'A11',
        'index' => 1,
    ],
],
```

Jangan mengisi `activities` sebelum tampilannya diperbarui; data tidak akan
muncul dan tes lama tidak mencakup skema ini.

### 4.6 Aset gambar

Registry aset berada di `config/presentation.php` bagian `assets` (A01–A12).
Setiap entri minimal memiliki `path`/`path_template`, `alt`, `ratio`, `fit`,
dan `status`. Komponen gambar memakai registry ini; slide tidak menyebut path
secara langsung.

| ID | Isi | Path |
|---|---|---|
| A01 | Logo sekolah | `images/brand/school-logo.jpg` |
| A02 | Logo perusahaan | `images/brand/company-logo.png` |
| A03 | Struktur organisasi | `images/company/organization-structure.jpg` |
| A04–A06 | Tiga produk | `images/company/products/*.png` |
| A07 | Lima tangkapan layar tools | `images/tools/tool-0N.png` |
| A08 | Enam tahap instalasi | `images/installation/step-0N.png` |
| A09 | Rancangan Figma | `images/design/figma-ui.png` |
| A10 | Empat tangkapan layar implementasi | `images/implementation/*.png` |
| A11 | Foto kegiatan (belum ada) | `images/activities/{bulan}/{bulan}-0N.png` |
| A12 | Referensi terminal Node.js | `images/tools/reference-01.png` |

Detail lengkap ada di `ASSET_REGISTER.md`.

---

## 5. Mengganti atau menambah aset

### Langkah

1. Letakkan berkas asli di `public/images/...` sesuai path registry.
   Pertahankan rasio, transparansi, dan isi gambar. Jangan melakukan upscaling.
2. Perbarui entri registry:
   - `path` (atau `paths` / `path_template`),
   - `alt` / `alts` / `alt_template`,
   - `width` dan `height` (mencegah layout shift),
   - `ratio` (mis. `'3 / 4'`), `fit` (`contain` atau `cover`),
   - `source` (nama berkas asli untuk jejak audit),
   - `status` (`available` atau `missing`).
3. Buat turunan WebP (lihat bagian 6).
4. Jika aset punya turunan, tambahkan kunci `webp` yang sesuai.
5. Bersihkan cache dan periksa halaman serta lightbox.
6. Jalankan `php artisan test`.

### Tiga bentuk kunci WebP

```php
// Satu berkas
'webp' => 'images/design/figma-ui.webp',

// Beberapa berkas berdasarkan indeks
'webps' => [
    1 => 'images/implementation/hero.webp',
    2 => 'images/implementation/screenshot-01.webp',
],

// Pola nama
'webp_template' => 'images/installation/step-{index}.webp',
```

Jika kunci WebP tidak ada atau berkasnya tidak ditemukan, browser memakai PNG
asli. Logo brand sengaja tidak memakai WebP agar warna dan bentuk identitas
tidak berubah oleh kompresi lossy.

### Catatan kualitas

- PNG asli tidak diubah dan tetap menjadi sumber lightbox (zoom kualitas penuh).
- Gambar dengan teks (terminal, editor, tangkapan layar) harus tetap tajam.
- Jangan mengganti tangkapan layar asli dengan gambar stok atau hasil generatif.
- `status` hanya metadata dokumentasi; yang menentukan tampil adalah keberadaan
  berkas dan validitas path.
- Path harus dimulai `images/`, berada di dalam `public/images/`, dan tidak
  mengandung `..`. Nama berkas peka huruf besar/kecil di Linux.

---

## 6. Membuat ulang turunan WebP

```bash
npm run images:webp                # lewati berkas yang sudah ada
npm run images:webp -- --force     # tulis ulang semua
npm run images:webp -- --dry-run   # lihat rencana tanpa menulis
```

Skrip `scripts/generate-webp.mjs` memakai sharp 0.35.6 dengan pengaturan yang
sama seperti Fase 8: `quality: 92`, `alphaQuality: 100`, `effort: 6`,
`smartSubsample: true`, tanpa resize. Skrip:

- hanya memproses PNG,
- tidak mengubah PNG asli,
- melewati folder `brand/` dan `_test/`,
- menulis berkas di samping PNG dengan nama yang sama.

Setelah mengganti PNG, jalankan `--force` agar WebP ikut diperbarui. Jika
menambah aset baru, pastikan kunci `webp` di registry juga ditambahkan.

---

## 7. Build frontend dan verifikasi

```bash
npm run build        # produksi → public/build
npm run dev          # pengembangan + hot reload
php artisan test     # 29 tes
```

`npm run build` diperlukan setelah mengubah CSS/JS atau saat menyiapkan
deployment. Mengubah gambar atau config tidak memerlukan build ulang, tetapi
cache Laravel perlu dibersihkan.

Pemeriksaan manual minimum sebelum publikasi:

- 12 slide dapat dibuka lewat tombol, keyboard, dan thumbnail.
- Empat CTA profil dan enam bulan membuka overlay yang benar.
- Lightbox terbuka, Esc menutup, fokus kembali ke pemicu.
- Tidak ada overflow horizontal pada 375 px dan 320 px.
- Teks tetap terbaca pada zoom 200%.

Hasil pengujian lengkap ada di `PHASE8_TEST_REPORT.md`.

---

## 8. Checklist deployment

1. `composer install --no-dev --optimize-autoloader`
2. `npm ci && npm run build`
3. Salin `.env` produksi:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://domain-anda`
   - `APP_KEY` sudah diisi (`php artisan key:generate`)
   - `SESSION_DRIVER=file`, `CACHE_STORE=file` (tidak perlu database)
4. Pastikan `storage/` dan `bootstrap/cache/` dapat ditulis.
5. Arahkan document root web server ke folder `public/`, bukan root proyek.
6. Aktifkan kompresi **gzip/brotli** untuk HTML, CSS, dan JS.
7. Aktifkan **opcache** PHP.
8. Jalankan `php artisan optimize`.
9. Set cache header panjang untuk `public/build/assets/*` (nama berkas ber-hash).
10. Uji `/`, `/?slide=8`, `/?slide=5&bulan=juli`, dan satu halaman detail.

Tanpa kompresi dan opcache, LCP mobile lokal berada di 2,4–2,9 detik. Dengan
kompresi setara produksi, LCP 0,8–2,1 detik dan skor Lighthouse 99–100.

Setelah mengubah config/view di server, jalankan `php artisan optimize` ulang
(atau `optimize:clear` saat pengembangan).

---

## 9. Daftar aset dan konten yang masih pending

| Item | Lokasi | Status | Tindakan |
|---|---|---|---|
| Foto kegiatan bulanan (A11) | `public/images/activities/{bulan}/` | Belum ada | Tambahkan foto 4:3/3:2, lalu perbarui tampilan bulan |
| Tampilan kegiatan nyata | `details/month.blade.php` | Belum didukung | Perluas view agar membaca `months[].activities` |
| Judul + deskripsi 6 tahap instalasi | `installation.steps` | TBD | Isi `title` dan `description` per langkah |
| Deskripsi 10 peran | `profile.roles` | TBD | Ubah entri menjadi `['name' => …, 'description' => …]` |
| Deskripsi 3 produk | `profile.products` | TBD | Tambahkan kunci `description` |
| Empat tangkapan layar WEB-Project lainnya | `aset-sumber/` | Cadangan | Putuskan apakah akan dipakai; jangan campur dengan aset Figma |
| Uji Firefox, Safari, iOS, screen reader | — | Belum dilakukan | Verifikasi manual sebelum publikasi |
| Uji fullscreen di perangkat nyata | — | Manual | Headless menolak gesture fullscreen |

Jangan mengisi item TBD dengan asumsi. Placeholder yang ada memang disengaja.

---

## 10. Keputusan teknis

1. **Laravel 12 + Blade + Tailwind v4 + Vite 7 + JavaScript vanilla.** Tidak ada
   framework frontend, tidak ada database, dan tidak ada CMS.
2. **Konten berbasis config.** Teks, struktur, dan registry aset berada di
   `config/presentation.php` agar dapat diubah tanpa menyentuh markup.
3. **Server-rendered + progressive enhancement.** Semua slide ada di HTML;
   JavaScript menambah transisi, overlay, lightbox, dan riwayat URL. Tanpa
   JavaScript, tautan detail tetap menuju halaman mandiri.
4. **URL sebagai state.** `?slide`, `?detail`, dan `?bulan` dapat dibagikan;
   tombol back/forward mempertahankan tampilan.
5. **12 slide tetap.** Struktur dan jumlah slide diuji; perubahan jumlah
   memerlukan view dan tes baru.
6. **Aset asli dipertahankan.** PNG/JPG sumber tidak diubah; WebP hanya turunan
   untuk performa dan PNG tetap menjadi fallback/lightbox.
7. **Placeholder eksplisit.** A11 dan deskripsi yang belum ada ditandai
   “belum tersedia”/TBD, bukan diisi data karangan.
8. **Aksesibilitas sebagai syarat.** Skip link, landmark, focus trap, Escape,
   fokus kembali, target sentuh ≥ 44 px, kontras WCAG AA, dan reduced motion.
9. **LCP dan CLS dijaga.** Aset prioritas memakai `eager` +
   `fetchpriority="high"`; semua wadah gambar memakai `aspect-ratio`.
10. **Slide 08 dan 09 terpisah.** `Desain-Figma` (A09) hanya untuk slide 8;
    `WEB-Project-01/03/05/07` (A10) hanya untuk slide 9. Tidak digabung.
11. **Logo tidak dimodifikasi.** Hanya `company-logo.png` yang dipangkas ruang
    putihnya; bentuk dan warna tetap.
12. **Pengujian berbasis browser otomatis.** Chrome/Edge diuji melalui CDP,
    axe-core, dan Lighthouse; hasil dan batasannya dicatat.

---

## 11. Batasan yang diketahui

- Firefox, Safari, iOS Safari, dan screen reader tidak tersedia di lingkungan
  pengujian. Perlu verifikasi manual sebelum publikasi.
- Fullscreen hanya dapat diuji manual karena browser headless menolak gesture.
- Server pengembangan `php artisan serve` tidak memakai gzip/brotli atau
  opcache; angka performa produksi bergantung pada konfigurasi web server.
- Lightbox memuat PNG asli berukuran penuh (A09 ±1,1 MB) demi kualitas zoom.
- Foto kegiatan A11 dan beberapa deskripsi masih pending (lihat bagian 9).
- Tampilan kegiatan bulanan belum membaca `activities`; perlu ekstensi view.
- Jumlah slide, misi, peran, produk, dan bulan diuji oleh PHPUnit. Perubahan
  jumlah konten harus disertai pembaruan tes.
- `npm audit` melaporkan 0 kerentanan setelah sharp diperbarui ke 0.35.6.
  Tinjau kembali saat memperbarui dependensi.

---

## 12. Troubleshooting

| Gejala | Penyebab umum | Solusi |
|---|---|---|
| Perubahan teks tidak muncul | Config masih ter-cache | `php artisan optimize:clear` |
| Gambar tetap placeholder | Path salah, berkas tidak ada, atau beda huruf besar/kecil | Periksa `public/images/...` dan registry |
| Gambar rusak/404 | Path mengandung `..` atau tidak diawali `images/` | Gunakan path relatif yang valid |
| WebP tidak dipakai | Kunci `webp` tidak ada atau berkas tidak ditemukan | Tambahkan kunci dan jalankan `npm run images:webp` |
| Tampilan/CSS lama | Build belum diperbarui | `npm run build` atau jalankan `npm run dev` |
| Halaman detail redirect | Slug tidak valid | Gunakan slug yang terdaftar di `profile.ctas` atau `months` |
| Error 500 setelah deploy | `APP_KEY`/permission/cache | Periksa `.env`, `storage/`, `bootstrap/cache/` |
| Tes gagal setelah edit konten | Tes menghitung jumlah item | Perbarui ekspektasi tes bila perubahan memang disengaja |
| Sharp gagal dipasang | Install script diblokir kebijakan npm | `npm install-scripts approve sharp`, lalu `npm rebuild sharp` |

---

## 13. Status akhir dan referensi

| Area | Status |
|---|---|
| 12 slide + navigasi + URL state | Selesai |
| 4 CTA profil + 6 overlay bulan | Selesai |
| Lightbox + halaman detail mandiri | Selesai |
| Responsif 375–1920 px + landscape | Lulus, 0 masalah |
| Aksesibilitas (axe) | 0 pelanggaran / 34 pemindaian |
| Performa (Lighthouse, proxy gzip) | 99–100 mobile, 100 desktop |
| Tes otomatis | 29 lulus |
| Konten tersedia | Terintegrasi |
| Placeholder/pending | Tercatat di bagian 9 |
| Dokumentasi handover | Dokumen ini |

Referensi:

- `PLAN.md` — rencana dan acceptance criteria.
- `DESIGN_SYSTEM.md` — token, komponen, dan aturan visual.
- `ASSET_REGISTER.md` — registry aset dan optimasi WebP.
- `PHASE8_TEST_REPORT.md` — hasil pengujian, perbaikan, dan batasan.
- `README.md` — ringkasan cepat dan perintah harian.
