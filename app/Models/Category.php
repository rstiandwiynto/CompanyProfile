<?php

namespace App\Models;

use App\Concerns\HasEncryptedRouteKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasEncryptedRouteKey, HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    public function news(): HasMany
    {
        return $this->hasMany(News::class);
    }
}
