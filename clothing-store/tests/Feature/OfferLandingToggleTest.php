<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Filament\Pages\OfferLandingPageSettings;
use App\Models\Category;
use App\Models\OfferLandingPage;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class OfferLandingToggleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    #[Test]
    public function offers_link_and_page_hide_when_disabled_and_show_when_published(): void
    {
        $category = Category::factory()->create(['is_active' => true]);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Signature Denim Offer',
            'price' => 100000,
            'compare_at_price' => 155000,
            'is_active' => true,
        ]);
        ProductVariant::factory()->forProduct($product)->create(['stock' => 5, 'is_active' => true]);

        // Initially disabled
        $this->get('/')
            ->assertOk()
            ->assertDontSee('Products &amp; Combos', false);
        $this->get('/offers')->assertNotFound();

        // Publish offer landing page
        $landing = OfferLandingPage::create([
            'target_type' => OfferLandingPage::TARGET_PRODUCT,
            'product_id' => $product->id,
            'headline' => $product->name,
            'is_published' => true,
        ]);

        $this->assertTrue((bool) settings('offers_landing_enabled', false));
        $this->get('/')
            ->assertOk()
            ->assertSee('Products &amp; Combos', false);
        $this->get('/offers')
            ->assertOk()
            ->assertSee('Signature Denim Offer');

        // Turn OFF again
        $landing->update(['is_published' => false]);
        $this->assertFalse((bool) settings('offers_landing_enabled', false));
        $this->get('/')
            ->assertOk()
            ->assertDontSee('Products &amp; Combos', false);
        $this->get('/offers')->assertNotFound();
    }

    #[Test]
    public function selecting_product_auto_populates_offer_landing_fields(): void
    {
        $owner = User::factory()->create();
        $owner->assignRole('owner');
        $this->actingAs($owner);

        $category = Category::factory()->create(['is_active' => true]);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Woodland Denim Jeans',
            'short_description' => 'Premium denim cotton with 100% colour guarantee.',
            'price' => 149000,
            'compare_at_price' => 329000,
            'meta_title' => 'Woodland Denim SEO',
            'is_active' => true,
        ]);

        Livewire::test(OfferLandingPageSettings::class)
            ->set('data.target_type', OfferLandingPage::TARGET_PRODUCT)
            ->set('data.product_id', $product->id)
            ->assertSet('data.headline', 'Woodland Denim Jeans')
            ->assertSet('data.description', 'Premium denim cotton with 100% colour guarantee.')
            ->assertSet('data.regular_price_bdt', 3290.0)
            ->assertSet('data.offer_price_bdt', 1490.0)
            ->assertSet('data.meta_title', 'Woodland Denim SEO');
    }
}
