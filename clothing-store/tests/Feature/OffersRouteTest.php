<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Actions\PlaceOrderAction;
use App\Data\CartLineData;
use App\Data\CheckoutData;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Exceptions\OutOfStockException;
use App\Filament\Pages\OfferLandingPageSettings;
use App\Livewire\Storefront\OffersIndex;
use App\Models\Area;
use App\Models\Category;
use App\Models\Color;
use App\Models\Combo;
use App\Models\ComboItem;
use App\Models\District;
use App\Models\Offer;
use App\Models\OfferLandingPage;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\SizeChart;
use App\Models\User;
use App\Services\PricingService;
use App\Services\SettingsService;
use App\Services\StockService;
use Database\Seeders\AreaSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ColorSeeder;
use Database\Seeders\DeliveryZoneSeeder;
use Database\Seeders\DistrictSeeder;
use Database\Seeders\PageSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SettingsSeeder;
use Database\Seeders\SizeChartSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class OffersRouteTest extends TestCase
{
    use RefreshDatabase;

    protected District $district;

    protected Area $area;

    protected Color $colorRed;

    protected Color $colorBlue;

    protected SizeChart $sizeChart;

    protected Category $category;

    protected User $owner;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SettingsSeeder::class);
        $this->seed(PageSeeder::class);
        $this->seed(DistrictSeeder::class);
        $this->seed(AreaSeeder::class);
        $this->seed(DeliveryZoneSeeder::class);
        $this->seed(RolePermissionSeeder::class);
        $this->seed(CategorySeeder::class);
        $this->seed(ColorSeeder::class);
        $this->seed(SizeChartSeeder::class);

        app(SettingsService::class)->set('bkash_number', '01712345678', 'string', 'payments');
        app(SettingsService::class)->set('bkash_enabled', '1', 'bool', 'payments');
        app(SettingsService::class)->clearCache();

        $this->district = District::where('is_active', true)->where('zone', 'inside_dhaka')->firstOrFail();
        $this->area = Area::where('is_active', true)->where('district_id', $this->district->id)->firstOrFail();
        $this->category = Category::where('is_active', true)->whereNull('parent_id')->firstOrFail();
        $this->sizeChart = SizeChart::where('is_active', true)->firstOrFail();

        $colors = Color::where('is_active', true)->take(2)->get();
        $this->colorRed = $colors[0];
        $this->colorBlue = $colors[1] ?? $colors[0];

        $this->owner = User::factory()->create();
        $this->owner->assignRole('owner');

        RateLimiter::clear('checkout:'.sha1('127.0.0.1'));
    }

    protected function createProductWithVariant(string $name, int $price, int $stock = 10, ?int $compareAt = null): array
    {
        $product = Product::factory()->create([
            'category_id' => $this->category->id,
            'size_chart_id' => $this->sizeChart->id,
            'name' => $name,
            'price' => $price,
            'compare_at_price' => $compareAt,
            'is_active' => true,
        ]);

        $variant = ProductVariant::factory()->forProduct($product)->create([
            'size' => 'M',
            'color_id' => $this->colorRed->id,
            'stock' => $stock,
            'is_active' => true,
        ]);

        return [$product, $variant];
    }

    protected function createComboWithTwoItems(int $comboPrice, int $stock1 = 10, int $stock2 = 10): array
    {
        [$product1, $variant1] = $this->createProductWithVariant('Combo Shirt', 120000, $stock1);
        [$product2, $variant2] = $this->createProductWithVariant('Combo Pant', 150000, $stock2);

        $offer = Offer::create([
            'name' => 'Eid Combo Offer',
            'slug' => 'eid-combo-offer-'.uniqid(),
            'regular_price' => 270000,
            'offer_price' => $comboPrice,
            'is_active' => true,
            'is_combo' => true,
            'published_at' => now()->subDay(),
            'category_id' => $this->category->id,
        ]);

        $combo = Combo::create([
            'offer_id' => $offer->id,
            'name' => 'Eid Twin Combo',
            'slug' => 'eid-twin-combo-'.uniqid(),
            'combo_price' => $comboPrice,
            'individual_total_price' => 270000,
            'savings_amount' => max(0, 270000 - $comboPrice),
            'is_active' => true,
            'published_at' => now()->subDay(),
        ]);

        $item1 = ComboItem::create([
            'combo_id' => $combo->id,
            'product_id' => $product1->id,
            'product_variant_id' => $variant1->id,
            'quantity' => 1,
            'sort_order' => 1,
        ]);

        $item2 = ComboItem::create([
            'combo_id' => $combo->id,
            'product_id' => $product2->id,
            'product_variant_id' => null, // Customer chooses variant
            'quantity' => 1,
            'sort_order' => 2,
        ]);

        return [$combo, $item1, $item2, $variant1, $variant2];
    }

    public function test_unconfigured_or_unpublished_offers_landing_returns_404(): void
    {
        $this->get('/offers')->assertStatus(404);

        [$product] = $this->createProductWithVariant('Draft Promo Shirt', 100000);

        OfferLandingPage::create([
            'target_type' => OfferLandingPage::TARGET_PRODUCT,
            'product_id' => $product->id,
            'headline' => 'Unpublished Promo',
            'is_published' => false,
        ]);

        $this->get('/offers')->assertStatus(404);
    }

    public function test_admin_can_create_update_publish_and_switch_between_product_and_combo(): void
    {
        [$product] = $this->createProductWithVariant('Featured Panjabi', 180000, 15, 220000);
        [$combo] = $this->createComboWithTwoItems(210000);

        $this->actingAs($this->owner);

        // Create & publish with Product target
        Livewire::test(OfferLandingPageSettings::class)
            ->set('data.target_type', OfferLandingPage::TARGET_PRODUCT)
            ->set('data.product_id', $product->id)
            ->set('data.headline', 'Eid Exclusive Panjabi Offer')
            ->set('data.description', 'Limited stock promotional drop.')
            ->set('data.promo_content', '**Premium Cotton** with fast delivery.')
            ->set('data.regular_price_bdt', 2200)
            ->set('data.offer_price_bdt', 1490)
            ->set('data.youtube_url', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ')
            ->set('data.is_published', true)
            ->set('data.meta_title', 'Eid Panjabi Landing SEO')
            ->set('data.meta_description', 'Buy Eid Panjabi at promotional price.')
            ->call('save')
            ->assertHasNoErrors();

        $landing = OfferLandingPage::current();
        $this->assertNotNull($landing);
        $this->assertSame(OfferLandingPage::TARGET_PRODUCT, $landing->target_type);
        $this->assertSame($product->id, $landing->product_id);
        $this->assertNull($landing->combo_id);
        $this->assertTrue($landing->is_published);
        $this->assertSame(149000, $landing->offer_price);

        $this->get('/offers')
            ->assertStatus(200)
            ->assertSee('Eid Exclusive Panjabi Offer')
            ->assertSee('Featured Panjabi')
            ->assertSee('1,490.00')
            ->assertSee('Eid Panjabi Landing SEO');

        // Switch from Product to Combo (must clear product_id)
        Livewire::test(OfferLandingPageSettings::class)
            ->set('data.target_type', OfferLandingPage::TARGET_COMBO)
            ->set('data.combo_id', $combo->id)
            ->set('data.headline', 'Eid Twin Combo Deal')
            ->set('data.regular_price_bdt', 2700)
            ->set('data.offer_price_bdt', 1999)
            ->set('data.is_published', true)
            ->call('save')
            ->assertHasNoErrors();

        $landing->refresh();
        $this->assertSame(OfferLandingPage::TARGET_COMBO, $landing->target_type);
        $this->assertSame($combo->id, $landing->combo_id);
        $this->assertNull($landing->product_id);

        $this->get('/offers')
            ->assertStatus(200)
            ->assertSee('Eid Twin Combo Deal')
            ->assertSee('Combo Shirt')
            ->assertSee('Combo Pant')
            ->assertSee('1,999.00');

        // Switch back from Combo to Product (must clear combo_id)
        Livewire::test(OfferLandingPageSettings::class)
            ->set('data.target_type', OfferLandingPage::TARGET_PRODUCT)
            ->set('data.product_id', $product->id)
            ->set('data.headline', 'Back to Product Promo')
            ->call('save')
            ->assertHasNoErrors();

        $landing->refresh();
        $this->assertSame(OfferLandingPage::TARGET_PRODUCT, $landing->target_type);
        $this->assertSame($product->id, $landing->product_id);
        $this->assertNull($landing->combo_id);
    }

    public function test_product_same_page_checkout_works_with_cod_and_bkash(): void
    {
        [$product, $variant] = $this->createProductWithVariant('Promo Kurta', 180000, 10, 220000);

        $landing = OfferLandingPage::create([
            'target_type' => OfferLandingPage::TARGET_PRODUCT,
            'product_id' => $product->id,
            'headline' => 'Flash Offer Kurta',
            'regular_price' => 220000,
            'offer_price' => 140000,
            'is_published' => true,
        ]);

        // COD order (qty 2 => 2 * 140000 = 280000 + 7000 delivery = 287000)
        Livewire::test(OffersIndex::class, ['landing' => $landing])
            ->call('openCheckout')
            ->assertSet('showCheckout', true)
            ->set('quantity', 2)
            ->set('form.name', 'Rahim Uddin')
            ->set('form.phone', '01711223344')
            ->set('form.delivery_zone', 'inside_dhaka')
            ->set('form.district_id', (string) $this->district->id)
            ->set('form.area', 'Dhanmondi')
            ->set('form.address', 'House 12, Road 5')
            ->set('form.payment_method', 'cod')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertNoRedirect()
            ->assertSet('completedOrder.total', 287000)
            ->assertSee('Order Confirmed!');

        $codOrder = Order::firstOrFail();
        $this->assertSame(280000, $codOrder->subtotal);
        $this->assertSame(7000, $codOrder->delivery_charge);
        $this->assertSame(287000, $codOrder->total);
        $this->assertSame(PaymentMethod::Cod, $codOrder->payment_method);
        $this->assertSame(PaymentStatus::Unpaid, $codOrder->payment_status);

        $codItem = OrderItem::where('order_id', $codOrder->id)->firstOrFail();
        $this->assertSame(140000, $codItem->price);
        $this->assertSame(280000, $codItem->line_total);
        $this->assertSame($landing->id, $codItem->offer_landing_page_id);
        $this->assertSame(8, $variant->fresh()->stock);

        // Mutating landing offer price later must NOT mutate existing order snapshot
        $landing->update(['offer_price' => 99900]);
        $this->assertSame(140000, $codItem->fresh()->price);

        // bKash order (qty 1 => 99900 + 7000 delivery = 106900)
        Livewire::test(OffersIndex::class, ['landing' => $landing->fresh()])
            ->call('openCheckout')
            ->set('quantity', 1)
            ->set('form.name', 'Karim Ahmed')
            ->set('form.phone', '01811223344')
            ->set('form.district_id', (string) $this->district->id)
            ->set('form.area', 'Mirpur')
            ->set('form.address', 'Block C, Road 3')
            ->set('form.payment_method', 'bkash_send_money')
            ->set('form.bkash_sender', '01811223344')
            ->set('form.bkash_trxid', 'BK98765432')
            ->set('form.bkash_amount', '1069.00')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertNoRedirect()
            ->assertSet('completedOrder.total', 106900);

        $bkashOrder = Order::orderByDesc('id')->firstOrFail();
        $this->assertSame(PaymentMethod::BkashSendMoney, $bkashOrder->payment_method);
        $this->assertSame(PaymentStatus::AwaitingVerification, $bkashOrder->payment_status);
        $this->assertSame('BK98765432', $bkashOrder->bkash_trxid);
        $this->assertSame(106900, $bkashOrder->bkash_amount);
        $this->assertSame(7, $variant->fresh()->stock);
        $this->assertDatabaseHas('payments', [
            'order_id' => $bkashOrder->id,
            'bkash_trxid' => 'BK98765432',
            'amount' => 106900,
        ]);
    }

    public function test_combo_same_page_checkout_works_with_cod_and_bkash(): void
    {
        [$combo, $item1, $item2, $variant1, $variant2] = $this->createComboWithTwoItems(200000, 10, 10);

        $landing = OfferLandingPage::create([
            'target_type' => OfferLandingPage::TARGET_COMBO,
            'combo_id' => $combo->id,
            'headline' => 'Twin Combo Blast',
            'regular_price' => 270000,
            'offer_price' => 190000,
            'is_published' => true,
        ]);

        // COD combo order (qty 1 => 190000 + 7000 delivery = 197000)
        Livewire::test(OffersIndex::class, ['landing' => $landing])
            ->call('openCheckout')
            ->set("comboVariantSelections.{$item2->id}", $variant2->id)
            ->set('quantity', 1)
            ->set('form.name', 'Sadia Islam')
            ->set('form.phone', '01911223344')
            ->set('form.district_id', (string) $this->district->id)
            ->set('form.area', 'Uttara')
            ->set('form.address', 'Sector 7, House 9')
            ->set('form.payment_method', 'cod')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertNoRedirect()
            ->assertSet('completedOrder.total', 197000)
            ->assertSee('Order Confirmed!');

        $order = Order::firstOrFail();
        $this->assertSame(190000, $order->subtotal);
        $this->assertSame(197000, $order->total);
        $this->assertSame(2, $order->items()->count());
        $this->assertSame(190000, (int) $order->items()->sum('line_total'));
        $this->assertTrue($order->items->every(fn (OrderItem $i) => $i->combo_id === $combo->id && $i->offer_landing_page_id === $landing->id && $i->bundle_price === 190000));
        $this->assertSame(9, $variant1->fresh()->stock);
        $this->assertSame(9, $variant2->fresh()->stock);

        // bKash combo order
        Livewire::test(OffersIndex::class, ['landing' => $landing->fresh()])
            ->call('openCheckout')
            ->set('quantity', 1)
            ->set('form.name', 'Nadia Rahman')
            ->set('form.phone', '01611223344')
            ->set('form.district_id', (string) $this->district->id)
            ->set('form.area', 'Banani')
            ->set('form.address', 'Road 11, House 4')
            ->set('form.payment_method', 'bkash_send_money')
            ->set('form.bkash_sender', '01611223344')
            ->set('form.bkash_trxid', 'CMB1234567')
            ->set('form.bkash_amount', '1970.00')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertNoRedirect();

        $this->assertSame(8, $variant1->fresh()->stock);
        $this->assertSame(8, $variant2->fresh()->stock);
        $this->assertSame(OrderStatus::Pending, Order::orderByDesc('id')->firstOrFail()->status);
    }

    public function test_invalid_price_manipulation_is_rejected_server_side(): void
    {
        [$product, $variant] = $this->createProductWithVariant('Secure Price Shirt', 150000, 5);

        $landing = OfferLandingPage::create([
            'target_type' => OfferLandingPage::TARGET_PRODUCT,
            'product_id' => $product->id,
            'headline' => 'Secure Offer',
            'offer_price' => 120000,
            'is_published' => true,
        ]);

        $lines = collect([
            CartLineData::forVariant($variant->id, 1, $landing->id),
        ]);

        $tamperedData = CheckoutData::fromRequest([
            'name' => 'Attacker',
            'phone' => '01755667788',
            'district_id' => $this->district->id,
            'area' => 'Dhanmondi',
            'address' => 'Test Address',
            'payment_method' => 'cod',
            'idempotency_token' => 'tamper-test-1',
            'total' => 100, // Tampered 1.00 BDT instead of 1270.00 BDT
        ], $lines, '127.0.0.1');

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Price mismatch');

        app(PlaceOrderAction::class)->execute($tamperedData);
    }

    public function test_insufficient_component_stock_prevents_entire_combo_order_atomically(): void
    {
        [$combo, $item1, $item2, $variant1, $variant2] = $this->createComboWithTwoItems(200000, 10, 1);

        $landing = OfferLandingPage::create([
            'target_type' => OfferLandingPage::TARGET_COMBO,
            'combo_id' => $combo->id,
            'headline' => 'Atomic Stock Combo',
            'offer_price' => 180000,
            'is_published' => true,
        ]);

        $lines = collect([
            CartLineData::forCombo($combo->id, 2, $landing->id, $variant1->id, 2),
            CartLineData::forCombo($combo->id, 2, $landing->id, $variant2->id, 2),
        ]);

        $pricing = app(PricingService::class)->calculate($this->district->id, $this->area->id, null, 1, $lines);

        $data = CheckoutData::fromRequest([
            'name' => 'Combo Buyer',
            'phone' => '01799887766',
            'district_id' => $this->district->id,
            'area' => 'Gulshan',
            'address' => 'Road 1',
            'payment_method' => 'cod',
            'idempotency_token' => 'atomic-combo-1',
            'total' => $pricing['total'],
            'clear_cart' => false,
        ], $lines, '127.0.0.1');

        try {
            app(PlaceOrderAction::class)->execute($data);
            $this->fail('Expected OutOfStockException was not thrown.');
        } catch (OutOfStockException $e) {
            $this->assertStringContainsString((string) $variant2->id, $e->getMessage());
        }

        // Variant 1 MUST NOT be decremented when Variant 2 fails
        $this->assertSame(10, $variant1->fresh()->stock);
        $this->assertSame(1, $variant2->fresh()->stock);
        $this->assertSame(0, Order::count());
    }

    public function test_stock_is_not_double_reserved_on_last_item(): void
    {
        [$combo, $item1, $item2, $variant1, $variant2] = $this->createComboWithTwoItems(200000, 5, 1);

        $landing = OfferLandingPage::create([
            'target_type' => OfferLandingPage::TARGET_COMBO,
            'combo_id' => $combo->id,
            'headline' => 'Last Item Combo',
            'offer_price' => 180000,
            'is_published' => true,
        ]);

        $lines = collect([
            CartLineData::forCombo($combo->id, 1, $landing->id, $variant1->id, 1),
            CartLineData::forCombo($combo->id, 1, $landing->id, $variant2->id, 1),
        ]);

        $pricing = app(PricingService::class)->calculate($this->district->id, $this->area->id, null, 1, $lines);

        $firstOrder = app(PlaceOrderAction::class)->execute(CheckoutData::fromRequest([
            'name' => 'First Buyer',
            'phone' => '01711111111',
            'district_id' => $this->district->id,
            'area' => 'Dhanmondi',
            'address' => 'Address 1',
            'payment_method' => 'cod',
            'idempotency_token' => 'first-buyer-token',
            'total' => $pricing['total'],
            'clear_cart' => false,
        ], $lines, '127.0.0.1'));

        $this->assertNotNull($firstOrder);
        $this->assertSame(4, $variant1->fresh()->stock);
        $this->assertSame(0, $variant2->fresh()->stock);

        // Second attempt must fail without decrementing variant1 again or creating a second order
        $this->expectException(OutOfStockException::class);

        try {
            app(PlaceOrderAction::class)->execute(CheckoutData::fromRequest([
                'name' => 'Second Buyer',
                'phone' => '01822222222',
                'district_id' => $this->district->id,
                'area' => 'Dhanmondi',
                'address' => 'Address 2',
                'payment_method' => 'cod',
                'idempotency_token' => 'second-buyer-token',
                'total' => $pricing['total'],
                'clear_cart' => false,
            ], $lines, '127.0.0.1'));
        } finally {
            $this->assertSame(4, $variant1->fresh()->stock);
            $this->assertSame(0, $variant2->fresh()->stock);
            $this->assertSame(1, Order::count());
        }
    }

    public function test_offer_landing_with_custom_hero_image_does_not_duplicate_target_gallery(): void
    {
        Storage::fake('public');

        [$product] = $this->createProductWithVariant('Single Image Offer Product', 150000, 10);
        $product->addMedia(UploadedFile::fake()->image('product-photo.jpg', 600, 600))
            ->toMediaCollection('gallery');

        $heroPath = UploadedFile::fake()->image('custom-hero.jpg', 800, 800)
            ->store('offers-landing/hero', 'public');

        $landing = OfferLandingPage::create([
            'target_type' => OfferLandingPage::TARGET_PRODUCT,
            'product_id' => $product->id,
            'headline' => 'Custom Hero Only Offer',
            'hero_image' => $heroPath,
            'offer_price' => 129000,
            'is_published' => true,
        ]);

        $galleryWithHero = $landing->fresh(['product.media'])->getGalleryImages();
        $this->assertCount(1, $galleryWithHero);
        $this->assertStringContainsString($heroPath, $galleryWithHero[0]['large']);

        $this->get('/offers')
            ->assertOk()
            ->assertDontSee('aria-label="Offer gallery"', false);

        // When hero_image is cleared, it falls back to the product gallery
        $landing->update(['hero_image' => null]);

        $fallbackGallery = $landing->fresh(['product.media'])->getGalleryImages();
        $this->assertCount(1, $fallbackGallery);
        $this->assertStringContainsString('product-photo', $fallbackGallery[0]['large']);
    }
}
