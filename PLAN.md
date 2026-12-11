# PLAN.md - Rencana & Laporan Status Implementasi CMS Madrasah Al-Hikmah

**Stack Terimplementasi:** Laravel 13.46.0 (PHP 8.3.33) + Blade Components + Tailwind CSS v3.4.17 (Vite v6) + Alpine.js v3.14 + MySQL 8.4.3  
**Prinsip Utama:** Preservasi 100% Desain, Warna, Tipografi, Spacing, Glassmorphism, & Layout Asli Google Stitch  
**Status Proyek:** Selesai Diimplementasikan & Teruji (Phases 1–7)

---

## 1. Status Implementasi per Fase

| Fase | Lingkup Pekerjaan | Status | Bukti & Output Aktual |
| :--- | :--- | :---: | :--- |
| **Phase 0 & 1** | Arsip Stitch ke `_stitch_reference/`, Setup Laravel + Tailwind v3.4 + Alpine.js, Lokalisasi 13 gambar, Master Layouts responsif, Perbaikan navigasi | **SELESAI** | 24 folder asli Stitch utuh di `_stitch_reference/`; 13 foto lokal di `public/images/seed/`; `tailwind.config.js` 100% identik; `layouts/public.blade.php` & `layouts/admin.blade.php` responsif di desktop, tablet, dan mobile; `npm run build` sukses. |
| **Phase 2** | Services (`HtmlSanitizer`, `MediaService`, `ActivityLogger`), Middleware RBAC (`EnsureAdminRole`, `EnsureActiveUser`), Controllers Publik & Admin | **SELESAI** | 4 Controller Publik (`HomeController`, `InstitutionController`, `InformationController`, `PpdbContactController`), `AdminAuthController`, dan 14 Controller Admin CMS. |
| **Phase 3** | Database MySQL `db_madrasah_alhikmah` + `db_madrasah_alhikmah_test`, 5 file migrasi (21 tabel), 17 Model Eloquent, Seeder konten lengkap | **SELESAI** | Seluruh tabel termigrasi di MySQL 8.4.3; `DatabaseSeeder` mengisi seluruh konten asli Stitch serta 3 akun admin & 3 PDF dokumen resmi. |
| **Phase 4** | Admin CMS (Login, Lupa/Reset Sandi, Dashboard, CRUD Profil/Sejarah/Visi-Misi/Struktur/Fasilitas, Halaman, Berita, Kategori, Pengumuman, Agenda, Guru, Program, Galeri, Dokumen, PPDB + Export CSV, Media Library, Pesan Kontak, Pengaturan, Manajemen Admin & Log) | **SELESAI** | 15 modul admin aktif dengan kontrol hak akses RBAC (`super_admin`, `admin_humas`, `panitia_ppdb`) dan proteksi berkas privat PPDB. |
| **Phase 5** | Integrasi seluruh halaman frontend publik dengan database MySQL, Global Search, Lightbox Foto, Modal Video, Peta Lokasi, PPDB + Cek Status + Cetak Bukti | **SELESAI** | 20+ route publik merender data dinamis dari MySQL melalui Eloquent + View Composer cache. |
| **Phase 6** | Automated Feature Tests (`PublicPagesTest`, `PpdbFlowTest`, `AdminAuthAndRbacTest`, `AdminCmsCrudTest`) & Uji HTTP Live | **SELESAI** | `php artisan test`: **11 tests PASS, 109 assertions, 0 failures**; Probe HTTP 23 URL mengembalikan `200 OK` dengan `storage/logs/laravel.log` bersih. |
| **Phase 7** | Pembaruan Dokumentasi (`PLAN.md`, `PRD.md`, `DATABASE.md`, `DEPLOYMENT.md`) | **SELESAI** | Seluruh dokumen diselaraskan dengan implementasi aktual. |

---

## 2. Pemetaan Route & View Terimplementasi

### 2.1. Portal Publik (`routes/web.php`)
- `GET /` (`home`) -> `HomeController@index` -> `pages/home.blade.php`
- `GET /profil` (`profile`) -> `InstitutionController@profile` -> `pages/profile/index.blade.php`
- `GET /visi-misi` (`vision-mission`) -> `InstitutionController@visionMission` -> `pages/profile/vision-mission.blade.php`
- `GET /sejarah` (`history`) -> `InstitutionController@history` -> `pages/profile/history.blade.php`
- `GET /struktur-organisasi` (`organization`) -> `InstitutionController@organization` -> `pages/profile/organization.blade.php`
- `GET /fasilitas` (`facilities`) -> `InstitutionController@facilities` -> `pages/profile/facilities.blade.php`
- `GET /program-akademik` (`academic`) -> `InstitutionController@academic` -> `pages/academic/index.blade.php`
- `GET /guru-tendik` (`teachers`) -> `InstitutionController@teachers` -> `pages/teachers/index.blade.php`
- `GET /halaman/{slug}` (`pages.show`) -> `InstitutionController@page` -> `pages/custom-page.blade.php`
- `GET /berita` (`posts.index`) -> `InformationController@posts` -> `pages/posts/index.blade.php`
- `GET /berita/{slug}` (`posts.show`) -> `InformationController@showPost` -> `pages/posts/show.blade.php`
- `GET /pengumuman` (`announcements`) -> `InformationController@announcements` -> `pages/announcements/index.blade.php`
- `GET /agenda` (`agendas`) -> `InformationController@agendas` -> `pages/agendas/index.blade.php`
- `GET /galeri-foto` (`gallery.photos`) -> `InformationController@photos` -> `pages/gallery/photos.blade.php`
- `GET /galeri-video` (`gallery.videos`) -> `InformationController@videos` -> `pages/gallery/videos.blade.php`
- `GET /dokumen` (`documents.index`) & `GET /dokumen/{document}/unduh` (`documents.download`) -> `InformationController@documents`, `@downloadDocument`
- `GET /cari` (`search`) -> `InformationController@search` -> `pages/search.blade.php`
- `GET|POST /ppdb` (`ppdb.register`, `ppdb.store`), `GET /ppdb/bukti/{registrationNumber}` (`ppdb.success`), `GET /ppdb/cek-status` (`ppdb.check-status`) -> `PpdbContactController`
- `GET|POST /kontak` (`contact`, `contact.store`) -> `PpdbContactController`

### 2.2. Panel Admin CMS (`/admin/...`)
- **Auth:** `/admin/login`, `/admin/logout`, `/admin/lupa-sandi`, `/admin/reset-sandi/{token}` (`AdminAuthController`)
- **Dashboard:** `/admin` (`DashboardController`)
- **Konten (`super_admin`, `admin_humas`):** `/admin/berita`, `/admin/kategori`, `/admin/pengumuman`, `/admin/agenda`, `/admin/guru`, `/admin/program-akademik`, `/admin/galeri`, `/admin/dokumen`, `/admin/media`, `/admin/pesan-kontak`
- **PPDB (`super_admin`, `panitia_ppdb`):** `/admin/ppdb`, `/admin/ppdb/export`, `/admin/ppdb-periode`, `/admin/ppdb/{registration}`, `/admin/ppdb/{registration}/status`, `/admin/ppdb/dokumen/{document}/unduh`
- **Super Admin Only (`super_admin`):** `/admin/profil`, `/admin/halaman`, `/admin/pengaturan`, `/admin/pengguna`, `/admin/log-aktivitas`
