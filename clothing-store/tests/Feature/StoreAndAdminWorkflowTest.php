<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Filament\Pages\OfferLandingPageSettings;
use App\Filament\Resources\Banners\Pages\CreateBanner;
use App\Filament\Resources\Categories\Pages\CreateCategory;
use App\Filament\Resources\Combos\Pages\CreateCombo;
use App\Filament\Resources\Combos\Pages\EditCombo;
use App\Filament\Resources\Coupons\Pages\CreateCoupon;
use App\Filament\Resources\DeliveryZones\Pages\CreateDeliveryZone;
use App\Filament\Resources\Offers\Pages\CreateOffer;
use App\Filament\Resources\Offers\Pages\EditOffer;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Filament\Resources\Pages\Pages\CreatePage;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\SizeCharts\Pages\CreateSizeChart;
use App\Filament\Resources\SizeCharts\Pages\EditSizeChart;
use App\Livewire\Storefront\Checkout;
use App\Livewire\Storefront\TrackOrder;
use App\Livewire\Storefront\VariantPicker;
use App\Mail\OrderInvoiceMail;
use App\Models\Category;
use App\Models\Color;
use App\Models\Combo;
use App\Models\Coupon;
use App\Models\District;
use App\Models\Offer;
use App\Models\OfferLandingPage;
use App\Models\Order;
use App\Models\Page;
use App\Models\Product;
use App\Models\SizeChart;
use App\Models\User;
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
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class StoreAndAdminWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected User $owner;

    protected District $district;

    protected Color $color;

    protected SizeChart $sizeChart;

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

        $this->owner = User::factory()->create(['is_active' => true]);
        $this->owner->assignRole('owner');

        $this->district = District::where('is_active', true)->where('zone', 'inside_dhaka')->firstOrFail();
        $this->color = Color::where('is_active', true)->firstOrFail();
        $this->sizeChart = SizeChart::where('is_active', true)->firstOrFail();
    }

    #[Test]
    public function admin_can_create_and_edit_products_categories_banners_pages_coupons_offers_and_combos(): void
    {
        $this->actingAs($this->owner);

        // 1. Category (including public disk image upload + storefront rendering)
        Storage::fake('public');
        $categoryImage = UploadedFile::fake()->image('jackets.jpg', 800, 600);

        Livewire::test(CreateCategory::class)
            ->fillForm([
                'name' => 'Winter Jackets',
                'slug' => 'winter-jackets',
                'image_path' => $categoryImage,
                'sort_order' => 1,
                'is_active' => true,
                'show_on_home' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $category = Category::where('slug', 'winter-jackets')->firstOrFail();
        $this->assertNotEmpty($category->image_path);
        Storage::disk('public')->assertExists($category->image_path);
        $this->get('/categories')->assertOk()->assertSee('/storage/'.$category->image_path, false);

        // 2. Product Create & Edit (prices in BDT -> stored in minor units)
        Livewire::test(CreateProduct::class)
            ->fillForm([
                'category_id' => $category->id,
                'name' => 'Premium Bomber Jacket',
                'slug' => 'premium-bomber-jacket',
                'price' => 2450,
                'compare_at_price' => 3000,
                'cost_price' => 1200,
                'size_chart_id' => $this->sizeChart->id,
                'is_active' => true,
                'is_featured' => true,
                'is_new' => true,
                'variants' => [
                    ['size' => 'M', 'color_id' => $this->color->id, 'stock' => 12, 'is_active' => true],
                    ['size' => 'L', 'color_id' => $this->color->id, 'stock' => 8, 'is_active' => true],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $product = Product::where('slug', 'premium-bomber-jacket')->firstOrFail();
        $this->assertSame(245000, $product->price);
        $this->assertSame(300000, $product->compare_at_price);
        $this->assertSame(120000, $product->cost_price);
        $this->assertSame(2, $product->variants()->count());

        // Edit product: verify price loads as BDT (2450), variants load, and updating preserves & updates cleanly
        $existingVariant = $product->variants()->orderBy('id')->firstOrFail();

        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->assertSchemaStateSet([
                'price' => 2450.0,
                'compare_at_price' => 3000.0,
            ])
            ->fillForm([
                'price' => 2600,
                'variants' => [
                    [
                        'id' => $existingVariant->id,
                        'size' => $existingVariant->size,
                        'color_id' => $existingVariant->color_id,
                        'stock' => 15,
                        'sku' => $existingVariant->sku,
                        'is_active' => true,
                    ],
                    [
                        'size' => 'XL',
                        'color_id' => $this->color->id,
                        'stock' => 5,
                        'is_active' => true,
                    ],
                ],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $product->refresh();
        $this->assertSame(260000, $product->price);
        $this->assertSame(15, $existingVariant->fresh()->stock);
        $this->assertTrue($product->variants()->where('size', 'XL')->exists());

        // 3. Banner, Page, DeliveryZone
        $this->get('/admin/pages/create')->assertOk();
        Livewire::test(CreatePage::class)
            ->fillForm([
                'slug' => 'winter-care',
                'title' => 'Winter Care Guide',
                'body' => 'Dry clean recommended.',
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->get('/admin/delivery-zones/create')->assertOk();
        Livewire::test(CreateDeliveryZone::class)
            ->fillForm([
                'key' => 'express_dhaka',
                'name' => 'Express Dhaka',
                'charge' => 120,
                'free_over' => 3000,
                'est_days_min' => 1,
                'est_days_max' => 1,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        Livewire::test(CreateBanner::class)
            ->fillForm([
                'title' => 'Winter Sale Live',
                'placement' => 'home_primary',
                'sort_order' => 1,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        // 4. Coupon
        Livewire::test(CreateCoupon::class)
            ->fillForm([
                'code' => 'WINTER200',
                'name' => 'Winter 200 Off',
                'type' => 'fixed',
                'value' => 200,
                'min_order_amount' => 1000,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertNotNull(Coupon::where('code', 'WINTER200')->first());

        // 5. Offer Create & Edit
        Livewire::test(CreateOffer::class)
            ->fillForm([
                'name' => 'Flash Jacket Offer',
                'slug' => 'flash-jacket-offer',
                'category_id' => $category->id,
                'regular_price' => 3000,
                'offer_price' => 2200,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $offer = Offer::where('slug', 'flash-jacket-offer')->firstOrFail();
        $this->assertSame(300000, $offer->regular_price);
        $this->assertSame(220000, $offer->offer_price);
        $this->assertNotNull($offer->published_at);

        Livewire::test(EditOffer::class, ['record' => $offer->getRouteKey()])
            ->assertSchemaStateSet([
                'regular_price' => 3000.0,
                'offer_price' => 2200.0,
            ])
            ->fillForm([
                'offer_price' => 2100,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame(210000, $offer->fresh()->offer_price);

        // 6. Combo Create (without manually specifying offer_id) & Edit
        Livewire::test(CreateCombo::class)
            ->fillForm([
                'name' => 'Jacket + Tee Combo',
                'slug' => 'jacket-tee-combo',
                'combo_price' => 2800,
                'individual_total_price' => 3500,
                'is_active' => true,
                'items' => [
                    [
                        'product_id' => $product->id,
                        'product_variant_id' => $existingVariant->id,
                        'quantity' => 1,
                    ],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $combo = Combo::where('slug', 'jacket-tee-combo')->firstOrFail();
        $this->assertSame(280000, $combo->combo_price);
        $this->assertSame(350000, $combo->individual_total_price);
        $this->assertSame(70000, $combo->savings_amount);
        $this->assertNotNull($combo->offer_id);

        Livewire::test(EditCombo::class, ['record' => $combo->getRouteKey()])
            ->assertSchemaStateSet([
                'combo_price' => 2800.0,
                'individual_total_price' => 3500.0,
                'savings_amount' => 700.0,
            ])
            ->fillForm([
                'combo_price' => 2700,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $combo->refresh();
        $this->assertSame(270000, $combo->combo_price);
        $this->assertSame(80000, $combo->savings_amount);

        // 7. Offers Landing Page (/offers)
        Livewire::test(OfferLandingPageSettings::class)
            ->fillForm([
                'target_type' => OfferLandingPage::TARGET_COMBO,
                'combo_id' => $combo->id,
                'headline' => 'Special Combo Sale',
                'offer_price_bdt' => 2650,
                'regular_price_bdt' => 3500,
                'is_published' => true,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get('/offers')->assertOk()->assertSee('Special Combo Sale');

        // 8. Size Charts (Catalog -> Size Charts) & Size Guide Page (Content -> Pages)
        $this->get('/admin/size-charts')->assertOk();
        Livewire::test(CreateSizeChart::class)
            ->fillForm([
                'name' => 'Hoodie Measurements',
                'is_active' => true,
                'headers' => ['Size', 'Chest', 'Length'],
                'rows' => [
                    ['values' => 'M, 42, 28'],
                    ['values' => 'L, 44, 29'],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $createdChart = SizeChart::where('name', 'Hoodie Measurements')->firstOrFail();
        $this->assertSame(['Size', 'Chest', 'Length'], $createdChart->headers);
        $this->assertSame([['M', '42', '28'], ['L', '44', '29']], $createdChart->rows);

        Livewire::test(EditSizeChart::class, ['record' => $createdChart->getRouteKey()])
            ->fillForm([
                'rows' => [
                    ['values' => 'M, 42, 28'],
                    ['values' => 'L, 44, 29'],
                    ['values' => 'XL, 46, 30'],
                ],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertCount(3, $createdChart->fresh()->rows);

        $product->update(['size_chart_id' => $createdChart->id]);
        $this->get(route('product.show', $product->slug))
            ->assertOk()
            ->assertSee('Size Guide')
            ->assertSee('Size Chart')
            ->assertSee('46');

        $sizeGuidePage = Page::where('slug', 'size-guide')->firstOrFail();
        Livewire::test(EditPage::class, ['record' => $sizeGuidePage->getRouteKey()])
            ->fillForm([
                'title' => 'Updated Size Guide',
                'body' => '<p>Updated measurement instructions</p>',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get('/page/size-guide')
            ->assertOk()
            ->assertSee('Updated Size Guide')
            ->assertSee('Updated measurement instructions');
    }

    #[Test]
    public function customer_can_order_easily_and_admin_can_handle_full_order_lifecycle(): void
    {
        Mail::fake();

        $category = Category::where('is_active', true)->whereNull('parent_id')->firstOrFail();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'size_chart_id' => $this->sizeChart->id,
            'name' => 'Everyday Oxford Shirt',
            'price' => 150000, // ৳1,500.00
            'is_active' => true,
        ]);

        $variant = $product->variants()->create([
            'sku' => 'OXFORD-M-BLK',
            'size' => 'M',
            'color_id' => $this->color->id,
            'stock' => 10,
            'is_active' => true,
        ]);

        $coupon = Coupon::create([
            'code' => 'SHIRT100',
            'name' => 'Shirt 100 Off',
            'type' => 'fixed',
            'value' => 10000,
            'min_order_amount' => 50000,
            'is_active' => true,
        ]);

        // 1. Customer browses product and adds to cart
        $this->get(route('product.show', $product->slug))
            ->assertOk()
            ->assertSee('1,500.00');

        Livewire::test(VariantPicker::class, ['product' => $product])
            ->set('quantity', 2)
            ->call('addToCart')
            ->assertDispatched('open-cart');

        app(\App\Services\SettingsService::class)->set('bkash_enabled', true, 'bool', 'payments');
        app(\App\Services\SettingsService::class)->set('bkash_number', '01713993667', 'string', 'payments');

        // 2. Customer applies coupon, previews bilingual bKash guide + copy button, & checks out
        Livewire::test(Checkout::class)
            ->set('form.district_id', (string) $this->district->id)
            ->set('form.coupon_code', 'SHIRT100')
            ->call('applyCoupon')
            ->assertHasNoErrors('form.coupon_code')
            ->assertSet('pricing.subtotal', 300000)
            ->assertSet('pricing.discount', 10000)
            ->set('form.payment_method', 'bkash_send_money')
            ->assertSee('01713993667')
            ->assertSee('Copy Number / কপি করুন')
            ->assertSee('কীভাবে বিকাশে পেমেন্ট করবেন (বাংলা)')
            ->assertSee('How to Pay via bKash (English)')
            ->set('form.name', 'Rahim Mia')
            ->set('form.phone', '01799887766')
            ->set('form.email', 'rahim@example.com')
            ->set('form.area', 'Banani')
            ->set('form.address', 'Road 12, House 5')
            ->set('form.payment_method', 'cod')
            ->call('submit')
            ->assertRedirect();

        $order = Order::where('shipping_phone', '01799887766')->firstOrFail();
        $this->assertSame($coupon->id, $order->coupon_id);
        $this->assertSame(8, $variant->fresh()->stock);

        // Customer received PDF invoice email automatically
        Mail::assertSent(OrderInvoiceMail::class, fn (OrderInvoiceMail $mail) => $mail->hasTo('rahim@example.com'));

        // 3. Customer can view Order Success and download PDF invoice
        $this->get(route('order.success', $order))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Download PDF Invoice');

        $this->get(route('orders.invoice.customer-pdf', $order))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        // 4. Customer can track order and gets signed invoice download link
        Livewire::test(TrackOrder::class)
            ->set('orderNumber', $order->order_number)
            ->set('phone', '01799887766')
            ->call('track')
            ->assertSet('submitted', true)
            ->assertSee('Download PDF Invoice');

        // 5. Admin easily handles order in Filament (Sidebar badge -> ListOrders -> ViewOrder -> Approve -> Process -> Ship -> Deliver -> Collect COD -> Email PDF)
        $this->actingAs($this->owner);

        $this->assertSame('1', \App\Filament\Resources\Orders\OrderResource::getNavigationBadge());
        $this->assertSame('danger', \App\Filament\Resources\Orders\OrderResource::getNavigationBadgeColor());

        Livewire::test(ListOrders::class)
            ->assertCanSeeTableRecords([$order]);

        $order->items()->first()?->update(['image' => '/storage/products/test-shirt.jpg']);

        $this->get("/admin/orders/{$order->id}")
            ->assertOk()
            ->assertSee('/storage/products/test-shirt.jpg');

        Livewire::test(ViewOrder::class, ['record' => $order->getRouteKey()])
            ->callAction('approve')
            ->assertNotified()
            ->callAction('process')
            ->assertNotified()
            ->callAction('ship', [
                'courier' => 'Steadfast',
                'consignment_id' => 'SF-987654',
                'tracking_url' => 'https://steadfast.com.bd/t/SF-987654',
            ])
            ->assertNotified()
            ->callAction('deliver')
            ->assertNotified()
            ->callAction('collect_cod')
            ->assertNotified()
            ->callAction('email_invoice', [
                'email' => 'rahim@example.com',
            ])
            ->assertNotified();

        $order->refresh();
        $this->assertNull(\App\Filament\Resources\Orders\OrderResource::getNavigationBadge());
        $this->assertSame(OrderStatus::Delivered, $order->status);
        $this->assertSame(PaymentStatus::Paid, $order->payment_status);
        $this->assertSame('Steadfast', $order->courier);
        $this->assertSame('SF-987654', $order->consignment_id);

        // Admin can view printable invoice and download PDF invoice
        $this->get(route('orders.invoice', $order))
            ->assertOk()
            ->assertSee($order->getInvoiceNumber())
            ->assertSee('৳2,970.00');
        $this->get(route('orders.invoice.pdf', $order))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        // Admin can export orders CSV; unauthorized user receives 403
        $this->get(route('orders.export.csv'))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        $regularUser = User::factory()->create(['is_active' => true]);
        $this->actingAs($regularUser)
            ->get(route('orders.export.csv'))
            ->assertForbidden();
    }

    #[Test]
    public function all_admin_and_storefront_pages_render_and_settings_test_email_works(): void
    {
        $this->actingAs($this->owner);

        foreach ([
            '/admin',
            '/admin/orders',
            '/admin/products',
            '/admin/products/create',
            '/admin/categories',
            '/admin/categories/create',
            '/admin/coupons',
            '/admin/coupons/create',
            '/admin/offers',
            '/admin/offers/create',
            '/admin/combos',
            '/admin/combos/create',
            '/admin/offer-landing-page-settings',
            '/admin/banners',
            '/admin/banners/create',
            '/admin/pages',
            '/admin/pages/create',
            '/admin/delivery-zones',
            '/admin/delivery-zones/create',
            '/admin/size-charts',
            '/admin/size-charts/create',
            '/admin/customers',
            '/admin/users',
            '/admin/users/create',
            '/admin/colors',
            '/admin/districts',
            '/admin/seo-manager',
            '/admin/settings-page',
            '/admin/email-settings',
        ] as $adminPath) {
            $this->get($adminPath)->assertOk();
        }

        // ViewOffer and ViewCombo pages render with formatted BDT currency (divided by 100)
        $offer = Offer::create([
            'name' => 'View Offer Check',
            'name_bn' => 'ভিউ অফার',
            'slug' => 'view-offer-check',
            'type' => 'fixed',
            'regular_price' => 250000,
            'offer_price' => 199000,
            'is_active' => true,
            'is_featured' => true,
            'is_combo' => false,
        ]);

        $this->get("/admin/offers/{$offer->id}")
            ->assertOk()
            ->assertSee('৳2,500.00')
            ->assertSee('৳1,990.00');

        $combo = Combo::create([
            'offer_id' => $offer->id,
            'name' => 'View Combo Check',
            'name_bn' => 'ভিউ কম্বো',
            'slug' => 'view-combo-check',
            'combo_price' => 320000,
            'individual_total_price' => 400000,
            'is_active' => true,
            'is_featured' => true,
        ]);

        $this->get("/admin/combos/{$combo->id}")
            ->assertOk()
            ->assertSee('৳3,200.00')
            ->assertSee('৳4,000.00');

        // Saving Store settings works cleanly without touching Email & SMTP
        Storage::fake('public');
        $fakeLogo = UploadedFile::fake()->image('new-logo.png', 300, 100);

        Livewire::test(\App\Filament\Pages\SettingsPage::class)
            ->fillForm([
                'store_name' => 'R & M Fashion House',
                'bkash_number' => '01712345678',
                'announcement_enabled' => true,
                'announcement_text' => 'Eid Collection Live!',
                'store_logo' => $fakeLogo,
            ])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertNotified();

        $savedLogoPath = app(\App\Services\SettingsService::class)->get('store_logo');
        $this->assertNotEmpty($savedLogoPath);
        Storage::disk('public')->assertExists($savedLogoPath);

        $settingsResponse = $this->get('/admin/settings-page');
        $settingsResponse->assertOk();
        $csp = (string) $settingsResponse->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("img-src 'self' data: blob: https:;", $csp);
        $this->assertStringContainsString("worker-src 'self' blob:;", $csp);
        $this->assertStringContainsString("connect-src 'self' blob:", $csp);

        Mail::fake();
        Livewire::test(\App\Filament\Pages\EmailSettingsPage::class)
            ->fillForm([
                'mail_enabled' => true,
                'provider_preset' => 'gmail',
                'mail_username' => 'orders@example.com',
                'mail_password' => 'app-password-123',
                'mail_from_address' => 'orders@example.com',
                'mail_from_name' => 'R & M Fashion House',
            ])
            ->call('save')
            ->assertHasNoFormErrors()
            ->callAction('send_test_email', ['recipient' => 'owner@example.com'])
            ->assertNotified();

        foreach (['/', '/shop', '/categories', '/cart', '/checkout', '/track'] as $storePath) {
            $this->get($storePath)->assertOk();
        }
    }
}
