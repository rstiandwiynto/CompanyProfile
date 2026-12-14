<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCompanyProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin', 'editor') ?? false;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:200'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'hero_title' => ['nullable', 'string', 'max:255'],
            'hero_subtitle' => ['nullable', 'string', 'max:600'],
            'purpose' => ['required', 'string', 'max:2000'],
            'vision' => ['required', 'string', 'max:2000'],
            'mission' => ['required', 'string', 'max:5000'],
            'history' => ['nullable', 'string', 'max:10000'],
            'established_date' => ['nullable', 'string', 'max:80'],
            'founder' => ['nullable', 'string', 'max:120'],
            'outlets_count' => ['nullable', 'string', 'max:50'],
            'cities_count' => ['nullable', 'string', 'max:50'],
            'employees_count' => ['nullable', 'string', 'max:50'],
        ];
    }
}
