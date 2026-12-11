# PRD.md - Product Requirements Document (Website & CMS Madrasah Al-Hikmah)

**Versi Dokumen:** 2.0 (Post-Implementation Sync)  
**Tanggal:** 11 Desember 2026  
**Produk:** Portal Resmi & Sistem Manajemen Konten (CMS) + PPDB Online Madrasah Al-Hikmah  
**Status:** Terimplementasi & Terverifikasi

---

## 1. Ringkasan Produk
Portal resmi dan CMS Madrasah Al-Hikmah (*"Berilmu, Berakhlak, Berprestasi"*) yang memadukan desain **Modern Institutional Glassmorphism** hasil ekspor Google Stitch dengan arsitektur **Laravel + MySQL** yang ramah untuk operasional sekolah di Laragon maupun Shared Hosting domain `.sch.id`.

---

## 2. Target Pengguna & Matriks Hak Akses (RBAC Terimplementasi)

| Modul / Fitur | Super Admin (`super_admin`) | Admin Humas (`admin_humas`) | Panitia PPDB (`panitia_ppdb`) |
| :--- | :---: | :---: | :---: |
| Dashboard Statistik | Penuh | Terbatas | Terbatas |
| Profil, Visi-Misi, Sejarah, Struktur, Fasilitas | CRUD | - | - |
| Halaman Website Dinamis (`/halaman/{slug}`) | CRUD | - | - |
| Berita, Kategori, Pengumuman, Agenda | CRUD | CRUD | - |
| Guru & Tendik, Program Akademik | CRUD | CRUD | - |
| Galeri Foto/Video, Dokumen Resmi, Media Library | CRUD | CRUD | - |
| Inbox Pesan Kontak Masuk | CRUD | CRUD | - |
| Kelola PPDB, Berkas Privat & Export CSV | Penuh | - | Penuh |
| Pengaturan Website, Manajemen Admin & Log | Penuh | - | - |

---

## 3. Matriks Status Kebutuhan Fungsional

### 3.1. Portal Publik (`FR-PUB`)
- **FR-PUB-01 (Beranda Dinamis):** **Terimplementasi.** Hero, 4 keunggulan, Tentang Madrasah + 4 statistik dinamis, 6 program akademik, 3 pengumuman, 3 berita, 6 galeri foto berfilter, CTA PPDB, dan footer 4 kolom.
- **FR-PUB-02 (Navigasi Responsif & Pencarian Global):** **Terimplementasi.** Sticky navbar glassmorphism, dropdown Profil/Akademik/Informasi/Galeri, mobile drawer responsif di seluruh halaman, serta `/cari`.
- **FR-PUB-03 s/d FR-PUB-05 (Kelembagaan, Akademik, Guru & Tendik):** **Terimplementasi.** Profil, Visi-Misi-Nilai Inti, Sejarah, Struktur Organisasi, Fasilitas, Program Akademik, Direktori Guru & Tendik (filter kategori + pagination), serta Halaman Dinamis (`/halaman/{slug}`).
- **FR-PUB-06 s/d FR-PUB-09 (Berita, Pengumuman, Agenda, Galeri, Dokumen):** **Terimplementasi.** Filter kategori, pagination, penghitung baca berita, lampiran edaran, Lightbox Foto Alpine.js, Modal Video Player, serta Pusat Dokumen Resmi (`/dokumen`) dengan penghitung unduhan.
- **FR-PUB-10 s/d FR-PUB-12 (Kontak & Error Pages):** **Terimplementasi.** Peta lokasi embed, formulir pesan dengan proteksi honeypot & rate limit, serta halaman `404` & `403`.

### 3.2. PPDB Online (`FR-PPDB`)
- **FR-PPDB-01 s/d FR-PPDB-05:** **Terimplementasi.** Formulir pendaftaran lengkap + unggah 4 berkas (Pas Foto, KK, Akta, Rapor) ke penyimpanan privat (`storage/app/private/ppdb/`), nomor registrasi otomatis (`PPDB-YYYY-XXXX`), halaman Kartu Bukti Pendaftaran siap cetak PDF (`window.print()`), dan halaman Cek Status Pendaftaran (`/ppdb/cek-status`).
- **FR-PPDB-06 (Verifikasi & Export):** **Terimplementasi.** Unduh berkas privat khusus role `super_admin`/`panitia_ppdb`, perubahan status seleksi + jadwal observasi + catatan panitia, manajemen gelombang PPDB, dan Export CSV UTF-8 BOM untuk Excel.

### 3.3. Panel Admin CMS (`FR-ADM`)
- **FR-ADM-01 s/d FR-ADM-12:** **Terimplementasi.** Login berproteksi rate limiter, reset password via email, dashboard statistik real-time, sanitasi HTML (`HtmlSanitizer`), Media Library terpusat, manajemen role & user, audit `activity_logs`, serta sidebar drawer mobile `< 1024px`.

---

## 4. Kebutuhan Non-Fungsional & Kepatuhan
1. **Preservasi Desain:** 100% warna, tipografi `Plus Jakarta Sans`, radius, spacing, dan glassmorphism Stitch dipertahankan via `tailwind.config.js` v3.4.17.
2. **Keamanan:** Password di-hash bcrypt (`Hash::make`), seluruh form memakai `@csrf`, berkas PPDB disimpan di disk privat `local`, dan akses antar-role diawasi middleware `EnsureAdminRole` & `EnsureActiveUser`.
3. **Kemandirian Aset:** 13 foto Stitch dilokalisasi ke `public/images/seed/`, dan dokumen publik sampel berbentuk PDF valid di `storage/app/public/documents/`.
