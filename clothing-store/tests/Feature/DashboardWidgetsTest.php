<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Filament\Widgets\BkashConfigBanner;
use App\Filament\Widgets\LowStockAlertsWidget;
use App\Filament\Widgets\PendingActionsWidget;
use App\Filament\Widgets\QuickMetricsWidget;
use App\Filament\Widgets\RecentOrders;
use App\Filament\Widgets\RevenueChartWidget;
use App\Filament\Widgets\StatsOverview;
use App\Models\Area;
use App\Models\Color;
use App\Models\Customer;
use App\Models\District;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\SettingsService;
use Database\Seeders\AreaSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ColorSeeder;
use Database\Seeders\DistrictSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SettingsSeeder;
use Database\Seeders\SizeChartSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardWidgetsTest extends TestCase
{
    use RefreshDatabase;

    protected User $owner;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SettingsSeeder::class);
        $this->seed(RolePermissionSeeder::class);
        $this->seed(DistrictSeeder::class);
        $this->seed(AreaSeeder::class);
        $this->seed(CategorySeeder::class);
        $this->seed(ColorSeeder::class);
        $this->seed(SizeChartSeeder::class);

        $this->owner = User::factory()->create(['is_active' => true]);
        $this->owner->assignRole('owner');
        $this->actingAs($this->owner);
    }

    public function test_all_dashboard_widgets_render_cleanly_with_pending_orders_and_null_price_low_stock_variants(): void
    {
        $district = District::firstOrFail();
        $area = Area::where('district_id', $district->id)->firstOrFail();
        $customer = Customer::create(['phone' => '01712345678', 'name' => 'Dashboard Customer']);

        $pendingBkashOrder = Order::create([
            'order_number' => '2612051111',
            'customer_id' => $customer->id,
            'subtotal' => 85000,
            'delivery_charge' => 7000,
            'discount' => 0,
            'total' => 92000,
            'status' => OrderStatus::Pending,
            'payment_method' => PaymentMethod::BkashSendMoney,
            'payment_status' => PaymentStatus::AwaitingVerification,
            'bkash_trxid' => 'TRX1234567',
            'bkash_sender' => '01712345678',
            'bkash_amount' => 92000,
            'shipping_name' => 'Dashboard Customer',
            'shipping_phone' => '01712345678',
            'shipping_district_id' => $district->id,
            'shipping_area_id' => $area->id,
            'shipping_address' => 'House 10, Gulshan',
        ]);

        $product = Product::factory()->create(['price' => 145000, 'is_active' => true]);
        $color = Color::where('is_active', true)->firstOrFail();
        $lowStockVariant = ProductVariant::factory()->forProduct($product)->create([
            'size' => 'M',
            'color_id' => $color->id,
            'price' => null,
            'stock' => 2,
            'is_active' => true,
        ]);

        Livewire::test(StatsOverview::class)->assertStatus(200);
        Livewire::test(QuickMetricsWidget::class)->assertStatus(200);
        Livewire::test(RevenueChartWidget::class)->assertStatus(200);
        Livewire::test(RecentOrders::class)
            ->assertCanSeeTableRecords([$pendingBkashOrder])
            ->assertSee('৳920.00');
        Livewire::test(PendingActionsWidget::class)
            ->assertCanSeeTableRecords([$pendingBkashOrder])
            ->assertSee('৳920.00');
        Livewire::test(LowStockAlertsWidget::class)
            ->assertCanSeeTableRecords([$lowStockVariant])
            ->assertSee('৳1,450.00');

        $this->get('/admin/orders')
            ->assertStatus(200)
            ->assertSee($pendingBkashOrder->order_number)
            ->assertSee('৳920.00');

        $this->get("/admin/orders/{$pendingBkashOrder->id}")
            ->assertStatus(200)
            ->assertSee($pendingBkashOrder->order_number)
            ->assertSee('৳920.00');

        $this->get("/admin/customers/{$customer->id}")
            ->assertStatus(200)
            ->assertSee('Dashboard Customer');
    }

    public function test_bkash_config_banner_visibility_tracks_configuration(): void
    {
        $settings = app(SettingsService::class);
        $settings->set('bkash_enabled', true, 'bool', 'payments');
        $settings->set('bkash_number', '01XXXXXXXXX', 'string', 'payments');
        $settings->clearCache();

        $this->assertTrue(BkashConfigBanner::canView());

        $settings->set('bkash_number', '01713993667', 'string', 'payments');
        $settings->clearCache();

        $this->assertFalse(BkashConfigBanner::canView());
    }

    public function test_all_admin_panel_routes_return_200(): void
    {
        foreach ([
            '/admin',
            '/admin/orders',
            '/admin/products',
            '/admin/categories',
            '/admin/colors',
            '/admin/size-charts',
            '/admin/banners',
            '/admin/combos',
            '/admin/combos/create',
            '/admin/offers',
            '/admin/offers/create',
            '/admin/coupons',
            '/admin/coupons/create',
            '/admin/customers',
            '/admin/delivery-zones',
            '/admin/districts',
            '/admin/pages',
            '/admin/users',
            '/admin/offer-landing-page-settings',
            '/admin/seo-manager',
            '/admin/settings-page',
        ] as $route) {
            $this->get($route)->assertStatus(200);
        }
    }
}
