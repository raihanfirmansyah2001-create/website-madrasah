<?php

namespace App\Models\Concerns;

trait ResolvesAssetUrl
{
    protected function resolvePublicMediaUrl(?string $path, ?string $fallback = null): ?string
    {
        if (! $path) {
            return $fallback ? asset($fallback) : null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $clean = ltrim($path, '/');

        if (str_starts_with($clean, 'images/') || str_starts_with($clean, 'storage/')) {
            return asset($clean);
        }

        return asset('storage/'.$clean);
    }
}
