# Registri Aset Gambar

Dokumen ini mencatat aset gambar yang dipakai presentasi: path final, alt text,
rasio wadah, dan status ketersediaannya. `PLAN.md` tetap menjadi sumber utama;
dokumen ini hanya melengkapi Bagian 11 dan Bagian 20 tanpa mengubah `PLAN.md`.

## Cara kerja integrasi

1. File asli diletakkan pada path yang tercantum di tabel.
2. Komponen `x-presentation.asset` memeriksa keberadaan file di `public/`.
3. Jika file ada, browser memilih turunan WebP melalui `<picture><source type="image/webp">`;
   PNG asli tetap menjadi fallback untuk browser lama dan sumber lightbox.
4. Jika file belum ada, placeholder tetap tampil sesuai DESIGN_SYSTEM.
5. Tidak perlu mengubah markup slide saat menambahkan aset.

Semua path harus berada di dalam `public/images/`. Path dengan `..` ditolak.

## Status aset per 14 Desember 2026

| ID | Aset | Path final | Rasio / fit | Dimensi asli | Status |
|---|---|---|---|---|---|
| A01 | Logo sekolah | `images/brand/school-logo.jpg` | 1:1, contain | 183 × 189 | Tersedia |
| A02 | Logo perusahaan | `images/brand/company-logo.png` | 1:1, contain | 229 × 205 (setelah trim) | Tersedia |
| A03 | Struktur organisasi | `images/company/organization-structure.jpg` | 16:9, contain | 528 × 294 | Tersedia |
| A04 | Produk BUMDES | `images/company/products/bumdes-paksebali.png` | 5:7, contain | 390 × 543 | Tersedia |
| A05 | Produk Cafe Fratello | `images/company/products/cafe-fratello.png` | 5:7, contain | 433 × 605 | Tersedia |
| A06 | Produk SMK Jaya Berdikari | `images/company/products/smk-jaya-berdikari.png` | 5:7, contain | 431 × 605 | Tersedia |
| A07 | Dokumentasi tools | `images/tools/tool-01.png` … `tool-05.png` | 4:3, contain | 997–1210 px lebar | Tersedia |
| A08 | Dokumentasi instalasi | `images/installation/step-01.png` … `step-06.png` | 4:3, contain | 866 px lebar | Tersedia |
| A09 | Gambar UI Figma | `images/design/figma-ui.png` | 3:4, contain | 866 × 1149 | Tersedia |
| A10 | Screenshot implementasi | `images/implementation/hero.png`, `screenshot-01.png` … `screenshot-03.png` | 16:10, contain | 843–856 × 487 | Tersedia |
| A11 | Foto kegiatan | `images/activities/{bulan}/{bulan}-01.png` … `-05.png` | 4:3, cover | — | Belum tersedia |
| A12 | Referensi tambahan | `images/tools/reference-01.png` | 472:299, contain | 472 × 299 | Tersedia |

Keterangan: `{bulan}` memakai ID bulan huruf kecil (`juli`, `agustus`,
`september`, `oktober`, `november`, `desember`).

## Pemetaan berkas sumber → tujuan

Sumber ada di `aset-sumber/` dan tidak diubah, dipindahkan, atau diganti nama.
Penyalinan memakai salinan byte-identik kecuali A02 yang dipangkas ruang
putihnya.

| Berkas sumber | Tujuan | Perlakuan |
|---|---|---|
| `logo-sekolah.jpg` | `images/brand/school-logo.jpg` | Salinan identik |
| `company-logo.png` | `images/brand/company-logo.png` | Trim ruang putih (917 × 516 → 229 × 205) |
| `organization-structure..jpg` | `images/company/organization-structure.jpg` | Salinan identik, nama dinormalisasi |
| `bumdes-paksebali.png` | `images/company/products/bumdes-paksebali.png` | Salinan identik |
| `cafe-fratello.png` | `images/company/products/cafe-fratello.png` | Salinan identik |
| `smk-jaya-berdikari..png` | `images/company/products/smk-jaya-berdikari.png` | Salinan identik, nama dinormalisasi |
| `foto-kegiatan-install-componen-pkl-01.png` … `-05.png` | `images/tools/tool-01.png` … `tool-05.png` | Salinan identik |
| `foto-kegiatan-install-componen-pkl-06.png` | `images/tools/reference-01.png` | Salinan identik |
| `foto-kegiatan-install-laravel-pkl-01.png` … `-06.png` | `images/installation/step-01.png` … `step-06.png` | Salinan identik |
| `Desain-Figma.png` | `images/design/figma-ui.png` | Salinan identik |
| `WEB-Project-01.png` | `images/implementation/hero.png` | Salinan identik |
| `WEB-Project-03.png` | `images/implementation/screenshot-01.png` | Salinan identik |
| `WEB-Project-05.png` | `images/implementation/screenshot-02.png` | Salinan identik |
| `WEB-Project-07.png` | `images/implementation/screenshot-03.png` | Salinan identik |

Empat berkas `WEB-Project-02.png`, `-04.png`, `-06.png`, dan `-08.png` tetap
disimpan di `aset-sumber/` sebagai cadangan dan belum dipakai di situs.

## Optimasi WebP (Fase 8)

Turunan WebP dibuat di samping PNG asli; berkas PNG tidak diubah dan tetap
menjadi fallback serta sumber lightbox. Encoder: sharp 0.34.5, `quality: 92`,
`alphaQuality: 100`, `effort: 6`, `smartSubsample: true`. Transparansi A09
dipertahankan. Tidak ada upscaling atau perubahan rasio.

| Kelompok | PNG | WebP | Ukuran |
|---|---|---|---|
| Desain | `images/design/figma-ui.png` | `figma-ui.webp` | 1120 → 110 KB |
| Implementasi | `implementation/hero.png` | `hero.webp` | 345 → 57 KB |
| Implementasi | `screenshot-01/02/03.png` | `screenshot-0N.webp` | 479 → 117 KB |
| Instalasi | `installation/step-01…06.png` | `step-0N.webp` | 701 → 248 KB |
| Tools | `tools/tool-01…05.png` | `tool-0N.webp` | 719 → 190 KB |
| Tools | `tools/reference-01.png` | `reference-01.webp` | 177 → 27 KB |
| Produk | `products/*.png` | `products/*.webp` | 824 → 90 KB |

Total 4.365 KB → 839 KB (19%). Kualitas diperiksa pada ukuran tampil
(324–657 px): selisih piksel tidak terlihat, teks terminal tetap tajam.
Lightbox sengaja memuat PNG asli agar zoom tetap maksimal.

Turunan dapat dibuat ulang dengan `npm run images:webp` (tambahkan `-- --force`
untuk menulis ulang). Skrip tidak pernah mengubah PNG asli dan melewati folder
`brand/` agar logo tetap memakai format asli.

## Pemakaian di antarmuka

| Aset | Lokasi | Catatan lightbox |
|---|---|---|
| A01 | Slide 01 (chip mobile dan kartu logo desktop) | Tanpa lightbox |
| A02 | Overlay Logo dan Filosofi | Gambar tunggal |
| A03 | Overlay Struktur Organisasi | Gambar tunggal |
| A04–A06 | Overlay Produk Perusahaan | Galeri maksimal 3 gambar |
| A07 | Slide 06, lima kartu tools | Gambar tunggal per kartu |
| A08 | Slide 07, enam kartu tahap | Gambar tunggal per kartu |
| A09 | Slide 08, gambar utama | Gambar tunggal |
| A10 | Slide 09, satu gambar utama dan tiga screenshot | Utama terpisah; tiga pendukung menjadi satu galeri |
| A11 | Detail bulan (setelah activity card diisi) | Maksimal 3–5 kegiatan per bulan |
| A12 | Slide 06, slot referensi terminal | Gambar tunggal |

## Catatan kualitas dan batasan

- Semua PNG asli disalin tanpa re-encode pada Fase 6. Pada Fase 8 ditambahkan
  turunan WebP kualitas 92 untuk performa; PNG asli tidak diubah.
- Tidak ada kompresi lossy pada PNG fallback. WebP dipilih browser modern;
  browser lama tetap menerima PNG. Lightbox memakai PNG asli.
- Tidak ada upscaling. Gambar ditampilkan paling besar sekitar 1,2 × lebar
  aslinya agar tetap tajam; lightbox menampilkan ukuran penuh.
- Kedua logo berlatar putih tanpa transparansi. Logo perusahaan dipangkas ruang
  putihnya; logo sekolah ditampilkan di dalam kartu putih agar kotaknya
  terlihat disengaja.
- Resolusi beberapa aset di bawah anjuran `PLAN.md` Bagian 11.4: A01 183 px,
  A03 528 px, A04–A06 ±390–433 px, A08 866 px, A10 ±850 px. Untuk ukuran
  tampil saat ini masih memadai, tetapi penggantian dengan resolusi lebih tinggi
  dianjurkan bila tersedia.
- A11 belum tersedia: seluruh berkas "foto-kegiatan" adalah tangkapan layar
  teknis, bukan foto kegiatan. Placeholder dipertahankan.

## Verifikasi setelah menambah aset

1. Letakkan file pada path di atas.
2. Jalankan:

   ```bash
   php artisan view:clear
   php artisan test
   npm run build
   ```

3. Periksa halaman pada 375, 390, 768, 1024, 1280, 1440, dan 1920 px.
4. Pastikan tidak ada gambar rusak, alt text lengkap, dan placeholder hanya
   tersisa untuk aset yang benar-benar belum ada.
5. Perbarui tabel status di dokumen ini.

## Hasil verifikasi 14 Desember 2026

- `php artisan test`: 29 tes lulus (1880 asersi; 28 tes saat Fase 8).
- axe-core 4.14.1: 0 pelanggaran pada 34 pemindaian (12 slide × 2 viewport,
  overlay profil, overlay bulan, lightbox, dua halaman detail).
- Lighthouse (proxy gzip seperti server produksi): 12 slide mobile
  99–100 performa; aksesibilitas, best-practices, dan SEO 100; LCP 0,8–2,1 s;
  CLS 0. Desktop slide 08: 100.
- `php artisan serve` tanpa gzip/opcache: slide 08 93–96 performa, LCP 2,6–2,7 s.
  Ini keterbatasan server pengembangan, bukan aset; produksi wajib memakai
  gzip/brotli dan opcache.
- Audit render (375–1920 px, landscape mobile): 0 masalah; target sentuh ≥ 44 px.
- WebP terpilih di Chrome dan Edge; `currentSrc` berakhiran `.webp` untuk semua
  aset yang memiliki turunan. Lightbox memuat `design/figma-ui.png`.
