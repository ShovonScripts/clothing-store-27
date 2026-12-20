<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Filament\Resources\Inventory\InventoryResource;
use App\Filament\Resources\Inventory\Pages\ListInventory;
use App\Filament\Resources\Inventory\Tables\InventoryTable;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\InventoryAdjustmentService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class InventoryManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    #[Test]
    public function owner_can_view_inventory_page_and_badge_counts_low_and_out_of_stock(): void
    {
        $owner = User::factory()->create();
        $owner->assignRole('owner');

        $category = Category::factory()->create(['is_active' => true]);
        $color = Color::factory()->create(['name' => 'Black', 'hex' => '#000000']);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Royal Panjabi',
            'is_active' => true,
        ]);

        ProductVariant::factory()->forProduct($product)->create([
            'color_id' => $color->id,
            'size' => 'M',
            'sku' => 'RP-BLK-M',
            'stock' => 20,
            'low_stock_threshold' => 5,
            'is_active' => true,
        ]);

        ProductVariant::factory()->forProduct($product)->create([
            'color_id' => $color->id,
            'size' => 'L',
            'sku' => 'RP-BLK-L',
            'stock' => 3,
            'low_stock_threshold' => 5,
            'is_active' => true,
        ]);

        ProductVariant::factory()->forProduct($product)->create([
            'color_id' => $color->id,
            'size' => 'XL',
            'sku' => 'RP-BLK-XL',
            'stock' => 0,
            'low_stock_threshold' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($owner);

        $this->get(InventoryResource::getUrl('index'))
            ->assertOk()
            ->assertSee('RP-BLK-M')
            ->assertSee('RP-BLK-L')
            ->assertSee('RP-BLK-XL');

        $this->assertSame('2', InventoryResource::getNavigationBadge());
    }

    #[Test]
    public function adjustment_service_updates_stock_atomically_clamps_zero_and_logs_activity(): void
    {
        $owner = User::factory()->create();
        $owner->assignRole('owner');

        $category = Category::factory()->create(['is_active' => true]);
        $product = Product::factory()->create(['category_id' => $category->id, 'is_active' => true]);
        $variant = ProductVariant::factory()->forProduct($product)->create([
            'sku' => 'SHIRT-NVY-L',
            'stock' => 5,
            'low_stock_threshold' => 4,
            'is_active' => true,
        ]);

        $service = app(InventoryAdjustmentService::class);

        $service->adjust($variant, 'add', 10, $owner, 'New shipment');
        $this->assertSame(15, $variant->fresh()->stock);

        $service->adjust($variant, 'subtract', 20, $owner, 'Count correction');
        $this->assertSame(0, $variant->fresh()->stock);

        $service->adjust($variant, 'set', 8, $owner, 'Final count', 3);
        $fresh = $variant->fresh();
        $this->assertSame(8, $fresh->stock);
        $this->assertSame(3, $fresh->low_stock_threshold);

        $logs = Activity::query()->where('log_name', 'inventory')->get();
        $this->assertCount(3, $logs);
        $this->assertSame('New shipment', $logs->first()->properties['reason']);
    }

    #[Test]
    public function livewire_inventory_quick_restock_and_bulk_restock_work(): void
    {
        $owner = User::factory()->create();
        $owner->assignRole('owner');

        $category = Category::factory()->create(['is_active' => true]);
        $product = Product::factory()->create(['category_id' => $category->id, 'is_active' => true]);
        $v1 = ProductVariant::factory()->forProduct($product)->create(['sku' => 'V1', 'stock' => 2, 'is_active' => true]);
        $v2 = ProductVariant::factory()->forProduct($product)->create(['sku' => 'V2', 'stock' => 0, 'is_active' => true]);

        $this->actingAs($owner);

        Livewire::test(ListInventory::class)
            ->callTableAction('quick_restock', $v1);

        $this->assertSame(7, $v1->fresh()->stock);

        Livewire::test(ListInventory::class)
            ->callTableBulkAction('bulk_restock', [$v1, $v2], data: [
                'quantity' => 10,
                'reason' => 'Factory restock',
            ]);

        $this->assertSame(17, $v1->fresh()->stock);
        $this->assertSame(10, $v2->fresh()->stock);
    }

    #[Test]
    public function csv_export_streams_variant_rows(): void
    {
        $category = Category::factory()->create(['name' => 'Panjabi']);
        $color = Color::factory()->create(['name' => 'Olive']);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Cotton Panjabi',
            'price' => 185000,
        ]);
        $variant = ProductVariant::factory()->forProduct($product)->create([
            'color_id' => $color->id,
            'size' => 'L',
            'sku' => 'CP-OLV-L',
            'stock' => 12,
        ]);

        $response = InventoryTable::streamCsv(collect([$variant->load(['product.category', 'color'])]));
        ob_start();
        $response->sendContent();
        $csv = (string) ob_get_clean();

        $this->assertStringContainsString('CP-OLV-L', $csv);
        $this->assertStringContainsString('Cotton Panjabi', $csv);
        $this->assertStringContainsString('1850.00', $csv);
    }
}
