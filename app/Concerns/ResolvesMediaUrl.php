<?php

namespace App\Concerns;

use Illuminate\Support\Str;

trait ResolvesMediaUrl
{
    /**
     * Resolve either a static public asset path or a storage-uploaded file path.
     */
    protected function resolveMediaUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        if (Str::startsWith($path, 'assets/')) {
            return asset($path);
        }

        return asset('storage/'.$path);
    }

    /**
     * Check whether the media file is stored on the public upload disk.
     */
    public static function isUploadedStoragePath(?string $path): bool
    {
        return filled($path) && ! Str::startsWith($path, ['http://', 'https://', 'assets/', '/']);
    }
}
