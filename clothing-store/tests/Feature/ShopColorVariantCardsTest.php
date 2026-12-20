<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\Storefront\Shop;
use App\Livewire\Storefront\VariantPicker;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ShopColorVariantCardsTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Shop::clearFilterCaches();
        parent::tearDown();
    }

    #[Test]
    public function shop_renders_separate_cards_per_color_and_respects_color_filter(): void
    {
        $category = Category::factory()->create(['is_active' => true]);
        $black = Color::factory()->create(['name' => 'Black', 'hex' => '#000000', 'is_active' => true]);
        $olive = Color::factory()->create(['name' => 'Olive', 'hex' => '#556b2f', 'is_active' => true]);

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Classic Panjabi',
            'slug' => 'classic-panjabi',
            'is_active' => true,
            'published_at' => now(),
        ]);

        ProductVariant::factory()->forProduct($product)->create([
            'color_id' => $black->id,
            'size' => 'M',
            'stock' => 5,
            'is_active' => true,
        ]);

        ProductVariant::factory()->forProduct($product)->create([
            'color_id' => $olive->id,
            'size' => 'L',
            'stock' => 4,
            'is_active' => true,
        ]);

        $response = $this->get('/shop');
        $response->assertStatus(200);
        $response->assertSee('Classic Panjabi — Black');
        $response->assertSee('Classic Panjabi — Olive');
        $response->assertSee('/product/classic-panjabi?color='.$black->id);
        $response->assertSee('/product/classic-panjabi?color='.$olive->id);

        $filtered = $this->get('/shop?colors[0]='.$black->id);
        $filtered->assertStatus(200);
        $filtered->assertSee('Classic Panjabi — Black');
        $filtered->assertDontSee('Classic Panjabi — Olive');
    }

    #[Test]
    public function cart_add_json_returns_count_and_variant_picker_respects_color_query_param(): void
    {
        $category = Category::factory()->create(['is_active' => true]);
        $black = Color::factory()->create(['name' => 'Black', 'is_active' => true]);
        $olive = Color::factory()->create(['name' => 'Olive', 'is_active' => true]);

        $product = Product::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
            'published_at' => now(),
        ]);

        $blackVariant = ProductVariant::factory()->forProduct($product)->create([
            'color_id' => $black->id,
            'size' => 'M',
            'stock' => 5,
            'is_active' => true,
        ]);

        $oliveVariant = ProductVariant::factory()->forProduct($product)->create([
            'color_id' => $olive->id,
            'size' => 'L',
            'stock' => 5,
            'is_active' => true,
        ]);

        $this->postJson(route('cart.add'), [
            'variant_id' => $blackVariant->id,
            'quantity' => 1,
        ])->assertOk()->assertJson([
            'ok' => true,
            'count' => 1,
        ]);

        Livewire::withQueryParams(['color' => $olive->id])
            ->test(VariantPicker::class, ['product' => $product])
            ->assertSet('selectedColorId', $olive->id)
            ->assertSet('selectedVariantId', $oliveVariant->id);
    }
}
