# DESIGN SYSTEM — Website Presentasi Laporan PKL

## Document Control

| Atribut | Keterangan |
|---|---|
| Nama dokumen | `DESIGN_SYSTEM.md` |
| Versi | 1.0 — sistem visual dan antarmuka |
| Tanggal penyusunan | 13 Desember 2026 |
| Status | Aktif; menjadi acuan visual dan implementasi. Aset serta konten mengikuti status pada `PLAN.md` |
| Pemilik proyek | I Gusti Ngurah Damar Datta Nararya |
| NIS | 7493 |
| Sekolah | SMK TI Bali Global Denpasar |
| Tempat PKL | PT. Indo Apps Solusindo |
| Periode PKL | Juli–Desember (6 bulan) |
| Design direction | **Elegant Editorial × Modern Professional** |
| Sumber instruksi desain | `DESIGN_SYSTEM_MASTER_PROMPT.md` |
| Sumber kebutuhan produk | `PLAN.md` |
| Referensi kualitas | Skill `frontend-design`, `ui-ux-pro-max`, `tailwind-patterns`, dan `ui-a11y` |
| Cakupan | Sistem warna, tipografi, spacing, grid, layout, arsitektur slide, komponen, bentuk, efek, ikonografi, imagery, motion, responsivitas, aksesibilitas, token, dan handoff |
| Di luar cakupan | Coding website, pembuatan aset, penulisan ulang konten laporan, dan perubahan `PLAN.md` |

### Hubungan dengan `PLAN.md`

`PLAN.md` adalah **single source of truth untuk kebutuhan produk dan konten**: 12 slide, empat CTA profil perusahaan, timeline enam bulan, card collage, placeholder, dan seluruh aturan akurasi materi.

`DESIGN_SYSTEM.md` adalah **single source of truth untuk keputusan visual dan antarmuka**: warna, tipografi, spacing, layout, komponen, efek, motion, responsif, dan aksesibilitas.

Keduanya saling melengkapi:

| Kebutuhan di `PLAN.md` | Dijawab di `DESIGN_SYSTEM.md` |
|---|---|
| Presentation shell, sidebar, toolbar | Bagian 8 dan 10 |
| 12 slide dengan karakter berbeda | Bagian 9 |
| Empat CTA profil perusahaan | Bagian 10.3 |
| Timeline enam bulan | Bagian 10.3 |
| Card collage Slide 06, 07, 09 | Bagian 10.3.7 dan 12.9 |
| Overlay detail dan lightbox | Bagian 10.4 |
| Placeholder aset | Bagian 12.11 |
| Responsif 375–1920px | Bagian 14 |
| WCAG 2.2 AA | Bagian 15 |
| Implementasi Laravel + Blade + Tailwind v4 | Bagian 16 dan 17 |

Jika terjadi konflik antara kebutuhan produk dan keputusan visual, urutan penyelesaiannya:

1. `PLAN.md` untuk kebenaran konten, struktur, dan perilaku produk.
2. `DESIGN_SYSTEM_MASTER_PROMPT.md` untuk arah visual utama.
3. `DESIGN_SYSTEM.md` untuk penerapan visual yang sudah diturunkan.
4. Keputusan baru harus dicatat sebagai perubahan versi, bukan disisipkan diam-diam.

### Penyelesaian Konflik D01

`PLAN.md` mencatat **D01**: perbedaan antara arah Burgundy–Rose pada `DESIGN_SYSTEM_MASTER_PROMPT.md` dan deskripsi Figma biru pada Slide 08.

Keputusan dokumen ini:

- **Arah visual final adalah Burgundy–Rose** sesuai master prompt desain.
- Gambar Figma pada Slide 08 adalah **bukti konten**, bukan token antarmuka. Warna biru di dalam gambar tidak diwarnai ulang dan tidak dianggap bagian dari color system.
- Seluruh bingkai, label, tombol, dan panel di sekitar gambar tetap memakai palet Burgundy–Rose.
- Jika pemilik proyek ingin antarmuka website mengikuti palet biru Figma, itu adalah **perubahan arah visual baru** yang harus melalui change request dan versi dokumen baru.

`PLAN.md` tidak diubah oleh keputusan ini.

### Cara Menggunakan Dokumen

| Peran | Cara menggunakan |
|---|---|
| Desainer | Gunakan Bagian 3–13 sebagai acuan Figma; jangan membuat komponen di luar spesifikasi tanpa change request |
| Developer | Gunakan Bagian 16–17 untuk token, class, struktur, dan handoff; jangan menulis hex/ukuran mentah |
| QA | Gunakan Bagian 14–15 dan 20 untuk menguji responsif, aksesibilitas, dan konsistensi |
| Pemilik proyek | Gunakan Bagian 18–19 untuk menilai apakah hasil desain masih sesuai arah |

### Konvensi Dokumen

- **Wajib** berarti tidak boleh dilanggar tanpa change request.
- **Sebaiknya** berarti rekomendasi kuat; penyimpangan harus dicatat.
- **Boleh** berarti opsional dan tidak mengubah identitas visual.
- `TBD` berarti belum dapat ditentukan dan tidak boleh diisi dengan asumsi.
- Semua ukuran memakai `px`, `rem`, `em`, `vw`, `dvh`, atau `ms` secara eksplisit.
- Semua warna memiliki nama, token, dan fungsi.
- Penamaan token menggunakan huruf kecil dan tanda hubung.

### Riwayat Perubahan

| Versi | Tanggal | Perubahan | Status |
|---|---|---|---|
| 1.0 | 13 Desember 2026 | Penyusunan awal design system lengkap | Aktif |

---

## 1. Document Overview

### 1.1 Tujuan

Dokumen ini menetapkan identitas visual dan aturan antarmuka Website Presentasi Laporan PKL agar:

1. Seluruh slide terasa sebagai satu presentasi yang utuh, bukan kumpulan halaman terpisah.
2. Warna, tipografi, spacing, dan komponen konsisten dari Slide 01 sampai Slide 12.
3. Presentasi terasa elegan, editorial, modern, dan profesional tanpa mengalahkan isi laporan.
4. Developer dapat mengimplementasikan desain tanpa menebak nilai visual.
5. Aksesibilitas dan responsivitas menjadi bagian dari sistem, bukan tambahan di akhir.
6. Perubahan desain di masa depan memiliki prosedur dan tidak menimbulkan inkonsistensi.

### 1.2 Ruang Lingkup

**Termasuk:**

- Color system dan aturan kontras.
- Typography system dan hierarki editorial.
- Spacing, grid, container, dan layout presentasi.
- Arsitektur visual 12 slide.
- Spesifikasi komponen navigasi, konten, interaktif, dan feedback.
- Shape, border, shadow, elevation, dan gradient.
- Ikonografi, fotografi, screenshot, logo, dan placeholder.
- Motion dan micro-interaction.
- Responsif desktop, tablet, dan mobile.
- Aksesibilitas WCAG 2.2 AA.
- Design tokens dan developer handoff.
- Aturan konsistensi, do/don't, checklist, dan future extension.

**Tidak termasuk:**

- Penulisan ulang materi laporan.
- Pembuatan logo, foto, screenshot, atau aset dokumentasi.
- Coding website.
- Penambahan slide atau fitur baru.
- Perubahan `PLAN.md`.
- Sistem admin, autentikasi, atau basis data.

### 1.3 Hierarki Sumber

| Prioritas | Sumber | Peran |
|---:|---|---|
| 1 | `DESIGN_SYSTEM_MASTER_PROMPT.md` | Arah visual utama yang tidak boleh diubah |
| 2 | `PLAN.md` | Kebutuhan produk, struktur, konten, dan perilaku |
| 3 | Materi laporan dari pemilik proyek | Kebenaran isi dan bukti |
| 4 | `DESIGN_SYSTEM.md` | Penerapan visual yang diturunkan |
| 5 | Aset resmi yang diberikan | Logo, foto, screenshot, dan dokumen |

### 1.4 Prinsip Dokumentasi

- **Spesifik:** setiap nilai dapat diterapkan.
- **Konsisten:** tidak ada dua token dengan fungsi sama.
- **Terukur:** warna memakai HEX, ukuran memakai satuan jelas.
- **Tidak mengarang:** identitas, aset, dan data yang belum ada ditandai `TBD`.
- **Dapat diuji:** setiap aturan memiliki cara verifikasi.
- **Hemat:** tidak menambah komponen atau efek tanpa fungsi.

### 1.5 Batasan Visual

- Palet utama terbatas pada enam warna Burgundy–Rose.
- Dua typeface: DM Sans dan Lora.
- Layout berbasis slide dengan sidebar thumbnail.
- Efek lembut; tidak ada gradient mencolok, 3D, atau animasi berlebihan.
- Konten selalu lebih dominan daripada dekorasi.
- Semua komponen harus memiliki state dan perilaku responsif.
- Semua gambar harus autentik atau placeholder yang jujur.

---

## 2. Design Philosophy

### 2.1 Design Thesis

> **Laporan yang dibaca seperti majalah, dinavigasi seperti presentasi.**

Website ini bukan laporan PDF yang dipindahkan ke browser. Ia adalah **editorial slide deck**: setiap slide memiliki satu gagasan, satu hierarki, dan satu bukti visual. Pengguna merasakan ketenangan saat membaca, kewibawaan saat presentasi, dan kejelasan saat mencari detail.

### 2.2 Kesan Tiga Detik Pertama

Dalam tiga detik pertama, pengguna harus merasakan:

| Kesan | Ekspresi visual |
|---|---|
| Tenang | Rose White dominan, ruang kosong cukup, tidak ada elemen berteriak |
| Berwibawa | Burgundy pada judul dan garis editorial |
| Cerdas | Lora untuk pernyataan besar, DM Sans untuk keterbacaan |
| Hangat | Blush Pink dan Coral sebagai aksen lembut, bukan warna korporat dingin |
| Terstruktur | Grid editorial, folio slide, sidebar thumbnail yang rapi |

### 2.3 Differentiation Anchor

**Burgundy Spine** — identitas visual yang harus tetap dikenali meskipun logo dihilangkan:

1. Garis vertikal atau horizontal tipis Burgundy yang menjadi “tulang” komposisi.
2. Judul Lora besar dengan tracking rapat dan warna Burgundy.
3. Rail thumbnail Blush Pink di sisi kiri dengan preview slide yang nyata.
4. Folio slide kecil di sudut kanan bawah: nomor, total slide, dan label singkat.
5. Kombinasi permukaan Rose White–Blush yang lembut, bukan putih datar.

Jika salah satu elemen ini hilang, presentasi masih terbaca, tetapi kehilangan karakter. Jika semua elemen ini dipakai berlebihan, presentasi menjadi teater, bukan laporan.

### 2.4 Target Emosional

| Dimensi | Target | Hindari |
|---|---|---|
| Nada | Profesional, hangat, reflektif | Kaku, dingin, birokratis |
| Kepadatan | Cukup lapang, fokus | Padat, penuh kotak, sesak |
| Kecepatan | Tenang, terkendali | Terburu-buru, animasi berlebihan |
| Kewibawaan | Percaya diri, tidak defensif | Arogan, berlebihan |
| Keterbacaan | Jelas dari proyektor dan ponsel | Teks kecil, kontras rendah |

### 2.5 Bukan Apa

- Bukan landing page pemasaran.
- Bukan dashboard analitik.
- Bukan template presentasi startup dengan gradient ungu-biru.
- Bukan dokumen laporan yang dipecah menjadi paragraf panjang.
- Bukan galeri foto tanpa konteks.
- Bukan portofolio yang menempatkan UI di atas isi.

### 2.6 Ketegangan Desain dan Resolusinya

| Ketegangan | Risiko | Resolusi |
|---|---|---|
| Editorial vs presentasi | Terlalu banyak teks seperti majalah | Satu pesan per slide; detail dipindah ke overlay |
| Elegan vs profesional | Terlalu dekoratif atau terlalu dingin | Burgundy–Rose dengan tipografi tegas dan ruang kosong |
| Padat vs lapang | Informasi hilang atau slide terlalu kosong | Grid asimetris; kepadatan terkontrol per slide |
| Foto vs UI | UI mengalahkan bukti | Foto dan screenshot menjadi fokus; UI hanya bingkai |
| Konsisten vs bervariasi | Semua slide terasa sama | Variasi komposisi dalam satu sistem grid |
| Motion vs kecepatan | Animasi memperlambat navigasi | Durasi pendek, transform/opacity, reduced motion |

### 2.7 Kriteria Keberhasilan Visual

- Pengguna dapat mengenali slide aktif dalam satu pandangan.
- Judul slide terbaca dari jarak proyektor.
- Tidak ada slide yang terasa “penuh” atau “kosong tanpa alasan”.
- Warna Burgundy terasa sebagai identitas, bukan sekadar aksen.
- Foto dokumentasi dan screenshot menjadi bukti utama.
- Semua komponen terasa berasal dari keluarga yang sama.
- Presentasi tetap nyaman di ponsel tanpa kehilangan hierarki.

---

## 3. Design Direction

### 3.1 Nama Arah

**Elegant Editorial × Modern Professional**

Arah ini menggabungkan:

- **Elegant Editorial:** tipografi ekspresif, komposisi asimetris, ritme baca majalah, dan ruang kosong yang disengaja.
- **Modern Professional:** antarmuka presentasi yang bersih, navigasi jelas, komponen fungsional, dan konsistensi sistem.

### 3.2 Kata Kunci Visual

| Kata kunci | Arti dalam sistem | Ekspresi |
|---|---|---|
| Elegant | Halus, tidak berlebihan, memiliki bobot | Burgundy, Lora, border tipis, shadow lembut |
| Sophisticated | Matang, tidak kekanak-kanakan | Palet terbatas, komposisi asimetris, detail kecil |
| Modern | Relevan, bersih, terukur | Grid, DM Sans, komponen konsisten |
| Professional | Dapat dipercaya untuk presentasi formal | Kontras tinggi, navigasi jelas, tanpa gimmick |
| Editorial | Terasa seperti majalah/laporan tahunan | Judul besar, pull quote, caption, folio |
| Intellectual | Mendukung materi yang serius | Hierarki kuat, whitespace, tipografi Lora |
| Refined | Setiap elemen punya alasan | Tidak ada ornamen tanpa fungsi |
| Contemporary | Tidak terasa seperti template lama | Layout asimetris, micro-interaction halus |

### 3.3 Karakter Visual

1. **Tipografi sebagai arsitektur.** Judul besar dan tegas; body tenang dan mudah dibaca.
2. **Warna hangat yang berwibawa.** Burgundy menjadi suara; Rose White memberi napas.
3. **Permukaan lembut.** Blush Pink menjadi bidang, bukan aksen yang berteriak.
4. **Garis tipis.** Border dan separator 1px; garis tebal hanya untuk penekanan.
5. **Ruang kosong aktif.** Whitespace adalah bagian komposisi, bukan sisa.
6. **Foto sebagai bukti.** Gambar dokumenter ditempatkan dengan caption dan konteks.
7. **Motion yang tenang.** Transisi pendek, tidak menghalangi navigasi.

### 3.4 Referensi Konseptual

Referensi berikut bersifat **konseptual**, bukan untuk ditiru mentah:

- Majalah editorial dan laporan tahunan institusi.
- Katalog museum dengan tipografi serif dan caption rapi.
- Presentasi akademik yang bersih dan terstruktur.
- Antarmuka aplikasi presentasi modern dengan panel navigasi.
- Sistem wayfinding yang menggunakan nomor, label, dan posisi.

Yang diambil adalah **prinsip**: hierarki, ritme, kontras, dan ketenangan. Bukan layout, logo, atau aset milik pihak lain.

### 3.5 Anti-Direction

Hindari:

- Gradient ungu-biru atau neon.
- Glassmorphism pada kartu konten.
- Bayangan gelap dan tebal.
- Sudut sangat membulat pada semua elemen.
- Emoji sebagai ikon antarmuka.
- Animasi bounce, parallax, atau auto-play.
- Card di dalam card di dalam card.
- Teks abu-abu terang di atas Blush Pink.
- Foto stok generik yang terlihat seperti dokumentasi palsu.
- Layout yang selalu 50:50 dan simetris.

### 3.6 Guardrail Arah Visual

| Guardrail | Aturan |
|---|---|
| Palet | Hanya Burgundy–Rose + semantic colors |
| Font | Hanya DM Sans dan Lora |
| Radius | 4–24px; pill hanya untuk badge/toolbar |
| Shadow | Lembut, tidak hitam pekat |
| Gradient | Minimal, dua stop, tidak pada teks |
| Motion | 120–320ms; reduced motion wajib |
| Gambar | Autentik atau placeholder jujur |
| Dekorasi | Harus memiliki fungsi atau dihapus |

---

## 4. Design Principles

| # | Prinsip | Artinya | Implikasi implementasi |
|---:|---|---|---|
| 1 | **Content First** | Materi laporan adalah bintang utama | UI tidak boleh lebih menonjol daripada teks/foto; dekorasi minimal |
| 2 | **Editorial Hierarchy** | Setiap slide punya urutan baca yang jelas | Overline → judul → lead → body → bukti → folio |
| 3 | **Controlled Asymmetry** | Komposisi tidak monoton, tetapi tetap teratur | Gunakan split 7/5, 8/4, 5/7; jangan acak |
| 4 | **Warm Authority** | Berwibawa tanpa dingin | Burgundy untuk judul, Rose White untuk ruang, Coral untuk aksen |
| 5 | **Quiet Surfaces** | Permukaan tidak bersaing dengan isi | Blush dan Rose White; shadow tipis; tanpa tekstur ramai |
| 6 | **One Voice, One Clarity** | Lora untuk pernyataan, DM Sans untuk informasi | Lora selektif; DM Sans untuk semua UI dan body |
| 7 | **Evidence Over Decoration** | Foto dan screenshot adalah bukti | Prioritaskan dokumentasi autentik; placeholder jujur |
| 8 | **Purposeful Motion** | Gerak membantu orientasi | Transisi pendek, hanya transform/opacity |
| 9 | **Accessible by Default** | Aksesibilitas bukan lapisan akhir | Kontras, fokus, keyboard, dan target sentuh sejak awal |
| 10 | **Honest Placeholders** | Jangan mengarang aset | Placeholder berlabel, rasio sesuai, mudah diganti |
| 11 | **Consistency Before Novelty** | Sistem menang atas ide spontan | Komponen dan token yang sama di semua slide |
| 12 | **Calm Density** | Padat boleh, sesak tidak | Maksimal satu gagasan utama per slide; detail ke overlay |

### 4.1 Penerapan Prinsip pada Slide

| Slide | Prinsip dominan | Penerapan |
|---:|---|---|
| 01 | Warm Authority | Judul Lora besar, Burgundy, ruang kosong |
| 02 | Editorial Hierarchy | Empat blok narasi dengan pull quote |
| 03 | Controlled Asymmetry | Timeline horizontal dengan kartu bergantian |
| 04 | Content First | Empat CTA jelas, bukan dekorasi |
| 05 | Evidence Over Decoration | Timeline + foto kegiatan |
| 06 | Calm Density | Collage tools dengan rotasi ringan |
| 07 | Editorial Hierarchy | Process rail berurutan |
| 08 | Evidence Over Decoration | Satu gambar Figma dominan |
| 09 | Evidence Over Decoration | Screenshot implementasi |
| 10 | Quiet Surfaces | Dua kategori pembelajaran yang bersih |
| 11 | Warm Authority | Pernyataan kesimpulan + dua kartu saran |
| 12 | Calm Density | Ruang kosong dan ajakan diskusi |

---

## 5. Color System

### 5.1 Palet Utama

| Nama | Hex | Token primitif | Peran | Porsi maksimal per slide |
|---|---|---|---|---:|
| Deep Burgundy | `#7F1D1D` | `--color-burgundy` | Primary, heading, identitas | 15% |
| Crimson Red | `#DC2626` | `--color-crimson` | Accent, active, fokus | 5% |
| Coral Red | `#F87171` | `--color-coral` | Secondary, aksen grafis | 5% |
| Soft Rose | `#FCA5A5` | `--color-soft-rose` | Supporting, border kuat, dekorasi | 8% |
| Blush Pink | `#FEE2E2` | `--color-blush` | Surface, border, panel | 30% |
| Rose White | `#FFF5F5` | `--color-rose-white` | Background utama, teks inverse | 60% |

**Prinsip porsi warna:** Rose White mendominasi, Blush membentuk bidang, Burgundy memberi otoritas, Crimson/Coral hanya aksen. Jangan membalik proporsi hingga Burgundy memenuhi layar.

### 5.2 Arsitektur Token Warna

```text
Primitive
  --color-burgundy: #7F1D1D
  --color-crimson: #DC2626
  --color-coral: #F87171
  --color-soft-rose: #FCA5A5
  --color-blush: #FEE2E2
  --color-rose-white: #FFF5F5

Semantic
  --color-primary:   var(--color-burgundy)
  --color-accent:    var(--color-crimson)
  --color-background:var(--color-rose-white)
  --color-surface:   var(--color-blush)
  --color-heading:   var(--color-burgundy)
  --color-body:      #292524
  --color-muted:     #78716C
  --color-border:    var(--color-blush)

Component
  --button-primary-bg: var(--color-primary)
  --thumbnail-active-border: var(--color-primary)
  --timeline-active-fill: var(--color-primary)
```

**Aturan:** komponen tidak boleh memakai hex mentah. Komponen memakai token semantic atau component. Token primitif hanya dipakai untuk membangun token semantic.

### 5.3 Warna Turunan

Turunan berikut hanya digunakan untuk state, kontras, atau permukaan. Bukan warna brand baru.

| Nama | Hex | Token | Fungsi | Alasan |
|---|---|---|---|---|
| Burgundy Hover | `#991B1B` | `--color-primary-hover` | Hover tombol primary | Membedakan state tanpa mengubah hue |
| Burgundy Active | `#6F1717` | `--color-primary-active` | Tekan tombol primary | Feedback tekan yang lebih dalam |
| Muted Strong | `#57534E` | `--color-muted-strong` | Teks sekunder kecil | Memenuhi kontras AA pada Blush |
| Surface Soft | `#FEF0F0` | `--color-surface-soft` | Kartu default | Blush yang dilembutkan agar tidak dominan |
| Success Strong | `#15803D` | `--color-success-strong` | Teks success | Base success gagal kontras untuk teks kecil |
| Warning Strong | `#B45309` | `--color-warning-strong` | Teks warning | Base warning gagal kontras untuk teks kecil |
| Error Strong | `#B91C1C` | `--color-error-strong` | Teks error | Base error marginal pada Rose White |
| Info Strong | `#1D4ED8` | `--color-info-strong` | Teks info pada surface | Kontras lebih aman pada Blush |
| Scrim | `rgba(41,37,36,0.52)` | `--color-scrim` | Backdrop overlay | Meredupkan presentasi tanpa hitam pekat |
| Scrim Strong | `rgba(41,37,36,0.92)` | `--color-scrim-strong` | Backdrop lightbox | Fokus penuh pada gambar |
| Divider | `rgba(254,226,226,0.8)` | `--color-divider` | Garis pemisah halus | Pemisah tanpa garis keras |

### 5.4 Warna Teks

| Token | Hex | Penggunaan | Kontras minimum |
|---|---|---|---|
| `--color-heading` | `#7F1D1D` | Judul, heading, label aktif | 4.5:1 |
| `--color-body` | `#292524` | Paragraf, isi kartu, deskripsi | 4.5:1 |
| `--color-muted` | `#78716C` | Teks pendukung **besar** (≥24px atau ≥18.66px bold) | 3:1 untuk teks besar |
| `--color-muted-strong` | `#57534E` | Metadata, caption, teks kecil | 4.5:1 |
| `--color-inverse` | `#FFF5F5` | Teks di atas Burgundy/ gelap | 4.5:1 |

**Aturan penting:** `--color-muted` hanya 4.48:1 pada Rose White dan 3.93:1 pada Blush. Jangan memakainya untuk teks kecil. Untuk teks kecil, selalu gunakan `--color-muted-strong`.

### 5.5 Border dan Separator

| Token | Nilai | Penggunaan |
|---|---|---|
| `--color-border` | `#FEE2E2` | Border default kartu, thumbnail, toolbar |
| `--color-border-strong` | `#FCA5A5` | Hover, selected, fokus dekoratif |
| `--color-divider` | `rgba(254,226,226,0.8)` | Separator tipis antarblok |
| `--color-border-inverse` | `rgba(255,245,245,0.24)` | Border di atas Burgundy |
| `--border-width` | `1px` | Garis standar |
| `--border-width-strong` | `2px` | Selected, active, penekanan |

### 5.6 Warna Semantik

| Semantic | Base | Strong (teks) | Surface (10–12%) | Penggunaan |
|---|---|---|---|---|
| Success | `#16A34A` | `#15803D` | `color-mix(in srgb, #16A34A 10%, #FFF5F5)` | Konfirmasi, status selesai |
| Warning | `#D97706` | `#B45309` | `color-mix(in srgb, #D97706 10%, #FFF5F5)` | Peringatan, data belum lengkap |
| Error / Danger | `#DC2626` | `#B91C1C` | `color-mix(in srgb, #DC2626 10%, #FFF5F5)` | Kesalahan, tindakan destruktif |
| Info | `#2563EB` | `#1D4ED8` | `color-mix(in srgb, #2563EB 10%, #FFF5F5)` | Informasi, bantuan |

**Aturan:** base semantic hanya untuk ikon, border, atau teks besar. Teks kecil memakai strong. Surface semantic dibuat dengan `color-mix`, bukan hex baru.

### 5.7 Matriks Kontras

Diukur terhadap latar yang digunakan. Rasio dibulatkan dua desimal.

| Teks | Latar | Rasio | Status | Penggunaan yang diizinkan |
|---|---|---:|---|---|
| `#7F1D1D` | `#FFF5F5` | 9.37:1 | Lulus AA/AAA | Heading, body besar |
| `#292524` | `#FFF5F5` | 14.18:1 | Lulus AAA | Body, paragraf |
| `#78716C` | `#FFF5F5` | 4.48:1 | Marginal | Hanya teks besar; bukan teks kecil |
| `#57534E` | `#FFF5F5` | 7.13:1 | Lulus AAA | Metadata, caption, teks kecil |
| `#78716C` | `#FEE2E2` | 3.93:1 | Gagal teks kecil | Dekorasi atau teks besar |
| `#57534E` | `#FEE2E2` | 6.25:1 | Lulus AA | Metadata, caption, teks kecil |
| `#57534E` | `#FEF0F0` | 6.88:1 | Lulus AA | Teks kecil pada kartu |
| `#DC2626` | `#FFF5F5` | 4.51:1 | Lulus marginal | Aksen teks besar, ikon, border |
| `#DC2626` | `#FEE2E2` | 3.95:1 | Gagal teks kecil | Hanya ikon/border/teks besar |
| `#FFF5F5` | `#7F1D1D` | 9.37:1 | Lulus AAA | Teks inverse pada primary |
| `#FFF5F5` | `#991B1B` | 7.77:1 | Lulus AAA | Hover primary |
| `#FFF5F5` | `#6F1717` | 10.84:1 | Lulus AAA | Active primary |
| `#FCA5A5` | `#7F1D1D` | 5.28:1 | Lulus AA | Fokus/aksen di latar gelap |
| `#7F1D1D` | `#FEE2E2` | 8.20:1 | Lulus AAA | Judul di atas Blush |
| `#292524` | `#FEE2E2` | 12.42:1 | Lulus AAA | Body di atas Blush |
| `#16A34A` | `#FFF5F5` | 3.08:1 | Gagal teks kecil | Ikon/border saja |
| `#15803D` | `#FFF5F5` | 4.69:1 | Lulus AA | Teks success kecil |
| `#D97706` | `#FFF5F5` | 2.98:1 | Gagal teks kecil | Ikon/border saja |
| `#B45309` | `#FFF5F5` | 4.69:1 | Lulus AA | Teks warning kecil |
| `#2563EB` | `#FFF5F5` | 4.83:1 | Lulus AA | Teks info |
| `#B91C1C` | `#FFF5F5` | 6.05:1 | Lulus AA | Teks error kecil |
| `#1D4ED8` | `#FEE2E2` | 5.49:1 | Lulus AA | Teks info pada Blush |
| `#292524` | `#FCA5A5` | 7.99:1 | Lulus AAA | Teks di atas Soft Rose |
| `#F87171` | `#FFF5F5` | 2.59:1 | Gagal teks & ikon | Dekorasi besar saja |
| `#F87171` | `#7F1D1D` | 3.62:1 | Lulus non-teks | Aksen dekoratif di latar gelap |
| `#FCA5A5` | `#FFF5F5` | 1.77:1 | Gagal semua | Dekorasi/border besar, bukan teks |
| `#15803D` | success surface 10% (`#E8EDE4`) | 4.22:1 | Gagal teks kecil | Ikon/border/teks besar; teks kecil pakai Body |
| `#B45309` | warning surface 10% (`#FBE8DD`) | 4.23:1 | Gagal teks kecil | Ikon/border/teks besar; teks kecil pakai Body |
| `#B91C1C` | error surface 10% (`#FCE0E0`) | 5.20:1 | Lulus AA | Teks kesalahan kuat |
| `#1D4ED8` | info surface 10% (`#E9E6F4`) | 5.45:1 | Lulus AA | Teks informasi kuat |

**Aturan:** setiap pasangan teks/latar baru harus diuji sebelum dipakai. Jangan mengandalkan perkiraan visual.

### 5.8 Penggunaan Warna per Area

| Area | Background | Surface | Teks | Border/Aksen |
|---|---|---|---|---|
| Halaman | Rose White | — | Body | — |
| Sidebar | Blush Pink | Rose White (thumbnail) | Heading/muted strong | Blush/Soft Rose |
| Canvas slide | Rose White | Surface Soft (kartu) | Body/heading | Blush |
| Toolbar | Rose White 94% + blur | — | Body | Blush + shadow |
| Thumbnail default | Rose White | — | Muted strong | Blush |
| Thumbnail hover | Rose White | — | Body | Soft Rose + shadow |
| Thumbnail active | Rose White | Blush (ring) | Burgundy | Burgundy 2px + bar 3px |
| Kartu konten | Surface Soft | — | Body | Blush |
| Kartu CTA | Surface Soft | Blush (ikon) | Body/heading | Blush → Burgundy saat selected |
| Timeline | Rose White | Blush track | Body | Burgundy active |
| Badge netral | Blush | — | Burgundy | Soft Rose |
| Badge aksen | Crimson | — | Rose White | — |
| Overlay | Scrim | Rose White | Body | Blush |
| Lightbox | Scrim strong | — | Inverse | Soft Rose |
| Tombol primary | Burgundy | — | Rose White | Burgundy hover |
| Tombol secondary | Transparan | Blush hover | Burgundy | Burgundy 1px |

### 5.9 Warna State

| State | Background | Border | Teks/Ikon | Catatan |
|---|---|---|---|---|
| Default | Surface Soft | Blush | Body | Tidak ada shadow tebal |
| Hover | Surface Soft → Blush | Soft Rose | Heading | Shadow-sm; tidak menggeser layout |
| Active/Pressed | Blush | Soft Rose | Burgundy | Translasi 1px, bukan scale besar |
| Focus-visible | Sesuai komponen | Burgundy 2px + offset 2px | — | Harus terlihat di latar terang/gelap |
| Selected | Rose White | Burgundy 2px | Burgundy | Tambahkan check/aria-current |
| Disabled | Blush | Blush | Muted strong | Opacity 45%; kursor not-allowed |
| Loading | Surface Soft | Blush | Muted strong | Skeleton/spinner; aria-busy |
| Error | Error surface 10% | Error | Body; ikon Error strong | Ikon + teks, bukan warna saja |
| Success | Success surface 10% | Success | Body; ikon Success strong | Ikon + teks |
| Warning | Warning surface 10% | Warning | Body; ikon Warning strong | Ikon + teks |
| Info | Info surface 10% | Info | Body; ikon Info strong | Ikon + teks |

### 5.10 Kombinasi yang Diizinkan

| Kombinasi | Status | Catatan |
|---|---|---|
| Burgundy di Rose White | Wajib | Judul dan teks penekanan |
| Body di Rose White | Wajib | Paragraf utama |
| Body di Surface Soft | Wajib | Isi kartu |
| Burgundy di Blush | Wajib | Judul di panel |
| Rose White di Burgundy | Wajib | Tombol primary, panel gelap |
| Soft Rose di Burgundy | Boleh | Fokus/aksen di latar gelap |
| Crimson di Rose White | Boleh | Aksen, ikon, teks besar |
| Coral di Rose White | Terbatas | Dekorasi besar; bukan teks atau ikon fungsional |
| Muted strong di Blush | Wajib | Metadata kecil |
| Muted di Rose White | Terbatas | Hanya teks besar |
| Success strong di success surface | Terbatas | Ikon/border/teks besar; teks kecil pakai Body |
| Warning strong di warning surface | Terbatas | Ikon/border/teks besar; teks kecil pakai Body |
| Error strong di error surface | Boleh | Teks kecil masih terbaca; tetap utamakan ikon |
| Info strong di info surface | Boleh | Teks kecil masih terbaca |

### 5.11 Kombinasi yang Dilarang

- Coral, Soft Rose, atau Blush sebagai warna teks body.
- Coral atau Soft Rose sebagai satu-satunya penanda state atau ikon fungsional.
- Muted `#78716C` untuk teks kecil di Blush atau Surface Soft.
- Burgundy di atas Crimson atau Coral.
- Rose White di atas Soft Rose (kontras rendah).
- Teks putih di atas Blush.
- Gradient pada teks.
- Warna semantic sebagai warna brand utama.
- Bayangan hitam pekat di atas Rose White.
- Lebih dari satu warna aksen kuat dalam satu komponen.

### 5.12 Palet Data dan Diagram

Untuk timeline, diagram, dan infografis:

| Peran | Warna | Token |
|---|---|---|
| Data utama | Burgundy | `--color-primary` |
| Data sekunder | Crimson | `--color-accent` |
| Data pendukung | Info | `--color-info` |
| Data netral | Muted strong | `--color-muted-strong` |
| Data pembanding | Info strong | `--color-info-strong` |
| Latar diagram | Rose White | `--color-background` |
| Grid/garis bantu | Blush | `--color-border` |

**Aturan:** gunakan label langsung pada data; jangan hanya mengandalkan warna. Coral dan Soft Rose tidak dipakai sebagai pembeda data karena kontrasnya rendah; keduanya hanya untuk area dekoratif besar dengan label langsung. Untuk lebih dari empat kategori, gunakan pola/urutan, bukan warna baru.

### 5.13 Contoh Penerapan

**Slide pembuka:**

```text
Background: Rose White
Judul:      Lora 64px, Burgundy
Garis:      2px Burgundy, lebar 96px
Identitas:  DM Sans 16px, Body
Aksen:      Garis Coral 2px (dekoratif)
```

**Kartu CTA:**

```text
Background: Surface Soft
Border:     1px Blush
Ikon:       20px Burgundy di tile Blush 44px
Judul:      DM Sans 20px/600 Burgundy
Ringkasan:  DM Sans 14px/1.5 Muted Strong
Footer:     DM Sans 14px/600 Burgundy
Hover:      Border Soft Rose + shadow-md
Selected:   Border Burgundy 2px
```

**Timeline:**

```text
Track:      2px Blush
Node:       16px Rose White, border 2px Soft Rose
Active:     20px Burgundy + ring 4px Blush
Label:      DM Sans 14px/600
Status:     DM Sans 12px Muted Strong
```

### 5.14 Color Do & Don't

| Do | Don't |
|---|---|
| Gunakan Rose White sebagai latar dominan | Memenuhi slide dengan Burgundy |
| Gunakan Burgundy untuk judul dan aksi utama | Menggunakan Burgundy untuk semua teks |
| Gunakan Blush untuk bidang dan border | Menggunakan Blush sebagai teks |
| Gunakan Crimson hanya untuk aksen/fokus | Menggunakan Crimson di banyak tombol sekaligus |
| Gunakan Muted Strong untuk teks kecil | Menggunakan Muted untuk caption kecil |
| Uji kontras setiap kombinasi baru | Mengandalkan “kelihatannya cukup” |
| Gunakan semantic strong untuk teks status | Menggunakan base semantic untuk teks kecil |

---

## 6. Typography System

### 6.1 Kombinasi Font

| Peran | Font | Karakter | Penggunaan |
|---|---|---|---|
| Primary typeface | **DM Sans** | Modern, bersih, natural, mudah dibaca | Navigasi, body, subheading, label, tombol, caption, UI |
| Editorial typeface | **Lora** | Elegan, editorial, intelektual, halus | Headline utama, judul slide tertentu, kutipan, statement |

**Prinsip:** DM Sans membawa kejelasan; Lora membawa suara. Lora tidak digunakan pada seluruh elemen. Jika semua judul memakai Lora, karakter editorialnya hilang karena menjadi default.

### 6.2 Font Stack dan Berat

```css
--font-family-primary:
  "DM Sans", "Segoe UI", system-ui, -apple-system, BlinkMacSystemFont, sans-serif;

--font-family-editorial:
  "Lora", "Iowan Old Style", "Palatino Linotype", "Book Antiqua", Georgia, serif;
```

| Font | Berat yang tersedia | Berat yang dipakai | Gaya |
|---|---|---|---|
| DM Sans | 400, 500, 600, 700 | 400 body; 500 label; 600 heading/tombol; 700 penekanan jarang | Normal |
| Lora | 400, 500, 600, 700 | 500 display/H1; 500 H2; 600 kutipan tebal | Normal dan italic |

**Aturan:** maksimal dua berat dalam satu blok teks. Jangan memakai DM Sans 700 untuk paragraf panjang.

### 6.3 Pemuatan Font

- **Rekomendasi:** self-host file WOFF2 untuk performa, privasi, dan stabilitas.
- **Alternatif:** satu permintaan ke penyedia font resmi, tanpa memuat varian yang tidak dipakai.
- Gunakan `font-display: swap`.
- Subset Latin; jangan memuat seluruh karakter jika tidak diperlukan.
- Preload hanya font kritis: DM Sans 400 dan Lora 500.
- Sediakan fallback stack di atas.
- Status metode final: **TBD (D05 pada `PLAN.md`)**. Spesifikasi ini mendukung self-host maupun penyedia font.

### 6.4 Skala Tipografi

| Token | Font | Desktop | Mobile | Weight | Line height | Letter spacing | Case | Penggunaan |
|---|---|---|---:|---:|---:|---:|---|---|
| `display` | Lora | 56–64px | 44px | 500 | 1.05 | -0.03em | Sentence | Judul pembuka, statement besar |
| `h1` | Lora | 40–48px | 36px | 500 | 1.10 | -0.02em | Sentence | Judul utama slide |
| `h2` | Lora | 32–36px | 28px | 500 | 1.20 | -0.015em | Sentence | Judul section/detail |
| `h3` | DM Sans | 24–28px | 22px | 600 | 1.25 | -0.01em | Sentence | Subsection, judul panel |
| `h4` | DM Sans | 20px | 18px | 600 | 1.30 | -0.005em | Sentence | Judul komponen/kartu |
| `body-lg` | DM Sans | 18px | 18px | 400 | 1.60 | 0 | Sentence | Lead paragraph |
| `body` | DM Sans | 16px | 16px | 400 | 1.65 | 0 | Sentence | Paragraf standar |
| `body-sm` | DM Sans | 14px | 14px | 400/500 | 1.50 | 0 | Sentence | Metadata, deskripsi kartu |
| `caption` | DM Sans | 12px | 12px | 400/500 | 1.40 | 0.01em | Sentence | Caption gambar, satuan |
| `overline` | DM Sans | 11px | 11px | 600 | 1.30 | 0.12em | UPPERCASE | Label editorial, kategori |

**Ukuran minimum:** body tidak boleh di bawah 16px pada mobile. Caption 12px hanya untuk informasi pendukung, bukan isi utama.

### 6.5 Formula Fluid Typography

```css
--font-size-display: clamp(2.75rem, 2.1rem + 2.6vw, 4rem);
--font-size-h1:      clamp(2.25rem, 1.8rem + 1.8vw, 3rem);
--font-size-h2:      clamp(1.75rem, 1.5rem + 1vw, 2.25rem);
--font-size-h3:      clamp(1.375rem, 1.25rem + 0.5vw, 1.75rem);
--font-size-h4:      1.25rem;
--font-size-body-lg: 1.125rem;
--font-size-body:    1rem;
--font-size-body-sm: 0.875rem;
--font-size-caption: 0.75rem;
--font-size-overline:0.6875rem;
```

**Catatan:** nilai `clamp` menghasilkan ukuran minimum pada layar sempit dan maksimum pada desktop. Jangan menambahkan media query font-size terpisah jika `clamp` sudah mencukupi.

### 6.6 Peran Tipografi

**Display / H1 — Lora**

- Satu pernyataan besar per slide.
- Maksimal 12 kata untuk display, 16 kata untuk H1.
- Gunakan tanda baca normal; hindari titik di akhir judul.
- Jangan memakai huruf kapital semua.

**H2 / H3 — Lora dan DM Sans**

- H2 untuk judul detail/overlay dan section besar.
- H3 untuk subsection di dalam slide.
- H3 default DM Sans 600; gunakan varian Lora hanya untuk pernyataan editorial.

**Body — DM Sans**

- Paragraf 2–4 kalimat.
- Lebar baris 65–75 karakter.
- Line height 1.6–1.75.
- Jangan memakai text-align justify.

**Caption / Overline — DM Sans**

- Caption menjelaskan gambar, bukan mengulang isi.
- Overline memberi kategori, bukan nomor bab.
- Overline selalu uppercase dengan tracking 0.12em.
- Jangan memakai overline di setiap blok; gunakan selektif.

**Quote — Lora italic**

- Untuk visi, kutipan, atau statement reflektif.
- Ukuran 24–32px desktop; 20–24px mobile.
- Maksimal 40 kata.
- Tanda kutip opsional; jika dipakai, gunakan hanging quote.

### 6.7 Aturan Editorial

1. **Left-aligned by default.** Center hanya untuk cover, closing, dan empty state.
2. **Satu ide per paragraf.** Hindari paragraf lebih dari 5 kalimat.
3. **Jangan justified.** Teks rata kiri lebih mudah dibaca dan lebih editorial.
4. **Jangan indentasi baris pertama.** Gunakan jarak antar paragraf.
5. **Heading tidak diakhiri titik.**
6. **Hindari ALL CAPS** kecuali overline dan label kecil.
7. **Hindari underline** kecuali tautan.
8. **Gunakan bold selektif.** Jangan menebalkan seluruh kalimat.
9. **Angka penting memakai tabular nums** pada counter dan statistik.
10. **Jangan hyphenation paksa.** Biarkan pemenggalan alami; uji pada mobile.
11. **Jangan mengecilkan font untuk memaksa konten masuk.** Pecah konten atau pindahkan ke overlay.
12. **Konsisten dalam satu slide.** Jangan mencampur tiga ukuran body berbeda.

### 6.8 Contoh Penerapan Tipografi

**Cover:**

```text
Overline:  LAPORAN PRAKTIK KERJA LAPANGAN - 11px/600/0.12em/Burgundy
Display:   Website Presentasi Laporan PKL — Lora 64px/1.05/Burgundy
Lead:      DM Sans 18px/1.6/Body
Identity:  DM Sans 16px/1.5/Body
Meta:      DM Sans 14px/1.5/Muted Strong
```

**Judul slide:**

```text
Overline:  PROFIL PERUSAHAAN — 11px/600/0.12em/Burgundy
H1:        Mengenal PT. Indo Apps Solusindo — Lora 48px/1.1/Burgundy
Lead:      DM Sans 18px/1.6/Body, maksimal 2 baris
```

**Body dan caption:**

```text
Body:      DM Sans 16px/1.65/Body, lebar 65–75ch
Caption:   DM Sans 12px/1.4/Muted Strong, di luar gambar
```

**Sidebar:**

```text
Header:    DAFTAR SLIDE — 11px/600/0.12em/Burgundy
Item:      DM Sans 12px/500/Body
Number:    DM Sans 11px/500/Muted Strong, tabular
Active:    DM Sans 12px/600/Burgundy
```

**Toolbar:**

```text
Counter:   DM Sans 12px/500/Body, tabular
Label:     DM Sans 12px/500/Muted Strong
Button:    DM Sans 14px/600/Burgundy
```

**CTA card:**

```text
Title:     DM Sans 20px/1.3/600/Burgundy
Summary:   DM Sans 14px/1.5/Muted Strong
Footer:    DM Sans 14px/600/Burgundy
```

**Timeline:**

```text
Month:     DM Sans 14px/600/Body
Status:    DM Sans 12px/1.4/Muted Strong
Active:    DM Sans 14px/600/Burgundy
```

**Overlay:**

```text
Title:     Lora 32px/1.2/Burgundy
Section:   DM Sans 20px/1.3/600/Burgundy
Body:      DM Sans 16px/1.65/Body
```

**Closing:**

```text
Display:   Lora 64px/1.05/Burgundy
Message:   DM Sans 18px/1.6/Body
Action:    DM Sans 14px/600/Burgundy
```

### 6.9 Tipografi Responsif

| Elemen | Desktop | Tablet | Mobile |
|---|---:|---:|---:|
| Display | 56–64px | 48–56px | 44px |
| H1 | 40–48px | 36–40px | 36px |
| H2 | 32–36px | 30–32px | 28px |
| H3 | 24–28px | 24px | 22px |
| Body | 16px | 16px | 16px |
| Caption | 12px | 12px | 12px |

- Jangan mengecilkan body di bawah 16px.
- Jarak antar baris body tetap 1.6–1.75.
- Judul boleh turun ukuran, tetapi hierarki harus tetap terlihat.
- Pada proyektor, utamakan ukuran desktop dan kontras, bukan animasi.

### 6.10 Aksesibilitas Tipografi

- Teks dapat diperbesar 200% tanpa terpotong.
- Jangan menaruh teks di dalam gambar.
- Jangan memakai teks sebagai satu-satunya indikator status.
- Pastikan kontras sesuai Bagian 5.7.
- Beri jarak yang cukup antar baris dan paragraf.
- Hindari teks di atas foto tanpa scrim yang cukup.
- Gunakan `lang="id"` pada dokumen.
- Sediakan fokus yang terlihat pada tautan.

### 6.11 Typography Do & Don't

| Do | Don't |
|---|---|
| Gunakan Lora untuk judul besar dan kutipan | Menggunakan Lora untuk body atau tombol |
| Gunakan DM Sans untuk UI dan keterbacaan | Mencampur font ketiga |
| Gunakan maksimal dua berat per blok | Menebalkan seluruh paragraf |
| Jaga lebar baris 65–75ch | Membuat baris selebar canvas |
| Gunakan left align | Justify teks |
| Gunakan caption 12px untuk metadata | Menggunakan caption untuk isi utama |
| Uji teks pada 200% zoom | Mengecilkan font agar konten muat |

---

## 7. Spacing & Grid System

### 7.1 Unit Dasar

- Unit dasar: **4px**.
- Ritme utama: **8px**.
- Semua padding, margin, gap, dan ukuran komponen mengikuti skala.
- Jangan memakai nilai acak seperti 13px, 27px, atau 35px.
- Nilai `clamp` hanya untuk padding slide dan tipografi.

### 7.2 Skala Spacing

| Token | Nilai | Penggunaan umum |
|---|---:|---|
| `--space-1` | 4px | Jarak ikon-teks, border offset |
| `--space-2` | 8px | Gap tombol kecil, padding badge |
| `--space-3` | 12px | Gap thumbnail, padding toolbar |
| `--space-4` | 16px | Padding sidebar, gap kartu mobile |
| `--space-5` | 20px | Padding kartu tablet |
| `--space-6` | 24px | Padding kartu desktop, gutter grid |
| `--space-8` | 32px | Jarak antar blok, padding overlay |
| `--space-10` | 40px | Padding slide tablet |
| `--space-12` | 48px | Jarak antar section |
| `--space-16` | 64px | Padding slide desktop |
| `--space-20` | 80px | Jarak section besar |
| `--space-24` | 96px | Ruang kosong editorial |

### 7.3 Spacing Semantik

| Area | Desktop | Tablet | Mobile |
|---|---:|---:|---:|
| Padding slide | 64px | 40px | 24px |
| Jarak antar section | 48px | 40px | 32px |
| Jarak antar blok | 24px | 20px | 16px |
| Padding kartu | 24px | 20px | 16px |
| Gap kartu | 24px | 16px | 12px |
| Padding sidebar | 16px | 16px | 16px |
| Gap thumbnail | 12px | 12px | 10px |
| Padding toolbar | 8px | 8px | 6px |
| Padding overlay | 32px | 24px | 20px |
| Gap tombol | 8px | 8px | 8px |
| Padding tombol | 20px horizontal | 16px horizontal | 16px horizontal |
| Jarak judul-isi | 16px | 16px | 12px |
| Jarak caption-gambar | 8px | 8px | 8px |

### 7.4 Grid Editorial

**Desktop (≥1024px):**

- 12 kolom.
- Gutter 24px.
- Margin konten otomatis.
- Lebar konten maksimum 1120px.
- Split asimetris yang disarankan: 7/5, 8/4, 5/7, 9/3.
- Split 6/6 hanya untuk daftar atau perbandingan yang memang setara.

**Tablet (768–1023px):**

- 8 kolom.
- Gutter 16px.
- Split 5/3 atau 4/4.
- Kartu CTA tetap 2×2 bila ruang cukup.

**Mobile (<768px):**

- 4 kolom.
- Gutter 16px.
- Satu kolom untuk konten utama.
- Jangan memaksakan grid multi-kolom.

### 7.5 Container dan Lebar

| Token | Nilai | Penggunaan |
|---|---:|---|
| `--container-app` | 100% | Shell presentasi |
| `--canvas-max-width` | 1440px | Area slide maksimum |
| `--content-max-width` | 1120px | Konten slide |
| `--prose-max-width` | 720px | Paragraf panjang |
| `--narrow-max-width` | 560px | Closing, empty state |
| `--sidebar-width` | 272px | Sidebar desktop |
| `--sidebar-width-compact` | 248px | Sidebar laptop |
| `--sidebar-width-drawer` | 300px | Drawer tablet/mobile |
| `--overlay-max-width` | 1120px | Detail overlay |
| `--lightbox-max-width` | 1200px | Gambar lightbox |

### 7.6 Ritme Vertikal

- Judul → lead: 16px.
- Lead → body: 24px.
- Body → body: 16px.
- Blok → blok: 24px.
- Section → section: 48px.
- Konten → folio: 32px.
- Gambar → caption: 8px.
- Caption → konten berikutnya: 24px.

Ritme ini boleh disesuaikan per slide, tetapi harus tetap kelipatan 4px dan tidak boleh lebih rapat dari nilai minimum.

### 7.7 Spacing Sidebar

```text
Sidebar padding:        16px
Header height:          56px
Header → list:          16px
Thumbnail gap:          12px
Thumbnail padding:      6px
Label margin-top:       8px
Item padding:           6px
Active indicator:       3px di sisi kiri
```

### 7.8 Margin Canvas

| Sisi | Desktop | Tablet | Mobile |
|---|---:|---:|---:|
| Atas | 40px | 32px | 20px |
| Bawah | 96px (ruang toolbar) | 88px | 84px + safe area |
| Kiri | 48px | 32px | 20px |
| Kanan | 48px | 32px | 20px |

**Catatan:** padding slide sudah mencakup margin konten. Jangan menggandakan padding dan margin hingga konten terasa sempit.

### 7.9 Spacing Responsif

| Breakpoint | Padding slide | Gap kartu | Padding kartu |
|---|---:|---:|---:|
| <640px | 24px | 12px | 16px |
| 640–767px | 24px | 12px | 16px |
| 768–1023px | 40px | 16px | 20px |
| 1024–1279px | 48px | 24px | 24px |
| 1280–1535px | 64px | 24px | 24px |
| ≥1536px | 64px | 24px | 24px |

### 7.10 Spacing Do & Don't

| Do | Don't |
|---|---|
| Gunakan skala 4/8px | Memakai nilai acak |
| Beri ruang napas pada judul | Menempelkan judul ke konten |
| Konsisten antar slide | Mengubah padding setiap slide tanpa alasan |
| Gunakan whitespace sebagai komposisi | Mengisi ruang kosong dengan dekorasi |
| Uji spacing pada 375px | Mengandalkan padding desktop di mobile |

---

## 8. Layout System

### 8.1 Anatomi Shell Presentasi

```text
┌──────────────────────────────────────────────────────────────┐
│ Skip link (muncul saat fokus)                                │
├──────────────┬───────────────────────────────────────────────┤
│              │  Slide viewport                               │
│  Sidebar     │  ┌─────────────────────────────────────────┐  │
│  thumbnail   │  │ Overline                                │  │
│              │  │ Judul                                   │  │
│  [01]        │  │ Lead                                    │  │
│  [02]        │  │ Konten utama                            │  │
│  [03]        │  │                                         │  │
│  ...         │  │ Folio: 04 / 12                          │  │
│              │  └─────────────────────────────────────────┘  │
│              │                                               │
│              │        ┌───────────────────────────┐          │
│              │        │ Toolbar presentasi        │          │
│              │        └───────────────────────────┘          │
└──────────────┴───────────────────────────────────────────────┘
```

### 8.2 Sidebar Thumbnail

| Atribut | Spesifikasi |
|---|---|
| Posisi | Fixed kiri, tinggi 100dvh |
| Lebar desktop | 272px |
| Lebar laptop | 248px (1024–1279px) |
| Lebar drawer | 300px, maksimal 86vw |
| Background | Blush Pink |
| Border kanan | 1px Blush |
| Padding | 16px |
| Header | Overline “Daftar Slide” + jumlah slide |
| Scroll | Independen; thumbnail aktif auto-scroll ke area terlihat |
| Thumbnail | Rasio 16:10, lebar penuh area sidebar |
| Active indicator | Border Burgundy 2px + bar 3px + label Burgundy |
| Hover | Border Soft Rose + shadow-sm |
| Focus | Ring Burgundy 2px offset 2px |
| Mobile | Drawer dengan backdrop, tombol tutup, Esc |

**Aturan:** thumbnail harus menampilkan preview visual slide, bukan hanya label teks. Preview dapat berupa miniature komponen atau snapshot statis; jangan memuat seluruh slide berat di sidebar.

### 8.3 Canvas Slide

| Atribut | Spesifikasi |
|---|---|
| Posisi | Area utama di kanan sidebar |
| Lebar maksimum | 1440px |
| Rasio referensi | 16:10 |
| Tinggi | Minimal 640px desktop; auto-height bila konten panjang |
| Padding | `clamp(24px, 4.5vw, 64px)` |
| Background | Rose White |
| Border/radius | Tanpa border; radius 0 pada canvas penuh |
| Overflow | Konten tidak boleh terpotong; desktop harus muat tanpa scroll internal |
| Mobile | Auto-height; halaman dapat digulir |
| Folio | Kanan bawah; 12px, Muted Strong |

**Prinsip:** rasio 16:10 adalah referensi komposisi, bukan batas kaku. Jangan mengecilkan font untuk memaksa konten masuk ke rasio.

### 8.4 Toolbar Presentasi

| Atribut | Spesifikasi |
|---|---|
| Posisi | Floating bottom center |
| Tinggi | 64px desktop; 56px mobile |
| Lebar | Auto, maksimal 720px; mobile full-width minus 32px |
| Background | Rose White 94% + backdrop blur 12px |
| Border | 1px Blush |
| Radius | 999px desktop; 16px mobile |
| Shadow | `shadow-md` |
| Padding | 8px |
| Gap | 4px |
| Isi | Previous, Next, counter, progress, fullscreen, sidebar toggle |
| Z-index | 30 |
| Fokus | Ring jelas; tidak tertutup konten |

### 8.5 Detail Overlay

| Atribut | Spesifikasi |
|---|---|
| Backdrop | `--color-scrim` + blur 4px |
| Panel | Rose White, radius 24px, border 1px Blush, `shadow-lg` |
| Lebar | Maksimal 1120px |
| Tinggi | Maksimal 88dvh |
| Header | 72px, sticky, judul + tombol tutup 44px |
| Body | Padding 32px; scroll internal |
| Footer | Opsional 72px; aksi sekunder/primary |
| Mobile | Full-screen, radius 0, header 56px, body 20px |
| Animasi | Fade backdrop 200ms; panel 320ms |
| Fokus | Focus trap; kembali ke pemicu |
| Z-index | Backdrop 50; panel 60 |

### 8.6 Lightbox

| Atribut | Spesifikasi |
|---|---|
| Backdrop | `--color-scrim-strong` |
| Gambar | `object-fit: contain`; maksimal 90vw × 78vh |
| Radius gambar | 8px |
| Tombol tutup | 48px, kanan atas |
| Navigasi | 48px kiri/kanan bila lebih dari satu gambar |
| Counter | 14px, Rose White |
| Caption | 14px, Rose White 80%, maksimal 720px |
| Mobile | Full-screen; tombol tetap 44px |
| Fokus | Focus trap; Esc menutup; panah navigasi |
| Z-index | 70 |

### 8.7 Z-Index dan Elevation

| Lapisan | Z-index | Shadow | Catatan |
|---|---:|---|---|
| Base | 0 | — | Canvas dan konten |
| Sticky header | 10 | — | Header overlay |
| Sidebar | 20 | — | Border, bukan shadow besar |
| Toolbar | 30 | `shadow-md` | Melayang di atas canvas |
| Dropdown | 40 | `shadow-md` | Di atas konten |
| Backdrop | 50 | — | Scrim overlay |
| Modal/overlay | 60 | `shadow-lg` | Panel detail |
| Lightbox | 70 | `shadow-lg` | Fokus gambar |
| Toast | 80 | `shadow-lg` | Notifikasi |
| Skip link | 90 | `shadow-sm` | Aksesibilitas |

### 8.8 Scroll Behavior

- Sidebar memiliki scroll independen.
- Canvas desktop tidak boleh memiliki scroll horizontal.
- Jika konten slide melebihi tinggi canvas, konten harus dipindah ke overlay atau dipecah; jangan menyembunyikan overflow.
- Mobile menggunakan scroll halaman normal; toolbar tetap dapat dijangkau.
- Overlay dan lightbox mengunci scroll latar (`overflow: hidden` pada body).
- Tidak ada scroll hijacking atau snap paksa.

### 8.9 Fullscreen

- Menggunakan Fullscreen API bila tersedia.
- Tombol memiliki label “Masuk layar penuh” / “Keluar layar penuh”.
- Saat fullscreen, sidebar dapat disembunyikan, tetapi tombol keluar tetap terlihat.
- Esc menutup overlay terlebih dahulu; jika tidak ada overlay, keluar dari fullscreen.
- Jika API tidak didukung, tombol disembunyikan atau menampilkan pesan yang jelas.

### 8.10 Safe Area

- Mobile toolbar menghormati `env(safe-area-inset-bottom)`.
- Tombol tutup overlay/lightbox tidak berada di area notch.
- Padding kanan-kiri minimal 16px pada perangkat dengan tepi melengkung.
- Konten tidak boleh tertutup toolbar permanen.

### 8.11 Urutan Fokus

1. Skip link.
2. Sidebar header dan thumbnail.
3. Toolbar: previous, next, counter/progress, fullscreen, toggle sidebar.
4. Konten slide.
5. Elemen interaktif di dalam slide.
6. Folio (jika interaktif).
7. Overlay/lightbox saat terbuka.

**Aturan:** urutan fokus mengikuti urutan visual. Jangan memakai `tabindex` positif.

### 8.12 Ringkasan Layout Responsif

| Area | Desktop | Tablet | Mobile |
|---|---|---|---|
| Sidebar | Fixed 272px | Drawer | Drawer |
| Canvas | Utama, padding 64px | Utama, padding 40px | Full width, padding 24px |
| Toolbar | Floating bottom | Floating bottom | Bar bawah, full-width |
| Grid | 12 kolom | 8 kolom | 4 kolom |
| CTA | 2×2 | 2×2 | 1 kolom |
| Timeline | Horizontal | Horizontal ringkas | Vertikal |
| Collage | Asimetris | 2 kolom | 1 kolom |
| Overlay | Dialog terpusat | Dialog lebar | Full-screen |

---

## 9. Slide-Based Presentation Architecture

### 9.1 Model Presentasi

Website memiliki **12 slide utama** yang ditampilkan satu per satu di canvas. Pengguna dapat:

- berpindah slide melalui toolbar, thumbnail, dan keyboard;
- membuka detail profil perusahaan melalui empat CTA;
- membuka detail bulan melalui timeline;
- membuka gambar melalui lightbox;
- kembali ke slide semula tanpa kehilangan posisi.

Slide bukan halaman terpisah. Semua slide hidup dalam satu presentation shell dengan state, URL, dan fokus yang dikelola.

### 9.2 Anatomi Slide

| Region | Isi | Spesifikasi |
|---|---|---|
| Overline | Kategori tematik | 11px, 600, uppercase, tracking 0.12em, Burgundy |
| Judul | H1 atau H2 | Lora 40–48px; maksimal 16 kata |
| Lead | Ringkasan satu-dua baris | DM Sans 18px, Body, maksimal 70ch |
| Konten | Narasi, kartu, timeline, gambar | Mengikuti grid dan komponen |
| Bukti | Foto, screenshot, diagram | Caption 12px, alt text wajib |
| Folio | Nomor slide dan label | 12px, Muted Strong, kanan bawah |
| Aksi | Tombol/CTA opsional | Maksimal dua aksi utama per slide |

**Aturan:** tidak semua slide harus memiliki semua region. Slide cover dan closing boleh lebih minimal; slide profil dan timeline membutuhkan konten yang lebih terstruktur.

### 9.3 Kanvas dan Safe Area

```text
Slide 16:10 reference
┌────────────────────────────────────────────┐
│  padding 64px                              │
│  ┌──────────────────────────────────────┐  │
│  │  safe area konten                    │  │
│  │  maksimal 1120px                     │  │
│  │                                      │  │
│  │                                      │  │
│  └──────────────────────────────────────┘  │
│  folio                          04 / 12    │
└────────────────────────────────────────────┘
```

- Konten tidak boleh menyentuh tepi canvas.
- Elemen dekoratif boleh keluar dari grid, tetapi tidak boleh menutupi teks.
- Pada mobile, safe area mengikuti padding 24px.
- Toolbar tidak boleh menutupi folio atau aksi.

### 9.4 Komposisi 12 Slide

| No | Slide | Komposisi | Elemen dominan | Catatan visual |
|---:|---|---|---|---|
| 01 | Cover / Opening | 8/4 asimetris | Lora display + identitas | Logo sekolah placeholder; garis Burgundy; ruang kosong luas |
| 02 | Latar Belakang | 5/7 asimetris | Pull quote + empat blok narasi | Gunakan label tematik, bukan nomor bab |
| 03 | Sejarah Perusahaan | Rail horizontal penuh | Timeline enam node + kutipan visi | Hanya tahun 2017 yang eksplisit |
| 04 | Profil Perusahaan | Header + grid 2×2 | Empat CTA | Ikon konsisten; selected state jelas |
| 05 | Perjalanan PKL | Rail horizontal + detail | Enam node bulan | Empty state per bulan; tidak mengarang kegiatan |
| 06 | Aplikasi dan Tools | Collage asimetris | Enam kartu foto | Rotasi maksimal ±2°; teks tidak tertutup |
| 07 | Instalasi Laravel | Process rail | Enam kartu tahap | Urutan jelas; berbeda dari collage Slide 06 |
| 08 | Perancangan UI/UX | 70/30 | Satu gambar Figma | Hanya satu gambar; karakteristik di panel kanan |
| 09 | Implementasi Website | Hero + rail | Screenshot utama + screenshot pendukung | Fokus bukti visual; jangan mengarang fitur |
| 10 | Pembelajaran | Dua kolom | 6 teknis + 5 nonteknis | Ikon sederhana; teks tetap dominan |
| 11 | Kesimpulan dan Saran | Statement + dua kartu | Kesimpulan + saran perusahaan/sekolah | Tiga bagian terpisah secara visual |
| 12 | Closing / Diskusi | Narrow centered | Lora display + ajakan diskusi | Ruang kosong; bahasa sopan |

### 9.5 Variasi dalam Konsistensi

Untuk menghindari monotoni:

1. **Slide 01–02:** komposisi teks besar dengan satu elemen visual kuat.
2. **Slide 03–05:** rail horizontal dan kartu yang tersusun mengikuti alur.
3. **Slide 06–07:** collage dan process rail dengan ritme berbeda.
4. **Slide 08–09:** gambar dominan dengan panel pendukung.
5. **Slide 10–11:** kategori dan kartu sejajar.
6. **Slide 12:** kembali ke ruang kosong dan satu pesan.

**Yang tetap sama:** grid, palet, tipografi, sidebar, toolbar, folio, dan aturan motion.

### 9.6 Thumbnail Preview

- Setiap thumbnail menampilkan miniature slide yang representatif.
- Preview harus memperlihatkan karakter slide: teks, gambar, timeline, atau CTA.
- Jangan hanya menampilkan nomor atau judul.
- Preview dapat berupa miniature DOM yang diperkecil atau gambar statis hasil render.
- Jangan memuat 12 slide penuh secara bersamaan jika berat; gunakan preview ringan.
- Thumbnail aktif memiliki border Burgundy, bar kiri, dan label tebal.
- Thumbnail yang belum pernah dibuka tetap dapat diklik.

### 9.7 Transisi Antar-Slide

| Aspek | Spesifikasi |
|---|---|
| Properti | `opacity` dan `transform: translateX()` |
| Durasi | 320ms |
| Easing | `--easing-emphasized` |
| Jarak | 24px, mengikuti arah navigasi |
| Konten | Fade-in dengan stagger maksimal 6 item, 40ms |
| Reduced motion | Tanpa translasi; perubahan instan |
| Larangan | 3D flip, zoom besar, parallax, auto-advance |

### 9.8 URL dan Deep Link

| State | URL | Perilaku |
|---|---|---|
| Slide aktif | `/?slide=4` | Server merender slide 4; JS memperbarui tanpa reload |
| Detail profil | `/profil/visi-misi` | Overlay jika JS aktif; halaman mandiri jika diakses langsung |
| Detail bulan | `/pkl/juli` | Overlay jika JS aktif; halaman mandiri jika diakses langsung |
| Kembali | `/?slide=4` | Kembali ke slide asal |
| Fullscreen | Tidak berubah | State klien |

**Aturan:** URL adalah sumber kebenaran untuk slide dan detail. Jangan menyimpan state kritis hanya di memori.

### 9.9 Pengecualian Slide 08

Slide 08 menampilkan satu gambar Figma. Berdasarkan materi, desain Figma dapat menggunakan palet biru. Ketentuan:

1. Gambar adalah **bukti konten**, bukan bagian dari color system.
2. Jangan mewarnai ulang, memberi overlay warna, atau mengubah screenshot.
3. Tempatkan gambar dalam frame netral: border Blush, radius 12px, background Rose White.
4. Label dan panel di sekitar gambar tetap Burgundy–Rose.
5. Jika gambar terlalu terang, gunakan border dan shadow tipis, bukan scrim gelap.
6. Jangan menambahkan gambar kedua atau carousel.

### 9.10 Aturan Kepadatan

| Elemen | Batas yang disarankan |
|---|---|
| Pesan utama per slide | 1 |
| Judul besar | 1 |
| Blok body | 2–4 |
| Kartu | Maksimal 6 |
| Gambar utama | 1 |
| Aksi utama | Maksimal 2 |
| Total kata body | 80–140 kata |
| Overlay/scroll internal | Hanya untuk detail, bukan slide utama |

Jika konten melebihi batas, pindahkan detail ke overlay atau pecah menjadi slide baru **hanya dengan persetujuan**.

### 9.11 Folio dan Nomor Slide

- Format: `04 / 12`.
- Posisi: kanan bawah, 12px, Muted Strong.
- Label slide opsional di kiri folio: `Profil Perusahaan`.
- Nomor slide adalah indikator navigasi, bukan nomor bab.
- Jangan menampilkan “BAB”, “1.1”, atau “2.3”.
- Folio tidak boleh tertutup toolbar atau konten.

### 9.12 Placeholder dalam Slide

- Placeholder mengikuti rasio aset final.
- Label: “Belum tersedia” atau “TBD”.
- Tampilkan nama aset dan dimensi yang disarankan.
- Gunakan border dashed Soft Rose, background Surface Soft, ikon gambar 24px.
- Jangan memakai foto stok atau logo rekaan.
- Placeholder harus mudah diganti tanpa mengubah layout.

### 9.13 Presentasi vs Mobile

| Aspek | Presentasi desktop | Mobile |
|---|---|---|
| Canvas | 16:10 reference, tinggi tetap | Auto-height, scroll halaman |
| Sidebar | Fixed | Drawer |
| Toolbar | Floating bottom | Bar bawah + safe area |
| Tipografi | Ukuran desktop | Ukuran mobile |
| Grid | 12 kolom | 4 kolom |
| Detail | Overlay | Full-screen sheet |
| Hover | Diizinkan sebagai enhancement | Tidak diandalkan |
| Motion | Halus | Minimal, reduced motion dihormati |

---

## 10. Component System

### 10.1 Fondasi Komponen

**Tier komponen:**

| Tier | Komponen | Status |
|---|---|---|
| Core | Sidebar, thumbnail, toolbar, nav button, CTA card, timeline, activity card, collage card, button, overlay, lightbox | Wajib untuk v1 |
| Supporting | Badge, quote, product card, role list, progress, empty state, error state, toast | Digunakan sesuai kebutuhan |
| Reserved | Tabs, accordion, toggle, dropdown, breadcrumb | Belum digunakan di v1; spesifikasi disiapkan untuk ekstensi |

**Ukuran kontrol:**

| Ukuran | Tinggi | Penggunaan |
|---|---:|---|
| `sm` | 32px | Badge, kontrol sekunder di dalam kartu |
| `md` | 40px | Kontrol sekunder rapat, dengan area sentuh 44px |
| `lg` | 44px | Tombol utama, item dropdown, target sentuh minimum |
| `xl` | 48px | Tombol tutup lightbox, aksi closing |

**Catatan ukuran:** tinggi pada tabel adalah ukuran visual. Area sentuh elemen interaktif tetap minimal 44×44px melalui padding atau pseudo-element; jangan mengecilkan area sentuh hanya karena ikon atau labelnya kecil.

**Matriks state wajib:**

| State | Visual | Perilaku | Aksesibilitas |
|---|---|---|---|
| Default | Sesuai komponen | Siap digunakan | Nama dan peran jelas |
| Hover | Border/warna/shadow halus | Feedback visual | Bukan satu-satunya indikator |
| Focus-visible | Ring Burgundy 2px offset 2px | Dapat diaktifkan keyboard | Kontras fokus memadai |
| Active/Pressed | Warna lebih dalam, translasi 1px | Aksi berjalan | Status diumumkan bila perlu |
| Selected | Border Burgundy 2px + penanda | Menandai konteks | `aria-current`/`aria-pressed` |
| Disabled | Opacity 45% | Tidak merespons | `disabled`/`aria-disabled` |
| Loading | Spinner/skeleton | Menunggu | `aria-busy` |
| Error | Border/ikon error | Menawarkan pemulihan | Teks error jelas |
| Empty | Pesan kosong | Menjelaskan langkah berikutnya | Teks terbaca |

**Aturan dasar:**

1. Gunakan `<button>` untuk aksi dan `<a>` untuk navigasi.
2. Jangan membuat `div` interaktif tanpa peran dan keyboard.
3. Setiap tombol ikon memiliki `aria-label`.
4. Setiap kontrol memiliki area sentuh minimal 44×44px.
5. Hover bukan satu-satunya cara mengakses informasi.
6. Jangan memakai warna saja untuk status aktif.
7. Jangan menambahkan komponen baru tanpa spesifikasi dan token.
8. Komponen dengan fungsi sama harus terlihat sama di semua slide.

### 10.2 Navigation Components

#### 10.2.1 ThumbnailSidebar

| Atribut | Spesifikasi |
|---|---|
| Purpose | Navigasi visual utama untuk 12 slide |
| Anatomy | Header, daftar thumbnail, scroll area |
| Dimensions | 272px desktop; 248px laptop; 300px drawer |
| Spacing | Padding 16px; gap thumbnail 12px; header 56px |
| Color | Blush background; Rose White thumbnail; Burgundy active |
| Typography | Overline 11px; label 12px; nomor 11px |
| Radius | 0 pada panel; 10px pada thumbnail |
| Shadow | Tidak ada; border kanan 1px |
| Variants | Desktop fixed; drawer mobile |
| States | Default, hover, active, focus, drawer-open |
| Responsive | Drawer <1024px; tutup dengan tombol/Esc |
| Accessibility | `<nav aria-label="Daftar slide">`; `aria-current`; urutan tab sesuai slide |

#### 10.2.2 ThumbnailItem

| Atribut | Spesifikasi |
|---|---|
| Purpose | Membuka slide tertentu |
| Anatomy | Preview 16:10, nomor, label |
| Dimensions | Lebar 100%; preview aspect-ratio 16/10 |
| Spacing | Padding 6px; gap label 8px |
| Color | Rose White; border Blush; active Burgundy |
| Typography | Label 12px/500; nomor 11px/500 tabular |
| Radius | 10px |
| Shadow | `shadow-sm` saat hover/active |
| Variants | Default, active, visited |
| States | Hover, focus, active, selected |
| Responsive | Drawer; label tetap terlihat |
| Accessibility | Nama “Buka slide 4: Profil Perusahaan”; `aria-current="page"` |

**Aturan aktif:** border Burgundy 2px + bar kiri 3px + label Burgundy 600. Jangan hanya mengandalkan warna; gunakan `aria-current` dan penanda bentuk.

#### 10.2.3 PresentationToolbar

| Atribut | Spesifikasi |
|---|---|
| Purpose | Kontrol presentasi yang selalu terjangkau |
| Anatomy | Previous, Next, divider, counter, progress, fullscreen, sidebar toggle |
| Dimensions | 64px desktop; 56px mobile; maksimal 720px |
| Spacing | Padding 8px; gap 4px |
| Color | Rose White 94%; border Blush; Burgundy icons |
| Typography | Counter 12px/500 tabular; label 12px |
| Radius | 999px desktop; 16px mobile |
| Shadow | `shadow-md` |
| Variants | Desktop, mobile, fullscreen |
| States | Default, hover, focus, disabled |
| Responsive | Full-width minus 32px di mobile |
| Accessibility | `role="toolbar"`; label grup; tombol 44px; disabled jelas |

#### 10.2.4 Navigation Button

| Atribut | Spesifikasi |
|---|---|
| Purpose | Previous/next dan aksi navigasi |
| Anatomy | Ikon 20px; label opsional |
| Dimensions | 44×44px ikon; pill 44px tinggi |
| Spacing | Padding 10px; gap 8px untuk label |
| Color | Transparan default; hover Blush; Burgundy icon |
| Typography | Label 14px/600 |
| Radius | 10px ikon; 999px pill |
| Shadow | Tidak ada; hover `shadow-sm` |
| Variants | Icon, pill, inverse |
| States | Default, hover, focus, active, disabled |
| Responsive | Tetap 44px di mobile |
| Accessibility | `aria-label`; disabled state; urutan tab logis |

#### 10.2.5 ProgressIndicator

| Atribut | Spesifikasi |
|---|---|
| Purpose | Menunjukkan posisi slide |
| Anatomy | Track 4px + fill; teks “Slide X dari 12” |
| Dimensions | Track 96–120px; fill mengikuti persentase |
| Spacing | Gap 8px dari counter |
| Color | Track Blush; fill Burgundy |
| Typography | 12px/500 tabular |
| Radius | 999px |
| Shadow | Tidak ada |
| Variants | Linear, segmented 12 tick |
| States | Default, updated |
| Responsive | Segmented disembunyikan di mobile bila sempit |
| Accessibility | Teks terbaca; progress bar memiliki nama |

#### 10.2.6 SidebarToggle dan FullscreenButton

| Atribut | Spesifikasi |
|---|---|
| Purpose | Membuka drawer / mengubah mode layar |
| Dimensions | 44×44px |
| Color | Ghost; hover Blush; ikon Burgundy |
| States | Default, hover, focus, active, pressed |
| Responsive | Toggle terlihat <1024px; fullscreen semua ukuran |
| Accessibility | `aria-expanded`, `aria-controls`, label berubah sesuai state |

#### 10.2.7 Breadcrumb (Reserved)

Belum digunakan di v1. Jika ditambahkan pada halaman detail mandiri:

- Tinggi 32px; teks 12–14px.
- Pemisah chevron 16px.
- Item aktif Muted Strong, bukan warna aksen.
- `aria-label="Breadcrumb"`; item terakhir `aria-current="page"`.

### 10.3 Content Components

#### 10.3.1 SlideHeader

| Atribut | Spesifikasi |
|---|---|
| Purpose | Memberi konteks dan hierarki pada slide |
| Anatomy | Overline opsional, judul, lead opsional, divider opsional |
| Dimensions | Lebar maksimal 70ch |
| Spacing | Overline → judul 8px; judul → lead 16px; lead → konten 32px |
| Color | Overline Burgundy; judul Burgundy; lead Body |
| Typography | Overline 11px; H1 40–48px; lead 18px |
| Radius | — |
| Shadow | — |
| Variants | Cover, section, detail |
| States | Statis |
| Responsive | H1 36px di mobile; lead tetap 18px |
| Accessibility | Heading hierarkis; tidak memakai label BAB |

#### 10.3.2 ContentCard / InfoCard

| Atribut | Spesifikasi |
|---|---|
| Purpose | Mengelompokkan informasi dalam satu unit |
| Anatomy | Media opsional, judul, body, meta, aksi opsional |
| Dimensions | Lebar mengikuti grid; min-height 120px |
| Spacing | Padding 24px; gap internal 12px |
| Color | Surface Soft; border Blush; judul Burgundy |
| Typography | H4 20px; body 16px; meta 14px Muted Strong |
| Radius | 16px |
| Shadow | `shadow-sm`; hover `shadow-md` bila interaktif |
| Variants | Default, interactive, selected, inset |
| States | Default, hover, focus, active, selected |
| Responsive | Padding 20px tablet; 16px mobile |
| Accessibility | Jika interaktif, gunakan button/a; jangan hover-only |

#### 10.3.3 ProfileCTACard

| Atribut | Spesifikasi |
|---|---|
| Purpose | Membuka detail profil perusahaan |
| Anatomy | Ikon, judul, ringkasan, footer “Lihat detail” |
| Dimensions | Grid 2×2; min-height 208px desktop |
| Spacing | Padding 24px; gap 12px; footer margin-top 24px |
| Color | Surface Soft; border Blush; ikon Burgundy; footer Burgundy |
| Typography | H4 20px; ringkasan 14px; footer 14px/600 |
| Radius | 16px |
| Shadow | `shadow-sm`; hover `shadow-md` |
| Variants | Visi-Misi, Logo-Filosofi, Struktur, Produk |
| States | Default, hover, focus, active, selected, expanded |
| Responsive | 2×2 tablet; 1 kolom mobile; min-height auto |
| Accessibility | Button; nama “Buka detail …”; `aria-expanded`; fokus kembali |

**Aturan visual:** ikon ditempatkan dalam tile 44×44px dengan background Blush dan radius 12px. Footer memiliki panah 16px yang bergeser 2px saat hover. Jangan menambahkan ilustrasi dekoratif yang bersaing dengan judul.

#### 10.3.4 TimelineRail

| Atribut | Spesifikasi |
|---|---|
| Purpose | Menampilkan enam bulan PKL sebagai alur |
| Anatomy | Track horizontal/vertikal, enam node, label |
| Dimensions | Lebar penuh konten; tinggi 96px desktop |
| Spacing | Jarak node merata; gap label 8px |
| Color | Track Blush; active fill Burgundy |
| Typography | Bulan 14px/600; status 12px Muted Strong |
| Radius | Track 999px; node bulat |
| Shadow | Tidak ada |
| Variants | Horizontal desktop; vertikal mobile |
| States | Default, hover, focus, active, empty |
| Responsive | Vertikal <768px; tanpa horizontal scroll |
| Accessibility | Grup timeline; node button; `aria-current` |

**Enam node:** Juli, Agustus, September, Oktober, November, Desember. Setiap node membuka detail `/pkl/{bulan}`; bulan tanpa data menampilkan empty state, bukan kegiatan contoh. Urutan node mengikuti bulan, bukan urutan kegiatan.

#### 10.3.5 TimelineNode

| Atribut | Spesifikasi |
|---|---|
| Purpose | Membuka detail kegiatan satu bulan |
| Anatomy | Dot, label bulan, status data |
| Dimensions | Target 44×44px; dot 16px (20px active) |
| Spacing | Dot → label 10px; label → status 4px |
| Color | Dot Rose White border Soft Rose; active Burgundy |
| Typography | 14px/600; status 12px |
| Radius | 999px |
| Shadow | Ring 4px Blush saat active/hover |
| Variants | Default, populated, empty, active |
| States | Hover, focus, active, visited |
| Responsive | Vertikal; target tetap 44px |
| Accessibility | `aria-current`; nama “Buka detail kegiatan bulan Juli” |

#### 10.3.6 ActivityCard

| Atribut | Spesifikasi |
|---|---|
| Purpose | Menampilkan satu kegiatan dalam detail bulan |
| Anatomy | Gambar opsional, judul, deskripsi, tanggal |
| Dimensions | Grid 3 kolom desktop; 2 tablet; 1 mobile |
| Spacing | Padding body 20px; gap 12px |
| Color | Surface Soft; border Blush; judul Burgundy |
| Typography | Judul 18px/600; body 14px; tanggal 12px |
| Radius | 16px; gambar 10px |
| Shadow | `shadow-sm`; hover `shadow-md` jika lightbox |
| Variants | With image, text-only, empty |
| States | Default, hover, focus |
| Responsive | 1 kolom mobile; gambar 16:10 |
| Accessibility | Alt text; caption; tanggal hanya jika tersedia |

#### 10.3.7 CollageGrid / CollageCard

| Atribut | Spesifikasi |
|---|---|
| Purpose | Menampilkan dokumentasi tools/instalasi secara dinamis |
| Anatomy | Grid asimetris, kartu foto, caption |
| Dimensions | 6 slot; span bervariasi; min-height 180px |
| Spacing | Gap 16–24px; padding kartu 8px |
| Color | Rose White frame; border Blush; caption Body |
| Typography | Caption 12px; judul 16px/600 |
| Radius | Frame 12px; gambar 8px |
| Shadow | `shadow-sm`; hover `shadow-md` |
| Variants | Free collage (Slide 06), process rail (Slide 07), showcase rail (Slide 09) |
| States | Default, hover, focus, selected |
| Responsive | Rotasi dinonaktifkan di mobile; 1 kolom |
| Accessibility | Urutan DOM logis; caption tidak menutupi gambar |

**Aturan rotasi:** maksimal −2° sampai +2°. Saat hover/focus, rotasi menjadi 0° dan kartu terangkat 4px. Jangan memutar kartu yang berisi teks panjang.

#### 10.3.8 QuoteBlock

| Atribut | Spesifikasi |
|---|---|
| Purpose | Menonjolkan visi, kutipan, atau statement |
| Anatomy | Teks kutipan, sumber opsional |
| Dimensions | Maksimal 40ch–60ch |
| Spacing | Padding kiri 24px; border kiri 3px Coral |
| Color | Teks Burgundy; border Coral |
| Typography | Lora italic 24–32px; line-height 1.3 |
| Radius | 0 |
| Shadow | Tidak ada |
| Variants | Large, inline |
| States | Statis |
| Responsive | 20–24px mobile |
| Accessibility | Gunakan `<blockquote>`; sumber opsional |

#### 10.3.9 ProductCard

| Atribut | Spesifikasi |
|---|---|
| Purpose | Menampilkan produk perusahaan |
| Anatomy | Gambar 16:10, nama, jenis |
| Dimensions | Grid 3 kolom desktop |
| Spacing | Padding 16px; gap 8px |
| Color | Surface Soft; border Blush |
| Typography | Nama 18px/600; jenis 12px overline |
| Radius | 16px |
| Shadow | `shadow-sm`; hover `shadow-md` |
| Variants | With image, placeholder |
| States | Default, hover, focus |
| Responsive | 1 kolom mobile |
| Accessibility | Alt text; jangan menambahkan fitur yang tidak ada |

#### 10.3.10 RoleList

| Atribut | Spesifikasi |
|---|---|
| Purpose | Menampilkan sepuluh peran organisasi |
| Anatomy | Daftar bernomor visual, nama peran, deskripsi TBD |
| Dimensions | 2 kolom desktop; 1 kolom mobile |
| Spacing | Gap 12px; padding item 12px 0 |
| Color | Border divider; nomor Muted Strong; nama Body |
| Typography | Nama 16px/600; deskripsi 14px |
| Radius | 8px jika item berupa kartu |
| Shadow | Tidak ada |
| Variants | List, card |
| States | Statis |
| Responsive | 1 kolom mobile |
| Accessibility | `<ul>`/`<ol>`; jangan menggambar hierarki baru |

#### 10.3.11 ScreenshotContainer

| Atribut | Spesifikasi |
|---|---|
| Purpose | Menampilkan screenshot implementasi tanpa distorsi |
| Anatomy | Frame netral, gambar, caption |
| Dimensions | 16:10 atau 4:3; lebar penuh |
| Spacing | Padding frame 8px; caption 8px |
| Color | Rose White frame; border Blush |
| Typography | Caption 12px |
| Radius | Frame 12px; gambar 8px |
| Shadow | `shadow-sm` |
| Variants | Single, gallery |
| States | Default, hover (lightbox) |
| Responsive | Full-width mobile |
| Accessibility | `object-fit: contain`; alt text; caption |

#### 10.3.12 StatisticDisplay (Optional)

| Atribut | Spesifikasi |
|---|---|
| Purpose | Menonjolkan angka penting bila tersedia |
| Anatomy | Angka besar, label, konteks |
| Dimensions | Min-width 160px |
| Spacing | Gap 8px |
| Color | Angka Burgundy; label Muted Strong |
| Typography | Angka Lora 40–48px tabular; label 12px overline |
| Radius | — |
| Shadow | — |
| Variants | Inline, card |
| States | Statis |
| Responsive | 2 kolom mobile |
| Accessibility | Angka memiliki konteks; jangan mengarang data |

#### 10.3.13 DocumentPreview (Optional)

| Atribut | Spesifikasi |
|---|---|
| Purpose | Menampilkan pratinjau dokumen tanpa membuat ulang isi |
| Anatomy | Frame 4:3, ikon, label dokumen |
| Dimensions | 4:3 |
| Spacing | Padding 16px |
| Color | Surface Soft; border Blush |
| Typography | Label 14px/600; meta 12px |
| Radius | 12px |
| Shadow | `shadow-sm` |
| Variants | Image, placeholder |
| States | Default, hover |
| Responsive | 1 kolom mobile |
| Accessibility | Alt text; jangan memalsukan dokumen |

#### 10.3.14 ImageGallery

| Atribut | Spesifikasi |
|---|---|
| Purpose | Menampilkan beberapa foto dokumentasi dalam satu komposisi |
| Anatomy | Grid gambar, caption opsional, pemicu lightbox |
| Dimensions | 2–3 kolom desktop; 1 kolom mobile |
| Spacing | Gap 16–24px; caption 8px |
| Color | Frame Rose White; border Blush |
| Typography | Caption 12px Muted Strong |
| Radius | Frame 12px; gambar 8px |
| Shadow | `shadow-sm`; hover `shadow-md` |
| Variants | Grid, masonry ringan, carousel (tidak disarankan) |
| States | Default, hover, focus, selected |
| Responsive | 1 kolom mobile; tanpa horizontal scroll |
| Accessibility | Alt text; urutan DOM logis; lightbox dengan keyboard |

#### 10.3.15 InfographicContainer

| Atribut | Spesifikasi |
|---|---|
| Purpose | Membingkai diagram, flowchart, atau infografis |
| Anatomy | Frame, judul opsional, gambar/diagram, caption |
| Dimensions | Mengikuti konten; maksimal lebar konten 1120px |
| Spacing | Padding 16–24px; caption 8px |
| Color | Frame Rose White; border Blush; aksen Burgundy |
| Typography | Judul 16–20px/600; caption 12px |
| Radius | 16px |
| Shadow | `shadow-sm` |
| Variants | Diagram, flowchart, timeline, data visualization |
| States | Statis; hover hanya jika dapat diperbesar |
| Responsive | `object-fit: contain`; dapat digulir horizontal bila diagram lebar |
| Accessibility | Sediakan teks alternatif/ringkasan; jangan hanya mengandalkan warna |

### 10.4 Interactive Components

#### 10.4.1 PrimaryButton

| Atribut | Spesifikasi |
|---|---|
| Purpose | Aksi utama pada slide, overlay, atau closing |
| Anatomy | Label, ikon opsional, spinner saat loading |
| Dimensions | Tinggi 44px; min-width 120px |
| Spacing | Padding 0 20px; gap 8px |
| Color | Burgundy background; Rose White text; hover `--color-primary-hover`; active `--color-primary-active` |
| Typography | DM Sans 14px/600 |
| Radius | 10px |
| Shadow | `shadow-sm`; hover tetap `shadow-sm` |
| Variants | Primary, inverse (untuk latar gelap), full-width mobile |
| States | Default, hover, focus, active, disabled, loading |
| Responsive | Full-width bila berada di mobile sheet |
| Accessibility | `<button>`; focus ring ganda; `aria-busy` saat loading |

**Focus ring primary:** gunakan `outline: 2px solid var(--color-primary); outline-offset: 2px;` pada latar terang. Pada tombol Burgundy, tambahkan `box-shadow: 0 0 0 2px var(--color-rose-white), 0 0 0 4px var(--color-primary);` agar ring terlihat.

**Disabled:** background Blush, teks Muted Strong, opacity 45%, tanpa shadow. Jangan menghapus tombol dari pohon aksesibilitas; gunakan `disabled`.

#### 10.4.2 SecondaryButton

| Atribut | Spesifikasi |
|---|---|
| Purpose | Aksi sekunder, batal, atau kembali |
| Anatomy | Label, ikon opsional |
| Dimensions | Tinggi 44px; min-width 112px |
| Spacing | Padding 0 20px; gap 8px |
| Color | Transparan; border Burgundy 1px; teks Burgundy; hover Blush |
| Typography | DM Sans 14px/600 |
| Radius | 10px |
| Shadow | Tidak ada; hover `shadow-sm` |
| Variants | Default, inverse, ghost |
| States | Default, hover, focus, active, disabled |
| Responsive | Full-width di mobile sheet |
| Accessibility | Kontras border 3:1; fokus jelas; label aksi |

**Inverse:** border Rose White, teks Rose White, hover `rgba(255,245,245,0.12)`.

#### 10.4.3 IconButton

| Atribut | Spesifikasi |
|---|---|
| Purpose | Aksi ikon tunggal: tutup, previous, next, fullscreen |
| Anatomy | Ikon 20px di area 44px |
| Dimensions | 44×44px |
| Spacing | Padding 10px |
| Color | Ghost; hover Blush; ikon Burgundy/Body |
| Typography | — |
| Radius | 10px; 999px untuk toolbar |
| Shadow | Tidak ada; hover `shadow-sm` |
| Variants | Ghost, solid, inverse |
| States | Default, hover, focus, active, disabled, pressed |
| Responsive | Tetap 44px |
| Accessibility | `aria-label` wajib; `aria-pressed` untuk toggle |

#### 10.4.4 DropdownMenu (Reserved)

| Atribut | Spesifikasi |
|---|---|
| Purpose | Menu pilihan tampilan atau aksi tambahan |
| Anatomy | Trigger, menu, item, separator |
| Dimensions | Menu min-width 200px; max-width 320px; item 44px |
| Spacing | Padding menu 6px; item padding 0 12px |
| Color | Surface raised; border Blush; hover Blush |
| Typography | Item 14px/500 |
| Radius | 12px menu; 8px item |
| Shadow | `shadow-md` |
| Variants | Default, with icons, with separator |
| States | Closed, open, hover, focus, active, disabled |
| Responsive | Full-width di mobile bila perlu |
| Accessibility | `aria-haspopup`, `aria-expanded`; arrow keys, Home/End, Esc |

#### 10.4.5 DetailOverlay / Modal

| Atribut | Spesifikasi |
|---|---|
| Purpose | Menampilkan detail CTA profil atau bulan tanpa meninggalkan presentasi |
| Anatomy | Backdrop, panel, header, body scroll, footer opsional |
| Dimensions | Maksimal 1120px; tinggi maksimal 88dvh |
| Spacing | Header 72px; body padding 32px; footer 72px |
| Color | Panel Rose White; border Blush; backdrop Scrim |
| Typography | Judul Lora 32px; section H3 24px; body 16px |
| Radius | 24px desktop; 0 mobile |
| Shadow | `shadow-lg` |
| Variants | Profile detail, month detail, confirmation (lebih kecil) |
| States | Closed, opening, open, closing |
| Responsive | Full-screen sheet di <768px |
| Accessibility | `role="dialog"`, `aria-modal`, `aria-labelledby`; focus trap; Esc; return focus |

**Animasi:** backdrop fade 200ms; panel opacity + translateY(12px) + scale(0.98→1) selama 320ms. Saat menutup, 200ms. Reduced motion: instan.

**Latar belakang:** saat overlay terbuka, konten presentasi harus `inert` atau tidak dapat difokuskan. Scroll body dikunci.

#### 10.4.6 Tooltip

| Atribut | Spesifikasi |
|---|---|
| Purpose | Menjelaskan ikon atau kontrol singkat |
| Anatomy | Teks 1–2 baris, panah opsional |
| Dimensions | Maksimal 240px |
| Spacing | Padding 6px 10px |
| Color | Background `var(--color-body)`; teks Rose White |
| Typography | DM Sans 12px/1.4 |
| Radius | 6px |
| Shadow | `shadow-md` |
| Variants | Top, bottom, left, right |
| States | Hidden, visible |
| Responsive | Di perangkat sentuh, gunakan label permanen atau aria-label |
| Accessibility | Tidak untuk informasi penting; dismiss Esc; `aria-describedby` |

#### 10.4.7 Badge

| Atribut | Spesifikasi |
|---|---|
| Purpose | Menandai kategori, status, atau tipe |
| Anatomy | Teks pendek, ikon opsional |
| Dimensions | Tinggi 24px |
| Spacing | Padding 0 8px; gap 4px |
| Color | Lihat varian |
| Typography | DM Sans 12px/600 |
| Radius | 999px |
| Shadow | Tidak ada |
| Variants | Neutral, accent, success, warning, info, outline |
| States | Default, hover (jika interaktif) |
| Responsive | Tetap 24px; teks tidak dipotong |
| Accessibility | Status disertai teks, bukan warna saja |

**Varian warna:**

| Varian | Background | Teks |
|---|---|---|
| Neutral | Blush | Burgundy |
| Accent | Crimson | Rose White |
| Success | Success strong | Rose White |
| Warning | Warning strong | Rose White |
| Info | Info strong | Rose White |
| Outline | Transparan; border Soft Rose | Body |

#### 10.4.8 Tabs (Reserved)

| Atribut | Spesifikasi |
|---|---|
| Purpose | Mengelompokkan konten dalam satu area |
| Anatomy | Tab list, tab, panel |
| Dimensions | Tinggi 44px; gap 24px |
| Spacing | Padding 0 4px |
| Color | Aktif Burgundy; underline 2px; tidak aktif Muted Strong |
| Typography | 14px/600 |
| Radius | 0 |
| Shadow | Tidak ada |
| Variants | Underline, pill |
| States | Default, hover, focus, active, disabled |
| Responsive | Scroll horizontal bila tab banyak; jangan memotong label |
| Accessibility | `role="tablist"`, `aria-selected`, arrow keys, panel terkait |

#### 10.4.9 Accordion (Reserved)

| Atribut | Spesifikasi |
|---|---|
| Purpose | Menyembunyikan detail panjang |
| Anatomy | Header tombol, ikon plus/minus, panel |
| Dimensions | Header 48px |
| Spacing | Padding header 0 4px; panel padding-bottom 16px |
| Color | Border divider; header Body; ikon Burgundy |
| Typography | Header 16px/600; body 16px/1.65 |
| Radius | 0 |
| Shadow | Tidak ada |
| Variants | Single, multiple |
| States | Collapsed, expanded, hover, focus, disabled |
| Responsive | Tetap satu kolom |
| Accessibility | `aria-expanded`, `aria-controls`; panel `role="region"` |

#### 10.4.10 Toggle (Reserved)

| Atribut | Spesifikasi |
|---|---|
| Purpose | Mengaktifkan/mematikan preferensi |
| Anatomy | Track, knob, label |
| Dimensions | Track 44×24px; knob 20px |
| Spacing | Gap label 8px |
| Color | Off Blush; on Burgundy; knob Rose White |
| Typography | Label 14px/500 |
| Radius | 999px |
| Shadow | Inset halus pada track |
| Variants | Default, with label |
| States | Off, on, hover, focus, disabled |
| Responsive | Target sentuh 44px |
| Accessibility | `role="switch"`, `aria-checked`, label terkait |

#### 10.4.11 ConfirmationDialog

| Atribut | Spesifikasi |
|---|---|
| Purpose | Konfirmasi tindakan yang berdampak |
| Anatomy | Judul, pesan, aksi batal, aksi konfirmasi |
| Dimensions | Maksimal 480px |
| Spacing | Padding 24px; gap 16px |
| Color | Rose White; border Blush; aksi destruktif Crimson |
| Typography | Judul H4 20px; body 16px |
| Radius | 24px |
| Shadow | `shadow-lg` |
| Variants | Neutral, destructive |
| States | Closed, open |
| Responsive | Full-width minus 32px di mobile |
| Accessibility | Focus trap; fokus awal pada batal; Esc; return focus |

#### 10.4.12 Toast / Notification

| Atribut | Spesifikasi |
|---|---|
| Purpose | Memberi umpan balik singkat |
| Anatomy | Ikon, pesan, tombol tutup |
| Dimensions | Maksimal 360px |
| Spacing | Padding 16px; gap 12px |
| Color | Rose White; border Blush; ikon semantic strong |
| Typography | 14px/1.5 |
| Radius | 12px |
| Shadow | `shadow-lg` |
| Variants | Info, success, warning, error |
| States | Entering, visible, exiting |
| Responsive | Top-center mobile; bottom-right desktop |
| Accessibility | `aria-live="polite"`; pause saat hover/focus; tutup 44px |

#### 10.4.13 Lightbox

| Atribut | Spesifikasi |
|---|---|
| Purpose | Menampilkan gambar bukti pada ukuran penuh tanpa meninggalkan presentasi |
| Anatomy | Backdrop, gambar, counter, caption, tombol tutup, navigasi sebelumnya/berikutnya |
| Dimensions | Gambar maksimal 90vw × 78vh; panel maksimal 1200px |
| Spacing | Padding backdrop 24px; jarak caption 12px dari gambar |
| Color | Backdrop Scrim Strong `rgba(41,37,36,0.92)`; teks dan ikon Rose White |
| Typography | Counter 14px/500 tabular; caption 14px/1.5, Rose White 80%, maksimal 720px |
| Radius | Gambar 8px; tombol 999px |
| Shadow | `shadow-lg` pada gambar |
| Variants | Single image; gallery dengan navigasi |
| States | Closed, opening, open, closing; tombol hover/focus/disabled |
| Responsive | Full-screen di <768px; tombol tetap 44px; caption boleh di bawah gambar |
| Accessibility | `role="dialog"`, `aria-modal`, `aria-label`; focus trap; Esc menutup; panah kiri/kanan; counter diumumkan; fokus kembali ke pemicu |

**Aturan:** gunakan `object-fit: contain`; jangan menambahkan browser chrome palsu, filter, atau overlay warna pada gambar. Navigasi hanya muncul bila gambar lebih dari satu. Maksimal tiga gambar pendukung per lightbox agar tidak menjadi galeri yang berat.

### 10.5 Feedback Components

#### 10.5.1 LoadingIndicator

| Atribut | Spesifikasi |
|---|---|
| Purpose | Menandakan proses memuat konten atau aksi |
| Anatomy | Spinner 24px; label opsional; skeleton untuk area konten |
| Dimensions | Spinner 24px; 16px di dalam tombol; skeleton mengikuti ukuran konten |
| Spacing | Gap 8px spinner–label; padding skeleton 16px |
| Color | Spinner Burgundy, track Blush; skeleton base Blush, highlight Rose White |
| Typography | Label 14px/500 Body; teks pembaca layar 14px |
| Radius | Spinner 999px; skeleton 8px |
| Shadow | Tidak ada |
| Variants | Inline spinner, block spinner, skeleton |
| States | Loading |
| Responsive | Spinner tetap 24px; skeleton full-width |
| Accessibility | `aria-busy="true"` pada region; teks “Memuat” untuk pembaca layar; reduced motion menampilkan state statis |

#### 10.5.2 EmptyState

| Atribut | Spesifikasi |
|---|---|
| Purpose | Menyatakan data belum tersedia tanpa mengarang isi |
| Anatomy | Ikon 32px, judul, deskripsi, aksi opsional |
| Dimensions | Min-height 240px; lebar maksimal 480px |
| Spacing | Padding 32px desktop, 24px tablet, 20px mobile; gap 12px |
| Color | Background Surface Soft; border dashed Soft Rose; ikon Muted Strong; judul Burgundy |
| Typography | Judul H4 20px/600; deskripsi 14px/1.5 Muted Strong |
| Radius | 16px |
| Shadow | Tidak ada |
| Variants | Inline, panel, per-bulan |
| States | Empty |
| Responsive | Padding 20px di mobile; teks tetap terbaca |
| Accessibility | Ikon `aria-hidden`; teks “Data belum tersedia” jelas; tidak memakai warna saja |

#### 10.5.3 ErrorState

| Atribut | Spesifikasi |
|---|---|
| Purpose | Menjelaskan kegagalan dan menawarkan pemulihan |
| Anatomy | Ikon alert 32px, judul, body, tombol coba lagi |
| Dimensions | Lebar maksimal 520px; padding 24px |
| Spacing | Gap 12px; tombol berjarak 16px dari body |
| Color | Background error surface 10%; border Error; ikon Error strong; judul Burgundy |
| Typography | Judul 18px/600; body 14px/1.5 Body |
| Radius | 16px |
| Shadow | Tidak ada |
| Variants | Inline, panel penuh |
| States | Error |
| Responsive | Satu kolom; tombol full-width di mobile |
| Accessibility | `role="alert"`; fokus ke judul bila error muncul setelah aksi; teks error strong; bukan hanya warna |

#### 10.5.4 SuccessMessage

| Atribut | Spesifikasi |
|---|---|
| Purpose | Mengonfirmasi aksi berhasil |
| Anatomy | Ikon check 20px, teks |
| Dimensions | Auto; lebar maksimal 480px |
| Spacing | Padding 12px 16px; gap 8px |
| Color | Background success surface 10%; border Success; ikon Success strong; teks Body |
| Typography | 14px/1.5 |
| Radius | 12px |
| Shadow | Tidak ada |
| Variants | Inline, toast |
| States | Success |
| Responsive | Full-width di mobile |
| Accessibility | `role="status"`; `aria-live="polite"`; jangan menutup otomatis kurang dari 4 detik |

#### 10.5.5 SkipLink

| Atribut | Spesifikasi |
|---|---|
| Purpose | Melewati navigasi dan langsung menuju konten utama |
| Anatomy | Tautan teks |
| Dimensions | Tinggi 44px; padding 0 16px |
| Spacing | Fixed 8px dari atas dan kiri; z-index 90 |
| Color | Burgundy background; Rose White text; ring Soft Rose |
| Typography | 14px/600 |
| Radius | 10px |
| Shadow | `shadow-sm` |
| Variants | Satu varian |
| States | Hidden, focus |
| Responsive | Sama di semua ukuran |
| Accessibility | Elemen fokus pertama; memindahkan fokus ke `<main>`; label “Lewati ke konten utama” |

#### 10.5.6 LiveRegion

| Atribut | Spesifikasi |
|---|---|
| Purpose | Mengumumkan perubahan slide atau status |
| Anatomy | Teks tersembunyi secara visual |
| Dimensions | Visually hidden (`sr-only`) |
| Spacing | Tidak ada |
| Color | Tidak terlihat |
| Typography | Tidak terlihat |
| Radius | 0 |
| Shadow | Tidak ada |
| Variants | Polite, assertive (hanya untuk error) |
| States | Updated |
| Responsive | Sama di semua ukuran |
| Accessibility | `aria-live="polite"`, `aria-atomic="true"`, `aria-relevant="additions text"`; jangan mengumumkan seluruh isi slide |

#### 10.5.7 Skeleton

| Atribut | Spesifikasi |
|---|---|
| Purpose | Menjaga struktur selama konten dimuat |
| Anatomy | Blok yang meniru ukuran konten akhir |
| Dimensions | Mengikuti konten; baris teks 12–20px |
| Spacing | Gap 8px; radius 8px |
| Color | Base Blush; highlight Rose White; shimmer 1.4s |
| Typography | — |
| Radius | 8px |
| Shadow | Tidak ada |
| Variants | Text, card, image |
| States | Loading |
| Responsive | Full-width; jumlah baris menyesuaikan |
| Accessibility | `aria-hidden="true"`; parent `aria-busy`; reduced motion statis |

#### 10.5.8 ProgressBar

| Atribut | Spesifikasi |
|---|---|
| Purpose | Menunjukkan posisi atau progres presentasi |
| Anatomy | Track 4px, fill, label opsional |
| Dimensions | Track 96–120px; fill mengikuti persentase |
| Spacing | Gap 8px dari counter |
| Color | Track Blush; fill Burgundy |
| Typography | 12px/500 tabular |
| Radius | 999px |
| Shadow | Tidak ada |
| Variants | Linear, segmented 12 tick |
| States | Determinate |
| Responsive | Segmented disembunyikan di mobile bila sempit |
| Accessibility | `role="progressbar"`; `aria-valuemin="1"`, `aria-valuemax="12"`, `aria-valuenow`; label “Slide 4 dari 12” |

**Aturan empty state:** gunakan untuk bulan tanpa kegiatan, aset yang belum tersedia, atau data yang belum diisi. Jangan menampilkan contoh kegiatan yang terlihat nyata.

### 10.6 Aturan Komposisi Komponen

1. Maksimal dua tombol aksi dalam satu area; satu primary, satu secondary.
2. Jangan menaruh kartu di dalam kartu di dalam kartu.
3. Gunakan divider hanya jika hierarki tidak cukup jelas.
4. Satu komponen hanya boleh memiliki satu aksen kuat.
5. Jangan mencampur radius berbeda dalam satu kartu; outer 16px, inner 10px.
6. Jangan menambahkan shadow pada elemen yang sudah memiliki border tebal.
7. Jangan membuat komponen interaktif tanpa state fokus.
8. Jangan menempatkan teks di atas gambar tanpa scrim yang memadai.
9. Jangan menggunakan ikon sebagai satu-satunya label untuk aksi penting.
10. Komponen harus tetap berfungsi tanpa hover.

---

## 11. Shape & Effect System

### 11.1 Border Radius

| Token | Nilai | Penggunaan |
|---|---:|---|
| `--radius-xs` | 4px | Checkbox, indikator kecil |
| `--radius-sm` | 6px | Input, tooltip, label kecil |
| `--radius-md` | 10px | Tombol, thumbnail, gambar inline |
| `--radius-lg` | 16px | Kartu, panel kecil |
| `--radius-xl` | 24px | Overlay, modal, panel besar |
| `--radius-2xl` | 32px | Permukaan besar khusus |
| `--radius-full` | 9999px | Pill, badge, node timeline |

**Aturan:**

- Jangan menggunakan radius lebih dari 24px pada kartu konten.
- Jangan mencampur radius 4px dan 24px dalam satu komponen.
- Kartu luar 16px; gambar di dalamnya 10px.
- Thumbnail 10px; frame gambar 12px.
- Pill hanya untuk toolbar, badge, dan tombol berbentuk pil.

### 11.2 Border System

| Jenis | Nilai | Penggunaan |
|---|---|---|
| Default | `1px solid var(--color-border)` | Kartu, thumbnail, toolbar |
| Strong | `2px solid var(--color-primary)` | Selected, active, fokus dekoratif |
| Soft strong | `1px solid var(--color-border-strong)` | Hover, pemisah yang lebih terlihat |
| Inverse | `1px solid rgba(255,245,245,0.24)` | Di atas Burgundy |
| Dashed | `1px dashed var(--color-border-strong)` | Placeholder |
| Divider | `1px solid rgba(254,226,226,0.8)` | Pemisah halus |

**Aturan:** jangan memakai border ganda. Jika kartu sudah memiliki border, jangan tambahkan outline dekoratif permanen.

### 11.3 Shadow System

| Token | Nilai | Penggunaan |
|---|---|---|
| `--shadow-sm` | `0 1px 2px rgba(127,29,29,0.06), 0 1px 3px rgba(41,37,36,0.04)` | Kartu default, thumbnail hover |
| `--shadow-md` | `0 8px 24px -12px rgba(127,29,29,0.20), 0 2px 8px -4px rgba(41,37,36,0.06)` | Toolbar, dropdown, kartu hover |
| `--shadow-lg` | `0 24px 56px -28px rgba(127,29,29,0.28), 0 8px 20px -12px rgba(41,37,36,0.10)` | Overlay, modal, lightbox |
| `--shadow-ambient` | `0 0 0 1px rgba(254,226,226,0.65), 0 32px 80px -40px rgba(127,29,29,0.24)` | Panel besar, cover |

**Aturan:**

- Shadow tidak boleh hitam pekat.
- Jangan memakai shadow pada teks.
- Jangan menumpuk dua shadow besar pada satu elemen.
- Shadow hanya untuk menunjukkan elevasi, bukan dekorasi.
- Pada latar Blush, gunakan border sebagai pemisah utama; shadow tetap tipis.

### 11.4 Elevation

| Lapisan | Elevasi | Shadow | Contoh |
|---|---:|---|---|
| Canvas | 0 | Tidak ada | Slide utama |
| Sidebar | 1 | Border | Panel navigasi |
| Card | 1 | `shadow-sm` | Kartu konten |
| Thumbnail aktif | 2 | `shadow-sm` | Preview slide aktif |
| Toolbar | 3 | `shadow-md` | Kontrol presentasi |
| Dropdown | 3 | `shadow-md` | Menu |
| Modal | 4 | `shadow-lg` | Detail overlay |
| Lightbox | 5 | `shadow-lg` | Gambar penuh |
| Toast | 5 | `shadow-lg` | Notifikasi |

### 11.5 Gradient

Gradient hanya digunakan untuk:

1. **Cover wash:** `linear-gradient(135deg, var(--color-rose-white) 0%, var(--color-blush) 100%)` pada area latar cover, maksimal 40% luas slide.
2. **Scrim:** overlay gelap transparan untuk keterbacaan teks di atas gambar.
3. **Progress fill:** opsional, dua stop Burgundy ke Crimson, hanya jika tetap kontras.

**Dilarang:**

- Gradient pada teks.
- Gradient pada tombol.
- Gradient multi-warna di luar palet.
- Gradient yang menutupi foto.
- Gradient sebagai pengganti hierarki.

### 11.6 Blur dan Transparansi

| Elemen | Nilai | Catatan |
|---|---|---|
| Toolbar | `rgba(255,245,245,0.94)` + `blur(12px)` | Teks tetap kontras |
| Backdrop overlay | `rgba(41,37,36,0.52)` + `blur(4px)` | Fokus pada panel |
| Backdrop lightbox | `rgba(41,37,36,0.92)` | Hampir opak |
| Kartu | Tidak transparan | Jangan gunakan glassmorphism |
| Tooltip | Opak `var(--color-body)` | Teks jelas |

**Aturan:** transparansi tidak boleh menurunkan kontras teks di bawah 4.5:1. Jika ragu, gunakan permukaan opak.

### 11.7 Divider dan Garis Editorial

- Divider standar: 1px Blush, margin 24px.
- Garis editorial: 2px Burgundy, lebar 48–96px, digunakan sebagai aksen judul.
- Jangan memakai garis penuh selebar slide kecuali sebagai pemisah section.
- Jangan memakai garis putus-putus kecuali placeholder.
- Garis tidak boleh menyerupai border tabel yang ramai.

### 11.8 Frame Gambar

| Elemen | Spesifikasi |
|---|---|
| Frame luar | Rose White, border 1px Blush, radius 12px, padding 8px |
| Gambar | Radius 8px, `object-fit: cover` atau `contain` |
| Caption | Di luar frame, 12px, Muted Strong |
| Shadow | `shadow-sm`; hover `shadow-md` |
| Rasio | Mengikuti aset; jangan memaksa crop yang memotong teks |

### 11.9 Texture

- Tidak digunakan pada v1.
- Jika ditambahkan di masa depan, tekstur harus halus (opacity ≤3%), tidak mengurangi kontras, dan tidak menutupi teks.
- Tekstur tidak boleh menjadi pengganti hierarki atau bukti visual.

### 11.10 Shape & Effect Do & Don't

| Do | Don't |
|---|---|
| Gunakan radius 10–16px untuk kartu | Membuat semua elemen pill |
| Gunakan border tipis sebagai pemisah | Menambahkan border ganda |
| Gunakan shadow lembut untuk elevasi | Menggunakan shadow hitam tebal |
| Gunakan gradient hanya pada cover/scrim | Menggunakan gradient pada teks/tombol |
| Gunakan blur hanya pada toolbar/backdrop | Membuat kartu glassmorphism |
| Gunakan garis Burgundy sebagai aksen | Memenuhi slide dengan garis dekoratif |
| Pertahankan frame gambar netral | Memberi filter warna berlebihan pada bukti |

---

## 12. Iconography & Imagery System

### 12.1 Prinsip Ikonografi

- Gunakan **minimal line icons** dengan karakter bersih, konsisten, ringan, dan profesional.
- Satu keluarga ikon untuk seluruh website: **Lucide** (open source).
- Jangan mencampur ikon outline dengan ikon filled, emoji, atau ilustrasi 3D.
- Ikon mendukung teks, bukan menggantikan teks penting.
- Ikon harus memiliki makna yang jelas dalam konteks Indonesia dan presentasi formal.

### 12.2 Spesifikasi Ikon

| Atribut | Spesifikasi |
|---|---|
| ViewBox | 24×24 |
| Stroke | 1.75px; konsisten di semua ikon |
| Line cap | Round |
| Line join | Round |
| Ukuran | 16px inline; 20px default; 24px navigasi; 32px empty state; 40px fitur |
| Warna | `currentColor`; mengikuti teks atau token |
| Alignment | Center secara optik; gap 8px dari teks |
| Latar | Transparan; tile Blush hanya untuk ikon fitur |
| Rotasi | 0°; jangan memutar ikon kecuali chevron |
| Animasi | Hanya opacity/translate 2px; tidak berputar terus-menerus |

**Aturan:** ikon 16px tidak boleh menjadi satu-satunya kontrol. Target sentuh tetap 44×44px.

### 12.3 Pemetaan Ikon

| Area | Ikon Lucide | Penggunaan |
|---|---|---|
| Cover | `presentation` | Judul presentasi |
| Latar Belakang | `book-open` | Konteks dan pendidikan |
| Sejarah | `history` | Perjalanan perusahaan |
| Profil Perusahaan | `building-2` | Identitas perusahaan |
| Visi & Misi | `target` | Arah dan tujuan |
| Logo & Filosofi | `shapes` | Makna bentuk |
| Struktur Organisasi | `network` | Peran dan hubungan |
| Produk | `package` | Produk perusahaan |
| Perjalanan PKL | `calendar-days` | Timeline bulan |
| Tools | `wrench` | Aplikasi dan alat |
| Instalasi | `terminal` | Proses teknis |
| UI/UX | `pen-tool` | Perancangan desain |
| Implementasi | `monitor-check` | Hasil website |
| Pembelajaran | `graduation-cap` | Refleksi |
| Kesimpulan | `check-circle-2` | Ringkasan |
| Closing | `message-circle` | Diskusi |
| Previous | `arrow-left` | Navigasi |
| Next | `arrow-right` | Navigasi |
| Fullscreen | `maximize` / `minimize` | Mode layar |
| Close | `x` | Tutup overlay |
| Sidebar | `panel-left` | Toggle navigasi |
| External | `arrow-up-right` | Tautan keluar |
| Image placeholder | `image` | Aset belum tersedia |
| Error | `alert-circle` | Kesalahan |
| Success | `check-circle-2` | Berhasil |
| Warning | `triangle-alert` | Peringatan |
| Info | `info` | Informasi |

**Catatan:** ikon di atas adalah usulan antarmuka, bukan konten laporan. Jangan menambahkan ikon yang menyiratkan klaim atau data yang belum ada.

### 12.4 Aturan Penggunaan Ikon

1. Ikon 20px untuk tombol dan item navigasi.
2. Ikon 16px untuk inline dengan teks 14–16px.
3. Ikon 24px untuk header atau aksi utama.
4. Ikon 32–40px hanya untuk empty state atau fitur besar.
5. Jangan memakai ikon sebagai pengganti judul section.
6. Jangan memakai dua ikon berbeda untuk fungsi yang sama.
7. Jangan memberi warna berbeda pada ikon dalam satu grup.
8. Ikon dekoratif harus `aria-hidden="true"`.
9. Ikon bermakna harus memiliki label teks atau `aria-label`.
10. Jangan menggunakan emoji sebagai ikon antarmuka.

### 12.5 Prinsip Fotografi

Fotografi dokumenter autentik menjadi prioritas utama. Foto harus:

- berasal dari dokumentasi kegiatan nyata;
- menunjukkan lingkungan kerja, proses, atau hasil;
- memiliki pencahayaan wajar;
- tidak melalui filter warna berlebihan;
- didukung caption yang menjelaskan konteks;
- tidak dipalsukan atau diganti stok generik.

**Urutan prioritas aset visual:**

1. Foto dokumentasi kegiatan PKL.
2. Screenshot hasil implementasi.
3. Gambar struktur organisasi dan produk resmi.
4. Logo resmi.
5. Gambar Figma.
6. Placeholder jujur bila aset belum tersedia.

### 12.6 Rasio dan Dimensi Gambar

| Jenis aset | Rasio | Perlakuan | Dimensi minimum |
|---|---|---|---|
| Logo sekolah/perusahaan | 1:1 atau bebas | `contain`; jangan crop | 512×512px |
| Struktur organisasi | 16:9 atau 4:3 | `contain`; teks terbaca | 1600px lebar |
| Foto produk | 16:10 | `cover` dengan focal point | 1200px lebar |
| Foto tools | 4:3 | `cover`; caption di luar | 1200px lebar |
| Foto instalasi | 4:3 | `cover`; jangan potong terminal | 1200px lebar |
| Gambar Figma | 16:10 atau 16:9 | `contain`; seluruh frame | 1920px lebar |
| Screenshot implementasi | 16:10 atau 4:3 | `contain` atau `cover` | 1600px lebar |
| Foto kegiatan | 4:3 atau 3:2 | `cover`; caption konteks | 1200px lebar |
| Empty state | 1:1 | Ikon, bukan foto | — |

### 12.7 Cropping dan Focal Point

- Tentukan focal point sebelum crop: wajah, layar, atau objek utama.
- Jangan memotong teks pada screenshot atau terminal.
- Jangan memotong logo.
- Untuk foto kegiatan, pertahankan konteks ruangan; jangan crop terlalu dekat.
- Gunakan `object-position` untuk menjaga focal point.
- Uji crop pada rasio 16:10, 4:3, dan 1:1.
- Jangan menggunakan crop yang membuat foto terlihat seperti stok.

### 12.8 Treatment dan Caption

- Tidak ada duotone, vignette berat, atau filter warna.
- Border frame 1px Blush; radius 8–12px.
- Caption 12px, Muted Strong, di luar gambar.
- Caption maksimal dua baris; jelaskan konteks, bukan mengulang alt text.
- Jangan menaruh caption di atas area penting gambar.
- Untuk screenshot, caption menyebut halaman/fitur hanya jika informasinya tersedia.

### 12.9 Ritme Collage

- Gunakan 6 slot awal; tambah/kurangi sesuai materi.
- Variasi ukuran: besar 2 kolom, sedang 1 kolom, kecil 1 kolom.
- Rotasi −2° sampai +2°; hover menjadi 0°.
- Kedalaman: z-index 1–3; jangan menutupi teks.
- Gap 16–24px; padding kartu 8px.
- Pada mobile: satu kolom, rotasi 0°, tanpa overlap.
- Jangan mengulang komposisi yang sama di Slide 06, 07, dan 09.

### 12.10 Penggunaan Logo

- Gunakan hanya file resmi yang diberikan.
- Jangan menggambar ulang, mengubah warna, atau menambahkan efek.
- Clear space minimal 0.5× tinggi logo.
- Ukuran digital minimum 32px tinggi.
- Tempatkan di atas Rose White atau Blush; jangan di atas foto tanpa panel.
- Jika belum tersedia, gunakan placeholder berlabel, bukan logo rekaan.
- Logo sekolah dan perusahaan memiliki status `TBD` sampai file diberikan.

### 12.11 Sistem Placeholder

Placeholder wajib:

- memiliki rasio yang sama dengan aset final;
- menampilkan label aset dan status “Belum tersedia”;
- menampilkan dimensi yang disarankan;
- menggunakan border dashed Soft Rose, background Surface Soft;
- menampilkan ikon `image` 24px;
- mudah diganti tanpa mengubah layout;
- tidak terlihat seperti screenshot atau foto asli.

**Dilarang:**

- Membuat logo sendiri.
- Menggunakan screenshot acak dari internet.
- Menggunakan foto stok yang menyamar sebagai dokumentasi.
- Menampilkan data contoh yang terlihat nyata.
- Mengisi placeholder dengan teks yang seolah-olah final.

### 12.12 Screenshot dan Gambar Figma

- Screenshot adalah bukti; jangan diwarnai ulang.
- Gunakan frame netral Rose White dengan border Blush.
- `object-fit: contain` untuk Figma dan screenshot yang memiliki teks.
- Jangan menambahkan browser chrome palsu.
- Jangan menambahkan overlay warna yang mengubah bukti.
- Slide 08 hanya menampilkan satu gambar utama.
- Gambar Figma boleh memiliki palet berbeda; itu bukan pelanggaran color system.

### 12.13 Editorial Graphics

| Elemen | Aturan |
|---|---|
| Timeline | Garis 2px; node bulat; label DM Sans; active Burgundy |
| Flowchart | Kotak radius 10px; panah 1.5px; maksimal 6 langkah |
| Diagram | Label langsung; hindari legend berlebihan |
| Infografis | Angka besar Lora; label 12px; warna dari palet |
| Process illustration | Urutan jelas; tidak boleh menyerupai tombol interaktif |
| Data visualization | Gunakan palet data Bagian 5.12; label sumbu 12px |

**Aturan:** setiap elemen grafis harus memiliki fungsi informatif. Jika hanya dekoratif, hapus.

### 12.14 Alt Text

- Alt text menjelaskan isi dan fungsi gambar.
- Logo: “Logo SMK TI Bali Global Denpasar” atau “Placeholder logo sekolah”.
- Screenshot: “Screenshot halaman …” hanya jika nama halaman diketahui.
- Foto kegiatan: “Dokumentasi kegiatan … bulan …” hanya jika data tersedia.
- Gambar dekoratif: `alt=""`.
- Placeholder: “Placeholder gambar struktur organisasi, belum tersedia”.
- Jangan memulai alt text dengan “Gambar” atau “Foto” jika konteks sudah jelas.

### 12.15 Performa Gambar

- Gunakan WebP/AVIF dengan fallback JPG/PNG.
- Sediakan `width`/`height` atau `aspect-ratio`.
- Gunakan `loading="lazy"` untuk gambar di luar viewport awal.
- Gunakan `fetchpriority="high"` hanya untuk aset kritis.
- Jangan memuat semua gambar sekaligus.
- Kompres sebelum unggah; hindari file mentah besar.
- Uji kualitas pada proyektor dan mobile.

### 12.16 Imagery Do & Don't

| Do | Don't |
|---|---|
| Gunakan dokumentasi autentik | Menggunakan stok generik |
| Beri caption konteks | Menaruh caption di atas gambar |
| Pertahankan warna asli screenshot | Mewarnai ulang bukti |
| Gunakan placeholder jujur | Membuat logo/foto palsu |
| Variasikan crop dan ukuran | Mengulang crop yang sama |
| Jaga teks pada screenshot tetap terbaca | Memotong terminal atau judul halaman |
| Gunakan satu keluarga ikon | Mencampur outline, filled, dan emoji |

---

## 13. Motion & Interaction System

### 13.1 Prinsip Motion

1. **Purposeful:** gerak membantu orientasi, bukan menarik perhatian.
2. **Subtle:** perubahan kecil, tidak dramatis.
3. **Fast:** navigasi tidak terasa diperlambat.
4. **Consistent:** durasi dan easing sama di seluruh website.
5. **Accessible:** reduced motion dihormati.
6. **Performant:** hanya `transform` dan `opacity`.

### 13.2 Motion Tokens

| Token | Nilai | Penggunaan |
|---|---|---|
| `--duration-fast` | 120ms | Fokus, tooltip, press, opacity |
| `--duration-normal` | 200ms | Hover, warna, border, backdrop |
| `--duration-slow` | 320ms | Slide, panel, drawer, lightbox |
| `--duration-editorial` | 480ms | Reveal cover, stagger maksimal |
| `--easing-standard` | `cubic-bezier(0.2, 0, 0, 1)` | Gerak umum |
| `--easing-emphasized` | `cubic-bezier(0.16, 1, 0.3, 1)` | Masuk panel/slide |
| `--easing-exit` | `cubic-bezier(0.4, 0, 1, 1)` | Keluar panel |

### 13.3 Tabel Transisi

| Interaksi | Properti | Durasi | Easing | Catatan |
|---|---|---|---|---|
| Hover tombol/kartu | background, border, shadow, transform | 200ms | standard | Translasi maksimal 2px |
| Press | transform, background | 120ms | standard | Translasi 1px |
| Fokus | outline, box-shadow | 120ms | standard | Tidak boleh hilang |
| Perpindahan slide | opacity, transform | 320ms | emphasized | 24px, arah navigasi |
| Backdrop overlay | opacity | 200ms | standard | Scrim |
| Panel overlay | opacity, transform | 320ms | emphasized | 12px + scale 0.98 |
| Lightbox | opacity, transform | 320ms | emphasized | Scale 0.98 |
| Drawer sidebar | transform | 320ms | emphasized | Dari kiri |
| Progress | width | 200ms | standard | Tidak bounce |
| Accordion | height/opacity | 200ms | standard | Gunakan grid-template-rows |
| Toast masuk | opacity, transform | 200ms | emphasized | 8px |
| Toast keluar | opacity | 120ms | exit | — |
| Stagger konten | opacity, transform | 200ms/item | emphasized | Delay 40ms, maksimal 6 item |

### 13.4 Transisi Slide

```text
Slide keluar: opacity 1 → 0, translateX 0 → -24px (next) atau +24px (prev)
Slide masuk:  opacity 0 → 1, translateX +24px → 0 (next) atau -24px → 0 (prev)
Durasi:       320ms
Easing:       emphasized
```

- Arah transisi mengikuti navigasi.
- Jangan memakai 3D, flip, atau zoom besar.
- Konten di dalam slide boleh memiliki stagger maksimal 6 item.
- Reduced motion: langsung tampil tanpa translasi.
- Jangan memicu transisi saat pengguna mengetik di input (jika ada).

### 13.5 Stagger dan Reveal

- Gunakan stagger hanya pada slide masuk pertama, bukan setiap kali fokus berubah.
- Delay 40ms per item; maksimal 6 item.
- Item: judul, lead, blok konten, kartu utama.
- Jangan membuat teks per kata muncul satu per satu.
- Jangan menunda konten lebih dari 480ms total.
- Reduced motion: semua item langsung terlihat.

### 13.6 Hover dan Press

**Hover:**

- Tombol: perubahan warna + shadow tipis.
- Kartu interaktif: border Soft Rose + shadow-md + translateY(-2px).
- Thumbnail: border Soft Rose + shadow-sm.
- Gambar dalam kartu: scale 1.02 maksimal, hanya jika tidak memotong teks.
- Ikon: perubahan warna, bukan rotasi.

**Press:**

- Translasi 1px ke bawah.
- Warna lebih dalam.
- Jangan memakai scale 0.9 yang membuat teks blur.
- Feedback harus terasa dalam 120ms.

### 13.7 Overlay, Lightbox, dan Drawer

**Overlay:**

- Backdrop fade 200ms.
- Panel masuk 320ms dengan opacity + translateY(12px) + scale(0.98→1).
- Panel keluar 200ms.
- Fokus pindah ke dalam; focus trap aktif.
- Esc dan tombol tutup bekerja.

**Lightbox:**

- Backdrop fade 200ms.
- Gambar fade + scale 0.98→1 selama 320ms.
- Tombol navigasi tidak beranimasi berlebihan.
- Fokus pada tombol tutup.

**Drawer:**

- Masuk dari kiri 320ms.
- Backdrop fade 200ms.
- Fokus pindah ke drawer; Esc menutup.
- Setelah tutup, fokus kembali ke toggle.

### 13.8 Progress dan Loading

- Progress bar bergerak 200ms, tanpa bounce.
- Spinner berputar 800ms linear, hanya saat loading.
- Skeleton shimmer 1.4s, halus; reduced motion: statis.
- Jangan menampilkan spinner penuh layar untuk konten yang sudah ada.
- Tombol loading menampilkan spinner 16px dan teks “Memproses…”.

### 13.9 Reduced Motion

```css
@media (prefers-reduced-motion: reduce) {
  *,
  *::before,
  *::after {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
    scroll-behavior: auto !important;
  }
}
```

**Yang harus tetap terjadi:**

- Perubahan state tetap terlihat.
- Fokus tetap pindah.
- Overlay tetap terbuka/tertutup.
- Konten tidak disembunyikan.
- Tidak ada translasi/scale yang menyebabkan disorientasi.

### 13.10 Performa Motion

- Animasi hanya pada `transform` dan `opacity`.
- Jangan menganimasikan `width`, `height`, `top`, `left`, atau `box-shadow` secara terus-menerus.
- Gunakan `will-change` hanya pada elemen yang benar-benar beranimasi, lalu hapus.
- Jangan menambahkan library animasi berat.
- Uji pada perangkat kelas menengah.
- Pastikan tidak ada layout shift saat animasi.

### 13.11 Motion Do & Don't

| Do | Don't |
|---|---|
| Gunakan 120–320ms | Menggunakan animasi >500ms untuk navigasi |
| Gunakan transform/opacity | Menganimasikan width/height |
| Gunakan stagger maksimal 6 item | Menganimasikan setiap kata |
| Hormati reduced motion | Memaksa animasi saat pengguna memintanya berhenti |
| Beri feedback tekan 120ms | Menunggu 1 detik untuk feedback |
| Gunakan easing konsisten | Mencampur easing acak |
| Hentikan animasi yang tidak terlihat | Membiarkan loop berjalan di latar |

---

## 14. Responsive Design Guidelines

### 14.1 Prinsip Responsif

1. **Konten tidak boleh terpotong.** Lebih baik slide bertambah tinggi daripada teks hilang.
2. **Navigasi tetap terjangkau.** Toolbar dan tombol utama tidak boleh hilang di mobile.
3. **Tidak ada horizontal overflow** yang tidak disengaja.
4. **Komponen beradaptasi**, bukan hanya mengecil.
5. **Target sentuh minimal 44×44px.**
6. **Tipografi tetap terbaca**; body minimal 16px.
7. **Hover bukan syarat.** Semua aksi dapat dilakukan dengan tap/klik.
8. **Reduced motion dihormati** di semua breakpoint.

### 14.2 Breakpoint

| Nama | Lebar | Perilaku utama |
|---|---:|---|
| Mobile | <640px | 1 kolom; drawer; toolbar bawah; auto-height |
| Large mobile | 640–767px | 1 kolom lebih lapang; kartu mulai sejajar bila aman |
| Tablet | 768–1023px | Drawer; grid 2 kolom; timeline horizontal ringkas |
| Laptop | 1024–1279px | Sidebar 248px; canvas utama |
| Desktop | 1280–1535px | Sidebar 272px; layout penuh |
| Large desktop | ≥1536px | Canvas maksimal; ruang kosong seimbang |

**Breakpoint diuji:** 375px, 390px, 768px, 1024px, 1280px, 1440px, 1920px, serta landscape mobile.

### 14.3 Perilaku Komponen per Perangkat

| Komponen | Desktop ≥1280 | Laptop 1024–1279 | Tablet 768–1023 | Mobile <768 |
|---|---|---|---|---|
| Sidebar | Fixed 272px | Fixed 248px | Drawer 300px | Drawer 300px |
| Thumbnail | Lebar 240px | Lebar 216px | Lebar 268px | Lebar 268px |
| Toolbar | Floating 64px | Floating 64px | Floating 56px | Bar bawah 56px |
| Canvas | Padding 64px | Padding 48px | Padding 40px | Padding 24px |
| Grid | 12 kolom | 12 kolom | 8 kolom | 4 kolom |
| CTA | 2×2 | 2×2 | 2×2 | 1 kolom |
| Timeline | Horizontal | Horizontal | Horizontal ringkas | Vertikal |
| Collage | 3 kolom asimetris | 3 kolom | 2 kolom | 1 kolom, rotasi 0° |
| Overlay | Dialog 1120px | Dialog 960px | Dialog 90vw | Full-screen |
| Lightbox | Dialog | Dialog | Full-screen | Full-screen |
| Tombol | 44px | 44px | 44px | 44px |
| Body text | 16px | 16px | 16px | 16px |

### 14.4 Tipografi Responsif

| Elemen | ≥1024px | 768–1023px | <768px |
|---|---:|---:|---:|
| Display | 56–64px | 48–56px | 44px |
| H1 | 40–48px | 36–40px | 36px |
| H2 | 32–36px | 30–32px | 28px |
| H3 | 24–28px | 24px | 22px |
| H4 | 20px | 20px | 18px |
| Lead | 18px | 18px | 18px |
| Body | 16px | 16px | 16px |
| Caption | 12px | 12px | 12px |

- Gunakan `clamp` untuk display/H1/H2/H3.
- Jangan mengecilkan body di bawah 16px.
- Jangan memakai huruf kapital semua pada mobile.
- Uji teks panjang: nama perusahaan, jabatan, dan judul produk.

### 14.5 Spacing Responsif

| Area | Desktop | Tablet | Mobile |
|---|---:|---:|---:|
| Padding slide | 64px | 40px | 24px |
| Gap kartu | 24px | 16px | 12px |
| Padding kartu | 24px | 20px | 16px |
| Jarak section | 48px | 40px | 32px |
| Padding overlay | 32px | 24px | 20px |
| Toolbar inset | 24px | 16px | 12px |

### 14.6 Mobile Drawer

- Lebar 300px; maksimal 86vw.
- Muncul dari kiri dengan durasi 320ms.
- Backdrop Scrim + blur 4px.
- Tombol tutup 44px di header.
- Esc menutup (jika keyboard tersedia).
- Fokus pindah ke drawer; focus trap.
- Setelah tutup, fokus kembali ke toggle.
- Thumbnail tetap dapat digulir.
- Jangan menampilkan sidebar dan drawer sekaligus.

### 14.7 Mobile Toolbar

- Posisi fixed bottom; full-width minus 32px.
- Tinggi 56px; radius 16px.
- Padding 6px; gap 4px.
- Menghormati `env(safe-area-inset-bottom)`.
- Tombol previous/next 44px.
- Counter tetap terlihat; progress boleh disembunyikan jika sempit.
- Fullscreen dan toggle sidebar tetap tersedia.
- Toolbar tidak boleh menutupi aksi slide.

### 14.8 Touch Target

| Kontrol | Ukuran minimum |
|---|---|
| Tombol utama | 44×44px |
| Tombol ikon | 44×44px |
| Thumbnail | Lebar penuh; tinggi ≥64px |
| Timeline node | 44×44px |
| Tab | 44px tinggi |
| Item dropdown | 44px tinggi |
| Tautan inline | 44px area sentuh vertikal bila berdiri sendiri |

**Aturan:** jarak antar target minimal 8px. Jangan menempatkan dua tombol kecil berdampingan tanpa jarak.

### 14.9 Overflow dan Reflow

- Gunakan `min-width: 0` pada flex/grid child.
- Gunakan `overflow-wrap: anywhere` untuk nama panjang.
- Jangan memakai lebar tetap yang lebih besar dari viewport.
- Jangan mengandalkan `overflow-x: hidden` untuk menyembunyikan bug.
- Tabel panjang harus dapat digulir atau ditumpuk.
- Tidak ada horizontal scroll pada 375px.
- Uji nama “I Gusti Ngurah Damar Datta Nararya” dan jabatan panjang.

### 14.10 Matriks Pengujian Responsif

| Lebar | Fokus |
|---:|---|
| 375px | Tidak ada horizontal scroll; teks terbaca; toolbar terjangkau |
| 390px | CTA, timeline, overlay full-screen |
| 768px | Grid 2 kolom; drawer; collage |
| 1024px | Sidebar 248px; canvas; toolbar |
| 1280px | Layout desktop penuh |
| 1440px | Komposisi editorial; whitespace |
| 1920px | Canvas maksimal; tidak melebar berlebihan |
| Landscape mobile | Tinggi viewport; toolbar; overlay |

### 14.11 Presentasi dan Proyektor

- Gunakan mode desktop 1280×800 atau 1920×1080.
- Pastikan teks body terbaca dari jarak proyektor.
- Kontras harus tetap tinggi di ruangan terang.
- Hindari garis 1px yang terlalu pudar untuk proyektor.
- Uji fullscreen dan posisi toolbar.
- Jangan mengandalkan warna tipis untuk status aktif.
- Siapkan fallback jika resolusi proyektor rendah.

### 14.12 Responsive Do & Don't

| Do | Don't |
|---|---|
| Uji 375px dan 1440px | Hanya menguji desktop |
| Gunakan drawer di mobile | Memaksa sidebar 272px di ponsel |
| Pertahankan body 16px | Mengecilkan font agar muat |
| Izinkan slide bertambah tinggi | Memotong konten dengan overflow hidden |
| Gunakan target 44px | Tombol 24px tanpa area sentuh |
| Uji nama panjang | Menganggap semua teks pendek |

---

## 15. Accessibility & Usability Guidelines

### 15.1 Standar

Acuan: **WCAG 2.2 Level AA**.

Aksesibilitas adalah bagian dari desain, bukan audit di akhir. Setiap komponen harus dapat digunakan dengan keyboard, pembaca layar, zoom, dan preferensi motion.

### 15.2 Kontras

- Teks normal: minimal 4.5:1.
- Teks besar (≥24px atau ≥18.66px bold): minimal 3:1.
- Komponen UI dan grafik: minimal 3:1.
- Fokus: minimal 3:1 terhadap latar sekitar.
- Jangan menyampaikan status hanya dengan warna.

**Aturan palet:**

- `--color-muted` hanya untuk teks besar.
- Teks kecil memakai `--color-muted-strong`.
- Base success/warning bukan untuk teks kecil.
- Crimson pada Blush hanya untuk ikon/border/teks besar.
- Coral dan Soft Rose bukan warna teks body.

### 15.3 Peta Keyboard

| Konteks | Tombol | Aksi |
|---|---|---|
| Global | `Tab` / `Shift+Tab` | Pindah fokus |
| Global | `Enter` / `Space` | Aktifkan kontrol |
| Presentasi | `ArrowLeft` | Slide sebelumnya |
| Presentasi | `ArrowRight` | Slide berikutnya |
| Presentasi | `Home` | Slide pertama |
| Presentasi | `End` | Slide terakhir |
| Presentasi | `F` | Toggle fullscreen (opsional) |
| Presentasi | `?` | Bantuan keyboard (opsional) |
| Overlay | `Escape` | Tutup overlay |
| Overlay | `Tab` / `Shift+Tab` | Fokus terperangkap |
| Timeline | `ArrowLeft` / `ArrowRight` | Bulan sebelumnya/berikutnya |
| Timeline | `Enter` / `Space` | Buka detail bulan |
| Lightbox | `ArrowLeft` / `ArrowRight` | Gambar sebelumnya/berikutnya |
| Lightbox | `Escape` | Tutup lightbox |
| Tabs | `ArrowLeft` / `ArrowRight` | Tab sebelumnya/berikutnya |
| Accordion | `Enter` / `Space` | Buka/tutup |
| Toggle | `Space` | Ubah state |

**Aturan:** arrow keys tidak boleh mengubah slide saat fokus berada di input, dialog, atau area scroll horizontal.

### 15.4 Fokus

```css
:focus-visible {
  outline: 2px solid var(--color-primary);
  outline-offset: 2px;
  border-radius: var(--radius-sm);
}
```

- Jangan pernah `outline: none` tanpa pengganti.
- Fokus harus terlihat di latar terang dan gelap.
- Pada latar Burgundy, gunakan ring Soft Rose.
- Fokus tidak boleh tertutup toolbar, overlay, atau elemen sticky.
- Jangan memakai `tabindex` positif.
- Fokus awal overlay: judul atau tombol tutup.
- Fokus kembali ke pemicu setelah overlay ditutup.
- Saat slide berubah, fokus tetap pada kontrol navigasi; perubahan diumumkan melalui live region.

### 15.5 Semantik HTML

| Elemen | Penggunaan |
|---|---|
| `<html lang="id">` | Bahasa dokumen |
| `<header>` | Header slide/overlay |
| `<nav aria-label="Daftar slide">` | Sidebar |
| `<main>` | Canvas presentasi |
| `<aside>` | Panel detail opsional |
| `<section aria-labelledby>` | Slide |
| `<button>` | Aksi |
| `<a>` | Navigasi/tautan |
| `<ul>`/`<ol>` | Daftar peran, misi, kegiatan |
| `<blockquote>` | Kutipan |
| `<figure>`/`<figcaption>` | Gambar dan caption |
| `<dialog>` | Overlay (native atau role) |

**Aturan:** jangan memberi peran ARIA pada elemen yang tidak memiliki perilaku sesuai. Native element lebih baik daripada `div` dengan role.

### 15.6 Pola ARIA

| Komponen | Atribut |
|---|---|
| Sidebar | `nav aria-label`; `aria-current="page"` pada thumbnail aktif |
| Toolbar | `role="toolbar"`; `aria-label="Kontrol presentasi"` |
| Progress | `role="progressbar"`; `aria-valuemin/max/now`; teks alternatif |
| Dialog | `role="dialog"`; `aria-modal="true"`; `aria-labelledby`; `aria-describedby` |
| Timeline | Grup dengan label; node `aria-current="true"` |
| Tabs | `role="tablist"`, `role="tab"`, `role="tabpanel"`; `aria-selected` |
| Accordion | `aria-expanded`; `aria-controls`; panel `role="region"` |
| Toggle | `role="switch"`; `aria-checked` |
| Tooltip | `aria-describedby`; tidak untuk informasi penting |
| Live region | `aria-live="polite"`; `aria-atomic="true"` |

### 15.7 Dialog dan Lightbox

- Simpan elemen pemicu sebelum membuka.
- Pindahkan fokus ke judul/tombol tutup.
- Terapkan focus trap.
- Jadikan latar `inert` atau tidak dapat difokuskan.
- Esc menutup.
- Klik backdrop boleh menutup detail, tetapi tidak untuk confirmation dialog yang berbahaya.
- Setelah tutup, fokus kembali ke pemicu.
- Jangan memindahkan fokus otomatis saat pengguna sedang membaca.
- Pastikan scroll body terkunci saat dialog terbuka.

### 15.8 Gambar dan Alt Text

- Semua gambar bermakna memiliki alt.
- Gambar dekoratif memakai `alt=""`.
- Logo: nama institusi/perusahaan.
- Screenshot: konteks halaman/fitur jika diketahui.
- Placeholder: status “belum tersedia”.
- Jangan mengulang caption di alt text.
- Jangan memakai teks di dalam gambar sebagai satu-satunya sumber informasi.
- Sediakan caption untuk foto dokumentasi.

### 15.9 Motion dan Preferensi

- Hormati `prefers-reduced-motion`.
- Jangan memakai auto-play, parallax, atau animasi loop.
- Animasi tidak boleh berkedip lebih dari batas aman.
- Transisi tidak boleh menghalangi navigasi.
- Reduced motion: durasi 0.01ms, tanpa translasi/scale.
- Fokus dan perubahan state tetap terlihat.

### 15.10 Touch dan Pointer

- Target minimal 44×44px.
- Jarak antar target minimal 8px.
- Hover bukan satu-satunya cara membuka informasi.
- Tidak ada gesture wajib yang tersembunyi.
- Swipe boleh sebagai enhancement, bukan navigasi utama.
- Tombol tutup harus mudah dijangkau dengan satu tangan.

### 15.11 Screen Reader dan Live Region

- Umumkan perubahan slide: “Slide 4 dari 12: Profil Perusahaan”.
- Jangan mengumumkan seluruh isi slide setiap kali fokus berubah.
- Sembunyikan slide tidak aktif dari pohon aksesibilitas.
- Thumbnail memiliki nama yang jelas.
- Progress indicator memiliki teks.
- Dialog memiliki judul yang terkait.
- Timeline node memiliki nama bulan dan aksi.
- Empty state terbaca sebagai status, bukan konten final.

### 15.12 Zoom dan Reflow

- Uji zoom 200%.
- Uji lebar 320 CSS px.
- Tidak ada kehilangan konten saat zoom.
- Tidak ada horizontal scroll pada 320px.
- Teks tidak terpotong oleh container.
- Spasi teks dapat disesuaikan (line-height 1.5, paragraph 2em, letter 0.12em, word 0.16em) tanpa kehilangan konten.
- Ikon dan tombol tetap dapat digunakan.

### 15.13 Form (Future)

Belum ada form di v1. Jika ditambahkan:

- Setiap input memiliki label visible.
- Error terkait dengan `aria-describedby`.
- Pesan error jelas dan dekat dengan input.
- Tombol submit memiliki state loading.
- Fokus berpindah ke error pertama.
- Kontras border input minimal 3:1.
- Target sentuh 44px.
- Validasi server wajib.

### 15.14 Pengujian Aksesibilitas

- [ ] Navigasi keyboard penuh.
- [ ] Fokus terlihat di semua elemen.
- [ ] Urutan fokus logis.
- [ ] Overlay memiliki focus trap.
- [ ] Esc menutup overlay/lightbox.
- [ ] Fokus kembali ke pemicu.
- [ ] Slide tidak aktif tidak dapat difokuskan.
- [ ] Alt text sesuai.
- [ ] Kontras teks memenuhi 4.5:1.
- [ ] Status tidak hanya warna.
- [ ] `prefers-reduced-motion` dihormati.
- [ ] `lang="id"`.
- [ ] Live region mengumumkan slide.
- [ ] Uji NVDA/VoiceOver.
- [ ] Uji zoom 200%.
- [ ] Uji 320px reflow.
- [ ] Target sentuh 44px.
- [ ] Lighthouse/axe dijalankan.

### 15.15 Batasan yang Harus Dipatuhi

| Batasan | Aturan |
|---|---|
| Muted 4.48:1 | Hanya teks besar; teks kecil memakai Muted Strong |
| Success base 3.08:1 | Hanya ikon/border/teks besar |
| Warning base 2.98:1 | Hanya ikon/border/teks besar |
| Success/Warning strong di surface 10% | ±4.2:1; teks kecil memakai Body, strong untuk ikon/border |
| Crimson di Blush 3.95:1 | Hanya ikon/border/teks besar |
| Coral/Soft Rose | Dekorasi besar; bukan teks atau ikon fungsional |
| Gradient | Tidak pada teks/tombol |
| Toolbar blur | Teks harus tetap kontras |

### 15.16 Accessibility Do & Don't

| Do | Don't |
|---|---|
| Gunakan native button/a | Membuat div clickable |
| Sediakan focus ring | Menghapus outline |
| Gunakan aria-current | Hanya mengandalkan warna aktif |
| Uji dengan keyboard | Mengandalkan mouse |
| Sediakan alt text | Menulis alt “gambar” |
| Hormati reduced motion | Memaksa animasi |
| Gunakan 44px target | Tombol kecil berdempetan |
| Uji zoom 200% | Mengunci layout dengan tinggi tetap |
| Umumkan perubahan slide | Mengumumkan seluruh konten |

---

## 16. Design Tokens

### 16.1 Konvensi Penamaan

```text
--{kategori}-{peran}-{state}

Contoh:
--color-primary
--color-primary-hover
--color-muted-strong
--font-size-h1
--space-6
--radius-lg
--shadow-md
--duration-normal
--easing-standard
--sidebar-width
```

**Aturan:**

- Nama menggambarkan fungsi, bukan nilai (`--color-danger`, bukan `--color-red`).
- Jangan membuat dua token dengan nilai dan fungsi sama.
- Token primitif hanya untuk membangun token semantic.
- Token komponen hanya dibuat jika benar-benar dipakai berulang.
- Jangan mengubah nilai token tanpa mencatat dampaknya.

### 16.2 CSS Custom Properties

```css
:root {
  /* ============================================================
     PRIMITIVE COLORS
     ============================================================ */
  --color-burgundy: #7F1D1D;
  --color-crimson: #DC2626;
  --color-coral: #F87171;
  --color-soft-rose: #FCA5A5;
  --color-blush: #FEE2E2;
  --color-rose-white: #FFF5F5;
  --color-ink: #292524;
  --color-muted: #78716C;
  --color-muted-strong: #57534E;

  /* ============================================================
     SEMANTIC COLORS
     ============================================================ */
  --color-primary: var(--color-burgundy);
  --color-primary-hover: #991B1B;
  --color-primary-active: #6F1717;
  --color-accent: var(--color-crimson);
  --color-secondary: var(--color-coral);
  --color-supporting: var(--color-soft-rose);
  --color-background: var(--color-rose-white);
  --color-surface: var(--color-blush);
  --color-surface-soft: #FEF0F0;
  --color-surface-raised: var(--color-rose-white);
  --color-heading: var(--color-burgundy);
  --color-body: var(--color-ink);
  --color-inverse: var(--color-rose-white);
  --color-border: var(--color-blush);
  --color-border-strong: var(--color-soft-rose);
  --color-border-inverse: rgba(255, 245, 245, 0.24);
  --color-divider: rgba(254, 226, 226, 0.8);
  --color-focus: var(--color-burgundy);
  --color-focus-inverse: var(--color-soft-rose);
  --color-scrim: rgba(41, 37, 36, 0.52);
  --color-scrim-strong: rgba(41, 37, 36, 0.92);

  /* ============================================================
     SEMANTIC STATUS
     ============================================================ */
  --color-success: #16A34A;
  --color-success-strong: #15803D;
  --color-warning: #D97706;
  --color-warning-strong: #B45309;
  --color-error: #DC2626;
  --color-error-strong: #B91C1C;
  --color-info: #2563EB;
  --color-info-strong: #1D4ED8;

  /* ============================================================
     TYPOGRAPHY
     ============================================================ */
  --font-family-primary:
    "DM Sans", "Segoe UI", system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
  --font-family-editorial:
    "Lora", "Iowan Old Style", "Palatino Linotype", "Book Antiqua", Georgia, serif;

  --font-size-display: clamp(2.75rem, 2.1rem + 2.6vw, 4rem);
  --font-size-h1: clamp(2.25rem, 1.8rem + 1.8vw, 3rem);
  --font-size-h2: clamp(1.75rem, 1.5rem + 1vw, 2.25rem);
  --font-size-h3: clamp(1.375rem, 1.25rem + 0.5vw, 1.75rem);
  --font-size-h4: 1.25rem;
  --font-size-body-lg: 1.125rem;
  --font-size-body: 1rem;
  --font-size-body-sm: 0.875rem;
  --font-size-caption: 0.75rem;
  --font-size-overline: 0.6875rem;

  --line-height-display: 1.05;
  --line-height-h1: 1.1;
  --line-height-h2: 1.2;
  --line-height-h3: 1.25;
  --line-height-h4: 1.3;
  --line-height-body-lg: 1.6;
  --line-height-body: 1.65;
  --line-height-body-sm: 1.5;
  --line-height-caption: 1.4;
  --line-height-overline: 1.3;

  --letter-spacing-display: -0.03em;
  --letter-spacing-h1: -0.02em;
  --letter-spacing-h2: -0.015em;
  --letter-spacing-h3: -0.01em;
  --letter-spacing-h4: -0.005em;
  --letter-spacing-caption: 0.01em;
  --letter-spacing-overline: 0.12em;

  --font-weight-regular: 400;
  --font-weight-medium: 500;
  --font-weight-semibold: 600;
  --font-weight-bold: 700;

  /* ============================================================
     SPACING
     ============================================================ */
  --space-1: 4px;
  --space-2: 8px;
  --space-3: 12px;
  --space-4: 16px;
  --space-5: 20px;
  --space-6: 24px;
  --space-8: 32px;
  --space-10: 40px;
  --space-12: 48px;
  --space-16: 64px;
  --space-20: 80px;
  --space-24: 96px;

  /* ============================================================
     RADIUS
     ============================================================ */
  --radius-xs: 4px;
  --radius-sm: 6px;
  --radius-md: 10px;
  --radius-lg: 16px;
  --radius-xl: 24px;
  --radius-2xl: 32px;
  --radius-full: 9999px;

  /* ============================================================
     SHADOW
     ============================================================ */
  --shadow-sm:
    0 1px 2px rgba(127, 29, 29, 0.06),
    0 1px 3px rgba(41, 37, 36, 0.04);
  --shadow-md:
    0 8px 24px -12px rgba(127, 29, 29, 0.20),
    0 2px 8px -4px rgba(41, 37, 36, 0.06);
  --shadow-lg:
    0 24px 56px -28px rgba(127, 29, 29, 0.28),
    0 8px 20px -12px rgba(41, 37, 36, 0.10);
  --shadow-ambient:
    0 0 0 1px rgba(254, 226, 226, 0.65),
    0 32px 80px -40px rgba(127, 29, 29, 0.24);

  /* ============================================================
     MOTION
     ============================================================ */
  --duration-fast: 120ms;
  --duration-normal: 200ms;
  --duration-slow: 320ms;
  --duration-editorial: 480ms;
  --easing-standard: cubic-bezier(0.2, 0, 0, 1);
  --easing-emphasized: cubic-bezier(0.16, 1, 0.3, 1);
  --easing-exit: cubic-bezier(0.4, 0, 1, 1);

  /* ============================================================
     LAYOUT
     ============================================================ */
  --sidebar-width: 272px;
  --sidebar-width-compact: 248px;
  --sidebar-width-drawer: 300px;
  --thumbnail-width: calc(var(--sidebar-width) - (var(--space-4) * 2));
  --thumbnail-aspect: 16 / 10;
  --toolbar-height: 64px;
  --toolbar-height-mobile: 56px;
  --canvas-max-width: 1440px;
  --content-max-width: 1120px;
  --prose-max-width: 720px;
  --narrow-max-width: 560px;
  --slide-padding: clamp(24px, 4.5vw, 64px);
  --grid-gutter: 24px;
  --grid-gutter-mobile: 16px;
  --overlay-max-width: 1120px;
  --lightbox-max-width: 1200px;
  --touch-target: 44px;

  /* ============================================================
     BORDER
     ============================================================ */
  --border-width: 1px;
  --border-width-strong: 2px;

  /* ============================================================
     Z-INDEX
     ============================================================ */
  --z-base: 0;
  --z-sticky: 10;
  --z-sidebar: 20;
  --z-toolbar: 30;
  --z-dropdown: 40;
  --z-backdrop: 50;
  --z-modal: 60;
  --z-lightbox: 70;
  --z-toast: 80;
  --z-skip-link: 90;

  /* ============================================================
     OPACITY & FOCUS
     ============================================================ */
  --opacity-disabled: 0.45;
  --opacity-backdrop: 0.52;
  --focus-ring-width: 2px;
  --focus-ring-offset: 2px;
}
```

### 16.3 Pemetaan Tailwind CSS v4

Tailwind v4 menggunakan konfigurasi CSS-first melalui `@theme`. Contoh berikut adalah **pemetaan yang disarankan**, bukan kode final proyek. Verifikasi dengan dokumentasi Tailwind versi yang terpasang.

```css
@import "tailwindcss";

@theme {
  /* Colors */
  --color-primary: #7F1D1D;
  --color-primary-hover: #991B1B;
  --color-primary-active: #6F1717;
  --color-accent: #DC2626;
  --color-secondary: #F87171;
  --color-supporting: #FCA5A5;
  --color-background: #FFF5F5;
  --color-surface: #FEE2E2;
  --color-surface-soft: #FEF0F0;
  --color-surface-raised: #FFF5F5;
  --color-heading: #7F1D1D;
  --color-body: #292524;
  --color-muted: #78716C;
  --color-muted-strong: #57534E;
  --color-inverse: #FFF5F5;
  --color-border: #FEE2E2;
  --color-border-strong: #FCA5A5;
  --color-success: #16A34A;
  --color-success-strong: #15803D;
  --color-warning: #D97706;
  --color-warning-strong: #B45309;
  --color-error: #DC2626;
  --color-error-strong: #B91C1C;
  --color-info: #2563EB;
  --color-info-strong: #1D4ED8;

  /* Fonts */
  --font-sans: "DM Sans", "Segoe UI", system-ui, -apple-system, sans-serif;
  --font-serif: "Lora", "Iowan Old Style", "Palatino Linotype", Georgia, serif;

  /* Type scale */
  --text-display: clamp(2.75rem, 2.1rem + 2.6vw, 4rem);
  --text-display--line-height: 1.05;
  --text-display--letter-spacing: -0.03em;
  --text-h1: clamp(2.25rem, 1.8rem + 1.8vw, 3rem);
  --text-h1--line-height: 1.1;
  --text-h1--letter-spacing: -0.02em;
  --text-h2: clamp(1.75rem, 1.5rem + 1vw, 2.25rem);
  --text-h2--line-height: 1.2;
  --text-h2--letter-spacing: -0.015em;
  --text-h3: clamp(1.375rem, 1.25rem + 0.5vw, 1.75rem);
  --text-h3--line-height: 1.25;
  --text-h3--letter-spacing: -0.01em;
  --text-h4: 1.25rem;
  --text-h4--line-height: 1.3;
  --text-body-lg: 1.125rem;
  --text-body-lg--line-height: 1.6;
  --text-body: 1rem;
  --text-body--line-height: 1.65;
  --text-body-sm: 0.875rem;
  --text-body-sm--line-height: 1.5;
  --text-caption: 0.75rem;
  --text-caption--line-height: 1.4;
  --text-overline: 0.6875rem;
  --text-overline--line-height: 1.3;
  --text-overline--letter-spacing: 0.12em;

  /* Spacing base — Tailwind default 0.25rem = 4px */
  --spacing: 0.25rem;

  /* Radius */
  --radius-xs: 4px;
  --radius-sm: 6px;
  --radius-md: 10px;
  --radius-lg: 16px;
  --radius-xl: 24px;
  --radius-2xl: 32px;

  /* Shadows */
  --shadow-sm: 0 1px 2px rgba(127,29,29,.06), 0 1px 3px rgba(41,37,36,.04);
  --shadow-md: 0 8px 24px -12px rgba(127,29,29,.20), 0 2px 8px -4px rgba(41,37,36,.06);
  --shadow-lg: 0 24px 56px -28px rgba(127,29,29,.28), 0 8px 20px -12px rgba(41,37,36,.10);

  /* Easing */
  --ease-standard: cubic-bezier(0.2, 0, 0, 1);
  --ease-emphasized: cubic-bezier(0.16, 1, 0.3, 1);
  --ease-exit: cubic-bezier(0.4, 0, 1, 1);

  /* Breakpoints */
  --breakpoint-sm: 640px;
  --breakpoint-md: 768px;
  --breakpoint-lg: 1024px;
  --breakpoint-xl: 1280px;
  --breakpoint-2xl: 1536px;
}
```

**Catatan Tailwind:**

- `--color-*` menghasilkan utility seperti `bg-primary`, `text-body`, `border-border`.
- `--font-*` menghasilkan `font-sans` dan `font-serif`.
- Di `@theme`, `--font-family-primary` dipetakan ke `--font-sans` dan `--font-family-editorial` ke `--font-serif`; nilai `:root` tetap menjadi sumber token.
- `--text-*` menghasilkan `text-display`, `text-h1`, dan seterusnya.
- `--radius-*` menghasilkan `rounded-lg`.
- `--shadow-*` menghasilkan `shadow-md`.
- `--ease-*` menghasilkan `ease-emphasized`.
- `--breakpoint-*` menetapkan breakpoint 640/768/1024/1280/1536px.
- Layout token seperti `--sidebar-width` tetap berada di `:root` dan dipakai melalui arbitrary value atau class komponen, karena bukan namespace theme Tailwind.

### 16.4 Aturan Penggunaan Token

1. Jangan menulis hex langsung di komponen.
2. Jangan memakai arbitrary value jika token tersedia.
3. Gunakan token semantic, bukan primitif, di komponen.
4. Jangan membuat token baru untuk satu kali pemakaian.
5. Jangan mengubah arti token yang sudah ada.
6. Jangan membuat alias ganda tanpa alasan.
7. Semua state memakai token state yang sesuai.
8. Token layout dipakai untuk shell, bukan untuk setiap jarak kecil.
9. Token motion dipakai untuk semua transisi.
10. Setiap token baru harus dicatat di dokumen ini.

---

## 17. Developer Handoff

### 17.1 Stack Implementasi

| Aspek | Ketentuan |
|---|---|
| Backend | Laravel 12 |
| PHP | ^8.2 |
| Template | Blade |
| CSS | Tailwind CSS v4, CSS-first `@theme` |
| Build | Vite 7 + `laravel-vite-plugin` |
| JavaScript | Vanilla JS modular; tanpa framework frontend |
| Database | Tidak diperlukan untuk konten presentasi |
| Auth | Tidak diperlukan |
| Testing | PHPUnit + pengujian browser manual; tools tambahan perlu konfirmasi |

**Keputusan:** tidak menambah React/Vue/Inertia/Alpine tanpa persetujuan. Interaksi dapat dipenuhi JavaScript modular dan CSS.

### 17.2 Struktur File yang Disarankan

```text
resources/
├── css/
│   └── app.css                 # @import tailwindcss + @theme + base
├── js/
│   ├── app.js                  # entry point
│   └── presentation/
│       ├── deck.js             # state slide, navigasi, URL, live region
│       ├── sidebar.js          # thumbnail aktif, scroll, drawer
│       ├── detail-layer.js     # overlay, focus trap, history
│       ├── timeline.js         # node, detail bulan, navigasi
│       ├── lightbox.js         # gambar, navigasi, fokus
│       ├── fullscreen.js       # Fullscreen API
│       └── utils/
│           ├── focus-trap.js
│           ├── media.js
│           └── dom.js
└── views/
    ├── presentation/
    │   ├── index.blade.php
    │   ├── slides/
    │   │   ├── 01-cover.blade.php
    │   │   ├── 02-background.blade.php
    │   │   ├── 03-company-history.blade.php
    │   │   ├── 04-company-profile.blade.php
    │   │   ├── 05-pkl-journey.blade.php
    │   │   ├── 06-tools.blade.php
    │   │   ├── 07-laravel-installation.blade.php
    │   │   ├── 08-uiux-design.blade.php
    │   │   ├── 09-implementation.blade.php
    │   │   ├── 10-learning.blade.php
    │   │   ├── 11-conclusion.blade.php
    │   │   └── 12-closing.blade.php
    │   ├── partials/
    │   │   ├── skip-link.blade.php
    │   │   ├── sidebar.blade.php
    │   │   ├── toolbar.blade.php
    │   │   ├── detail-layer.blade.php
    │   │   └── live-region.blade.php
    │   ├── profile/
    │   │   └── show.blade.php
    │   └── timeline/
    │       └── show.blade.php
    └── components/
        └── presentation/
            ├── asset-placeholder.blade.php
            ├── content-card.blade.php
            ├── profile-cta-card.blade.php
            ├── timeline-node.blade.php
            ├── activity-card.blade.php
            └── lightbox.blade.php
```

### 17.3 Konvensi Tailwind

- Gunakan utility untuk layout, spacing, warna, dan tipografi.
- Ekstrak Blade component jika pola dipakai 3 kali atau lebih.
- Jangan memakai `@apply` berlebihan; komponen Blade lebih baik.
- Jangan memakai `!important` untuk menutupi spesifisitas.
- Jangan mencampur konfigurasi Tailwind v3 dan v4.
- Jangan menulis `style=""` kecuali untuk CSS variable dinamis (misalnya progress width).
- Gunakan `min-w-0` pada flex/grid child yang berpotensi overflow.
- Gunakan `motion-safe:`/`motion-reduce:` untuk animasi.

**Contoh kelas tombol primary:**

```html
<button
  type="button"
  class="inline-flex min-h-11 items-center justify-center gap-2 rounded-md
         bg-primary px-5 text-sm font-semibold text-inverse
         shadow-sm transition-colors duration-200
         hover:bg-primary-hover active:bg-primary-active
         focus-visible:outline-2 focus-visible:outline-offset-2
         focus-visible:outline-primary disabled:opacity-45"
>
  Mulai Presentasi
</button>
```

### 17.4 State dan Hook JavaScript

Gunakan atribut data yang stabil; jangan mengandalkan class utility untuk logika.

| Atribut | Fungsi |
|---|---|
| `data-slide-index` | Indeks slide 1–12 |
| `data-slide-id` | Slug slide |
| `data-detail-trigger` | Pemicu overlay (`visi-misi`, `juli`, dst.) |
| `data-detail-panel` | Panel detail terkait |
| `data-timeline-month` | Bulan timeline |
| `data-lightbox` | Gambar yang dapat dibuka |
| `data-state` | State komponen (`selected`, `loading`, dst.) |
| `data-sidebar-toggle` | Toggle drawer |
| `data-fullscreen-toggle` | Toggle fullscreen |

**Aturan:**

- Gunakan `aria-expanded`, `aria-controls`, `aria-current`, `aria-selected` sebagai state yang dapat dibaca CSS dan pembaca layar.
- Jangan styling berdasarkan class `.js-active`; gunakan `[aria-current="page"]`, `[data-state="selected"]`, atau `:focus-visible`.
- Tambahkan class `js` pada `<html>` agar fallback tanpa JavaScript tetap menampilkan konten.
- Jangan memakai `innerHTML` untuk konten yang tidak tepercaya.

### 17.5 Urutan Implementasi

1. **Tokens:** masukkan `@theme` dan `:root` ke `app.css`.
2. **Base:** reset, tipografi, fokus, `lang`, skip link.
3. **Shell:** sidebar, canvas, toolbar, z-index.
4. **Navigasi:** slide state, thumbnail, keyboard, URL.
5. **Slide 01–12:** komponen dan konten sesuai `PLAN.md`.
6. **Interaksi:** CTA, timeline, overlay, lightbox, fullscreen.
7. **Responsif:** drawer, toolbar mobile, grid, overflow.
8. **Aksesibilitas:** focus trap, live region, alt text, reduced motion.
9. **QA:** checklist Bagian 20 dan pengujian `PLAN.md`.

### 17.6 Aset dan Penamaan

- Path aset mengikuti `PLAN.md` Bagian 11.
- Gunakan huruf kecil dan tanda hubung.
- Simpan alt text dan caption di data konten, bukan hanya di nama file.
- Placeholder memakai komponen `asset-placeholder`, bukan gambar palsu.
- Jangan mengubah warna atau crop logo resmi.
- Jangan menambahkan aset yang tidak diberikan.

### 17.7 Sumber Konten

- Konten presentasi disimpan terpusat di `config/presentation.php` atau data statis serupa.
- Slide dirender dari data, bukan duplikasi teks di banyak file.
- Validasi jumlah slide, CTA, bulan, produk, dan peran.
- Data yang belum tersedia memiliki status `pending`/`empty`, bukan string kosong tanpa penjelasan.

### 17.8 Handoff Checklist

- [ ] Token warna, tipografi, spacing, radius, shadow, motion sudah masuk `app.css`.
- [ ] Font dimuat dengan fallback dan `font-display: swap`.
- [ ] Tidak ada hex mentah di komponen.
- [ ] Tidak ada arbitrary value jika token tersedia.
- [ ] Sidebar, toolbar, dan canvas sesuai Bagian 8.
- [ ] 12 slide sesuai Bagian 9.
- [ ] Empat CTA dan timeline sesuai Bagian 10.
- [ ] Overlay dan lightbox memiliki focus trap.
- [ ] Semua state komponen tersedia.
- [ ] Responsif diuji pada 375–1920px.
- [ ] Aksesibilitas diuji sesuai Bagian 15.
- [ ] Placeholder aset terdaftar.
- [ ] `PLAN.md` tidak diubah.

### 17.9 Status TBD

| Item | Status | Sumber |
|---|---|---|
| Metode pemuatan font | TBD (D05) | `PLAN.md` |
| Logo sekolah/perusahaan | TBD (A01, A02) | `PLAN.md` |
| Struktur organisasi | TBD (A03) | `PLAN.md` |
| Gambar produk | TBD (A04–A06) | `PLAN.md` |
| Foto tools/instalasi | TBD (A07, A08) | `PLAN.md` |
| Gambar Figma | TBD (A09) | `PLAN.md` |
| Screenshot implementasi | TBD (A10) | `PLAN.md` |
| Foto kegiatan | TBD (A11) | `PLAN.md` |
| Gambar referensi tambahan Slide 06 | TBD (A12, D09) | `PLAN.md` |
| Jumlah proyek Slide 09 | TBD (D10) | `PLAN.md` |
| Deskripsi peran/produk | TBD (C01–C13) | `PLAN.md` |
| Kegiatan bulanan | TBD (C14–C19) | `PLAN.md` |
| Tools/instalasi/implementasi | TBD (C20–C27) | `PLAN.md` |
| Hosting dan deployment | TBD (D07) | `PLAN.md` |

### 17.10 Larangan Implementasi

- Jangan mengubah arah visual menjadi biru hanya karena gambar Figma.
- Jangan menambahkan font, warna, atau ikon di luar sistem.
- Jangan membuat aset palsu untuk mengisi placeholder.
- Jangan menampilkan label BAB/nomor bab/subbab.
- Jangan mengarang kegiatan, tools, atau fitur.
- Jangan mengorbankan aksesibilitas demi animasi.
- Jangan menambahkan framework frontend tanpa persetujuan.

---

## 18. Design Consistency Rules

### 18.1 Aturan Wajib

1. Seluruh halaman dan slide wajib mengikuti Color System Bagian 5.
2. Hanya DM Sans dan Lora yang boleh digunakan.
3. Semua spacing mengikuti skala Bagian 7; tidak ada nilai acak.
4. Komponen dengan fungsi sama harus memiliki tampilan dan perilaku sama.
5. Semua tombol wajib memiliki state default, hover, focus, active, dan disabled.
6. Semua gambar memiliki rasio, crop, alt text, dan caption yang jelas.
7. Animasi tidak boleh mengganggu keterbacaan atau navigasi.
8. Setiap slide harus mengikuti karakter Elegant Editorial.
9. Slide utama mengutamakan konten; UI tidak boleh menjadi pusat perhatian.
10. Thumbnail harus memiliki preview visual yang representatif.
11. Tidak ada elemen dekoratif tanpa fungsi.
12. Tidak ada hex, font, radius, atau shadow di luar token.
13. Placeholder harus jujur dan mudah diganti.
14. Aksesibilitas tidak boleh dikorbankan demi estetika.
15. Setiap perubahan sistem harus didokumentasikan.

### 18.2 Change Management

| Tahap | Tindakan | Output |
|---|---|---|
| 1. Proposal | Jelaskan kebutuhan, alasan, dan dampak | Catatan perubahan |
| 2. Dampak | Periksa warna, tipografi, komponen, responsif, a11y | Analisis singkat |
| 3. Keputusan | Setujui/tolak dengan alasan | Keputusan tertulis |
| 4. Implementasi | Perbarui token dan komponen | Perubahan terbatas |
| 5. Dokumentasi | Perbarui `DESIGN_SYSTEM.md` dan versi | Riwayat perubahan |
| 6. Verifikasi | Uji visual, responsif, a11y | Checklist lulus |

### 18.3 Peran Review

| Peran | Fokus review |
|---|---|
| Desainer | Arah visual, hierarki, konsistensi komponen |
| Developer | Token, implementasi, performa, state |
| QA | Responsif, aksesibilitas, bug visual |
| Pemilik proyek | Kesesuaian dengan laporan dan kebutuhan presentasi |

### 18.4 Exception

Penyimpangan dari design system hanya boleh dilakukan jika:

1. Ada kebutuhan fungsional yang jelas.
2. Tidak merusak aksesibilitas.
3. Tidak menambah warna/font baru tanpa persetujuan.
4. Dicatat sebagai exception dengan tanggal dan alasan.
5. Ditinjau ulang pada versi berikutnya.

Exception tidak boleh menjadi kebiasaan permanen.

### 18.5 Versioning

| Perubahan | Versi |
|---|---|
| Perbaikan typo, klarifikasi | 1.0.x |
| Token/komponen baru yang kompatibel | 1.1.0 |
| Perubahan arah visual atau palet | 2.0.0 |

Setiap versi baru mencatat:

- tanggal;
- perubahan;
- alasan;
- dampak;
- file yang terpengaruh.

---

## 19. Do & Don't Guidelines

### 19.1 Color

| Do | Don't |
|---|---|
| Rose White sebagai latar dominan | Burgundy memenuhi layar |
| Burgundy untuk judul dan aksi utama | Burgundy untuk semua teks |
| Blush untuk bidang dan border | Blush untuk teks |
| Crimson untuk aksen/fokus | Crimson di banyak tombol sekaligus |
| Muted Strong untuk teks kecil | Muted untuk caption kecil |
| Uji kontras pasangan baru | Mengandalkan perkiraan visual |
| Gunakan semantic strong untuk teks status | Base semantic untuk teks kecil |

### 19.2 Typography

| Do | Don't |
|---|---|
| Lora untuk display/H1/H2 | Lora untuk body dan tombol |
| DM Sans untuk UI dan body | Font ketiga |
| Maksimal dua berat per blok | Menebalkan seluruh paragraf |
| Left align | Justify |
| Body 16px minimum | Body 14px di mobile |
| Caption 12px untuk metadata | Caption untuk isi utama |
| Uji 200% zoom | Mengecilkan font agar muat |

### 19.3 Layout

| Do | Don't |
|---|---|
| Grid 12 kolom dengan split asimetris | Semua slide 50:50 |
| Whitespace yang disengaja | Mengisi ruang dengan dekorasi |
| Satu pesan utama per slide | Menumpuk banyak pesan |
| Detail dipindah ke overlay | Slide penuh teks |
| Padding 64/40/24 | Padding acak |
| Canvas auto-height di mobile | Memotong konten |
| Toolbar terjangkau | Toolbar menutupi aksi |

### 19.4 Components

| Do | Don't |
|---|---|
| Button untuk aksi, link untuk navigasi | Div clickable |
| State lengkap | Hanya state default |
| Ikon + label | Ikon tanpa label untuk aksi penting |
| Selected dengan border + aria | Hanya warna |
| Kartu maksimal dua level | Card di dalam card di dalam card |
| Satu aksen per komponen | Banyak warna menonjol |
| Hover sebagai enhancement | Hover satu-satunya akses |

### 19.5 Imagery

| Do | Don't |
|---|---|
| Dokumentasi autentik | Stok generik |
| Caption konteks | Caption di atas gambar |
| Pertahankan warna screenshot | Mewarnai ulang bukti |
| Placeholder jujur | Logo/foto palsu |
| Variasi crop | Crop berulang |
| Teks screenshot terbaca | Memotong terminal/judul |
| Satu keluarga ikon | Mencampur outline, filled, emoji |

### 19.6 Motion

| Do | Don't |
|---|---|
| 120–320ms | Animasi >500ms untuk navigasi |
| Transform/opacity | Width/height |
| Stagger maksimal 6 item | Animasi per kata |
| Reduced motion | Memaksa animasi |
| Feedback 120ms | Menunggu 1 detik |
| Easing konsisten | Easing acak |
| Hentikan animasi tak terlihat | Loop di latar |

### 19.7 Accessibility

| Do | Don't |
|---|---|
| Native button/a | Div clickable |
| Focus ring | Menghapus outline |
| `aria-current` | Hanya warna aktif |
| Uji keyboard | Mengandalkan mouse |
| Alt text | Alt “gambar” |
| Hormati reduced motion | Memaksa animasi |
| Target 44px | Tombol kecil berdempetan |
| Uji zoom 200% | Layout tinggi tetap |
| Umumkan perubahan slide | Mengumumkan semua konten |

---

## 20. Design System Checklist

### 20.1 Arah dan Filosofi

- [ ] Arah Elegant Editorial × Modern Professional terlihat.
- [ ] Burgundy–Rose menjadi identitas.
- [ ] DM Sans dan Lora digunakan sesuai peran.
- [ ] Tidak ada gradient/ornamen berlebihan.
- [ ] Konten lebih dominan daripada UI.
- [ ] Burgundy Spine terlihat pada cover dan slide utama.

### 20.2 Color

- [ ] Hanya enam warna utama + turunan/semantic.
- [ ] Semua teks memenuhi kontras.
- [ ] Muted hanya untuk teks besar.
- [ ] Teks kecil memakai Muted Strong.
- [ ] Status tidak hanya warna.
- [ ] Semantic strong dipakai untuk teks.
- [ ] Tidak ada hex mentah di komponen.
- [ ] Focus ring terlihat di latar terang/gelap.

### 20.3 Typography

- [ ] Display/H1/H2 memakai Lora.
- [ ] Body/UI memakai DM Sans.
- [ ] Ukuran mengikuti skala.
- [ ] Line height body 1.6–1.75.
- [ ] Lebar baris 65–75ch.
- [ ] Body minimal 16px di mobile.
- [ ] Tidak ada justify.
- [ ] Caption 12px untuk metadata.
- [ ] Teks tetap terbaca pada 200% zoom.

### 20.4 Spacing dan Grid

- [ ] Semua spacing kelipatan 4px.
- [ ] Padding slide 64/40/24.
- [ ] Gap kartu 24/16/12.
- [ ] Grid 12/8/4 kolom.
- [ ] Split asimetris terkontrol.
- [ ] Tidak ada nilai acak.
- [ ] Whitespace cukup.
- [ ] Tidak ada horizontal overflow.

### 20.5 Layout dan Slide

- [ ] Sidebar 272/248/drawer.
- [ ] Thumbnail 16:10 dengan preview.
- [ ] Toolbar 64/56.
- [ ] 12 slide lengkap.
- [ ] Setiap slide punya satu pesan.
- [ ] Empat CTA profil.
- [ ] Timeline enam bulan.
- [ ] Slide 08 hanya satu gambar.
- [ ] Slide 06/07/09 memiliki komposisi berbeda.
- [ ] Folio “04 / 12” konsisten.
- [ ] Tidak ada label BAB/nomor bab.

### 20.6 Components

- [ ] Button memiliki semua state.
- [ ] Card konsisten.
- [ ] CTA card selected state.
- [ ] Timeline node target 44px.
- [ ] Activity card memiliki empty state.
- [ ] Collage card rotasi ≤2°.
- [ ] Overlay focus trap.
- [ ] Lightbox navigasi keyboard.
- [ ] Badge tidak hanya warna.
- [ ] Tidak ada card bersarang berlebihan.

### 20.7 Imagery

- [ ] Hanya aset autentik/placeholder.
- [ ] Rasio dan crop sesuai.
- [ ] Logo tidak diubah.
- [ ] Screenshot tidak diwarnai ulang.
- [ ] Alt text tersedia.
- [ ] Caption di luar gambar.
- [ ] Placeholder berlabel.
- [ ] Tidak ada foto stok generik.
- [ ] Gambar dioptimalkan.
- [ ] Dimensi eksplisit untuk mencegah CLS.

### 20.8 Motion

- [ ] Durasi 120–320ms.
- [ ] Easing konsisten.
- [ ] Transform/opacity.
- [ ] Stagger maksimal 6 item.
- [ ] Reduced motion dihormati.
- [ ] Tidak ada auto-play/parallax.
- [ ] Animasi tidak menghalangi navigasi.
- [ ] Tidak ada layout shift.

### 20.9 Responsive

- [ ] 375px tanpa horizontal scroll.
- [ ] 390px CTA/timeline/overlay.
- [ ] 768px grid 2 kolom.
- [ ] 1024px sidebar 248px.
- [ ] 1280px layout penuh.
- [ ] 1440px whitespace seimbang.
- [ ] 1920px canvas maksimal.
- [ ] Landscape mobile.
- [ ] Drawer mobile.
- [ ] Toolbar safe area.
- [ ] Nama panjang tidak overflow.

### 20.10 Accessibility

- [ ] Semua kontrol keyboard.
- [ ] Focus visible.
- [ ] Focus trap dialog.
- [ ] Esc menutup.
- [ ] Fokus kembali ke pemicu.
- [ ] Alt text.
- [ ] Kontras.
- [ ] Status tidak hanya warna.
- [ ] Reduced motion.
- [ ] `lang="id"`.
- [ ] Live region.
- [ ] Screen reader.
- [ ] Zoom 200%.
- [ ] Reflow 320px.
- [ ] Target 44px.

### 20.11 Tokens dan Handoff

- [ ] Token warna lengkap.
- [ ] Token tipografi lengkap.
- [ ] Token spacing lengkap.
- [ ] Token radius/shadow/motion lengkap.
- [ ] Token layout lengkap.
- [ ] `@theme` Tailwind v4 sesuai.
- [ ] Tidak ada duplikasi token.
- [ ] Data attribute stabil.
- [ ] Dokumentasi diperbarui.
- [ ] `PLAN.md` tidak diubah.

### 20.12 Sign-Off

| Peran | Nama | Tanggal | Status |
|---|---|---|---|
| Desainer | TBD | TBD | Belum |
| Developer | TBD | TBD | Belum |
| QA | TBD | TBD | Belum |
| Pemilik proyek | I Gusti Ngurah Damar Datta Nararya | TBD | Belum |

---

## 21. Future Extension Guidelines

### 21.1 Menambah Slide Baru

1. Ajukan kebutuhan dan alasan.
2. Pastikan tidak menggandakan pesan slide yang ada.
3. Tentukan posisi dalam alur 12 slide.
4. Gunakan grid, tipografi, dan komponen yang sudah ada.
5. Tambahkan thumbnail preview.
6. Perbarui data konten dan URL.
7. Uji navigasi, fokus, dan responsif.
8. Perbarui `PLAN.md` melalui persetujuan, bukan langsung.

### 21.2 Menambah Komponen Baru

1. Pastikan komponen belum ada.
2. Tentukan purpose, anatomy, state, dan a11y.
3. Gunakan token yang ada.
4. Dokumentasikan di Bagian 10.
5. Tambahkan ke checklist.
6. Uji di desktop, tablet, dan mobile.
7. Jangan menambah komponen hanya untuk variasi visual.

### 21.3 Dark Mode

- Tidak termasuk v1.
- Jika ditambahkan, harus menjadi versi mayor.
- Perlu token surface, text, border, dan shadow baru.
- Kontras harus diuji ulang.
- Jangan sekadar membalik warna.

### 21.4 Tema Alternatif

- Tema alternatif hanya boleh mengubah token, bukan struktur.
- Palet baru harus melalui persetujuan.
- Jangan mencampur dua tema dalam satu presentasi.
- Thumbnail, toolbar, dan overlay harus ikut tema.

### 21.5 Lokalisasi

- Bahasa utama: Indonesia.
- Jika ada bahasa Inggris, gunakan font yang sama.
- Panjang teks berbeda; uji layout.
- Jangan menerjemahkan nama perusahaan/sekolah.
- `lang` harus sesuai halaman.

### 21.6 CMS

- Jika konten perlu diedit tanpa developer, tambahkan CMS terpisah.
- CMS tidak boleh mengubah struktur visual.
- Validasi data dan aset tetap diperlukan.
- Jangan menambahkan CMS sebelum presentasi stabil.

### 21.7 Print dan Export

- Tidak termasuk v1.
- Jika ditambahkan, buat stylesheet print terpisah.
- Jangan memaksa slide 16:10 ke A4 tanpa penyesuaian.
- Pastikan teks dan gambar tetap terbaca.
- Placeholder harus tetap terlihat sebagai placeholder.

### 21.8 Motion Extension

- Animasi baru harus mengikuti token.
- Jangan menambahkan library animasi berat.
- Reduced motion wajib.
- Uji performa.
- Jangan menambahkan auto-play.

### 21.9 Governance

| Aktivitas | Pemilik | Frekuensi |
|---|---|---|
| Review konsistensi | Desainer | Setiap milestone |
| Audit aksesibilitas | QA | Sebelum rilis |
| Update token | Developer | Saat ada perubahan |
| Dokumentasi versi | Desainer/Developer | Setiap perubahan |
| Review konten | Pemilik proyek | Sebelum presentasi |

---

## Lampiran A — Validasi Dokumen

### A.1 Kelengkapan 21 Bagian

- [x] 1. Document Overview
- [x] 2. Design Philosophy
- [x] 3. Design Direction
- [x] 4. Design Principles
- [x] 5. Color System
- [x] 6. Typography System
- [x] 7. Spacing & Grid System
- [x] 8. Layout System
- [x] 9. Slide-Based Presentation Architecture
- [x] 10. Component System
- [x] 11. Shape & Effect System
- [x] 12. Iconography & Imagery System
- [x] 13. Motion & Interaction System
- [x] 14. Responsive Design Guidelines
- [x] 15. Accessibility & Usability Guidelines
- [x] 16. Design Tokens
- [x] 17. Developer Handoff
- [x] 18. Design Consistency Rules
- [x] 19. Do & Don't Guidelines
- [x] 20. Design System Checklist
- [x] 21. Future Extension Guidelines

### A.2 Audit Konsistensi

| Pemeriksaan | Aturan | Status |
|---|---|---|
| Palet | Hanya Burgundy–Rose + semantic/turunan | Lulus |
| Font | Hanya DM Sans dan Lora | Lulus |
| Skala tipe | Display 56–64, H1 40–48, H2 32–36, body 16 | Lulus |
| Spacing | Kelipatan 4px | Lulus |
| Radius | 4–32px; pill untuk badge/toolbar | Lulus |
| Shadow | Lembut, tidak hitam pekat | Lulus |
| Motion | 120–480ms; reduced motion | Lulus |
| Layout | Sidebar 272/248/drawer | Lulus |
| Slide | 12 slide, satu pesan per slide | Lulus |
| CTA | Empat CTA profil | Lulus |
| Timeline | Enam bulan, kapasitas 3–5 | Lulus |
| Slide 08 | Satu gambar utama | Lulus |
| Collage | Rotasi ≤2°, mobile 0° | Lulus |
| Kontras | Semua pasangan kunci diuji | Lulus dengan batasan |
| Responsif | 375–1920px | Lulus |
| Aksesibilitas | WCAG 2.2 AA | Lulus dengan pengujian implementasi |
| Token | Tidak ada duplikasi fungsi | Lulus |
| D01 | Burgundy–Rose final; Figma sebagai konten | Selesai |

### A.3 Kesesuaian dengan `PLAN.md`

| Kebutuhan `PLAN.md` | Bagian di `DESIGN_SYSTEM.md` | Status |
|---|---|---|
| 12 slide | 9.4 | Terpenuhi |
| Sidebar thumbnail | 8.2, 10.2 | Terpenuhi |
| Toolbar presentasi | 8.4, 10.2.3 | Terpenuhi |
| Empat CTA profil | 10.3.3 | Terpenuhi |
| Timeline enam bulan | 10.3.4, 10.3.5 | Terpenuhi |
| Card collage Slide 06/07/09 | 10.3.7, 12.9 | Terpenuhi |
| Slide 08 satu gambar | 9.9, 12.12 | Terpenuhi |
| Overlay dan lightbox | 8.5, 8.6, 10.4.5, 10.4.13 | Terpenuhi |
| Empty state | 10.5 | Terpenuhi |
| Placeholder aset | 12.11 | Terpenuhi |
| Responsif | 14 | Terpenuhi |
| WCAG 2.2 AA | 15 | Terpenuhi |
| Laravel/Blade/Tailwind v4 | 17 | Terpenuhi |
| Tanpa BAB | 9.2, 9.11 | Terpenuhi |
| Tanpa data karangan | 12.11, 17.10 | Terpenuhi |

### A.4 Catatan Validasi

- Dokumen ini **lengkap sebagai design system**, tetapi implementasi tetap bergantung pada aset dan konten yang belum tersedia.
- Nilai visual final sudah ditetapkan; `PLAN.md` tetap menjadi acuan konten dan struktur.
- Konflik D01 diselesaikan dengan Burgundy–Rose sebagai arah final; gambar Figma diperlakukan sebagai bukti konten.
- Batasan kontras (`--color-muted`, semantic base, Crimson pada Blush) wajib dipatuhi.
- Semua item `TBD` tetap tercatat dan tidak boleh diisi dengan asumsi.

---

**Akhir dokumen.**
