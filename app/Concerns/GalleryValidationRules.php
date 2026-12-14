<?php

namespace App\Concerns;

use App\Models\Gallery;
use Illuminate\Validation\Rule;

trait GalleryValidationRules
{
    /**
     * Shared gallery file validation rules based on media type (photo/video).
     *
     * @return array<string, array<int, mixed>>
     */
    protected function galleryRules(bool $fileRequired): array
    {
        $type = $this->input('type');

        $fileRules = [
            $fileRequired ? 'required' : 'nullable',
            'file',
        ];

        if ($type === Gallery::TYPE_VIDEO) {
            $fileRules[] = 'mimes:mp4,webm,mov';
            $fileRules[] = 'max:51200';
        } else {
            $fileRules[] = 'image';
            $fileRules[] = 'mimes:jpg,jpeg,png,webp';
            $fileRules[] = 'max:4096';
        }

        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'type' => ['required', Rule::in([Gallery::TYPE_PHOTO, Gallery::TYPE_VIDEO])],
            'file' => $fileRules,
            'is_featured' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function galleryMessages(): array
    {
        return [
            'file.required' => 'File foto atau video wajib diunggah.',
            'file.image' => 'File galeri foto harus berupa gambar yang valid.',
            'file.mimes' => 'Format file tidak didukung. Gunakan JPG/PNG/WEBP untuk foto atau MP4/WEBM/MOV untuk video.',
            'file.max' => 'Ukuran file melebihi batas maksimal (4 MB untuk foto, 50 MB untuk video).',
        ];
    }
}
