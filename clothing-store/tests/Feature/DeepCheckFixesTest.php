<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Livewire\Storefront\CartDrawer;
use App\Livewire\Storefront\CartPage;
use App\Livewire\Storefront\Checkout;
use App\Livewire\Storefront\OrderSuccess;
use App\Livewire\Storefront\TrackOrder;
use App\Models\Area;
use App\Models\Banner;
use App\Models\Color;
use App\Models\Customer;
use App\Models\District;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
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

class DeepCheckFixesTest extends TestCase
{
    use RefreshDatabase;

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
    }

    public function test_track_order_page_renders_and_looks_up_orders(): void
    {
        $district = District::firstOrFail();
        $area = Area::where('district_id', $district->id)->firstOrFail();
        $customer = Customer::create(['phone' => '01712345678', 'name' => 'Track Customer']);

        $order = Order::create([
            'order_number' => '2311229999',
            'customer_id' => $customer->id,
            'subtotal' => 150000,
            'delivery_charge' => 7000,
            'discount' => 0,
            'total' => 157000,
            'status' => OrderStatus::Pending,
            'payment_method' => PaymentMethod::Cod,
            'payment_status' => PaymentStatus::Unpaid,
            'shipping_name' => 'Track Customer',
            'shipping_phone' => '01712345678',
            'shipping_district_id' => $district->id,
            'shipping_area_id' => $area->id,
            'shipping_address' => 'House 12, Dhaka',
        ]);

        $this->get('/track')
            ->assertStatus(200)
            ->assertSee('Track Your Order')
            ->assertDontSee(':disabled="submitted"', false);

        Livewire::test(TrackOrder::class)
            ->set('orderNumber', $order->order_number)
            ->set('phone', '01799999999')
            ->call('track')
            ->assertSet('error', 'Order not found. Please check your order number and phone number.')
            ->set('phone', '01712345678')
            ->call('track')
            ->assertSet('error', null)
            ->assertSet('submitted', true)
            ->assertSee($order->order_number)
            ->assertSee('Track Customer');
    }

    public function test_order_success_route_and_component_render(): void
    {
        $district = District::firstOrFail();
        $area = Area::where('district_id', $district->id)->firstOrFail();
        $customer = Customer::create(['phone' => '01812345678', 'name' => 'Success Customer']);

        $order = Order::create([
            'order_number' => '2311228888',
            'customer_id' => $customer->id,
            'subtotal' => 200000,
            'delivery_charge' => 7000,
            'discount' => 0,
            'total' => 207000,
            'status' => OrderStatus::Pending,
            'payment_method' => PaymentMethod::Cod,
            'payment_status' => PaymentStatus::Unpaid,
            'shipping_name' => 'Success Customer',
            'shipping_phone' => '01812345678',
            'shipping_district_id' => $district->id,
            'shipping_area_id' => $area->id,
            'shipping_address' => 'Road 4, Banani',
        ]);

        session(['order_success_id' => $order->id]);

        Livewire::test(OrderSuccess::class, ['order' => $order])
            ->assertStatus(200)
            ->assertSee($order->order_number);

        $this->withSession(['order_success_id' => $order->id])
            ->get(route('order.success', $order))
            ->assertStatus(200)
            ->assertSee($order->order_number)
            ->assertSee('Order Confirmed!');
    }

    public function test_cart_page_and_drawer_dispatch_cart_count_changed_on_remove_and_clear(): void
    {
        $product = Product::factory()->create(['is_active' => true]);
        $color = Color::where('is_active', true)->firstOrFail();
        $variant = ProductVariant::factory()->forProduct($product)->create([
            'size' => 'L',
            'color_id' => $color->id,
            'stock' => 10,
            'is_active' => true,
        ]);

        $cart = app(CartService::class);
        $cart->add($variant->id, 2);

        Livewire::test(CartPage::class)
            ->call('remove', $variant->id)
            ->assertDispatched('cart-count-changed', count: 0);

        $cart->add($variant->id, 2);

        Livewire::test(CartPage::class)
            ->call('clear')
            ->assertDispatched('cart-count-changed', count: 0);

        $cart->add($variant->id, 3);

        Livewire::test(CartDrawer::class)
            ->call('remove', $variant->id)
            ->assertDispatched('cart-count-changed', count: 0);

        $cart->add($variant->id, 1);

        Livewire::test(CartDrawer::class)
            ->call('clear')
            ->assertDispatched('cart-count-changed', count: 0);
    }

    public function test_custom_branded_404_page_renders(): void
    {
        app(\App\Services\SettingsService::class)->set('offers_landing_enabled', '1', 'bool', 'marketing');
        app(\App\Services\SettingsService::class)->clearCache();

        $this->get('/does-not-exist-404')
            ->assertStatus(404)
            ->assertSee('404')
            ->assertSee('R M Fashion House')
            ->assertSee('Products & Combos');
    }

    public function test_home_renders_active_banners_with_relative_storage_urls(): void
    {
        Banner::create([
            'placement' => 'home_primary',
            'title' => 'Elevated Menswear Test',
            'subtitle' => 'Tailored essentials.',
            'button_text' => 'Shop Collection',
            'button_link' => '/shop',
            'image_path' => 'banners/home-primary.webp',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Banner::create([
            'placement' => 'home_support_1',
            'title' => 'Combo Deals Test',
            'subtitle' => 'Save on packs.',
            'button_text' => 'Explore Offers',
            'button_link' => '/offers',
            'image_path' => 'banners/home-support-1.webp',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Elevated Menswear Test')
            ->assertSee('Combo Deals Test')
            ->assertSee('/storage/banners/home-primary.webp', false)
            ->assertSee('/storage/banners/home-support-1.webp', false);
    }

    public function test_checkout_bkash_send_money_reveals_fields_and_submits_order(): void
    {
        app(\App\Services\SettingsService::class)->set('bkash_number', '01713993667', 'string', 'payments');
        app(\App\Services\SettingsService::class)->set('bkash_enabled', true, 'bool', 'payments');
        app(\App\Services\SettingsService::class)->clearCache();

        $product = Product::factory()->create([
            'price' => 85000,
            'is_active' => true,
        ]);
        $color = Color::where('is_active', true)->firstOrFail();
        $variant = ProductVariant::factory()->forProduct($product)->create([
            'size' => 'M',
            'color_id' => $color->id,
            'stock' => 10,
            'is_active' => true,
        ]);

        app(CartService::class)->add($variant->id, 1);

        $district = District::where('is_active', true)->firstOrFail();

        Livewire::test(Checkout::class)
            ->set('form.district_id', (string) $district->id)
            ->set('form.payment_method', 'bkash_send_money')
            ->assertSet('showBkashFields', true)
            ->assertSee('01713993667')
            ->set('form.name', 'Checkout bKash Buyer')
            ->set('form.phone', '01712345678')
            ->set('form.area', 'Dhanmondi')
            ->set('form.address', 'House 10, Road 5')
            ->set('form.bkash_trxid', 'AB12CD34EF')
            ->set('form.bkash_sender', '01712345678')
            ->set('form.bkash_amount', '920')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertRedirect();

        $order = Order::where('shipping_name', 'Checkout bKash Buyer')->first();
        $this->assertNotNull($order);
        $this->assertSame(PaymentMethod::BkashSendMoney, $order->payment_method);
        $this->assertSame('01713993667', $order->payment?->bkash_receiver_number);
    }
}
