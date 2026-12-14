<?php

namespace App\Http\Requests\Admin;

use App\Concerns\GalleryValidationRules;
use Illuminate\Foundation\Http\FormRequest;

class UpdateGalleryRequest extends FormRequest
{
    use GalleryValidationRules;

    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin', 'editor') ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return $this->galleryRules(fileRequired: false);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return $this->galleryMessages();
    }
}
