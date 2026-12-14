<?php

namespace App\Concerns;

trait PasswordValidationRules
{
    /**
     * Shared password validation rules: min 8 chars, uppercase, digit, symbol.
     *
     * @return array<int, string>
     */
    protected function passwordRules(bool $required = true): array
    {
        return [
            $required ? 'required' : 'nullable',
            'string',
            'min:8',
            'regex:/[A-Z]/',
            'regex:/[0-9]/',
            'regex:/[^A-Za-z0-9]/',
            'confirmed',
        ];
    }

    /**
     * Shared Indonesian error messages for strong password constraints.
     *
     * @return array<string, string>
     */
    protected function passwordMessages(): array
    {
        return [
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.regex' => 'Password wajib mengandung huruf kapital, angka, dan simbol.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ];
    }
}
