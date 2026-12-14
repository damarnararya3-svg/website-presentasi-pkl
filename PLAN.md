# PLAN — Website Presentasi Laporan PKL

## Document Control

| Atribut | Keterangan |
|---|---|
| Nama dokumen | `PLAN.md` |
| Versi | 1.0 — tahap perencanaan |
| Tanggal penyusunan | 13 Desember 2026 |
| Status | Perencanaan; siap menjadi acuan implementasi setelah keputusan visual dan konten dilengkapi |
| Pemilik proyek | I Gusti Ngurah Damar Datta Nararya |
| NIS | 7493 |
| Sekolah | SMK TI Bali Global Denpasar |
| Tempat PKL | PT. Indo Apps Solusindo |
| Periode PKL | Juli–Desember (6 bulan) |
| Sumber instruksi utama | `PLAN_MASTER_PROMPT.md` |
| Referensi visual | `DESIGN_SYSTEM_MASTER_PROMPT.md`; `DESIGN_SYSTEM.md` belum tersedia |
| Cakupan dokumen | Perencanaan konten, struktur 12 slide, interaksi, aset, komponen, arsitektur teknis, responsif, aksesibilitas, fase pengembangan, pengujian, dan checklist implementasi |
| Di luar cakupan | Coding, pembuatan `DESIGN_SYSTEM.md`, pembuatan aset gambar, dan perubahan file proyek selain `PLAN.md` |

### Cara Menggunakan Dokumen Ini

1. **Bagian 1–5** memberi konteks proyek, tujuan, audiens, konsep presentasi, dan information architecture.
2. **Bagian 6–7** menjadi acuan isi dan alur setiap slide.
3. **Bagian 8–10** menjadi acuan perilaku navigasi, timeline, dan CTA profil perusahaan.
4. **Bagian 11–15** menjadi acuan aset, komponen, arsitektur teknis, responsif, dan aksesibilitas.
5. **Bagian 16–19** menjadi urutan eksekusi, pengujian, aturan akurasi konten, dan checklist.
6. **Bagian 20** mencatat seluruh aset dan informasi yang masih menunggu konfirmasi.
7. **Lampiran A** memuat validasi akhir terhadap ketentuan `PLAN_MASTER_PROMPT.md`.

### Ringkasan Eksekutif

Website ini adalah **presentasi digital berbasis slide**, bukan dokumen laporan biasa. Presentasi terdiri dari **12 slide utama** dengan pengalaman navigasi seperti aplikasi presentasi: thumbnail sidebar, tombol previous/next, navigasi keyboard, indikator posisi, transisi halus, serta panel detail untuk profil perusahaan dan perjalanan kegiatan PKL.

Proyek dibangun di atas **Laravel 12 + Blade + Tailwind CSS v4 + Vite 7** yang sudah tersedia di repositori. Konten presentasi direncanakan bersifat statis dan terpusat pada satu sumber data, sehingga tidak memerlukan basis data untuk kebutuhan utama. Interaksi direncanakan menggunakan JavaScript modular tanpa menambah framework frontend, dengan opsi penggunaan pustaka tambahan sebagai keputusan yang masih menunggu konfirmasi.

Dokumen ini **tidak menetapkan nilai visual final** karena `DESIGN_SYSTEM.md` belum tersedia. Perencanaan visual pada tingkat struktur, komponen, state, responsif, dan aksesibilitas tetap disusun agar dapat diimplementasikan setelah design system ditetapkan. Seluruh aset dan materi yang belum tersedia dicatat sebagai placeholder pada Bagian 20.

---

## 1. Project Overview

### 1.1 Identitas Proyek

- **Nama proyek:** Website Presentasi Laporan PKL
- **Pemilik proyek:** I Gusti Ngurah Damar Datta Nararya
- **NIS:** 7493
- **Sekolah:** SMK TI Bali Global Denpasar
- **Tempat PKL:** PT. Indo Apps Solusindo
- **Periode PKL:** Juli–Desember (6 bulan)
- **Jenis produk:** Website presentasi digital interaktif berbasis slide/section
- **Pengguna utama:** Presenter (siswa) dan penguji
- **Bahasa antarmuka:** Indonesia formal, natural, dan mudah dipahami

### 1.2 Ringkasan Proyek

Website ini menjadi media presentasi laporan Praktik Kerja Lapangan yang runtut, profesional, informatif, dan mudah dipahami. Pengalaman utama bukan membaca laporan panjang, melainkan mengikuti alur presentasi yang terdiri dari 12 slide. Setiap slide memiliki tujuan, identitas konten, dan posisi yang jelas dalam narasi.

Presentasi mencakup pembuka, latar belakang, sejarah dan profil perusahaan, perjalanan kegiatan PKL, aplikasi dan tools, proses instalasi Laravel, perancangan UI/UX, implementasi website, pembelajaran, kesimpulan dan saran, serta penutup untuk diskusi.

### 1.3 Kebutuhan yang Mendasari

Materi laporan menjelaskan bahwa teknologi terus berkembang dan manusia menggunakannya untuk mencari informasi serta membantu pekerjaan. Perkembangan tersebut menuntut tenaga ahli yang terdidik, terampil, dan profesional. SMK TI Bali Global Denpasar mengembangkan mutu pendidikan agar mampu mengimbangi perubahan ilmu pengetahuan dan teknologi.

Kurikulum sekolah menuntut peserta didik memiliki ilmu pengetahuan di bidang teknologi informasi serta keterampilan menerapkan ilmu tersebut. Oleh karena itu, Praktik Kerja Lapangan di kelas XI ditetapkan sebagai pelajaran wajib. Melalui PKL, siswa dilatih bersosialisasi, bertanggung jawab, menghadapi tantangan dunia kerja, dan memahami pekerjaan yang sesungguhnya.

Website ini menjawab kebutuhan tersebut sebagai media presentasi yang mampu menampilkan pengalaman PKL secara terstruktur, profesional, dan berbasis bukti visual.

### 1.4 Ruang Lingkup

**Termasuk dalam ruang lingkup:**

- Perencanaan dan implementasi 12 slide presentasi.
- Navigasi slide, thumbnail sidebar, toolbar, indikator posisi, dan keyboard navigation.
- Empat CTA interaktif pada profil perusahaan.
- Timeline enam bulan Juli–Desember dengan tampilan detail kegiatan.
- Sistem placeholder aset yang konsisten.
- Komponen card collage untuk slide 06, 07, dan 09 dengan variasi komposisi.
- Satu gambar utama Figma pada slide 08.
- Struktur data konten terpusat agar mudah diperbarui.
- Responsivitas desktop, tablet, dan mobile.
- Aksesibilitas WCAG 2.2 AA sebagai acuan.
- Pengujian fungsional, visual, responsif, aksesibilitas, dan akurasi konten.

**Di luar ruang lingkup tahap ini:**

- Pembuatan `DESIGN_SYSTEM.md`.
- Coding dan implementasi website.
- Pembuatan logo, foto, screenshot, atau aset dokumentasi palsu.
- Sistem admin/CMS untuk mengelola konten.
- Autentikasi pengguna.
- Basis data untuk menyimpan konten presentasi.
- Ekspor PDF, multi-bahasa, analitik, atau fitur di luar presentasi.
- Penambahan slide baru tanpa persetujuan.

### 1.5 Batasan Proyek

- Seluruh materi yang diberikan pengguna adalah sumber utama.
- Informasi yang belum tersedia wajib memakai placeholder dan dicatat pada Bagian 20.
- Tidak boleh menampilkan BAB, nomor bab, atau nomor subbab pada website.
- Tidak boleh mengarang data, nama, tanggal, teknologi, aplikasi, kegiatan, atau pencapaian.
- Tidak boleh membuat aset gambar palsu atau menggunakan gambar acak sebagai dokumentasi.
- Struktur 12 slide tidak boleh dikurangi; penambahan slide memerlukan persetujuan.
- `DESIGN_SYSTEM.md` belum tersedia, sehingga nilai visual final belum ditetapkan.
- Interaksi detail harus tetap mudah diakses dan menyediakan jalan kembali ke slide utama.

### 1.6 Definisi Istilah

| Istilah | Makna dalam dokumen ini |
|---|---|
| Slide | Satu bagian presentasi dengan tujuan dan konten tertentu; total 12 slide utama |
| Presentation shell | Kerangka utama berisi sidebar, canvas slide, dan toolbar |
| Thumbnail sidebar | Navigasi visual di sisi kiri yang menampilkan preview setiap slide |
| Detail layer | Panel/modal/halaman detail yang dibuka dari CTA atau timeline |
| Placeholder | Penanda area untuk konten/aset yang belum tersedia; bukan konten final |
| Card collage | Komposisi kartu foto dengan variasi ukuran, posisi, rotasi, dan kedalaman |
| TBD | Informasi yang belum tersedia dan harus dikonfirmasi |
| Deep link | URL yang dapat membuka slide atau detail tertentu secara langsung |

---

## 2. Project Objectives

### 2.1 Tujuan Produk

1. Menyediakan media presentasi laporan PKL yang profesional, modern, dan mudah dipahami.
2. Menampilkan seluruh materi laporan dalam alur 12 slide yang runtut.
3. Memudahkan presenter berpindah slide dan membuka informasi detail tanpa kehilangan konteks.
4. Menampilkan bukti visual kegiatan dan hasil implementasi secara terstruktur.
5. Menjaga akurasi konten dan membedakan dengan jelas antara materi final dan placeholder.

### 2.2 Tujuan Pengalaman

1. Pengguna selalu mengetahui posisi slide saat ini.
2. Navigasi dapat dilakukan dengan tombol, thumbnail, dan keyboard.
3. Perpindahan slide terasa halus, tidak memperlambat, dan tidak mengganggu keterbacaan.
4. CTA profil perusahaan dan timeline terasa interaktif, bukan sekadar tautan statis.
5. Pengguna dapat kembali ke slide utama dengan mudah setelah membuka detail.
6. Presentasi tetap nyaman digunakan pada desktop, tablet, dan mobile.

### 2.3 Tujuan Konten

1. Mempertahankan nama perusahaan, sekolah, dan identitas presenter.
2. Menyampaikan materi pengguna tanpa mengubah makna.
3. Memecah narasi panjang menjadi bagian yang nyaman dibaca.
4. Tidak menampilkan label BAB atau nomor bab/subbab.
5. Menggunakan placeholder untuk informasi yang belum tersedia.
6. Menghindari klaim yang tidak didukung materi.

### 2.4 Tujuan Teknis

1. Memanfaatkan stack proyek yang sudah ada: Laravel 12, Blade, Tailwind CSS v4, dan Vite 7.
2. Menjaga arsitektur tetap ringan tanpa menambah framework frontend yang tidak diperlukan.
3. Memusatkan konten pada satu sumber data yang mudah diperbarui.
4. Menyediakan sistem aset dan placeholder yang konsisten.
5. Menjaga performa, aksesibilitas, dan maintainability.
6. Menyediakan pengujian yang sesuai dengan kemampuan proyek saat ini.

### 2.5 Kriteria Keberhasilan

- Seluruh 12 slide tersedia dan dapat diakses.
- Empat CTA profil perusahaan berfungsi dan menampilkan informasi yang relevan.
- Timeline memiliki enam titik Juli–Desember dan setiap bulan menyediakan tempat untuk 3–5 kegiatan.
- Tidak ada label BAB atau nomor bab/subbab pada tampilan website.
- Tidak ada data atau aset yang dikarang.
- Seluruh placeholder tercatat dan mudah diganti.
- Navigasi keyboard, fokus, dan pembaca layar dapat digunakan.
- Tampilan tidak terpotong dan tidak mengalami horizontal overflow pada ukuran layar yang didukung.
- Pengujian fungsional, responsif, dan aksesibilitas dasar lulus.
- Developer dapat mengimplementasikan website hanya dengan mengikuti dokumen ini dan `DESIGN_SYSTEM.md` yang akan disusun terpisah.

---

## 3. Target Audience

### 3.1 Audiens Primer

| Audiens | Kebutuhan | Konteks penggunaan |
|---|---|---|
| Presenter (siswa) | Menyampaikan laporan secara runtut, profesional, dan percaya diri | Presentasi di depan penguji, menggunakan laptop/proyektor |
| Penguji/guru | Memahami latar belakang, kegiatan, hasil, dan pembelajaran PKL | Menyimak presentasi, bertanya, dan menilai |
| Pembimbing perusahaan | Melihat dokumentasi kegiatan dan hasil PKL | Kunjungan/penilaian atau presentasi akhir |

### 3.2 Audiens Sekunder

- Siswa lain yang ingin mengetahui gambaran PKL.
- Pihak sekolah yang ingin melihat dokumentasi kegiatan.
- Perwakilan perusahaan yang ingin melihat penyajian hasil kerja.
- Pengunjung yang membuka website setelah presentasi.

### 3.3 Kebutuhan Audiens

1. **Kejelasan struktur:** audiens harus tahu sedang berada di bagian mana.
2. **Keterbacaan:** teks tidak boleh terlalu panjang, terlalu kecil, atau terpotong.
3. **Bukti visual:** foto dokumentasi dan screenshot menjadi pendukung utama.
4. **Navigasi cepat:** presenter harus dapat berpindah slide tanpa mencari menu.
5. **Informasi detail:** penguji dapat meminta penjelasan lebih dalam melalui CTA/timeline.
6. **Profesionalitas:** tampilan harus mendukung kredibilitas presentasi, bukan menarik perhatian berlebihan.

### 3.4 Konteks Perangkat

- **Desktop/laptop:** perangkat utama presentasi, sering terhubung ke proyektor.
- **Tablet:** perangkat pendukung untuk melihat detail atau presentasi informal.
- **Mobile:** akses setelah presentasi; membutuhkan layout satu kolom dan navigasi yang mudah.
- **Layar proyektor:** kontras dan ukuran teks harus tetap terbaca dari jarak tertentu.

---

## 4. Presentation Concept

### 4.1 Konsep Utama

Website dirancang sebagai **digital editorial slide deck**: pengalaman presentasi yang bersih, profesional, dan terstruktur, dengan komposisi editorial yang tidak monoton. Setiap slide memiliki fokus konten yang jelas, didukung navigasi visual yang konsisten.

Presentasi bukan kumpulan halaman statis. Pengguna dapat:
- berpindah antar-slide melalui tombol, thumbnail, dan keyboard;
- membuka detail profil perusahaan dari empat CTA;
- membuka detail kegiatan setiap bulan dari timeline;
- melihat dokumentasi gambar dalam ukuran lebih besar;
- kembali ke slide utama tanpa kehilangan posisi.

### 4.2 Alur Narasi

Alur presentasi mengikuti urutan berikut:

1. **Pembuka** — memperkenalkan identitas dan tujuan presentasi.
2. **Konteks** — menjelaskan latar belakang dan pentingnya PKL.
3. **Perusahaan** — memperkenalkan sejarah, profil, visi, misi, logo, struktur organisasi, dan produk.
4. **Perjalanan** — menampilkan kegiatan PKL dari Juli sampai Desember.
5. **Proses teknis** — menjelaskan tools, instalasi Laravel, perancangan UI/UX, dan implementasi.
6. **Refleksi** — menyampaikan pembelajaran teknis dan nonteknis.
7. **Penutup** — kesimpulan, saran, dan ajakan diskusi.

### 4.3 Prinsip Pengalaman

1. **Content first:** konten menjadi fokus; elemen UI tidak boleh mengalahkan materi.
2. **Position awareness:** pengguna selalu mengetahui slide aktif dan total slide.
3. **Low-friction navigation:** navigasi utama selalu dapat dijangkau.
4. **Progressive disclosure:** informasi detail dibuka saat dibutuhkan, tidak memenuhi slide utama.
5. **Visual evidence:** foto dokumentasi dan screenshot menjadi bukti, bukan dekorasi.
6. **Calm motion:** animasi halus, singkat, dan tidak mengganggu.
7. **Accessible by default:** keyboard, fokus, kontras, dan reduced motion diperhatikan sejak awal.
8. **Honest placeholders:** area yang belum memiliki aset ditandai jelas, bukan diisi gambar palsu.

### 4.4 Ketergantungan pada Design System

`DESIGN_SYSTEM.md` belum tersedia. Karena itu, `PLAN.md` ini:

- **tidak menetapkan palet, font final, radius, shadow, atau token visual final;**
- menetapkan struktur, fungsi, state, ukuran indikatif, dan perilaku komponen;
- mengacu pada `DESIGN_SYSTEM_MASTER_PROMPT.md` sebagai arah visual yang perlu diwujudkan pada dokumen terpisah;
- mencatat perbedaan arah visual pada Bagian 20 sebagai keputusan yang harus diselesaikan sebelum implementasi.

**Catatan penting:** Slide 08 akan menampilkan karakteristik desain Figma sesuai materi, yaitu putih dengan biru tua, biru medium, biru muda, dan abu-abu. Sementara `DESIGN_SYSTEM_MASTER_PROMPT.md` menetapkan arah Burgundy–Rose. Perbedaan ini tidak diselesaikan secara sepihak dalam `PLAN.md`; keputusan final dicatat sebagai **D01** pada Bagian 20.

### 4.5 Mode Pengalaman

| Mode | Deskripsi | Kapan digunakan |
|---|---|---|
| Presentation mode | Slide aktif ditampilkan di canvas utama; sidebar dan toolbar tersedia | Saat presentasi berlangsung |
| Detail overlay | Panel/modal di atas presentasi untuk CTA profil atau bulan timeline | Saat penguji meminta informasi lebih dalam |
| Standalone detail page | Halaman detail mandiri dengan tautan kembali ke slide terkait | Fallback tanpa JavaScript, akses langsung, atau berbagi tautan |
| Fullscreen mode | Canvas presentasi memenuhi layar; sidebar dapat disembunyikan | Saat presentasi dengan proyektor |
| Mobile mode | Sidebar menjadi drawer/horizontal strip; slide dapat digulir vertikal | Saat diakses dari ponsel |

### 4.6 Aturan Konten Presentasi

- Tidak menampilkan label BAB, nomor bab, atau nomor subbab.
- Tidak menampilkan paragraf laporan yang terlalu panjang dalam satu blok.
- Setiap slide memiliki satu pesan utama yang mudah ditangkap.
- Materi yang diringkas tidak boleh mengubah makna.
- Placeholder harus terlihat sebagai placeholder, bukan konten final.
- Tidak ada slide tambahan tanpa persetujuan.

---

## 5. Information Architecture

### 5.1 Peta Situs

```text
/
├── Presentation Shell
│   ├── Slide 01 — Cover / Opening
│   ├── Slide 02 — Latar Belakang
│   ├── Slide 03 — Sejarah Perusahaan
│   ├── Slide 04 — Profil Perusahaan
│   │   ├── Detail: Visi dan Misi
│   │   ├── Detail: Logo dan Filosofi
│   │   ├── Detail: Struktur Organisasi
│   │   └── Detail: Produk Perusahaan
│   ├── Slide 05 — Perjalanan Kegiatan PKL
│   │   ├── Detail: Juli
│   │   ├── Detail: Agustus
│   │   ├── Detail: September
│   │   ├── Detail: Oktober
│   │   ├── Detail: November
│   │   └── Detail: Desember
│   ├── Slide 06 — Aplikasi dan Tools
│   ├── Slide 07 — Proses Instalasi Laravel
│   ├── Slide 08 — Perancangan UI/UX
│   ├── Slide 09 — Implementasi Website
│   ├── Slide 10 — Pembelajaran Selama PKL
│   ├── Slide 11 — Kesimpulan dan Saran
│   └── Slide 12 — Closing / Diskusi
├── /profil/visi-misi
├── /profil/logo-filosofi
├── /profil/struktur-organisasi
├── /profil/produk
├── /pkl/juli
├── /pkl/agustus
├── /pkl/september
├── /pkl/oktober
├── /pkl/november
└── /pkl/desember
```

### 5.2 Hierarki Informasi

| Level | Isi | Peran |
|---|---|---|
| Level 1 | Presentation shell | Menjaga konsistensi navigasi dan posisi |
| Level 2 | 12 slide utama | Menyampaikan alur presentasi |
| Level 3 | Detail overlay/halaman | Menyediakan informasi mendalam tanpa memenuhi slide |
| Level 4 | Lightbox gambar | Melihat dokumentasi dalam ukuran lebih besar |

### 5.3 Model Navigasi

- **Navigasi utama:** previous/next, thumbnail sidebar, keyboard Arrow Left/Right, indikator posisi, progress.
- **Navigasi langsung:** klik thumbnail untuk menuju slide tertentu.
- **Navigasi detail:** klik CTA/timeline untuk membuka detail; tombol tutup, Esc, dan browser back untuk kembali.
- **Navigasi mobile:** drawer atau horizontal thumbnail strip; toolbar tetap mudah dijangkau.
- **Navigasi fallback:** tautan detail standalone tetap berfungsi tanpa JavaScript.

### 5.4 Model URL dan State

| State | URL yang disarankan | Perilaku |
|---|---|---|
| Slide aktif | `/?slide=4` | Server merender slide 4 sebagai aktif; JavaScript memperbarui URL tanpa reload |
| Detail profil | `/profil/visi-misi` | Overlay saat JavaScript aktif; halaman mandiri saat diakses langsung |
| Detail timeline | `/pkl/juli` | Overlay saat JavaScript aktif; halaman mandiri saat diakses langsung |
| Kembali dari detail | `/?slide=4` atau `/?slide=5` | Mengembalikan pengguna ke slide asal |
| Fullscreen | Tidak mengubah URL | State hanya di sisi klien |

**Prinsip:** URL harus dapat dibagikan dan tombol back browser harus berfungsi. State slide tidak boleh hanya tersimpan di memori JavaScript.

### 5.5 Model Konten

Konten presentasi direncanakan tersimpan dalam satu sumber data terpusat, bukan tersebar di banyak file Blade. Struktur data minimal mencakup:

| Grup Data | Isi |
|---|---|
| `meta` | Judul presentasi, nama, NIS, sekolah, perusahaan, periode |
| `slides` | 12 metadata slide: id, judul, label navigasi, komponen, status konten |
| `profile` | Visi, misi, makna logo, daftar peran organisasi, produk |
| `timeline` | Enam bulan, kapasitas 3–5 kegiatan, daftar kegiatan |
| `tools` | Daftar aplikasi/tools, deskripsi, foto |
| `installation` | Tahapan instalasi Laravel, deskripsi, foto |
| `figma` | Satu gambar utama dan ringkasan karakteristik desain |
| `implementation` | Data proyek, deskripsi, dokumentasi |
| `learning` | Kategori teknis dan nonteknis |
| `conclusion` | Kesimpulan, saran perusahaan, saran sekolah |
| `closing` | Pesan penutup dan ajakan diskusi |
| `assets` | Path, alt text, rasio, status ketersediaan |

### 5.6 Prinsip Information Architecture

1. Satu slide = satu tujuan utama.
2. Informasi detail tidak boleh mengganggu alur slide utama.
3. Setiap detail harus memiliki jalan kembali yang jelas.
4. Navigasi harus konsisten di semua slide.
5. Pengguna tidak boleh tersesat setelah membuka overlay atau halaman detail.
6. Konten yang belum tersedia harus terlihat sebagai placeholder, bukan bagian dari narasi final.

---

## 6. Complete Slide Structure

### 6.1 Inventaris Slide

| No | Slide | Tujuan utama | Status konten awal |
|---:|---|---|---|
| 01 | Cover / Opening | Memperkenalkan presentasi dan identitas presenter | Sebagian; logo sekolah belum tersedia |
| 02 | Latar Belakang | Menjelaskan konteks teknologi, pendidikan, dan PKL | Siap dari materi |
| 03 | Sejarah Perusahaan | Menjelaskan perjalanan PT. Indo Apps Solusindo | Siap dari materi |
| 04 | Profil Perusahaan | Menyediakan empat pintu informasi perusahaan | Sebagian; logo, struktur, deskripsi tugas, dan gambar produk belum tersedia |
| 05 | Perjalanan Kegiatan PKL | Menampilkan timeline Juli–Desember | Menunggu data kegiatan |
| 06 | Aplikasi dan Tools | Menampilkan tools persiapan lingkungan Laravel | Menunggu daftar dan foto |
| 07 | Proses Instalasi Laravel | Menampilkan tahapan instalasi | Menunggu tahapan dan foto |
| 08 | Perancangan UI/UX | Menampilkan satu gambar Figma dan karakteristik desain | Menunggu gambar Figma |
| 09 | Implementasi Website | Menampilkan hasil implementasi Laravel | Menunggu data proyek dan foto |
| 10 | Pembelajaran Selama PKL | Menyampaikan pembelajaran teknis dan nonteknis | Siap dari materi |
| 11 | Kesimpulan dan Saran | Menyampaikan kesimpulan dan saran | Siap dari materi |
| 12 | Closing / Diskusi | Menutup presentasi dan membuka diskusi | Siap dari materi |

### 6.2 Slide 01 — Cover / Opening

**Tujuan:** Memberikan pembuka yang berkesan, elegan, dan profesional, serta membuat identitas presenter mudah ditemukan.

**Pesan utama:** Presentasi laporan PKL oleh I Gusti Ngurah Damar Datta Nararya.

**Konten wajib:**

- Judul: **Website Presentasi Laporan PKL**.
- Placeholder logo sekolah; logo asli akan diberikan kemudian.
- Nama: **I Gusti Ngurah Damar Datta Nararya**.
- NIS: **7493**.
- Konteks identitas: SMK TI Bali Global Denpasar dan PT. Indo Apps Solusindo.
- Periode PKL: Juli–Desember.

**Struktur visual yang direncanakan:**

- Komposisi editorial asimetris dengan judul besar sebagai fokus.
- Area logo sekolah di bagian atas atau samping, menggunakan placeholder yang jelas.
- Blok identitas presenter ditempatkan pada area yang mudah ditemukan.
- Ruang kosong yang cukup agar tidak terasa padat.
- Ornamen minimal; tidak membuat logo sekolah sendiri.

**Komponen:** `SlideCover`, `AssetPlaceholder`, `IdentityBlock`, `PresentationHint`, `PrimaryButton`.

**Interaksi:**

- Tombol **Mulai Presentasi** menuju slide 02.
- Petunjuk navigasi singkat: gunakan tombol panah atau tombol next/previous.
- Tidak ada auto-advance.

**Aset:** Logo sekolah (pending). Tidak ada foto presenter karena belum tersedia.

**Responsif:**

- Desktop: komposisi dua area, judul besar, identitas di bawah/samping.
- Tablet: judul dan identitas ditumpuk secara terkontrol.
- Mobile: satu kolom, judul tetap dominan, logo tidak memenuhi layar.

**Kriteria selesai:**

- Judul, nama, NIS, sekolah, perusahaan, dan periode tampil benar.
- Logo sekolah berupa placeholder, bukan logo rekaan.
- Identitas presenter terbaca dalam tiga detik pertama.
- Tombol mulai dapat digunakan dengan keyboard.

**Status konten:** Sebagian siap; menunggu logo sekolah.

### 6.3 Slide 02 — Latar Belakang

**Tujuan:** Menjelaskan mengapa PKL menjadi bagian penting dari pendidikan di SMK TI Bali Global Denpasar.

**Pesan utama:** Perkembangan teknologi menuntut kompetensi nyata, dan PKL menjadi sarana menerapkan ilmu serta mengenal dunia kerja.

**Konten wajib:** Materi dari `PLAN_MASTER_PROMPT.md` dipecah menjadi empat blok editorial:

1. **Teknologi dan kehidupan manusia** — teknologi digunakan untuk mencari informasi dan membantu pekerjaan; perkembangan teknologi informasi berlangsung pesat.
2. **Kebutuhan tenaga ahli** — diperlukan tenaga terdidik, terampil, dan profesional; SMK TI Bali Global Denpasar terus mengembangkan mutu pendidikan.
3. **Kurikulum dan PKL** — peserta didik dituntut memiliki ilmu dan keterampilan; PKL di kelas XI menjadi pelajaran wajib.
4. **Pengalaman dunia kerja** — PKL melatih sosialisasi, tanggung jawab, adaptasi terhadap tantangan, dan pemahaman pekerjaan sesungguhnya.

**Struktur visual yang direncanakan:**

- Layout editorial dua kolom pada desktop: pernyataan pembuka besar di satu sisi, blok narasi di sisi lain.
- Gunakan pull quote dari materi, bukan kalimat baru yang mengubah makna.
- Setiap blok diberi label tematik singkat, bukan nomor bab/subbab.
- Hindari satu blok teks panjang; pecah dengan jarak dan hierarki yang jelas.

**Komponen:** `SlideHeader`, `EditorialLead`, `NarrativeBlock`, `PullQuote`, `SectionLabel`.

**Interaksi:** Tidak ada interaksi khusus; fokus pada keterbacaan dan transisi masuk yang halus.

**Aset:** Tidak ada aset wajib. Ornamen dekoratif hanya boleh digunakan bila tidak mengganggu teks.

**Responsif:**

- Desktop: dua kolom asimetris.
- Tablet: dua kolom dengan proporsi lebih seimbang.
- Mobile: satu kolom; urutan blok tetap logis.

**Kriteria selesai:**

- Empat gagasan utama materi tersampaikan tanpa mengubah makna.
- Tidak ada label BAB atau nomor bab/subbab.
- Tidak ada paragraf yang terlalu panjang.
- Tidak ada klaim baru di luar materi.

**Status konten:** Siap; copy final perlu penyuntingan bahasa tanpa mengubah makna.

### 6.4 Slide 03 — Sejarah Perusahaan

**Tujuan:** Menjelaskan perjalanan PT. Indo Apps Solusindo secara runtut dan menarik.

**Pesan utama:** Indo Apps Solusindo tumbuh dari gagasan profesional muda menjadi mitra penyedia produk dan jasa teknologi informasi.

**Konten wajib:** Susun timeline dari materi berikut:

| Urutan | Label node | Inti materi |
|---:|---|---|
| 1 | 2017 — Berdiri | Perusahaan berdiri pada tahun 2017 di Denpasar, Bali, dari gagasan sekelompok profesional muda dengan visi menghadirkan solusi teknologi informasi yang relevan. |
| 2 | Awal Perjalanan | Mengerjakan proyek aplikasi mobile dan web berskala kecil untuk UMKM dan institusi lokal. |
| 3 | Kepercayaan Mitra | Kualitas layanan dan dedikasi membuat perusahaan dipercaya oleh mitra dari sektor pendidikan, kesehatan, hingga e-commerce. |
| 4 | Produk Digital | Merancang dan mengimplementasikan aplikasi HRD serta edukasi digital yang digunakan sejumlah institusi pendidikan. |
| 5 | Riset dan Pengembangan | Membentuk divisi riset dan pengembangan (R&D) sebagai upaya menghadirkan inovasi teknologi. |
| 6 | Saat Ini | Dikenal sebagai mitra penyedia produk dan jasa teknologi informasi; menyelenggarakan pelatihan, workshop, dan konsultasi digital. |

**Konten visi perusahaan:** Perusahaan mengusung visi menjadi leading industry di bidang teknologi informasi di Indonesia dengan menjunjung tinggi integritas, responsibilitas, dan kualitas serta terus mengembangkan solusi digital berbasis TI dan AI.

**Struktur visual yang direncanakan:**

- Timeline horizontal pada desktop; vertikal pada mobile.
- Tahun 2017 menjadi satu-satunya tahun eksplisit.
- Node lain menggunakan label peristiwa, bukan tahun rekaan.
- Garis timeline dan node memiliki state hover/focus.
- Kutipan visi ditempatkan sebagai penutup visual, bukan sebagai slide baru.

**Komponen:** `TimelineRail`, `TimelineNode`, `HistoryCard`, `QuoteBlock`.

**Interaksi:**

- Hover/focus pada node memperjelas label.
- Klik node dapat menyorot kartu penjelasan, tetapi bukan keharusan.
- Tidak ada detail halaman tambahan pada slide ini.

**Aset:** Tidak ada aset wajib. Bila tersedia foto kantor/history, dapat ditambahkan sebagai pendukung tanpa mengarang caption.

**Responsif:**

- Desktop: timeline horizontal dengan kartu bergantian atas/bawah.
- Tablet: timeline horizontal yang lebih rapat atau dua baris.
- Mobile: timeline vertikal; tidak ada horizontal scroll.

**Kriteria selesai:**

- Seluruh peristiwa dari materi tercakup.
- Tidak ada tahun, pencapaian, atau fakta tambahan.
- Tidak ada label BAB/nomor subbab.
- Timeline tetap terbaca pada mobile.

**Status konten:** Siap dari materi.

### 6.5 Slide 04 — Profil Perusahaan

**Tujuan:** Menjadi pusat navigasi informasi profil perusahaan melalui empat CTA yang jelas.

**Pesan utama:** Profil Indo Apps Solusindo dapat dipahami melalui visi-misi, logo, struktur organisasi, dan produk.

**Konten wajib:** Empat CTA berikut.

#### CTA 1 — Visi dan Misi

**Visi:** Mendekatkan dunia aplikasi dan literasi digital ke berbagai perusahaan dan lembaga pemerintahan.

**Misi:**

1. Mengembangkan aplikasi dan sistem teknologi informasi yang inovatif untuk memenuhi kebutuhan klien.
2. Memberikan layanan berkualitas untuk mendukung pelanggan dalam mencapai kesuksesan.
3. Menjadi pusat keunggulan dalam penelitian dan pengembangan teknologi informasi.
4. Mendorong pertumbuhan profesional pemangku kepentingan.
5. Memberikan kontribusi positif kepada sekolah, perguruan tinggi, dan komunitas melalui kolaborasi.
6. Mendorong gerakan teknologi ramah lingkungan.

#### CTA 2 — Logo dan Filosofi

- Placeholder logo PT. Indo Apps Solusindo.
- Makna logo:
  - Bentuk simbol geometris: struktur, presisi, kreativitas, dan keterhubungan.
  - Biru: inovasi, kecerdasan, kepercayaan, dan perkembangan teknologi.
  - Abu-abu: profesionalisme, stabilitas, dan keseimbangan.
  - Hitam: ketegasan, kredibilitas, dan profesionalisme.
  - Tulisan Indo Apps: identitas Indonesia dan orientasi pada pengembangan aplikasi serta teknologi digital.
  - Perpaduan bentuk dan warna: integrasi kreativitas, kemampuan teknis, inovasi, dan profesionalisme.

#### CTA 3 — Struktur Organisasi

- Placeholder gambar struktur organisasi.
- Daftar peran:
  1. Founder.
  2. Direktur.
  3. Direktur I Bidang Kerja Sama, SDM dan Keuangan.
  4. Direktur II Bidang TI dan Software.
  5. Sekretaris.
  6. Staf Administrasi.
  7. Programmer.
  8. Software Engineer.
  9. Data Analyst.
  10. Peserta Magang atau Praktik Kerja Lapangan.
- Deskripsi tugas setiap peran **TBD**; harus diambil dari materi laporan, bukan dikarang.
- Jangan menggambar ulang hierarki organisasi secara rekaan. Gunakan placeholder gambar struktur organisasi dan tampilkan daftar peran sebagai daftar, bukan bagan hierarki buatan.

#### CTA 4 — Produk Perusahaan

| Produk | Jenis | Gambar |
|---|---|---|
| BUMDES Desa Paksebali Klungkung | Apps Development Desa | Placeholder |
| Cafe Fratello | Web Development Cafe | Placeholder |
| SMK Jaya Berdikari | Web Development SMK | Placeholder |

- Jangan menambahkan fitur, hasil, atau deskripsi yang belum diberikan.

**Struktur visual yang direncanakan:**

- Grid empat kartu CTA pada desktop; dua kolom pada tablet; satu kolom pada mobile.
- Setiap kartu memiliki ikon, judul, ringkasan satu baris, dan affordance “Lihat detail”.
- Kartu memiliki state hover, focus, active, dan selected.
- Empat CTA terlihat jelas tanpa harus membuka menu lain.

**Komponen:** `ProfileCTAGrid`, `ProfileCTACard`, `DetailOverlay`, `DialogHeader`, `RoleList`, `ProductCard`.

**Interaksi:**

- Klik kartu membuka detail overlay.
- Detail overlay dapat ditutup dengan tombol tutup, Esc, atau kembali ke slide.
- Fokus kembali ke kartu asal setelah overlay ditutup.
- URL detail dapat dibagikan; browser back berfungsi.
- Pada perangkat sentuh, target kartu minimal 44px dan tidak mengandalkan hover.

**Aset:** Logo perusahaan, gambar struktur organisasi, tiga gambar produk (semua pending).

**Responsif:**

- Desktop: grid 2×2.
- Tablet: grid 2×2 dengan padding lebih kecil.
- Mobile: satu kolom; detail overlay menjadi full-screen sheet.

**Kriteria selesai:**

- Empat CTA tampil dan dapat diklik.
- Visi, enam misi, makna logo, sepuluh peran, dan tiga produk tercakup.
- Tidak ada nama orang atau jabatan tambahan.
- Deskripsi tugas yang belum tersedia ditandai TBD, bukan dikarang.
- Kembali ke slide 04 mudah.

**Status konten:** Sebagian siap; menunggu logo, gambar struktur, deskripsi tugas, dan gambar produk.

### 6.6 Slide 05 — Perjalanan Kegiatan PKL

**Tujuan:** Menampilkan perjalanan kegiatan PKL dari Juli sampai Desember melalui timeline interaktif.

**Pesan utama:** Kegiatan PKL berlangsung selama enam bulan dan dapat ditelusuri per bulan.

**Konten wajib:**

- Enam titik: Juli, Agustus, September, Oktober, November, Desember.
- Setiap bulan menyediakan tempat untuk 3–5 kegiatan.
- Setiap titik memiliki dot interaktif, hover state, animasi halus, dan dapat diklik.
- Bulan aktif dan indikator navigasi harus terlihat.
- Data kegiatan **belum tersedia**; jangan mengarang kegiatan.

**Struktur visual yang direncanakan:**

- Timeline horizontal pada desktop dengan enam node dan garis progres.
- Setiap node menampilkan nama bulan dan status data: “Belum ada data” atau jumlah kegiatan.
- Bulan aktif memiliki penanda visual yang jelas, bukan hanya warna.
- Detail bulan dibuka dalam overlay/halaman detail dengan kartu kegiatan.
- Pada mobile, timeline berubah menjadi vertikal; tidak ada horizontal scroll.

**Komponen:** `TimelineRail`, `TimelineNode`, `MonthDetail`, `ActivityCard`, `EmptyState`, `ProgressIndicator`.

**Interaksi:**

- Hover/focus menampilkan preview nama bulan.
- Klik/Enter/Space membuka detail bulan.
- Di dalam detail: tombol bulan sebelumnya/berikutnya, tombol tutup, dan tombol kembali ke timeline.
- Bulan aktif tetap terlihat saat detail dibuka.
- URL detail dapat dibagikan; browser back berfungsi.

**Aset:** Foto dokumentasi kegiatan (pending); setiap kegiatan dapat memiliki gambar dan caption.

**Responsif:**

- Desktop: timeline horizontal.
- Tablet: timeline horizontal dengan label lebih ringkas.
- Mobile: timeline vertikal; detail bulan full-screen.

**Kriteria selesai:**

- Enam bulan tampil lengkap.
- Setiap bulan memiliki kapasitas 3–5 kegiatan.
- Tidak ada kegiatan yang dikarang.
- Bulan aktif dan navigasi jelas.
- Detail bulan dapat dibuka dan ditutup dengan keyboard.

**Status konten:** Menunggu data kegiatan dan foto.

### 6.7 Slide 06 — Aplikasi dan Tools

**Tujuan:** Menjelaskan aplikasi/tools yang digunakan untuk mempersiapkan lingkungan instalasi Laravel.

**Pesan utama:** Persiapan lingkungan pengembangan didukung oleh sejumlah tools yang dokumentasinya ditampilkan secara visual.

**Konten wajib:**

- Beberapa foto dokumentasi dalam komposisi card collage.
- Setiap kartu memiliki foto, nama aplikasi/tool, dan deskripsi fungsi singkat.
- Nama aplikasi/tools **belum tersedia**; jangan mengarang daftar.
- Referensi gambar yang disebut “dilampirkan pengguna” belum ditemukan di repositori; statusnya pending.

**Struktur visual yang direncanakan:**

- Komposisi card collage dinamis: variasi ukuran, posisi, rotasi ringan, kedalaman, bayangan, dan sedikit efek bertumpuk/melayang.
- Jumlah slot awal: 6 kartu; dapat ditambah/dikurangi sesuai materi.
- Rotasi maksimal ringan (indikatif −2° sampai +2°); kartu kembali tegak saat hover/focus agar teks terbaca.
- Teks tidak boleh tertutup kartu lain.
- Setiap kartu memiliki area foto dengan rasio konsisten dan area teks yang selalu terlihat.

**Komponen:** `CollageGrid`, `CollageCard`, `ResponsiveImage`, `AssetPlaceholder`, `ImageCaption`.

**Interaksi:**

- Hover/focus mengangkat kartu dan memperjelas batas.
- Klik gambar dapat membuka lightbox.
- Tidak ada animasi yang menggeser layout secara tiba-tiba.

**Aset:** Foto dan nama tools (pending). Placeholder wajib digunakan sampai aset tersedia.

**Responsif:**

- Desktop: collage asimetris 2–3 kolom.
- Tablet: collage 2 kolom dengan rotasi lebih kecil.
- Mobile: satu kolom; rotasi dinonaktifkan bila mengganggu keterbacaan.

**Kriteria selesai:**

- Tidak ada nama tools yang dikarang.
- Foto dan keterangan terbaca.
- Komposisi dinamis tetapi tidak berantakan.
- Placeholder mudah diganti.

**Status konten:** Menunggu daftar tools dan foto.

### 6.8 Slide 07 — Proses Instalasi Laravel

**Tujuan:** Menjelaskan tahapan instalasi Laravel melalui kartu dokumentasi yang mudah diikuti.

**Pesan utama:** Proses instalasi Laravel memiliki sejumlah tahap yang didokumentasikan secara visual.

**Konten wajib:**

- Konsep card collage seperti slide 06, tetapi komposisi dan tata letak harus berbeda agar tidak tampak sebagai pengulangan.
- Setiap kartu memiliki foto dokumentasi, judul tahap, dan deskripsi singkat.
- Jumlah tahap **belum tersedia**; jangan menyatakan detail instalasi yang belum diberikan sebagai fakta.
- Jangan menuliskan perintah, versi, atau langkah teknis yang tidak ada di materi.

**Struktur visual yang direncanakan:**

- Komposisi “process rail”: kartu tahap tersusun mengikuti alur, dengan offset vertikal/horizontal yang terkontrol.
- Berbeda dari slide 06 yang berbentuk collage bebas; slide 07 lebih menekankan urutan.
- Nomor tahap bersifat penanda urutan, bukan nomor bab.
- Setiap kartu memiliki area foto, judul tahap, dan deskripsi singkat.
- Jumlah slot awal: 6 kartu; dapat disesuaikan.

**Komponen:** `ProcessCollage`, `ProcessCard`, `StepBadge`, `ResponsiveImage`, `AssetPlaceholder`.

**Interaksi:**

- Hover/focus menyorot kartu dan menampilkan garis alur.
- Klik gambar membuka lightbox.
- Tidak ada auto-play.

**Aset:** Foto dan judul tahap (pending).

**Responsif:**

- Desktop: process rail dengan offset terkontrol.
- Tablet: dua kolom bertahap.
- Mobile: satu kolom berurutan; nomor tahap tetap terlihat.

**Kriteria selesai:**

- Struktur mudah diisi dan diperbarui.
- Tidak ada detail instalasi yang dikarang.
- Komposisi berbeda dari slide 06.
- Teks dan foto terbaca.

**Status konten:** Menunggu data tahapan dan foto.

### 6.9 Slide 08 — Perancangan UI/UX

**Tujuan:** Menampilkan satu gambar utama desain UI Figma yang menjadi referensi implementasi.

**Pesan utama:** Perancangan UI/UX menjadi jembatan antara ide dan implementasi website.

**Konten wajib:**

- Satu gambar utama berukuran dominan; **hanya satu gambar**.
- Placeholder gambar Figma; jangan membuat gambar pengganti.
- Ringkasan karakteristik desain dalam poin, bukan paragraf panjang:
  - Pendekatan: **Modern Institutional Platform × Clean Corporate × Professional Editorial**.
  - Kesan: profesional, modern, elegan, bersih, informatif.
  - Warna: putih dengan biru tua, biru medium, biru muda, dan abu-abu.
  - Tipografi: sans-serif modern dengan hierarki jelas.
  - Layout: modular grid dan card-based composition.
  - Komponen: navbar, button, card, input, form, tabs, badge, sidebar yang konsisten dan reusable.
  - Bentuk: geometris, sudut membulat, border tipis, bayangan lembut.
  - Ikon: outline sederhana.
  - Interaksi: transisi halus, hover intuitif, micro-interaction.

**Struktur visual yang direncanakan:**

- Gambar Figma menjadi fokus utama, misalnya 65–75% area slide.
- Daftar karakteristik ditempatkan di sisi kanan atau bawah gambar dalam kategori ringkas.
- Tidak ada paragraf panjang.
- Tidak ada gambar dekoratif tambahan yang bersaing dengan gambar utama.

**Komponen:** `FigmaShowcase`, `AssetPlaceholder`, `CharacteristicList`, `CategoryChip`.

**Interaksi:**

- Klik gambar membuka lightbox ukuran besar.
- Zoom/pan hanya bila diperlukan; jangan mengorbankan navigasi keyboard.
- Tidak ada carousel gambar.

**Aset:** Gambar UI Figma (pending).

**Responsif:**

- Desktop: gambar dominan + panel karakteristik di samping.
- Tablet: gambar di atas, karakteristik di bawah.
- Mobile: gambar full-width, karakteristik satu kolom; gambar dapat dibuka lightbox.

**Kriteria selesai:**

- Hanya satu gambar utama.
- Tidak ada gambar pengganti yang dibuat sendiri.
- Karakteristik desain ringkas dan sesuai materi.
- Gambar mudah diganti.

**Status konten:** Menunggu gambar Figma.

### 6.10 Slide 09 — Implementasi Website

**Tujuan:** Menjelaskan hasil proyek website yang dibuat menggunakan Laravel.

**Pesan utama:** Implementasi website merupakan hasil penerapan proses dan desain yang telah dijelaskan.

**Konten wajib:**

- Beberapa placeholder foto dokumentasi.
- Ruang untuk judul proyek, deskripsi, dan dokumentasi.
- Foto hasil implementasi menjadi fokus.
- Kartu mudah ditambah, dikurangi, atau diganti.
- Nama proyek, fitur, dan hasil implementasi **belum tersedia**; jangan dikarang.

**Struktur visual yang direncanakan:**

- Layout berbeda dari slide 06 dan 07: satu gambar utama proyek + deretan screenshot pendukung, atau panel besar dengan rail dokumentasi.
- Fokus pada bukti visual hasil implementasi, bukan dekorasi.
- Setiap kartu memiliki judul, deskripsi singkat, dan gambar.
- Bila hanya ada satu proyek, kartu tambahan disembunyikan; bila ada beberapa, tampilkan sebagai koleksi.

**Komponen:** `ImplementationShowcase`, `ProjectFeatureCard`, `ScreenshotRail`, `Lightbox`, `AssetPlaceholder`.

**Interaksi:**

- Klik gambar membuka lightbox.
- Navigasi antar-screenshot di lightbox dengan tombol dan keyboard.
- Hover/focus pada kartu tidak menggeser layout.

**Aset:** Screenshot implementasi dan data proyek (pending).

**Responsif:**

- Desktop: gambar utama besar + rail screenshot.
- Tablet: gambar utama + grid dua kolom.
- Mobile: satu kolom; lightbox full-screen.

**Kriteria selesai:**

- Tidak ada nama proyek/fitur/hasil yang dikarang.
- Layout berbeda dari slide 06 dan 07.
- Foto menjadi fokus.
- Kartu mudah dikelola.

**Status konten:** Menunggu data proyek dan dokumentasi.

### 6.11 Slide 10 — Pembelajaran Selama PKL

**Tujuan:** Menyampaikan pembelajaran teknis dan nonteknis selama PKL.

**Pesan utama:** PKL memberikan pembelajaran teknis sekaligus kemampuan bekerja dan beradaptasi.

**Konten wajib:**

**Pembelajaran Teknis**

1. Mengenal dan mempersiapkan tools pengembangan.
2. Memahami lingkungan pengembangan Laravel.
3. Mempelajari tahapan instalasi dan konfigurasi.
4. Memahami hubungan desain UI dengan implementasi website.
5. Memahami proses pengembangan dan penyusunan proyek website.
6. Menggunakan dokumentasi dalam proses kerja.

**Pembelajaran Nonteknis**

1. Melatih tanggung jawab menyelesaikan tugas.
2. Beradaptasi dengan lingkungan kerja.
3. Melatih komunikasi dan kerja sama.
4. Mengembangkan kemampuan memecahkan masalah.
5. Mengatur waktu dan menyelesaikan pekerjaan secara terstruktur.

**Struktur visual yang direncanakan:**

- Dua kategori besar: teknis dan nonteknis.
- Kartu kategori, diagram dua kolom, atau layout editorial.
- Setiap item memakai kalimat yang ada di materi; jangan menambah klaim penguasaan.
- Gunakan ikon sederhana untuk membantu pemindaian, bukan menggantikan teks.

**Komponen:** `LearningCategory`, `LearningCard`, `IconLabel`, `EditorialGrid`.

**Interaksi:** Tidak ada interaksi wajib; hover/focus hanya untuk kartu yang dapat diklik bila nanti ditautkan ke bukti.

**Aset:** Tidak ada aset wajib.

**Responsif:**

- Desktop: dua kolom kategori.
- Tablet: dua kolom atau bertumpuk.
- Mobile: satu kolom; urutan teknis lalu nonteknis.

**Kriteria selesai:**

- Seluruh 6 pembelajaran teknis dan 5 nonteknis tercakup.
- Tidak ada klaim penguasaan teknologi atau pengalaman spesifik yang tidak didukung.
- Kategori mudah dibedakan.

**Status konten:** Siap dari materi.

### 6.12 Slide 11 — Kesimpulan dan Saran

**Tujuan:** Menyampaikan kesimpulan dan saran sebagai penutup substantif presentasi.

**Pesan utama:** PKL memberikan manfaat nyata, dan terdapat harapan untuk perusahaan serta sekolah.

**Konten wajib:**

**Kesimpulan**

- Penulis memperoleh banyak manfaat yang mungkin tidak diperoleh dalam pelajaran di sekolah.
- Di dunia kerja, penulis dituntut mandiri, sabar, dan bertanggung jawab dalam menyelesaikan tugas.
- Penulis berkesempatan menerapkan ilmu yang didapatkan di sekolah.

**Saran untuk perusahaan**

- Perusahaan diharapkan terus memberikan bimbingan dan arahan kepada peserta PKL, khususnya dalam memahami lingkungan kerja dan menyelesaikan tugas.
- Perusahaan diharapkan terus memberikan kesempatan kepada peserta PKL untuk mengembangkan keterampilan, menambah pengalaman, dan menerapkan ilmu dari sekolah.

**Saran untuk sekolah**

- Sekolah diharapkan terus meningkatkan pembelajaran praktik yang sesuai dengan kebutuhan dunia kerja, khususnya teknologi informasi dan pengembangan perangkat lunak.
- Sekolah diharapkan memberikan pembekalan yang lebih matang sebelum PKL.
- Sekolah diharapkan menjalin komunikasi yang baik dengan perusahaan agar PKL berjalan lancar dan bermanfaat.

**Struktur visual yang direncanakan:**

- Tiga bagian dipisahkan secara visual: kesimpulan, saran perusahaan, saran sekolah.
- Kesimpulan dapat menjadi pernyataan editorial besar.
- Dua saran ditampilkan sebagai kartu atau kolom sejajar.
- Pertahankan inti pesan; jangan menampilkan BAB/nomor subbab.

**Komponen:** `ConclusionBlock`, `SuggestionCard`, `QuoteBlock`, `SectionDivider`.

**Interaksi:** Tidak ada interaksi wajib.

**Aset:** Tidak ada aset wajib.

**Responsif:**

- Desktop: kesimpulan lebar, dua kartu saran di bawah.
- Tablet: kesimpulan penuh, saran dua kolom.
- Mobile: satu kolom berurutan.

**Kriteria selesai:**

- Tiga bagian terlihat jelas.
- Inti pesan tidak berubah.
- Tidak ada label BAB/nomor subbab.
- Teks tidak terlalu panjang.

**Status konten:** Siap dari materi.

### 6.13 Slide 12 — Closing / Diskusi

**Tujuan:** Menutup presentasi dengan sopan, ramah, dan profesional, serta mempersilakan penguji bertanya atau berdiskusi.

**Pesan utama:** Terima kasih atas perhatian dan kesempatan; presenter siap menerima pertanyaan, masukan, dan saran.

**Konten wajib:**

- **Terima Kasih**
- “Terima kasih atas perhatian dan kesempatan yang telah diberikan.”
- **Apakah ada pertanyaan atau hal yang ingin didiskusikan?**
- “Saya dengan senang hati siap menerima pertanyaan, masukan, dan saran.”

**Struktur visual yang direncanakan:**

- Komposisi tenang dengan ruang kosong yang cukup.
- Pesan utama menjadi fokus; tidak ada elemen yang mengalahkan teks.
- Tombol navigasi kembali ke awal dapat disediakan sebagai bantuan, bukan bagian dari klaim.
- Hindari penutup kaku atau berlebihan.

**Komponen:** `ClosingPanel`, `PrimaryButton`, `SecondaryButton`.

**Interaksi:**

- Tombol “Kembali ke Awal” menuju slide 01.
- Tidak ada auto-close atau countdown.

**Aset:** Tidak ada aset wajib.

**Responsif:** Satu kolom di semua ukuran; teks tetap terbaca.

**Kriteria selesai:**

- Pesan penutup dan ajakan diskusi tampil.
- Bahasa sopan dan tidak kaku.
- Tidak ada klaim tambahan yang tidak diperlukan.

**Status konten:** Siap dari materi.

---

## 7. Content and Narrative Flow

### 7.1 Alur Narasi Utama

| Slide | Pesan kunci | Sumber | Transisi ke slide berikutnya |
|---:|---|---|---|
| 01 | Ini adalah presentasi laporan PKL saya | Identitas proyek | Memperkenalkan konteks mengapa PKL ada |
| 02 | Perkembangan teknologi menuntut kompetensi nyata; PKL menjembatani sekolah dan dunia kerja | Materi latar belakang | Mengenalkan tempat PKL |
| 03 | Indo Apps Solusindo tumbuh sebagai mitra teknologi informasi | Materi sejarah | Membuka profil perusahaan secara lebih rinci |
| 04 | Profil perusahaan dapat dipahami melalui visi-misi, logo, struktur, dan produk | Materi profil | Memasuki pengalaman kegiatan PKL |
| 05 | Perjalanan PKL berlangsung dari Juli sampai Desember | Materi timeline (data kegiatan TBD) | Menjelaskan tools yang digunakan |
| 06 | Persiapan lingkungan pengembangan didukung sejumlah tools | Materi tools (TBD) | Memasuki proses instalasi Laravel |
| 07 | Instalasi Laravel memiliki tahapan yang didokumentasikan | Materi instalasi (TBD) | Menghubungkan proses dengan desain |
| 08 | Desain UI/UX menjadi referensi implementasi | Materi Figma dan karakteristik desain | Menunjukkan hasil implementasi |
| 09 | Implementasi website merupakan hasil penerapan proses dan desain | Materi implementasi (TBD) | Merefleksikan pembelajaran |
| 10 | PKL memberikan pembelajaran teknis dan nonteknis | Materi pembelajaran | Menyimpulkan pengalaman |
| 11 | PKL bermanfaat dan terdapat saran untuk perusahaan serta sekolah | Materi kesimpulan dan saran | Menutup presentasi |
| 12 | Presentasi selesai; penguji dipersilakan bertanya | Materi penutup | Akhir presentasi |

### 7.2 Prinsip Penyuntingan Konten

1. **Pertahankan makna:** ringkas kalimat tanpa mengubah arti.
2. **Pecah blok panjang:** satu blok idealnya 2–4 kalimat pendek.
3. **Gunakan subjudul tematik:** bukan nomor bab/subbab.
4. **Hindari pengulangan:** materi yang sama tidak diulang di beberapa slide tanpa fungsi.
5. **Pertahankan istilah:** nama perusahaan, sekolah, jabatan, dan produk ditulis sesuai sumber.
6. **Jangan menambah fakta:** tidak ada tahun, nama, angka, fitur, atau pencapaian baru.
7. **Bedakan kutipan dan ringkasan:** kutipan visi/misi dan pesan penutup dipertahankan; narasi panjang diringkas.
8. **Gunakan bahasa Indonesia formal:** hindari bahasa gaul, hiperbola, dan klaim pemasaran.
9. **Placeholder eksplisit:** gunakan label “Belum tersedia” atau “TBD”, bukan teks yang seolah-olah final.
10. **Konsisten dengan judul slide:** isi tidak boleh menyimpang dari tujuan slide.

### 7.3 Traceability Materi

| Materi sumber | Slide tujuan | Perlakuan |
|---|---|---|
| Latar belakang teknologi, pendidikan, dan PKL | 02 | Dipecah menjadi empat blok editorial; makna dipertahankan |
| Sejarah PT. Indo Apps Solusindo | 03 | Disusun sebagai timeline; hanya tahun 2017 yang eksplisit |
| Visi dan misi | 04 CTA 1 | Dipertahankan; misi ditampilkan sebagai daftar enam item |
| Makna logo | 04 CTA 2 | Dipertahankan sebagai poin; logo memakai placeholder |
| Struktur organisasi | 04 CTA 3 | Daftar peran dari materi; deskripsi tugas TBD; gambar struktur placeholder |
| Produk perusahaan | 04 CTA 4 | Nama dan jenis produk dipertahankan; gambar placeholder |
| Perjalanan kegiatan PKL | 05 | Struktur enam bulan; isi kegiatan TBD |
| Aplikasi dan tools | 06 | Struktur kartu; nama/foto/deskripsi TBD |
| Proses instalasi Laravel | 07 | Struktur tahapan; detail TBD |
| Perancangan UI/UX | 08 | Satu gambar Figma; karakteristik desain diringkas menjadi poin |
| Implementasi website | 09 | Struktur dokumentasi; nama/fitur/foto TBD |
| Pembelajaran teknis dan nonteknis | 10 | Dipertahankan sebagai dua kategori |
| Kesimpulan dan saran | 11 | Dipertahankan; dipisahkan menjadi tiga blok visual |
| Penutup | 12 | Pesan dipertahankan; ditambahkan ajakan diskusi yang sopan |

### 7.4 Aturan Tidak Menampilkan BAB

- Tidak ada teks “BAB I”, “BAB II”, “1.1”, “2.3”, atau penomoran subbab pada antarmuka.
- Penomoran slide hanya digunakan sebagai indikator navigasi, bukan penomoran bab.
- Label seperti “Latar Belakang”, “Profil Perusahaan”, atau “Pembelajaran” adalah judul konten, bukan nomor bab.
- Jika materi sumber memiliki penomoran, penomoran tersebut tidak boleh terbawa ke tampilan website.

---

## 8. User Interaction and Navigation

### 8.1 Model Interaksi

Presentasi memiliki tiga lapisan interaksi:

1. **Slide navigation** — berpindah antar 12 slide.
2. **Detail navigation** — membuka CTA profil atau detail bulan timeline.
3. **Media navigation** — membuka gambar dalam lightbox.

Setiap lapisan harus memiliki jalan keluar yang jelas dan tidak menjebak pengguna.

### 8.2 Navigasi Slide

| Kontrol | Perilaku |
|---|---|
| Tombol Previous | Menuju slide sebelumnya; disabled pada slide 01 |
| Tombol Next | Menuju slide berikutnya; disabled pada slide 12 |
| Thumbnail sidebar | Menuju slide yang dipilih; active state jelas |
| Arrow Left / Arrow Right | Navigasi slide saat fokus tidak berada di input/dialog |
| Home / End | Menuju slide pertama/terakhir, opsional dan didokumentasikan |
| Progress indicator | Menampilkan posisi saat ini, misalnya “04 / 12” |
| Fullscreen | Membuka mode layar penuh; label tombol berubah |
| Sidebar toggle | Menyembunyikan/menampilkan sidebar, terutama pada tablet/mobile |

**Aturan:**

- Tidak ada auto-advance.
- Tidak ada scroll hijacking.
- Navigasi tidak boleh menutupi konten utama secara permanen.
- Pada mobile, navigasi tetap dapat dijangkau dengan satu tangan.
- Setiap perubahan slide diumumkan ke pembaca layar melalui live region yang sopan.

### 8.3 Peta Keyboard

| Tombol | Aksi | Konteks |
|---|---|---|
| `Tab` / `Shift+Tab` | Berpindah fokus | Seluruh antarmuka |
| `Enter` / `Space` | Mengaktifkan kontrol | Tombol, kartu, timeline node |
| `ArrowLeft` | Slide sebelumnya | Presentation mode, bukan di dalam dialog |
| `ArrowRight` | Slide berikutnya | Presentation mode, bukan di dalam dialog |
| `Home` | Slide pertama | Presentation mode |
| `End` | Slide terakhir | Presentation mode |
| `Escape` | Menutup detail/lightbox | Saat overlay terbuka |
| `F` | Toggle fullscreen | Opsional; harus didokumentasikan di UI |
| `?` | Membuka bantuan keyboard | Opsional; tidak wajib |

**Catatan:** Arrow keys tidak boleh mengubah slide saat fokus berada di dalam dialog, form, atau area yang dapat digulir secara horizontal.

### 8.4 Thumbnail Sidebar

**Fungsi:** navigasi visual yang menunjukkan preview setiap slide.

**Perilaku:**

- Fixed pada desktop; dapat digulir secara independen.
- Setiap thumbnail menampilkan preview representatif, bukan hanya teks.
- Active state jelas: border/penanda, label, dan `aria-current`.
- Hover/focus memberikan feedback halus.
- Thumbnail aktif otomatis digulir ke area terlihat.
- Pada tablet, sidebar dapat mengecil atau menjadi drawer.
- Pada mobile, sidebar menjadi drawer atau horizontal strip; tidak memakan lebar canvas.

**Aksesibilitas:**

- Setiap thumbnail adalah tombol/tautan dengan nama aksesibel, misalnya “Buka slide 4: Profil Perusahaan”.
- Urutan tab mengikuti urutan slide.
- Active state tidak hanya dibedakan dengan warna.

### 8.5 Presentation Toolbar

**Fungsi:** kontrol presentasi yang selalu mudah dijangkau.

**Isi minimum:**

- Previous.
- Next.
- Indikator “Slide X dari 12”.
- Progress bar/segmen.
- Fullscreen.
- Toggle sidebar (tablet/mobile).
- Bantuan navigasi (opsional).

**Perilaku:**

- Toolbar tetap berada di area yang tidak menutupi konten.
- Pada mobile, toolbar dapat berupa bar bawah dengan safe-area inset.
- Tombol disabled memiliki state yang jelas dan tetap dapat dibaca pembaca layar.
- Toolbar tidak boleh menghalangi fokus keyboard.

### 8.6 Detail Overlay

**Fungsi:** menampilkan informasi CTA profil atau detail bulan tanpa meninggalkan presentasi.

**Perilaku:**

- Dibuka dari kartu CTA/timeline.
- Memiliki header dengan judul dan tombol tutup.
- Konten dapat digulir secara internal.
- Latar presentasi menjadi inert; fokus terperangkap di dalam dialog.
- Esc, tombol tutup, dan browser back menutup overlay.
- Fokus kembali ke elemen pemicu setelah overlay ditutup.
- URL diperbarui agar detail dapat dibagikan.
- Pada mobile, overlay menjadi full-screen sheet.

**Aksesibilitas:**

- `role="dialog"`, `aria-modal="true"`, `aria-labelledby`, dan `aria-describedby` bila diperlukan.
- Fokus awal di judul atau tombol tutup.
- Tidak ada konten di belakang yang dapat difokuskan.
- Tombol tutup memiliki label yang jelas.

### 8.7 Browser History dan Deep Link

- Perpindahan slide menggunakan `history.pushState`/`replaceState` agar back/forward berfungsi.
- Detail overlay menggunakan URL detail; saat ditutup, kembali ke URL slide asal.
- Halaman detail standalone dapat diakses langsung dan memiliki tautan “Kembali ke presentasi”.
- Jika URL tidak valid, tampilkan halaman 404 yang ramah atau arahkan ke slide terkait.
- State awal dibaca dari URL saat halaman dimuat.

### 8.8 Manajemen Fokus

1. Saat slide berubah, fokus tetap pada kontrol navigasi atau diumumkan melalui live region.
2. Saat overlay dibuka, fokus pindah ke dalam dialog.
3. Fokus tidak boleh keluar dari dialog selama overlay aktif.
4. Saat overlay ditutup, fokus kembali ke pemicu.
5. Fokus terlihat jelas pada semua elemen interaktif.
6. Slide yang tidak aktif tidak boleh dapat difokuskan.

### 8.9 Interaksi Sentuh

- Target sentuh minimal 44×44px untuk kontrol utama.
- Hover bukan satu-satunya cara membuka informasi; klik/tap harus selalu tersedia.
- Tidak ada gesture wajib yang tersembunyi.
- Swipe antar-slide dapat dipertimbangkan sebagai enhancement, tetapi tidak boleh menjadi satu-satunya navigasi.
- Collage dan timeline harus tetap dapat digunakan tanpa hover.

### 8.10 Fullscreen

- Menggunakan Fullscreen API bila didukung.
- Tombol memiliki label “Masuk layar penuh” / “Keluar layar penuh”.
- Jika API tidak didukung, tombol disembunyikan atau menampilkan pesan yang jelas.
- Fullscreen tidak boleh menghilangkan akses ke tombol keluar.
- Esc tetap menutup overlay terlebih dahulu; jika tidak ada overlay, keluar dari fullscreen.

### 8.11 Empty, Error, dan Loading State

| State | Perilaku |
|---|---|
| Empty | Tampilkan pesan “Data belum tersedia” dan area placeholder; jangan mengarang konten |
| Loading | Hanya bila detail dimuat dinamis; gunakan skeleton/indikator ringan |
| Error | Tampilkan pesan ramah dan tombol kembali ke slide |
| Image error | Tampilkan placeholder gambar, bukan ikon rusak |
| Invalid URL | Tampilkan 404 atau arahkan ke slide yang valid |

---

## 9. Timeline Interaction Specification

### 9.1 Tujuan

Timeline menampilkan perjalanan kegiatan PKL dari Juli sampai Desember. Setiap bulan memiliki detail yang dapat dibuka dan menampung 3–5 kegiatan.

### 9.2 Struktur Data

| Field | Tipe | Wajib | Keterangan |
|---|---|---|---|
| `id` | string | Ya | Slug bulan: `juli`, `agustus`, dst. |
| `label` | string | Ya | Nama bulan yang ditampilkan |
| `order` | integer | Ya | Urutan 1–6 |
| `capacity` | integer | Ya | 5 (maksimal 5 kegiatan) |
| `activities` | array | Ya | Dapat kosong; nanti diisi 3–5 kegiatan |
| `status` | string | Ya | `empty`, `partial`, atau `complete` |

**Struktur satu kegiatan:**

| Field | Tipe | Wajib | Keterangan |
|---|---|---|---|
| `title` | string | Ya | Judul kegiatan |
| `description` | string | Ya | Deskripsi singkat |
| `date` | string | Tidak | Hanya diisi bila tanggal tersedia |
| `image` | string | Tidak | Path foto dokumentasi |
| `image_alt` | string | Tidak | Alt text deskriptif |
| `caption` | string | Tidak | Keterangan foto |

**Aturan:** Data kegiatan tidak boleh diisi dengan asumsi. Bulan tanpa data menampilkan empty state.

### 9.3 Timeline Utama

- Enam node: Juli, Agustus, September, Oktober, November, Desember.
- Garis timeline menunjukkan urutan; bukan timeline tanggal harian.
- Setiap node menampilkan nama bulan.
- Node dengan data menampilkan jumlah kegiatan; node kosong menampilkan “Belum ada data”.
- Bulan aktif memiliki penanda bentuk/teks selain warna.
- Progress line mengikuti posisi bulan aktif.
- Hover/focus menampilkan preview singkat.
- Klik/Enter/Space membuka detail bulan.

### 9.4 Detail Bulan

**Header:** nama bulan + status data + tombol tutup.

**Isi:**

- Daftar 3–5 kartu kegiatan.
- Setiap kartu: judul, deskripsi, tanggal (bila ada), foto (bila ada), caption.
- Jika data kosong: empty state “Kegiatan bulan ini belum tersedia” dan slot placeholder.
- Navigasi bulan sebelumnya/berikutnya.
- Tombol “Kembali ke timeline”.

**Perilaku:**

- Overlay/halaman detail dapat digulir.
- Bulan aktif tetap terlihat di belakang overlay (jika overlay).
- URL detail diperbarui.
- Browser back menutup detail dan kembali ke slide 05.

### 9.5 State Timeline

| State | Visual | Perilaku |
|---|---|---|
| Default | Node netral | Dapat difokuskan |
| Hover | Node terangkat/berubah | Preview muncul |
| Focus-visible | Ring fokus jelas | Enter/Space membuka |
| Active/selected | Penanda kuat + label | Detail bulan aktif |
| Visited | Penanda halus | Opsional; tidak menggantikan active |
| Empty | Label “Belum ada data” | Detail menampilkan empty state |
| Populated | Jumlah kegiatan | Detail menampilkan kartu |
| Disabled | Tidak digunakan | Tidak ada node disabled |

### 9.6 Keyboard dan Aksesibilitas

- Setiap node adalah tombol dengan nama aksesibel “Buka detail kegiatan bulan Juli”.
- Tab berpindah antar-node.
- Arrow Left/Right dapat berpindah antar-bulan saat fokus berada di timeline.
- Enter/Space membuka detail.
- Esc menutup detail.
- Fokus kembali ke node bulan asal.
- Jangan mengandalkan warna untuk menunjukkan bulan aktif.
- Sediakan teks status “Aktif” atau `aria-current="true"`.

### 9.7 Motion

- Garis timeline tumbuh halus saat slide masuk.
- Node aktif membesar sedikit atau menampilkan ring.
- Overlay menggunakan fade + translasi vertikal ringan.
- Durasi 200–300ms; easing konsisten.
- Reduced motion: nonaktifkan translasi/scale, pertahankan perubahan state instan.

### 9.8 Empty State

- Gunakan ilustrasi/ikon netral, bukan foto kegiatan palsu.
- Teks: “Data kegiatan bulan ini belum tersedia.”
- Sediakan slot 3–5 kartu placeholder yang dapat diisi nanti.
- Jangan menampilkan tanggal atau kegiatan contoh yang terlihat nyata.

### 9.9 Kriteria Selesai Timeline

- Enam bulan tampil.
- Setiap bulan dapat dibuka.
- Setiap bulan memiliki kapasitas 3–5 kegiatan.
- Tidak ada kegiatan yang dikarang.
- Keyboard, Esc, fokus, dan browser back berfungsi.
- Mobile menggunakan timeline vertikal tanpa horizontal overflow.

---

## 10. Company Profile Interaction Specification

### 10.1 Grid CTA

Empat kartu CTA ditampilkan pada slide 04:

1. Visi dan Misi.
2. Logo dan Filosofi.
3. Struktur Organisasi.
4. Produk Perusahaan.

**Perilaku kartu:**

- Dapat diklik di seluruh area kartu.
- Memiliki hover, focus-visible, active, dan selected state.
- Menampilkan ikon, judul, ringkasan, dan affordance “Lihat detail”.
- Fokus keyboard terlihat.
- Target sentuh minimal 44px.
- Kartu tidak hanya mengandalkan warna untuk menunjukkan interaksi.

### 10.2 CTA 1 — Visi dan Misi

**Isi detail:**

- Visi sebagai kutipan utama.
- Enam misi sebagai daftar bernomor visual (bukan nomor bab).
- Tidak ada tambahan nilai perusahaan yang tidak ada di materi.

**Layout:**

- Visi di area atas dengan tipografi editorial.
- Misi dalam dua kolom pada desktop, satu kolom pada mobile.
- Nomor misi hanya penanda urutan, bukan struktur bab.

### 10.3 CTA 2 — Logo dan Filosofi

**Isi detail:**

- Placeholder logo perusahaan.
- Enam poin makna logo.
- Keterangan bahwa logo asli akan diganti setelah aset tersedia.

**Layout:**

- Logo di sisi kiri/atas dengan area yang cukup.
- Poin makna di sisi kanan/bawah.
- Jangan membuat ulang logo atau mengubah warna logo asli.

### 10.4 CTA 3 — Struktur Organisasi

**Isi detail:**

- Placeholder gambar struktur organisasi.
- Daftar sepuluh peran.
- Deskripsi tugas per peran (TBD).

**Layout:**

- Gambar struktur organisasi sebagai fokus.
- Daftar peran dalam grid kartu atau daftar dua kolom.
- Jangan menggambar bagan hierarki baru; gunakan gambar asli.
- Jika gambar belum tersedia, tampilkan placeholder dengan rasio yang disarankan.

### 10.5 CTA 4 — Produk Perusahaan

**Isi detail:**

- Tiga kartu produk: BUMDES Desa Paksebali Klungkung, Cafe Fratello, SMK Jaya Berdikari.
- Jenis produk sesuai materi: Apps Development Desa, Web Development Cafe, Web Development SMK.
- Placeholder gambar produk.
- Deskripsi produk hanya jika materi tersedia; jika tidak, TBD.

**Layout:**

- Grid tiga kartu pada desktop; satu kolom pada mobile.
- Gambar produk dengan rasio konsisten.
- Nama dan jenis produk selalu terlihat.

### 10.6 Perilaku Detail

- Klik CTA membuka detail overlay.
- Detail overlay memiliki header, konten yang dapat digulir, dan tombol tutup.
- Tombol “Kembali ke Profil Perusahaan” mengembalikan ke slide 04.
- URL detail diperbarui dan dapat dibagikan.
- Browser back menutup overlay.
- Fokus terperangkap di overlay dan kembali ke kartu asal setelah ditutup.
- Pada mobile, detail menjadi full-screen sheet.

### 10.7 State CTA

| State | Perilaku |
|---|---|
| Default | Kartu terlihat jelas dan dapat diklik |
| Hover | Elevation/border berubah halus; tidak menggeser layout |
| Focus-visible | Ring fokus jelas |
| Active | Feedback tekan |
| Selected | Kartu asal ditandai saat detail terbuka |
| Disabled | Tidak digunakan |
| Loading | Tidak diperlukan bila konten sudah ada di halaman |

### 10.8 Aksesibilitas

- Kartu CTA adalah tombol/tautan, bukan `div` tanpa peran.
- Nama aksesibel menyebutkan tujuan, misalnya “Buka detail visi dan misi”.
- Detail overlay memiliki `aria-labelledby` dan `aria-modal`.
- Fokus awal berada di judul/tombol tutup.
- Esc menutup overlay.
- Konten di belakang overlay tidak dapat difokuskan.
- Bila detail memiliki gambar, sediakan alt text.

### 10.9 Kriteria Selesai Profil Perusahaan

- Empat CTA tampil dan berfungsi.
- Setiap CTA membuka informasi yang relevan.
- Kembali ke slide 04 mudah.
- Visi, misi, makna logo, peran, dan produk sesuai materi.
- Tidak ada nama orang, jabatan tambahan, fitur produk, atau klaim baru.
- Keyboard, fokus, Esc, dan browser back berfungsi.

---

## 11. Image and Asset Management

### 11.1 Prinsip Aset

1. **Autentik:** prioritaskan foto dokumentasi asli, screenshot hasil pekerjaan, dan logo resmi.
2. **Tidak mengarang:** jangan membuat logo, screenshot, atau foto kegiatan palsu.
3. **Konsisten:** gunakan rasio, cropping, dan caption yang konsisten.
4. **Mudah diganti:** path dan nama file jelas, terpusat, dan terdokumentasi.
5. **Teroptimasi:** ukuran file wajar, format modern, dimensi eksplisit, lazy loading bila sesuai.
6. **Aksesibel:** setiap gambar bermakna memiliki alt text; gambar dekoratif memakai alt kosong.
7. **Placeholder jujur:** area tanpa aset menampilkan placeholder yang jelas, bukan gambar acak.

### 11.2 Struktur Folder yang Disarankan

```text
public/images/
├── brand/
│   ├── school-logo.png
│   └── company-logo.png
├── company/
│   ├── organization-structure.png
│   └── products/
│       ├── bumdes-paksebali.png
│       ├── cafe-fratello.png
│       └── smk-jaya-berdikari.png
├── tools/
│   └── [nama-tool].webp
├── installation/
│   └── [tahap].webp
├── design/
│   └── figma-ui.png
├── implementation/
│   └── [nama-proyek]/
│       ├── hero.webp
│       └── screenshot-01.webp
├── activities/
│   ├── juli/
│   ├── agustus/
│   ├── september/
│   ├── oktober/
│   ├── november/
│   └── desember/
└── placeholders/
    └── (tidak wajib; placeholder dapat berupa komponen CSS)
```

**Catatan:** Folder `placeholders` tidak harus berisi gambar. Placeholder lebih baik berupa komponen CSS/Blade agar tidak terlihat seperti aset dokumentasi palsu.

### 11.3 Konvensi Penamaan

- Gunakan huruf kecil, angka, dan tanda hubung: `company-logo.png`.
- Hindari spasi dan karakter khusus.
- Gunakan nama deskriptif: `figma-ui.png`, bukan `IMG_001.png`.
- Untuk kegiatan: `juli-01.webp`, `juli-02.webp`.
- Untuk screenshot implementasi: `hero.webp`, `screenshot-01.webp`.
- Simpan alt text dan caption di data konten, bukan hanya di nama file.

### 11.4 Daftar Aset dan Spesifikasi

| ID | Aset | Slide/Bagian | Rasio yang disarankan | Dimensi minimum | Format | Status |
|---|---|---|---|---|---:|---|---|
| A01 | Logo sekolah | 01 | 1:1 atau bebas dengan area transparan | 512×512 px | SVG/PNG transparan | Belum tersedia |
| A02 | Logo PT. Indo Apps Solusindo | 04 CTA 2 | 1:1 atau bebas dengan area transparan | 512×512 px | SVG/PNG transparan | Belum tersedia |
| A03 | Gambar struktur organisasi | 04 CTA 3 | 16:9 atau 4:3 | 1600 px lebar | PNG/WebP/JPG | Belum tersedia |
| A04 | Foto produk BUMDES | 04 CTA 4 | 16:10 | 1200 px lebar | WebP/JPG/PNG | Belum tersedia |
| A05 | Foto produk Cafe Fratello | 04 CTA 4 | 16:10 | 1200 px lebar | WebP/JPG/PNG | Belum tersedia |
| A06 | Foto produk SMK Jaya Berdikari | 04 CTA 4 | 16:10 | 1200 px lebar | WebP/JPG/PNG | Belum tersedia |
| A07 | Foto tools | 06 | 4:3 | 1200 px lebar | WebP/JPG | Belum tersedia |
| A08 | Foto instalasi Laravel | 07 | 4:3 | 1200 px lebar | WebP/JPG | Belum tersedia |
| A09 | Gambar UI Figma | 08 | 16:10 atau 16:9 | 1920 px lebar | PNG/WebP | Belum tersedia |
| A10 | Screenshot implementasi | 09 | 16:10 atau 4:3 | 1600 px lebar | WebP/PNG | Belum tersedia |
| A11 | Foto kegiatan Juli–Desember | 05 | 4:3 atau 3:2 | 1200 px lebar | WebP/JPG | Belum tersedia |
| A12 | Gambar referensi tambahan dari pengguna | 06 | Mengikuti aset asli | — | — | Belum ditemukan |

### 11.5 Aturan Rasio dan Cropping

| Jenis aset | Rasio | Perlakuan |
|---|---|---|
| Logo | Bebas/1:1 | `object-fit: contain`; jangan crop; jangan ubah warna |
| Struktur organisasi | 16:9/4:3 | `object-fit: contain`; prioritaskan keterbacaan teks |
| Foto produk | 16:10 | `object-fit: cover` dengan focal point yang wajar |
| Foto tools | 4:3 | `object-fit: cover`; caption di luar gambar |
| Foto instalasi | 4:3 | `object-fit: cover`; hindari crop pada teks/terminal |
| Gambar Figma | 16:10/16:9 | `object-fit: contain`; tampilkan seluruh frame |
| Screenshot implementasi | 16:10/4:3 | `object-fit: contain` atau `cover` sesuai isi |
| Foto kegiatan | 4:3/3:2 | `object-fit: cover`; caption menjelaskan konteks |

### 11.6 Sistem Placeholder

Placeholder wajib:

- Memiliki area dengan rasio yang sama dengan aset final.
- Menampilkan label aset, misalnya “Logo sekolah — belum tersedia”.
- Menampilkan dimensi yang disarankan.
- Menggunakan gaya netral dan tidak terlihat seperti screenshot palsu.
- Tetap dapat difokuskan/dibaca bila relevan.
- Mudah diganti tanpa mengubah layout.

**Placeholder tidak boleh:**

- Menggunakan logo sekolah/perusahaan yang digambar sendiri.
- Menggunakan screenshot acak dari internet.
- Menggunakan foto stok yang terlihat seperti dokumentasi asli.
- Menampilkan teks yang seolah-olah merupakan data final.

### 11.7 Alt Text dan Caption

- Alt text menjelaskan isi dan fungsi gambar, bukan sekadar “gambar”.
- Untuk logo: “Logo SMK TI Bali Global Denpasar” atau “Placeholder logo sekolah”.
- Untuk screenshot: “Screenshot halaman beranda aplikasi …” (isi nama hanya jika tersedia).
- Untuk foto kegiatan: “Dokumentasi kegiatan … bulan …” (isi hanya jika data tersedia).
- Gambar dekoratif memakai `alt=""`.
- Caption ditempatkan di luar gambar dan tidak menutupi konten.

### 11.8 Optimasi Aset

- Gunakan WebP/AVIF bila memungkinkan, dengan fallback JPG/PNG.
- Kompres gambar sebelum diunggah; hindari file mentah berukuran besar.
- Sediakan `width`/`height` atau `aspect-ratio` untuk mencegah layout shift.
- Gunakan `loading="lazy"` untuk gambar di luar viewport awal.
- Gunakan `fetchpriority="high"` hanya untuk aset kritis di slide awal.
- Jangan memuat semua gambar sekaligus bila tidak diperlukan.
- Uji kualitas gambar pada layar proyektor dan mobile.

### 11.9 Alur Penggantian Aset

1. Pemilik proyek memberikan file asli.
2. Simpan file dengan nama sesuai konvensi.
3. Periksa lisensi dan hak penggunaan.
4. Optimalkan ukuran/format.
5. Perbarui path, alt text, caption, dan status di data konten.
6. Ganti placeholder pada slide terkait.
7. Uji tampilan desktop/tablet/mobile.
8. Perbarui daftar status aset pada Bagian 20.

### 11.10 Pemeriksaan Aset

- [ ] Semua aset yang tersedia memiliki path yang benar.
- [ ] Tidak ada gambar rusak.
- [ ] Alt text tersedia untuk gambar bermakna.
- [ ] Rasio dan cropping konsisten.
- [ ] Logo tidak terdistorsi.
- [ ] Tidak ada aset palsu atau stok generik yang menyamar sebagai dokumentasi.
- [ ] Placeholder tersisa hanya untuk aset yang memang belum tersedia.
- [ ] Ukuran file dan performa dapat diterima.

---

## 12. UI Component Planning

### 12.1 Prinsip Komponen

1. Setiap komponen memiliki satu tanggung jawab utama.
2. Komponen harus reusable dan konsisten.
3. Komponen membantu penyampaian konten, bukan menjadi pusat perhatian.
4. Semua komponen interaktif memiliki state default, hover, focus, active, dan disabled bila relevan.
5. Semua komponen harus memiliki perilaku responsif yang jelas.
6. Spesifikasi visual final mengikuti `DESIGN_SYSTEM.md`; tabel di bawah menetapkan fungsi dan ukuran indikatif.

### 12.2 Inventaris Komponen

| Kategori | Komponen | Fungsi | State utama |
|---|---|---|---|
| Layout | `PresentationShell` | Kerangka sidebar + canvas + toolbar | Default, fullscreen |
| Layout | `ThumbnailSidebar` | Navigasi visual 12 slide | Default, collapsed, drawer |
| Layout | `SlideViewport` | Area tampilan slide aktif | Default, transitioning |
| Layout | `SlideHeader` | Judul dan konteks slide | Default |
| Navigasi | `ThumbnailItem` | Membuka slide tertentu | Default, hover, focus, active, visited |
| Navigasi | `PresentationToolbar` | Kontrol presentasi | Default, fullscreen |
| Navigasi | `NavButton` | Previous/next | Default, hover, focus, disabled |
| Navigasi | `ProgressIndicator` | Posisi slide | Default, updated |
| Navigasi | `SidebarToggle` | Buka/tutup sidebar mobile | Default, open, closed |
| Konten | `EditorialLead` | Pernyataan pembuka | Default |
| Konten | `NarrativeBlock` | Blok narasi | Default |
| Konten | `PullQuote` | Kutipan/penekanan | Default |
| Konten | `SectionLabel` | Label tematik | Default |
| Konten | `ContentCard` | Kartu informasi umum | Default, hover, focus |
| Konten | `ProfileCTAGrid` | Grid empat CTA | Default |
| Konten | `ProfileCTACard` | Kartu CTA profil | Default, hover, focus, active, selected |
| Konten | `RoleList` | Daftar peran organisasi | Default |
| Konten | `ProductCard` | Kartu produk | Default, hover, focus |
| Timeline | `TimelineRail` | Rel enam bulan | Default, active |
| Timeline | `TimelineNode` | Titik bulan | Default, hover, focus, active, empty |
| Timeline | `ActivityCard` | Kartu kegiatan bulan | Default, hover, focus |
| Media | `ResponsiveImage` | Gambar responsif | Loading, loaded, error |
| Media | `AssetPlaceholder` | Placeholder aset | Default, pending |
| Media | `ImageCaption` | Keterangan gambar | Default |
| Media | `Lightbox` | Pratinjau gambar besar | Open, closed, loading, error |
| Interaktif | `PrimaryButton` | Aksi utama | Default, hover, focus, active, disabled |
| Interaktif | `SecondaryButton` | Aksi sekunder | Default, hover, focus, active, disabled |
| Interaktif | `IconButton` | Aksi ikon | Default, hover, focus, active, disabled |
| Interaktif | `DetailOverlay` | Panel detail | Open, closed, loading, error |
| Interaktif | `DialogHeader` | Judul + tombol tutup | Default |
| Interaktif | `Badge` | Status/label | Default, muted |
| Interaktif | `CategoryChip` | Kategori karakteristik | Default |
| Feedback | `EmptyState` | Data belum tersedia | Default |
| Feedback | `ErrorMessage` | Kesalahan | Default |
| Feedback | `SkipLink` | Lewati ke konten | Focus |
| Feedback | `LiveRegion` | Pengumuman slide | Updated |

### 12.3 Spesifikasi Komponen Layout

| Komponen | Ukuran indikatif | Perilaku responsif | Catatan aksesibilitas |
|---|---|---|---|
| ThumbnailSidebar | 264–288px desktop | Drawer/horizontal strip di mobile | Landmark `nav`; label “Daftar slide” |
| SlideViewport | Area fleksibel, referensi 16:10 | Auto height di mobile | Jangan memotong konten |
| PresentationToolbar | Tinggi 56–64px | Bar bawah; safe-area inset | Tombol minimal 44px |
| SlideHeader | Lebar konten, padding 24–40px | Padding mengecil di mobile | Heading hierarkis |
| DetailOverlay | Maks. 1100px desktop | Full-screen mobile | Dialog modal + focus trap |

### 12.4 Spesifikasi Komponen Navigasi

- Thumbnail harus memiliki preview visual, bukan hanya label.
- Active state memakai penanda bentuk/teks selain warna.
- Tombol previous/next memiliki label aksesibel dan state disabled.
- Progress indicator menampilkan teks “Slide X dari 12” dan progress visual.
- Sidebar mobile dapat ditutup dengan Esc dan tombol tutup.
- Fullscreen button memiliki state label yang berubah.

### 12.5 Spesifikasi Komponen Konten

- `ContentCard` tidak boleh mengambil perhatian lebih besar daripada konten.
- `ProfileCTACard` harus memiliki area klik yang jelas dan affordance.
- `RoleList` tidak boleh menggambar hierarki baru.
- `ProductCard` tidak boleh menampilkan fitur yang belum ada.
- `PullQuote` digunakan secara selektif.
- `SectionLabel` tidak boleh berupa nomor bab.

### 12.6 Spesifikasi Komponen Timeline

- Node adalah tombol dengan area sentuh minimal 44px.
- Rel timeline tidak boleh menjadi elemen dekoratif yang tidak dapat diakses.
- Node kosong tetap dapat dibuka dan menampilkan empty state.
- Detail bulan memiliki header lengket dan tombol tutup yang mudah dijangkau.
- Navigasi bulan sebelumnya/berikutnya tidak boleh membingungkan dengan navigasi slide.

### 12.7 Spesifikasi Komponen Media

- `ResponsiveImage` menangani `srcset`, `sizes`, alt, dan error fallback.
- `AssetPlaceholder` menampilkan label dan dimensi yang disarankan.
- `Lightbox` memiliki tombol tutup, navigasi gambar, dan penghitung.
- Caption tidak menutupi gambar.
- Lightbox tidak boleh membuka gambar yang tidak ada.

### 12.8 Matriks State

| State | Visual | Perilaku | Aksesibilitas |
|---|---|---|---|
| Default | Tampilan dasar | Siap digunakan | Nama dan peran jelas |
| Hover | Perubahan halus | Feedback visual | Tidak menjadi satu-satunya indikator |
| Focus-visible | Ring fokus | Dapat diaktifkan keyboard | Kontras fokus memadai |
| Active | Feedback tekan | Aksi berjalan | Status diumumkan bila perlu |
| Selected | Penanda terpilih | Menandai konteks | `aria-current`/`aria-pressed` |
| Disabled | Redup, tidak dapat diklik | Tidak merespons | `disabled`/`aria-disabled` |
| Loading | Indikator ringan | Menunggu data | Status diumumkan |
| Error | Pesan jelas | Menawarkan pemulihan | Tidak hanya warna |
| Empty | Pesan kosong | Menjelaskan langkah berikutnya | Teks terbaca |

### 12.9 Ketergantungan Visual

Nilai final untuk warna, font, radius, shadow, spacing, dan motion **tidak ditetapkan di sini**. Implementasi harus mengambil token dari `DESIGN_SYSTEM.md` yang akan disusun terpisah. Komponen di atas mendefinisikan struktur dan perilaku agar design system dapat diterapkan tanpa mengubah arsitektur.

---

## 13. Technical Architecture Planning

### 13.1 Stack dan Batasan

| Aspek | Kondisi |
|---|---|
| Backend | Laravel 12 |
| PHP | ^8.2 |
| Template | Blade |
| CSS | Tailwind CSS v4 (CSS-first, `@theme`) |
| Build | Vite 7 + `laravel-vite-plugin` |
| JavaScript | Vanilla JS modular; tanpa framework frontend |
| Database | Tidak diperlukan untuk konten presentasi |
| Auth | Tidak diperlukan |
| Testing | PHPUnit 11 tersedia; pengujian browser manual; tools tambahan perlu konfirmasi |
| Repositori | Bukan git repository saat pemeriksaan |

**Keputusan teknis yang diusulkan:**

- Tidak menambah React/Vue/Inertia karena stack proyek adalah Blade dan kebutuhan interaksi dapat dipenuhi JavaScript modular.
- Tidak menambah basis data untuk konten; konten disimpan sebagai data statis terpusat.
- Tidak menambah library animasi berat; gunakan CSS transition dan JavaScript ringan.
- Jika tim menghendaki Alpine.js atau library lain, keputusan harus dicatat dan dikonfirmasi sebelum instalasi.

### 13.2 Gambaran Arsitektur

```text
Browser
  │
  ├── Laravel Router
  │     ├── GET /                        → PresentationController@index
  │     ├── GET /profil/{section}        → ProfileController@show
  │     └── GET /pkl/{month}             → TimelineController@show
  │
  ├── Blade Views
  │     ├── presentation/index
  │     ├── presentation/slides/01–12
  │     ├── presentation/partials (sidebar, toolbar, detail layer)
  │     └── components/presentation/*
  │
  ├── Content Data (config/presentation.php)
  │
  └── Frontend Assets
        ├── resources/css/app.css (Tailwind + token dari DESIGN_SYSTEM.md)
        └── resources/js/app.js + modul presentasi
```

### 13.3 Route dan Controller

| Route | Controller | Fungsi |
|---|---|---|
| `GET /` | `PresentationController@index` | Menampilkan presentation shell dan 12 slide |
| `GET /profil/{section}` | `ProfileController@show` | Halaman detail profil; validasi section |
| `GET /pkl/{month}` | `TimelineController@show` | Halaman detail bulan; validasi month |

**Aturan:**

- `section` hanya menerima `visi-misi`, `logo-filosofi`, `struktur-organisasi`, `produk`.
- `month` hanya menerima `juli`, `agustus`, `september`, `oktober`, `november`, `desember`.
- Nilai tidak valid mengembalikan 404.
- Route detail menyediakan tautan kembali ke slide terkait.
- Route utama menerima parameter `slide` (1–12) untuk fallback server; nilai tidak valid kembali ke slide 1 atau 404 yang ramah.

### 13.4 Struktur View dan Komponen

**Direktori yang disarankan:**

```text
resources/views/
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
        ├── lightbox.blade.php
        └── ...
```

**Prinsip:**

- Slide dirender dari data, bukan duplikasi konten.
- Partial detail dipakai bersama oleh overlay dan halaman standalone.
- Komponen memiliki nama jelas dan tidak terlalu generik.
- Jangan membuat komponen pembungkus yang hanya menambah class tanpa fungsi.

### 13.5 Lapisan Data Konten

**Sumber data:** `config/presentation.php` (disarankan) atau file data statis serupa.

**Alasan:**

- Konten presentasi statis dan tidak memerlukan database.
- Mudah dibaca dan diperbarui developer.
- Dapat di-cache dengan konfigurasi Laravel.
- Tidak menambah kompleksitas admin panel.

**Konsekuensi:**

- Perubahan konten memerlukan edit file dan rebuild/refresh cache.
- Jika pemilik proyek membutuhkan editor visual, fitur CMS harus direncanakan terpisah.

**Struktur data minimal:** lihat Bagian 5.5. Setiap entri aset menyimpan path, alt, rasio, dan status.

**Validasi data:**

- Semua slide wajib memiliki id, judul, dan komponen.
- Timeline wajib memiliki tepat enam bulan.
- Setiap bulan memiliki kapasitas 3–5.
- CTA profil wajib empat.
- Produk wajib tiga sesuai materi.
- Peran organisasi wajib sepuluh sesuai materi.
- Data yang kosong harus memiliki status `pending`/`empty`, bukan string kosong tanpa penjelasan.

### 13.6 Strategi CSS dan Tailwind

- Gunakan Tailwind CSS v4 CSS-first.
- Token visual final dimuat melalui `@theme` setelah `DESIGN_SYSTEM.md` tersedia.
- Gunakan utility Tailwind untuk layout dan spacing; ekstrak komponen CSS bila pola berulang.
- Hindari nilai arbitrer yang tersebar; gunakan skala/token.
- Gunakan container queries untuk komponen kartu/collage bila membantu.
- Gunakan CSS transition untuk hover/focus/transisi slide.
- Hormati `prefers-reduced-motion`.
- Jangan menggunakan `!important` untuk menutupi masalah spesifisitas.
- Jangan mencampur konfigurasi Tailwind v3 dengan v4.

### 13.7 Strategi JavaScript

**Modul yang disarankan:**

| Modul | Tanggung jawab |
|---|---|
| `deck.js` | State slide, navigasi, URL, live region |
| `sidebar.js` | Active thumbnail, scroll into view, drawer mobile |
| `detail-layer.js` | Buka/tutup overlay, focus trap, history, inert |
| `timeline.js` | Interaksi node, detail bulan, navigasi bulan |
| `lightbox.js` | Pratinjau gambar, navigasi gambar, fokus |
| `fullscreen.js` | Fullscreen API dan state tombol |
| `utils/focus-trap.js` | Focus trap reusable |
| `utils/media.js` | Deteksi reduced motion, breakpoint bila perlu |
| `utils/dom.js` | Helper DOM ringan |

**Prinsip:**

- Gunakan ES modules.
- Tidak ada framework frontend baru tanpa keputusan.
- Gunakan event delegation untuk elemen yang banyak.
- Jangan mengandalkan ID unik yang rapuh; gunakan `data-*` yang jelas.
- Tambahkan class `js` pada `<html>` agar fallback tanpa JavaScript tetap dapat menampilkan konten.
- Pastikan semua event listener dibersihkan bila diperlukan.
- Jangan menggunakan `innerHTML` untuk konten yang tidak tepercaya.

### 13.8 Manajemen State

- **URL adalah sumber kebenaran** untuk slide aktif dan detail.
- State slide: indeks 1–12.
- State detail: section/month.
- State overlay: open/closed, focus return target.
- State lightbox: gambar aktif, daftar gambar.
- State sidebar: open/closed pada mobile.
- State fullscreen: browser API.
- Jangan menyimpan state kritis hanya di variabel global.

### 13.9 Asset Resolver

- Sediakan helper/komponen yang memeriksa apakah file aset tersedia.
- Jika tersedia, render gambar dengan alt dan dimensi.
- Jika tidak, render `AssetPlaceholder` dengan label dan spesifikasi.
- Jangan membiarkan gambar rusak muncul di UI.
- Path aset harus terpusat di data konten.

### 13.10 Keamanan dan Privasi

- Tidak ada input pengguna pada versi presentasi statis.
- Semua output Blade di-escape.
- Validasi slug route dengan allowlist.
- Tidak menampilkan token, kredensial, atau data pribadi di halaman.
- Jika nanti ada form/kontak, CSRF dan validasi server wajib ditambahkan.
- Jangan memuat skrip pihak ketiga yang tidak diperlukan.

### 13.11 Performa

**Target kualitatif:**

- Tidak ada library animasi berat.
- JavaScript awal ringan dan modular.
- Gambar dioptimalkan dan dimuat sesuai kebutuhan.
- Font dimuat dengan `font-display: swap`.
- Layout tidak bergeser saat gambar/font dimuat.
- Transisi menggunakan `transform` dan `opacity`.

**Target terukur yang disarankan:**

- LCP < 2,5 detik pada koneksi wajar.
- CLS < 0,1.
- INP < 200ms.
- Tidak ada horizontal scroll pada 375px.
- Lighthouse performance dan accessibility diuji, bukan diasumsikan.

### 13.12 Dukungan Browser

- Chrome/Edge versi terbaru.
- Firefox versi terbaru.
- Safari versi terbaru, termasuk iOS Safari.
- Chrome Android.
- Jika fitur modern tidak didukung, sediakan fallback yang tidak merusak konten.
- `inert`, Fullscreen API, dan `aspect-ratio` perlu diuji pada target browser.

### 13.13 Build dan Deployment

- Development: `php artisan serve` + `npm run dev`.
- Build produksi: `npm run build`.
- Konfigurasi environment mengikuti `.env` Laravel.
- Target hosting belum ditentukan; catat sebagai keputusan pending.
- Jangan melakukan deployment pada tahap perencanaan.

### 13.14 Risiko Teknis

| Risiko | Dampak | Mitigasi |
|---|---|---|
| Aset dan konten belum lengkap | Slide tidak final | Placeholder + daftar pending |
| Konflik arah visual | Implementasi tidak konsisten | Selesaikan D01 sebelum coding |
| Slide terlalu padat di mobile | Konten terpotong | Layout auto-height + uji 375px |
| Overlay mengganggu fokus | Aksesibilitas buruk | Focus trap + inert + uji keyboard |
| Browser back tidak konsisten | Pengguna tersesat | State URL + popstate + uji |
| Gambar besar | Performa lambat | Optimasi + lazy loading |
| Font eksternal gagal | Teks tidak terbaca | Fallback font stack |
| Tidak ada JS test runner | Regresi interaksi | Uji manual + opsi Playwright |

### 13.15 Keputusan Teknis Pending

- Penggunaan Alpine.js atau tetap vanilla JS.
- Target hosting dan konfigurasi deployment.
- Metode pemuatan font (self-host vs penyedia font).
- Apakah detail overlay menggunakan konten embedded atau fetch.
- Apakah diperlukan automated browser testing.
- Apakah diperlukan halaman 404 kustom.

---

## 14. Responsive Strategy

### 14.1 Prinsip Responsif

1. **Mobile-first secara perilaku:** konten tetap terbaca dan dapat diakses pada layar kecil.
2. **Content tidak terpotong:** lebih baik slide bertambah tinggi daripada teks terpotong.
3. **Navigasi tetap terjangkau:** toolbar dan tombol utama tidak hilang di mobile.
4. **Tidak ada horizontal overflow** yang tidak disengaja.
5. **Komponen beradaptasi:** sidebar, collage, timeline, dan overlay memiliki perilaku khusus per breakpoint.
6. **Target sentuh memadai:** kontrol utama minimal 44×44px.

### 14.2 Breakpoint

Gunakan breakpoint Tailwind v4 sebagai titik awal:

| Nama | Lebar | Perilaku utama |
|---|---|---|
| Mobile | < 640px | Satu kolom; sidebar drawer; toolbar bawah; slide auto-height |
| Large mobile | 640–767px | Satu kolom lebih lapang; kartu mulai sejajar bila aman |
| Tablet | 768–1023px | Sidebar dapat mengecil/drawer; grid 2 kolom; canvas fleksibel |
| Laptop | 1024–1279px | Sidebar tetap; canvas utama; padding menyesuaikan |
| Desktop | 1280–1535px | Layout penuh; sidebar + canvas + toolbar |
| Large desktop | ≥ 1536px | Canvas maksimal; ruang kosong seimbang |

Breakpoint dapat disesuaikan berdasarkan content-driven testing, bukan sekadar angka.

### 14.3 Perilaku Layout per Perangkat

| Area | Desktop | Tablet | Mobile |
|---|---|---|---|
| Sidebar | Fixed kiri, thumbnail vertikal | Dapat mengecil/drawer | Drawer/horizontal strip |
| Canvas | Area utama luas | Area utama, padding lebih kecil | Full width, auto-height |
| Toolbar | Bawah/tengah | Bawah, kontrol ringkas | Bar bawah, safe-area inset |
| Slide header | Dua kolom bila sesuai | Dua/satu kolom | Satu kolom |
| CTA grid | 2×2 | 2×2 | 1 kolom |
| Timeline | Horizontal | Horizontal ringkas | Vertikal |
| Collage | Asimetris multi-kolom | 2 kolom | 1 kolom, rotasi minimal |
| Detail overlay | Dialog terpusat | Dialog lebar | Full-screen sheet |
| Lightbox | Dialog terpusat | Dialog lebar | Full-screen |

### 14.4 Perilaku Slide Canvas

- **Desktop:** canvas memiliki lebar maksimum dan area konten yang lapang; referensi komposisi 16:10, tetapi tinggi dapat bertambah bila konten membutuhkan.
- **Tablet:** padding dan ukuran judul mengecil; konten tetap dalam satu alur.
- **Mobile:** slide tidak dipaksa ke rasio desktop; konten dapat digulir vertikal di dalam viewport. Navigasi tetap terlihat.
- **Konten panjang:** gunakan pemecahan blok, bukan pengecilan font ekstrem.
- **Tidak ada teks di bawah 16px untuk body pada mobile.**
- **Tidak ada elemen yang keluar dari viewport.**

### 14.5 Tipografi dan Spacing Responsif

- Gunakan skala tipografi responsif (`clamp`) setelah token design system tersedia.
- Judul besar boleh mengecil di mobile, tetapi tetap hierarkis.
- Body text minimal 16px pada mobile.
- Line height body 1.5–1.75.
- Panjang baris 65–75 karakter pada desktop.
- Spacing vertikal antar-blok konsisten; jangan terlalu rapat di mobile.
- Tombol dan kartu memiliki padding yang cukup untuk sentuhan.

### 14.6 Interaksi Sentuh

- Hover bukan satu-satunya cara mengakses informasi.
- Kartu CTA dan node timeline harus dapat di-tap.
- Lightbox memiliki tombol tutup yang besar dan mudah dijangkau.
- Drawer sidebar dapat ditutup dengan tombol dan Esc (bila keyboard tersedia).
- Tidak ada gesture wajib yang tersembunyi.
- Scroll di dalam overlay tidak boleh “bocor” ke halaman belakang.

### 14.7 Matriks Pengujian Responsif

| Lebar | Fokus pengujian |
|---:|---|
| 375px | Tidak ada horizontal scroll; teks terbaca; toolbar dapat dijangkau |
| 390px | Konten CTA/timeline; overlay full-screen |
| 768px | Grid 2 kolom; sidebar/drawer; collage |
| 1024px | Layout laptop; sidebar tetap; canvas |
| 1280px | Layout desktop penuh |
| 1440px | Komposisi editorial; whitespace |
| 1920px | Canvas maksimal; tidak terlalu melebar |
| Landscape mobile | Tinggi viewport; toolbar; overlay |

### 14.8 Aturan Anti-Overflow

- Gunakan `min-width: 0` pada flex/grid child yang berpotensi meluber.
- Hindari lebar tetap yang lebih besar dari viewport.
- Gunakan `overflow-wrap` untuk teks panjang.
- Uji nama perusahaan/jabatan panjang.
- Jangan mengandalkan `overflow-x: hidden` untuk menyembunyikan masalah layout.
- Pastikan tabel/daftar panjang dapat digulir atau ditumpuk.

---

## 15. Accessibility Considerations

### 15.1 Standar

Acuan utama: **WCAG 2.2 Level AA**.

### 15.2 Perceivable

- Kontras teks minimal 4,5:1 untuk teks normal; 3:1 untuk teks besar.
- Jangan menyampaikan status hanya dengan warna.
- Setiap gambar bermakna memiliki alt text.
- Gambar dekoratif memakai `alt=""`.
- Ikon yang bermakna memiliki label aksesibel.
- Caption gambar dapat dibaca dan tidak menutupi konten.
- Placeholder memiliki teks yang menjelaskan statusnya.

### 15.3 Operable

- Semua fungsi dapat diakses keyboard.
- Urutan tab logis.
- Focus indicator terlihat jelas.
- Tidak ada keyboard trap, kecuali di dialog modal yang memang dikelola.
- Target sentuh minimal 44×44px untuk kontrol utama.
- Animasi menghormati `prefers-reduced-motion`.
- Tidak ada konten yang berkedip lebih dari batas aman.
- Navigasi slide tidak menggunakan scroll hijacking.

### 15.4 Understandable

- Bahasa halaman: `lang="id"`.
- Judul slide dan label navigasi jelas.
- Pesan error/empty state menjelaskan langkah berikutnya.
- Status “belum tersedia” tidak disamarkan sebagai konten final.
- Tombol memiliki label yang menjelaskan aksi, bukan hanya ikon.
- Perubahan slide diumumkan dengan sopan.

### 15.5 Robust

- Gunakan elemen semantik: `header`, `nav`, `main`, `aside`, `section`, `button`, `a`.
- Gunakan `button` untuk aksi dan `a` untuk navigasi.
- Jangan memberi peran ARIA pada elemen tanpa perilaku yang sesuai.
- Dialog memakai `role="dialog"`, `aria-modal`, dan label.
- Thumbnail aktif memakai `aria-current`.
- Timeline node memakai `aria-current`/`aria-pressed` sesuai model.
- Pastikan nama aksesibel tidak duplikat tanpa konteks.

### 15.6 Peta Keyboard Lengkap

| Konteks | Tombol | Aksi |
|---|---|---|
| Global | Tab/Shift+Tab | Pindah fokus |
| Global | Enter/Space | Aktifkan kontrol |
| Presentation | ArrowLeft | Slide sebelumnya |
| Presentation | ArrowRight | Slide berikutnya |
| Presentation | Home/End | Slide pertama/terakhir |
| Overlay | Escape | Tutup overlay |
| Overlay | Tab/Shift+Tab | Fokus terperangkap |
| Lightbox | ArrowLeft/Right | Gambar sebelumnya/berikutnya |
| Lightbox | Escape | Tutup lightbox |
| Timeline | ArrowLeft/Right | Bulan sebelumnya/berikutnya |
| Timeline | Enter/Space | Buka detail bulan |

### 15.7 Fokus dan Dialog

1. Saat overlay terbuka, simpan elemen pemicu.
2. Pindahkan fokus ke judul atau tombol tutup.
3. Terapkan focus trap.
4. Jadikan latar belakang `inert`/tidak dapat difokuskan.
5. Saat ditutup, kembalikan fokus ke pemicu.
6. Jangan memindahkan fokus secara otomatis saat pengguna sedang membaca.
7. Pastikan fokus terlihat pada latar terang dan gelap.

### 15.8 Motion dan Reduced Motion

- Gunakan durasi 150–300ms untuk micro-interaction.
- Transisi slide: fade + translasi ringan.
- Hormati `prefers-reduced-motion: reduce`:
  - nonaktifkan translasi/scale berlebihan;
  - pertahankan perubahan state instan;
  - jangan menghilangkan informasi.
- Tidak ada animasi otomatis yang tidak dapat dihentikan.

### 15.9 Pembaca Layar

- Sediakan live region untuk “Slide 4 dari 12: Profil Perusahaan”.
- Sembunyikan slide tidak aktif dari pohon aksesibilitas.
- Jangan mengumumkan seluruh isi slide setiap kali fokus berubah.
- Thumbnail memiliki nama yang jelas.
- Gambar memiliki alt yang deskriptif.
- Progress indicator memiliki teks yang dapat dibaca.
- Dialog memiliki judul yang terkait.

### 15.10 Pengujian Aksesibilitas

- Navigasi keyboard penuh.
- Uji dengan NVDA (Windows) atau VoiceOver (macOS/iOS) bila tersedia.
- Uji zoom 200% dan reflow.
- Uji kontras dengan alat pemeriksa.
- Uji `prefers-reduced-motion`.
- Uji fokus pada overlay dan lightbox.
- Uji tanpa JavaScript untuk konten utama.
- Uji target sentuh pada mobile.

---

## 16. Development Phases

### 16.1 Ringkasan Fase

| Fase | Nama | Fokus | Keluaran |
|---:|---|---|---|
| 1 | Project Understanding and Preparation | Konfirmasi keputusan, konten, aset, acceptance criteria | Content matrix, asset register, decision log |
| 2 | Architecture and Project Structure | Route, controller, data, view/component skeleton, asset folder | Struktur proyek dan shell dasar |
| 3 | Global Layout and Navigation | Sidebar, toolbar, slide state, keyboard, URL | Navigasi 12 slide berfungsi |
| 4 | Slide Development | Implementasi 12 slide dan konten | Seluruh slide tampil |
| 5 | Interactive Components | CTA profil, timeline, overlay, lightbox | Detail interaktif berfungsi |
| 6 | Asset Integration | Ganti placeholder dengan aset asli, optimasi | Aset terintegrasi |
| 7 | Responsive Refinement | Desktop/tablet/mobile, overflow, touch | Layout responsif stabil |
| 8 | Testing and Optimization | Fungsional, a11y, performa, konten | Lulus acceptance |
| 9 | Handover and Content Maintenance | Dokumentasi update konten, serah terima | Panduan dan status akhir |

### 16.2 Detail Fase

#### Phase 1 — Project Understanding and Preparation

**Tujuan:** memastikan pekerjaan dimulai dengan keputusan dan materi yang jelas.

**Tugas:**

- Konfirmasi urutan dokumen dan arah visual (D01).
- Konfirmasi pendekatan interaktivitas.
- Kumpulkan konten dan aset yang tersedia.
- Tandai konten/aset yang belum tersedia.
- Finalkan struktur 12 slide dan acceptance criteria.
- Siapkan content matrix dan asset register.

**Keluaran:** dokumen keputusan, daftar aset, status konten per slide.

**Exit criteria:** tidak ada blocker yang menghalangi pembangunan struktur; aset yang belum ada boleh tetap placeholder.

#### Phase 2 — Architecture and Project Structure

**Tujuan:** menyiapkan fondasi teknis.

**Tugas:**

- Buat route dan controller.
- Buat sumber data konten terpusat.
- Buat struktur view, partial, dan komponen.
- Buat folder aset dan placeholder.
- Siapkan modul CSS/JS dasar.
- Siapkan test route dan validasi data.

**Keluaran:** shell presentasi dengan 12 slide placeholder dan data valid.

**Exit criteria:** `GET /` berhasil; 12 slide terdaftar; route detail valid/invalid berfungsi; test dasar lulus.

#### Phase 3 — Global Layout and Navigation

**Tujuan:** membangun pengalaman presentasi inti.

**Tugas:**

- Implementasi sidebar thumbnail.
- Implementasi toolbar, progress, fullscreen.
- Implementasi navigasi tombol dan keyboard.
- Implementasi URL state dan browser history.
- Implementasi live region dan fokus dasar.
- Implementasi drawer/horizontal strip mobile.

**Keluaran:** navigasi lengkap pada 12 slide.

**Exit criteria:** pengguna dapat berpindah slide dengan tombol, thumbnail, dan keyboard; posisi selalu terlihat; tidak ada scroll hijacking.

#### Phase 4 — Slide Development

**Tujuan:** mengisi seluruh slide sesuai materi.

**Tugas:**

- Implementasi slide 01–12 secara berurutan.
- Terapkan content rules (tanpa BAB, tanpa data karangan).
- Terapkan placeholder untuk aset/konten yang belum ada.
- Bangun card collage slide 06, 07, 09 dengan komposisi berbeda.
- Bangun slide 08 dengan satu gambar utama.

**Keluaran:** 12 slide lengkap secara struktur dan konten yang tersedia.

**Exit criteria:** seluruh slide dapat diakses; materi utama tercakup; tidak ada konten karangan.

#### Phase 5 — Interactive Components

**Tujuan:** membangun detail interaktif.

**Tugas:**

- Implementasi empat CTA profil perusahaan.
- Implementasi timeline enam bulan.
- Implementasi detail overlay/halaman fallback.
- Implementasi lightbox.
- Implementasi focus trap, Esc, dan pengembalian fokus.
- Implementasi URL detail dan browser back.

**Keluaran:** CTA dan timeline berfungsi penuh.

**Exit criteria:** empat CTA dapat dibuka/ditutup; enam bulan dapat dibuka; empty state tampil untuk data kosong; keyboard dan fokus berfungsi.

#### Phase 6 — Asset Integration

**Tujuan:** mengganti placeholder dengan aset asli.

**Tugas:**

- Terima dan verifikasi aset.
- Optimalkan format/ukuran.
- Perbarui path, alt, caption, dan status.
- Ganti placeholder.
- Uji tampilan gambar di semua breakpoint.
- Perbarui asset register.

**Keluaran:** aset terintegrasi dan placeholder tersisa hanya untuk aset yang benar-benar belum ada.

**Exit criteria:** tidak ada gambar rusak; aset tersedia tampil benar; alt text lengkap.

#### Phase 7 — Responsive Refinement

**Tujuan:** memastikan pengalaman stabil di semua perangkat.

**Tugas:**

- Uji 375px, 390px, 768px, 1024px, 1280px, 1440px, 1920px.
- Perbaiki overflow, padding, tipografi, collage, timeline.
- Uji drawer mobile dan toolbar.
- Uji overlay full-screen.
- Uji landscape mobile.

**Keluaran:** layout responsif yang stabil.

**Exit criteria:** tidak ada horizontal overflow; konten tidak terpotong; navigasi dapat dijangkau.

#### Phase 8 — Testing and Optimization

**Tujuan:** memastikan kualitas sebelum serah terima.

**Tugas:**

- Jalankan test route/data.
- Uji keyboard, screen reader, kontras, reduced motion.
- Uji performa dan Lighthouse.
- Uji browser utama.
- Uji akurasi konten dan tidak ada BAB.
- Uji final validation checklist.

**Keluaran:** laporan pengujian dan daftar perbaikan.

**Exit criteria:** acceptance criteria terpenuhi; sisa isu dicatat dengan jelas.

#### Phase 9 — Handover and Content Maintenance

**Tujuan:** memudahkan pemilik proyek memperbarui konten.

**Tugas:**

- Dokumentasikan cara mengganti aset.
- Dokumentasikan cara mengedit data konten.
- Dokumentasikan cara membangun ulang aset.
- Serahkan daftar aset/konten yang masih pending.
- Catat keputusan teknis dan batasan.

**Keluaran:** panduan update dan status akhir.

**Exit criteria:** pemilik proyek/developer dapat memperbarui konten tanpa membaca seluruh kode.

### 16.3 Dependensi Antar-Fase

- Phase 2 bergantung pada keputusan Phase 1.
- Phase 4 bergantung pada struktur Phase 2 dan navigasi Phase 3.
- Phase 5 bergantung pada slide 04 dan 05.
- Phase 6 dapat berjalan paralel dengan Phase 4/5 setelah aset tersedia.
- Phase 7 dan 8 dilakukan setelah fitur utama stabil.
- Phase 9 dilakukan setelah Phase 8 lulus.

### 16.4 Definition of Done Proyek

- 12 slide selesai.
- Empat CTA dan timeline berfungsi.
- Semua konten yang tersedia terintegrasi.
- Placeholder tercatat.
- Responsif dan aksesibel.
- Pengujian lulus.
- Dokumentasi handover tersedia.

---

## 17. Testing and Quality Assurance

### 17.1 Tingkat Pengujian

| Tingkat | Fokus | Metode |
|---|---|---|
| Static/data | Struktur data, jumlah slide, CTA, bulan, produk, peran | PHPUnit feature/unit test |
| Route | Akses halaman utama dan detail, validasi slug | PHPUnit feature test |
| Content | Akurasi materi, tidak ada BAB, tidak ada data karangan | Review manual + test string |
| Interaction | Navigasi, overlay, timeline, lightbox, history | Manual + opsional browser automation |
| Responsive | Layout pada breakpoint utama | Manual/DevTools |
| Accessibility | Keyboard, fokus, kontras, screen reader | Manual + axe/Lighthouse |
| Performance | LCP, CLS, INP, ukuran aset | Lighthouse/DevTools |
| Cross-browser | Chrome, Edge, Firefox, Safari | Manual |

### 17.2 Pengujian Otomatis yang Disarankan

**Feature test:**

- `GET /` mengembalikan 200.
- Halaman utama memuat 12 slide.
- Slide 01–12 memiliki judul yang diharapkan.
- `GET /?slide=4` menandai slide 4 aktif.
- `GET /?slide=99` tidak merusak halaman; kembali ke slide 1 atau menampilkan penanganan yang disepakati.
- `GET /profil/visi-misi` mengembalikan 200.
- `GET /profil/logo-filosofi` mengembalikan 200.
- `GET /profil/struktur-organisasi` mengembalikan 200.
- `GET /profil/produk` mengembalikan 200.
- `GET /profil/tidak-valid` mengembalikan 404.
- `GET /pkl/juli` sampai `/pkl/desember` mengembalikan 200.
- `GET /pkl/tidak-valid` mengembalikan 404.
- HTML tidak mengandung label “BAB” pada area konten.
- Placeholder aset tampil untuk aset yang belum tersedia.

**Data integrity test:**

- Tepat 12 slide.
- Tepat 4 CTA profil.
- Tepat 6 bulan timeline.
- Setiap bulan memiliki kapasitas 5 dan minimal 3 slot.
- Tepat 3 produk.
- Tepat 10 peran organisasi.
- Tepat 6 pembelajaran teknis.
- Tepat 5 pembelajaran nonteknis.
- Misi tepat 6 item.
- Makna logo tepat 6 poin.
- Tidak ada data kegiatan yang diisi tanpa status valid.

**Unit test:**

- Validasi slug section/month.
- Asset resolver mengembalikan placeholder saat file tidak ada.
- Helper format/URL state bila ada.

### 17.3 Pengujian Manual Interaksi

- [ ] Tombol next/previous berfungsi di semua slide.
- [ ] Tombol disabled pada slide pertama/terakhir.
- [ ] Thumbnail membuka slide yang benar.
- [ ] Active thumbnail sesuai slide aktif.
- [ ] Arrow Left/Right berfungsi.
- [ ] Home/End berfungsi bila diimplementasikan.
- [ ] Progress indicator akurat.
- [ ] Fullscreen masuk/keluar berfungsi.
- [ ] Empat CTA membuka detail yang benar.
- [ ] Detail dapat ditutup dengan tombol, Esc, dan browser back.
- [ ] Fokus kembali ke pemicu.
- [ ] Enam bulan timeline dapat dibuka.
- [ ] Detail bulan menampilkan empty state bila kosong.
- [ ] Navigasi bulan sebelumnya/berikutnya berfungsi.
- [ ] Lightbox membuka gambar yang benar.
- [ ] Lightbox dapat ditutup dan fokus kembali.
- [ ] URL detail dapat dibuka langsung.
- [ ] Browser back/forward tidak merusak state.
- [ ] Tidak ada auto-advance.

### 17.4 Pengujian Konten

- [ ] Judul dan identitas presenter benar.
- [ ] NIS 7493 benar.
- [ ] Nama sekolah dan perusahaan benar.
- [ ] Periode Juli–Desember benar.
- [ ] Materi latar belakang sesuai dan tidak berubah makna.
- [ ] Sejarah tidak menambahkan tahun/fakta.
- [ ] Visi dan enam misi benar.
- [ ] Enam makna logo benar.
- [ ] Sepuluh peran organisasi sesuai; deskripsi tugas TBD.
- [ ] Tiga produk dan jenisnya benar.
- [ ] Tidak ada kegiatan bulanan yang dikarang.
- [ ] Tidak ada tools/instalasi yang dikarang.
- [ ] Slide 08 hanya satu gambar utama.
- [ ] Pembelajaran teknis/nonteknis sesuai.
- [ ] Kesimpulan dan saran sesuai.
- [ ] Penutup sopan dan tidak kaku.
- [ ] Tidak ada label BAB/nomor bab/subbab.
- [ ] Placeholder ditandai jelas.

### 17.5 Pengujian Visual dan Responsif

- [ ] 375px: tidak ada horizontal scroll; teks terbaca.
- [ ] 390px: CTA/timeline/overlay nyaman.
- [ ] 768px: grid dan sidebar/drawer sesuai.
- [ ] 1024px: canvas dan toolbar sesuai.
- [ ] 1280px: layout desktop penuh.
- [ ] 1440px: komposisi editorial seimbang.
- [ ] 1920px: canvas tidak terlalu melebar.
- [ ] Landscape mobile: tinggi viewport cukup.
- [ ] Proyektor/resolusi rendah: kontras dan ukuran teks memadai.
- [ ] Tidak ada gambar terdistorsi.
- [ ] Collage tidak menutupi teks.
- [ ] Timeline mobile vertikal.

### 17.6 Pengujian Aksesibilitas

- [ ] Semua kontrol dapat dijangkau Tab.
- [ ] Focus visible di semua elemen.
- [ ] Urutan fokus logis.
- [ ] Overlay memiliki focus trap.
- [ ] Esc menutup overlay/lightbox.
- [ ] Fokus kembali ke pemicu.
- [ ] Slide tidak aktif tidak dapat difokuskan.
- [ ] Gambar memiliki alt yang sesuai.
- [ ] Kontras teks memenuhi 4,5:1.
- [ ] Status tidak hanya warna.
- [ ] `prefers-reduced-motion` dihormati.
- [ ] `lang="id"` pada `<html>`.
- [ ] Live region mengumumkan perubahan slide.
- [ ] Uji dengan screen reader.
- [ ] Uji zoom 200% dan reflow.
- [ ] Target sentuh minimal 44px.

### 17.7 Pengujian Performa

- [ ] Tidak ada library animasi berat.
- [ ] Gambar dioptimalkan.
- [ ] Gambar di luar viewport menggunakan lazy loading.
- [ ] Dimensi gambar eksplisit untuk mencegah CLS.
- [ ] Font memiliki fallback.
- [ ] JavaScript awal tidak menghambat render.
- [ ] Transisi memakai transform/opacity.
- [ ] Lighthouse dijalankan.
- [ ] LCP, CLS, dan INP diperiksa.
- [ ] Tidak ada permintaan jaringan yang tidak perlu.

### 17.8 Pengujian Cross-Browser

| Browser | Versi | Status |
|---|---|---|
| Chrome | Terbaru | Wajib |
| Edge | Terbaru | Wajib |
| Firefox | Terbaru | Wajib |
| Safari | Terbaru | Wajib bila tersedia |
| Chrome Android | Terbaru | Wajib |
| iOS Safari | Terbaru | Wajib bila tersedia |

### 17.9 Klasifikasi Bug

| Severity | Definisi | Contoh |
|---|---|---|
| Critical | Menghalangi presentasi/navigasi | Slide tidak bisa dibuka, overlay mengunci fokus |
| Major | Mengganggu fungsi utama | CTA salah detail, timeline tidak dapat diklik |
| Minor | Masalah visual/konten kecil | Spacing tidak konsisten, caption kurang rapi |
| Enhancement | Peningkatan di luar acceptance | Animasi tambahan, fitur opsional |

### 17.10 Exit Criteria Pengujian

- Tidak ada bug Critical/Major terbuka.
- Seluruh acceptance criteria terpenuhi.
- Konten akurat dan tidak ada data karangan.
- Placeholder tercatat.
- Responsif dan aksesibilitas dasar lulus.
- Performa sesuai target yang disepakati.
- Sisa isu Minor/Enhancement didokumentasikan.

---

## 18. Content Accuracy and Constraints

### 18.1 Hierarki Sumber

1. `PLAN_MASTER_PROMPT.md` sebagai instruksi utama.
2. Materi yang diberikan pengguna di dalam prompt.
3. Aset dan informasi tambahan yang diberikan pemilik proyek.
4. `DESIGN_SYSTEM.md` (setelah tersedia) untuk keputusan visual.
5. `DESIGN_SYSTEM_MASTER_PROMPT.md` sebagai referensi arah visual, bukan pengganti materi.
6. `PLAN.md` ini sebagai acuan perencanaan.

Jika terjadi konflik, keputusan harus dikonfirmasi, bukan diasumsikan.

### 18.2 Aturan Wajib

1. Jangan menampilkan BAB, nomor bab, atau nomor subbab.
2. Materi pengguna adalah sumber utama.
3. Jangan mengarang data, nama, tanggal kegiatan, teknologi, aplikasi, atau pencapaian.
4. Jangan mengisi kegiatan bulanan dengan asumsi.
5. Gunakan placeholder untuk informasi/gambar yang belum tersedia.
6. Ringkas materi tanpa mengubah makna.
7. Gunakan bahasa Indonesia formal, natural, dan mudah dipahami.
8. Pertahankan nama perusahaan, sekolah, dan identitas.
9. Hindari satu blok teks laporan yang terlalu panjang.
10. Pastikan alur setiap slide masuk akal.
11. Jangan menambahkan slide baru tanpa persetujuan.
12. Jangan membuat aset gambar palsu.
13. Jangan menganggap placeholder sebagai konten final.

### 18.3 Konten yang Dilarang

- Tahun, tanggal, atau nama kegiatan yang tidak diberikan.
- Nama orang atau jabatan tambahan.
- Fitur produk yang tidak disebutkan.
- Detail langkah instalasi yang tidak diberikan.
- Klaim penguasaan teknologi yang tidak didukung.
- Screenshot atau logo rekaan.
- Data jumlah kegiatan yang tidak ada.
- Label BAB/nomor subbab.
- Bahasa pemasaran yang berlebihan.
- Kesimpulan yang menambahkan manfaat di luar materi.

### 18.4 Kebijakan Placeholder

- Placeholder wajib terlihat sebagai placeholder.
- Gunakan label yang jelas: “Belum tersedia”, “TBD”, atau “Data akan diisi”.
- Jangan mencampur placeholder dengan konten final tanpa penanda.
- Placeholder harus memiliki area dan rasio yang sesuai agar mudah diganti.
- Placeholder tidak boleh menampilkan data contoh yang terlihat nyata.
- Setiap placeholder dicatat di Bagian 20.

### 18.5 Aturan Penyuntingan

- Pertahankan istilah teknis yang tepat.
- Hindari kalimat pasif berlebihan.
- Pecah kalimat panjang.
- Gunakan konsistensi tanda baca dan kapitalisasi.
- Pertahankan nama “PT. Indo Apps Solusindo” dan “SMK TI Bali Global Denpasar”.
- Gunakan “Praktik Kerja Lapangan (PKL)” pada penyebutan pertama, lalu “PKL” bila sudah jelas.
- Jangan mengubah sudut pandang penulis tanpa alasan.

### 18.6 Review dan Persetujuan

- Pemilik proyek meninjau copy final.
- Guru pembimbing dapat meninjau akurasi materi.
- Perusahaan dapat mengonfirmasi logo, struktur, dan produk.
- Perubahan setelah persetujuan dicatat.
- Placeholder yang masih tersisa disetujui sebelum presentasi.

### 18.7 Traceability

Setiap konten harus dapat dilacak ke sumbernya. Jika suatu kalimat tidak memiliki sumber, kalimat tersebut tidak boleh dianggap final. Gunakan tabel traceability pada Bagian 7.3 sebagai acuan.

---

## 19. Implementation Checklist

### 19.1 Persiapan

- [ ] Konfirmasi D01: arah visual final.
- [ ] Konfirmasi pendekatan interaktivitas.
- [ ] Kumpulkan aset dan konten.
- [ ] Finalkan copy per slide.
- [ ] Finalkan asset register.
- [ ] Setujui acceptance criteria.

### 19.2 Struktur dan Arsitektur

- [ ] Buat route presentasi dan detail.
- [ ] Buat controller.
- [ ] Buat sumber data konten terpusat.
- [ ] Buat struktur view/partial/komponen.
- [ ] Buat folder aset.
- [ ] Buat asset resolver/placeholder.
- [ ] Siapkan modul CSS/JS.
- [ ] Siapkan test route dan data.

### 19.3 Layout dan Navigasi

- [ ] Presentation shell.
- [ ] Thumbnail sidebar desktop.
- [ ] Drawer/horizontal strip mobile.
- [ ] Toolbar previous/next.
- [ ] Progress indicator.
- [ ] Fullscreen.
- [ ] Keyboard navigation.
- [ ] URL state dan browser history.
- [ ] Live region.
- [ ] Skip link.

### 19.4 Slide 01–12

- [ ] Slide 01 cover.
- [ ] Slide 02 latar belakang.
- [ ] Slide 03 sejarah perusahaan.
- [ ] Slide 04 profil perusahaan.
- [ ] Slide 05 timeline PKL.
- [ ] Slide 06 tools collage.
- [ ] Slide 07 instalasi Laravel collage.
- [ ] Slide 08 Figma showcase.
- [ ] Slide 09 implementasi.
- [ ] Slide 10 pembelajaran.
- [ ] Slide 11 kesimpulan dan saran.
- [ ] Slide 12 closing.

### 19.5 Interaksi

- [ ] Empat CTA profil.
- [ ] Detail overlay profil.
- [ ] Timeline enam bulan.
- [ ] Detail bulan.
- [ ] Empty state kegiatan.
- [ ] Lightbox gambar.
- [ ] Focus trap.
- [ ] Esc dan pengembalian fokus.
- [ ] Deep link detail.
- [ ] Browser back/forward.

### 19.6 Aset

- [ ] Logo sekolah.
- [ ] Logo perusahaan.
- [ ] Struktur organisasi.
- [ ] Tiga produk.
- [ ] Foto tools.
- [ ] Foto instalasi.
- [ ] Gambar Figma.
- [ ] Screenshot implementasi.
- [ ] Foto kegiatan.
- [ ] Alt text dan caption.
- [ ] Optimasi gambar.
- [ ] Placeholder tersisa terdaftar.

### 19.7 Responsif

- [ ] 375px.
- [ ] 390px.
- [ ] 768px.
- [ ] 1024px.
- [ ] 1280px.
- [ ] 1440px.
- [ ] 1920px.
- [ ] Landscape mobile.
- [ ] Tidak ada horizontal overflow.
- [ ] Toolbar dapat dijangkau.
- [ ] Overlay full-screen mobile.

### 19.8 Aksesibilitas

- [ ] Semua kontrol keyboard.
- [ ] Focus visible.
- [ ] Focus trap dialog.
- [ ] Alt text.
- [ ] Kontras.
- [ ] Status tidak hanya warna.
- [ ] Reduced motion.
- [ ] `lang="id"`.
- [ ] Live region.
- [ ] Screen reader.
- [ ] Zoom 200%.

### 19.9 Pengujian dan Serah Terima

- [ ] Feature test route.
- [ ] Data integrity test.
- [ ] Content QA.
- [ ] Visual QA.
- [ ] Responsive QA.
- [ ] Accessibility QA.
- [ ] Performance QA.
- [ ] Cross-browser QA.
- [ ] Final validation.
- [ ] Dokumentasi update konten.
- [ ] Daftar pending diperbarui.

---

## 20. Pending Assets and Information

### 20.1 Aset yang Belum Tersedia

| ID | Item | Dibutuhkan untuk | Spesifikasi yang disarankan | Status | Tindakan |
|---|---|---|---|---|---|
| A01 | Logo sekolah | Slide 01 | SVG/PNG transparan, min. 512px | Belum tersedia | Pemilik proyek memberikan file resmi |
| A02 | Logo PT. Indo Apps Solusindo | Slide 04 CTA 2 | SVG/PNG transparan, min. 512px | Belum tersedia | Minta file resmi perusahaan |
| A03 | Gambar struktur organisasi | Slide 04 CTA 3 | 16:9/4:3, min. 1600px | Belum tersedia | Minta gambar dari laporan/perusahaan |
| A04 | Gambar produk BUMDES | Slide 04 CTA 4 | 16:10, min. 1200px | Belum tersedia | Minta screenshot/foto |
| A05 | Gambar produk Cafe Fratello | Slide 04 CTA 4 | 16:10, min. 1200px | Belum tersedia | Minta screenshot/foto |
| A06 | Gambar produk SMK Jaya Berdikari | Slide 04 CTA 4 | 16:10, min. 1200px | Belum tersedia | Minta screenshot/foto |
| A07 | Daftar tools + foto | Slide 06 | 4:3, min. 1200px per foto | Belum tersedia | Pemilik proyek mengisi daftar dan foto |
| A08 | Tahapan instalasi + foto | Slide 07 | 4:3, min. 1200px per foto | Belum tersedia | Pemilik proyek mengisi tahapan dan foto |
| A09 | Gambar UI Figma | Slide 08 | 16:10/16:9, min. 1920px | Belum tersedia | Ekspor dari Figma |
| A10 | Data proyek implementasi + screenshot | Slide 09 | 16:10/4:3, min. 1600px | Belum tersedia | Pemilik proyek mengisi nama, deskripsi, fitur, screenshot |
| A11 | Foto kegiatan Juli–Desember | Slide 05 | 4:3/3:2, min. 1200px | Belum tersedia | Pemilik proyek mengisi 3–5 kegiatan per bulan |
| A12 | Gambar referensi tambahan pengguna | Slide 06 | Mengikuti aset asli | Belum ditemukan | Konfirmasi apakah ada lampiran gambar |

### 20.2 Informasi Konten yang Belum Tersedia

| ID | Informasi | Dibutuhkan untuk | Status | Catatan |
|---|---|---|---|---|
| C01 | Deskripsi tugas Founder | Slide 04 CTA 3 | Belum tersedia | Ambil dari materi laporan; jangan dikarang |
| C02 | Deskripsi tugas Direktur | Slide 04 CTA 3 | Belum tersedia | Sama |
| C03 | Deskripsi tugas Direktur I | Slide 04 CTA 3 | Belum tersedia | Sama |
| C04 | Deskripsi tugas Direktur II | Slide 04 CTA 3 | Belum tersedia | Sama |
| C05 | Deskripsi tugas Sekretaris | Slide 04 CTA 3 | Belum tersedia | Sama |
| C06 | Deskripsi tugas Staf Administrasi | Slide 04 CTA 3 | Belum tersedia | Sama |
| C07 | Deskripsi tugas Programmer | Slide 04 CTA 3 | Belum tersedia | Sama |
| C08 | Deskripsi tugas Software Engineer | Slide 04 CTA 3 | Belum tersedia | Sama |
| C09 | Deskripsi tugas Data Analyst | Slide 04 CTA 3 | Belum tersedia | Sama |
| C10 | Deskripsi tugas Peserta Magang/PKL | Slide 04 CTA 3 | Belum tersedia | Sama |
| C11 | Deskripsi produk BUMDES | Slide 04 CTA 4 | Belum tersedia | Hanya nama dan jenis yang tersedia |
| C12 | Deskripsi produk Cafe Fratello | Slide 04 CTA 4 | Belum tersedia | Sama |
| C13 | Deskripsi produk SMK Jaya Berdikari | Slide 04 CTA 4 | Belum tersedia | Sama |
| C14 | Kegiatan Juli (3–5) | Slide 05 | Belum tersedia | Jangan diisi dengan asumsi |
| C15 | Kegiatan Agustus (3–5) | Slide 05 | Belum tersedia | Sama |
| C16 | Kegiatan September (3–5) | Slide 05 | Belum tersedia | Sama |
| C17 | Kegiatan Oktober (3–5) | Slide 05 | Belum tersedia | Sama |
| C18 | Kegiatan November (3–5) | Slide 05 | Belum tersedia | Sama |
| C19 | Kegiatan Desember (3–5) | Slide 05 | Belum tersedia | Sama |
| C20 | Nama aplikasi/tools | Slide 06 | Belum tersedia | Jangan mengarang daftar |
| C21 | Deskripsi fungsi tools | Slide 06 | Belum tersedia | Sama |
| C22 | Judul tahap instalasi | Slide 07 | Belum tersedia | Jangan menyatakan detail yang belum ada |
| C23 | Deskripsi tahap instalasi | Slide 07 | Belum tersedia | Sama |
| C24 | Nama proyek implementasi | Slide 09 | Belum tersedia | Jangan mengarang |
| C25 | Deskripsi proyek implementasi | Slide 09 | Belum tersedia | Sama |
| C26 | Fitur/hasil implementasi | Slide 09 | Belum tersedia | Sama |
| C27 | Jumlah proyek yang ditampilkan | Slide 09 | Belum tersedia | Satu proyek utama atau lebih? |

### 20.3 Keputusan yang Perlu Dikonfirmasi

| ID | Keputusan | Opsi | Rekomendasi | Dampak |
|---|---|---|---|---|
| D01 | Arah visual final | Burgundy–Rose (design system master) vs biru korporat (deskripsi Figma slide 08) | Selesaikan sebelum implementasi; jangan mencampur tanpa aturan | Seluruh tampilan dan token visual |
| D02 | Interaktivitas | Vanilla JS vs Alpine.js vs lain | Vanilla JS modular tanpa dependensi baru | Arsitektur frontend |
| D03 | Bentuk detail | Overlay + fallback route vs halaman penuh | Overlay dengan fallback route | UX dan kompleksitas |
| D04 | Metode data | Config statis vs JSON vs database | Config statis untuk presentasi | Pengelolaan konten |
| D05 | Font loading | Self-host vs penyedia font | Self-host bila lisensi memungkinkan | Performa/privasi |
| D06 | Browser target | Modern evergreen vs termasuk browser lama | Modern evergreen | Dukungan fitur |
| D07 | Hosting/deployment | Belum ditentukan | Tentukan sebelum rilis | Build dan konfigurasi |
| D08 | Automated browser test | Manual vs Playwright | Manual dulu; Playwright bila disetujui | Kualitas regresi |
| D09 | Gambar referensi pengguna | Ada vs tidak ada | Konfirmasi lampiran | Slide 06 |
| D10 | Jumlah proyek slide 09 | Satu vs beberapa | Ikuti data yang tersedia | Struktur kartu |

### 20.4 Dampak Pending

- **Tidak menghalangi:** struktur slide, navigasi, komponen, layout, aksesibilitas, dan arsitektur teknis.
- **Menghalangi finalisasi konten:** slide 05, 06, 07, 09, serta detail CTA 3 dan 4.
- **Menghalangi finalisasi visual:** D01 dan `DESIGN_SYSTEM.md`.
- **Menghalangi rilis:** aset wajib yang masih placeholder dan persetujuan copy final.

### 20.5 Tindakan Berikutnya

1. Pemilik proyek mengonfirmasi D01–D10.
2. Pemilik proyek mengumpulkan aset A01–A12.
3. Pemilik proyek mengisi informasi C01–C27.
4. Tim menyusun `DESIGN_SYSTEM.md` (tahap terpisah).
5. Setelah keputusan dan aset cukup, implementasi dimulai mengikuti Bagian 16.

---

## Lampiran A — Final Validation

### A.1 Validasi terhadap `PLAN_MASTER_PROMPT.md`

- [x] Seluruh 12 slide masuk dalam perencanaan.
- [x] Isi setiap slide mengacu pada materi pengguna.
- [x] Tidak ada BAB atau nomor subbab yang direncanakan tampil.
- [x] Empat CTA profil perusahaan direncanakan.
- [x] Timeline memiliki enam titik Juli–Desember.
- [x] Setiap titik timeline menyediakan detail kegiatan yang dapat diisi.
- [x] Placeholder gambar direncanakan.
- [x] Card collage slide 06, 07, dan 09 memiliki variasi komposisi.
- [x] Slide 08 hanya menggunakan satu gambar utama.
- [x] Slide penutup memiliki ajakan diskusi yang sopan.
- [x] Rencana dapat dipahami dan diimplementasikan developer.

### A.2 Validasi Struktur Dokumen

- [x] Project Overview.
- [x] Project Objectives.
- [x] Target Audience.
- [x] Presentation Concept.
- [x] Information Architecture.
- [x] Complete Slide Structure.
- [x] Content and Narrative Flow.
- [x] User Interaction and Navigation.
- [x] Timeline Interaction Specification.
- [x] Company Profile Interaction Specification.
- [x] Image and Asset Management.
- [x] UI Component Planning.
- [x] Technical Architecture Planning.
- [x] Responsive Strategy.
- [x] Accessibility Considerations.
- [x] Development Phases.
- [x] Testing and Quality Assurance.
- [x] Content Accuracy and Constraints.
- [x] Implementation Checklist.
- [x] Pending Assets and Information.

### A.3 Catatan Validasi

- Dokumen ini **lulus sebagai perencanaan**, tetapi **belum siap untuk presentasi final** karena aset dan sebagian konten masih pending.
- `DESIGN_SYSTEM.md` belum tersedia; nilai visual final belum ditetapkan.
- Konflik arah visual D01 harus diselesaikan sebelum implementasi.
- Placeholder tidak boleh dianggap sebagai konten final.

---

## Lampiran B — Ringkasan Status Kesiapan

| Area | Status | Catatan |
|---|---|---|
| Struktur 12 slide | Siap | Sudah lengkap dalam perencanaan |
| Konten slide 02, 03, 10, 11, 12 | Siap | Perlu penyuntingan bahasa final |
| Profil perusahaan | Sebagian | Menunggu logo, struktur, deskripsi tugas, gambar produk |
| Timeline PKL | Menunggu data | Enam bulan tersedia; kegiatan belum ada |
| Tools dan instalasi | Menunggu data | Struktur kartu siap; nama/foto/tahapan belum ada |
| Figma | Menunggu aset | Satu gambar utama belum tersedia |
| Implementasi | Menunggu data | Nama/fitur/screenshot belum tersedia |
| Navigasi dan interaksi | Siap direncanakan | Implementasi belum dimulai |
| Arsitektur teknis | Siap direncanakan | Stack Laravel/Blade/Tailwind/Vite |
| Responsif dan aksesibilitas | Siap direncanakan | Perlu pengujian saat implementasi |
| Design system | Belum tersedia | Harus disusun pada tahap terpisah |
| Aset gambar | Sebagian besar pending | Lihat Bagian 20 |

---

**Akhir dokumen.**

