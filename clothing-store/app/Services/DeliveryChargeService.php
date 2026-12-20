<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Area;
use App\Models\DeliveryZone;
use App\Models\District;

class DeliveryChargeService
{
    /** @var array<int, ?District> */
    private array $districtCache = [];

    public function __construct(protected SettingsService $settings) {}

    public function calculate(int $districtId, int $areaId, int $subtotal): int
    {
        $district = $this->findDistrict($districtId);
        $area = Area::find($areaId);

        if (! $district || ! $area || (int) $area->district_id !== (int) $district->id) {
            return $this->settings->deliveryOutsideDhaka() * 100;
        }

        $zone = $this->resolveZone($district, $area);
        $deliveryZone = DeliveryZone::where('key', $zone)->where('is_active', true)->first();

        $charge = $deliveryZone?->charge ?? match ($zone) {
            'inside_dhaka' => $this->settings->deliveryInsideDhaka(),
            'inside_khulna' => $this->settings->deliveryInsideKhulna(),
            default => $this->settings->deliveryOutsideDhaka(),
        };

        $freeOver = $this->settings->freeDeliveryOver();
        if ($freeOver > 0 && $subtotal >= $freeOver) {
            return 0;
        }

        return $charge * 100;
    }

    public function getZone(int $districtId, int $areaId): string
    {
        return $this->resolveZone($this->findDistrict($districtId), Area::find($areaId));
    }

    private function findDistrict(int $districtId): ?District
    {
        if (! array_key_exists($districtId, $this->districtCache)) {
            $this->districtCache[$districtId] = District::find($districtId);
        }

        return $this->districtCache[$districtId];
    }

    private function resolveZone(?District $district, ?Area $area): string
    {
        if ($district?->zone === 'inside_khulna') {
            return 'inside_khulna';
        }

        if ($district?->zone === 'inside_dhaka') {
            return ($area && ! $area->is_inside_city) ? 'outside_dhaka' : 'inside_dhaka';
        }

        return 'outside_dhaka';
    }

    public function getEstimatedDays(int $districtId, int $areaId): array
    {
        $zone = $this->getZone($districtId, $areaId);
        $deliveryZone = DeliveryZone::where('key', $zone)->where('is_active', true)->first();
        $isCityZone = in_array($zone, ['inside_dhaka', 'inside_khulna'], true);

        return [
            'min' => $deliveryZone?->est_days_min ?? ($isCityZone ? 1 : 2),
            'max' => $deliveryZone?->est_days_max ?? ($isCityZone ? 2 : 5),
        ];
    }
}
