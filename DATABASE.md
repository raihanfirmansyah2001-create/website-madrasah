# DATABASE.md - Spesifikasi Skema Database MySQL 8.4 (Terimplementasi)

**Database Utama:** `db_madrasah_alhikmah`  
**Database Pengujian:** `db_madrasah_alhikmah_test`  
**DBMS:** MySQL 8.4.3 (`InnoDB`, `utf8mb4_unicode_ci`)  
**Total Tabel:** 22 Tabel (18 Tabel Aplikasi/CMS + 4 Tabel Sistem Laravel `cache`, `cache_locks`, `jobs`/`job_batches`/`failed_jobs`, `sessions`, `password_reset_tokens`)

---

## 1. Daftar File Migrasi Terimplementasi (`database/migrations/`)
1. `0001_01_01_000000_create_users_table.php` (`users`, `password_reset_tokens`, `sessions`)
2. `0001_01_01_000001_create_cache_table.php` (`cache`, `cache_locks`)
3. `0001_01_01_000002_create_jobs_table.php` (`jobs`, `job_batches`, `failed_jobs`)
4. `2026_12_11_000001_add_cms_columns_to_users_table.php` (`role`, `avatar_path`, `is_active`, `last_login_at`)
5. `2026_12_11_000002_create_system_tables.php` (`activity_logs`, `site_settings`)
6. `2026_12_11_000003_create_institution_tables.php` (`school_histories`, `visions_missions`, `organization_structures`, `facilities`, `academic_programs`, `teachers`, `pages`)
7. `2026_12_11_000004_create_content_tables.php` (`categories`, `posts`, `announcements`, `agendas`, `media_files`, `galleries`, `documents`)
8. `2026_12_11_000005_create_ppdb_and_contact_tables.php` (`ppdb_periods`, `ppdb_registrations`, `ppdb_documents`, `contact_messages`)

---

## 2. Diagram Entity-Relationship (ERD)

```mermaid
erDiagram
    users ||--o{ posts : "author_id"
    users ||--o{ announcements : "author_id"
    users ||--o{ documents : "uploaded_by"
    users ||--o{ media_files : "uploaded_by"
    users ||--o{ ppdb_registrations : "verified_by"
    users ||--o{ activity_logs : "user_id"
    categories ||--o{ posts : "category_id"
    categories ||--o{ announcements : "category_id"
    categories ||--o{ agendas : "category_id"
    categories ||--o{ galleries : "category_id"
    categories ||--o{ documents : "category_id"
    ppdb_periods ||--o{ ppdb_registrations : "period_id"
    ppdb_registrations ||--o{ ppdb_documents : "registration_id"
```

---

## 3. Ringkasan Tabel & Model Eloquent

| Tabel | Model Eloquent | Keterangan Utama |
| :--- | :--- | :--- |
| `users` | `App\Models\User` | Akun admin dengan role `super_admin`, `admin_humas`, `panitia_ppdb`, flag `is_active`, `last_login_at`. |
| `activity_logs` | `App\Models\ActivityLog` | Jejak audit aksi login, CRUD konten, pengaturan, dan verifikasi PPDB. |
| `site_settings` | `App\Models\SiteSetting` | Pengaturan global key-value (`identity`, `hero`, `home_stats`, `principal_greeting`, `contact`, `social`, `seo`) dengan cache otomatis. |
| `school_histories` | `App\Models\SchoolHistory` | Milestone linimasa sejarah madrasah (`2001`, `2010`, `2018`, `2026`). |
| `visions_missions` | `App\Models\VisionMission` | Visi (`vision`), Misi (`mission`), dan Nilai Inti (`core_value`). |
| `organization_structures` | `App\Models\OrganizationStructure` | Struktur kepemimpinan 3 level (Pembina/Komite, Kepala Madrasah, Wakamad/TU). |
| `facilities` | `App\Models\Facility` | Data sarana prasarana beserta kapasitas dan foto. |
| `academic_programs` | `App\Models\AcademicProgram` | Program akademik unggulan, ikon Material Symbols, dan flag tampil di beranda. |
| `teachers` | `App\Models\Teacher` | Data guru, pimpinan, dan tenaga kependidikan (mendukung SoftDeletes). |
| `pages` | `App\Models\Page` | Halaman website dinamis (`/halaman/{slug}`) yang dikelola dari menu Halaman Website. |
| `categories` | `App\Models\Category` | Kategori lintas modul (`post`, `announcement`, `agenda`, `gallery`, `document`) dengan `badge_style`. |
| `posts` | `App\Models\Post` | Berita & artikel lengkap dengan `views_count`, status `draft`/`published`, dan SoftDeletes. |
| `announcements` | `App\Models\Announcement` | Pengumuman resmi dengan `is_pinned`, `valid_until`, lampiran PDF, dan SoftDeletes. |
| `agendas` | `App\Models\Agenda` | Kalender kegiatan dengan `event_date`, `time_label`, dan `location`. |
| `media_files` | `App\Models\MediaFile` | Indeks Media Library terpusat untuk aset publik. |
| `galleries` | `App\Models\Gallery` | Galeri foto (`photo`) dan galeri video (`video` + URL YouTube embed). |
| `documents` | `App\Models\Document` | Dokumen resmi publik (PDF/Office) dengan `download_count`. |
| `ppdb_periods` | `App\Models\PpdbPeriod` | Gelombang/periode pendaftaran PPDB aktif. |
| `ppdb_registrations` | `App\Models\PpdbRegistration` | Biodata calon siswa PPDB, jalur, status seleksi, jadwal observasi, & SoftDeletes. |
| `ppdb_documents` | `App\Models\PpdbDocument` | Metadata berkas sensitif PPDB yang disimpan di disk `local` (`storage/app/private`). |
| `contact_messages` | `App\Models\ContactMessage` | Pesan masuk dari form halaman Kontak (`unread`, `read`, `replied`). |

---

## 4. Data Seeder Awal (`DatabaseSeeder`)
`php artisan migrate:fresh --seed` mengisi secara idempoten (`updateOrCreate`):
- **3 Akun Admin:** Super Admin, Admin Humas, dan Panitia PPDB.
- **Konten Kelembagaan:** 42 item `site_settings`, 4 milestone sejarah, 1 visi + 4 misi + 3 nilai inti, 7 pengurus struktur organisasi, 4 fasilitas, 6 program akademik, 8 guru & tendik, 2 halaman dinamis.
- **Konten Publik:** 17 kategori, 4 berita & artikel, 3 pengumuman, 3 agenda, 6 galeri foto + 3 galeri video, 13 entri Media Library, serta 3 dokumen PDF resmi ter-generate otomatis.
- **PPDB & Kontak:** 1 gelombang aktif (`2026/2027 - Gelombang I`), 3 pendaftar sampel (`PPDB-2026-0142` s/d `0144`), dan 1 pesan kontak sampel.
