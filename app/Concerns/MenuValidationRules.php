<?php

namespace App\Concerns;

use App\Models\Menu;
use Illuminate\Validation\Rule;

trait MenuValidationRules
{
    /**
     * Shared validation rules for creating and updating menu items.
     *
     * @return array<string, array<int, mixed>>
     */
    protected function menuRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', Rule::in(array_keys(Menu::CATEGORIES))],
            'price' => ['required', 'integer', 'min:1000', 'max:10000000'],
            'badge' => ['nullable', 'string', 'max:50'],
            'is_hot' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'art_type' => ['nullable', Rule::in(array_keys(Menu::ART_TYPES))],
            'description' => ['required', 'string', 'max:1000'],
            'aroma' => ['nullable', 'string', 'max:160'],
            'texture' => ['nullable', 'string', 'max:160'],
            'pairing' => ['nullable', 'string', 'max:160'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function menuMessages(): array
    {
        return [
            'name.required' => 'Nama menu wajib diisi.',
            'category.required' => 'Kategori menu wajib dipilih.',
            'price.required' => 'Harga menu wajib diisi.',
            'price.integer' => 'Harga harus berupa angka bulat.',
            'price.min' => 'Harga minimal Rp 1.000.',
            'image.image' => 'File gambar menu harus berupa gambar yang valid.',
            'image.mimes' => 'Format gambar menu harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar menu maksimal 2 MB.',
            'description.required' => 'Deskripsi menu wajib diisi.',
        ];
    }
}
