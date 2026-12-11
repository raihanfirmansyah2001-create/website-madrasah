# ANALYSIS.md - Analisis Arsitektur Website & CMS Madrasah Al-Hikmah

**Tanggal Analisis:** 11 Desember 2026  
**Lokasi Workspace:** `c:\laragon\www\website-madrasah`  
**Status Proyek:** Ekspor Statis Google Stitch (Pra-Implementasi)  
**Dokumen Acuan:** `madrasah_al_hikmah_design_system.md` & 24 Halaman `*/code.html`

---

## 1. Ringkasan Eksekutif

Workspace `website-madrasah` berisi hasil ekspor prototipe frontend statis dari Google Stitch untuk portal resmi dan sistem CMS **Madrasah Al-Hikmah** (*"Berilmu, Berakhlak, Berprestasi"*). Secara visual, desain seluruh halaman sudah sangat matang, konsisten secara tipografi dan warna, serta mengikuti prinsip **Modern Institutional Glassmorphism**.

Namun dari sisi rekayasa perangkat lunak, seluruh proyek saat ini masih berupa **24 file HTML statis terpisah** yang bergantung pada CDN eksternal (Tailwind Play CDN, Google Fonts, Google Material Symbols, dan gambar dari `lh3.googleusercontent.com/aida/...`), tanpa sistem build, tanpa template bersama, tanpa backend/database, serta memiliki tautan antar-halaman yang belum terhubung ke path aktual folder ekspor.

---

## 2. Struktur Folder dan File Project

Root workspace memiliki total **25 file** yang terdiri atas **1 dokumen design system** dan **24 direktori halaman** (masing-masing berisi 1 file `code.html`).

```text
c:\laragon\www\website-madrasah\
├── madrasah_al_hikmah_design_system.md   (8.617 B, 214 baris)
├── admin_dashboard\code.html             (17.687 B, 259 baris)
├── admin_kelola_galeri\code.html         (11.151 B, 171 baris)
├── admin_kelola_guru\code.html           (10.633 B, 182 baris)
├── admin_kelola_ppdb\code.html           (10.607 B, 183 baris)
├── admin_login\code.html                 (8.128 B, 157 baris)
├── admin_pengaturan_website\code.html    (10.428 B, 174 baris)
├── admin_tambah_edit_berita\code.html    (10.813 B, 179 baris)
├── admin_tambah_edit_pengumuman\code.html(10.277 B, 174 baris)
├── agenda_kegiatan\code.html             (12.204 B, 206 baris)
├── beranda_madrasah_al_hikmah\code.html  (66.610 B, 876 baris)
├── berita_dan_artikel\code.html          (14.654 B, 226 baris)
├── detail_berita\code.html               (10.927 B, 185 baris)
├── fasilitas_madrasah\code.html          (13.010 B, 202 baris)
├── galeri_foto\code.html                 (14.163 B, 200 baris)
├── galeri_video\code.html                (13.932 B, 223 baris)
├── guru_tenaga_kependidikan\code.html    (15.365 B, 226 baris)
├── kontak_dan_lokasi\code.html           (12.844 B, 215 baris)
├── pengumuman\code.html                  (12.581 B, 209 baris)
├── ppdb_online\code.html                 (14.095 B, 224 baris)
├── profil_madrasah\code.html             (15.565 B, 241 baris)
├── program_akademik\code.html            (13.127 B, 201 baris)
├── sejarah_madrasah\code.html            (12.781 B, 208 baris)
├── struktur_organisasi\code.html         (13.160 B, 215 baris)
└── visi_dan_misi\code.html               (13.075 B, 213 baris)
```

---

## 3. Identifikasi Teknologi yang Digunakan

Berdasarkan pemeriksaan langsung terhadap isi seluruh file HTML:

| Aspek Teknologi | Status Saat Ini | Detail Observasi |
| :--- | :--- | :--- |
| **Markup** | HTML5 Statis | Seluruh 24 halaman adalah dokumen HTML5 murni dengan `lang="id"`. |
| **CSS Framework** | Tailwind CSS Play CDN | Menggunakan `<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>` di setiap file HTML. |
| **Konfigurasi Tailwind** | Inline Script (`#tailwind-config`) | Blok `globalThis.tailwind.config` (±103 baris) diduplikasi identik pada ke-24 file HTML. Juga terdapat `if (typeof module !== 'undefined') module.exports = ...` sebagai boilerplate ekspor. |
| **JavaScript** | Vanilla JS Minimal | Hanya ditemukan 49 baris `<script>` di `beranda_madrasah_al_hikmah/code.html` (baris 825-873) untuk toggle mobile drawer, toggle search bar, dan filter kategori galeri. 23 file lainnya tidak memiliki JS interaktif sama sekali. |
| **React / Next.js / Vite / Vue** | **Tidak Digunakan** | Tidak ada file `.jsx`, `.tsx`, `vite.config.*`, `next.config.*`, atau `package.json`. |
| **Backend / PHP** | **Belum Ada** | Tidak ada file `.php`, `composer.json`, routing, maupun koneksi database. |

---

## 4. Identifikasi Seluruh Halaman Website yang Sudah Dibuat (24 Halaman)

### 4.1. Portal Publik (16 Halaman)

| No | Folder (`*/code.html`) | Judul `<title>` | Konten & Fitur Utama |
| :-: | :--- | :--- | :--- |
| 1 | `beranda_madrasah_al_hikmah` | Beranda - Madrasah Al-Hikmah \| Berilmu, Berakhlak, Berprestasi | Sticky header + dropdown Akademik + Search bar + Mobile drawer, Hero + badge Terakreditasi A (Unggul), 4 kartu keunggulan, section Tentang Madrasah + 4 statistik (`25+`, `1.200+`, `50+`, `100%`), 6 kartu program akademik, 3 kartu pengumuman, 3 kartu berita, 6 item galeri foto + filter interaktif, banner CTA PPDB, Footer 4 kolom. |
| 2 | `profil_madrasah` | Profil Madrasah - Madrasah Al-Hikmah | Banner + breadcrumb, Sambutan Kepala Madrasah (`Drs. H. Ahmad Fauzi, M.Pd.I`), grid 6 kartu Identitas Resmi (NSM/NPSN `121234040018 / 20409812`, Akreditasi A BAN-S/M, Kurikulum Merdeka & Tahfidz Terpadu, Berdiri 2001, Yayasan Pendidikan Islam Al-Hikmah, Alamat Sleman DIY). |
| 3 | `visi_dan_misi` | Visi dan Misi - Madrasah Al-Hikmah | Banner "Visi, Misi, dan Nilai Inti", kartu banner Visi berlatar gradient navy-royal, grid 4 kartu Misi Madrasah. |
| 4 | `sejarah_madrasah` | Sejarah Madrasah - Madrasah Al-Hikmah | Banner, foto gedung kampus, 4 kartu milestone linimasa sejarah (`2001`, `2010`, `2018`, `2026`). |
| 5 | `struktur_organisasi` | Struktur Organisasi - Madrasah Al-Hikmah | Banner periode 2025-2029, bagan hirarki 3 level (Pembina Yayasan & Komite Madrasah, Kepala Madrasah, serta 4 Wakamad/Kepala TU). |
| 6 | `fasilitas_madrasah` | Fasilitas Madrasah - Madrasah Al-Hikmah | Banner, grid 2x2 kartu fasilitas berfoto (Lab Komputer & Sains Terpadu, Masjid Kampus & Pusat Tahfidz, Perpustakaan Digital & Ruang Baca, Ruang Kelas Ber-AC & Taman Asri). |
| 7 | `program_akademik` | Program Akademik - Madrasah Al-Hikmah | Banner, grid 6 kartu program unggulan (Tahfidz Al-Qur'an, PAI, Sains dan Teknologi, Bahasa Arab dan Inggris, Literasi dan Numerasi, Bakat & Minat / 12 Ekstrakurikuler). |
| 8 | `guru_tenaga_kependidikan` | Guru & Tenaga Kependidikan - Madrasah Al-Hikmah | Banner (50+ pendidik), grid 6 kartu profil pendidik dengan foto bulat, nama, jabatan, dan bidang spesialisasi. |
| 9 | `berita_dan_artikel` | Berita dan Artikel - Madrasah Al-Hikmah | Banner + input pencarian berita (`<input type="search">`), grid 3 kartu berita dengan badge kategori, tanggal, dan tautan baca. |
| 10 | `detail_berita` | Detail Berita - Madrasah Al-Hikmah | Tautan kembali ke daftar berita, meta kategori + tanggal + penulis (`Tim Humas Madrasah`), judul H1, foto utama artikel, dan 3 paragraf isi berita. |
| 11 | `pengumuman` | Pengumuman - Madrasah Al-Hikmah | Banner, daftar vertikal 3 kartu pengumuman (PPDB Gelombang I dengan tombol Daftar, Jadwal PAS status Edaran Aktif, Munaqosyah Tahfidz status Arsip). |
| 12 | `agenda_kegiatan` | Agenda Kegiatan - Madrasah Al-Hikmah | Banner, daftar vertikal 3 kartu agenda (Desember 2026 - Januari 2027) dengan badge kotak tanggal (`15 Des`, `19 Des`, `04 Jan`), waktu, dan tempat. |
| 13 | `galeri_foto` | Galeri Foto - Madrasah Al-Hikmah | Banner + tombol ke Galeri Video, grid 6 `<figure>` dokumentasi foto dengan caption. |
| 14 | `galeri_video` | Galeri Video - Madrasah Al-Hikmah | Banner + tombol ke Galeri Foto, grid 3 kartu thumbnail video dengan overlay tombol play dan label durasi (`04:32`, `06:15`, `03:48`). |
| 15 | `ppdb_online` | PPDB Online - Madrasah Al-Hikmah | Layout 2 kolom: badge TA 2026/2027 + 4 langkah Alur Pendaftaran di kiri; Formulir Pendaftaran Siswa Baru (7 field input) di kanan. |
| 16 | `kontak_dan_lokasi` | Kontak dan Lokasi - Madrasah Al-Hikmah | Layout 2 kolom: kartu informasi kontak (Alamat, Telepon/WA, Email, Jam Layanan) di kiri; Formulir Kirim Pesan (4 field) di kanan. |

### 4.2. Panel Admin CMS (8 Halaman)

| No | Folder (`*/code.html`) | Judul `<title>` | Konten & Fitur Utama |
| :-: | :--- | :--- | :--- |
| 17 | `admin_login` | Login Admin - CMS Madrasah Al-Hikmah | Kartu login terpusat di atas gradient navy-royal: Email, Kata Sandi, checkbox Ingat perangkat, tautan Lupa sandi, tombol Masuk, dan kembali ke beranda. |
| 18 | `admin_dashboard` | Dashboard - Admin CMS Madrasah Al-Hikmah | Sidebar Navy 13 menu + Topbar + Welcome Banner ("Tulis Berita") + 4 kartu statistik (`342`, `48`, `7`, `54`) + tabel Berita Terbaru + panel Aksi Cepat (4 pintasan). |
| 19 | `admin_tambah_edit_berita` | Tambah & Edit Berita - Admin CMS | Sidebar 7 menu, form Judul, Kategori, Tanggal Publikasi, file Gambar Utama, textarea Isi Berita, tombol Terbitkan & Simpan Draf. |
| 20 | `admin_tambah_edit_pengumuman` | Tambah & Edit Pengumuman - Admin CMS | Sidebar 7 menu, form Judul, Kategori, Tanggal Berlaku, textarea Ringkasan, tombol Simpan & Publikasikan. |
| 21 | `admin_kelola_guru` | Kelola Guru - Admin CMS | Sidebar 7 menu, header + tombol "Tambah Guru", tabel daftar guru (Nama, Jabatan/Bidang, badge Status Aktif, teks aksi Edit). |
| 22 | `admin_kelola_galeri` | Kelola Galeri - Admin CMS | Sidebar 7 menu, header + tombol "Unggah Foto", grid 3 kartu foto galeri dengan tombol Hapus. |
| 23 | `admin_kelola_ppdb` | Kelola PPDB - Admin CMS | Sidebar 7 menu, header + badge total pendaftar (`342 Total Pendaftar`), tabel pendaftar (`PPDB-2026-0142` s/d `0144`) dengan badge status berkas. |
| 24 | `admin_pengaturan_website` | Pengaturan Website - Admin CMS | Sidebar 7 menu, form identitas (Nama Madrasah, Tagline Resmi, Email Resmi, Telepon, Alamat Lengkap). |

---

## 5. Identifikasi Seluruh Komponen UI & Design System

Berdasarkan `madrasah_al_hikmah_design_system.md` dan atribut `data-component-*` di HTML:

1. **Design Tokens Utama (Wajib Dipertahankan 100%):**
   - **Warna Brand & Aksen:** `primary-navy` (`#123B83`), `royal-blue` (`#2563EB`), `light-blue` (`#EAF4FF`), `teal` (`#14B8A6`), `teal-deep` (`#006B5F`), `gold-accent` (`#F59E0B`), `gold-soft` (`#FFEEDE`), `error` (`#BA1A1A`).
   - **Warna Permukaan & Teks:** `light-surface` (`#FFFFFF`), `light-surface-container-low` (`#F8FBFF`), `light-surface-container` (`#EAF4FF`), `light-surface-container-high` (`#D9E2FF`), `light-on-surface` / `dark-text` (`#172554`), `light-on-surface-variant` (`#475569`), `secondary-text` (`#64748B`), `primary-10` (`#001945`), `primary-20` (`#002C6F`).
   - **Tipografi:** `Plus Jakarta Sans` (`display-lg` 48px/800, `headline-lg` 36px/700, `headline-md` 24px/700, `headline-sm` 20px/700, `title-md` 18px/600, `body-lg` 16px/400, `body-md` 14px/400, `label-lg` 14px/600, `label-sm` 12px/600) + kelas `tabular-nums` untuk angka/tanggal.
   - **Radius & Spacing:** Skala basis `8px` (`gutter-xs` 4px s/d `section-lg` 80px), container `max-w-7xl` (1280px), radius `sm` (6px) s/d `2xl` (32px) & `full` (`9999px`).
   - **Elevation & Motion:** Glassmorphism pada sticky navbar (`bg-primary-navy/90 backdrop-blur-md`) dan kartu beranda (`bg-light-surface/90 backdrop-blur-md`), soft navy ambient shadow (`shadow-[0_12px_36px_-8px_rgba(18,59,131,0.12)]`), transisi `150ms` (`state-change`) dan `250ms` (`surface-enter`).

2. **Katalog Komponen UI Teridentifikasi:**
   - **Navigasi Publik:** Sticky Navbar Glassmorphism, Dropdown Menu Akademik, Expandable Search Bar (`#search-bar`), Mobile Drawer (`#mobile-drawer`), Breadcrumb, Footer Lengkap 4 Kolom (Beranda), Mini-Footer (Sub-halaman).
   - **Navigasi Admin:** Navy Sidebar (`w-64`), Admin Topbar (`h-16`) dengan avatar & quick link.
   - **Button:** `button-primary` (pill `bg-royal-blue`), `button-secondary` (outline / navy), `button-icon` (circular icon-only), `button-with-icon` (pill CTA `bg-gold-accent` untuk PPDB Online).
   - **Badge:** `badge-status` (dot teal + teks), `badge-floating` (akreditasi di hero), category pill tags (`bg-gold-soft`, `bg-light-blue`, `bg-tertiary-95`).
   - **Card:** `card-elevated` (kartu keunggulan glassmorphism), `card-action` (program akademik dengan footer link), `card-interactive` (pengumuman dengan `hover:-translate-y-0.5`), news card, teacher portrait card, facility card, stat card (admin & beranda), timeline milestone card, org-chart card, gallery `<figure>` & video thumbnail card.
   - **Form & Data Display:** Input text/email/tel/search/date/file/select/textarea, Admin Data Table (`overflow-x-auto`, header `bg-light-surface-container-low`, `divide-y`).
   - *Catatan Penting:* `madrasah_al_hikmah_design_system.md` (baris 204-214) mereferensikan folder `components/` (`badge.html`, `button.html`, `card.html`, `input-field.html`, `typography.html`), namun folder `components/` tersebut **tidak ikut terekspor** ke workspace. Implementasi HTML-nya tetap dapat diekstrak langsung dari `beranda_madrasah_al_hikmah/code.html`.

---

## 6. Audit Aset Gambar, Logo, Icon, Font, dan Stylesheet

1. **Logo Madrasah:** Tidak ada file `.png`/`.svg` eksternal. Logo berbentuk inline `<svg viewBox="0 0 24 24">` (perisai + buku terbuka) di dalam kotak `rounded-md bg-royal-blue`.
2. **Icon:** Menggunakan **Google Material Symbols Outlined** (`https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block`) dengan helper `<style>` inline untuk bounding box `1em`.
3. **Font:** Menggunakan **Google Fonts Plus Jakarta Sans** (400, 500, 600, 700, 800).
4. **Stylesheet:** Menggunakan **Tailwind CSS Play CDN** tanpa file CSS lokal (`app.css` / `style.css` belum ada).
5. **Gambar & Foto:** **0 file gambar lokal**. Seluruh gambar menggunakan **10 URL eksternal unik** dari `https://lh3.googleusercontent.com/aida/...`:
   - Foto Siswa Hero (Beranda)
   - Gedung Utama Kampus (Beranda, Sejarah, Galeri Foto, Galeri Video)
   - Foto Kepala Madrasah (`Drs. H. Ahmad Fauzi`) (Profil, Struktur, Guru, dan Avatar Topbar Admin Dashboard)
   - Foto Guru Laki-laki & Guru Perempuan (dipakai ulang di halaman Guru & Tendik)
   - Foto Maulid Nabi, Juara KSM, Praktik Ibadah/Sains (Berita, Beranda, Galeri)
   - Foto Perpustakaan Digital, Halaqah Tahfidz Masjid, Klub Robotik/Pramuka, Taman/Selasar, Lab Komputer (Beranda, Fasilitas, Galeri, Admin Kelola Galeri)
   - *Risiko:* URL `lh3.googleusercontent.com/aida/...` berisiko kedaluwarsa (*expired*), gagal dimuat saat offline, dan tidak teroptimasi format WebP. Wajib diunduh ke penyimpanan lokal (`public/images/seed/` dan `storage/app/public/`) saat fase implementasi.

---

## 7. Identifikasi Dependency & Konfigurasi Package

Saat ini **belum ada** file konfigurasi package maupun manajer dependensi:
- `package.json` : Tidak ada
- `package-lock.json` : Tidak ada
- `composer.json` : Tidak ada
- `.env` / `.gitignore` : Tidak ada

Untuk memindahkan proyek dari prototipe CDN menjadi aplikasi web CMS produksi, dependensi yang dibutuhkan nantinya adalah:
- **Backend (Composer):** `laravel/framework` (v11/v12), `mews/purifier` (sanitasi konten HTML berita dari editor), `maatwebsite/excel` atau `openspout/openspout` (export data pendaftar PPDB ke Excel/CSV), `intervention/image` (kompresi/konversi gambar galeri ke WebP).
- **Frontend (NPM):** `tailwindcss` v3 (`@tailwindcss/forms`, `@tailwindcss/container-queries` untuk mencocokkan plugin Play CDN), `alpinejs` (interaktivitas dropdown, drawer, modal, filter tanpa bloat), `vite`, `laravel-vite-plugin`, `quill` atau `trix` (Rich Text Editor berita admin).

---

## 8. Kebutuhan Runtime & Hasil Audit Environment Laragon Lokal

Berdasarkan hasil pengecekan langsung pada instalasi Laragon di mesin Windows Anda (`C:\laragon`):

| Komponen Runtime | Status di Mesin User | Versi Terdeteksi | Kebutuhan Proyek CMS |
| :--- | :--- | :--- | :--- |
| **PHP** | Terpasang | **PHP 8.3.33** (`php-8.3.33-Win32-vs16-x64`) | Wajib (mendukung penuh Laravel 11 & 12). |
| **Composer** | Terpasang | **Composer 2.11.2** | Wajib untuk manajemen paket backend PHP. |
| **Node.js & npm** | Terpasang | **Node v24.21.0** & **npm 11.19.0** | Wajib untuk kompilasi aset Tailwind CSS & JS via Vite. |
| **Database** | Terpasang | **MySQL 8.4.3** (`mysql-8.4.3-winx64`) | Wajib untuk penyimpanan data CMS, user, berita, & PPDB. |
| **Web Server** | Terpasang | **Apache 2.4.68** & **Nginx 1.30.4** | Wajib (Auto Virtual Host `*.test` Apache sudah aktif di `sites-enabled`). |
| **Layanan Tambahan** | Terpasang | Mailpit, Redis, Memcached, HeidiSQL, Git | Mailpit sangat berguna untuk uji email reset password & notifikasi PPDB secara lokal. |

---

## 9. Identifikasi Bagian Desain yang Belum Lengkap (Gap Analysis)

Audit line-by-line menemukan gap kritis yang harus diselesaikan pada tahap implementasi:

### A. Tautan & Struktur Navigasi Putus (100% Broken Links)
1. Seluruh tautan antar-halaman di sub-halaman publik & admin mengarah ke path konseptual yang **tidak ada** di disk, misalnya:
   - `../homepage/Homepage.html` (seharusnya `../beranda_madrasah_al_hikmah/code.html`)
   - `../profil/ProfilMadrasah.html` (seharusnya `../profil_madrasah/code.html`)
   - `../admin-dashboard/AdminDashboard.html` (seharusnya `../admin_dashboard/code.html`)
2. Halaman `beranda_madrasah_al_hikmah/code.html` mengarahkan seluruh menu navbar dan tombol CTA ke anchor internal (`#tentang`, `#program`, `#berita`, `#pengumuman`, `#galeri`, `#ppdb`, `#kontak`), bukan ke halaman detail masing-masing.
3. Belum ada file `index.html` di root folder `website-madrasah\`.

### B. Inkonsistensi Layout & Responsivitas Mobile
1. **Menu Mobile Hilang pada 15 Sub-Halaman Publik:** Hanya `beranda_madrasah_al_hikmah` yang memiliki `#mobile-menu-btn`, `#mobile-drawer`, `#search-bar`, dan dropdown `Akademik`. Pada 15 sub-halaman publik lain, navbar desktop disembunyikan (`hidden xl:flex`) tanpa tombol hamburger untuk perangkat mobile/tablet.
2. **Menu Mobile Hilang pada Seluruh Halaman Admin:** Sidebar admin menggunakan `hidden lg:flex w-64`, sehingga di layar `< 1024px` sidebar menghilang tanpa tombol toggle drawer.
3. **Inkonsistensi Sidebar Admin:** `admin_dashboard/code.html` menampilkan **13 item menu** (termasuk beberapa link yang keliru diarahkan ke halaman publik seperti `ProfilMadrasah.html`, `Homepage.html`, `AgendaKegiatan.html`, `ProgramAkademik.html`), sedangkan 6 halaman admin lainnya hanya menampilkan **7 item menu**.
4. **Inkonsistensi Footer Publik:** Beranda memiliki footer 4 kolom lengkap dengan info kontak & media sosial, sedangkan 15 sub-halaman publik hanya memiliki footer mini 1 baris.
5. **Halaman Publik Yatim di Navbar:** Halaman `Sejarah`, `Visi & Misi`, `Struktur Organisasi`, `Fasilitas`, `Pengumuman`, dan `Galeri Video` belum memiliki menu dropdown di navbar utama.

### C. Halaman Admin CMS yang Belum Ada Desainnya (10 Modul)
1. **Daftar/Tabel Kelola Berita** (menu Berita saat ini langsung ke form tambah/edit; dashboard hanya menampilkan 3 baris tanpa tombol Edit/Hapus).
2. **Daftar/Tabel Kelola Pengumuman** (menu langsung ke form; belum ada tabel manajemen & lampiran PDF).
3. **Kelola Agenda Kegiatan** (belum ada halaman admin untuk tabel & form CRUD agenda).
4. **Form/Modal Tambah & Edit Guru/Tendik** (tombol "Tambah Guru" dan link "Edit" di `admin_kelola_guru` belum memiliki form/modal).
5. **Kelola Profil Madrasah** (editor untuk Sambutan Kepala, Identitas NSM/NPSN, Sejarah, Visi-Misi, Struktur Organisasi, serta angka statistik di Beranda).
6. **Kelola Program Akademik & Fasilitas Madrasah** (CRUD 6 program & daftar fasilitas).
7. **Detail & Verifikasi Pendaftar PPDB** (lihat berkas KK/Akta/Rapor, ubah status Diterima/Cadangan/Ditolak, catatan verifikator, export Excel/CSV).
8. **Inbox Pesan Kontak Masuk** (untuk melihat dan membalas pesan dari form `kontak_dan_lokasi`).
9. **Modal/Form Upload Galeri Foto & Tambah Galeri Video** (halaman `admin_kelola_galeri` belum memiliki form unggah, kategori, maupun manajemen video).
10. **Manajemen Admin & Lupa Kata Sandi** (CRUD akun operator/admin, serta halaman/alur `#lupa` pada `admin_login`).

### D. Kekurangan Fungsional pada Halaman yang Sudah Ada
1. **PPDB Online (`ppdb_online`):** Alur Pendaftaran poin ke-2 menyebutkan *"Verifikasi berkas (KK, Akta, Rapor)"*, tetapi formulirnya belum memiliki input upload dokumen, belum ada field NIK/Jenis Kelamin/Tempat & Tanggal Lahir, serta belum ada halaman **Cek Status Pendaftaran & Cetak Bukti Registrasi**.
2. **Kontak & Lokasi (`kontak_dan_lokasi`):** Belum ada peta interaktif lokasi madrasah (embed Google Maps / OpenStreetMap).
3. **Visi dan Misi (`visi_dan_misi`):** Judul halaman tertulis *"Visi, Misi, dan Nilai Inti"*, namun bagian Nilai Inti belum ada di konten halaman.
4. **Galeri Foto & Video:** `galeri_foto` belum memiliki tombol filter kategori seperti di Beranda dan belum memiliki modal lightbox; `galeri_video` belum memiliki pemutar video modal (YouTube embed / HTML5 player).
5. **Daftar Konten Publik:** `berita_dan_artikel`, `pengumuman`, `agenda_kegiatan`, dan `guru_tenaga_kependidikan` belum memiliki pagination dan filter kategori fungsional.
6. **UI States & Halaman Sistem:** Belum ada halaman `404 Not Found`, halaman `Hasil Pencarian Global`, `Empty State`, `Loading State`, `Toast/Alert Feedback` validasi form, `Modal Konfirmasi Hapus`, serta normalisasi atribut `min-h-[1024px]` (`data-stitch-vh="min-h-[1024px]===min-h-screen"`) menjadi `min-h-screen`.

---

## 10. Cara Menjalankan di Laragon & Rekomendasi Arsitektur Backend

### 10.1. Cara Terbaik Menjalankan Proyek Melalui Laragon
1. **Tahap Preview Statis (Saat Ini):** File Stitch dapat diakses langsung via Apache Laragon melalui `http://website-madrasah.test/beranda_madrasah_al_hikmah/code.html` (menggunakan fitur Auto Virtual Hosts Laragon). Namun link antar-halaman tidak dapat diklik sebelum tahap integrasi.
2. **Tahap Pengembangan CMS (Rekomendasi):** Mengonversi workspace menjadi proyek **Laravel** di dalam `c:\laragon\www\website-madrasah\` dengan file asli Stitch diamankan di subfolder `_stitch_reference/` (read-only). Laragon Auto Virtual Host akan mengarahkan `http://website-madrasah.test` otomatis ke folder `public/` milik Laravel, menggunakan PHP 8.3.33, MySQL 8.4.3, dan Mailpit bawaan Laragon, sementara `npm run dev` (Vite) mengkompilasi Tailwind CSS secara lokal tanpa ketergantungan Play CDN.

### 10.2. Perbandingan & Rekomendasi Arsitektur Backend

| Opsi Arsitektur | Kesesuaian dengan Desain Stitch | Kompleksitas & Performa | Kompatibilitas Laragon & Hosting | Rekomendasi |
| :--- | :--- | :--- | :--- | :--- |
| **Opsi A: Laravel 11/12 + Blade Components + Tailwind v3 (Vite) + Alpine.js + MySQL 8.4** | **100% Identik.** HTML Stitch dipindahkan langsung ke Blade Views tanpa menulis ulang ke JSX atau mengganti layout admin. | **Tinggi & Optimal.** SSR langsung oleh PHP 8.3, SEO maksimal, tanpa overhead API terpisah. | **100% Native** di Laragon Windows, VPS Linux, maupun Shared Hosting cPanel. | **SANGAT DIREKOMENDASIKAN (Pilihan Utama)** |
| **Opsi B: Laravel + FilamentPHP (Admin) + Blade (Publik)** | **Parsial.** Tampilan publik tetap, namun 8 halaman desain Admin CMS Stitch akan terbuang karena digantikan tema standar Filament. | Sedang-Cepat, tetapi melanggar prinsip mempertahankan desain asli admin. | Native di Laragon. | Tidak dipilih (mengubah desain admin Stitch) |
| **Opsi C: Next.js (App Router) + Headless API** | Harus konversi manual 24 file HTML menjadi komponen JSX/TSX (`className`, `Image`, dll). | Tinggi (butuh 2 proses runtime: Node server + API backend di produksi). | Kurang ideal untuk hosting standar madrasah berbasis PHP/cPanel. | Tidak dipilih |
| **Opsi D: React + Vite SPA + Laravel REST API** | Harus konversi 24 file ke JSX + konfigurasi router SPA; SEO kurang optimal tanpa SSR untuk berita madrasah. | Tinggi (maintenance 2 codebase terpisah). | Butuh build terpisah. | Tidak dipilih |

**Kesimpulan Arsitektur:** **Modular Monolith Laravel 11/12 (PHP 8.3) + Blade + Tailwind CSS v3 + Alpine.js + MySQL 8.4** adalah pilihan paling tepat secara teknis, bisnis, dan operasional karena menjaga 100% fidelitas visual Stitch sekaligus siap melayani kebutuhan CMS madrasah dan PPDB Online secara aman.
