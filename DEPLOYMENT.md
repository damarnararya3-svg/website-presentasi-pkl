# Deployment IndoApps-Presentasi

Dokumen ini menjelaskan hosting yang dipilih, alasannya, konfigurasi yang sudah
disiapkan di repository, dan langkah yang masih memerlukan akses akun hosting.

Status: **persiapan selesai dan teruji lokal; deployment menunggu akun hosting.**
Website belum online sampai langkah Bagian 5 dijalankan.

---

## 1. Keputusan hosting

| Item | Nilai |
|---|---|
| Layanan | **alwaysdata** (https://www.alwaysdata.com) |
| Paket | **Free** — €0/bulan, tanpa iklan, "available for life" |
| Alamat | `https://<nama-akun>.alwaysdata.net` (subdomain gratis) |
| SSL | Let's Encrypt otomatis, termasuk redirect HTTP → HTTPS |
| Database | Tidak dipakai |
| Tidur otomatis | Tidak ada. Situs PHP dilayani Apache + FastCGI per request |

### Mengapa alwaysdata Free

1. **PHP 8.2–8.6** tersedia dan bisa dipilih per site — cocok dengan
   `composer.json` (`php: ^8.2`, Laravel 12).
2. **Composer sudah terpasang** di server (`composer install` langsung jalan).
3. **SSH/SFTP tersedia di semua paket**, termasuk Free — perlu untuk `git pull`
   dan `composer install`.
4. **Document root bisa diarahkan ke `public/`** lewat panel, sesuai kebutuhan
   Laravel. Tidak perlu memindahkan `index.php` atau mengubah struktur proyek.
5. **Apache + `.htaccess`** — `public/.htaccess` bawaan Laravel langsung dipakai.
6. **Tidak ada sleep / scale-to-zero / suspend otomatis.** Proses situs memang
   berhenti setelah idle (default 30 menit), tetapi request berikutnya langsung
   dilayani; tidak ada cold start seperti PaaS. Nilai idle time bisa diubah ke
   `0` agar proses tidak pernah berhenti.
7. **Gratis tanpa kartu kredit**, dan bisa upgrade ke paket Plus tanpa pindah
   provider jika suatu saat butuh resource lebih besar.

### Batas paket Free (dan kecukupannya)

| Batas | Nilai | Kebutuhan proyek |
|---|---|---|
| Disk SSD | 1 GB | ± 60 MB (vendor produksi + gambar 5,7 MB + build 122 KB) |
| RAM | 256 MB | Satu request Laravel hanya puluhan MB |
| CPU | ¼ | Situs presentasi statis, trafik rendah |
| Site | 1 | Hanya satu situs |
| Backup | 3 hari | Cukup; sumber utama tetap GitHub |

Jika batas ini terasa sempit, **alwaysdata Plus** (mulai €5/bulan di luar pajak,
disk 50 GB, RAM 1 GB) memakai panel dan alur deploy yang sama — cukup ganti paket.

### Opsi yang diperiksa dan tidak dipilih

| Opsi | Alasan tidak dipilih |
|---|---|
| **Render Free** | Web service gratis berhenti saat tidak ada pengunjung — dilarang pada brief. |
| **Vercel** | Tidak punya runtime PHP native; bukan pilihan yang benar untuk Laravel. |
| **Oracle Cloud Always Free** | VM gratis, tetapi Oracle menyatakan instance Always Free yang idle **dapat direbut kembali** (CPU < 20%, network < 20%, memory < 20% selama 7 hari), plus butuh kartu kredit dan sering kena "out of host capacity". Tidak cocok untuk jaminan 24/7. |
| **Koyeb** | Free tier sudah tidak ada; paket Pro mulai $29/bulan. |
| **Hostinger Premium** | Layak dan murah pada promo ($2.99/bulan untuk kontrak 48 bulan, total $143.52; perpanjangan $10.99/bulan), tetapi document root default adalah `public_html`, bukan `public/`, sehingga butuh penyesuaian tambahan. Dijadikan cadangan berbayar, bukan pilihan utama. |
| Hosting gratis tanpa SSH/Composer | Tidak memenuhi syarat deployment Laravel (Composer, build aset, konfigurasi PHP). |

Sumber yang diperiksa (14 Desember 2026):
`alwaysdata.com/en/offers/`, `help.alwaysdata.com` (PHP, packages, SSH, limits,
idle time, SSL, add-a-site), `koyeb.com/pricing`, `hostinger.com/web-hosting`, dan
dokumentasi Always Free Oracle Cloud.

---

## 2. Hasil audit proyek

| Aspek | Kondisi aktual |
|---|---|
| Framework | Laravel 12 (`laravel/framework ^12.0`) |
| PHP | `^8.2`; lokal PHP 8.2.12 |
| Database | **Tidak dipakai.** Tidak ada query, model, migrasi, atau seeder yang dijalankan aplikasi |
| Session / cache / queue | `file` / `file` / `sync` — tidak butuh layanan eksternal |
| Frontend | Vite 7 + Tailwind CSS 4; output `public/build` (122 KB) |
| Gambar & font | `public/images` 5,7 MB, `public/fonts` 0,1 MB — semua path relatif |
| `.env` | Sudah di-`.gitignore`, tidak pernah masuk repository |
| APP_KEY | Hanya ada di `.env` lokal; tidak ada di repository |
| Document root | Harus `public/`, bukan root proyek |
| Route | 4 route web, tanpa auth/CSRF form, tanpa API |
| Ekstensi PHP | Cukup ekstensi standar Laravel (mbstring, openssl, pdo, tokenizer, xml, ctype, fileinfo, curl) — tersedia di alwaysdata |

Uji produksi lokal (`APP_ENV=production`, `APP_DEBUG=false`, config/route/view
cache aktif) berhasil:

- `/`, `/?slide=6`, `/?slide=4&detail=struktur-organisasi`,
  `/profil-perusahaan/struktur-organisasi`, `/perjalanan-pkl/juli`,
  `/sistem-visual` → HTTP 200.
- 23 gambar, CSS, JS, dan 2 font → HTTP 200.
- Route tidak dikenal → 404; `?slide=999` → redirect ke slide 1.
- Tidak ada `Whoops`, `SQLSTATE`, atau `Vite manifest not found`.

---

## 3. Yang sudah disiapkan di repository

| File | Fungsi |
|---|---|
| `.env.production.example` | Template environment produksi tanpa kunci rahasia. `APP_DEBUG=false`, cache/session `file`, SSL cookie aktif |
| `deploy/alwaysdata/deploy.sh` | Skrip deploy/update di server: `git reset --hard origin/main`, `composer install --no-dev`, buat `.env` + `APP_KEY` bila belum ada, lalu `artisan optimize` |
| `.gitignore` | `/public/build` tidak lagi diabaikan agar aset hasil build ikut ter-deploy tanpa Node.js di server |
| `public/build/*` | Hasil build Vite terbaru (CSS 101,16 KB; JS 20,36 KB) |

Tidak ada perubahan pada desain, konten, route, atau komponen aplikasi.

---

## 4. Environment produksi

Nilai penting di `.env` server (dibuat otomatis oleh skrip dari template):

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://<akun>.alwaysdata.net
APP_KEY=            # diisi `php artisan key:generate` di server
LOG_LEVEL=error
SESSION_DRIVER=file
SESSION_SECURE_COOKIE=true
CACHE_STORE=file
QUEUE_CONNECTION=sync
DB_CONNECTION=sqlite   # tidak pernah dibuka karena tidak ada query
```

`APP_KEY` produksi **dibuat baru di server** dan tidak pernah dikirim ke GitHub.
Jangan menyalin `APP_KEY` lokal ke server.

---

## 5. Langkah yang memerlukan akun Anda

Saya tidak bisa mendaftar, memverifikasi email, atau membuat site di akun Anda.
Ikuti langkah ini, lalu beri tahu saya nama akunnya.

### 5.1 Buat akun

1. Buka https://www.alwaysdata.com/en/register/?p=2012
2. Daftar dengan email Anda (atau Google/Apple), setujui privacy policy.
3. Verifikasi email bila diminta.
4. Catat **nama akun** yang dipilih (mis. `indoapps`). Alamat situs nanti:
   `https://indoapps.alwaysdata.net`.

### 5.2 Buat user SSH

1. Masuk ke https://admin.alwaysdata.com
2. **Remote access → SSH/SFTP → Add**.
3. Isi nama user dan password kuat (atau tambahkan public key).
4. Catat host: `ssh-<nama-akun>.alwaysdata.net`, port `22`.

### 5.3 Pilih cara deploy

**Cara A — saya yang deploy (disarankan).**
Saya buatkan pasangan kunci SSH lokal; Anda menempelkan **public key** ke user
SSH di panel (Remote access → SSH/SFTP → kunci). Private key tidak pernah
dikirim ke mana pun. Setelah itu saya jalankan seluruh proses dan verifikasi.
Yang perlu Anda kirim ke saya: nama akun dan username SSH — **bukan password**.

**Cara B — Anda jalankan sendiri.**
Ikuti perintah di 5.4; tempelkan output jika ada error.

### 5.4 Perintah di server (setelah 5.1–5.3)

```bash
ssh <user>@ssh-<akun>.alwaysdata.net
mkdir -p ~/www
cd ~/www
git clone https://github.com/damarnararya3-svg/website-presentasi-pkl.git indoapps
cd indoapps
APP_URL="https://<akun>.alwaysdata.net" bash deploy/alwaysdata/deploy.sh
```

Skrip akan berhenti dengan pesan bila `.env` baru dibuat; jalankan sekali lagi
tanpa `APP_URL` bila perlu. Hasil akhir yang diharapkan:

```
Selesai. Cek: Laravel Framework 12.x
```

### 5.5 Buat site di panel

**Web → Sites → Add a site**

| Field | Nilai |
|---|---|
| Addresses | `<akun>.alwaysdata.net` |
| Type | **PHP** |
| Root directory | `/home/<akun>/www/indoapps/public` |
| PHP version | 8.3 (8.2–8.6 semuanya didukung) |
| SSL | Aktifkan HTTPS dan redirect HTTP → HTTPS |
| Advanced → Idle time | `0` (jangan berhenti karena idle) |

Simpan. Tunggu sertifikat Let's Encrypt terbit (biasanya beberapa menit).

### 5.6 Verifikasi

```bash
curl -I https://<akun>.alwaysdata.net
curl -I https://<akun>.alwaysdata.net/build/assets/app-Ck6HKKqK.css
```

Yang diharapkan: `HTTP/2 200` dan `content-type: text/html` / `text/css`.
Lalu buka di browser dan periksa:

- [ ] Slide 1 tampil, font dan warna benar.
- [ ] Sidebar 12 slide bisa diklik; URL berubah (`?slide=…`).
- [ ] Slide 4: detail Struktur Organisasi terbuka; tombol "Baca selengkapnya"
      bekerja per card.
- [ ] Slide 5: detail bulan terbuka.
- [ ] Lightbox gambar bekerja.
- [ ] Tidak ada error 500 dan tidak ada aset 404 di tab Network.
- [ ] `APP_DEBUG` tetap `false` (halaman error tidak menampilkan stack trace).

---

## 6. Cara update setelah ada perubahan kode

Di komputer lokal:

```powershell
npm run build
php artisan test
git add -A
git commit -m "perubahan ..."
git push origin main
```

Di server:

```bash
ssh <user>@ssh-<akun>.alwaysdata.net
bash ~/www/indoapps/deploy/alwaysdata/deploy.sh
```

`public/build` ikut ter-commit, jadi server tidak perlu Node.js. Jika lupa
`npm run build` sebelum push, CSS/JS di server akan tetap versi lama — selalu
build dulu.

---

## 7. Troubleshooting

| Gejala | Penyebab umum | Tindakan |
|---|---|---|
| HTTP 500 | `.env` belum ada / `APP_KEY` kosong / izin `storage` | Cek `storage/logs/laravel.log`, jalankan `php artisan key:generate`, `chmod -R u+rwX storage bootstrap/cache` |
| Halaman tanpa CSS | `public/build` tidak ter-upload | `npm run build`, commit, deploy ulang |
| `Vite manifest not found` | Sama seperti di atas | Pastikan `public/build/manifest.json` ada di server |
| 403/404 di root | Root site masih mengarah ke folder proyek | Ubah root site ke `.../indoapps/public` |
| Error hanya di HTTPS | Cookie `secure` + mixed content | Semua aset memakai path relatif; pastikan `APP_URL` memakai `https://` |
| Situs lambat pertama kali | Proses situs baru start | Normal; set idle time `0` bila ingin selalu siap |

---

## 8. Keamanan

- `.env` dan `.env.production` tidak pernah di-commit; hanya
  `.env.production.example` yang berisi placeholder.
- `APP_KEY`, password SSH, dan kredensial tidak ditulis di dokumen ini.
- `APP_DEBUG=false` dan `LOG_LEVEL=error` di produksi.
- Tidak ada file sensitif di `public/`.
- Tidak ada database, sehingga tidak ada kredensial database yang perlu dijaga.
- HTTPS aktif dengan redirect paksa.
