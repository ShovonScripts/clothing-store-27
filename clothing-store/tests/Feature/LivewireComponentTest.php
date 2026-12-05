<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Storefront\ProductFilters;
use App\Livewire\Storefront\ProductGallery;
use App\Livewire\Storefront\VariantPicker;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductVariant;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ColorSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SettingsSeeder;
use Database\Seeders\SizeChartSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LivewireComponentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CategorySeeder::class);
        $this->seed(ColorSeeder::class);
        $this->seed(SizeChartSeeder::class);
    }

    public function test_variant_picker_can_mount(): void
    {
        $product = Product::factory()->create();

        Livewire::test(VariantPicker::class, ['product' => $product])
            ->assertStatus(200)
            ->assertSee($product->getDisplayNameAttribute());
    }

    public function test_product_gallery_can_mount(): void
    {
        $product = Product::factory()->create();

        Livewire::test(ProductGallery::class, ['product' => $product])
            ->assertStatus(200);
    }

    public function test_product_filters_can_mount(): void
    {
        Livewire::test(ProductFilters::class, ['categorySlug' => ''])
            ->assertStatus(200);
    }

    public function test_variant_picker_add_to_cart_and_buy_now_redirect_to_cart(): void
    {
        $this->seed(SettingsSeeder::class);
        $this->seed(RolePermissionSeeder::class);

        $product = Product::factory()->create([
            'short_description' => '<p>Premium cotton hoodie. Brushed fleece.</p>',
            'description' => '<p>Full HTML description.</p>',
            'is_active' => true,
        ]);

        $color = Color::where('is_active', true)->firstOrFail();
        $variant = ProductVariant::factory()->forProduct($product)->create([
            'size' => 'M',
            'color_id' => $color->id,
            'stock' => 10,
            'is_active' => true,
        ]);

        Livewire::test(VariantPicker::class, ['product' => $product])
            ->assertSee('Add to Cart')
            ->assertSee('Buy Now')
            ->call('addToCart')
            ->assertDispatched('added-to-cart-feedback')
            ->assertDispatched('cart-count-changed', count: 1)
            ->call('buyNow')
            ->assertRedirect(route('cart.page'));

        $this->assertSame(2, app(\App\Services\CartService::class)->count());

        $response = $this->get(route('product.show', $product->slug));
        $response->assertStatus(200)
            ->assertSee('Premium cotton hoodie. Brushed fleece.')
            ->assertDontSee('&lt;p&gt;Premium cotton hoodie.', false);
    }
}
