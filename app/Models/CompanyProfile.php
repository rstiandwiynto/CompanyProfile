<?php

namespace App\Models;

use App\Concerns\HasEncryptedRouteKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    use HasEncryptedRouteKey, HasFactory;

    protected $fillable = [
        'company_name',
        'tagline',
        'hero_title',
        'hero_subtitle',
        'purpose',
        'vision',
        'mission',
        'history',
        'established_date',
        'founder',
        'outlets_count',
        'cities_count',
        'employees_count',
    ];

    /**
     * Split mission lines into clean bullet items for display.
     *
     * @return array<int, string>
     */
    public function missionList(): array
    {
        $lines = preg_split('/\r\n|\r|\n/', (string) $this->mission) ?: [];

        return array_values(array_filter(array_map('trim', $lines)));
    }
}
