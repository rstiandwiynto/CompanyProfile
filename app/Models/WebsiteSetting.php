<?php

namespace App\Models;

use App\Concerns\HasEncryptedRouteKey;
use App\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteSetting extends Model
{
    use HasEncryptedRouteKey, HasFactory, ResolvesMediaUrl;

    protected $fillable = [
        'site_name',
        'site_tagline',
        'logo',
        'address',
        'email',
        'phone',
        'whatsapp_url',
        'operational_hours',
        'instagram_url',
        'tiktok_url',
        'facebook_url',
        'youtube_url',
        'website_url',
        'announcement_text',
    ];

    public function getLogoUrlAttribute(): ?string
    {
        return $this->resolveMediaUrl($this->logo);
    }
}
