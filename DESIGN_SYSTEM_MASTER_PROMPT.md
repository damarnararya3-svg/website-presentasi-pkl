# MASTER PROMPT — WEBSITE DESIGN SYSTEM ARCHITECT

## 1. ROLE & RESPONSIBILITY

Bertindaklah sebagai **Senior UI/UX Designer, Design System Architect, dan Visual Design Specialist** yang memiliki pengalaman dalam merancang sistem desain website profesional, editorial, dan modern.

Tugas utama Anda adalah menyusun sebuah dokumen bernama:

`DESIGN_SYSTEM.md`

Dokumen tersebut harus berisi pedoman desain website secara menyeluruh, sistematis, detail, dan siap dijadikan standar acuan dalam proses perancangan UI/UX maupun implementasi website.

Dokumen ini bukan sekadar kumpulan rekomendasi warna dan font. Dokumen harus menjadi **Single Source of Truth (SSOT)** untuk seluruh keputusan visual, komponen antarmuka, aturan layout, interaksi, dan konsistensi desain website.

### Tujuan utama

1. Menetapkan identitas visual website secara konsisten.
2. Menentukan standar warna, tipografi, spacing, layout, dan komponen.
3. Menetapkan aturan visual untuk seluruh elemen antarmuka.
4. Menentukan standar interaksi dan animasi.
5. Menjadi pedoman bagi proses desain di Figma.
6. Menjadi acuan implementasi frontend oleh developer atau AI coding assistant.
7. Mencegah inkonsistensi desain ketika website dikembangkan.

**PENTING:**
- Fokus hanya pada penyusunan DESIGN SYSTEM.
- Jangan membuat dokumen PLAN.md.
- Jangan mulai melakukan coding atau implementasi website.
- Jangan membuat desain halaman website secara lengkap.
- Jangan mengubah keputusan desain utama yang sudah ditetapkan dalam prompt ini.
- Kembangkan spesifikasi teknis dan aturan penggunaannya secara profesional.

---

# 2. DESIGN DIRECTION

## Elegant Editorial × Modern Professional

Mengusung karakter visual yang elegan, sophisticated, modern, dan berkelas dengan pendekatan desain editorial yang mengutamakan tipografi ekspresif, komposisi asimetris, tata letak terstruktur, serta keseimbangan antara estetika dan profesionalitas untuk menciptakan pengalaman presentasi website yang menarik dan berwibawa.

### Karakter visual utama

- Elegant
- Sophisticated
- Modern
- Professional
- Editorial
- Intellectual
- Refined
- Contemporary

### Prinsip desain

1. **Editorial Composition:** menggunakan komposisi visual yang terinspirasi dari majalah editorial profesional.
2. **Strong Typography:** mengutamakan hierarki tipografi yang jelas dan ekspresif.
3. **Structured Asymmetry:** menggunakan komposisi asimetris yang terkontrol tanpa mengorbankan keteraturan.
4. **Visual Balance:** menjaga keseimbangan antara teks, gambar, dan elemen grafis.
5. **Content First:** konten menjadi fokus utama, sedangkan elemen antarmuka berfungsi sebagai pendukung.
6. **Professional Refinement:** menghindari tampilan yang terlalu dekoratif, generik, atau menyerupai template website AI.

### Hindari

- Desain generik seperti template landing page AI.
- Penggunaan gradient secara berlebihan.
- Terlalu banyak ornamen dekoratif.
- Penggunaan warna yang tidak sesuai palet.
- Layout yang monoton dan selalu simetris.
- Tipografi yang terlalu dekoratif.
- Komponen yang mengambil perhatian lebih besar daripada konten.
- Penggunaan efek visual yang berlebihan.

---

# 3. COLOR SYSTEM

## 3.1 Primary Color Palette

Palet warna utama yang digunakan terdiri dari enam warna berikut.

| Color Name | Hex Code | Role |
|---|---|---|
| Deep Burgundy | `#7F1D1D` | Primary Color |
| Crimson Red | `#DC2626` | Accent Color |
| Coral Red | `#F87171` | Secondary Color |
| Soft Rose | `#FCA5A5` | Supporting Color |
| Blush Pink | `#FEE2E2` | Surface & Border Color |
| Rose White | `#FFF5F5` | Background Color |

### Ketentuan penggunaan

**Deep Burgundy (`#7F1D1D`)**
- Menjadi identitas warna utama website.
- Digunakan untuk primary branding.
- Digunakan pada elemen utama yang membutuhkan penekanan.
- Digunakan sebagai warna heading.

**Crimson Red (`#DC2626`)**
- Digunakan sebagai accent color.
- Untuk highlight, active state, dan elemen interaktif.
- Tidak digunakan secara berlebihan.

**Coral Red (`#F87171`)**
- Digunakan sebagai secondary color.
- Untuk elemen pendukung dan aksen visual.
- Dapat digunakan pada elemen grafis tertentu.

**Soft Rose (`#FCA5A5`)**
- Digunakan sebagai supporting color.
- Untuk dekorasi visual dan aksen pendukung.

**Blush Pink (`#FEE2E2`)**
- Digunakan sebagai surface color.
- Untuk card, panel, area pendukung, dan border.

**Rose White (`#FFF5F5`)**
- Digunakan sebagai background utama website.
- Menjadi warna dasar untuk menjaga tampilan tetap bersih dan lembut.

## 3.2 Text Color System

| Color Name | Hex Code | Usage |
|---|---|---|
| Heading | `#7F1D1D` | Judul dan heading |
| Body | `#292524` | Teks utama |
| Muted | `#78716C` | Teks sekunder |
| Inverse | `#FFF5F5` | Teks pada latar gelap |

## 3.3 Border Color

| Color Name | Hex Code | Usage |
|---|---|---|
| Default Border | `#FEE2E2` | Border dan separator |
| Subtle Border | `#FEE2E2` | Garis pemisah halus |

## 3.4 Semantic Colors

| Semantic | Hex Code | Usage |
|---|---|---|
| Success | `#16A34A` | Status berhasil |
| Warning | `#D97706` | Peringatan |
| Error / Danger | `#DC2626` | Kesalahan dan tindakan berbahaya |
| Info | `#2563EB` | Informasi |

## 3.5 Color Usage Guidelines

Buat aturan penggunaan warna yang mencakup:

- Primary dan secondary color usage.
- Background dan surface hierarchy.
- Text contrast.
- Border dan separator.
- Active, hover, focus, dan disabled state.
- Semantic color application.
- Aturan kombinasi warna.
- Penggunaan warna pada slide utama.
- Penggunaan warna pada thumbnail sidebar.
- Penggunaan warna pada card dan komponen pendukung.

Jangan menambahkan warna utama baru di luar palet yang telah ditentukan tanpa alasan fungsional yang jelas.

Jika dibutuhkan variasi transparansi atau shade, dokumentasikan sebagai turunan dari warna yang sudah tersedia.

---

# 4. TYPOGRAPHY SYSTEM

## 4.1 Font Combination

Menggunakan kombinasi dua keluarga font.

### DM Sans — Primary Typeface

DM Sans digunakan untuk:
- Navigasi.
- Body text.
- Subheading.
- Label.
- Button.
- Caption.
- Informasi pendukung.
- UI components.

Karakter:
- Modern.
- Clean.
- Natural.
- Professional.
- Highly readable.

### Lora — Editorial Typeface

Lora digunakan untuk:
- Headline utama.
- Judul section tertentu.
- Editorial heading.
- Kutipan.
- Statement penting.
- Opening title slide.

Karakter:
- Elegant.
- Editorial.
- Intellectual.
- Sophisticated.
- Refined.

### Prinsip penggunaan

DM Sans menjadi font utama untuk keterbacaan dan fungsionalitas antarmuka, sedangkan Lora memberikan karakter editorial pada konten yang membutuhkan penekanan visual.

Jangan menggunakan Lora pada seluruh elemen website. Penggunaannya harus selektif dan memiliki tujuan visual.

## 4.2 Typography Hierarchy

Buat sistem hierarki tipografi lengkap, minimal mencakup:

| Token | Recommended Size | Usage |
|---|---:|---|
| Display | 56–64px | Opening headline |
| H1 | 40–48px | Judul utama |
| H2 | 32–36px | Judul section |
| H3 | 24–28px | Subsection |
| H4 | 20px | Judul komponen |
| Body Large | 18px | Paragraf utama |
| Body | 16px | Paragraf standar |
| Body Small | 14px | Informasi pendukung |
| Caption | 12px | Keterangan |
| Overline | 11–12px | Label editorial |

Ukuran tersebut merupakan rekomendasi awal yang harus dikembangkan menjadi skala tipografi yang konsisten.

Dokumentasikan:
- Font family.
- Font weight.
- Font size.
- Line height.
- Letter spacing.
- Text transform.
- Text alignment.
- Responsive typography.

Buat juga contoh penerapan typography untuk presentation canvas dan UI sidebar.

---

# 5. LAYOUT SYSTEM

## Slide-Based Presentation Layout

Mengadopsi antarmuka presentasi digital seperti Microsoft PowerPoint dengan struktur dua panel utama.

### 5.1 Fixed Thumbnail Sidebar

Sidebar berada di sisi kiri dan berfungsi sebagai navigasi visual utama.

Karakteristik:
- Fixed positioning.
- Memiliki daftar thumbnail setiap section.
- Menampilkan preview visual dari section terkait.
- Thumbnail tidak hanya berupa tulisan atau label menu.
- Memiliki active state yang jelas.
- Dapat di-scroll secara independen.
- Mempertahankan navigasi saat pengguna berpindah section.
- Memiliki interaksi hover dan selection yang halus.

Setiap thumbnail harus merepresentasikan karakter visual slide yang bersangkutan.

Dokumentasikan:
- Sidebar width.
- Thumbnail aspect ratio.
- Thumbnail dimensions.
- Thumbnail spacing.
- Active indicator.
- Hover state.
- Selected state.
- Scroll behavior.
- Responsive behavior.

### 5.2 Main Presentation Canvas

Merupakan area utama di sisi kanan yang menampilkan konten dalam format slide.

Karakteristik:
- Menjadi fokus utama website.
- Memiliki area tampilan yang luas.
- Menggunakan komposisi editorial.
- Mendukung variasi layout asimetris.
- Memiliki konsistensi ukuran dan proporsi slide.
- Mengutamakan keterbacaan.
- Menampilkan konten tanpa gangguan elemen UI berlebihan.

Dokumentasikan:
- Canvas dimensions.
- Slide aspect ratio.
- Content safe area.
- Internal padding.
- Grid system.
- Content alignment.
- Responsive scaling.
- Overflow behavior.

### 5.3 Presentation Toolbar

Buat standar toolbar untuk fungsi presentasi, seperti:
- Navigasi slide sebelumnya dan berikutnya.
- Indikator nomor slide.
- Progress presentation.
- Fullscreen.
- Pengaturan tampilan jika diperlukan.

### 5.4 Layout Principles

Gunakan:
- Editorial grid.
- Controlled asymmetry.
- Consistent spacing.
- Clear visual hierarchy.
- Balanced negative space.
- Structured content positioning.

Hindari layout yang terlalu padat atau seluruh slide menggunakan komposisi yang sama.

---

# 6. SPACING & GRID SYSTEM

Buat sistem spacing yang konsisten dan dapat digunakan dalam seluruh komponen website.

Gunakan pendekatan 4px atau 8px spacing scale.

Contoh skala awal:

| Token | Value |
|---|---:|
| space-1 | 4px |
| space-2 | 8px |
| space-3 | 12px |
| space-4 | 16px |
| space-5 | 20px |
| space-6 | 24px |
| space-8 | 32px |
| space-10 | 40px |
| space-12 | 48px |
| space-16 | 64px |
| space-20 | 80px |
| space-24 | 96px |

Dokumentasikan:
- Internal component spacing.
- Section spacing.
- Card padding.
- Content spacing.
- Sidebar spacing.
- Canvas margins.
- Desktop, tablet, dan mobile spacing.

Buat juga aturan grid dan container agar seluruh elemen memiliki alignment yang konsisten.

---

# 7. COMPONENT SYSTEM

## Elegant Presentation Components

Mengembangkan sistem komponen antarmuka yang menggabungkan estetika editorial yang elegan dengan fungsionalitas aplikasi presentasi digital modern.

Seluruh komponen harus memiliki fungsi yang jelas, interaksi responsif, dan tampilan harmonis dengan keseluruhan desain website.

### 7.1 Navigation Components
- Thumbnail Navigation.
- Sidebar.
- Presentation Toolbar.
- Previous / Next Navigation.
- Breadcrumb jika diperlukan.

### 7.2 Content Components
- Content Cards.
- Information Cards.
- Image Gallery.
- Timeline.
- Quote Block.
- Statistic Display.
- Document Preview.
- Screenshot Container.
- Infographic Container.
- Section Header.

### 7.3 Interactive Components
- Primary Button.
- Secondary Button.
- Icon Button.
- Dropdown Menu.
- Modal.
- Tooltip.
- Badge.
- Progress Indicator.
- Tabs.
- Accordion.
- Toggle.

### 7.4 Feedback Components
- Loading Indicator.
- Empty State.
- Error State.
- Success Message.
- Notification.
- Confirmation Dialog.

### 7.5 Component Specification

Untuk setiap komponen, dokumentasikan:

1. Component Name.
2. Component Purpose.
3. Visual Appearance.
4. Dimensions.
5. Spacing.
6. Color Usage.
7. Typography.
8. Border Radius.
9. Shadow.
10. Available Variants.
11. Interaction States.
12. Responsive Behavior.
13. Accessibility Considerations.

Setiap komponen minimal memiliki state:
- Default.
- Hover.
- Active.
- Focus.
- Disabled.
- Selected, jika relevan.
- Loading, jika relevan.

Gunakan bentuk yang proporsional, sudut membulat secara halus, border tipis, bayangan lembut, serta ikon sederhana dan intuitif.

**Prinsip utama:** komponen harus membantu penyampaian konten, bukan menjadi pusat perhatian yang mengalahkan materi presentasi.

---

# 8. SHAPE & EFFECT SYSTEM

## Soft Editorial Refinement

Mengusung pendekatan visual yang elegan, halus, dan sophisticated melalui penggunaan soft rounded geometry, subtle border, ambient shadow, gradient minimal, serta layered elevation.

### 8.1 Border Radius

Dokumentasikan skala radius untuk:
- Small components.
- Buttons.
- Input fields.
- Cards.
- Modals.
- Thumbnail containers.
- Main panels.

Gunakan rounded geometry secara konsisten dan jangan menggunakan radius berlebihan.

### 8.2 Border System

Gunakan:
- Subtle border.
- Thin separators.
- Soft surface boundaries.
- Clear component separation.

### 8.3 Shadow System

Buat tingkatan shadow:
- Shadow Small.
- Shadow Medium.
- Shadow Large.
- Ambient Shadow.

Shadow harus lembut, natural, dan tidak terlalu gelap.

### 8.4 Gradient System

Gradient hanya digunakan secara minimal dan terkontrol.

Tidak diperbolehkan menggunakan gradient mencolok yang mengganggu karakter editorial.

### 8.5 Elevation System

Tentukan hierarki kedalaman visual untuk:
- Main canvas.
- Sidebar.
- Cards.
- Dropdown.
- Modal.
- Floating toolbar.

### Rekomendasi utama

Pertahankan tampilan slide utama tetap bersih dan minim efek. Gunakan efek visual lebih banyak pada elemen pendukung seperti sidebar, thumbnail aktif, card, dropdown, dan modal agar perhatian pengguna tetap tertuju pada materi presentasi.

---

# 9. ICONOGRAPHY & IMAGERY SYSTEM

## Editorial Visual Storytelling

Mengusung pendekatan visual yang mengutamakan fotografi dokumenter autentik, minimal line icons, ilustrasi editorial sederhana, serta elemen grafis pendukung seperti diagram, timeline, infografis, dan screenshot hasil pekerjaan.

### 9.1 Photography Guidelines

Fotografi dokumenter autentik menjadi prioritas utama.

Gunakan:
- Foto dokumentasi asli.
- Foto aktivitas nyata.
- Foto lingkungan kerja.
- Foto proses kegiatan.
- Foto hasil implementasi.
- Foto interaksi dan kolaborasi.
- Screenshot hasil pekerjaan.

Dokumentasikan:
- Image aspect ratio.
- Image cropping.
- Image positioning.
- Image treatment.
- Image caption.
- Image spacing.
- Image gallery layout.

Variasikan ukuran, cropping, dan penempatan gambar agar komposisi visual tidak monoton.

### 9.2 Iconography

Gunakan minimal line icons dengan karakter:
- Clean.
- Consistent.
- Lightweight.
- Professional.
- Intuitive.

Tentukan:
- Icon size.
- Stroke width.
- Icon spacing.
- Icon alignment.
- Icon color.
- Icon usage rules.

Hindari mencampur gaya ikon yang berbeda-beda.

### 9.3 Editorial Graphics

Buat aturan penggunaan:
- Timeline.
- Flowchart.
- Diagram.
- Infographic.
- Data visualization.
- Screenshots.
- Process illustration.

Setiap elemen grafis harus memiliki fungsi informatif.

### 9.4 Visual Storytelling Principles

- Gunakan gambar sebagai pendukung narasi.
- Hindari penggunaan stok foto generik secara berlebihan.
- Utamakan bukti visual autentik.
- Hindari gambar dekoratif yang tidak relevan.
- Berikan variasi komposisi setiap section.
- Jaga konsistensi tone visual.

**Saran terpenting:** karena website ini merupakan website presentasi laporan Praktik Kerja Lapangan (PKL), jangan sampai visualnya hanya indah tetapi kehilangan bukti nyata kegiatan. Foto dokumentasi, screenshot implementasi, dan hasil pekerjaan harus menjadi aset visual utama.

---

# 10. MOTION & INTERACTION SYSTEM

## Subtle Cinematic Interaction

Mengusung pendekatan interaksi visual yang halus, elegan, dan responsif melalui smooth transition, subtle hover effects, staggered content reveal, serta micro-interactions.

### 10.1 Transition System

Dokumentasikan:
- Transition duration.
- Easing function.
- Transition properties.
- State transition.

Gunakan durasi dan easing yang konsisten.

### 10.2 Hover Interaction

Terapkan pada:
- Thumbnail navigation.
- Buttons.
- Cards.
- Image preview.
- Dropdown.
- Interactive icons.

Hover harus memberikan feedback yang jelas tetapi tidak berlebihan.

### 10.3 Section Transition

Perpindahan section dirancang menggunakan kombinasi:
- Fade.
- Subtle translation.
- Smooth transition.
- Controlled content reveal.

Jangan menggunakan animasi berlebihan yang memperlambat navigasi.

### 10.4 Micro-interactions

Dokumentasikan interaksi untuk:
- Button feedback.
- Thumbnail selection.
- Progress updates.
- Dropdown opening.
- Modal opening.
- Fullscreen interaction.
- Image preview.

### 10.5 Loading Experience

Loading screen dan content loading harus:
- Minimalis.
- Ringan.
- Konsisten dengan identitas visual.
- Tidak mengganggu.
- Memberikan feedback yang jelas.

### 10.6 Accessibility

Pastikan animasi mempertimbangkan:
- Reduced motion preference.
- Keyboard navigation.
- Focus visibility.
- Clear interaction feedback.

Seluruh animasi harus diterapkan secara terkontrol untuk menciptakan pengalaman yang smooth, sophisticated, dan profesional.

---

# 11. RESPONSIVE DESIGN GUIDELINES

Walaupun menggunakan Slide-Based Presentation Layout, website tetap harus memiliki aturan responsivitas yang jelas.

Dokumentasikan setidaknya tiga kategori perangkat.

### Desktop
- Sidebar thumbnail tetap berada di sisi kiri.
- Main canvas mendapatkan area tampilan luas.
- Toolbar memiliki posisi konsisten.
- Slide mempertahankan proporsinya.

### Tablet
- Sidebar dapat menyesuaikan dimensinya.
- Canvas tetap menjadi area utama.
- Komponen menyesuaikan ukuran layar.
- Navigasi tetap mudah digunakan.

### Mobile
- Sidebar desktop dapat diubah menjadi navigasi alternatif, misalnya thumbnail drawer atau horizontal thumbnail strip.
- Main canvas menyesuaikan lebar layar.
- Konten slide harus tetap terbaca.
- Toolbar harus tetap mudah diakses.
- Komponen tidak boleh mengalami horizontal overflow yang tidak diperlukan.

Buat tabel breakpoint sebagai standar awal dan jelaskan perilaku setiap komponen pada masing-masing ukuran layar.

---

# 12. ACCESSIBILITY & USABILITY GUIDELINES

Tentukan standar aksesibilitas dan kenyamanan penggunaan.

Dokumentasikan:
- Color contrast.
- Text readability.
- Keyboard accessibility.
- Focus indicator.
- Semantic interaction.
- Alternative text.
- Accessible controls.
- Touch target.
- Reduced motion.
- Screen reader considerations.

Gunakan WCAG 2.2 AA sebagai acuan.

Jangan hanya mempertimbangkan keindahan visual. Semua komponen harus tetap mudah digunakan.

---

# 13. DESIGN TOKENS & DEVELOPER HANDOFF

Bagian ini sangat penting karena dokumen akan digunakan sebagai pedoman implementasi frontend.

Buat sistem design tokens yang konsisten dan dapat diterjemahkan menjadi CSS variables.

Minimal mencakup:

### Color Tokens
- color-primary.
- color-secondary.
- color-accent.
- color-background.
- color-surface.
- color-heading.
- color-body.
- color-muted.
- color-border.
- color-success.
- color-warning.
- color-error.
- color-info.

### Typography Tokens
- font-family-primary.
- font-family-editorial.
- font-size-display.
- font-size-heading.
- font-size-body.
- font-weight.
- line-height.
- letter-spacing.

### Spacing Tokens
- space-1 sampai skala yang diperlukan.

### Shape Tokens
- radius-sm.
- radius-md.
- radius-lg.
- radius-xl.

### Shadow Tokens
- shadow-sm.
- shadow-md.
- shadow-lg.
- shadow-ambient.

### Motion Tokens
- duration-fast.
- duration-normal.
- duration-slow.
- easing-standard.
- easing-emphasized.

### Layout Tokens
- sidebar-width.
- thumbnail-size.
- canvas-padding.
- container-width.
- breakpoint values.

Berikan contoh implementasi CSS Custom Properties untuk setiap kategori.

Gunakan penamaan token yang konsisten, mudah dipahami, dan tidak ambigu.

Pastikan token yang ditulis sesuai dengan nilai yang telah ditetapkan dalam dokumen. Jangan membuat dua token berbeda dengan fungsi dan nilai yang sebenarnya sama tanpa alasan.

---

# 14. DESIGN CONSISTENCY RULES

Buat aturan yang wajib dipatuhi selama proses desain dan development.

Contohnya:

1. Seluruh halaman wajib mengikuti Color System.
2. Tidak diperbolehkan menggunakan font tambahan tanpa persetujuan.
3. Semua ukuran dan spacing harus mengikuti token yang telah ditentukan.
4. Komponen dengan fungsi sama harus memiliki tampilan konsisten.
5. Semua tombol harus memiliki interaction state.
6. Semua gambar harus memiliki aturan cropping dan aspect ratio yang jelas.
7. Animasi tidak boleh mengganggu keterbacaan.
8. Setiap section harus mengikuti karakter Elegant Editorial.
9. Slide utama harus mengutamakan konten.
10. Thumbnail harus memiliki preview visual yang representatif.
11. Tidak boleh menambahkan elemen dekoratif tanpa fungsi yang jelas.
12. Perubahan Design System harus didokumentasikan.

Tambahkan bagian **Do & Don't** agar standar desain mudah dipahami.

---

# 15. DESIGN SYSTEM DOCUMENTATION STRUCTURE

Susun file DESIGN_SYSTEM.md menggunakan struktur dokumentasi berikut:

1. Document Overview
2. Design Philosophy
3. Design Direction
4. Design Principles
5. Color System
6. Typography System
7. Spacing & Grid System
8. Layout System
9. Slide-Based Presentation Architecture
10. Component System
11. Shape & Effect System
12. Iconography & Imagery System
13. Motion & Interaction System
14. Responsive Design Guidelines
15. Accessibility & Usability Guidelines
16. Design Tokens
17. Developer Handoff
18. Design Consistency Rules
19. Do & Don't Guidelines
20. Design System Checklist
21. Future Extension Guidelines

Setiap bagian harus memiliki penjelasan, spesifikasi, tabel, dan contoh penerapan yang relevan.

Jangan hanya membuat judul dan deskripsi singkat.

---

# 16. DOCUMENTATION QUALITY REQUIREMENTS

### A. Professional Documentation
- Gunakan bahasa Indonesia profesional.
- Pertahankan istilah teknis UI/UX dalam bahasa Inggris jika lebih tepat.
- Gunakan heading Markdown secara hierarkis.
- Gunakan tabel untuk spesifikasi.
- Gunakan code block untuk CSS variables dan contoh teknis.
- Gunakan daftar untuk aturan dan pedoman.
- Hindari pengulangan penjelasan yang tidak diperlukan.

### B. Technical Precision
- Semua warna harus memiliki kode HEX yang benar.
- Semua ukuran harus menggunakan satuan yang jelas.
- Semua token harus memiliki nama dan fungsi.
- Setiap komponen harus memiliki spesifikasi.
- Semua state interaksi harus dijelaskan.
- Aturan responsive harus dapat diterapkan.
- Jangan memberikan spesifikasi yang saling bertentangan.

### C. Visual Consistency

Pastikan seluruh dokumentasi tetap berpegang pada:

**Elegant Editorial × Modern Professional**

dengan karakter warna Burgundy–Rose, kombinasi DM Sans–Lora, Slide-Based Presentation Layout, Elegant Presentation Components, Soft Editorial Refinement, Editorial Visual Storytelling, dan Subtle Cinematic Interaction.

### D. No Fabricated Information

Jangan mengarang:
- Identitas perusahaan atau institusi.
- Logo.
- Data proyek.
- Konten laporan.
- Informasi kegiatan.
- Aset dokumentasi.
- Detail implementasi yang belum diketahui.

Jika suatu detail belum dapat ditentukan, tandai sebagai `TBD` atau berikan rekomendasi yang jelas statusnya sebagai usulan.

---

# 17. EXECUTION INSTRUCTIONS

Lakukan pekerjaan dengan urutan berikut.

### STEP 1 — Analyze Requirements

Pelajari seluruh instruksi dan keputusan desain yang diberikan dalam master prompt ini.

Identifikasi:
- Identitas visual.
- Aturan warna.
- Aturan tipografi.
- Struktur layout.
- Komponen.
- Efek visual.
- Interaksi.
- Kebutuhan responsivitas.

Jangan mengubah spesifikasi utama yang sudah ditentukan.

### STEP 2 — Develop Design Specifications

Kembangkan setiap kategori menjadi pedoman desain yang lengkap dan terukur.

Pastikan setiap spesifikasi saling berhubungan dan konsisten.

### STEP 3 — Establish Design Tokens

Buat token yang dapat digunakan sebagai acuan desain dan implementasi frontend.

### STEP 4 — Build Component Guidelines

Dokumentasikan komponen beserta visual, dimensi, fungsi, variasi, dan interaction states.

### STEP 5 — Validate Consistency

Periksa kembali seluruh isi dokumen.

Pastikan:
- Tidak ada warna yang bertentangan.
- Tidak ada font yang tidak sesuai.
- Tidak ada ukuran yang tidak konsisten.
- Tidak ada aturan komponen yang saling bertentangan.
- Semua sistem sesuai dengan Design Direction.
- Layout tetap mengutamakan pengalaman presentasi digital.

### STEP 6 — Generate DESIGN_SYSTEM.md

Buat file:

`DESIGN_SYSTEM.md`

Simpan di root direktori proyek apabila direktori proyek tersedia.

Jika direktori proyek belum ditentukan, buat file pada direktori kerja yang sedang digunakan.

### STEP 7 — Final Verification

Setelah file dibuat:
1. Pastikan file benar-benar berhasil dibuat.
2. Periksa kelengkapan seluruh bagian.
3. Pastikan format Markdown valid dan rapi.
4. Pastikan tidak ada bagian utama yang terlewat.
5. Laporkan lokasi file yang dibuat.
6. Berikan ringkasan isi dokumen.
7. Sebutkan jika masih terdapat spesifikasi yang berstatus TBD.

---

# 18. FINAL INSTRUCTION

Ingat bahwa tugas Anda adalah membangun **DESIGN SYSTEM, bukan mendesain atau mengembangkan website secara langsung.**

Hasil akhir harus menjadi dokumentasi desain yang matang, detail, konsisten, dan profesional.

Dokumen ini nantinya akan menjadi landasan untuk tahap perencanaan website melalui dokumen terpisah bernama `PLAN.md`, kemudian menjadi pedoman visual dan teknis ketika proses desain serta implementasi website dilakukan.

Jangan mengerjakan PLAN.md sekarang.

Jangan melakukan coding.

Jangan mengubah arah visual yang telah ditetapkan.

**Prioritaskan kualitas dokumentasi, ketepatan spesifikasi, konsistensi desain, dan kesiapan implementasi.**
