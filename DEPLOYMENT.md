# DEPLOYMENT.md - Panduan Menjalankan di Laragon & Deployment Shared Hosting (`.sch.id`)

**Lingkungan Lokal:** Laragon Windows (Apache 2.4.68, PHP 8.3.33, MySQL 8.4.3, Node v24.21.0, Mailpit)  
**Lingkungan Produksi Target:** Shared Hosting cPanel (`.sch.id`) atau VPS Linux

---

## 1. Menjalankan Aplikasi Secara Lokal di Laragon

### 1.1. URL Akses di Laragon
1. Jalankan **Laragon** dan klik **Start All** (pastikan Apache dan MySQL aktif).
2. Jika baru pertama kali menjalankan setelah instalasi Laravel, klik kanan tray Laragon -> **Apache** -> **Reload** agar Laragon memperbarui Virtual Host untuk folder `public/`.
3. Akses website melalui browser:
   - **Virtual Host (Disarankan):** `http://website-madrasah.test`
   - **Panel Admin CMS:** `http://website-madrasah.test/admin/login`
   - *(Alternatif subdirektori: `http://localhost/website-madrasah/public/` atau `http://localhost/website-madrasah/` yang otomatis diteruskan oleh `.htaccess` root ke `public/`).*

### 1.2. Akun Admin Default Hasil Seeder
Seluruh akun berikut sudah terpasang di database `db_madrasah_alhikmah` dengan password ter-hash bcrypt (`AdminMadrasah2026!`):

| Role | Email Login | Password Default | Hak Akses |
| :--- | :--- | :--- | :--- |
| **Super Admin** | `admin@madrasahalhikmah.sch.id` | `AdminMadrasah2026!` | Akses penuh ke seluruh 15 modul CMS & manajemen user |
| **Admin Humas** | `humas@madrasahalhikmah.sch.id` | `AdminMadrasah2026!` | Kelola Berita, Kategori, Pengumuman, Agenda, Guru, Program, Galeri, Dokumen, Media, Pesan Kontak |
| **Panitia PPDB** | `ppdb@madrasahalhikmah.sch.id` | `AdminMadrasah2026!` | Kelola gelombang PPDB, verifikasi berkas privat, ubah status seleksi, & Export CSV |

> **Penting:** Segera ubah kata sandi default tersebut melalui menu **Manajemen Admin** sebelum aplikasi dipublikasikan ke internet.

### 1.3. Perintah Pengembangan Lokal (Opsional saat mengedit CSS/JS)
Aset CSS dan JS sudah di-build ke `public/build/` sehingga langsung berjalan tanpa terminal tambahan. Jika Anda mengubah file Blade atau CSS/JS di kemudian hari:
```powershell
npm run dev    # Mode hot-reload saat pengembangan
npm run build  # Build ulang aset produksi setelah selesai edit
```

### 1.4. Menjalankan Pengujian Otomatis
Database pengujian terpisah (`db_madrasah_alhikmah_test`) sudah dikonfigurasi pada `phpunit.xml`:
```powershell
php artisan test
```

---

## 2. Panduan Deployment ke Shared Hosting cPanel (Domain `.sch.id`)

> **Catatan:** Jangan jalankan upload atau ubah DNS sebelum persetujuan final. Gunakan panduan ini saat Anda siap mempublikasikan ke server `.sch.id`.

### 2.1. Persiapan Paket Build Lokal
1. Jalankan build frontend akhir:
   ```powershell
   npm run build
   ```
2. Optimalkan autoloader PHP produksi (opsional jika upload `vendor/` langsung dari lokal):
   ```powershell
   composer install --optimize-autoloader --no-dev
   ```
3. Pastikan folder `_stitch_reference/` dan `.git/` **tidak** ikut diunggah ke server produksi untuk menghemat ruang disk.

### 2.2. Struktur Folder di Shared Hosting cPanel (Metode Aman)
1. Masuk ke **File Manager** cPanel.
2. Buat folder baru di luar `public_html`, misalnya: `/home/<user_cpanel>/madrasah-core/`.
3. Unggah seluruh isi proyek Laravel **kecuali** isi folder `public/` ke `/home/<user_cpanel>/madrasah-core/`.
4. Unggah seluruh isi folder `public/` (termasuk `index.php`, `.htaccess`, `build/`, `images/`) ke `/home/<user_cpanel>/public_html/` (atau folder subdomain jika memakai subdomain).
5. Edit `/home/<user_cpanel>/public_html/index.php` pada baris autoload & bootstrap agar mengarah ke `madrasah-core`:
   ```php
   require __DIR__.'/../madrasah-core/vendor/autoload.php';
   $app = require_once __DIR__.'/../madrasah-core/bootstrap/app.php';
   ```
6. Buat symlink storage publik (via Terminal cPanel atau cron 1x):
   ```bash
   ln -s /home/<user_cpanel>/madrasah-core/storage/app/public /home/<user_cpanel>/public_html/storage
   ```
   Dengan struktur ini, `storage/app/private/ppdb/` (berkas KK, Akta, Rapor calon siswa) tetap berada di luar `public_html` dan 100% terlindungi dari akses URL langsung.

### 2.3. Konfigurasi Database, PHP, & `.env` di cPanel
1. Pada **Select PHP Version**, pilih **PHP 8.3** (atau 8.2+) dan pastikan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`, `dom`, `xml`, `zip` aktif.
2. Buat database MySQL dan user di menu **MySQL Databases** cPanel, lalu impor dump dari `db_madrasah_alhikmah` atau jalankan `php artisan migrate --force --seed`.
3. Perbarui `.env` di `/home/<user_cpanel>/madrasah-core/.env`:
   ```ini
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://namamadrasah.sch.id

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=<nama_db_cpanel>
   DB_USERNAME=<user_db_cpanel>
   DB_PASSWORD=<password_db_cpanel>

   MAIL_MAILER=smtp
   MAIL_HOST=mail.namamadrasah.sch.id
   MAIL_PORT=465
   MAIL_SCHEME=smtps
   MAIL_USERNAME=no-reply@namamadrasah.sch.id
   MAIL_PASSWORD=<password_email>
   ```
4. Aktifkan SSL/HTTPS melalui **AutoSSL** di cPanel, lalu jalankan cache optimasi Laravel:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

---

## 3. Demo Online Cepat dari Laragon Menggunakan Ngrok

Untuk membagikan website secara online sementara langsung dari Laragon (tanpa membeli domain/hosting terlebih dahulu):

1. `bootstrap/app.php` sudah dikonfigurasi dengan `$middleware->trustProxies(at: '*')` agar semua asset CSS/JS, gambar, form, dan login Admin CMS otomatis menggunakan HTTPS dan host ngrok tanpa mixed-content.
2. Pastikan Laragon aktif (**Apache** & **MySQL** berjalan, virtual host `website-madrasah.test` tersedia).
3. Daftar akun gratis di https://dashboard.ngrok.com/signup lalu salin authtoken di https://dashboard.ngrok.com/get-started/your-authtoken.
4. Jalankan file `start-ngrok.bat` di root project (klik dua kali), atau jalankan manual lewat terminal:
   ```bat
   ngrok config add-authtoken <TOKEN_ANDA>
   ngrok http 127.0.0.1:80 --host-header=website-madrasah.test
   ```
5. Bagikan URL `https://xxxx.ngrok-free.app` yang muncul pada baris **Forwarding**. Selama komputer dan jendela ngrok aktif, website dapat diakses dari perangkat lain.

---

## 4. Deploy Online Gratis: Render.com (Docker PHP 8.3) + Supabase (PostgreSQL)

Project ini sudah dilengkapi seluruh file produksi untuk deploy gratis tanpa membeli domain/hosting:
- `Dockerfile` & `.dockerignore` (Multi-stage build: Node 22 untuk Vite + PHP 8.3 Apache dengan ekstensi `pdo_pgsql`, `gd`, `zip`, `intl`, `opcache`)
- `docker/apache-vhost.conf` & `docker/entrypoint.sh` (Otomatis bind `$PORT` Render, `storage:link`, `migrate --force`, `db:seed --force` saat DB kosong, dan cache produksi)
- `render.yaml` (Blueprint Render.com region Singapore dengan konfigurasi Session Pooler Supabase)

### Langkah Deploy:
1. **Push project ke GitHub** (pastikan `.env` tidak ikut ter-commit — sudah otomatis diabaikan oleh `.gitignore`):
   ```bash
   git init
   git add .
   git commit -m "Siap deploy Render + Supabase"
   git branch -M main
   git remote add origin https://github.com/<USERNAME>/<REPO_ANDA>.git
   git push -u origin main
   ```
2. **Buat layanan di Render.com:**
   - Login ke https://dashboard.render.com menggunakan GitHub.
   - Klik **New + → Blueprint** (direkomendasikan karena membaca `render.yaml` otomatis) lalu pilih repository Anda.
   - *(Atau manual: **New + → Web Service** → pilih repo → Runtime **Docker** → Plan **Free** → Region **Singapore**.)*
3. **Isi 3 Environment Variable rahasia** yang diminta Render (`sync: false`):
   - `APP_KEY`: buat baru dengan `php artisan key:generate --show` (format `base64:...`)
   - `APP_URL`: isi URL Render Anda, mis. `https://website-madrasah-alhikmah.onrender.com`
   - `DB_PASSWORD`: isi password database Supabase Anda
4. Klik **Apply / Deploy**. Saat container menyala pertama kali, `entrypoint.sh` otomatis menjalankan `migrate --force` dan `db:seed --force` ke PostgreSQL Supabase.
5. Buka URL `https://<nama-service>.onrender.com` (halaman publik) dan `/admin/login` (Admin CMS).

> **Catatan Free Tier Render:**
> - Container akan *sleep* setelah 15 menit tidak ada trafik (bangun kembali ±30–50 detik saat pertama dibuka).
> - Database di Supabase bersifat **permanen**, sedangkan file baru yang diunggah lewat Admin CMS pada container Free bersifat sementara (*ephemeral*) saat redeploy/restart. Untuk upload file permanen, aktifkan bucket **Supabase Storage (S3)** dan tambahkan paket `league/flysystem-aws-s3-v3`.
