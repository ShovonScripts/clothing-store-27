<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\PaymentMethod;
use App\Filament\Resources\Coupons\Pages\CreateCoupon;
use App\Filament\Resources\Coupons\Pages\EditCoupon;
use App\Filament\Resources\Coupons\Pages\ListCoupons;
use App\Livewire\Storefront\Checkout;
use App\Livewire\Storefront\OffersIndex;
use App\Models\Color;
use App\Models\Coupon;
use App\Models\District;
use App\Models\OfferLandingPage;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\CartService;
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

class CouponResourceTest extends TestCase
{
    use RefreshDatabase;

    protected User $owner;

    protected User $staff;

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

        $this->staff = User::factory()->create(['is_active' => true]);
        $this->staff->assignRole('staff');
    }

    public function test_owner_can_create_edit_and_list_coupons_in_filament(): void
    {
        $this->actingAs($this->owner);

        $this->get('/admin/coupons')->assertStatus(200);
        $this->get('/admin/coupons/create')->assertStatus(200);

        Livewire::test(CreateCoupon::class)
            ->fillForm([
                'code' => '  save150 ',
                'name' => 'Flat 150 Off',
                'type' => 'fixed',
                'value' => 150,
                'min_order_amount' => 500,
                'usage_limit' => 50,
                'per_user_limit' => 2,
                'allowed_payment_methods' => [PaymentMethod::BkashSendMoney->value],
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $coupon = Coupon::where('code', 'SAVE150')->first();
        $this->assertNotNull($coupon);
        $this->assertSame('fixed', $coupon->type);
        $this->assertSame(15000, $coupon->value);
        $this->assertSame(50000, $coupon->min_order_amount);
        $this->assertSame([PaymentMethod::BkashSendMoney->value], $coupon->allowed_payment_methods);

        Livewire::test(ListCoupons::class)
            ->assertCanSeeTableRecords([$coupon]);

        Livewire::test(EditCoupon::class, ['record' => $coupon->getRouteKey()])
            ->assertSchemaStateSet([
                'code' => 'SAVE150',
                'value' => 150.0,
                'min_order_amount' => 500.0,
            ])
            ->fillForm([
                'type' => 'percentage',
                'value' => 15,
                'max_discount' => 300,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $coupon->refresh();
        $this->assertSame('percentage', $coupon->type);
        $this->assertSame(15, $coupon->value);
        $this->assertSame(30000, $coupon->max_discount);
    }

    public function test_staff_can_view_coupons_but_cannot_create_or_edit(): void
    {
        $coupon = Coupon::create([
            'code' => 'WELCOME10',
            'name' => 'Welcome 10%',
            'type' => 'percentage',
            'value' => 10,
            'min_order_amount' => 0,
            'is_active' => true,
        ]);

        $this->actingAs($this->staff);

        $this->get('/admin/coupons')->assertStatus(200);
        $this->get('/admin/coupons/create')->assertStatus(403);
        $this->get("/admin/coupons/{$coupon->id}/edit")->assertStatus(403);
    }

    public function test_coupon_without_starts_at_works_on_checkout_and_gives_error_feedback_when_invalid(): void
    {
        $coupon = Coupon::create([
            'code' => 'EID100',
            'name' => 'Eid 100 Off',
            'type' => 'fixed',
            'value' => 10000,
            'min_order_amount' => 50000,
            'starts_at' => null,
            'ends_at' => null,
            'is_active' => true,
        ]);

        $this->assertSame(1, Coupon::active()->where('code', 'EID100')->count());

        $product = Product::factory()->create(['price' => 85000, 'is_active' => true]);
        $color = Color::where('is_active', true)->firstOrFail();
        $variant = ProductVariant::factory()->forProduct($product)->create([
            'size' => 'L',
            'color_id' => $color->id,
            'stock' => 10,
            'is_active' => true,
        ]);

        app(CartService::class)->add($variant->id, 1);
        $district = District::where('is_active', true)->where('zone', 'inside_dhaka')->firstOrFail();

        Livewire::test(Checkout::class)
            ->set('form.district_id', (string) $district->id)
            ->set('form.coupon_code', 'INVALIDCODE')
            ->call('applyCoupon')
            ->assertHasErrors(['form.coupon_code'])
            ->set('form.coupon_code', 'eid100')
            ->call('applyCoupon')
            ->assertHasNoErrors('form.coupon_code')
            ->assertSet('pricing.discount', 10000)
            ->assertSet('pricing.total', 82000)
            ->set('form.name', 'Coupon Buyer')
            ->set('form.phone', '01712345678')
            ->set('form.area', 'Gulshan')
            ->set('form.address', 'Road 11')
            ->set('form.payment_method', 'cod')
            ->call('submit')
            ->assertRedirect();

        $order = Order::where('shipping_name', 'Coupon Buyer')->first();
        $this->assertNotNull($order);
        $this->assertSame($coupon->id, $order->coupon_id);
        $this->assertSame(10000, $order->discount_amount);
        $this->assertSame(82000, $order->total);

        $coupon->refresh();
        $this->assertSame(1, $coupon->used_count);
    }

    public function test_coupon_invalid_feedback_on_offers_landing_page(): void
    {
        $product = Product::factory()->create(['price' => 100000, 'is_active' => true]);
        $color = Color::where('is_active', true)->firstOrFail();
        ProductVariant::factory()->forProduct($product)->create([
            'size' => 'M',
            'color_id' => $color->id,
            'stock' => 10,
            'is_active' => true,
        ]);

        $landing = OfferLandingPage::create([
            'target_type' => OfferLandingPage::TARGET_PRODUCT,
            'product_id' => $product->id,
            'headline' => 'Offer With Coupon',
            'offer_price' => 80000,
            'regular_price' => 100000,
            'is_published' => true,
        ]);

        Livewire::test(OffersIndex::class, ['landing' => $landing])
            ->set('form.coupon_code', 'NOPE123')
            ->call('applyCoupon')
            ->assertHasErrors(['form.coupon_code']);
    }
}
