<?php

use App\Http\Controllers\Admin\AcademicProgramController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AgendaController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\PpdbController as AdminPpdbController;
use App\Http\Controllers\Admin\ProfileSettingController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\PublicSite\HomeController;
use App\Http\Controllers\PublicSite\InformationController;
use App\Http\Controllers\PublicSite\InstitutionController;
use App\Http\Controllers\PublicSite\PpdbContactController;
use Illuminate\Support\Facades\Route;

// ==========================================
// PORTAL PUBLIK MADRASAH AL-HIKMAH
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/profil', [InstitutionController::class, 'profile'])->name('profile');
Route::get('/visi-misi', [InstitutionController::class, 'visionMission'])->name('vision-mission');
Route::get('/sejarah', [InstitutionController::class, 'history'])->name('history');
Route::get('/struktur-organisasi', [InstitutionController::class, 'organization'])->name('organization');
Route::get('/fasilitas', [InstitutionController::class, 'facilities'])->name('facilities');
Route::get('/program-akademik', [InstitutionController::class, 'academic'])->name('academic');
Route::get('/guru-tendik', [InstitutionController::class, 'teachers'])->name('teachers');
Route::get('/halaman/{slug}', [InstitutionController::class, 'page'])->name('pages.show');

Route::get('/berita', [InformationController::class, 'posts'])->name('posts.index');
Route::get('/berita/{slug}', [InformationController::class, 'showPost'])->name('posts.show');
Route::get('/pengumuman', [InformationController::class, 'announcements'])->name('announcements');
Route::get('/agenda', [InformationController::class, 'agendas'])->name('agendas');
Route::get('/galeri-foto', [InformationController::class, 'photos'])->name('gallery.photos');
Route::get('/galeri-video', [InformationController::class, 'videos'])->name('gallery.videos');
Route::get('/dokumen', [InformationController::class, 'documents'])->name('documents.index');
Route::get('/dokumen/{document}/unduh', [InformationController::class, 'downloadDocument'])->name('documents.download');
Route::get('/cari', [InformationController::class, 'search'])->name('search');

Route::get('/ppdb', [PpdbContactController::class, 'showPpdbForm'])->name('ppdb.register');
Route::post('/ppdb', [PpdbContactController::class, 'submitPpdb'])->middleware('throttle:10,1')->name('ppdb.store');
Route::get('/ppdb/bukti/{registrationNumber}', [PpdbContactController::class, 'showPpdbSuccess'])->name('ppdb.success');
Route::get('/ppdb/cek-status', [PpdbContactController::class, 'checkPpdbStatus'])->name('ppdb.check-status');

Route::get('/kontak', [PpdbContactController::class, 'showContact'])->name('contact');
Route::post('/kontak', [PpdbContactController::class, 'submitContact'])->middleware('throttle:8,1')->name('contact.store');

// ==========================================
// AUTENTIKASI ADMIN CMS
// ==========================================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.attempt');
        Route::get('/lupa-sandi', [AdminAuthController::class, 'showForgotPasswordForm'])->name('password.request');
        Route::post('/lupa-sandi', [AdminAuthController::class, 'sendResetLink'])->name('password.email');
        Route::get('/reset-sandi/{token}', [AdminAuthController::class, 'showResetPasswordForm'])->name('password.reset');
        Route::post('/reset-sandi', [AdminAuthController::class, 'resetPassword'])->name('password.update');
    });

    Route::post('/logout', [AdminAuthController::class, 'logout'])->middleware('auth')->name('logout');

    // ==========================================
    // PANEL ADMIN CMS TERPROTEKSI (RBAC)
    // ==========================================
    Route::middleware(['auth', 'active.user'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Konten & Akademik (Super Admin + Admin Humas)
        Route::middleware('role:super_admin,admin_humas')->group(function () {
            Route::resource('berita', PostController::class)->names('posts')->parameters(['berita' => 'post'])->except('show');
            Route::resource('kategori', CategoryController::class)->names('categories')->parameters(['kategori' => 'category'])->only(['index', 'store', 'update', 'destroy']);
            Route::resource('pengumuman', AnnouncementController::class)->names('announcements')->parameters(['pengumuman' => 'announcement'])->except('show');
            Route::resource('agenda', AgendaController::class)->names('agendas')->parameters(['agenda' => 'agenda'])->except('show');
            Route::resource('guru', TeacherController::class)->names('teachers')->parameters(['guru' => 'teacher'])->except('show');
            Route::resource('program-akademik', AcademicProgramController::class)->names('programs')->parameters(['program-akademik' => 'program'])->except('show');
            Route::resource('galeri', GalleryController::class)->names('galleries')->parameters(['galeri' => 'gallery'])->only(['index', 'store', 'destroy']);
            Route::resource('dokumen', DocumentController::class)->names('documents')->parameters(['dokumen' => 'document'])->only(['index', 'store', 'update', 'destroy']);
            Route::resource('media', MediaController::class)->names('media')->parameters(['media' => 'media'])->only(['index', 'store', 'update', 'destroy']);

            Route::get('/pesan-kontak', [ContactMessageController::class, 'index'])->name('messages.index');
            Route::patch('/pesan-kontak/{message}', [ContactMessageController::class, 'updateStatus'])->name('messages.update');
            Route::delete('/pesan-kontak/{message}', [ContactMessageController::class, 'destroy'])->name('messages.destroy');
        });

        // PPDB Management (Super Admin + Panitia PPDB)
        Route::middleware('role:super_admin,panitia_ppdb')->group(function () {
            Route::get('/ppdb', [AdminPpdbController::class, 'index'])->name('ppdb.index');
            Route::get('/ppdb/export', [AdminPpdbController::class, 'exportCsv'])->name('ppdb.export');
            Route::post('/ppdb-periode', [AdminPpdbController::class, 'storePeriod'])->name('ppdb.periods.store');
            Route::patch('/ppdb-periode/{period}/toggle', [AdminPpdbController::class, 'togglePeriod'])->name('ppdb.periods.toggle');
            Route::get('/ppdb/{registration}', [AdminPpdbController::class, 'show'])->name('ppdb.show');
            Route::patch('/ppdb/{registration}/status', [AdminPpdbController::class, 'updateStatus'])->name('ppdb.status');
            Route::get('/ppdb/dokumen/{document}/unduh', [AdminPpdbController::class, 'downloadDocument'])->name('ppdb.document.download');
        });

        // Kelembagaan, Halaman Website, Pengaturan, & Manajemen Admin (Super Admin Only)
        Route::middleware('role:super_admin')->group(function () {
            Route::get('/profil', [ProfileSettingController::class, 'index'])->name('profile.index');
            Route::put('/profil/identitas', [ProfileSettingController::class, 'updateIdentity'])->name('profile.identity.update');
            Route::post('/profil/sejarah', [ProfileSettingController::class, 'storeHistory'])->name('profile.history.store');
            Route::delete('/profil/sejarah/{history}', [ProfileSettingController::class, 'destroyHistory'])->name('profile.history.destroy');
            Route::post('/profil/visi-misi', [ProfileSettingController::class, 'storeVisionMission'])->name('profile.vision.store');
            Route::delete('/profil/visi-misi/{visionMission}', [ProfileSettingController::class, 'destroyVisionMission'])->name('profile.vision.destroy');
            Route::post('/profil/struktur', [ProfileSettingController::class, 'storeStructure'])->name('profile.structure.store');
            Route::delete('/profil/struktur/{structure}', [ProfileSettingController::class, 'destroyStructure'])->name('profile.structure.destroy');
            Route::post('/profil/fasilitas', [ProfileSettingController::class, 'storeFacility'])->name('profile.facility.store');
            Route::delete('/profil/fasilitas/{facility}', [ProfileSettingController::class, 'destroyFacility'])->name('profile.facility.destroy');

            Route::resource('halaman', PageController::class)->names('pages')->parameters(['halaman' => 'page'])->except('show');

            Route::get('/pengaturan', [SettingController::class, 'index'])->name('settings.index');
            Route::put('/pengaturan', [SettingController::class, 'update'])->name('settings.update');

            Route::resource('pengguna', UserController::class)->names('users')->parameters(['pengguna' => 'user'])->only(['index', 'store', 'update', 'destroy']);
            Route::get('/log-aktivitas', [ActivityLogController::class, 'index'])->name('logs.index');
        });
    });
});
