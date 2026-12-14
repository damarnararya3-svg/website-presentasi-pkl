# Website Presentasi Laporan PKL

Presentasi digital laporan Praktik Kerja Lapangan di **PT. Indo Apps Solusindo**
oleh **I Gusti Ngurah Damar Datta Nararya** (NIS 7493), SMK TI Bali Global
Denpasar.

Situs berisi 12 slide, empat CTA profil perusahaan, timeline enam bulan, overlay
detail, lightbox, dan halaman detail mandiri. Dibangun dengan Laravel 12, Blade,
Tailwind CSS v4, Vite 7, dan JavaScript vanilla. Tidak memerlukan database.

## Menjalankan

```bash
composer install
copy .env.example .env
php artisan key:generate
npm ci
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`.

Pengembangan dengan hot reload:

```bash
php artisan serve      # terminal 1
npm run dev            # terminal 2
```

## URL penting

| URL | Keterangan |
|---|---|
| `/` | Slide 1 |
| `/?slide=1` … `/?slide=12` | Slide tertentu |
| `/?slide=4&detail=produk` | Overlay detail profil |
| `/?slide=5&bulan=juli` | Overlay detail bulan |
| `/profil-perusahaan/{slug}` | Halaman detail mandiri |
| `/perjalanan-pkl/{bulan}` | Halaman detail bulan mandiri |
| `/sistem-visual` | Spesimen desain (referensi internal) |

## Mengubah konten

Semua teks dan struktur berada di `config/presentation.php`. Aset gambar berada
di `public/images/` dan didaftarkan pada bagian `assets` di config yang sama.
Setelah mengubah config:

```bash
php artisan optimize:clear
```

Panduan lengkap, termasuk cara mengganti aset dan daftar konten pending, ada di
[`HANDOVER.md`](HANDOVER.md).

## Aset gambar

- PNG/JPG asli tidak diubah; lightbox memakai berkas asli.
- Turunan WebP dibuat untuk performa dengan `npm run images:webp`.
- Logo brand memakai format asli agar warna dan bentuk tetap.
- Daftar path, alt, rasio, dan status: [`ASSET_REGISTER.md`](ASSET_REGISTER.md).

## Build dan pengujian

```bash
npm run build        # build produksi
php artisan test     # 29 tes
```

Hasil pengujian lengkap: [`PHASE8_TEST_REPORT.md`](PHASE8_TEST_REPORT.md).

## Deployment singkat

1. `composer install --no-dev --optimize-autoloader`
2. `npm ci && npm run build`
3. Set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, dan `APP_KEY`.
4. Arahkan document root ke `public/`.
5. Aktifkan gzip/brotli dan opcache.
6. `php artisan optimize`

Checklist lengkap ada di [`HANDOVER.md`](HANDOVER.md) bagian 8.

## Stack

| Komponen | Versi |
|---|---|
| Laravel | 12 |
| PHP | 8.2+ |
| Tailwind CSS | 4 |
| Vite | 7 |
| Node.js | 20+ (diuji 26.8.1) |

## Dokumentasi

- [`HANDOVER.md`](HANDOVER.md) — panduan update, deployment, dan status akhir.
- [`ASSET_REGISTER.md`](ASSET_REGISTER.md) — registry dan optimasi aset.
- [`PHASE8_TEST_REPORT.md`](PHASE8_TEST_REPORT.md) — hasil QA dan batasan.
- [`PLAN.md`](PLAN.md) — rencana proyek.
- [`DESIGN_SYSTEM.md`](DESIGN_SYSTEM.md) — sistem visual.

## Status

Fase 1–9 selesai. Situs lulus 29 tes otomatis, 0 pelanggaran axe pada 34
pemindaian, dan Lighthouse 99–100 (mobile via kompresi produksi) / 100
(desktop). Konten yang masih pending dicatat di `HANDOVER.md`.
