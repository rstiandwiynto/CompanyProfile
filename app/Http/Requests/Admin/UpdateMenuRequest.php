<?php

namespace App\Http\Requests\Admin;

use App\Concerns\MenuValidationRules;
use Illuminate\Foundation\Http\FormRequest;

class UpdateMenuRequest extends FormRequest
{
    use MenuValidationRules;

    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin', 'editor') ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return $this->menuRules();
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return $this->menuMessages();
    }
}
