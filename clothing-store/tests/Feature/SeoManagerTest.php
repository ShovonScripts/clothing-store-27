<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Filament\Pages\SeoManager;
use App\Models\Category;
use App\Models\Page;
use App\Models\Product;
use App\Models\User;
use App\Services\SettingsService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SeoManagerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    #[Test]
    public function owner_can_access_seo_manager(): void
    {
        $owner = User::factory()->create()->assignRole('owner');

        $this->actingAs($owner, 'web')
            ->get('/admin/seo-manager')
            ->assertOk()
            ->assertSee('SEO Manager');
    }

    #[Test]
    public function manager_can_access_seo_manager(): void
    {
        $manager = User::factory()->create()->assignRole('manager');

        $this->actingAs($manager, 'web')
            ->get('/admin/seo-manager')
            ->assertOk();
    }

    #[Test]
    public function staff_can_view_seo_manager_but_cannot_manage_it(): void
    {
        $staff = User::factory()->create()->assignRole('staff');

        $this->actingAs($staff, 'web')
            ->get('/admin/seo-manager')
            ->assertOk();

        $this->assertFalse($staff->can('manage_seo'));
    }

    #[Test]
    public function homepage_metadata_uses_homepage_overrides(): void
    {
        $settings = app(SettingsService::class);
        $settings->set('seo_title', 'Global SEO Title');
        $settings->set('seo_description', 'Global description');
        $settings->set('homepage_seo_title', 'Homepage SEO Title');
        $settings->set('homepage_seo_description', 'Homepage description');
        $settings->set('homepage_seo_keywords', 'shirts, panjabi');
        $settings->set('homepage_robots', 'noindex, follow');
        $settings->set('canonical_base_url', 'https://shop.test');
        $settings->set('default_og_image', 'seo/default-og.jpg');
        $settings->set('twitter_card_type', 'summary');
        $settings->clearCache();

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('<title>Homepage SEO Title</title>', false);
        $response->assertSee('<meta name="description" content="Homepage description">', false);
        $response->assertSee('<meta name="keywords" content="shirts, panjabi">', false);
        $response->assertSee('<meta name="robots" content="noindex, follow">', false);
        $response->assertSee('<link rel="canonical" href="https://shop.test">', false);
        $response->assertSee('<meta property="og:image" content="http://localhost/storage/seo/default-og.jpg">', false);
        $response->assertSee('<meta name="twitter:card" content="summary">', false);
    }

    #[Test]
    public function product_specific_seo_wins_over_global_settings(): void
    {
        $settings = app(SettingsService::class);
        $settings->set('seo_title', 'Global SEO Title');
        $settings->set('seo_description', 'Global description');
        $settings->set('canonical_base_url', 'https://shop.test');

        $category = Category::factory()->create(['slug' => 'shirts']);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'slug' => 'premium-shirt',
            'meta_title' => 'Premium Shirt - Product SEO',
            'meta_description' => 'Product specific description',
        ]);

        $response = $this->get('/product/'.$product->slug);

        $response->assertOk();
        $response->assertSee('<title>Premium Shirt - Product SEO</title>', false);
        $response->assertSee('<meta name="description" content="Product specific description">', false);
        $response->assertSee('<link rel="canonical" href="https://shop.test/product/premium-shirt">', false);
        $response->assertSee('<meta property="og:type" content="product">', false);
    }

    #[Test]
    public function category_seo_is_used_on_shop_filtered_pages(): void
    {
        $settings = app(SettingsService::class);
        $settings->set('seo_title', 'Global SEO Title');
        $settings->set('canonical_base_url', 'https://shop.test');

        $category = Category::factory()->create([
            'slug' => 'panjabi',
            'meta_title' => 'Panjabi Collection',
            'meta_description' => 'Shop the panjabi collection',
        ]);

        $response = $this->get('/shop?category='.$category->slug);

        $response->assertOk();
        $response->assertSee('<title>Panjabi Collection</title>', false);
        $response->assertSee('<meta name="description" content="Shop the panjabi collection">', false);
        $response->assertSee('<link rel="canonical" href="https://shop.test/shop?category=panjabi">', false);
    }

    #[Test]
    public function sitemap_contains_published_content_and_excludes_inactive_items(): void
    {
        $settings = app(SettingsService::class);
        $settings->set('canonical_base_url', 'https://shop.test');
        $settings->set('sitemap_enabled', true);

        $activeCategory = Category::factory()->create(['slug' => 'active-category']);
        $inactiveCategory = Category::factory()->inactive()->create(['slug' => 'inactive-category']);

        $activeProduct = Product::factory()->create([
            'category_id' => $activeCategory->id,
            'slug' => 'active-product',
            'is_active' => true,
        ]);
        $inactiveProduct = Product::factory()->inactive()->create([
            'category_id' => $activeCategory->id,
            'slug' => 'inactive-product',
        ]);

        Page::create([
            'slug' => 'about-us',
            'title' => 'About Us',
            'body' => '<p>About</p>',
            'is_active' => true,
        ]);
        Page::create([
            'slug' => 'private-page',
            'title' => 'Private',
            'body' => '<p>Private</p>',
            'is_active' => false,
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml');

        $content = $response->getContent();
        $this->assertStringContainsString('https://shop.test/product/active-product', $content);
        $this->assertStringContainsString('https://shop.test/shop?category=active-category', $content);
        $this->assertStringContainsString('https://shop.test/page/about-us', $content);

        $this->assertStringNotContainsString('inactive-product', $content);
        $this->assertStringNotContainsString('inactive-category', $content);
        $this->assertStringNotContainsString('private-page', $content);

        $this->assertSame(1, substr_count($content, '<loc>https://shop.test</loc>'));
    }

    #[Test]
    public function sitemap_can_be_disabled(): void
    {
        app(SettingsService::class)->set('sitemap_enabled', false);

        $this->get('/sitemap.xml')->assertNotFound();
    }

    #[Test]
    public function robots_txt_uses_saved_content_and_adds_sitemap_when_missing(): void
    {
        $settings = app(SettingsService::class);
        $settings->set('canonical_base_url', 'https://shop.test');
        $settings->set('robots_txt', "User-agent: *\nDisallow: /secret");

        $response = $this->get('/robots.txt');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/plain; charset=utf-8');
        $response->assertSee('Disallow: /secret', false);
        $response->assertSee('Sitemap: https://shop.test/sitemap.xml', false);
    }

    #[Test]
    public function robots_txt_default_template_uses_configured_url(): void
    {
        app(SettingsService::class)->set('canonical_base_url', 'https://shop.test');

        $response = $this->get('/robots.txt');

        $response->assertOk();
        $response->assertSee('User-agent: *', false);
        $response->assertSee('Disallow: /admin/', false);
        $response->assertSee('Sitemap: https://shop.test/sitemap.xml', false);
        $response->assertDontSee('example.com', false);
    }

    #[Test]
    public function owner_can_save_seo_settings_from_the_admin_page(): void
    {
        $owner = User::factory()->create()->assignRole('owner');

        $this->actingAs($owner, 'web');

        Livewire::test(SeoManager::class)
            ->set('data.seo_title', 'Saved Global Title')
            ->set('data.seo_description', 'Saved global description')
            ->set('data.seo_website_name', 'Saved Store')
            ->set('data.canonical_base_url', 'https://shop.test/')
            ->set('data.robots_txt', "User-agent: *\nDisallow: /private")
            ->call('save')
            ->assertHasNoErrors();

        $settings = app(SettingsService::class);

        $this->assertSame('Saved Global Title', $settings->get('seo_title'));
        $this->assertSame('Saved global description', $settings->get('seo_description'));
        $this->assertSame('Saved Store', $settings->get('seo_website_name'));
        $this->assertSame('https://shop.test', $settings->get('canonical_base_url'));
        $this->assertStringContainsString('Disallow: /private', (string) $settings->get('robots_txt'));
        $this->assertStringContainsString('Sitemap: https://shop.test/sitemap.xml', (string) $settings->get('robots_txt'));
    }

    #[Test]
    public function robots_txt_rejects_html_content(): void
    {
        $owner = User::factory()->create()->assignRole('owner');

        $this->actingAs($owner, 'web');

        Livewire::test(SeoManager::class)
            ->set('data.robots_txt', '<p>User-agent: *</p>')
            ->call('save')
            ->assertHasErrors('data.robots_txt');

        $this->assertNull(app(SettingsService::class)->get('robots_txt'));
    }

    #[Test]
    public function reset_robots_action_loads_the_dynamic_default_template(): void
    {
        $owner = User::factory()->create()->assignRole('owner');
        app(SettingsService::class)->set('canonical_base_url', 'https://shop.test');

        $this->actingAs($owner, 'web');

        Livewire::test(SeoManager::class)
            ->call('resetRobotsTxt')
            ->assertSet('data.robots_txt', fn (string $value): bool => str_contains($value, 'Sitemap: https://shop.test/sitemap.xml'));
    }

    #[Test]
    public function updating_seo_settings_clears_the_settings_cache(): void
    {
        $settings = app(SettingsService::class);
        $settings->set('seo_title', 'First title');

        $this->get('/')->assertSee('<title>First title</title>', false);

        $settings->set('seo_title', 'Second title');

        $this->get('/')->assertSee('<title>Second title</title>', false);
    }
}
