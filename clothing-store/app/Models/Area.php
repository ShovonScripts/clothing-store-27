<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Area extends Model
{
    protected $fillable = [
        'district_id',
        'name',
        'name_bn',
        'is_inside_city',
        'is_active',
    ];

    protected $casts = [
        'is_inside_city' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->name;
    }

    /**
     * Return an active area for the given district, creating a default Sadar
     * area on demand if the district is active but has no active areas yet.
     */
    public static function resolveDefaultForDistrict(int $districtId): ?self
    {
        if ($districtId <= 0) {
            return null;
        }

        $area = self::query()
            ->where('district_id', $districtId)
            ->where('is_active', true)
            ->first();

        if ($area) {
            return $area;
        }

        $district = District::query()
            ->where('id', $districtId)
            ->where('is_active', true)
            ->first();

        if (! $district) {
            return null;
        }

        return self::updateOrCreate(
            [
                'district_id' => $district->id,
                'name' => $district->name.' Sadar',
            ],
            [
                'name_bn' => ($district->name_bn ?: $district->name).' সদর',
                'is_inside_city' => $district->zone === 'inside_dhaka',
                'is_active' => true,
            ]
        );
    }
}
