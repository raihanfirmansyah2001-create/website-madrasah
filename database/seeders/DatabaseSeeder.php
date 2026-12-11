<?php

namespace Database\Seeders;

use App\Models\AcademicProgram;
use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Document;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\MediaFile;
use App\Models\OrganizationStructure;
use App\Models\Page;
use App\Models\Post;
use App\Models\PpdbPeriod;
use App\Models\PpdbRegistration;
use App\Models\SchoolHistory;
use App\Models\SiteSetting;
use App\Models\Teacher;
use App\Models\User;
use App\Models\VisionMission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin Users (Hashed Passwords)
        $superAdmin = User::updateOrCreate(
            ['email' => 'admin@madrasahalhikmah.sch.id'],
            [
                'name' => 'Admin Utama',
                'password' => Hash::make('AdminMadrasah2026!'),
                'role' => 'super_admin',
                'avatar_path' => 'images/seed/principal-ahmad-fauzi.jpg',
                'is_active' => true,
            ]
        );

        $adminHumas = User::updateOrCreate(
            ['email' => 'humas@madrasahalhikmah.sch.id'],
            [
                'name' => 'Tim Humas Madrasah',
                'password' => Hash::make('AdminMadrasah2026!'),
                'role' => 'admin_humas',
                'avatar_path' => 'images/seed/teacher-male.jpg',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'ppdb@madrasahalhikmah.sch.id'],
            [
                'name' => 'Panitia PPDB Al-Hikmah',
                'password' => Hash::make('AdminMadrasah2026!'),
                'role' => 'panitia_ppdb',
                'avatar_path' => 'images/seed/teacher-female.jpg',
                'is_active' => true,
            ]
        );

        // 2. Site Settings (100% matching Stitch texts & tokens)
        $settings = [
            // Identity
            ['identity', 'school_name', 'Nama Madrasah', 'Madrasah Al-Hikmah', 'text'],
            ['identity', 'school_tagline', 'Tagline Resmi', 'Berilmu, Berakhlak, Berprestasi', 'text'],
            ['identity', 'school_motto', 'Motto Hero', 'Ilmu, Iman, Amal', 'text'],
            ['identity', 'school_logo', 'Logo Madrasah (Opsional)', '', 'image'],
            ['identity', 'nsm_npsn', 'NSM / NPSN', '121234040018 / 20409812', 'text'],
            ['identity', 'accreditation', 'Status Akreditasi', 'Terakreditasi A (Unggul — BAN-S/M)', 'text'],
            ['identity', 'curriculum_name', 'Kurikulum', 'Kurikulum Merdeka & Tahfidz Terpadu', 'text'],
            ['identity', 'founded_year', 'Tahun Berdiri', '2001 (25+ Tahun Pengabdian)', 'text'],
            ['identity', 'foundation_name', 'Penyelenggara', 'Yayasan Pendidikan Islam Al-Hikmah', 'text'],
            // Hero & About
            ['hero', 'hero_badge', 'Badge Hero Beranda', 'Selamat Datang di Website Resmi Madrasah', 'text'],
            ['hero', 'hero_title', 'Judul Hero Beranda', 'Membangun Generasi Islami, Cerdas, dan Berprestasi', 'text'],
            ['hero', 'hero_subtitle', 'Subjudul Hero Beranda', 'Madrasah berkomitmen menghadirkan pendidikan berkualitas yang memadukan ilmu pengetahuan, nilai-nilai keislaman, pembentukan karakter, dan keterampilan untuk masa depan.', 'textarea'],
            ['hero', 'hero_image', 'Foto Hero Utama', 'images/seed/hero-students.jpg', 'image'],
            ['hero', 'about_image', 'Foto Gedung Tentang Madrasah', 'images/seed/campus-building.jpg', 'image'],
            ['hero', 'about_title', 'Judul Tentang Madrasah', 'Membangun Karakter Melalui Pendidikan Islami', 'text'],
            ['hero', 'about_description', 'Deskripsi Tentang Madrasah', 'Madrasah kami berkomitmen memberikan pendidikan berkualitas dengan mengintegrasikan keunggulan akademik, nilai-nilai Islam, pembentukan akhlak mulia, serta pengembangan potensi peserta didik.', 'textarea'],
            // Home Stats
            ['home_stats', 'stat_experience_value', 'Angka Tahun Pengalaman', '25+', 'text'],
            ['home_stats', 'stat_experience_label', 'Label Tahun Pengalaman', 'Tahun Pengalaman', 'text'],
            ['home_stats', 'stat_students_value', 'Angka Peserta Didik', '1.200+', 'text'],
            ['home_stats', 'stat_students_label', 'Label Peserta Didik', 'Peserta Didik', 'text'],
            ['home_stats', 'stat_teachers_value', 'Angka Guru & Tendik', '50+', 'text'],
            ['home_stats', 'stat_teachers_label', 'Label Guru & Tendik', 'Guru dan Tenaga Kependidikan', 'text'],
            ['home_stats', 'stat_commitment_value', 'Angka Komitmen', '100%', 'text'],
            ['home_stats', 'stat_commitment_label', 'Label Komitmen', 'Komitmen Pengembangan Karakter', 'text'],
            // Principal Greeting
            ['principal_greeting', 'principal_name', 'Nama Kepala Madrasah', 'Drs. H. Ahmad Fauzi, M.Pd.I', 'text'],
            ['principal_greeting', 'principal_title', 'Jabatan Pimpinan', 'Kepala Madrasah Al-Hikmah', 'text'],
            ['principal_greeting', 'principal_photo', 'Foto Kepala Madrasah', 'images/seed/principal-ahmad-fauzi.jpg', 'image'],
            ['principal_greeting', 'greeting_headline', 'Judul Sambutan Kepala', 'Menyiapkan Generasi Qur\'ani yang Unggul di Era Digital', 'text'],
            ['principal_greeting', 'greeting_p1', 'Paragraf Sambutan 1', 'Assalamu\'alaikum Warahmatullahi Wabarakatuh. Selamat datang di portal resmi Madrasah Al-Hikmah. Kami percaya bahwa pendidikan sejati tidak hanya mencetak kecerdasan intelektual, tetapi juga menanamkan akhlakul karimah, kecintaan pada Al-Qur\'an, dan kesiapan menghadapi tantangan zaman.', 'textarea'],
            ['principal_greeting', 'greeting_p2', 'Paragraf Sambutan 2', 'Dengan dukungan pendidik profesional, kurikulum terpadu, dan lingkungan belajar yang aman serta Islami, kami mendampingi setiap peserta didik untuk tumbuh optimal sesuai potensi terbaiknya.', 'textarea'],
            // Contact & Location
            ['contact', 'email', 'Email Resmi', 'info@madrasahalhikmah.sch.id', 'text'],
            ['contact', 'phone', 'Telepon', '(0274) 558-2190', 'text'],
            ['contact', 'whatsapp', 'Nomor WhatsApp PPDB', '0812-3456-7890', 'text'],
            ['contact', 'address_short', 'Alamat Singkat', 'Jl. Pendidikan Islam No. 45, Yogyakarta', 'text'],
            ['contact', 'address_full', 'Alamat Lengkap Madrasah', 'Jl. Pendidikan Islam No. 45, Sleman, DI Yogyakarta 55281', 'textarea'],
            ['contact', 'service_hours', 'Jam Layanan', 'Senin – Jumat, 07.00 – 15.00 WIB', 'text'],
            ['contact', 'ppdb_hours', 'Jam Layanan PPDB', 'Pendaftaran Tahun Ajaran 2026/2027 dibuka setiap hari kerja pukul 07.30–14.30 WIB.', 'text'],
            ['contact', 'maps_embed_url', 'URL Embed Peta (Google Maps / OSM)', 'https://www.openstreetmap.org/export/embed.html?bbox=110.3500%2C-7.7650%2C110.4000%2C-7.7250&layer=mapnik&marker=-7.7450%2C110.3750', 'url'],
            // Social & SEO
            ['social', 'instagram_url', 'Tautan Instagram', 'https://instagram.com/madrasahalhikmah', 'url'],
            ['social', 'youtube_url', 'Tautan YouTube', 'https://youtube.com/@madrasahalhikmah', 'url'],
            ['social', 'facebook_url', 'Tautan Facebook', 'https://facebook.com/madrasahalhikmah', 'url'],
            ['seo', 'meta_description', 'Meta Deskripsi Default', 'Portal resmi Madrasah Al-Hikmah Yogyakarta. Berilmu, Berakhlak, Berprestasi. Informasi profil, program tahfidz, berita madrasah, dan PPDB Online.', 'textarea'],
        ];

        foreach ($settings as [$group, $key, $label, $value, $type]) {
            SiteSetting::setValue($key, $value, $group, $label, $type);
        }

        // 3. School Histories
        $histories = [
            ['2001', 'Pendirian Awal Madrasah', 'Didirikan oleh para tokoh masyarakat dan ulama setempat dengan 3 ruang kelas sederhana dan 48 peserta didik angkatan pertama.', 'navy', 1],
            ['2010', 'Pengembangan Kampus Terpadu & Program Tahfidz', 'Pembangunan gedung tiga lantai, masjid madrasah, serta peluncuran program unggulan Tahfidz Al-Qur\'an dan kelas bilingual.', 'royal', 2],
            ['2018', 'Meraih Akreditasi A & Juara KSM Nasional', 'Berhasil meraih predikat Akreditasi A (Unggul) dan mulai menorehkan prestasi di Kompetisi Sains Madrasah tingkat nasional.', 'teal', 3],
            ['2026', 'Transformasi Madrasah Digital', 'Mengimplementasikan pembelajaran berbasis teknologi, perpustakaan digital, serta sistem layanan PPDB dan akademik daring terintegrasi.', 'gold', 4],
        ];
        foreach ($histories as [$year, $title, $desc, $color, $order]) {
            SchoolHistory::updateOrCreate(
                ['year_label' => $year, 'title' => $title],
                ['description' => $desc, 'badge_color' => $color, 'sort_order' => $order, 'is_published' => true]
            );
        }

        // 4. Visions, Missions, & Core Values
        VisionMission::updateOrCreate(
            ['type' => 'vision', 'title' => 'Visi Madrasah'],
            [
                'description' => 'Terwujudnya Generasi Muslim yang Berilmu Amaliah, Berakhlakul Karimah, Cerdas, Terampil, dan Berprestasi di Tingkat Global.',
                'icon_name' => 'visibility',
                'accent_color' => 'navy',
                'sort_order' => 1,
                'is_published' => true,
            ]
        );

        $missions = [
            ['Pembelajaran Terpadu Berkualitas', 'Menyelenggarakan pendidikan yang memadukan sains modern, teknologi informasi, dan ilmu keislaman secara seimbang.', 'menu_book', 'royal', 1],
            ['Pembinaan Tahfidz & Ibadah', 'Membiasakan tilawah, hafalan Al-Qur\'an, dan pengamalan ibadah harian secara konsisten di lingkungan madrasah.', 'auto_stories', 'teal', 2],
            ['Pengembangan Prestasi & Bakat', 'Mendorong siswa berkompetisi secara sehat pada ajang akademik, olimpiade sains, bahasa, serta seni dan olahraga.', 'emoji_events', 'gold', 3],
            ['Kemitraan Orang Tua & Masyarakat', 'Membangun sinergi harmonis antara madrasah, wali murid, dan masyarakat dalam membentuk karakter peserta didik.', 'diversity_3', 'navy', 4],
        ];
        foreach ($missions as [$title, $desc, $icon, $color, $order]) {
            VisionMission::updateOrCreate(
                ['type' => 'mission', 'title' => $title],
                ['description' => $desc, 'icon_name' => $icon, 'accent_color' => $color, 'sort_order' => $order, 'is_published' => true]
            );
        }

        $coreValues = [
            ['Berilmu Amaliah', 'Menguasai ilmu pengetahuan umum dan agama lalu mengamalkannya dalam kehidupan sehari-hari.', 'school', 'royal', 1],
            ['Berakhlakul Karimah', 'Menjunjung adab Islami terhadap orang tua, guru, sesama siswa, dan lingkungan.', 'favorite', 'teal', 2],
            ['Berprestasi & Inovatif', 'Berani berinovasi dalam sains, teknologi, dan literasi dengan etos kerja unggul.', 'workspace_premium', 'gold', 3],
        ];
        foreach ($coreValues as [$title, $desc, $icon, $color, $order]) {
            VisionMission::updateOrCreate(
                ['type' => 'core_value', 'title' => $title],
                ['description' => $desc, 'icon_name' => $icon, 'accent_color' => $color, 'sort_order' => $order, 'is_published' => true]
            );
        }

        // 5. Organization Structures
        $orgRows = [
            [1, 'PEMBINA', 'Yayasan Pendidikan Islam Al-Hikmah', 'KH. Drs. Ridwan Syafi\'i', null, 'royal', 1],
            [1, 'MITRA STRATEGIS', 'Komite Madrasah', 'H. Ir. Bambang Setiawan', null, 'teal', 2],
            [2, 'KEPALA MADRASAH', 'Drs. H. Ahmad Fauzi, M.Pd.I', 'Pimpinan Tertinggi Madrasah Al-Hikmah', 'images/seed/principal-ahmad-fauzi.jpg', 'navy', 1],
            [3, 'WAKAMAD KURIKULUM', 'Ustadz Muhammad Yusuf, M.Pd', 'Pengembangan Akademik & Tahfidz', null, 'royal', 1],
            [3, 'WAKAMAD KESISWAAN', 'Ustadzah Siti Nurhaliza, S.Pd', 'OSIS, Ekstrakurikuler & Prestasi', null, 'royal', 2],
            [3, 'WAKAMAD SARPRAS', 'Hendra Wijaya, S.T', 'Fasilitas, Lab & Lingkungan', null, 'royal', 3],
            [3, 'KEPALA TATA USAHA', 'Dra. Ratna Dewi, M.M', 'Administrasi & Keuangan', null, 'royal', 4],
        ];
        foreach ($orgRows as [$level, $unit, $person, $desc, $photo, $color, $order]) {
            OrganizationStructure::updateOrCreate(
                ['level' => $level, 'unit_label' => $unit, 'person_name' => $person],
                ['role_description' => $desc, 'photo_path' => $photo, 'accent_color' => $color, 'sort_order' => $order, 'is_active' => true]
            );
        }

        // 6. Facilities
        $facilities = [
            ['Laboratorium Komputer & Sains Terpadu', 'laboratorium-komputer-sains', 'Dilengkapi 40 unit komputer terkoneksi internet berkecepatan tinggi, proyektor interaktif, dan perangkat praktikum IPA standar nasional.', 'images/seed/facility-computer-lab.jpg', '40 Unit PC & Lab IPA', 1],
            ['Masjid Kampus & Pusat Tahfidz', 'masjid-kampus-pusat-tahfidz', 'Masjid dua lantai berkapasitas 1.000 jamaah sebagai pusat ibadah, halaqah tahfidz pagi, dan kajian keislaman siswa.', 'images/seed/gallery-tahfidz-mosque.jpg', '1.000 Jamaah', 2],
            ['Perpustakaan Digital & Ruang Baca', 'perpustakaan-digital', 'Koleksi lebih dari 6.500 judul buku cetak, e-book, serta sudut baca nyaman yang mendorong budaya literasi madrasah.', 'images/seed/gallery-library.jpg', '6.500+ Koleksi', 3],
            ['Ruang Kelas Ber-AC & Taman Asri', 'ruang-kelas-taman-asri', 'Seluruh ruang kelas dilengkapi pendingin udara, smart TV pembelajaran, serta lingkungan hijau bebas asap rokok dengan CCTV 24 jam.', 'images/seed/gallery-campus-park.jpg', 'Smart Classroom', 4],
        ];
        foreach ($facilities as [$name, $slug, $desc, $img, $cap, $order]) {
            Facility::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'description' => $desc, 'image_path' => $img, 'capacity_label' => $cap, 'sort_order' => $order, 'is_published' => true]
            );
        }

        // 7. Academic Programs
        $programs = [
            ['Program Tahfidz Al-Qur\'an', 'program-tahfidz-al-quran', 'Pembinaan hafalan Al-Qur\'an bertahap dengan metode talaqqi, perbaikan tajwid, dan muroja\'ah harian.', 'Target minimal hafalan 3 Juz (Program Reguler) dan 6–10 Juz (Program Takhassus) dengan setoran harian serta ujian munaqosyah.', 'auto_stories', 'teal', 1],
            ['Pendidikan Agama Islam', 'pendidikan-agama-islam', 'Penguatan akidah, fiqih ibadah, akhlak karimah, dan sejarah peradaban Islam dalam keseharian siswa.', 'Pendalaman Akidah Akhlak, Fiqih Ibadah, Al-Qur\'an Hadits, Sejarah Kebudayaan Islam, serta pembiasaan shalat dhuha dan dzuhur berjamaah.', 'mosque', 'blue', 2],
            ['Sains dan Teknologi', 'sains-dan-teknologi', 'Pembelajaran STEM berbasis riset laboratorium, pengenalan koding, dan pembinaan olimpiade sains nasional.', 'Praktikum laboratorium IPA, informatika, dasar pemrograman, dan klub riset ilmiah remaja untuk ajang KSM dan OSN.', 'science', 'navy', 3],
            ['Bahasa Arab dan Inggris', 'bahasa-arab-dan-inggris', 'Program bilingual aktif melalui percakapan harian, pidato dua bahasa, dan pembiasaan literasi global.', 'Pembiasaan kosakata harian, muhadharah dua bahasa, dan kelas persiapan TOEFL/TOAFL untuk jenjang lanjutan.', 'translate', 'gold', 4],
            ['Literasi dan Numerasi', 'literasi-dan-numerasi', 'Penguatan nalar kritis, pemahaman bacaan, dan pemecahan masalah matematika secara terstruktur.', 'Penguatan logika matematika, analisis bacaan kritis, dan asesmen kompetensi minimum (AKMI) secara berkala.', 'calculate', 'blue', 5],
            ['Pengembangan Bakat dan Minat', 'pengembangan-bakat-minat', 'Ekstrakurikuler Pramuka, robotik, kaligrafi, hadroh, panahan, dan olahraga prestasi siswa.', '12 pilihan ekstrakurikuler: Pramuka, Robotik, Panahan, Kaligrafi, Hadroh, PMR, Futsal, dan Jurnalistik Siswa.', 'palette', 'teal', 6],
        ];
        foreach ($programs as [$title, $slug, $short, $full, $icon, $theme, $order]) {
            AcademicProgram::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $title,
                    'short_description' => $short,
                    'full_description' => $full,
                    'icon_name' => $icon,
                    'icon_theme' => $theme,
                    'show_on_home' => true,
                    'sort_order' => $order,
                    'is_active' => true,
                ]
            );
        }

        // 8. Teachers & Staff
        $teachers = [
            ['197804122005011002', 'Drs. H. Ahmad Fauzi, M.Pd.I', 'Kepala Madrasah', 'pimpinan', 'Manajemen Pendidikan Islam • 22 Tahun Mengabdi', 'images/seed/principal-ahmad-fauzi.jpg', 1],
            ['198506152011011004', 'Ustadz Muhammad Yusuf, M.Pd', 'Koordinator Tahfidz & PAI', 'pimpinan', 'Al-Qur\'an Hadits & Tahfidz Bersanad', 'images/seed/teacher-male.jpg', 2],
            ['198902182014022003', 'Ustadzah Siti Nurhaliza, S.Pd', 'Guru Matematika & Pembina KSM', 'guru', 'Matematika Terintegrasi & Olimpiade', 'images/seed/teacher-female.jpg', 3],
            ['198711052015011001', 'Ustadz Ridwan Hakim, Lc., M.A', 'Guru Bahasa Arab', 'guru', 'Alumni Al-Azhar Kairo • Pembina Muhadharah', 'images/seed/teacher-male.jpg', 4],
            ['199108202016032005', 'Nurul Hidayah, S.Si., M.Sc', 'Guru IPA & Robotik', 'guru', 'Kepala Laboratorium Sains Terpadu', 'images/seed/teacher-female.jpg', 5],
            ['199303142018012002', 'Aisyah Rahmawati, S.S', 'Guru Bahasa Inggris', 'guru', 'Pembina English Club & Literasi', 'images/seed/teacher-female.jpg', 6],
            ['198207092009022001', 'Dra. Ratna Dewi, M.M', 'Kepala Tata Usaha', 'tendik', 'Administrasi Akademik & Keuangan Madrasah', 'images/seed/teacher-female.jpg', 7],
            ['198609102012011003', 'Hendra Wijaya, S.T', 'Wakamad Sarana & Prasarana', 'pimpinan', 'Pengelolaan Fasilitas, Lab, & Infrastruktur IT', 'images/seed/teacher-male.jpg', 8],
        ];
        foreach ($teachers as [$nip, $name, $pos, $cat, $spec, $photo, $order]) {
            Teacher::updateOrCreate(
                ['full_name' => $name],
                [
                    'nip' => $nip,
                    'position' => $pos,
                    'category' => $cat,
                    'specialization' => $spec,
                    'photo_path' => $photo,
                    'sort_order' => $order,
                    'is_active' => true,
                ]
            );
        }

        // 9. Categories
        $catData = [
            ['post', 'Prestasi Siswa', 'prestasi-siswa', 'gold'],
            ['post', 'Kegiatan Islami', 'kegiatan-islami', 'teal'],
            ['post', 'Pembelajaran', 'pembelajaran', 'blue'],
            ['announcement', 'PPDB 2026/2027', 'ppdb-2026-2027', 'gold'],
            ['announcement', 'Akademik', 'akademik', 'blue'],
            ['announcement', 'Keagamaan', 'keagamaan', 'teal'],
            ['agenda', 'PPDB', 'ppdb', 'gold'],
            ['agenda', 'Akademik', 'akademik', 'blue'],
            ['agenda', 'Kegiatan Sekolah', 'kegiatan-sekolah', 'teal'],
            ['gallery', 'Pembelajaran', 'pembelajaran', 'blue'],
            ['gallery', 'Keagamaan', 'keagamaan', 'teal'],
            ['gallery', 'Ekstrakurikuler', 'ekstrakurikuler', 'navy'],
            ['gallery', 'Prestasi', 'prestasi', 'gold'],
            ['gallery', 'Lingkungan', 'lingkungan', 'blue'],
            ['document', 'Edaran & Panduan PPDB', 'edaran-panduan-ppdb', 'gold'],
            ['document', 'Kalender & Kurikulum', 'kalender-kurikulum', 'blue'],
            ['document', 'Tata Tertib & Layanan', 'tata-tertib-layanan', 'teal'],
        ];
        $cats = [];
        foreach ($catData as [$mod, $name, $slug, $style]) {
            $cats["$mod:$slug"] = Category::updateOrCreate(
                ['module_type' => $mod, 'slug' => $slug],
                ['name' => $name, 'badge_style' => $style]
            );
        }

        // 10. Posts (News & Articles)
        $posts = [
            [
                'category_id' => $cats['post:kegiatan-islami']->id,
                'title' => 'Peringatan Maulid Nabi & Pentas Seni Islami Bersama Siswa',
                'slug' => 'peringatan-maulid-nabi-pentas-seni-islami',
                'excerpt' => 'Ratusan siswa mengikuti tausiyah kebangsaan, pembacaan shalawat, dan lomba kaligrafi di aula utama madrasah.',
                'content' => '<p><strong>SLEMAN</strong> — Suasana khidmat sekaligus semarak menyelimuti aula utama Madrasah Al-Hikmah dalam rangkaian Peringatan Maulid Nabi Muhammad SAW yang dirangkai dengan Pentas Seni Islami tahunan.</p><p>Acara diawali dengan pembacaan ayat suci Al-Qur\'an oleh santri program Tahfidz, dilanjutkan tausiyah keteladanan akhlak Rasulullah SAW, penampilan grup hadroh madrasah, serta perlombaan kaligrafi antar kelas.</p><p>Melalui momentum ini, madrasah mengajak seluruh peserta didik meneladani akhlakul karimah Nabi Muhammad SAW baik dalam menuntut ilmu maupun bermuamalah sehari-hari.</p>',
                'thumbnail_path' => 'images/seed/news-maulid.jpg',
                'published_at' => '2026-12-06 09:00:00',
            ],
            [
                'category_id' => $cats['post:prestasi-siswa']->id,
                'title' => 'Tim Olimpiade Madrasah Raih Medali Emas KSM Tingkat Provinsi',
                'slug' => 'tim-olimpiade-madrasah-raih-medali-emas-ksm-provinsi',
                'excerpt' => 'Tiga delegasi madrasah berhasil menjuarai bidang Matematika Terintegrasi dan IPA dalam Kompetisi Sains Madrasah.',
                'content' => '<p><strong>SLEMAN</strong> — Delegasi siswa Madrasah Al-Hikmah kembali menorehkan prestasi membanggakan pada ajang Kompetisi Sains Madrasah (KSM) tingkat provinsi yang diselenggarakan akhir pekan lalu.</p><p>Tiga peserta didik berhasil membawa pulang dua medali emas dan satu medali perak untuk kategori Matematika Terintegrasi dan Ilmu Pengetahuan Alam Terpadu. Capaian ini merupakan hasil pembinaan intensif selama enam bulan bersama tim guru pembimbing olimpiade.</p><p>Kepala Madrasah Drs. H. Ahmad Fauzi, M.Pd.I menyampaikan apresiasi tinggi atas kerja keras para siswa, doa orang tua, dan dedikasi pembina. "Semoga prestasi ini menjadi inspirasi bagi seluruh siswa untuk terus berilmu, berakhlak, dan berprestasi," ujarnya.</p>',
                'thumbnail_path' => 'images/seed/news-ksm.jpg',
                'published_at' => '2026-11-29 10:30:00',
            ],
            [
                'category_id' => $cats['post:pembelajaran']->id,
                'title' => 'Praktik Ibadah Amaliyah & Eksperimen Sains Terpadu Kelas Unggulan',
                'slug' => 'praktik-ibadah-amaliyah-eksperimen-sains-terpadu',
                'excerpt' => 'Pembelajaran aktif memadukan praktik shalat berjamaah, fiqih keseharian, dan proyek sains berbasis teknologi.',
                'content' => '<p><strong>SLEMAN</strong> — Siswa kelas unggulan Madrasah Al-Hikmah melaksanakan pembelajaran terpadu yang memadukan penguatan praktik ibadah amaliyah di masjid kampus dengan eksperimen sains terapan di laboratorium terpadu.</p><p>Kegiatan ini dirancang agar peserta didik mampu melihat keselarasan antara nilai-nilai keislaman dan penguasaan sains modern dalam memecahkan persoalan kehidupan nyata.</p>',
                'thumbnail_path' => 'images/seed/news-science-ibadah.jpg',
                'published_at' => '2026-11-18 08:15:00',
            ],
            [
                'category_id' => $cats['post:kegiatan-islami']->id,
                'title' => 'Halaqah Tahfidz Pagi: Menjaga Hafalan Al-Qur\'an Sebelum Jam Pelajaran',
                'slug' => 'halaqah-tahfidz-pagi-menjaga-hafalan-al-quran',
                'excerpt' => 'Pembiasaan setoran hafalan dan muroja\'ah bersama musyrif bersanad membentuk ketenangan hati siswa.',
                'content' => '<p>Setiap pagi pukul 06.45 WIB, serambi Masjid Kampus Madrasah Al-Hikmah dipenuhi lantunan ayat suci Al-Qur\'an dalam program Halaqah Tahfidz Pagi sebelum pembelajaran akademik dimulai.</p>',
                'thumbnail_path' => 'images/seed/gallery-tahfidz-mosque.jpg',
                'published_at' => '2026-11-10 07:30:00',
            ],
        ];
        foreach ($posts as $post) {
            Post::updateOrCreate(
                ['slug' => $post['slug']],
                array_merge($post, [
                    'author_id' => $adminHumas->id,
                    'author_display_name' => 'Tim Humas Madrasah',
                    'status' => 'published',
                    'meta_description' => $post['excerpt'],
                ])
            );
        }

        // 11. Announcements
        $announcements = [
            [
                'category_id' => $cats['announcement:ppdb-2026-2027']->id,
                'title' => 'Pembukaan Pendaftaran Gelombang I Jalur Prestasi & Reguler',
                'slug' => 'pembukaan-pendaftaran-gelombang-i-ppdb',
                'summary' => 'Calon peserta didik baru dapat mengisi formulir daring dan mengunggah berkas mulai 15 Desember 2026 hingga 31 Januari 2027.',
                'cta_label' => 'Daftar',
                'cta_url' => '/ppdb',
                'valid_until' => '2027-01-31',
                'status' => 'active',
                'is_pinned' => true,
                'published_date' => '2026-12-10',
            ],
            [
                'category_id' => $cats['announcement:akademik']->id,
                'title' => 'Jadwal Penilaian Akhir Semester Ganjil & Pembagian Rapor',
                'slug' => 'jadwal-penilaian-akhir-semester-ganjil-pembagian-rapor',
                'summary' => 'Pembagian rapor semester ganjil dilaksanakan bersama orang tua/wali pada Sabtu, 19 Desember 2026.',
                'cta_label' => null,
                'cta_url' => null,
                'valid_until' => '2026-12-20',
                'status' => 'active',
                'is_pinned' => false,
                'published_date' => '2026-12-04',
            ],
            [
                'category_id' => $cats['announcement:keagamaan']->id,
                'title' => 'Ujian Munaqosyah Tahfidz Juz 30 & Juz 29 Semester Ini',
                'slug' => 'ujian-munaqosyah-tahfidz-juz-30-dan-29',
                'summary' => 'Daftar peserta munaqosyah serta pembagian ruang uji telah tersedia di papan pengumuman madrasah.',
                'cta_label' => null,
                'cta_url' => null,
                'valid_until' => '2026-12-15',
                'status' => 'archived',
                'is_pinned' => false,
                'published_date' => '2026-11-28',
            ],
        ];
        foreach ($announcements as $ann) {
            Announcement::updateOrCreate(
                ['slug' => $ann['slug']],
                array_merge($ann, ['author_id' => $superAdmin->id])
            );
        }

        // 12. Agendas
        $agendas = [
            [$cats['agenda:ppdb']->id, 'Pembukaan Portal PPDB Online Gelombang I', 'pembukaan-portal-ppdb-online-gelombang-i', '2026-12-15', 'Pukul 08.00 WIB', 'Portal PPDB Online & Sekretariat Madrasah', 'gold', 1],
            [$cats['agenda:akademik']->id, 'Pembagian Rapor Semester Ganjil & Parenting Islami', 'pembagian-rapor-semester-ganjil-parenting-islami', '2026-12-19', 'Pukul 08.30 - 12.00 WIB', 'Ruang Kelas Masing-Masing', 'royal', 2],
            [$cats['agenda:kegiatan-sekolah']->id, 'Awal Masuk Semester Genap Tahun Ajaran 2026/2027', 'awal-masuk-semester-genap-2026-2027', '2027-01-04', 'Pukul 07.00 WIB', 'Lapangan Utama & Masjid Al-Hikmah', 'teal', 3],
        ];
        foreach ($agendas as [$catId, $title, $slug, $date, $time, $loc, $color, $order]) {
            Agenda::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $catId,
                    'title' => $title,
                    'event_date' => $date,
                    'time_label' => $time,
                    'location' => $loc,
                    'badge_color' => $color,
                    'is_published' => true,
                ]
            );
        }

        // 13. Galleries (Photos & Videos) & Seed Media Library
        $photos = [
            ['pembelajaran', 'Literasi Perpustakaan Digital', 'Kegiatan Pembelajaran', 'images/seed/gallery-library.jpg', 1],
            ['keagamaan', 'Halaqah Tahfidz Pagi', 'Kegiatan Keagamaan', 'images/seed/gallery-tahfidz-mosque.jpg', 2],
            ['ekstrakurikuler', 'Klub Robotik & Kepanduan', 'Ekstrakurikuler', 'images/seed/gallery-robotics.jpg', 3],
            ['prestasi', 'Juara Olimpiade Sains KSM', 'Prestasi Siswa', 'images/seed/news-ksm.jpg', 4],
            ['lingkungan', 'Taman & Selasar Belajar Asri', 'Lingkungan Madrasah', 'images/seed/gallery-campus-park.jpg', 5],
            ['lingkungan', 'Gedung Utama Kampus Terpadu', 'Lingkungan Madrasah', 'images/seed/campus-building.jpg', 6],
        ];
        foreach ($photos as [$catSlug, $title, $caption, $img, $order]) {
            Gallery::updateOrCreate(
                ['media_type' => 'photo', 'title' => $title],
                [
                    'category_id' => $cats["gallery:$catSlug"]->id,
                    'caption' => $caption,
                    'image_path' => $img,
                    'show_on_home' => true,
                    'sort_order' => $order,
                    'is_published' => true,
                ]
            );
        }

        $videos = [
            ['lingkungan', 'Profil Resmi Madrasah Al-Hikmah 2026', 'Tur virtual fasilitas belajar, program tahfidz, dan testimoni wali murid.', 'images/seed/campus-building.jpg', 'https://www.youtube.com/watch?v=aqz-KE-bpKQ', '04:32 Menit', 1],
            ['keagamaan', 'Semarak Maulid Nabi & Pentas Seni Islami', 'Cuplikan penampilan hadroh, pidato tiga bahasa, dan khataman Al-Qur\'an.', 'images/seed/news-maulid.jpg', 'https://www.youtube.com/watch?v=aqz-KE-bpKQ', '06:15 Menit', 2],
            ['ekstrakurikuler', 'Inovasi Siswa di Klub Robotik Madrasah', 'Dokumentasi perancangan robot line-follower oleh siswa kelas unggulan.', 'images/seed/gallery-robotics.jpg', 'https://www.youtube.com/watch?v=aqz-KE-bpKQ', '03:48 Menit', 3],
        ];
        foreach ($videos as [$catSlug, $title, $caption, $img, $videoUrl, $dur, $order]) {
            Gallery::updateOrCreate(
                ['media_type' => 'video', 'title' => $title],
                [
                    'category_id' => $cats["gallery:$catSlug"]->id,
                    'caption' => $caption,
                    'image_path' => $img,
                    'video_url' => $videoUrl,
                    'duration_label' => $dur,
                    'show_on_home' => false,
                    'sort_order' => $order,
                    'is_published' => true,
                ]
            );
        }

        $seedImageList = [
            'hero-students.jpg' => 'Siswa Madrasah Al-Hikmah di depan gedung utama',
            'campus-building.jpg' => 'Gedung utama kampus Madrasah Al-Hikmah',
            'principal-ahmad-fauzi.jpg' => 'Kepala Madrasah Drs. H. Ahmad Fauzi, M.Pd.I',
            'teacher-male.jpg' => 'Foto pendidik putra Madrasah Al-Hikmah',
            'teacher-female.jpg' => 'Foto pendidik putri Madrasah Al-Hikmah',
            'news-maulid.jpg' => 'Peringatan Maulid Nabi & Pentas Seni Islami',
            'news-ksm.jpg' => 'Tim Olimpiade KSM Madrasah Al-Hikmah',
            'news-science-ibadah.jpg' => 'Praktik Ibadah dan Sains Terpadu',
            'gallery-library.jpg' => 'Perpustakaan Digital Madrasah',
            'gallery-tahfidz-mosque.jpg' => 'Halaqah Tahfidz di Masjid Kampus',
            'gallery-robotics.jpg' => 'Klub Robotik dan Pramuka Siswa',
            'gallery-campus-park.jpg' => 'Taman dan selasar belajar madrasah',
            'facility-computer-lab.jpg' => 'Laboratorium Komputer dan Sains Terpadu',
        ];
        foreach ($seedImageList as $fileName => $alt) {
            $fullPath = public_path('images/seed/'.$fileName);
            $sizeKb = file_exists($fullPath) ? max(1, (int) round(filesize($fullPath) / 1024)) : 100;
            MediaFile::updateOrCreate(
                ['file_path' => 'images/seed/'.$fileName],
                [
                    'uploaded_by' => $superAdmin->id,
                    'title' => pathinfo($fileName, PATHINFO_FILENAME),
                    'file_name' => $fileName,
                    'mime_type' => 'image/jpeg',
                    'file_size_kb' => $sizeKb,
                    'alt_text' => $alt,
                ]
            );
        }

        // 14. Dynamic Pages (Halaman Website)
        $pages = [
            [
                'title' => 'Panduan & Persyaratan PPDB 2026/2027',
                'slug' => 'panduan-persyaratan-ppdb',
                'subtitle' => 'Ketentuan resmi pendaftaran peserta didik baru jalur Reguler, Prestasi Akademik, dan Tahfidz Al-Qur\'an.',
                'excerpt' => 'Ringkasan syarat berkas, jadwal observasi, dan tata cara pendaftaran online Madrasah Al-Hikmah.',
                'content' => '<h2>Persyaratan Umum Pendaftaran</h2><ul><li>Berusia sesuai ketentuan jenjang madrasah pada bulan Juli tahun ajaran berjalan.</li><li>Memiliki NISN aktif dan mengisi formulir pendaftaran daring dengan data yang sah.</li><li>Menyiapkan pindaian (PDF/JPG/PNG) Pas Foto 3x4, Kartu Keluarga, Akta Kelahiran, dan Rapor/SKL terakhir.</li></ul><h2>Tahapan Seleksi</h2><ol><li>Pengisian formulir daring & unggah dokumen melalui portal PPDB Online.</li><li>Verifikasi administrasi oleh panitia PPDB Madrasah.</li><li>Observasi kemampuan membaca Al-Qur\'an dan wawancara bersama orang tua/wali.</li><li>Pengumuman hasil seleksi melalui fitur Cek Status Pendaftaran.</li></ol>',
                'show_in_footer' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Tata Tertib & Budaya Islami Madrasah',
                'slug' => 'tata-tertib-budaya-madrasah',
                'subtitle' => 'Pedoman pembiasaan karakter, adab menuntut ilmu, dan kedisiplinan siswa Madrasah Al-Hikmah.',
                'excerpt' => 'Komitmen bersama mewujudkan lingkungan belajar yang aman, nyaman, bersih, dan Islami.',
                'content' => '<h2>Budaya 5S & Pembiasaan Harian</h2><p>Seluruh warga madrasah membiasakan Senyum, Salam, Sapa, Sopan, dan Santun serta melaksanakan shalat dhuha, tilawah pagi, dan shalat dzuhur berjamaah di masjid kampus.</p><h2>Kedisiplinan Akademik</h2><ul><li>Hadir di madrasah paling lambat pukul 06.55 WIB sebelum halaqah pagi dimulai.</li><li>Mengenakan seragam madrasah yang rapi, bersih, dan sesuai ketentuan syar\'i.</li><li>Menjaga kebersihan kelas, laboratorium, perpustakaan, serta lingkungan bebas asap rokok.</li></ul>',
                'show_in_footer' => true,
                'sort_order' => 2,
            ],
        ];
        foreach ($pages as $pg) {
            Page::updateOrCreate(
                ['slug' => $pg['slug']],
                array_merge($pg, ['is_published' => true, 'meta_description' => $pg['excerpt']])
            );
        }

        // 15. Official Public Documents (Generate real downloadable sample PDFs)
        $docs = [
            ['edaran-panduan-ppdb', 'Brosur & Panduan PPDB Madrasah Al-Hikmah 2026/2027', 'brosur-panduan-ppdb-2026-2027', 'Berisi informasi lengkap jalur pendaftaran, jadwal gelombang, rincian syarat berkas, dan alur daftar ulang.', 'documents/brosur-ppdb-2026-2027.pdf', '2026-12-10'],
            ['kalender-kurikulum', 'Kalender Pendidikan Madrasah Tahun Ajaran 2026/2027', 'kalender-pendidikan-2026-2027', 'Jadwal efektif pembelajaran, penilaian tengah/akhir semester, ujian munaqosyah tahfidz, dan hari libur nasional.', 'documents/kalender-pendidikan-2026-2027.pdf', '2026-11-25'],
            ['tata-tertib-layanan', 'Buku Saku Tata Tertib Peserta Didik & Orang Tua', 'buku-saku-tata-tertib-madrasah', 'Pedoman kedisiplinan, seragam madrasah, pembiasaan ibadah harian, dan tata cara perizinan siswa.', 'documents/buku-saku-tata-tertib.pdf', '2026-11-15'],
        ];
        foreach ($docs as [$catSlug, $title, $slug, $desc, $relPath, $pubDate]) {
            $pdfContent = $this->generateSimplePdf($title, 'Madrasah Al-Hikmah - Berilmu, Berakhlak, Berprestasi');
            Storage::disk('public')->put($relPath, $pdfContent);

            Document::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $cats["document:$catSlug"]->id,
                    'uploaded_by' => $superAdmin->id,
                    'title' => $title,
                    'description' => $desc,
                    'file_path' => $relPath,
                    'file_ext' => 'pdf',
                    'file_size_kb' => max(1, (int) ceil(strlen($pdfContent) / 1024)),
                    'published_date' => $pubDate,
                    'is_published' => true,
                ]
            );
        }

        // 16. PPDB Period & Sample Registrations
        $period = PpdbPeriod::updateOrCreate(
            ['academic_year' => '2026/2027', 'wave_name' => 'Gelombang I'],
            [
                'start_date' => '2026-12-01',
                'end_date' => '2027-03-31',
                'quota' => 180,
                'description' => 'Pendaftaran Peserta Didik Baru Tahun Ajaran 2026/2027 jalur Reguler, Prestasi Akademik, dan Tahfidz Al-Qur\'an.',
                'is_active' => true,
            ]
        );

        $samples = [
            ['PPDB-2026-0142', 'Muhammad Fatih Al-farizi', '0134567891', '3404011205130001', 'L', 'Sleman', '2013-05-12', 'SDIT Bina Insani', 'tahfidz', 'H. Abdullah Malik', '081234560142', 'Jl. Kaliurang KM 8, Sleman, DIY', 'verified', 'Berkas lengkap, jadwal observasi Sabtu 09.00 WIB.'],
            ['PPDB-2026-0143', 'Aisyah Putri Azzahra', '0134567892', '3404015408130002', 'P', 'Yogyakarta', '2013-08-14', 'MI Negeri 1 Sleman', 'prestasi', 'Ibu Rahmawati Kusuma', '081234560143', 'Jl. Magelang KM 6, Sleman, DIY', 'pending', null],
            ['PPDB-2026-0144', 'Zaidan Pratama', '0134567893', '3404012211130003', 'L', 'Bantul', '2013-11-22', 'SDN Percobaan 2', 'reguler', 'Bapak Hendro Wibowo', '081234560144', 'Jl. Palagan Tentara Pelajar No. 18, Sleman', 'verified', 'Berkas telah diverifikasi panitia.'],
        ];
        foreach ($samples as [$regNo, $name, $nisn, $nik, $gender, $bp, $bd, $school, $track, $parent, $wa, $addr, $status, $notes]) {
            PpdbRegistration::updateOrCreate(
                ['registration_number' => $regNo],
                [
                    'period_id' => $period->id,
                    'verified_by' => $status === 'verified' ? $superAdmin->id : null,
                    'full_name' => $name,
                    'nisn' => $nisn,
                    'nik' => $nik,
                    'gender' => $gender,
                    'birth_place' => $bp,
                    'birth_date' => $bd,
                    'origin_school' => $school,
                    'track' => $track,
                    'parent_name' => $parent,
                    'whatsapp_number' => $wa,
                    'address' => $addr,
                    'status' => $status,
                    'verifier_notes' => $notes,
                    'verified_at' => $status === 'verified' ? now()->subDay() : null,
                ]
            );
        }

        // 17. Sample Contact Message
        ContactMessage::updateOrCreate(
            ['sender_name' => 'Ibu Kartika Sari', 'subject' => 'Informasi Jadwal Observasi PPDB'],
            [
                'sender_contact' => '081392001122',
                'message' => 'Assalamu\'alaikum, mohon informasi mengenai materi observasi baca Al-Qur\'an untuk jalur Tahfidz gelombang I.',
                'status' => 'unread',
            ]
        );
    }

    private function generateSimplePdf(string $title, string $subtitle): string
    {
        $safeTitle = str_replace(['(', ')', '\\'], '', $title);
        $safeSub = str_replace(['(', ')', '\\'], '', $subtitle);
        $stream = "BT\n/F1 16 Tf\n50 750 Td\n($safeTitle) Tj\n0 -28 Td\n/F1 11 Tf\n($safeSub) Tj\n0 -22 Td\n(Dokumen resmi portal Madrasah Al-Hikmah Sleman, DI Yogyakarta.) Tj\nET";
        $len = strlen($stream);

        return "%PDF-1.4\n"
            ."1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n"
            ."2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n"
            ."3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >> endobj\n"
            ."4 0 obj << /Length $len >> stream\n$stream\nendstream endobj\n"
            ."5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj\n"
            ."xref\n0 6\n0000000000 65535 f \n0000000009 00000 n \n0000000058 00000 n \n0000000115 00000 n \n0000000241 00000 n \n"
            ."trailer << /Size 6 /Root 1 0 R >>\nstartxref\n".(310 + $len)."\n%%EOF";
    }
}
