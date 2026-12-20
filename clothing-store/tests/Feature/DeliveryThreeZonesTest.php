<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Filament\Pages\SettingsPage;
use App\Models\Area;
use App\Models\DeliveryZone;
use App\Models\District;
use App\Models\User;
use App\Services\DeliveryChargeService;
use App\Services\SettingsService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DeliveryThreeZonesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    #[Test]
    public function delivery_charge_service_calculates_all_three_zones_and_ignores_zero_free_threshold(): void
    {
        $settings = app(SettingsService::class);
        $settings->set('free_delivery_over', 0, 'int', 'delivery');
        $settings->set('delivery_inside_dhaka', 70, 'int', 'delivery');
        $settings->set('delivery_inside_khulna', 60, 'int', 'delivery');
        $settings->set('delivery_outside_dhaka', 130, 'int', 'delivery');
        $settings->clearCache();

        $dhaka = District::create(['name' => 'Dhaka', 'name_bn' => 'ঢাকা', 'zone' => 'inside_dhaka', 'is_active' => true]);
        $dhakaArea = Area::create(['district_id' => $dhaka->id, 'name' => 'Dhanmondi', 'name_bn' => 'ধানমন্ডি', 'is_inside_city' => true, 'is_active' => true]);

        $khulna = District::create(['name' => 'Khulna', 'name_bn' => 'খুলনা', 'zone' => 'inside_khulna', 'is_active' => true]);
        $khulnaArea = Area::create(['district_id' => $khulna->id, 'name' => 'Dighalia', 'name_bn' => 'দিঘলিয়া', 'is_inside_city' => true, 'is_active' => true]);

        $sylhet = District::create(['name' => 'Sylhet', 'name_bn' => 'সিলেট', 'zone' => 'outside_dhaka', 'is_active' => true]);
        $sylhetArea = Area::create(['district_id' => $sylhet->id, 'name' => 'Zindabazar', 'name_bn' => 'জিন্দাবাজার', 'is_inside_city' => true, 'is_active' => true]);

        $service = app(DeliveryChargeService::class);

        $this->assertSame('inside_dhaka', $service->getZone($dhaka->id, $dhakaArea->id));
        $this->assertSame(7000, $service->calculate($dhaka->id, $dhakaArea->id, 100000));

        $this->assertSame('inside_khulna', $service->getZone($khulna->id, $khulnaArea->id));
        $this->assertSame(6000, $service->calculate($khulna->id, $khulnaArea->id, 100000));

        // Even with is_inside_city=true, a non-Dhaka/non-Khulna district must resolve to outside_dhaka.
        $this->assertSame('outside_dhaka', $service->getZone($sylhet->id, $sylhetArea->id));
        $this->assertSame(13000, $service->calculate($sylhet->id, $sylhetArea->id, 100000));
    }

    #[Test]
    public function settings_page_syncs_all_three_delivery_zones(): void
    {
        $this->seed(\Database\Seeders\SettingsSeeder::class);
        $owner = User::factory()->create();
        $owner->assignRole('owner');
        $this->actingAs($owner);

        DeliveryZone::create(['key' => 'inside_dhaka', 'name' => 'Inside Dhaka', 'charge' => 70, 'est_days_min' => 1, 'est_days_max' => 2, 'is_active' => true]);
        DeliveryZone::create(['key' => 'inside_khulna', 'name' => 'Inside Khulna', 'charge' => 70, 'est_days_min' => 1, 'est_days_max' => 2, 'is_active' => true]);
        DeliveryZone::create(['key' => 'outside_dhaka', 'name' => 'Outside Dhaka', 'charge' => 130, 'est_days_min' => 2, 'est_days_max' => 5, 'is_active' => true]);

        Livewire::test(SettingsPage::class)
            ->set('data.delivery_inside_dhaka', 80)
            ->set('data.delivery_inside_khulna', 50)
            ->set('data.delivery_outside_dhaka', 140)
            ->call('save');

        $this->assertSame(80, DeliveryZone::where('key', 'inside_dhaka')->value('charge'));
        $this->assertSame(50, DeliveryZone::where('key', 'inside_khulna')->value('charge'));
        $this->assertSame(140, DeliveryZone::where('key', 'outside_dhaka')->value('charge'));
    }
}
