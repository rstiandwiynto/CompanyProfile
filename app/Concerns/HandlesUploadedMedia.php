<?php

namespace App\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait HandlesUploadedMedia
{
    /**
     * Store an uploaded file on the public disk and remove the previous uploaded file if applicable.
     */
    protected function replacePublicFile(UploadedFile $file, string $directory, ?string $previousPath = null): string
    {
        $this->deletePublicFileIfManaged($previousPath);

        return $file->store($directory, 'public');
    }

    /**
     * Delete a file from the public disk only if it was uploaded to storage (not a static assets/ path).
     */
    protected function deletePublicFileIfManaged(?string $path): void
    {
        if (ResolvesMediaUrl::isUploadedStoragePath($path) && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
