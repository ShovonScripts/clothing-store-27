<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\NavigationGroup;
use App\Filament\Resources\Banners\BannerResource;
use App\Filament\Resources\Banners\Pages\ListBanners;
use App\Models\Banner;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class BannerSectionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    #[Test]
    public function banner_resource_lives_in_dedicated_banners_sidebar_group_with_all_placements(): void
    {
        $owner = User::factory()->create();
        $owner->assignRole('owner');
        $this->actingAs($owner);

        $this->assertSame(NavigationGroup::Banners, BannerResource::getNavigationGroup());

        Banner::factory()->create([
            'title' => 'Main Hero Campaign',
            'placement' => 'home_primary',
            'is_active' => true,
        ]);
        Banner::factory()->create([
            'title' => 'Flash Sale Popup',
            'placement' => 'popup',
            'is_active' => true,
        ]);
        Banner::factory()->create([
            'title' => 'Shop Denim Banner',
            'placement' => 'shop_top',
            'is_active' => true,
        ]);
        Banner::factory()->create([
            'title' => 'Eid Special Other',
            'placement' => 'other',
            'is_active' => false,
        ]);

        $this->assertSame('3', BannerResource::getNavigationBadge());

        $this->get(BannerResource::getUrl('index'))
            ->assertOk()
            ->assertSee('Main Hero Campaign')
            ->assertSee('Flash Sale Popup')
            ->assertSee('Shop Denim Banner')
            ->assertSee('Eid Special Other');

        Livewire::test(ListBanners::class)
            ->assertCanSeeTableRecords(Banner::all());
    }

    #[Test]
    public function active_popup_and_shop_top_and_home_mid_banners_render_on_storefront(): void
    {
        Banner::create([
            'title' => 'Welcome 10% Off Popup',
            'subtitle' => 'Use code WELCOME10',
            'button_text' => 'Grab Offer',
            'button_link' => '/shop',
            'placement' => 'popup',
            'is_active' => true,
        ]);

        Banner::create([
            'title' => 'Shop Top Winter Deal',
            'subtitle' => 'Up to 52% off hoodies',
            'button_text' => 'Browse',
            'button_link' => '/shop',
            'placement' => 'shop_top',
            'is_active' => true,
        ]);

        Banner::create([
            'title' => 'Midpage Denim Spotlight',
            'subtitle' => 'Waist 30–40 available',
            'button_text' => 'Shop Jeans',
            'button_link' => '/shop?category=jeans',
            'placement' => 'home_mid',
            'is_active' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Welcome 10% Off Popup')
            ->assertSee('Midpage Denim Spotlight');

        $this->get('/shop')
            ->assertOk()
            ->assertSee('Shop Top Winter Deal')
            ->assertSee('Welcome 10% Off Popup');
    }

    #[Test]
    public function deactivating_popup_banner_busts_cache_and_hides_it(): void
    {
        $popup = Banner::create([
            'title' => 'Temporary Popup Banner',
            'placement' => 'popup',
            'is_active' => true,
        ]);

        $this->get('/')->assertOk()->assertSee('Temporary Popup Banner');

        $popup->update(['is_active' => false]);

        $this->get('/')->assertOk()->assertDontSee('Temporary Popup Banner');
    }
}
