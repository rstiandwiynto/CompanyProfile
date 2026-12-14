<?php

namespace App\Models;

use App\Concerns\HasEncryptedRouteKey;
use App\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasEncryptedRouteKey, HasFactory, ResolvesMediaUrl;

    public const TYPE_PHOTO = 'photo';

    public const TYPE_VIDEO = 'video';

    protected $fillable = [
        'title',
        'description',
        'type',
        'file_path',
        'is_featured',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
        ];
    }

    public function getFileUrlAttribute(): ?string
    {
        return $this->resolveMediaUrl($this->file_path);
    }

    public function isVideo(): bool
    {
        return $this->type === self::TYPE_VIDEO;
    }
}
