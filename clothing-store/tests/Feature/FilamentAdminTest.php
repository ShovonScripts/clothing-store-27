<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use App\Services\SettingsService;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ColorSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SizeChartSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class FilamentAdminTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->seed(CategorySeeder::class);
        $this->seed(ColorSeeder::class);
        $this->seed(SizeChartSeeder::class);

        SettingsService::clearStaticCache();
        Cache::forget(SettingsService::CACHE_KEY);

        $this->admin = User::factory()->create()->assignRole('owner');
    }

    /** @test */
    public function admin_can_access_admin_dashboard(): void
    {
        $this->actingAs($this->admin, 'web')
            ->get('/admin')
            ->assertOk();
    }

    /** @test */
    public function admin_can_access_settings_page(): void
    {
        $this->actingAs($this->admin, 'web')
            ->get('/admin/settings-page')
            ->assertOk();
    }

    /** @test */
    public function admin_can_save_settings_and_cache_busted(): void
    {
        // Test SettingsService cache busting directly
        $settingsService = app(SettingsService::class);

        // Prime the cache
        $settingsService->get('bkash_number');
        $this->assertTrue(Cache::has('store_settings'));

        // Call clearCache directly to test cache busting
        $settingsService->clearCache();
        $this->assertFalse(Cache::has('store_settings'));

        // Verify settings can be saved and cache is busted
        $settingsService->set('bkash_number', '01712345678', 'string', 'payments');
        $this->assertFalse(Cache::has('store_settings'));

        $settingsService->set('delivery_inside_dhaka', '80', 'int', 'delivery');
        $this->assertFalse(Cache::has('store_settings'));

        // Verify settings can be retrieved
        $this->assertEquals('01712345678', $settingsService->get('bkash_number'));
        $this->assertEquals(80, $settingsService->get('delivery_inside_dhaka'));
    }

    /** @test */
    public function users_resource_access_control(): void
    {
        // Owner can access (200)
        $response = $this->actingAs($this->admin)->get('/admin/users');
        $this->assertEquals(200, $response->getStatusCode());
    }

    /** @test */
    public function owner_can_verify_bkash_payments(): void
    {
        $this->assertTrue($this->admin->can('verify_bkash_payments'));
        $this->assertTrue($this->admin->can('payments.verify'));
    }

    /** @test */
    public function owner_can_view_cost_price(): void
    {
        $this->assertTrue($this->admin->can('view_cost_price'));
    }
}
