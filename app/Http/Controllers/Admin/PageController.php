<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\ActivityLogger;
use App\Services\HtmlSanitizer;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        $pages = Page::orderBy('sort_order')->latest('id')->get();

        $corePages = [
            ['Beranda Utama', route('home'), 'Halaman utama portal dengan 9 section interaktif'],
            ['Profil Madrasah', route('profile'), 'Sambutan kepala madrasah & 6 kartu identitas NSM/NPSN'],
            ['Visi, Misi, & Nilai Inti', route('vision-mission'), 'Arah tujuan dan nilai karakter Islami'],
            ['Sejarah Madrasah', route('history'), 'Linimasa sejarah berdiri sejak 2001'],
            ['Struktur Organisasi', route('organization'), 'Bagan pimpinan & unit pengelola 3 level'],
            ['Fasilitas Madrasah', route('facilities'), 'Sarana dan prasarana kampus modern'],
            ['Program Akademik', route('academic'), 'Kurikulum Merdeka, Tahfidz, dan ekstrakurikuler'],
            ['Guru & Tenaga Kependidikan', route('teachers'), 'Direktori pendidik dan tenaga kependidikan'],
            ['Berita & Artikel', route('posts.index'), 'Portal kabar dan literasi madrasah'],
            ['Pengumuman Resmi', route('announcements'), 'Papan edaran dan informasi resmi'],
            ['Agenda Kegiatan', route('agendas'), 'Kalender kegiatan akademik & keagamaan'],
            ['Galeri Foto & Video', route('gallery.photos'), 'Dokumentasi foto & liputan video'],
            ['Pusat Dokumen Resmi', route('documents.index'), 'Brosur PPDB, kalender pendidikan, tata tertib'],
            ['PPDB Online', route('ppdb.register'), 'Formulir pendaftaran & cek status seleksi'],
            ['Kontak & Lokasi', route('contact'), 'Informasi kontak, peta, & kirim pesan'],
        ];

        return view('admin.pages.index', compact('pages', 'corePages'));
    }

    public function create(): View
    {
        return view('admin.pages.form', [
            'page' => new Page(['is_published' => true, 'show_in_footer' => true, 'sort_order' => 10]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePage($request);
        $bannerPath = null;
        if ($request->hasFile('banner')) {
            $bannerPath = MediaService::storePublicFile($request->file('banner'), 'pages', $data['title']);
        }

        $page = Page::create([
            'title' => $data['title'],
            'slug' => $this->uniqueSlug(! empty($data['slug']) ? $data['slug'] : $data['title']),
            'subtitle' => $data['subtitle'] ?? null,
            'excerpt' => ! empty($data['excerpt']) ? $data['excerpt'] : Str::limit(strip_tags($data['content']), 160),
            'content' => HtmlSanitizer::clean($data['content']),
            'banner_path' => $bannerPath,
            'show_in_footer' => $request->boolean('show_in_footer'),
            'is_published' => $request->boolean('is_published', true),
            'sort_order' => $data['sort_order'] ?? 0,
            'meta_description' => ! empty($data['excerpt']) ? $data['excerpt'] : Str::limit(strip_tags($data['content']), 160),
        ]);

        ActivityLogger::log('page.create', "Membuat halaman website: {$page->title}", $page);

        return redirect()->route('admin.pages.index')->with('success', 'Halaman website berhasil ditambahkan.');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.form', compact('page'));
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $data = $this->validatePage($request);
        $bannerPath = $page->banner_path;
        if ($request->hasFile('banner')) {
            MediaService::deletePublicPath($page->banner_path);
            $bannerPath = MediaService::storePublicFile($request->file('banner'), 'pages', $data['title']);
        }

        $page->update([
            'title' => $data['title'],
            'slug' => $this->uniqueSlug(! empty($data['slug']) ? $data['slug'] : $data['title'], $page->id),
            'subtitle' => $data['subtitle'] ?? null,
            'excerpt' => ! empty($data['excerpt']) ? $data['excerpt'] : Str::limit(strip_tags($data['content']), 160),
            'content' => HtmlSanitizer::clean($data['content']),
            'banner_path' => $bannerPath,
            'show_in_footer' => $request->boolean('show_in_footer'),
            'is_published' => $request->boolean('is_published'),
            'sort_order' => $data['sort_order'] ?? 0,
            'meta_description' => ! empty($data['excerpt']) ? $data['excerpt'] : Str::limit(strip_tags($data['content']), 160),
        ]);

        ActivityLogger::log('page.update', "Memperbarui halaman website: {$page->title}", $page);

        return redirect()->route('admin.pages.index')->with('success', 'Halaman website berhasil diperbarui.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        ActivityLogger::log('page.delete', "Menghapus halaman website: {$page->title}", $page);
        $page->delete();

        return redirect()->route('admin.pages.index')->with('success', 'Halaman website berhasil dihapus.');
    }

    private function validatePage(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:190'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:400'],
            'content' => ['required', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);
    }

    private function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'halaman';
        $slug = $base;
        $i = 1;
        while (Page::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = "$base-$i";
            $i++;
        }

        return $slug;
    }
}
