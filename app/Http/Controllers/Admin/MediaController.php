<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaFile;
use App\Services\ActivityLogger;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MediaController extends Controller
{
    public function index(Request $request): View
    {
        $query = MediaFile::with('uploader')->latest('id');
        if ($q = trim((string) $request->query('q', ''))) {
            $query->where(fn ($sub) => $sub->whereLike('title', "%$q%")->orWhereLike('file_name', "%$q%"));
        }

        $mediaFiles = $query->paginate(18)->withQueryString();

        return view('admin.media.index', compact('mediaFiles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx', 'max:5120'],
            'title' => ['nullable', 'string', 'max:180'],
            'alt_text' => ['nullable', 'string', 'max:220'],
        ]);

        MediaService::storePublicFile(
            $request->file('file'),
            'library',
            $data['title'] ?? null,
            $data['alt_text'] ?? null
        );

        ActivityLogger::log('media.upload', 'Mengunggah file ke Media Library');

        return redirect()->route('admin.media.index')->with('success', 'Berkas berhasil diunggah ke Media Library.');
    }

    public function update(Request $request, MediaFile $media): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'alt_text' => ['nullable', 'string', 'max:220'],
        ]);

        $media->update($data);

        return redirect()->route('admin.media.index')->with('success', 'Metadata media diperbarui.');
    }

    public function destroy(MediaFile $media): RedirectResponse
    {
        if (str_starts_with($media->file_path, 'images/seed/')) {
            return back()->withErrors(['media' => 'Aset bawaan sistem tidak dapat dihapus agar halaman seed tetap utuh.']);
        }

        MediaService::deletePublicPath($media->file_path);
        ActivityLogger::log('media.delete', "Menghapus media: {$media->file_name}", $media);
        $media->delete();

        return redirect()->route('admin.media.index')->with('success', 'File berhasil dihapus dari Media Library.');
    }
}
