<?php

namespace App\Models;

use App\Concerns\HasEncryptedRouteKey;
use App\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasEncryptedRouteKey, HasFactory, ResolvesMediaUrl;

    public const CATEGORY_SIGNATURE = 'signature';

    public const CATEGORY_PASTRY = 'pastry';

    public const CATEGORY_BEVERAGE = 'beverage';

    public const CATEGORY_DESSERT = 'dessert';

    /**
     * @var array<string, string>
     */
    public const CATEGORIES = [
        self::CATEGORY_SIGNATURE => 'Signature Coffee Bun',
        self::CATEGORY_PASTRY => 'Pastry & Croissant',
        self::CATEGORY_BEVERAGE => "Kopi'O & Minuman",
        self::CATEGORY_DESSERT => 'Ice Cream & Dessert',
    ];

    /**
     * @var array<string, string>
     */
    public const ART_TYPES = [
        'bun' => 'Coffee Bun',
        'crombo' => "Crombo'O",
        'croissant' => 'Croissant',
        'pastry' => 'Pastry',
        'coffee' => 'Kopi / Minuman',
        'tea' => 'Teh Segar',
        'icecream' => 'Ice Cream',
    ];

    protected $fillable = [
        'name',
        'category',
        'category_label',
        'price',
        'badge',
        'is_hot',
        'image',
        'art_type',
        'description',
        'aroma',
        'texture',
        'pairing',
        'is_active',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'is_hot' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->resolveMediaUrl($this->image);
    }

    /**
     * Format menu item for the frontend interactive menu showcase.
     *
     * @return array<string, mixed>
     */
    public function toShowcaseArray(): array
    {
        return [
            'id' => 'menu-'.$this->id,
            'name' => $this->name,
            'category' => $this->category,
            'categoryLabel' => $this->category_label,
            'price' => $this->price,
            'badge' => $this->badge ?: 'Menu Pilihan',
            'badgeHot' => $this->is_hot,
            'art' => $this->art_type ?: 'bun',
            'image' => $this->image_url,
            'desc' => $this->description,
            'aroma' => $this->aroma ?: 'Khas Roti\'O Indonesia',
            'texture' => $this->texture ?: 'Fresh From The Oven',
            'pairing' => $this->pairing ?: "Kopi'O Series",
        ];
    }
}
