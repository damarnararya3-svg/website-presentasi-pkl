# Deployment IndoApps-Presentasi

Dokumen ini menjelaskan hosting yang dipilih, alasannya, konfigurasi yang sudah
disiapkan di repository, dan cara mengelola situs setelah online.

Status: **online dan terverifikasi.**
URL: **https://website-laporan.alwaysdata.net**
Dideploy: 14 Desember 2026, akun alwaysdata `website-laporan`.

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
| `public/.htaccess` | Tambahan aturan redirect HTTP → HTTPS (dengan guard `X-Forwarded-Proto` agar tidak loop) |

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

## 5. Kondisi server saat ini

| Item | Nilai |
|---|---|
| Akun | `website-laporan` |
| SSH | `ssh-website-laporan.alwaysdata.net`, user `website-laporan` |
| PHP | 8.5.13 (CLI dan CGI), Composer 2.11.3 |
| Lokasi proyek | `/home/website-laporan/indoapps` |
| Document root | `/home/website-laporan/www` → symlink ke `/home/website-laporan/indoapps/public` |
| Situs | `website-laporan.alwaysdata.net`, tipe PHP |
| HTTPS | Aktif; HTTP dialihkan 301 ke HTTPS oleh `public/.htaccess` |
| `.env` | Dibuat di server; `APP_KEY` dibuat di server, tidak ada di repository |
| Cache | config, route, view, dan events ter-cache (`artisan optimize`) |
| Disk terpakai | 65 MB dari 1 GB |

Symlink dipakai agar document root bawaan panel (`~/www`) tidak perlu diubah
manual dan `index.php` tidak dipindah. Folder `~/www-default` adalah halaman
default alwaysdata yang lama; tidak dipakai dan boleh dihapus.

Idle time situs memakai nilai default (proses FastCGI berhenti setelah beberapa
menit tanpa request dan otomatis hidup lagi pada request berikutnya, tanpa cold
start berarti). Bila ingin proses tidak pernah berhenti, ubah
**Web → Sites → site → Advanced → Idle time** menjadi `0`.

### 5.1 Instalasi ulang dari nol (bila suatu saat perlu)

```bash
ssh <user>@ssh-<akun>.alwaysdata.net
git clone https://github.com/damarnararya3-svg/website-presentasi-pkl.git ~/indoapps
APP_URL="https://<akun>.alwaysdata.net" bash ~/indoapps/deploy/alwaysdata/deploy.sh
# arahkan document root ke public: ganti ~/www dengan symlink
mv ~/www ~/www-default && ln -s ~/indoapps/public ~/www
```

Di panel **Web → Sites → Add a site**: alamat `<akun>.alwaysdata.net`, tipe
**PHP**, root `/home/<akun>/www`, PHP 8.3 atau lebih baru, HTTPS aktif.

### 5.2 Verifikasi yang sudah dijalankan

- `/`, `/?slide=6`, `/?slide=4&detail=struktur-organisasi`,
  `/profil-perusahaan/struktur-organisasi`, `/perjalanan-pkl/juli`,
  `/sistem-visual` → HTTP 200.
- 12 slide panel, 23 gambar + CSS/JS/2 font → HTTP 200.
- Route tidak dikenal → 404; `?slide=999` → redirect ke `?slide=1`.
- Headless Chrome: tanpa error console, tanpa request gagal, font termuat,
  navigasi 1 → 7 berfungsi, expand/collapse deskripsi bekerja, drawer mobile
  selebar 300 px pada viewport 390 px, tanpa overflow horizontal.
- Halaman error tidak menampilkan stack trace (`APP_DEBUG=false`).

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
ssh website-laporan@ssh-website-laporan.alwaysdata.net
bash ~/indoapps/deploy/alwaysdata/deploy.sh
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
