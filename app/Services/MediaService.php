<?php

namespace App\Services;

use App\Models\MediaFile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaService
{
    public static function storePublicFile(UploadedFile $file, string $folder = 'uploads', ?string $title = null, ?string $altText = null): string
    {
        $subDir = trim($folder, '/').'/'.now()->format('Y/m');
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'bin');
        $baseName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $fileName = ($baseName ?: 'file').'-'.Str::lower(Str::random(6)).'.'.$ext;

        $path = $file->storeAs($subDir, $fileName, 'public');

        MediaFile::create([
            'uploaded_by' => Auth::id(),
            'title' => $title ?? ($baseName ?: $fileName),
            'file_name' => $fileName,
            'file_path' => $path,
            'mime_type' => $file->getMimeType() ?? 'application/octet-stream',
            'file_size_kb' => max(1, (int) ceil(($file->getSize() ?: 1024) / 1024)),
            'alt_text' => $altText ?? $title ?? $baseName,
        ]);

        return $path;
    }

    public static function deletePublicPath(?string $path): void
    {
        if (! $path || str_starts_with($path, 'images/seed/')) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
