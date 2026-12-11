<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Gallery;
use App\Services\ActivityLogger;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->query('type', 'all');
        $query = Gallery::with('category')->orderBy('sort_order')->orderByDesc('id');

        if (in_array($type, ['photo', 'video'], true)) {
            $query->where('media_type', $type);
        }

        $galleries = $query->paginate(12)->withQueryString();
        $categories = Category::where('module_type', 'gallery')->orderBy('name')->get();

        return view('admin.galleries.index', compact('galleries', 'categories', 'type'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'media_type' => ['required', 'in:photo,video'],
            'title' => ['required', 'string', 'max:180'],
            'caption' => ['nullable', 'string', 'max:500'],
            'video_url' => ['nullable', 'url', 'max:500', 'required_if:media_type,video'],
            'duration_label' => ['nullable', 'string', 'max:30'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072', 'required_if:media_type,photo'],
        ], [
            'image.required_if' => 'File foto wajib diunggah untuk item galeri foto.',
            'video_url.required_if' => 'URL video (YouTube/MP4) wajib diisi untuk galeri video.',
        ]);

        $imagePath = 'images/seed/campus-building.jpg';
        if ($request->hasFile('image')) {
            $imagePath = MediaService::storePublicFile($request->file('image'), 'galleries', $data['title']);
        }

        $gallery = Gallery::create([
            'category_id' => $data['category_id'],
            'media_type' => $data['media_type'],
            'title' => $data['title'],
            'caption' => $data['caption'] ?? null,
            'image_path' => $imagePath,
            'video_url' => $data['media_type'] === 'video' ? ($data['video_url'] ?? null) : null,
            'duration_label' => $data['media_type'] === 'video' ? (! empty($data['duration_label']) ? $data['duration_label'] : '03:00 Menit') : null,
            'show_on_home' => $request->boolean('show_on_home', true),
            'is_published' => true,
        ]);

        ActivityLogger::log('gallery.create', "Menambahkan item galeri ({$gallery->media_type}): {$gallery->title}", $gallery);

        return redirect()->route('admin.galleries.index')->with('success', 'Item galeri berhasil ditambahkan.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        ActivityLogger::log('gallery.delete', "Menghapus item galeri: {$gallery->title}", $gallery);
        MediaService::deletePublicPath($gallery->image_path);
        $gallery->delete();

        return redirect()->route('admin.galleries.index')->with('success', 'Item galeri berhasil dihapus.');
    }
}
