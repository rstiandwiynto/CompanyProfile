<?php

namespace App\Concerns;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

trait HasEncryptedRouteKey
{
    /**
     * Encrypt the model's primary key into a URL-safe route key.
     */
    public function getRouteKey(): string
    {
        $encrypted = Crypt::encryptString((string) $this->getKey());

        return rtrim(strtr($encrypted, '+/', '-_'), '=');
    }

    /**
     * Resolve route binding by slug (when specified) or encrypted primary key.
     */
    public function resolveRouteBinding($value, $field = null): ?Model
    {
        if ($field !== null) {
            return parent::resolveRouteBinding($value, $field);
        }

        try {
            $padded = strtr((string) $value, '-_', '+/');
            $remainder = strlen($padded) % 4;
            if ($remainder > 0) {
                $padded .= str_repeat('=', 4 - $remainder);
            }

            $decryptedId = Crypt::decryptString($padded);
        } catch (DecryptException) {
            abort(404);
        }

        return $this->where($this->getRouteKeyName(), $decryptedId)->firstOrFail();
    }
}
