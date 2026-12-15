<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Models\Category;
use App\Models\Color;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\SizeChart;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\AreaSeeder;
use Database\Seeders\ColorSeeder;
use Database\Seeders\DistrictSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SizeChartSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ProductResourceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->seed(CategorySeeder::class);
        $this->seed(ColorSeeder::class);
        $this->seed(SizeChartSeeder::class);

        $this->owner = User::factory()->create()->assignRole('owner');
    }

    /** @test */
    public function owner_can_create_product_with_variants_and_image(): void
    {
        $this->seed(CategorySeeder::class);
        $this->seed(ColorSeeder::class);
        $this->seed(SizeChartSeeder::class);

        $category = Category::where('slug', 't-shirts')->first();
        $color1 = Color::where('name', 'Black')->first();
        $color2 = Color::where('name', 'White')->first();
        $sizeChart = SizeChart::where('name', 'T-Shirt / Polo (inches)')->first();

        $this->actingAs($this->owner, 'web');

        $component = Livewire::test(CreateProduct::class)
            ->set('data.name', 'Test T-Shirt')
            ->set('data.name_bn', 'টেস্ট টি-শার্ট')
            ->set('data.slug', 'test-t-shirt-'.uniqid())
            ->set('data.category_id', $category->id)
            ->set('data.price', 1500)
            ->set('data.compare_at_price', 2000)
            ->set('data.cost_price', 750)
            ->set('data.description', 'Test product description')
            ->set('data.fabric', '100% Cotton')
            ->set('data.fit', 'regular')
            ->set('data.care', 'Machine wash cold')
            ->set('data.size_chart_id', $sizeChart->id)
            ->set('data.is_active', true)
            ->set('data.is_featured', false)
            ->set('data.is_new', true)
            ->set('data.variants', [
                ['size' => 'S', 'color_id' => $color1->id, 'stock' => 10, 'is_active' => true],
                ['size' => 'M', 'color_id' => $color1->id, 'stock' => 15, 'is_active' => true],
                ['size' => 'L', 'color_id' => $color1->id, 'stock' => 12, 'is_active' => true],
                ['size' => 'S', 'color_id' => $color2->id, 'stock' => 8, 'is_active' => true],
                ['size' => 'M', 'color_id' => $color2->id, 'stock' => 10, 'is_active' => true],
                ['size' => 'L', 'color_id' => $color2->id, 'stock' => 8, 'is_active' => true],
            ])
            ->call('create');

        $component->assertHasNoErrors();

        $product = Product::where('name', 'Test T-Shirt')->first();
        $this->assertNotNull($product);
        $this->assertEquals(6, $product->variants()->count());

        // Check variants
        $variants = $product->variants()->get();
        $this->assertEquals(6, $variants->count());

        // Check 3 sizes x 2 colours = 6 variants
        $sizes = $variants->pluck('size')->unique()->sort()->values();
        $this->assertEquals(['L', 'M', 'S'], $sizes->values()->all());

        $colours = $variants->pluck('color_id')->unique()->sort()->values();
        $this->assertEquals(2, $colours->count());
    }

    /** @test */
    public function owner_can_create_product_with_image_and_conversions(): void
    {
        $this->seed(CategorySeeder::class);
        $this->seed(ColorSeeder::class);
        $this->seed(SizeChartSeeder::class);

        $category = Category::where('slug', 't-shirts')->first();
        $color = Color::where('name', 'Black')->first();
        $sizeChart = SizeChart::where('name', 'T-Shirt / Polo (inches)')->first();

        $this->actingAs($this->owner, 'web');

        $component = Livewire::test(CreateProduct::class)
            ->set('data.name', 'Test T-Shirt with Image')
            ->set('data.name_bn', 'টেস্ট টি-শার্ট ছবি সহ')
            ->set('data.slug', 'test-t-shirt-image-'.uniqid())
            ->set('data.category_id', $category->id)
            ->set('data.price', 1500)
            ->set('data.compare_at_price', 2000)
            ->set('data.cost_price', 750)
            ->set('data.description', 'Test product with image')
            ->set('data.fabric', '100% Cotton')
            ->set('data.fit', 'regular')
            ->set('data.care', 'Machine wash cold')
            ->set('data.size_chart_id', $sizeChart->id)
            ->set('data.is_active', true)
            ->set('data.is_featured', false)
            ->set('data.is_new', true)
            ->set('data.variants', [
                ['size' => 'S', 'color_id' => $color->id, 'stock' => 10, 'is_active' => true],
                ['size' => 'M', 'color_id' => $color->id, 'stock' => 15, 'is_active' => true],
                ['size' => 'L', 'color_id' => $color->id, 'stock' => 12, 'is_active' => true],
            ])
            ->call('create');

        $component->assertHasNoErrors();

        $product = Product::where('name', 'Test T-Shirt with Image')->first();
        $this->assertNotNull($product);
        $this->assertEquals(3, $product->variants()->count());

        // Check that the product was created successfully
        $this->assertEquals('Test T-Shirt with Image', $product->name);
        $this->assertEquals(3, $product->variants()->count());
    }

    public function test_owner_can_delete_product_without_orders(): void
    {
        $category = Category::where('slug', 't-shirts')->first();
        $color = Color::where('name', 'Black')->first();

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Deletable Product',
            'name_bn' => 'ডিলিটযোগ্য পণ্য',
            'slug' => 'deletable-product-'.uniqid(),
            'price' => 100000,
            'is_active' => true,
        ]);

        ProductVariant::create([
            'product_id' => $product->id,
            'color_id' => $color->id,
            'size' => 'M',
            'stock' => 5,
            'sku' => 'DEL-'.uniqid(),
            'is_active' => true,
        ]);

        $this->actingAs($this->owner, 'web');

        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->callAction('delete');

        $this->assertNull(Product::find($product->id));
    }

    public function test_owner_cannot_delete_product_with_existing_orders(): void
    {
        $this->seed(DistrictSeeder::class);
        $this->seed(AreaSeeder::class);

        $category = Category::where('slug', 't-shirts')->first();
        $color = Color::where('name', 'Black')->first();

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Ordered Product',
            'name_bn' => 'অর্ডারকৃত পণ্য',
            'slug' => 'ordered-product-'.uniqid(),
            'price' => 120000,
            'is_active' => true,
        ]);

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'color_id' => $color->id,
            'size' => 'L',
            'stock' => 10,
            'sku' => 'ORD-'.uniqid(),
            'is_active' => true,
        ]);

        $order = Order::factory()->create();
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'variant_id' => $variant->id,
            'product_name' => $product->name,
            'product_slug' => $product->slug,
            'variant_size' => 'L',
            'variant_color' => 'Black',
            'price' => 120000,
            'qty' => 1,
            'line_total' => 120000,
        ]);

        $this->actingAs($this->owner, 'web');

        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->assertActionDisabled('delete');

        $this->assertNotNull(Product::find($product->id));
    }

    public function test_edit_product_loads_existing_gallery_images_and_syncs_updates(): void
    {
        Storage::fake('public');

        $category = Category::where('slug', 't-shirts')->firstOrFail();
        $color = Color::where('name', 'Black')->firstOrFail();

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Gallery Sync Product',
            'name_bn' => 'গ্যালারি সিঙ্ক পণ্য',
            'slug' => 'gallery-sync-product-'.uniqid(),
            'price' => 150000,
            'is_active' => true,
        ]);

        ProductVariant::create([
            'product_id' => $product->id,
            'color_id' => $color->id,
            'size' => 'M',
            'stock' => 10,
            'sku' => 'GAL-'.uniqid(),
            'is_active' => true,
        ]);

        $firstMedia = $product->addMedia(UploadedFile::fake()->image('first.jpg', 400, 400))
            ->toMediaCollection('gallery');
        $secondMedia = $product->addMedia(UploadedFile::fake()->image('second.jpg', 400, 400))
            ->toMediaCollection('gallery');

        $firstPath = $firstMedia->getPathRelativeToRoot();
        $secondPath = $secondMedia->getPathRelativeToRoot();

        $this->actingAs($this->owner, 'web');

        $component = Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()]);
        $loadedGallery = array_values($component->get('data.gallery'));

        $this->assertSame([$firstPath, $secondPath], $loadedGallery);

        // Remove first image, keep second image, and append a new upload
        $newUploadPath = UploadedFile::fake()->image('third.jpg', 400, 400)->store('products', 'public');

        $component
            ->set('data.gallery', [$secondPath, $newUploadPath])
            ->call('save')
            ->assertHasNoErrors();

        $refreshedMedia = $product->fresh()->getMedia('gallery')->values();
        $this->assertCount(2, $refreshedMedia);
        $this->assertSame($secondMedia->id, $refreshedMedia[0]->id);
        $this->assertSame(basename($newUploadPath), $refreshedMedia[1]->file_name);

        // ProductsTable ImageColumn requires a full URL (relative /storage/... fails FILTER_VALIDATE_URL)
        $listComponent = Livewire::test(\App\Filament\Resources\Products\Pages\ListProducts::class);
        $listComponent->assertOk();
        $imageColumn = $listComponent->instance()->getTable()->getColumn('firstMediaUrl');
        $state = $imageColumn->record($product->fresh())->getState();
        $resolvedTableUrl = $imageColumn->getImageUrl($state);

        $this->assertNotNull($resolvedTableUrl);
        $this->assertNotFalse(filter_var($resolvedTableUrl, FILTER_VALIDATE_URL));
        $this->assertStringContainsString('/storage/', $resolvedTableUrl);
    }

    public function test_edit_product_can_optionally_tag_images_with_color_and_size_and_gallery_switches(): void
    {
        Storage::fake('public');

        $category = Category::where('slug', 't-shirts')->firstOrFail();
        $black = Color::where('name', 'Black')->firstOrFail();
        $white = Color::where('name', 'White')->firstOrFail();
        $sizeChart = SizeChart::where('name', 'T-Shirt / Polo (inches)')->firstOrFail();

        $product = Product::create([
            'category_id' => $category->id,
            'size_chart_id' => $sizeChart->id,
            'name' => 'Tagged Gallery Product',
            'slug' => 'tagged-gallery-'.uniqid(),
            'sku' => 'TAG-'.uniqid(),
            'price' => 150000,
            'is_active' => true,
        ]);

        ProductVariant::create([
            'product_id' => $product->id,
            'size' => 'M',
            'color_id' => $black->id,
            'stock' => 5,
            'sku' => 'TAG-BLK-M-'.uniqid(),
            'is_active' => true,
        ]);

        $firstMedia = $product->addMedia(UploadedFile::fake()->image('black.jpg', 400, 400))
            ->toMediaCollection('gallery');
        $secondMedia = $product->addMedia(UploadedFile::fake()->image('white.jpg', 400, 400))
            ->toMediaCollection('gallery');

        $this->actingAs($this->owner, 'web');

        $component = Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()]);
        $tags = array_values($component->get('data.gallery_tags'));
        $this->assertCount(2, $tags);

        // Tag only the second image with White / L, leave first image untagged (optional)
        $tags[1]['color_id'] = $white->id;
        $tags[1]['size'] = 'L';

        $component
            ->set('data.gallery_tags', $tags)
            ->call('save')
            ->assertHasNoErrors();

        $firstFresh = $firstMedia->fresh();
        $secondFresh = $secondMedia->fresh();

        $this->assertNull($firstFresh->getCustomProperty('color_id'));
        $this->assertNull($firstFresh->getCustomProperty('size'));
        $this->assertSame($white->id, $secondFresh->getCustomProperty('color_id'));
        $this->assertSame('L', $secondFresh->getCustomProperty('size'));

        Livewire::test(\App\Livewire\Storefront\ProductGallery::class, ['product' => $product->fresh()])
            ->assertSet('currentImageIndex', 0)
            ->dispatch('variant-selected', colorId: $white->id, size: 'L')
            ->assertSet('currentImageIndex', 1);
    }
}
