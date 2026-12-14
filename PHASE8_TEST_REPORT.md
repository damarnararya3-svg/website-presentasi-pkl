# Laporan Pengujian Fase 8 — Testing and Optimization

Tanggal: 14 Desember 2026
Cakupan: `PLAN.md` §17.3–17.10, `DESIGN_SYSTEM.md` §12.15 dan §14.

> Catatan Fase 9: satu tes opsional untuk deskripsi konten ditambahkan sehingga
> total menjadi 29 tes (1.880 asersi). Angka 28 tes di bawah adalah hasil saat
> pengujian Fase 8. Sharp untuk skrip perawatan diperbarui ke 0.35.6
> (0 kerentanan `npm audit`); WebP yang ada tetap dibuat dengan 0.34.5.

## Lingkungan

| Komponen | Versi |
|---|---|
| Laravel | 12.77.0 |
| PHP | 8.2.12 (XAMPP, tanpa opcache) |
| Node.js | 26.8.1 |
| Vite / Tailwind | 7 / 4 |
| Chrome / Edge | versi terbaru (headless via CDP) |
| Lighthouse | 13.8.0 |
| axe-core | 4.14.1 |
| sharp | 0.34.5 |

Server uji: `php artisan serve` di `http://127.0.0.1:8000`. Untuk mengukur
kondisi produksi, Lighthouse juga dijalankan melalui proxy gzip lokal
(`http://127.0.0.1:8001`) yang memampatkan HTML/CSS/JS. Selama pengujian
`php artisan optimize` (config, route, view cache) dijalankan agar TTFB turun
dari ±0,9–1,8 s menjadi ±0,45–0,7 s; setelah pengujian cache dibersihkan agar
pengembangan kembali normal. Produksi wajib menjalankan `php artisan optimize`.

## Ringkasan hasil

| Area | Hasil |
|---|---|
| Unit/feature test | 28 lulus, 1.874 asersi |
| axe-core | 0 pelanggaran / 34 pemindaian |
| Kontras WCAG | 0 temuan (12 slide × 2 viewport + overlay) |
| Heading & alt | 0 lompatan heading, 0 gambar tanpa alt |
| Keyboard & focus trap | Lulus (overlay, lightbox, drawer, Esc, focus kembali) |
| Reduced motion | Lulus (transisi ≈0 s, tanpa kelas animasi) |
| Reflow 320 px | 0 overflow horizontal |
| Target sentuh | Semua ≥ 44 × 44 px |
| Responsif 375–1920 + landscape | 0 masalah |
| Lighthouse mobile (gzip) | 99–100 performa, 100 a11y/BP/SEO |
| Lighthouse mobile (server langsung) | 95–97 performa |
| Lighthouse desktop | 100 |
| CLS | 0 di semua slide |

## 1. Tes otomatis

`php artisan test` → **28 passed (1.874 assertions)**.

Perubahan yang menyertai perbaikan:

- `tests/Feature/PresentationAssetTest.php` menyesuaikan `loading` aset
  prioritas menjadi `eager` + `fetchpriority="high"` dan memeriksa
  `<source type="image/webp">`.

## 2. Aksesibilitas

Alat: axe-core 4.14.1 (WCAG 2.0/2.1 A/AA + best-practice) melalui CDP, ditambah
pemeriksaan manual berbasis geometri dan Accessibility Tree.

Cakupan 34 pemindaian: 12 slide × 2 viewport (1440 × 900 dan 390 × 844), overlay
profil (`?slide=4&detail=produk`), overlay bulan (`?slide=5&bulan=juli`),
lightbox, serta dua halaman detail mandiri.

Temuan dan perbaikan:

| Temuan | Tingkat | Perbaikan |
|---|---|---|
| Toolbar di luar landmark | Moderate | Dibungkus `section.presentation-controls` berlabel |
| Dua landmark `contentinfo` saat overlay terbuka | Moderate | Pembungkus memakai `section`, bukan `footer` |
| `label-content-name-mismatch` pada 12 thumbnail | Serious | Label kini memuat teks terlihat, mis. "01 Cover — buka slide 1" |
| `label-content-name-mismatch` pada 4 CTA profil | Serious | `aria-label` dihapus; nama diambil dari isi kartu |
| `role="listitem"` pada `<article>` | Minor | Diganti `<div role="listitem">` |
| Region scroll overlay bulan tidak fokusable | Moderate | `tabindex="0"` pada isi overlay |
| Urutan heading h1 → h3 di halaman detail | Minor | h3 → h2, h4 → h3 |
| Tombol tutup drawer tampil di desktop | Minor | Disembunyikan khusus desktop |

Verifikasi akhir:

- Kontras teks: **0 temuan** (ambang 4,5:1 teks normal, 3:1 teks besar).
- `lang="id"`, satu H1 per slide, alt lengkap, kontrol bernama.
- Urutan Tab: skip link → sidebar → thumbnail → konten; slide nonaktif
  (`hidden`) tidak dapat difokuskan (0 elemen ter-render).
- Focus visible: outline 2 px `#7F1D1D` (skip link memakai ring).
- Focus trap overlay/lightbox/drawer: Tab dan Shift+Tab tetap di dalam dialog;
  Esc menutup; fokus kembali ke pemicu; scroll body terkunci.
- Live region mengumumkan "Slide 2 dari 12: Latar Belakang.".
- `prefers-reduced-motion: reduce`: durasi transisi ≈0 s, tidak ada kelas
  `slide-enter/exit`.
- Reflow 320 px: 0 overflow di 12 slide; setara uji zoom 200%.

## 3. Performa

### Optimasi gambar

Turunan WebP kualitas 92 (alpha 100, effort 6) dibuat untuk 20 berkas PNG;
PNG asli tidak diubah dan tetap menjadi fallback + sumber lightbox. Detail di
`ASSET_REGISTER.md`.

| Kelompok | Sebelum | Sesudah |
|---|---|---|
| Figma (A09) | 1.120 KB | 110 KB |
| Implementasi (A10) | 824 KB | 174 KB |
| Instalasi (A08) | 701 KB | 248 KB |
| Tools (A07/A12) | 896 KB | 217 KB |
| Produk (A04–A06) | 824 KB | 90 KB |
| **Total** | **4.365 KB** | **839 KB (19%)** |

Aset LCP diberi `loading="eager"` + `fetchpriority="high"`: logo cover, gambar
Figma, hero implementasi, kartu tools pertama, dan tahap instalasi pertama.
Aset lain tetap `loading="lazy"`. Semua wadah memakai `aspect-ratio`, sehingga
CLS = 0.

### Lighthouse — mobile 390 px (proxy gzip)

| Slide | Performa | A11y | BP | SEO | LCP | TBT | CLS |
|---|---|---|---|---|---|---|---|
| 01 | 100 | 100 | 100 | 100 | 0,8 s | 20 ms | 0 |
| 02 | 100 | 100 | 100 | 100 | 0,8 s | 40 ms | 0 |
| 03 | 100 | 100 | 100 | 100 | 0,8 s | 60 ms | 0 |
| 04 | 99 | 100 | 100 | 100 | 0,8 s | 100 ms | 0 |
| 05 | 100 | 100 | 100 | 100 | 0,8 s | 70 ms | 0 |
| 06 | 100 | 100 | 100 | 100 | 1,7 s | 10 ms | 0 |
| 07 | 99 | 100 | 100 | 100 | 2,1 s | 20 ms | 0 |
| 08 | 99 | 100 | 100 | 100 | 2,0 s | 60 ms | 0 |
| 09 | 99 | 100 | 100 | 100 | 1,9 s | 90 ms | 0 |
| 10 | 100 | 100 | 100 | 100 | 0,8 s | 50 ms | 0 |
| 11 | 100 | 100 | 100 | 100 | 0,8 s | 20 ms | 0 |
| 12 | 100 | 100 | 100 | 100 | 0,8 s | 0 ms | 0 |

Desktop 1440 px slide 08: performa/a11y/BP/SEO **100**, LCP 0,6 s, CLS 0.

Tanpa proxy gzip (`artisan serve` apa adanya): slide 06–09 = 95–97 performa,
LCP 2,4–2,9 s. Selisih ini berasal dari HTML/CSS yang tidak dimampatkan dan
tidak adanya opcache di server pengembangan.

Target `PLAN.md`: LCP < 2,5 s, CLS < 0,1, INP < 200 ms. LCP dan CLS terpenuhi
pada kondisi server produksi (gzip). INP belum diukur dengan input pengguna
nyata; TBT final ≤ 100 ms sebagai proksi.

## 4. Visual dan responsif

Audit ulang Phase 7 (84 kombinasi slide × lebar 375/390/768/1024/1280/1440/1920,
landscape 844 × 390 dan 667 × 375, toolbar, drawer, overlay, lightbox, halaman
detail): **0 masalah**.

- Tidak ada horizontal scroll pada 375 px maupun 320 px.
- Canvas tidak melebar berlebihan pada 1920 px.
- Toolbar, overlay, dan lightbox tetap dalam viewport.
- Semua target interaktif ≥ 44 × 44 px.
- Rasio gambar tidak berubah; tidak ada gambar terdistorsi.
- Tidak ada permintaan gambar yang gagal.

## 5. Cross-browser

| Browser | Status | Catatan |
|---|---|---|
| Chrome terbaru | Lulus | Uji penuh (CDP) |
| Edge terbaru | Lulus | 12 slide, 17/17 gambar berturunan memakai WebP, keyboard, trap, reduced motion, 0 overflow |
| Firefox | Tidak tersedia | Tidak dapat diuji di lingkungan ini |
| Safari / iOS Safari | Tidak tersedia | Tidak dapat diuji |
| Chrome Android | Terbatas | Hanya emulasi viewport mobile |
| iOS Chrome | Terbatas | Mesin WebKit tidak tersedia |

Fitur modern yang dipakai: `<picture>` + WebP (fallback PNG), `aspect-ratio`,
`dvh`, `inert`, `matchMedia`. Browser lama tetap mendapat PNG dan layout dasar.
Pengujian Firefox/Safari disarankan sebelum publikasi. Tiga aset kecil sengaja
tanpa turunan WebP: `school-logo.jpg` (12 KB), `company-logo.png` (21 KB), dan
`organization-structure.jpg` (23 KB).

## 6. Checklist konten (`PLAN.md` §17.4)

| Butir | Hasil |
|---|---|
| Judul dan identitas presenter | ✅ I Gusti Ngurah Damar Datta Nararya |
| NIS 7493 | ✅ |
| Nama sekolah dan perusahaan | ✅ SMK TI Bali Global Denpasar; PT. Indo Apps Solusindo |
| Periode Juli–Desember | ✅ |
| Latar belakang tidak berubah makna | ✅ |
| Sejarah tanpa tahun/fakta tambahan | ✅ 6 peristiwa sesuai sumber |
| Visi dan enam misi | ✅ 6 misi |
| Enam makna logo | ✅ 6 poin |
| Sepuluh peran; deskripsi TBD | ✅ 10 peran, "Deskripsi tugas: TBD" |
| Tiga produk dan jenisnya | ✅ BUMDES, Cafe Fratello, SMK Jaya Berdikari |
| Tidak ada kegiatan bulanan dikarang | ✅ 6 bulan, 0 kegiatan; placeholder + "Data belum tersedia" |
| Tidak ada tools/instalasi dikarang | ✅ nama tool dari tangkapan layar; judul tahap tetap TBD |
| Slide 08 satu gambar utama | ✅ |
| Pembelajaran teknis/nonteknis | ✅ 6 teknis + 5 nonteknis |
| Kesimpulan dan saran | ✅ 3 kesimpulan + 5 saran |
| Penutup sopan | ✅ |
| Tanpa label BAB | ✅ regex `BAB [IVX0-9]` tidak ditemukan |
| Placeholder jelas | ✅ A11 dan judul tahap ditandai "belum tersedia"/TBD |

## 7. Checklist interaksi (`PLAN.md` §17.3)

| Butir | Hasil |
|---|---|
| Next/previous semua slide | ✅ |
| Nonaktif di slide pertama/terakhir | ✅ `aria-disabled` + `tabindex="-1"` |
| Thumbnail membuka slide benar | ✅ |
| Thumbnail aktif sesuai slide | ✅ |
| Arrow Left/Right, Home/End | ✅ |
| Progress akurat | ✅ 8,33% di slide 1, 100% di slide 12 |
| Fullscreen | ⚠️ API tersedia; headless menolak gesture (uji manual) |
| Empat CTA membuka detail benar | ✅ |
| Tutup dengan tombol/Esc/back | ✅ |
| Fokus kembali ke pemicu | ✅ |
| Enam bulan dapat dibuka | ✅ |
| Empty state bulan | ✅ |
| Navigasi bulan sebelumnya/berikutnya | ✅ URL `bulan=agustus` |
| Lightbox gambar benar | ✅ |
| Lightbox tutup, fokus kembali | ✅ |
| URL detail langsung | ✅ |
| Back/forward menjaga state | ✅ |
| Tanpa auto-advance | ✅ 2,6 s diam |

## 8. Klasifikasi bug

| Severity | Jumlah | Status |
|---|---|---|
| Critical | 0 | — |
| Major | 0 terbuka | 4 temuan aksesibilitas serius/mayor diperbaiki |
| Minor | 0 terbuka | 4 temuan minor diperbaiki |
| Enhancement | — | WebP, priority LCP, landmark toolbar |

Tidak ada bug Critical/Major yang terbuka. Exit criteria §17.10 terpenuhi,
kecuali pengujian screen reader dan browser non-Chromium yang tidak tersedia
di lingkungan ini.

## 9. Batasan dan tindak lanjut

1. Firefox, Safari, iOS Safari, dan screen reader tidak tersedia; hasilnya
   harus diverifikasi manual sebelum publikasi.
2. Produksi wajib mengaktifkan gzip/brotli + opcache, lalu jalankan
   `php artisan optimize`. Tanpa itu LCP mobile turun ke 2,4–2,9 s.
3. Lightbox memuat PNG asli; saat dibuka pengguna mengunduh berkas penuh
   (A09 ±1,1 MB). Ini disengaja untuk kualitas zoom.
4. A11 (foto kegiatan) tetap belum tersedia; placeholder dipertahankan dan
   tidak diisi data karangan.
5. Judul tahap instalasi (slide 07) tetap TBD.
